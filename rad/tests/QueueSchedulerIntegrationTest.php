<?php
declare(strict_types=1);

use Core\Sys\AutoLoader;
use Core\Sys\ConfigLoader;
use Core\Sys\Database;
use Core\Sys\ErrorHandler;
use Core\Sys\Logger;
use Core\Sys\QueueService;

$rad = realpath($argv[1] ?? '');
if ($rad === false || !is_file($rad . '/config/sys.inc.php')) {
    throw new RuntimeException('Provide the rad directory of a freshly installed, disposable local fixture.');
}
$private = require $rad . '/config/sys.inc.php';
$dbConfig = $private['database'];
if (!preg_match('/^rad_queue_test_[a-f0-9]{12}$/D', $dbConfig['name'])
    || (empty($dbConfig['socket']) && !in_array($dbConfig['host'], ['localhost', '127.0.0.1', '::1'], true))) {
    throw new RuntimeException('This suite requires a disposable local rad_queue_test database.');
}
require_once $rad . '/core/sys/AutoLoader.cls.php';
$loader = new AutoLoader();
$loader->addDirectory($rad . '/core/app');
$loader->addDirectory($rad . '/core/sys');
$loader->addDirectory($rad);
$loader->register();
$logger = new Logger($rad . '/log');
$db = new Database($dbConfig, new ErrorHandler($logger));
$configLoader = new ConfigLoader($rad . '/config/sys.inc.php');
$config = $configLoader->getAll($configLoader->fetchDbConfig($db, false));
$scheduler = (new QueueService($db, $logger, $config))->scheduler();
$master = $rad . '/bin/queue_jobs_master.php';
$legacy = $rad . '/bin/queue.php';
$jobRoot = $rad . '/data/queue/jobs';

function check(bool $condition, string $message): void
{
    if (!$condition) {
        throw new RuntimeException($message);
    }
}

function startScript(string $script, string ...$arguments): array
{
    $process = proc_open([PHP_BINARY, $script, ...$arguments], [1 => ['pipe', 'w'], 2 => ['pipe', 'w']], $pipes);
    if (!is_resource($process)) {
        throw new RuntimeException('Could not start queue CLI');
    }
    return [$process, $pipes];
}

function completeScript(array $task, int $expectedStatus = 0): array
{
    [$process, $pipes] = $task;
    $output = stream_get_contents($pipes[1]);
    $error = stream_get_contents($pipes[2]);
    fclose($pipes[1]);
    fclose($pipes[2]);
    $exit = proc_close($process);
    check($exit === $expectedStatus, "Queue command exit $exit. " . $error . ' ' . $output);
    return $output === '' || $exit > 1 ? [] : json_decode($output, true, 32, JSON_THROW_ON_ERROR);
}

function cli(string $script, array $args = [], int $status = 0): array
{
    return completeScript(startScript($script, ...$args), $status);
}

function waitForFile(string $path): void
{
    $deadline = microtime(true) + 5;
    do {
        clearstatcache(true, $path);
        if (is_file($path)) {
            return;
        }
        usleep(20000);
    } while (microtime(true) < $deadline);
    throw new RuntimeException('Worker did not produce its start marker.');
}

function addJob(Database $db, string $name, ?string $frequency, ?int $next, string $active = '1'): int
{
    return (int)$db->query('INSERT INTO s_queue (uid, livestatus, s_queue_title, s_queue_script_name, s_execution_frequency,
        s_next_execution) VALUES (UUID(), :active, :title, :script, :frequency, FROM_UNIXTIME(:next))', [
        'active' => $active, 'title' => $name, 'script' => $name, 'frequency' => $frequency, 'next' => $next,
    ]);
}

function script(string $jobRoot, string $name, string $body): void
{
    $source = '<?php return function (array $context): array {' . $body . '};';
    check(file_put_contents($jobRoot . '/' . $name . '.php', $source) !== false, 'Could not create fixture job');
}

