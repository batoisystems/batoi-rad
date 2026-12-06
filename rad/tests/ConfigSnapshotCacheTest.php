<?php
declare(strict_types=1);

use Core\Sys\ConfigSnapshotCache;

require_once dirname(__DIR__) . '/core/sys/ConfigSnapshotCache.cls.php';

$directory = sys_get_temp_dir() . '/rad-config-snapshot-' . bin2hex(random_bytes(8));
$database = ['host' => 'localhost', 'name' => 'rad_a'];
$cache = new ConfigSnapshotCache($directory, $database, 30);
$value = 'initial';
$reads = 0;
$load = static function () use (&$value, &$reads): array {
    $reads++;
    return ['sys' => ['timezone' => 'UTC'], 'app' => ['example' => $value]];
};

try {
    assertSnapshot(['sys' => ['timezone' => 'UTC'], 'app' => ['example' => 'initial']], $cache->remember($load), 'cold snapshot');
    $worker = new ConfigSnapshotCache($directory, $database, 30);
    assertSnapshot('initial', $worker->remember($load)['app']['example'], 'shared snapshot');
    assertSnapshot(1, $reads, 'warm worker does not reload settings');

    $cache->invalidateAround(static function () use (&$value): void {
        $value = 'updated';
    });
    assertSnapshot('updated', $worker->remember($load)['app']['example'], 'committed setting refresh');
    assertSnapshot(2, $reads, 'one reload after invalidation');

    $uncachedWorker = new ConfigSnapshotCache($directory, $database, 0);
    $uncachedWorker->invalidateAround(static function () use (&$value): void {
        $value = 'updated by uncached worker';
    });
    assertSnapshot($value, $worker->remember($load)['app']['example'], 'uncached writer invalidates an existing snapshot');

    $writeFailed = false;
    try {
        $cache->invalidateAround(static function (): void {
            throw new RuntimeException('Simulated rollback');
        });
    } catch (RuntimeException $error) {
        $writeFailed = $error->getMessage() === 'Simulated rollback';
    }
    assertSnapshot(true, $writeFailed, 'settings write error propagates');
    assertSnapshot($value, $worker->remember($load)['app']['example'], 'reader recovers after failed write');

    [$file] = glob($directory . '/*.json');
    assertSnapshot(0, fileperms($directory) & 0077, 'private directory');
    assertSnapshot(0, fileperms($file) & 0077, 'private snapshot');

    file_put_contents($file, 'incomplete data');
    assertSnapshot($value, $worker->remember($load)['app']['example'], 'malformed snapshot falls back');

    $snapshot = json_decode(file_get_contents($file), true, 512, JSON_THROW_ON_ERROR);
    $snapshot['loaded_at'] -= 60;
    file_put_contents($file, json_encode($snapshot, JSON_THROW_ON_ERROR));
    $value = 'updated externally';
    assertSnapshot($value, $worker->remember($load)['app']['example'], 'expired snapshot reloads');

    $other = new ConfigSnapshotCache($directory, ['host' => 'localhost', 'name' => 'rad_b'], 30);
    $otherValue = $other->remember(static fn (): array => ['sys' => [], 'app' => ['example' => 'other site']]);
    assertSnapshot('other site', $otherValue['app']['example'], 'database cache isolation');
    assertSnapshot($value, $cache->remember($load)['app']['example'], 'original database retains its snapshot');
} finally {
    foreach (glob($directory . '/*.json') ?: [] as $file) {
        unlink($file);
    }
    if (is_dir($directory)) {
        rmdir($directory);
    }
}

echo "Configuration snapshot cache test passed.\n";

function assertSnapshot(mixed $expected, mixed $actual, string $label): void
{
    if ($expected !== $actual) {
        throw new RuntimeException($label . ' mismatch.');
    }
}
