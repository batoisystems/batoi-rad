<?php
namespace Core\Sys;

class HomeDashboardService {
    private const LOG_TIMESTAMP = '/^\[(\d{4}-\d{2}-\d{2} \d{2}:\d{2}:\d{2})\]:/';
    private $config;
    private $workspaceService;
    private $db;

    public function __construct(array $config, WorkspaceService $workspaceService, $db = null) {
        $this->config = $config;
        $this->workspaceService = $workspaceService;
        $this->db = $db;
    }

    /** @phpstan-impure Reads the current on-disk snapshot. */
    public static function readSnapshot(array $config): ?array {
        $path = self::snapshotPath($config);
        if ($path === null || !is_file($path) || !is_readable($path)) {
            return null;
        }
        $stream = @fopen($path, 'rb');
        if ($stream === false) {
            return null;
        }

        try {
            $raw = stream_get_contents($stream);
            $stat = fstat($stream);
        } finally {
            fclose($stream);
        }

        $snapshot = json_decode($raw === false ? '' : $raw, true);
        if (!is_string($snapshot['generated_at'] ?? null) || $stat === false) {
            return null;
        }
        $ttl = (int)($config['sys']['home_dashboard_cache_ttl'] ?? 0);
        $snapshot['stale'] = time() - $stat['mtime'] > ($ttl > 0 ? max(30, $ttl) : 120);
        return $snapshot;
    }

    public function refreshSnapshot(): bool {
        $path = self::snapshotPath($this->config);
        if ($path === null) {
            throw new \RuntimeException('Dashboard snapshot directory is not configured.');
        }
        $directory = dirname($path);
        if (!is_dir($directory) && !@mkdir($directory, 0700, true) && !is_dir($directory)) {
            throw new \RuntimeException('Unable to create the dashboard snapshot directory.');
        }
        $lock = @fopen($path . '.lock', 'c');
        if ($lock === false) {
            throw new \RuntimeException('Unable to open the dashboard refresh lock.');
        }

        try {
            if (!flock($lock, LOCK_EX | LOCK_NB, $wouldBlock)) {
                if ($wouldBlock) {
                    return false;
                }
                throw new \RuntimeException('Unable to lock the dashboard snapshot.');
            }
            $this->storeSnapshot($path, $this->buildSnapshot());
            return true;
        } finally {
            fclose($lock);
        }
    }

    private function buildSnapshot(): array {
        $latestDay = $this->findLatestLogDay();
        $dailySeries = $this->buildDailySeries();
        $latest = $dailySeries[0] ?? [];
        $metrics = [
            'counts' => array_intersect_key($latest, array_flip(['access', 'error', 'sql'])),
            'date' => $latest['date'] ?? null,
        ];
        $operations = $this->buildOperationalSummary($latestDay);
        $acSummary = $this->buildAccessControlSummary();
        $bindingIntegrity = $this->buildBindingIntegrity();
        $logHealth = $this->buildLogHealth($latestDay);

        $workspaceSummaries = $this->workspaceService->listSummaries();
        $topWorkspaces = array_slice($workspaceSummaries, 0, 5);
        $topWorkspaces = $this->attachOwnerInfo($topWorkspaces);

        return [
            'metrics' => $metrics,
            'top_workspaces' => $topWorkspaces,
            'log_date' => $latestDay,
            'daily_series' => $dailySeries,
            'operations' => $operations,
            'ac_summary' => $acSummary,
            'binding_integrity' => $bindingIntegrity,
            'log_health' => $logHealth,
            'generated_at' => (new \DateTimeImmutable('now'))->format('Y-m-d H:i:s'),
        ];
    }

    private function findLatestLogDay(): ?array {
        $base = rtrim($this->config['dir']['log'] ?? '', '/');
        if ($base === '' || !is_dir($base)) {
            return null;
        }
        $years = glob($base . '/*', GLOB_ONLYDIR) ?: [];
        rsort($years);
        foreach ($years as $yearPath) {
            $months = glob($yearPath . '/*', GLOB_ONLYDIR) ?: [];
            rsort($months);
            foreach ($months as $monthPath) {
                $days = glob($monthPath . '/*', GLOB_ONLYDIR) ?: [];
                rsort($days);
                foreach ($days as $dayPath) {
                    if (!$this->dayHasLogs($dayPath)) {
                        continue;
                    }
                    $day = basename($dayPath);
                    $month = basename($monthPath);
                    $year = basename($yearPath);
                    return [
                        'year' => $year,
                        'month' => $month,
                        'day' => $day,
                        'path' => $dayPath,
                    ];
                }
            }
        }
        return null;
    }

