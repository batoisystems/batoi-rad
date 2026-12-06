#!/usr/bin/env php
<?php
declare(strict_types=1);

use Batoi\Rad\Http\JsonResponse;
use Core\Sys\ApiCredential;
use Core\Sys\AutoLoader;
use Core\Sys\ConfigLoader;
use Core\Sys\Database;
use Core\Sys\ErrorHandler;
use Core\Sys\Logger;

if (PHP_SAPI !== 'cli') {
    http_response_code(404);
    exit;
}

$apiKey = $argv[1] ?? '';
if ($argc !== 2 || $apiKey === '' || strlen($apiKey) > 255 || $apiKey === '--help') {
    $output = $apiKey === '--help' ? STDOUT : STDERR;
    fwrite($output, "Usage: php rad/bin/rotate-api-secret.php <api-key>\n");
    exit($apiKey === '--help' ? 0 : 2);
}

$rad = dirname(__DIR__);
require_once $rad . '/core/sys/AutoLoader.cls.php';
$loader = new AutoLoader();
$loader->addDirectory($rad . '/core/sys');
$loader->register();

try {
    $config = (new ConfigLoader($rad . '/config/sys.inc.php'))->getInitAll();
    $database = $config['database'];
    $database['enable_sql_log'] = false;
    $db = new Database($database, new ErrorHandler(new Logger($config['dir']['log'])));
    $accounts = $db->query(
        "SELECT id, s_identity, s_identity_secret FROM s_entity
         WHERE s_type = 'A' AND livestatus = '1' AND s_identity = :identity LIMIT 2",
        [':identity' => $apiKey]
    );
    if (count($accounts) !== 1) {
        fwrite(STDERR, "Exactly one active API account must match the key.\n");
        exit(1);
    }

    $account = $accounts[0];
    $credential = ApiCredential::issue();
    $output = JsonResponse::encode([
        'api_key' => $account['s_identity'],
        'security_key' => $credential['secret'],
    ]) . PHP_EOL;

    $updated = $db->query(
        "UPDATE s_entity SET s_identity_secret = :verifier
         WHERE id = :id AND s_type = 'A' AND livestatus = '1'
           AND s_identity = :identity AND CAST(s_identity_secret AS BINARY) = :previous",
        [
            ':verifier' => $credential['verifier'],
            ':id' => $account['id'],
            ':identity' => $account['s_identity'],
            ':previous' => $account['s_identity_secret'],
        ]
    );
    if ($updated !== 1) {
        fwrite(STDERR, "The API account changed during rotation. Review its current state before retrying.\n");
        exit(1);
    }

    if (@fwrite(STDOUT, $output) !== strlen($output)) {
        fwrite(STDERR, "The credential was rotated but could not be written. Rotate again to recover.\n");
        exit(1);
    }
} catch (Throwable) {
    fwrite(STDERR, "Unable to rotate the API secret. Check the local RAD database configuration.\n");
    exit(1);
}
