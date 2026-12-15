<?php
declare(strict_types=1);

namespace Core\Sys;

final class QueueScheduler
{
    private const LOCK = "CONCAT('rad.queue.', SHA1(DATABASE()))";
    private const MODE = 'rad_queue_master';
    private const JOB_PREFIX = 'rad_queue_job_';
    private const MAX_RUNTIME = 50;
    private const MAX_ATTEMPTS_PER_TICK = 20;
    private const COLUMNS = 'id, livestatus, s_queue_title, s_queue_script_name, s_execution_frequency,
        s_queue_status, s_error_message, UNIX_TIMESTAMP(s_last_executed) AS last_at,
        UNIX_TIMESTAMP(s_next_execution) AS next_at';

    public function __construct(
        private Database $db,
        private Logger $logger,
        private array $config,
        private QueueService $queue,
    ) {}

    public static function validName(string $name): bool
    {
        return preg_match('/^[A-Za-z0-9_-]+$/D', $name) === 1
            && strtolower($name) !== 'queue_jobs_master';
    }

    public function timezone(): \DateTimeZone
    {
        return new \DateTimeZone($this->config['sys']['timezone'] ?? 'UTC');
    }

    public function masterStatus(): array
    {
        $state = $this->read(self::MODE);
        $state['enabled'] ??= false;
        $state['stale'] = $state['enabled'] && time() - (int)($state['heartbeat'] ?? 0) >= 180;
        return $state;
    }

    public function switchMode(bool $enabled): array
    {
        return $this->edit(function () use ($enabled): array {
            $state = $this->read(self::MODE);
            if ($enabled) {
                $paths = $this->paths();
                if ($paths === null) {
                    throw new \RuntimeException('A verified PHP CLI with proc_open, pcntl, and posix is required.');
                }
                $this->queue->ensureBuiltinJobs();
                $changed = empty($state['enabled']);
                $state['paths'] = $paths;
                if ($changed) {
                    $state['activated_at'] = time();
                    unset($state['heartbeat'], $state['finished_at'], $state['outcome']);
                }
            } else {
                // Recover or wait for orphan workers before permitting legacy triggers again.
                $jobs = $this->jobs();
                $this->recover($jobs);
                foreach ($this->states() as $stateForJob) {
                    if (isset($stateForJob['claim'])) {
                        throw new \RuntimeException('A job is still running. Wait for it to finish before enabling legacy triggers.');
                    }
                }
            }
            $state['enabled'] = $enabled;
            $this->write(self::MODE, $state);
            return ['mode' => $enabled ? 'master' : 'legacy'];
        });
    }

    public function dryRun(): array
    {
        $now = time();
        $jobs = $this->jobs();
        $state = $this->masterStatus();
        return [
            'mode' => $state['enabled'] ? 'master' : 'legacy',
            'dry_run' => true,
            'eligible' => array_map(static fn (array $job): array => [
                'id' => (int)$job['id'], 'job' => $job['s_queue_script_name'],
                'trigger' => $job['trigger'], 'scheduled_at' => gmdate(DATE_ATOM, $job['due']),
            ], $this->eligible($jobs, $now)),
            'issues' => array_values(array_map(static fn (array $job): array => [
                'id' => (int)$job['id'], 'job' => $job['s_queue_script_name'], 'issue' => $job['issue'],
            ], array_filter($jobs, static fn (array $job): bool => $job['issue'] !== null))),
        ];
    }