    private static function snapshotPath(array $config): ?string {
        $directory = rtrim((string)($config['dir']['data_temp'] ?? ''), '/');
        return $directory === '' ? null : $directory . '/home-dashboard-redacted.json';
    }

    private function storeSnapshot(string $path, array $snapshot): void {
        $data = json_encode($snapshot, JSON_INVALID_UTF8_SUBSTITUTE | JSON_THROW_ON_ERROR);
        $temporary = @tempnam(dirname($path), 'home-dashboard-');
        if ($temporary === false) {
            throw new \RuntimeException('Unable to stage the dashboard snapshot.');
        }

        try {
            if (dirname($temporary) !== dirname($path)
                || @file_put_contents($temporary, $data) !== strlen($data)
                || !@rename($temporary, $path)
            ) {
                throw new \RuntimeException('Unable to publish the dashboard snapshot.');
            }
        } finally {
            if (is_file($temporary)) {
                @unlink($temporary);
            }
        }
    }

    private function buildLogHealth(?array $latestDay): array {
        $base = rtrim($this->config['dir']['log'] ?? '', '/');
        $health = [
            'log_dir' => $base,
            'log_dir_exists' => $base !== '' && is_dir($base),
            'latest_day_found' => $latestDay !== null,
            'access_log_exists' => false,
            'error_log_exists' => false,
            'sql_log_exists' => false,
        ];
        if ($latestDay) {
            $health['access_log_exists'] = $this->dayHasLogKind($latestDay['path'], 'access');
            $health['error_log_exists'] = $this->dayHasLogKind($latestDay['path'], 'error');
            $health['sql_log_exists'] = $this->dayHasLogKind($latestDay['path'], 'sql');
        }
        return $health;
    }

    private function dayHasLogs(string $dayPath): bool {
        foreach (['access', 'error', 'sql'] as $kind) {
            if ($this->dayHasLogKind($dayPath, $kind)) {
                return true;
            }
        }
        return false;
    }

    private function dayHasLogKind(string $dayPath, string $kind): bool {
        if (is_file($dayPath . '/' . $kind . '.log')) {
            return true;
        }
        $hourFiles = glob($dayPath . '/*/' . $kind . '.log');
        return !empty($hourFiles);
    }

    private function getLogFilesForDay(string $dayPath, string $kind): array {
        $files = glob($dayPath . '/*/' . $kind . '.log') ?: [];
        $legacy = $dayPath . '/' . $kind . '.log';
        if (is_file($legacy)) {
            $files[] = $legacy;
        }
        return $files;
    }

    private function countLogLinesForDay(string $dayPath, string $kind): int {
        $files = $this->getLogFilesForDay($dayPath, $kind);
        $count = 0;
        foreach ($files as $file) {
            $count += $this->countLogLines($file);
        }
        return $count;
    }
    private function buildDailySeries(int $limit = 7): array {
        $base = rtrim($this->config['dir']['log'] ?? '', '/');
        if ($base === '' || !is_dir($base)) {
            return [];
        }
        $series = [];
        $years = glob($base . '/*', GLOB_ONLYDIR) ?: [];
        rsort($years);
        foreach ($years as $yearPath) {
            $months = glob($yearPath . '/*', GLOB_ONLYDIR) ?: [];
            rsort($months);
            foreach ($months as $monthPath) {
                $days = glob($monthPath . '/*', GLOB_ONLYDIR) ?: [];
                rsort($days);
                foreach ($days as $dayPath) {
                    if (!$this->dayHasLogs($dayPath)) {
                        continue;
                    }
                    $dateLabel = sprintf('%s-%s-%s',
                        basename($yearPath),
                        basename($monthPath),
                        basename($dayPath)
                    );
                    $counts = ['access' => 0, 'error' => 0, 'sql' => 0];
                    foreach (array_keys($counts) as $kind) {
                        $counts[$kind] = $this->countLogLinesForDay($dayPath, $kind);
                    }
                    $series[] = [
                        'date' => $dateLabel,
                        'access' => $counts['access'],
                        'error' => $counts['error'],
                        'sql' => $counts['sql'],
                    ];
                    if (count($series) >= $limit) {
                        break 3;
                    }
                }
            }
        }
        return $series;
    }

