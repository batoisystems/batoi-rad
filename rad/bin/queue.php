#!/usr/bin/env php
<?php
declare(strict_types=1);

use Batoi\Rad\Http\JsonResponse;
use Core\Sys\AutoLoader;
use Core\Sys\ConfigLoader;
use Core\Sys\Database;
use Core\Sys\ErrorHandler;
use Core\Sys\Logger;
use Core\Sys\QueueScheduler;
use Core\Sys\QueueService;

if (PHP_SAPI !== 'cli') {
    http_response_code(404);
    exit;
}

$master = defined('RAD_QUEUE_MASTER_ENTRY');
$action = $argv[1] ?? '';
$worker = !$master && in_array($action, ['--worker', '--dashboard-worker'], true);
$valid = match (true) {
    $master => $argc <= 2 && in_array($action, ['', '--dry-run', '--activate', '--deactivate'], true),
    $action === '--worker' => $argc === 5 && ctype_digit($argv[2]) && preg_match('/^[a-f0-9]{48}$/D', $argv[3])
        && ctype_digit($argv[4]) && (int)$argv[4] >= 1 && (int)$argv[4] <= 45,
    $action === '--manual' => $argc === 3 && ctype_digit($argv[2]) && (int)$argv[2] > 0,
    default => $argc <= 2 && ($action === '' || $action === '--refresh-dashboard'
        || $action === '--dashboard-worker' || preg_match('/^(?!-)[A-Za-z0-9_-]+$/D', $action)),
};
if (!$valid) {
    fwrite(STDERR, $master
        ? "Usage: php rad/bin/queue_jobs_master.php [--dry-run | --activate | --deactivate]\n"
        : "Usage: php rad/bin/queue.php [job-name | --manual job-id | --refresh-dashboard]\n");
    exit(2);
}

$rad = dirname(__DIR__);
require_once $rad . '/core/sys/AutoLoader.cls.php';
$loader = new AutoLoader();
$loader->addDirectory($rad . '/core/app');
$loader->addDirectory($rad . '/core/sys');
$loader->addDirectory($rad);
$loader->register();

try {
    if ($worker) {
        QueueScheduler::watchdog($action === '--worker' ? (int)$argv[4] : 10);
    }
    $configLoader = new ConfigLoader($rad . '/config/sys.inc.php');
    $initialConfig = $configLoader->getInitAll();
    if ($action === '--dry-run') {
        // Dry runs avoid configuration cache writes and diagnostic SQL writes.
        $initialConfig['database']['enable_sql_log'] = 0;
    }
    $logger = new Logger($initialConfig['dir']['log']);
    $db = new Database($initialConfig['database'], new ErrorHandler($logger));
    $config = $configLoader->getAll($configLoader->fetchDbConfig($db, $worker));
    date_default_timezone_set($config['sys']['timezone'] ?? 'UTC');
    $service = new QueueService($db, $logger, $config);
    $scheduler = $service->scheduler();

    if ($worker) {
        $result = $action === '--worker'
            ? $scheduler->worker((int)$argv[2], $argv[3])
            : ['status' => $service->refreshDashboard() ? 'Success' : 'Failure'];
        $out = fopen('php://fd/3', 'w');
        if ($out === false) {
            exit(1);
        }
        $response = json_encode($result, JSON_INVALID_UTF8_SUBSTITUTE | JSON_PARTIAL_OUTPUT_ON_ERROR | JSON_UNESCAPED_SLASHES);
        if ($response === false || strlen($response) > 98304) {
            $result['payload'] = ['output_omitted' => true];
            $response = JsonResponse::encode($result);
        }
        fwrite($out, $response);
        fclose($out);
        exit(0);
    }

    if ($action === '--manual') {
        $scheduler->requestManual((int)$argv[2]);
        echo "Manual execution queued.\n";
        exit(0);
    }
    if ($action === '--refresh-dashboard') {
        echo $scheduler->legacyDashboard() ? "Dashboard snapshot refreshed.\n" : "Dashboard refresh is busy or managed by the master scheduler.\n";
        exit(0);
    }
    if (!$master && $action !== '' && !QueueScheduler::validName($action)) {
        throw new RuntimeException('Invalid or reserved queue job name.');
    }

    $results = match ($action) {
        '--dry-run' => $scheduler->dryRun(),
        '--activate' => $scheduler->switchMode(true),
        '--deactivate' => $scheduler->switchMode(false),
        default => $scheduler->tick($master, $action === '' ? null : $action),
    };
    echo JsonResponse::encode($results) . PHP_EOL;
    exit(in_array('Failure', array_column($results, 'status'), true) ? 1 : 0);
} catch (Throwable $error) {
    if ($worker && ($out = @fopen('php://fd/3', 'w')) !== false) {
        fwrite($out, JsonResponse::encode(['status' => 'Failure', 'error' => substr($error->getMessage(), 0, 2048)]));
        fclose($out);
        exit(0);
    }
    fwrite(STDERR, 'Unable to run the queue. ' . $error->getMessage() . PHP_EOL);
    exit(1);
}
