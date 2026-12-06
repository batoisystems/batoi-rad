#!/usr/bin/env php
<?php
declare(strict_types=1);

use Batoi\Rad\Http\JsonResponse;
use Core\Sys\AutoLoader;
use Core\Sys\ConfigLoader;
use Core\Sys\Database;
use Core\Sys\ErrorHandler;
use Core\Sys\HomeDashboardService;
use Core\Sys\Logger;
use Core\Sys\QueueService;
use Core\Sys\WorkspaceService;

if (PHP_SAPI !== 'cli') {
    http_response_code(404);
    exit;
}

$job = $argv[1] ?? null;
if ($argc > 2 || ($job !== null && !preg_match('/^[A-Za-z0-9_-]+$/D', $job))) {
    fwrite(STDERR, "Usage: php rad/bin/queue.php [job-name | --refresh-dashboard]\n");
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
    $configLoader = new ConfigLoader($rad . '/config/sys.inc.php');
    $initialConfig = $configLoader->getInitAll();
    $logger = new Logger($initialConfig['dir']['log']);
    $db = new Database($initialConfig['database'], new ErrorHandler($logger));
    $config = $configLoader->getAll($configLoader->fetchDbConfig($db));
    date_default_timezone_set($config['sys']['timezone'] ?? 'UTC');
    if ($job === '--refresh-dashboard') {
        $dashboard = new HomeDashboardService($config, new WorkspaceService($db), $db);
        echo $dashboard->refreshSnapshot()
            ? "Dashboard snapshot refreshed.\n"
            : "Dashboard snapshot refresh is already running.\n";
        exit(0);
    }
    $results = (new QueueService($db, $logger, $config))->runDueJobs($job);
    echo JsonResponse::encode($results) . PHP_EOL;
    if (in_array('Failure', array_column($results, 'status'), true)) {
        exit(1);
    }
} catch (Throwable $error) {
    fwrite(STDERR, "Unable to run the queue.\n");
    error_log($error->getMessage());
    exit(1);
}
