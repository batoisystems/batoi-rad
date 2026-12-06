<?php
declare(strict_types=1);

const SAMPLE_COUNT = 20;
const ROUTES = [
    'public' => ['GET', '/', false],
    'api' => ['POST', '/api', false],
    'dashboard' => ['GET', '/rad-admin/home/view', true],
    'database' => ['GET', '/rad-admin/appdata/browse/a_benchmark_records', true],
];
// Use the slower local HTTPS and CI-server measurements when choosing timing headroom.
const RELEASE_BUDGETS = [
    'public' => [
        'browser_p50_ms' => 150, 'browser_p95_ms' => 350, 'php_p95_ms' => 75,
        'queries_max' => 2, 'duplicate_queries_max' => 2,
        'memory_max_bytes' => 6 * 1024 * 1024, 'transfer_max_bytes' => 768 * 1024,
    ],
    'api' => [
        'browser_p50_ms' => 50, 'browser_p95_ms' => 125, 'php_p95_ms' => 50,
        'queries_max' => 5, 'duplicate_queries_max' => 2,
        'memory_max_bytes' => 4 * 1024 * 1024, 'transfer_max_bytes' => 2 * 1024,
    ],
    'dashboard' => [
        'browser_p50_ms' => 175, 'browser_p95_ms' => 400, 'php_p95_ms' => 100,
        'queries_max' => 8, 'duplicate_queries_max' => 2,
        'memory_max_bytes' => 8 * 1024 * 1024, 'transfer_max_bytes' => 1280 * 1024,
    ],
    'database' => [
        'browser_p50_ms' => 200, 'browser_p95_ms' => 450, 'php_p95_ms' => 125,
        'queries_max' => 10, 'duplicate_queries_max' => 2,
        'memory_max_bytes' => 8 * 1024 * 1024, 'transfer_max_bytes' => 1280 * 1024,
    ],
];

if (($argc !== 3 && $argc !== 4) || ($argc === 4 && $argv[3] !== '--measure')) {
    throw new InvalidArgumentException('Usage: php RuntimePerformanceLogTest.php LOG_ROOT BROWSER_REPORT [--measure]');
}

$logRoot = $argv[1];
$rawReport = file_get_contents($argv[2]);
if ($rawReport === false) {
    throw new RuntimeException('The browser performance report could not be read.');
}
$report = json_decode($rawReport, true, flags: JSON_THROW_ON_ERROR);
$markers = [];
foreach (ROUTES as $name => $route) {
    $samples = $report[$name] ?? null;
    if (!is_array($samples) || count($samples) !== SAMPLE_COUNT) {
        throw new RuntimeException("Expected " . SAMPLE_COUNT . " browser samples for $name.");
    }
    foreach ($samples as $sample) {
        $marker = $sample['marker'] ?? '';
        if (!is_string($marker) || !preg_match('/\ABatoiRAD-bench-[a-f0-9]{16}-' . $name . '-[0-9]+\z/', $marker)
            || isset($markers[$marker])
        ) {
            throw new RuntimeException("Invalid or duplicate browser marker for $name.");
        }
        number($sample, 'ms', 0.001);
        number($sample, 'bytes', 1);
        $markers[$marker] = $name;
    }
}

$requests = findRequests($logRoot, $markers);
$summary = [];
$violations = [];
foreach (ROUTES as $name => [$method, $uri, $needsAdmin]) {
    $browser = $php = $queries = $duplicates = $memory = $bytes = [];
    foreach ($report[$name] as $sample) {
        $request = $requests[$sample['marker']] ?? null;
        if ($request === null || ($request['method'] ?? '') !== $method || ($request['uri'] ?? '') !== $uri
            || ($needsAdmin && (int)($request['user_id'] ?? 0) !== 1)
        ) {
            throw new RuntimeException("Missing or unexpected RAD access log entry for $name.");
        }
        if (array_key_exists('session_key', $request)) {
            throw new RuntimeException('Access logs must not contain a raw session key.');
        }
        $browser[] = number($sample, 'ms', 0.001);
        $bytes[] = number($sample, 'bytes', 1);
        $php[] = 1000 * number($request, 'execution_time');
        $queries[] = number($request, 'query_count');
        $duplicates[] = number($request, 'duplicate_query_count');
        $memory[] = number($request, 'peak_memory_bytes', 1);
    }
    $summary[$name] = [
        'browser_p50_ms' => median($browser),
        'browser_p95_ms' => percentile95($browser),
        'php_p50_ms' => median($php),
        'php_p95_ms' => percentile95($php),
        'queries_max' => max($queries),
        'duplicate_queries_max' => max($duplicates),
        'memory_max_bytes' => max($memory),
        'transfer_median_bytes' => median($bytes),
        'transfer_max_bytes' => max($bytes),
    ];
    if ($argc === 3) {
        foreach (RELEASE_BUDGETS[$name] as $metric => $limit) {
            if ($summary[$name][$metric] > $limit) {
                $violations[] = "$name $metric exceeded $limit (measured {$summary[$name][$metric]}).";
            }
        }
    }
}

echo json_encode($summary, JSON_PRETTY_PRINT | JSON_THROW_ON_ERROR) . PHP_EOL;
if ($violations !== []) {
    throw new RuntimeException(implode(PHP_EOL, $violations));
}

function number(array $data, string $key, float $minimum = 0): float
{
    $value = $data[$key] ?? null;
    if ((!is_int($value) && !is_float($value)) || !is_finite($value) || $value < $minimum) {
        throw new RuntimeException("Missing or invalid performance metric $key.");
    }
    return $value;
}

function median(array $values): float
{
    sort($values, SORT_NUMERIC);
    $midpoint = intdiv(SAMPLE_COUNT, 2);
    return ($values[$midpoint - 1] + $values[$midpoint]) / 2;
}

function percentile95(array $values): float
{
    sort($values, SORT_NUMERIC);
    return $values[(int)ceil(SAMPLE_COUNT * 0.95) - 1];
}

function findRequests(string $root, array $markers): array
{
    $files = new RecursiveIteratorIterator(new RecursiveDirectoryIterator($root, FilesystemIterator::SKIP_DOTS));
    $requests = [];
    foreach ($files as $file) {
        if (!$file->isFile() || $file->getFilename() !== 'access.log') {
            continue;
        }
        foreach (new SplFileObject($file->getPathname()) as $line) {
            if (!is_string($line) || !str_contains($line, 'BatoiRAD-bench-') || ($jsonStart = strpos($line, '{')) === false) {
                continue;
            }
            $entry = json_decode(substr($line, $jsonStart), true);
            $marker = $entry['user_agent'] ?? '';
            if (is_string($marker) && isset($markers[$marker])) {
                if (isset($requests[$marker])) {
                    throw new RuntimeException("Duplicate RAD access log entry for {$markers[$marker]}.");
                }
                $requests[$marker] = $entry;
            }
        }
    }
    return $requests;
}
