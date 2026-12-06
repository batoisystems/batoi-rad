<?php
declare(strict_types=1);

$repositoryRoot = dirname(__DIR__, 2);
$budgets = [
    'public UIF' => [$repositoryRoot . '/public_html/assets/uif', 4 * 1024 * 1024],
    'RAD Admin assets' => [$repositoryRoot . '/rad/admin/assets', 28 * 1024 * 1024],
    'bundled AIF' => [$repositoryRoot . '/rad/vendor/batoi/aif', 3 * 1024 * 1024],
];

foreach ($budgets as $label => [$path, $limit]) {
    $bytes = directoryBytes($path);
    if ($bytes > $limit) {
        throw new RuntimeException(sprintf('%s exceeds its release budget: %d > %d bytes.', $label, $bytes, $limit));
    }
}

require_once $repositoryRoot . '/rad/core/sys/HomeDashboardService.cls.php';
$directory = sys_get_temp_dir() . '/rad-dashboard-test-' . bin2hex(random_bytes(8));
mkdir($directory, 0700);
$snapshotPath = $directory . '/home-dashboard-redacted.json';
$config = ['dir' => ['data_temp' => $directory], 'sys' => ['home_dashboard_cache_ttl' => 30]];
try {
    if (\Core\Sys\HomeDashboardService::readSnapshot($config) !== null || file_exists($snapshotPath)) {
        throw new RuntimeException('Reading a missing dashboard snapshot should leave it pending.');
    }

    $generatedAt = '2026-01-01 00:00:00';
    file_put_contents($snapshotPath, json_encode(['generated_at' => $generatedAt], JSON_THROW_ON_ERROR));
    $snapshot = \Core\Sys\HomeDashboardService::readSnapshot($config);
    if (($snapshot['stale'] ?? null) !== false) {
        throw new RuntimeException('The dashboard should read a fresh snapshot.');
    }

    touch($snapshotPath, time() - 60);
    $snapshot = \Core\Sys\HomeDashboardService::readSnapshot($config);
    if (($snapshot['stale'] ?? null) !== true || ($snapshot['generated_at'] ?? null) !== $generatedAt) {
        throw new RuntimeException('The dashboard should keep displaying an overdue snapshot.');
    }

    file_put_contents($snapshotPath, '{"incomplete":');
    if (\Core\Sys\HomeDashboardService::readSnapshot($config) !== null) {
        throw new RuntimeException('An invalid dashboard snapshot should leave the dashboard pending.');
    }
} finally {
    if (is_file($snapshotPath)) {
        unlink($snapshotPath);
    }
    rmdir($directory);
}

$peakLimit = 32 * 1024 * 1024;
if (memory_get_peak_usage(true) > $peakLimit) {
    throw new RuntimeException('Release-boundary tests exceeded the 32 MiB PHP memory budget.');
}

echo "Performance budget test passed.\n";

function directoryBytes(string $path): int
{
    $bytes = 0;
    $iterator = new RecursiveIteratorIterator(
        new RecursiveDirectoryIterator($path, FilesystemIterator::SKIP_DOTS)
    );
    foreach ($iterator as $file) {
        if ($file->isFile()) {
            $bytes += $file->getSize();
        }
    }
    return $bytes;
}