    public function tick(bool $master, ?string $legacyName = null): array
    {
        $started = hrtime(true);
        if (!$this->lock(self::LOCK)) {
            return [];
        }
        try {
            $mode = $this->read(self::MODE);
            if ((bool)($mode['enabled'] ?? false) !== $master) {
                return [];
            }
            $paths = $this->paths($mode['paths']['php'] ?? null);
            if ($master && $paths === null) {
                throw new \RuntimeException('Unable to verify the PHP CLI or the private queue scripts.');
            }
            if ($master) {
                $mode['heartbeat'] = time();
                $mode['paths'] = $paths;
                $mode['outcome'] = 'running';
                $this->write(self::MODE, $mode);
            }
            $this->queue->ensureBuiltinJobs();
            $jobs = $this->jobs();
            $recovered = $this->recover($jobs);
            $results = [];
            $jobs = $this->eligible($recovered ? $this->jobs() : $jobs, time(), $legacyName, !$master);
            foreach (array_slice($jobs, 0, self::MAX_ATTEMPTS_PER_TICK) as $job) {
                $timeout = $job['policy']['timeout'];
                if ((hrtime(true) - $started) / 1e9 + $timeout + 1 >= self::MAX_RUNTIME) {
                    break;
                }
                $claim = $this->claim($job);
                if ($claim === null) {
                    continue;
                }
                try {
                    if ($paths !== null) {
                        $result = $this->child($paths, ['--worker', (string)$job['id'], $claim['token'], (string)$timeout], $timeout);
                    } else {
                        // Older HTTP/CLI hosts can retain their legacy runner until a compatible CLI is available.
                        $attemptStarted = hrtime(true);
                        $result = $this->worker((int)$job['id'], $claim['token'], true)
                            + ['duration' => round((hrtime(true) - $attemptStarted) / 1e9, 3)];
                    }
                } catch (\Throwable $error) {
                    $result = ['status' => 'Failure', 'error' => $error->getMessage(), 'duration' => 0];
                }
                // A worker orphaned by a signal may still own its lock. Leave its claim for recovery.
                if ($this->lock($this->jobLock($claim['name']))) {
                    try {
                        $results[] = $this->finish((int)$job['id'], $claim, $result);
                    } finally {
                        $this->unlock($this->jobLock($claim['name']));
                    }
                }
            }
            if ($master) {
                $this->refreshDashboard($paths, $mode, $started);
                $mode['finished_at'] = time();
                $mode['outcome'] = $recovered || in_array('Failure', array_column($results, 'status'), true)
                    ? 'completed with failures' : 'completed';
                $this->write(self::MODE, $mode);
            }
            return $results;
        } finally {
            $this->unlock(self::LOCK);
        }
    }

    public function legacyDashboard(): bool
    {
        if (!$this->lock(self::LOCK)) {
            return false;
        }
        try {
            return empty($this->read(self::MODE)['enabled']) && $this->queue->refreshDashboard();
        } finally {
            $this->unlock(self::LOCK);
        }
    }

    public function worker(int $id, string $token, bool $legacy = false): array
    {
        $state = $this->read(self::JOB_PREFIX . $id);
        $claim = $state['claim'] ?? [];
        $name = $claim['name'] ?? '';
        if (($claim['token'] ?? null) !== $token || !self::validName($name) || !$this->lock($this->jobLock($name))) {
            throw new \RuntimeException('The queue attempt no longer owns its claim.');
        }
        try {
            $current = $this->read(self::JOB_PREFIX . $id);
            $job = $this->db->query('SELECT livestatus, s_queue_script_name FROM s_queue WHERE id = :id', ['id' => $id])[0] ?? [];
            if (($current['claim']['token'] ?? null) !== $token
                || ($job['livestatus'] ?? null) !== '1' || $job['s_queue_script_name'] !== $name) {
                throw new \RuntimeException('The queue attempt no longer owns an active job.');
            }
            return $this->queue->executeJob($name, $claim['slot'], $id . ':' . $claim['key'], $legacy);
        } finally {
            $this->unlock($this->jobLock($name));
        }
    }

    public static function watchdog(int $timeout): void
    {
        // The independent watchdog also bounds native calls if the tick process dies.
        $worker = getmypid();
        $watchdog = pcntl_fork();
        if ($watchdog === -1 || $worker === false) {
            throw new \RuntimeException('Unable to start the queue watchdog.');
        }
        if ($watchdog === 0) {
            $deadline = hrtime(true) + (int)(1e9 * $timeout) + 100_000_000;
            while (posix_getppid() === $worker && hrtime(true) < $deadline) {
                usleep(50_000);
            }
            if (posix_getppid() === $worker) {
                posix_kill($worker, SIGKILL);
            }
            exit(0);
        }
        pcntl_async_signals(true);
        pcntl_signal(SIGALRM, static fn () => exit(124));
        pcntl_alarm($timeout);
    }