    private function buildOperationalSummary(?array $latestDay): ?array {
        if (!$this->db) {
            return null;
        }

        // Keep only display categories and timestamps. Messages and payloads stay on their dedicated screens.
        $rows = $this->db->query(
            "SELECT createstamp, s_action FROM s_activity
             WHERE livestatus != '0' AND s_action != 'access' AND createstamp IS NOT NULL
             ORDER BY createstamp DESC, id DESC LIMIT 6"
        );
        $activity = [];
        foreach ($rows as $row) {
            $activity[] = [
                'timestamp' => $row['createstamp'],
                'type' => match ($row['s_action']) {
                    'create', 'insert', 'add' => 'created',
                    'update', 'edit', 'save' => 'updated',
                    'archive' => 'archived',
                    default => 'event',
                },
            ];
        }
        $byNewest = static fn (array $a, array $b): int => strcmp($b['timestamp'], $a['timestamp']);
        if ($latestDay) {
            $activity = array_merge($activity, $this->readLogEvents($latestDay['path'], 'error'));
        }
        usort($activity, $byNewest);
        $activity = array_slice($activity, 0, 6);
        if ($latestDay && count($activity) < 6) {
            // Fill the list from the access log even when the activity ingestion job is behind.
            $requests = $this->readLogEvents($latestDay['path'], 'access');
            usort($requests, $byNewest);
            $activity = array_merge($activity, array_slice($requests, 0, 6 - count($activity)));
            usort($activity, $byNewest);
        }

        $failedJobs = $this->db->query(
            "SELECT COUNT(*) AS total FROM s_queue WHERE livestatus = '1' AND s_queue_status = 'Failure'"
        );
        $migrationService = new MigrationService(
            $this->config, $this->db, new Logger($this->config['dir']['log']), initializeLedger: false
        );
        $upgrades = array_filter(
            $migrationService->status(),
            static fn (array $row): bool => !in_array($row['status'], ['applied', 'baseline'], true) || !$row['checksum_valid']
        );

        return [
            'activity' => $activity,
            'failed_jobs' => (int)($failedJobs[0]['total'] ?? 0),
            'upgrades_requiring_review' => count($upgrades),
        ];
    }

    private function readLogEvents(string $dayPath, string $kind): array {
        $events = [];
        foreach ($this->getLogFilesForDay($dayPath, $kind) as $file) {
            foreach ($this->readLogTail($file, 6) as $line) {
                if (preg_match(self::LOG_TIMESTAMP, $line, $matches)) {
                    $events[] = ['timestamp' => $matches[1], 'type' => $kind];
                }
            }
        }
        return $events;
    }

    private function buildAccessControlSummary(): array {
        if (!$this->db) {
            return [
                'users_missing_primary' => 0,
                'private_ms_unbound' => 0,
                'private_route_unbound' => 0,
                'memberships_missing_role' => 0,
                'memberships_ms_missing_ms' => 0,
                'roles_missing_default_route' => 0,
            ];
        }

        $missingPrimaryRow = $this->db->query(
            "SELECT COUNT(*) AS c
             FROM s_entity
             WHERE s_type = 'U'
               AND livestatus = '1'
               AND (s_nonsaas_role_id IS NULL OR s_nonsaas_role_id = 0)"
        );
        $missingPrimary = (int)($missingPrimaryRow[0]['c'] ?? 0);

        $privateMsRow = $this->db->query(
            "SELECT COUNT(*) AS c
             FROM s_ms m
             LEFT JOIN s_permission_binding b
               ON b.s_object_type = 'ms'
              AND b.s_object_id = m.id
              AND b.livestatus != '0'
             WHERE m.livestatus = '1'
               AND (m.s_scope IS NULL OR LOWER(m.s_scope) <> 'global')
               AND b.id IS NULL"
        );
        $privateMsUnbound = (int)($privateMsRow[0]['c'] ?? 0);

        $privateRouteRow = $this->db->query(
            "SELECT COUNT(*) AS c
             FROM s_msroute r
             INNER JOIN s_ms m ON m.id = r.s_ms_id
             LEFT JOIN s_permission_binding b
               ON b.s_object_type = 'route'
              AND b.s_object_id = r.id
              AND b.livestatus != '0'
             WHERE r.livestatus = '1'
               AND m.livestatus = '1'
               AND (m.s_scope IS NULL OR LOWER(m.s_scope) <> 'global')
               AND b.id IS NULL"
        );
        $privateRouteUnbound = (int)($privateRouteRow[0]['c'] ?? 0);

        $missingRoleRow = $this->db->query(
            "SELECT COUNT(*) AS c
             FROM s_space_membership
             WHERE livestatus = '1'
               AND (s_role_id IS NULL OR s_role_id = 0)"
        );
        $membershipsMissingRole = (int)($missingRoleRow[0]['c'] ?? 0);

        $missingMsRow = $this->db->query(
            "SELECT COUNT(*) AS c
             FROM s_space_membership
             WHERE livestatus = '1'
               AND s_scope_level = 'ms'
               AND (s_ms_id IS NULL OR s_ms_id = 0)"
        );
        $membershipsMsMissingMs = (int)($missingMsRow[0]['c'] ?? 0);

        $missingDefaultRouteRow = $this->db->query(
            "SELECT COUNT(*) AS c
             FROM s_role
             WHERE livestatus = '1'
               AND (s_default_route_id IS NULL OR s_default_route_id = 0)"
        );
        $rolesMissingDefaultRoute = (int)($missingDefaultRouteRow[0]['c'] ?? 0);

        return [
            'users_missing_primary' => $missingPrimary,
            'private_ms_unbound' => $privateMsUnbound,
            'private_route_unbound' => $privateRouteUnbound,
            'memberships_missing_role' => $membershipsMissingRole,
            'memberships_ms_missing_ms' => $membershipsMsMissingMs,
            'roles_missing_default_route' => $rolesMissingDefaultRoute,
        ];
    }