function cursor(Database $db, int $id, int $next): void
{
    $db->query('UPDATE s_queue SET s_next_execution = FROM_UNIXTIME(:next) WHERE id = :id', ['id' => $id, 'next' => $next]);
}

function snapshot(Database $db): array
{
    return [
        $db->query('SELECT * FROM s_queue ORDER BY id'),
        $db->query("SELECT * FROM s_config WHERE s_config_handle LIKE 'rad_queue_%' ORDER BY id"),
    ];
}

function tableDefinitions(Database $db): array
{
    return [
        $db->query("SELECT TABLE_NAME, COLUMN_NAME, COLUMN_TYPE, COLUMN_DEFAULT, IS_NULLABLE, EXTRA
            FROM information_schema.COLUMNS WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME IN ('s_queue', 's_config')
            ORDER BY TABLE_NAME, ORDINAL_POSITION"),
        $db->query("SELECT TABLE_NAME, INDEX_NAME, NON_UNIQUE, SEQ_IN_INDEX, COLUMN_NAME
            FROM information_schema.STATISTICS WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME IN ('s_queue', 's_config')
            ORDER BY TABLE_NAME, INDEX_NAME, SEQ_IN_INDEX"),
    ];
}

$schema = tableDefinitions($db);
$before = snapshot($db);
check($before === [[], []], 'Start with an empty queue after a fresh installer run.');
check(cli($master, ['--dry-run'])['eligible'] === [] && snapshot($db) === $before, 'Fresh dry-run must be read-only');
check(cli($master) === [] && snapshot($db) === $before, 'Master cron must not take ownership implicitly');
$existing = addJob($db, 'activity_ingest', '5 min', time() - 300, '3');
$slot = time() - 610;
$interval = addJob($db, 'fixture_interval', '5 min', $slot);
$disabled = addJob($db, 'fixture_disabled', '5 min', $slot, '0');
addJob($db, 'queue_jobs_master', '5 min', $slot);
addJob($db, 'fixture_missing', '5 min', $slot);
addJob($db, 'fixture_duplicate', '5 min', $slot);
addJob($db, 'FIXTURE_DUPLICATE', '5 min', $slot);
script($jobRoot, 'fixture_interval', 'file_put_contents(__DIR__ . "/interval.log", $context["execution_key"] . PHP_EOL, FILE_APPEND); return ["scheduled" => $context["scheduled_at"]];');
script($jobRoot, 'fixture_disabled', 'throw new RuntimeException("disabled script executed");');
script($jobRoot, 'queue_jobs_master', 'throw new RuntimeException("master executed as a job");');
script($jobRoot, 'fixture_duplicate', 'throw new RuntimeException("duplicate registration executed");');
script($jobRoot, 'fixture_unregistered', 'throw new RuntimeException("unregistered script executed");');
$before = snapshot($db);
$preview = cli($master, ['--dry-run']);
check(array_column($preview['eligible'], 'job') === ['fixture_interval'], 'Dry-run includes only active registered due jobs');
check(count($preview['issues']) === 4, 'Reserved, missing and duplicate registrations must be reported');
check(snapshot($db) === $before, 'Dry-run changed registrations or state');
check(cli($master, ['--activate']) === ['mode' => 'master'], 'Master activation failed');
check($scheduler->settings($existing)['livestatus'] === '3', 'Activation must preserve a paused built-in');
check(count(array_filter($scheduler->jobs(), static fn (array $job): bool => $job['s_queue_script_name'] === 'changelog_fs_ingest')) === 1, 'Missing built-in not registered once');
check(cli($legacy, ['fixture_interval']) === [] && !is_file($jobRoot . '/interval.log'), 'Legacy runner overlaps after cutover');
$results = cli($master);
check(array_column($results, 'job') === ['fixture_interval'] && $results[0]['status'] === 'Success', 'Master did not execute the eligible job');
check($results[0]['scheduled_at'] === gmdate(DATE_ATOM, $slot), 'Worker lost the scheduled instant');
$next = (int)$scheduler->settings($interval)['next_at'];
check($next > time() && ($next - $slot) % 300 === 0, 'Interval execution drifted');
check(cli($master) === [] && count(file($jobRoot . '/interval.log')) === 1, 'Consumed slot executed twice');
check($scheduler->settings($disabled)['last_at'] === null && !$scheduler->masterStatus()['stale'], 'Disabled job ran or heartbeat missing');
check((bool)preg_match("~^\\* \\* \\* \\* \\* '/[^']+' '/[^']+/rad/bin/queue_jobs_master\\.php'$~D", $scheduler->cronCommand() ?? ''), 'Cron command is not a single verified absolute line');
echo "Fresh boot, legacy registrations, cutover, due filtering, heartbeat, and dry-run passed.\n";

$manual = addJob($db, 'fixture_manual', null, null);
script($jobRoot, 'fixture_manual', 'file_put_contents(__DIR__ . "/manual.log", "run\n", FILE_APPEND); return [];');
$scheduler->setSchedule($manual, ['type' => 'manual'], 1);
$scheduler->requestManual($manual);
$scheduler->requestManual($manual);
check(cli($master)[0]['trigger'] === 'manual' && cli($master) === [] && count(file($jobRoot . '/manual.log')) === 1, 'Manual request was lost or duplicated');
$scheduler->requestManual($manual);
$scheduler->setActive($manual, false, 1);
check(cli($master) === [] && $scheduler->settings($manual)['livestatus'] === '3', 'Pause must cancel the pending manual execution');
$scheduler->setActive($manual, true, 1);
check(cli($master) === [], 'Resume should not replay a cancelled manual request');

$once = addJob($db, 'fixture_once', null, null);
script($jobRoot, 'fixture_once', 'return [];');
$tz = $scheduler->timezone();
$date = (new DateTimeImmutable('@' . (time() + 3600)))->setTimezone($tz)->format('Y-m-d\TH:i');
$scheduler->setSchedule($once, ['type' => 'once', 'once' => $date], 1);
cursor($db, $once, time() - 5);
check(cli($master)[0]['job'] === 'fixture_once' && $scheduler->settings($once)['next_at'] === null && cli($master) === [], 'One-time schedule repeated');
$calendar = addJob($db, 'fixture_calendar', null, null);
script($jobRoot, 'fixture_calendar', 'return [];');
$scheduler->setSchedule($calendar, ['type' => 'calendar', 'time' => '09:15', 'weekday' => 0], 1);
cursor($db, $calendar, time() - 126);
check($scheduler->settings($calendar)['overdue'], 'Due registration did not alert');
check(cli($master)[0]['job'] === 'fixture_calendar', 'Calendar schedule was not executed');
check((new DateTimeImmutable('@' . $scheduler->settings($calendar)['next_at']))->setTimezone($tz)->format('H:i') === '09:15', 'Calendar schedule lost its configured time');
echo "Manual deduplication, pause and resume, overdue indicators, and calendar and one-time schedules passed.\n";

$concurrent = addJob($db, 'fixture_concurrent', '5 min', time() - 20);
script($jobRoot, 'fixture_concurrent', 'file_put_contents(__DIR__ . "/concurrent.log", "run\n", FILE_APPEND); usleep(500000); return [];');
$firstTick = startScript($master);
waitForFile($jobRoot . '/concurrent.log');
check(cli($master) === [] && cli($legacy, ['fixture_concurrent']) === [], 'Concurrent trigger crossed a scheduler lock');
check(completeScript($firstTick)[0]['status'] === 'Success' && count(file($jobRoot . '/concurrent.log')) === 1, 'Concurrent attempts duplicated the job');

$failure = addJob($db, 'fixture_failure', null, null);
$timeout = addJob($db, 'fixture_timeout', null, null);
$after = addJob($db, 'fixture_after', null, null);
script($jobRoot, 'fixture_failure', 'if (!is_file(__DIR__ . "/failed.log")) { touch(__DIR__ . "/failed.log"); throw new RuntimeException("fixture failure"); } return [];');
script($jobRoot, 'fixture_timeout', 'sleep(30); touch(__DIR__ . "/timeout-completed.log"); return [];');
script($jobRoot, 'fixture_after', 'return ["large" => str_repeat("x", 200000)];');
$scheduler->setSchedule($failure, ['type' => 'manual', 'retries' => 1], 1);
$scheduler->setSchedule($timeout, ['type' => 'manual', 'timeout' => 1], 1);
foreach ([$failure, $timeout, $after] as $jobId) {
    $scheduler->requestManual($jobId);
}
$started = microtime(true);
$results = array_column(cli($master, [], 1), null, 'job');
check(microtime(true) - $started < 8 && !is_file($jobRoot . '/timeout-completed.log'), 'Timeout did not bound the worker');
check($results['fixture_failure']['status'] === 'Failure' && $results['fixture_timeout']['outcome'] === 'timeout'
    && $results['fixture_after']['status'] === 'Success' && !empty($results['fixture_after']['payload']['output_omitted']),
    'A failed worker blocked the following job, or its large output was incorrectly treated as a failure');
$state = $scheduler->settings($failure)['state'];
check($state['retry']['attempt'] === 2 && $state['retry']['due'] >= time() + 55, 'Retry was not delayed');
$state['retry']['due'] = time() - 1;
$db->query('UPDATE s_config SET s_config_value = :value WHERE s_config_handle = :handle',
    ['handle' => 'rad_queue_job_' . $failure, 'value' => json_encode($state, JSON_THROW_ON_ERROR)]);
$retry = cli($master)[0];
check($retry['status'] === 'Success' && $retry['trigger'] === 'retry' && $retry['attempt'] === 2
    && $retry['execution_key'] === $results['fixture_failure']['execution_key'], 'Retry changed the original execution identity');
check(empty($scheduler->settings($timeout)['state']['retry']), 'Timed out job retried without consent');

$orphan = addJob($db, 'fixture_orphan', null, null);
script($jobRoot, 'fixture_orphan', 'declare(ticks=0); file_put_contents(__DIR__ . "/orphan.log", "run\n", FILE_APPEND); sleep(20); return [];');
$scheduler->setSchedule($orphan, ['type' => 'manual', 'timeout' => 3], 1);
$scheduler->requestManual($orphan);
$lostMaster = startScript($master);
waitForFile($jobRoot . '/orphan.log');
proc_terminate($lostMaster[0], 9);
foreach ($lostMaster[1] as $pipe) {
    fclose($pipe);
}
proc_close($lostMaster[0]);
check(cli($master) === [] && isset($scheduler->settings($orphan)['state']['claim']), 'A living orphan worker lost its exclusion lock');
usleep(3300000);
check(cli($master) === [] && ($scheduler->settings($orphan)['state']['last']['outcome'] ?? '') === 'interrupted'
    && count(file($jobRoot . '/orphan.log')) === 1, 'Crash recovery did not record interruption or repeated its side effects');
cursor($db, $interval, time() - 10);
check(cli($master, ['--deactivate']) === ['mode' => 'legacy'], 'Could not roll back master ownership');
check(cli($master) === [] && cli($legacy, ['fixture_interval'])[0]['status'] === 'Success', 'Rollback did not return ownership to the legacy runner');
putenv('RAD_QUEUE_PHP_BINARY=/missing-php-queue-test');
check(cli($legacy, ['fixture_interval'])[0]['status'] === 'Success', 'Legacy fallback without a compatible CLI failed');
putenv('RAD_QUEUE_PHP_BINARY');
check(cli($master, ['--activate']) === ['mode' => 'master'], 'Could not restore master ownership after rollback');
check(tableDefinitions($db) === $schema, 'The queue or configuration schema changed.');
echo "Concurrency, hard timeout, failure isolation, opt-in retry, orphan recovery, and rollback passed.\n";