    public function jobs(): array
    {
        $rows = $this->db->query('SELECT ' . self::COLUMNS . ' FROM s_queue ORDER BY id');
        $states = $this->states();
        $registered = array_filter($rows, static fn (array $job): bool => $job['livestatus'] !== '2');
        $counts = array_count_values(array_map(static fn (array $job): string => strtolower((string)$job['s_queue_script_name']), $registered));
        foreach ($rows as &$job) {
            $job['state'] = $states[(int)$job['id']] ?? [];
            $job['policy'] = $job['state']['policy'] ?? $this->legacyPolicy($job);
            $job['schedule_label'] = QueueSchedule::describe($job['policy']);
            $name = (string)$job['s_queue_script_name'];
            $job['issue'] = match (true) {
                !self::validName($name) => 'Invalid or reserved script name',
                ($counts[strtolower($name)] ?? 0) > 1 => 'Duplicate registration',
                !$this->queue->jobExists($name) => 'Script missing or outside the private job directory',
                default => null,
            };
            $job['s_next_execution'] = $this->formatTime($job['next_at']);
            $job['s_last_executed'] = $this->formatTime($job['last_at']);
            $pending = $this->due($job, time());
            $job['overdue'] = $job['livestatus'] === '1' && !isset($job['state']['claim'])
                && $pending !== null && (int)$pending['due'] <= time() - 120;
        }
        unset($job);
        return $rows;
    }

    public function settings(int $id): array
    {
        foreach ($this->jobs() as $job) {
            if ((int)$job['id'] === $id) {
                return $job;
            }
        }
        throw new \RuntimeException('Queue job not found.', 404);
    }