    /**
     * Detect unbound routes/controllers (missing microservice association).
     * Returns counts and offending IDs for surfacing in RAD Admin home.
     */
    private function buildBindingIntegrity(): array {
        if (!$this->db) {
            return [
                'routes_unbound' => 0,
                'controllers_unbound' => 0,
                'route_ids' => [],
                'controller_ids' => [],
            ];
        }

        $routes = $this->db->query(
            "SELECT id FROM s_msroute
             WHERE (s_ms_id IS NULL OR s_ms_id = 0)
               AND livestatus = '1'"
        );
        $controllers = $this->db->query(
            "SELECT id FROM s_mscontroller
             WHERE (s_ms_id IS NULL OR s_ms_id = 0)
               AND livestatus = '1'"
        );

        return [
            'routes_unbound' => count($routes),
            'controllers_unbound' => count($controllers),
            'route_ids' => array_map(fn($r) => (int)$r['id'], $routes),
            'controller_ids' => array_map(fn($r) => (int)$r['id'], $controllers),
        ];
    }

    private function readLogTail(string $file, int $maxLines): array {
        if (!is_file($file) || $maxLines <= 0) {
            return [];
        }

        try {
            $log = new \SplFileObject($file, 'r');
        } catch (\RuntimeException $e) {
            return [];
        }

        $log->seek(PHP_INT_MAX);
        $lastLine = $log->key();
        $startLine = max($lastLine - $maxLines + 1, 0);
        $log->seek($startLine);

        $lines = [];
        while (!$log->eof()) {
            $line = trim((string)$log->fgets());
            if ($line !== '') {
                $lines[] = $line;
            }
        }

        if (count($lines) > $maxLines) {
            $lines = array_slice($lines, -1 * $maxLines);
        }

        return $lines;
    }

    private function countLogLines(string $file): int {
        if (!is_file($file)) {
            return 0;
        }
        try {
            $log = new \SplFileObject($file, 'r');
        } catch (\RuntimeException $e) {
            return 0;
        }

        $count = 0;
        while (!$log->eof()) {
            if (preg_match(self::LOG_TIMESTAMP, (string)$log->current())) {
                $count++;
            }
            $log->next();
        }

        return $count;
    }

    private function attachOwnerInfo(array $workspaces): array {
        if (!$this->db || empty($workspaces)) {
            return $workspaces;
        }
        $ownerIds = [];
        foreach ($workspaces as $workspace) {
            if (!empty($workspace['s_owner_entity_id'])) {
                $ownerIds[] = (int)$workspace['s_owner_entity_id'];
            }
        }
        $ownerIds = array_values(array_unique(array_filter($ownerIds)));
        if (empty($ownerIds)) {
            return $workspaces;
        }
        $placeholders = [];
        $params = [];
        foreach ($ownerIds as $index => $id) {
            $placeholder = ':oid' . $index;
            $placeholders[] = $placeholder;
            $params[$placeholder] = $id;
        }
        $sql = sprintf(
            "SELECT id, s_name, s_identity FROM s_entity WHERE id IN (%s)",
            implode(',', $placeholders)
        );
        $rows = $this->db->query($sql, $params);
        $map = [];
        foreach ($rows as $row) {
            $map[(int)$row['id']] = [
                'name' => $row['s_name'] ?? '',
                'identity' => $row['s_identity'] ?? '',
            ];
        }
        foreach ($workspaces as &$workspace) {
            $ownerId = (int)($workspace['s_owner_entity_id'] ?? 0);
            $owner = $map[$ownerId] ?? null;
            if ($owner) {
                $workspace['owner_name'] = $owner['name'];
                $workspace['owner_identity'] = $owner['identity'];
            }
        }
        unset($workspace);
        return $workspaces;
    }
}
