<?php
declare(strict_types=1);

use Core\Sys\ApiCredential;

$rad = $argv[1] ?? dirname(__DIR__);
$config = require $rad . '/config/sys.inc.php';
$db = $config['database'];
$name = $db['name'];
$host = $db['host'];
$socket = $db['socket'] ?? '';

if (!preg_match('/\A(?:batoi_rad_ci|rad_route_perf_[a-f0-9]{12})\z/', $name)
    || ($socket === '' && !in_array($host, ['127.0.0.1', '::1', 'localhost'], true))
) {
    throw new RuntimeException('Use a disposable local route performance database.');
}

$port = $db['port'] ?? '';
$address = $socket !== '' ? 'unix_socket=' . $socket : 'host=' . $host . ($port !== '' ? ';port=' . $port : '');
$pdo = new PDO("mysql:$address;dbname=$name;charset=utf8mb4", $db['user'], $db['password'], [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
]);
$pdo->exec('CREATE TABLE a_benchmark_records (
    id INT UNSIGNED NOT NULL PRIMARY KEY,
    livestatus ENUM(\'0\', \'1\', \'2\', \'3\') NOT NULL,
    a_label VARCHAR(64) NOT NULL
) ENGINE=InnoDB');
$pdo->beginTransaction();
$row = $pdo->prepare("INSERT INTO a_benchmark_records (id, livestatus, a_label) VALUES (?, '1', ?)");
for ($id = 1; $id <= 1000; $id++) {
    $row->execute([$id, sprintf('Benchmark record %04d', $id)]);
}

require_once $rad . '/core/sys/ApiCredential.cls.php';
$credential = ApiCredential::issue();
$pdo->prepare("INSERT INTO s_entity
    (uid, livestatus, s_type, s_name, s_identity, s_identity_secret, s_access_ips, s_api_types, s_api_system_tables)
    VALUES (UUID(), '1', 'A', 'Route Benchmark', 'route-benchmark', ?, '127.0.0.1,::1',
        JSON_ARRAY('system'), JSON_ARRAY('a_benchmark_records'))")->execute([$credential['verifier']]);
$pdo->commit();

echo json_encode([
    'api_type' => 'system',
    'api_key' => 'route-benchmark',
    'security_key' => $credential['secret'],
    'system' => ['target' => 'a_benchmark_records', 'action' => 'select', 'criteria' => ['id' => 501]],
], JSON_THROW_ON_ERROR) . PHP_EOL;