    public function setSchedule(int $id, array $input, int $actor): void
    {
        $this->edit(function () use ($id, $input, $actor): void {
            $job = $this->settings($id);
            $state = $job['state'];
            $this->assertEditable($job);
            $now = time();
            $policy = QueueSchedule::fromInput($input, $this->timezone(), $now, $job['policy']['at'] ?? null);
            $due = $job['next_at'];
            $old = $job['policy'];
            if (array_diff_key($policy, ['timeout' => true, 'retries' => true])
                !== array_diff_key($old, ['timeout' => true, 'retries' => true])) {
                $due = QueueSchedule::first($policy, $now);
                unset($state['retry']);
            }
            if ($policy['retries'] === 0 || ($state['retry']['attempt'] ?? 1) > $policy['retries'] + 1) {
                unset($state['retry']);
            }
            $state['policy'] = $policy;
            $this->transaction(function () use ($id, $actor, $policy, $due, $state): void {
                $this->db->query('UPDATE s_queue SET s_execution_frequency = :frequency, s_next_execution = FROM_UNIXTIME(:due),
                    updatedby = :actor, updatestamp = CURRENT_TIMESTAMP WHERE id = :id', [
                    'frequency' => $policy['interval'] ?? null, 'due' => $due, 'id' => $id, 'actor' => $actor,
                ]);
                $this->write(self::JOB_PREFIX . $id, $state);
            });
        });
    }

    public function setActive(int $id, bool $active, int $actor): void
    {
        $this->edit(function () use ($id, $active, $actor): void {
            $job = $this->settings($id);
            $this->assertEditable($job, $active);
            $state = $job['state'];
            $status = $active ? '1' : '3';
            $this->transaction(function () use ($id, $actor, $status, $state): void {
                $this->db->query('UPDATE s_queue SET livestatus = :status, updatedby = :actor,
                    updatestamp = CURRENT_TIMESTAMP WHERE id = :id', ['status' => $status, 'actor' => $actor, 'id' => $id]);
                if ($status === '3' && (isset($state['manual']) || isset($state['retry']))) {
                    unset($state['manual'], $state['retry']);
                    $this->write(self::JOB_PREFIX . $id, $state);
                }
            });
        });
    }

    public function requestManual(int $id): void
    {
        $this->edit(function () use ($id): void {
            $job = $this->settings($id);
            $this->assertEditable($job);
            if ($job['livestatus'] !== '1') {
                throw new \RuntimeException('Activate this job before requesting a run.');
            }
            $state = $job['state'];
            if (!isset($state['manual'])) {
                $state['manual'] = time();
                $this->write(self::JOB_PREFIX . $id, $state);
            }
        });
    }

    public function edit(callable $operation): mixed
    {
        if (!$this->lock(self::LOCK)) {
            throw new \RuntimeException('The scheduler is running. Try again after this tick finishes.');
        }
        try {
            return $operation();
        } finally {
            $this->unlock(self::LOCK);
        }
    }

    public function cronCommand(): ?string
    {
        $paths = $this->paths($this->masterStatus()['paths']['php'] ?? null);
        if ($paths === null) {
            return null;
        }
        return '* * * * * ' . escapeshellarg($paths['php']) . ' ' . escapeshellarg($paths['master']);
    }

    private function legacyPolicy(array $job): array
    {
        $frequency = $job['s_execution_frequency'] ?? '';
        $policy = isset(QueueSchedule::MINUTES[$frequency]) ? ['type' => 'interval', 'interval' => $frequency] : ['type' => 'manual'];
        return $policy + ['timeout' => 20, 'retries' => 0];
    }

    private function formatTime(mixed $timestamp): ?string
    {
        return $timestamp !== null
            ? (new \DateTimeImmutable('@' . $timestamp))->setTimezone($this->timezone())->format('Y-m-d H:i:s T')
            : null;
    }

    private function due(array $job, int $now, bool $legacy = false): ?array
    {
        $state = $job['state'];
        if (isset($state['retry'])) {
            $retry = $state['retry'];
            // Keep newer occurrences parked while retrying their predecessor.
            return ['trigger' => 'retry', 'due' => $retry['due']];
        }
        $next = $job['next_at'];
        if ($next === null && !isset($state['policy']) && ($job['policy']['type'] === 'interval' || $legacy)) {
            $next = $job['last_at'] === null ? $now : (int)$job['last_at'];
        }
        if ($next !== null && (int)$next <= $now) {
            return ['trigger' => 'scheduled', 'due' => (int)$next];
        }
        if (isset($state['manual'])) {
            return ['trigger' => 'manual', 'due' => (int)$state['manual']];
        }
        return $next === null ? null : ['trigger' => 'scheduled', 'due' => (int)$next];
    }

    private function eligible(array $jobs, int $now, ?string $named = null, bool $legacy = false): array
    {
        $due = [];
        foreach ($jobs as $job) {
            if ($job['livestatus'] !== '1' || $job['issue'] !== null || isset($job['state']['claim'])
                || ($named !== null && strcasecmp($named, $job['s_queue_script_name']) !== 0)) {
                continue;
            }
            $candidate = $this->due($job, $now, $legacy);
            if ($candidate !== null && $candidate['due'] <= $now) {
                $due[] = $job + $candidate;
            } elseif ($named !== null && !isset($job['state']['retry'])) {
                $due[] = $job + ['trigger' => 'manual', 'due' => $now];
            }
        }
        usort($due, static fn (array $a, array $b): int => [$a['due'], (int)$a['id']] <=> [$b['due'], (int)$b['id']]);
        return $due;
    }

    private function claim(array $job): ?array
    {
        $id = (int)$job['id'];
        $state = $job['state'];
        $name = $job['s_queue_script_name'];
        $jobLock = $this->jobLock($name);
        if (!$this->lock($jobLock)) {
            return null;
        }
        try {
            $now = time();
            $retry = $job['trigger'] === 'retry' ? $state['retry'] : [];
            $claim = [
                'token' => bin2hex(random_bytes(24)), 'name' => $name,
                'key' => $retry['key'] ?? bin2hex(random_bytes(12)),
                'slot' => $retry['slot'] ?? $job['due'], 'attempt' => $retry['attempt'] ?? 1,
                'trigger' => $job['trigger'], 'started' => $now, 'retries' => $job['policy']['retries'],
            ];
            $next = $job['trigger'] === 'scheduled' ? QueueSchedule::after($job['policy'], $job['due'], $now) : $job['next_at'];
            return $this->transaction(function () use ($id, $name, $state, $claim, $next, $job): ?array {
                // Use a row lock because manual and one-time claims can leave the cursor unchanged.
                $rows = $this->db->query('SELECT id FROM s_queue WHERE id = :id AND livestatus = \'1\'
                    AND s_queue_script_name = :name AND UNIX_TIMESTAMP(s_next_execution) <=> :expected FOR UPDATE',
                    ['id' => $id, 'name' => $name, 'expected' => $job['next_at']]);
                $liveState = $this->read(self::JOB_PREFIX . $id);
                if ($rows === [] || $liveState !== $state) {
                    return null;
                }
                unset($liveState['retry']);
                if ($claim['trigger'] !== 'retry') {
                    unset($liveState['manual']);
                }
                $liveState['claim'] = $claim;
                $this->write(self::JOB_PREFIX . $id, $liveState);
                $this->db->query('UPDATE s_queue SET s_next_execution = FROM_UNIXTIME(:next) WHERE id = :id', ['id' => $id, 'next' => $next]);
                return $claim;
            });
        } finally {
            $this->unlock($jobLock);
        }
    }

    private function recover(array $jobs): int
    {
        $count = 0;
        $byId = array_column($jobs, null, 'id');
        foreach ($this->states() as $id => $state) {
            $claim = $state['claim'] ?? null;
            if ($claim === null || !$this->lock($this->jobLock($claim['name']))) {
                continue;
            }
            try {
                $job = $byId[$id] ?? [];
                if (($job['livestatus'] ?? null) !== '1' || ($job['s_queue_script_name'] ?? null) !== $claim['name']) {
                    $claim['retries'] = 0;
                }
                $this->finish($id, $claim, [
                    'status' => 'Failure', 'error' => 'Previous scheduler stopped before recording an outcome.',
                    'duration' => 0, 'outcome' => 'interrupted',
                ]);
                $count++;
            } finally {
                $this->unlock($this->jobLock($claim['name']));
            }
        }
        return $count;
    }

    private function finish(int $id, array $claim, array $result): array
    {
        $result += ['duration' => 0, 'error' => null, 'payload' => []];
        $result += [
            'job' => $claim['name'], 'job_id' => $id, 'trigger' => $claim['trigger'], 'attempt' => $claim['attempt'],
            'scheduled_at' => gmdate(DATE_ATOM, $claim['slot']), 'execution_key' => $id . ':' . $claim['key'],
        ];
        $this->transaction(function () use ($id, $claim, &$result): void {
            $state = $this->read(self::JOB_PREFIX . $id);
            if (($state['claim']['token'] ?? null) !== $claim['token']) {
                throw new \RuntimeException('The queue claim changed before completion.');
            }
            unset($state['claim']);
            if ($result['status'] === 'Failure' && $claim['attempt'] <= $claim['retries']) {
                $state['retry'] = [
                    'due' => time() + 60 * (2 ** ($claim['attempt'] - 1)), 'key' => $claim['key'],
                    'slot' => $claim['slot'], 'attempt' => $claim['attempt'] + 1,
                ];
                $result['retry_at'] = gmdate(DATE_ATOM, $state['retry']['due']);
            }
            $state['last'] = array_diff_key($result, ['payload' => true]);
            $this->db->query('UPDATE s_queue SET s_last_executed = FROM_UNIXTIME(:started),
                s_queue_status = :status, s_error_message = :error WHERE id = :id', [
                'started' => $claim['started'], 'status' => $result['status'], 'error' => $result['error'], 'id' => $id,
            ]);
            $this->write(self::JOB_PREFIX . $id, $state);
        });
        $this->logger->logQueue('queue_run', $result);
        return $result;
    }

    private function refreshDashboard(array $paths, array &$mode, int $started): void
    {
        $interval = (int)($this->config['sys']['home_dashboard_cache_ttl'] ?? 0);
        if ($interval <= 0 || time() - ($mode['dashboard_attempt'] ?? 0) < max(60, $interval)
            || (hrtime(true) - $started) / 1e9 + 11 >= self::MAX_RUNTIME
            || !class_exists(HomeDashboardService::class) || !is_dir($this->config['dir']['admin'] ?? '')) {
            return;
        }
        $mode['dashboard_attempt'] = time();
        try {
            $mode['dashboard'] = $this->child($paths, ['--dashboard-worker'], 10)['status'];
        } catch (\Throwable) {
            $mode['dashboard'] = 'Failure';
        }
    }

    private function assertEditable(array $job, bool $checkScript = true): void
    {
        if ($job['livestatus'] === '2' || isset($job['state']['claim']) || ($checkScript && $job['issue'] !== null)) {
            throw new \RuntimeException('This job is archived, running, or has a registration problem.');
        }
    }

    private function states(): array
    {
        $rows = $this->db->query("SELECT s_config_handle, s_config_value FROM s_config WHERE s_config_handle LIKE :prefix ESCAPE '!'",
            ['prefix' => 'rad!_queue!_job!_%']);
        $states = [];
        foreach ($rows as $row) {
            $handle = $row['s_config_handle'];
            if (str_starts_with($handle, self::JOB_PREFIX) && ctype_digit(substr($handle, strlen(self::JOB_PREFIX)))) {
                $states[(int)substr($handle, strlen(self::JOB_PREFIX))] = $this->decode($row['s_config_value']);
            }
        }
        return $states;
    }

    private function read(string $handle): array
    {
        $rows = $this->db->query('SELECT s_config_value FROM s_config WHERE s_config_handle = :handle', ['handle' => $handle]);
        return $rows === [] ? [] : $this->decode($rows[0]['s_config_value']);
    }

    private function decode(?string $value): array
    {
        $state = json_decode((string)$value, true, 32, JSON_THROW_ON_ERROR);
        if (!is_array($state)) {
            throw new \RuntimeException('Invalid queue state in the database.');
        }
        return $state;
    }

    private function write(string $handle, array $state): void
    {
        // Operational state is excluded from the public system and application configuration.
        $this->db->query("INSERT INTO s_config (s_config_handle, s_config_value, livestatus) VALUES (:handle, :value, '0')
            ON DUPLICATE KEY UPDATE s_config_value = VALUES(s_config_value)",
            ['handle' => $handle, 'value' => json_encode($state, JSON_THROW_ON_ERROR | JSON_INVALID_UTF8_SUBSTITUTE)]);
    }

    private function transaction(callable $operation): mixed
    {
        $this->db->query('START TRANSACTION');
        try {
            $result = $operation();
            $this->db->query('COMMIT');
            return $result;
        } catch (\Throwable $error) {
            $this->db->query('ROLLBACK');
            throw $error;
        }
    }

    private function jobLock(string $name): string
    {
        return "CONCAT('rad.queue.job.', SHA1(CONCAT(DATABASE(), ':', '" . sha1(strtolower($name)) . "')))";
    }

    private function lock(string $expression): bool
    {
        return (int)($this->db->query("SELECT GET_LOCK($expression, 0) AS acquired")[0]['acquired'] ?? 0) === 1;
    }

    private function unlock(string $expression): void
    {
        $this->db->query("SELECT RELEASE_LOCK($expression)");
    }

    private function paths(?string $recorded = null): ?array
    {
        $root = realpath($this->config['dir']['rad'] ?? '');
        if ($root === false) {
            return null;
        }
        $master = realpath($root . '/bin/queue_jobs_master.php');
        $runner = realpath($root . '/bin/queue.php');
        if ($master !== $root . '/bin/queue_jobs_master.php' || $runner !== $root . '/bin/queue.php'
            || !is_readable($master) || !is_readable($runner) || preg_match('/[%\r\n]/', $master)) {
            return null;
        }
        $explicit = getenv('RAD_QUEUE_PHP_BINARY') ?: ($this->config['deployment']['queue_php_binary'] ?? null);
        $candidates = $explicit !== null ? [$explicit] : [PHP_BINARY, $recorded, PHP_BINDIR . '/php'];
        foreach (array_unique(array_filter($candidates, 'is_string')) as $candidate) {
            $php = str_starts_with($candidate, '/') ? realpath($candidate) : false;
            if ($php === false || !is_file($php) || !is_executable($php) || preg_match('/[%\r\n]/', $php)) {
                continue;
            }
            if (($php === PHP_BINARY && PHP_SAPI === 'cli' && self::supportsWorkers()) || $this->probe($php)) {
                return ['php' => $php, 'master' => $master, 'runner' => $runner];
            }
        }
        return null;
    }

    private const WORKER_FUNCTIONS = ['proc_open', 'pcntl_fork', 'pcntl_alarm', 'posix_getppid', 'posix_kill'];

    private static function supportsWorkers(): bool
    {
        return count(array_filter(self::WORKER_FUNCTIONS, 'function_exists')) === count(self::WORKER_FUNCTIONS);
    }

    private function probe(string $php): bool
    {
        $check = 'if(PHP_SAPI === "cli" && count(array_filter(' . var_export(self::WORKER_FUNCTIONS, true)
            . ', "function_exists")) === ' . count(self::WORKER_FUNCTIONS) . ') echo "ok";';
        $result = $this->process([$php, '-r', $check], 2, 1);
        return $result['exit'] === 0 && $result['output'] === 'ok';
    }

    private function child(array $paths, array $arguments, int $timeout): array
    {
        $started = hrtime(true);
        $process = $this->process([$paths['php'], $paths['runner'], ...$arguments], $timeout, 3);
        $result = json_decode($process['output'], true);
        if ($process['exit'] === 0 && is_array($result) && in_array($result['status'] ?? '', ['Success', 'Failure'], true)) {
            return $result + ['duration' => round((hrtime(true) - $started) / 1e9, 3)];
        }
        $timedOut = $process['exit'] === 124;
        return [
            'status' => 'Failure', 'outcome' => $timedOut ? 'timeout' : 'worker_error',
            'error' => $timedOut ? 'Queue worker exceeded its time limit.' : 'Queue worker exited without a valid result.',
            'duration' => round((hrtime(true) - $started) / 1e9, 3),
        ];
    }

    private function process(array $command, int $timeout, int $resultFd): array
    {
        $failure = ['exit' => 1, 'output' => ''];
        if (!function_exists('proc_open')) {
            return $failure;
        }
        $descriptors = [
            0 => ['file', '/dev/null', 'r'], 1 => ['file', '/dev/null', 'w'], 2 => ['file', '/dev/null', 'w'],
        ];
        $descriptors[$resultFd] = ['pipe', 'w'];
        $process = @proc_open($command, $descriptors, $pipes, $this->config['dir']['rad']);
        if (!is_resource($process)) {
            return $failure;
        }
        $pipe = $pipes[$resultFd];
        stream_set_blocking($pipe, false);
        $deadline = hrtime(true) + (int)(1e9 * $timeout);
        $output = '';
        try {
            do {
                $output .= stream_get_contents($pipe, 65536);
                $status = proc_get_status($process);
                if (strlen($output) > 131072 || ($status['running'] && hrtime(true) >= $deadline)) {
                    proc_terminate($process, 9);
                    return ['exit' => strlen($output) > 131072 ? 1 : 124, 'output' => ''];
                }
                if ($status['running']) {
                    usleep(10000);
                }
            } while ($status['running']);
            $output .= stream_get_contents($pipe, 65536);
            return ['exit' => $status['exitcode'], 'output' => strlen($output) <= 131072 ? $output : ''];
        } finally {
            fclose($pipe);
            proc_close($process);
        }
    }
}
