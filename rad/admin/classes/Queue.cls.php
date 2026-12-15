<?php
namespace RadAdmin;
use DateTime;
use Core\Sys\QueueSchedule;
use Core\Sys\QueueScheduler;
use Core\Sys\QueueService;

class Queue {
    private $runData = [];
    private $db;
    private $errorHandler;
    private $versionService;

    public function __construct(array $runData) {
        $this->runData = $runData;
        $this->db = $runData['db'];
        $this->errorHandler = $runData['errorHandler'];
        $this->versionService = new \Core\Sys\FileVersionService($runData['config'] ?? [], function () {
            $entity = $this->runData['entity'] ?? [];
            return $entity['s_name'] ?? $entity['s_identity'] ?? $entity['s_email'] ?? 'RAD Admin';
        });
    }

    public function view() {
        return $this->overview();
    }

    public function overview() {
        if (!$this->canViewQueue()) {
            throw new \Exception('Access denied.', 403);
        }

        $scheduler = $this->scheduler();
        $queues = $scheduler->jobs();
        $date = $this->sanitizeDate($this->runData['request']->get['date'] ?? date('Y-m-d'));
        $history = $this->readQueueLog($date);
        $stats = $this->buildStats($history);

        $this->runData['route']['h1'] = 'Queue Overview';
        $this->runData['route']['meta_title'] = 'Queue Overview';
        $this->runData['route']['breadcrumb'] = [
            'Governance' => $this->runData['route']['rad_admin_url'] . '/governance/changelog',
            'Queue Overview' => '',
        ];

        $this->runData['data']['queues'] = $queues;
        $this->runData['data']['can_run'] = $this->canRunQueue();
        $this->runData['data']['history'] = $history;
        $this->runData['data']['date'] = $date;
        $this->runData['data']['date_options'] = $this->getAvailableLogDates();
        $this->runData['data']['stats'] = $stats;
        $this->runData['data']['scheduler'] = $scheduler->masterStatus();
        return $this->runData;
    }

    public function jobs() {
        if (!$this->canViewQueue()) {
            throw new \Exception('Access denied.', 403);
        }
        $svc = new QueueService($this->db, $this->runData['logger'], $this->runData['config']);

        $this->runData['route']['h1'] = 'Queue Jobs';
        $this->runData['route']['meta_title'] = 'Queue Jobs';
        $this->runData['route']['breadcrumb'] = [
            'Governance' => $this->runData['route']['rad_admin_url'] . '/governance/changelog',
            'Queue Overview' => $this->runData['route']['rad_admin_url'] . '/queue/overview',
            'Queue Jobs' => '',
        ];
        $queues = $this->loadQueues();
        $builtins = $svc->builtinJobs();
        $this->runData['data']['queues'] = $this->decorateQueues($queues, $builtins);
        $this->runData['data']['can_schedule'] = $this->canManageSchedule();
        $this->runData['data']['can_run'] = $this->canRunQueue();
        $this->runData['data']['can_edit_code'] = $this->privileges()->canAccessCodeTools() && $this->canManageQueue();
        $this->runData['data']['job_root'] = $this->resolveJobRoot();
        $this->runData['data']['builtin_jobs'] = $builtins;
        return $this->runData;
    }

    public function history() {
        if (!$this->canViewQueue()) {
            throw new \Exception('Access denied.', 403);
        }
        $date = $this->sanitizeDate($this->runData['request']->get['date'] ?? date('Y-m-d'));
        $rangeDays = max(1, (int)($this->runData['request']->get['range_days'] ?? 1));
        $jobFilter = trim((string)($this->runData['request']->get['job'] ?? ''));
        $page = max(1, (int)($this->runData['request']->get['page'] ?? 1));
        $perPage = (int)($this->runData['request']->get['per_page'] ?? 0);
        if ($perPage === 0) {
            $perPage = $this->getProfilePerPage(25);
        } elseif ($this->isAllowedPerPage($perPage)) {
            $this->saveProfilePerPage($perPage);
        } else {
            $perPage = 25;
        }
        $perPage = max(10, min(200, $perPage));

        $history = $this->readQueueLogRange($date, $rangeDays);
        if ($jobFilter !== '') {
            $history = array_values(array_filter($history, function ($entry) use ($jobFilter) {
                $ctx = $entry['context'] ?? [];
                return isset($ctx['job']) && $ctx['job'] === $jobFilter;
            }));
        }
        $svc = new QueueService($this->db, $this->runData['logger'], $this->runData['config']);
        $builtins = $svc->builtinJobs();
        $total = count($history);
        $pages = max(1, (int)ceil($total / $perPage));
        if ($page > $pages) {
            $page = $pages;
        }
        $offset = ($page - 1) * $perPage;
        $pagedHistory = array_slice($history, $offset, $perPage);
        $summary = $this->buildHistorySummary($history);

        $this->runData['route']['h1'] = 'Queue History';
        $this->runData['route']['meta_title'] = 'Queue History';
        $this->runData['route']['breadcrumb'] = [
            'Governance' => $this->runData['route']['rad_admin_url'] . '/governance/changelog',
            'Queue Overview' => $this->runData['route']['rad_admin_url'] . '/queue/overview',
            'Queue History' => '',
        ];
        $this->runData['data']['history'] = $pagedHistory;
        $this->runData['data']['date'] = $date;
        $this->runData['data']['range_days'] = $rangeDays;
        $this->runData['data']['job_filter'] = $jobFilter;
        $this->runData['data']['date_options'] = $this->getAvailableLogDates();
        $this->runData['data']['job_options'] = $this->loadJobOptions();
        $this->runData['data']['builtin_jobs'] = $builtins;
        $this->runData['data']['history_total'] = $total;
        $this->runData['data']['page'] = $page;
        $this->runData['data']['per_page'] = $perPage;
        $this->runData['data']['pages'] = $pages;
        $this->runData['data']['summary'] = $summary;
        return $this->runData;
    }

    public function add() {
        if (!$this->canManageQueue()) {
            throw new \Exception('Access denied.', 403);
        }
        $this->runData['route']['h1'] = 'Create Queue Job';
        $this->runData['route']['meta_title'] = 'Create Queue Job';
        $this->runData['route']['breadcrumb'] = [
            'Governance' => $this->runData['route']['rad_admin_url'] . '/governance/changelog',
            'Queue Jobs' => $this->runData['route']['rad_admin_url'] . '/queue/jobs',
            'Create Job' => '',
        ];
        $this->runData['data']['form'] = [
            'mode' => 'create',
            's_queue_title' => '',
            's_queue_script_name' => '',
            's_execution_frequency' => '5 min',
            'livestatus' => '1',
            'code' => $this->defaultJobTemplate(),
        ];
        $this->runData['data']['frequencies'] = $this->getFrequencyOptions();
        $this->runData['data']['versions'] = [];
        $this->runData['data']['job_root'] = $this->resolveJobRoot();
        return $this->runData;
    }

    public function edit() {
        if (!$this->canManageQueue()) {
            throw new \Exception('Access denied.', 403);
        }
        $scriptName = $this->sanitizeScriptName($this->runData['route']['pathparts'][3] ?? '');
        if ($scriptName === '') {
            throw new \Exception('Job not found', 404);
        }
        $rows = $this->db->select('s_queue', ['s_queue_script_name' => $scriptName], true);
        if (empty($rows)) {
            throw new \Exception('Job not found', 404);
        }
        $job = $rows[0];
        $svc = new QueueService($this->db, $this->runData['logger'], $this->runData['config']);
        $builtins = $svc->builtinJobs();
        $isBuiltin = in_array($scriptName, $builtins, true);
        if ($isBuiltin) {
            header('Location: ' . $this->runData['route']['rad_admin_url'] . '/queue/viewone/' . $scriptName);
            exit;
        }
        $code = $isBuiltin ? $this->loadBuiltinPreview($scriptName) : $this->readJobCode($scriptName);
        $versions = $isBuiltin ? [] : $this->versionService->listVersions('queuejob', $scriptName);

        $this->runData['route']['h1'] = 'Edit Queue Job';
        $this->runData['route']['meta_title'] = 'Edit Queue Job';
        $this->runData['route']['breadcrumb'] = [
            'Governance' => $this->runData['route']['rad_admin_url'] . '/governance/changelog',
            'Queue Jobs' => $this->runData['route']['rad_admin_url'] . '/queue/jobs',
            $job['s_queue_title'] ?? $scriptName => '',
        ];
        $this->runData['data']['form'] = array_merge($job, [
            'mode' => 'edit',
            'code' => $code,
            'is_builtin' => $isBuiltin,
        ]);
        $this->runData['data']['frequencies'] = $this->getFrequencyOptions();
        $this->runData['data']['versions'] = $versions;
        $this->runData['data']['job_root'] = $this->resolveJobRoot();
        $this->runData['data']['builtin_jobs'] = $builtins;
        return $this->runData;
    }

    public function viewone() {
        if (!$this->canViewQueue()) {
            throw new \Exception('Access denied.', 403);
        }
        $scriptName = $this->sanitizeScriptName($this->runData['route']['pathparts'][3] ?? '');
        if ($scriptName === '') {
            throw new \Exception('Job not found', 404);
        }
        $rows = $this->db->select('s_queue', ['s_queue_script_name' => $scriptName], true);
        if (empty($rows)) {
            throw new \Exception('Job not found', 404);
        }
        $job = $rows[0];
        $svc = new QueueService($this->db, $this->runData['logger'], $this->runData['config']);
        $builtins = $svc->builtinJobs();
        $isBuiltin = in_array($scriptName, $builtins, true);
        $code = $isBuiltin ? $this->loadBuiltinPreview($scriptName) : $this->readJobCode($scriptName);

        $this->runData['route']['h1'] = 'Queue Job';
        $this->runData['route']['meta_title'] = 'Queue Job';
        $this->runData['route']['breadcrumb'] = [
            'Governance' => $this->runData['route']['rad_admin_url'] . '/governance/changelog',
            'Queue Jobs' => $this->runData['route']['rad_admin_url'] . '/queue/jobs',
            $job['s_queue_title'] ?? $scriptName => '',
        ];
        $this->runData['data']['job'] = $job;
        $this->runData['data']['code'] = $code;
        $this->runData['data']['is_builtin'] = $isBuiltin;
        $this->runData['data']['job_root'] = $this->resolveJobRoot();
        return $this->runData;
    }

    public function save() {
        if (!$this->canManageQueue()) {
            throw new \Exception('Access denied.', 403);
        }
        if (strtoupper($this->runData['request']->method) !== 'POST') {
            header('Location: ' . $this->runData['route']['rad_admin_url'] . '/queue/jobs');
            exit;
        }

        $scriptName = $this->sanitizeScriptName($this->runData['request']->post['s_queue_script_name'] ?? '');
        $title = trim((string)($this->runData['request']->post['s_queue_title'] ?? ''));
        $frequency = trim((string)($this->runData['request']->post['s_execution_frequency'] ?? ''));
        $livestatus = ($this->runData['request']->post['livestatus'] ?? '1') === '1' ? '1' : '0';
        $code = (string)($this->runData['request']->post['code'] ?? '');
        $note = trim((string)($this->runData['request']->post['version_note'] ?? ''));

        if ($scriptName === '') {
            $this->runData['request']->setAlert('Script name is required (letters, numbers, dashes, underscores).', 'danger');
            header('Location: ' . $this->runData['route']['rad_admin_url'] . '/queue/add');
            exit;
        }
        $svc = new QueueService($this->db, $this->runData['logger'], $this->runData['config']);
        if (in_array($scriptName, $svc->builtinJobs(), true)) {
            $this->runData['request']->setAlert('Built-in jobs cannot be edited.', 'warning');
            header('Location: ' . $this->runData['route']['rad_admin_url'] . '/queue/edit/' . $scriptName);
            exit;
        }

        try {
            $this->scheduler()->edit(function () use ($scriptName, $title, $frequency, $livestatus, $code, $note): void {
                $existing = $this->db->select('s_queue', ['s_queue_script_name' => $scriptName], true);
                if (count($existing) > 1) {
                    throw new \RuntimeException('Resolve the duplicate queue registrations before editing this script.');
                }
                if ($existing === [] && !in_array($frequency, $this->getFrequencyOptions(), true)) {
                    throw new \RuntimeException('Invalid execution frequency.');
                }
                if ($existing !== [] && isset($this->scheduler()->settings((int)$existing[0]['id'])['state']['claim'])) {
                    throw new \RuntimeException('This job is still running. Try again after it finishes.');
                }
                $entityId = (int)($this->runData['entity']['id'] ?? 1);
                $this->ensureJobDirectory();
                if (!$this->writeJobCode($scriptName, $code)) {
                    throw new \RuntimeException('Unable to save job code to filesystem.');
                }
                $snapshotMeta = ['note' => $note];
                if ($note !== '') {
                    $snapshotMeta['force'] = true;
                }
                $this->versionService->snapshot('queuejob', $scriptName, $code, $snapshotMeta);
                if ($existing === []) {
                    $this->db->query("INSERT INTO s_queue (uid, livestatus, createdby, createstamp, s_queue_title,
                        s_queue_script_name, s_execution_frequency, s_next_execution)
                        VALUES (UUID(), :status, :actor, CURRENT_TIMESTAMP, :title, :name, :frequency, FROM_UNIXTIME(:next))",
                        ['status' => $livestatus, 'actor' => $entityId, 'title' => $title !== '' ? $title : $scriptName,
                         'name' => $scriptName, 'frequency' => $frequency, 'next' => time() + QueueSchedule::MINUTES[$frequency] * 60]);
                } else {
                    $row = $existing[0];
                    $this->db->update('s_queue', ['s_queue_title' => $title !== '' ? $title : $row['s_queue_title']],
                        ['id' => (int)$row['id']], ['updatedby' => $entityId]);
                }
                $this->runData['request']->setAlert('Queue job saved.', 'success');
            });
        } catch (\RuntimeException $error) {
            $this->runData['request']->setAlert($error->getMessage(), 'danger');
        }
        header('Location: ' . $this->runData['route']['rad_admin_url'] . '/queue/edit/' . $scriptName);
        exit;
    }

    public function downloadversion() {
        if (!$this->canManageQueue()) {
            throw new \Exception('Access denied.', 403);
        }
        $scriptName = $this->sanitizeScriptName($this->runData['route']['pathparts'][3] ?? '');
        $versionId = $this->sanitizeVersionId($this->runData['route']['pathparts'][4] ?? '');
        if ($scriptName === '' || $versionId === '') {
            throw new \Exception('Invalid version request', 404);
        }
        $version = $this->versionService->fetchVersion('queuejob', $scriptName, $versionId);
        if (!$version) {
            throw new \Exception('Version not found', 404);
        }
        header('Content-Type: text/plain');
        header('Content-Disposition: attachment; filename="queue-' . $scriptName . '-' . $versionId . '.php"');
        echo $version['content'] ?? '';
        exit;
    }

    public function diffversion() {
        if (!$this->canManageQueue()) {
            throw new \Exception('Access denied.', 403);
        }
        $scriptName = $this->sanitizeScriptName($this->runData['route']['pathparts'][3] ?? '');
        $versionId = $this->sanitizeVersionId($this->runData['route']['pathparts'][4] ?? '');
        if ($scriptName === '' || $versionId === '') {
            throw new \Exception('Invalid version request', 404);
        }
        $current = $this->readJobCode($scriptName);
        $diff = $this->versionService->diff('queuejob', $scriptName, $versionId, $current);
        $version = $this->versionService->fetchVersion('queuejob', $scriptName, $versionId);

        $this->runData['route']['h1'] = 'Queue Job Diff';
        $this->runData['route']['meta_title'] = 'Queue Job Diff';
        $this->runData['route']['breadcrumb'] = [
            'Governance' => $this->runData['route']['rad_admin_url'] . '/governance/changelog',
            'Queue Jobs' => $this->runData['route']['rad_admin_url'] . '/queue/jobs',
            'Diff' => '',
        ];
        $this->runData['route']['backlink'] = $this->runData['route']['rad_admin_url'] . '/queue/edit/' . $scriptName;
        $this->runData['data']['diff'] = [
            'job' => $scriptName,
            'version' => $version,
            'diff' => $diff,
        ];
        return $this->runData;
    }

    public function restoreversion() {
        if (!$this->canManageQueue()) {
            throw new \Exception('Access denied.', 403);
        }
        $scriptName = $this->sanitizeScriptName($this->runData['route']['pathparts'][3] ?? '');
        $versionId = $this->sanitizeVersionId($this->runData['route']['pathparts'][4] ?? '');
        $redirect = $this->runData['route']['rad_admin_url'] . '/queue/edit/' . $scriptName;
        if ($scriptName === '' || $versionId === '' || strtoupper($this->runData['request']->method) !== 'POST') {
            header('Location: ' . $redirect);
            exit;
        }
        $version = $this->versionService->fetchVersion('queuejob', $scriptName, $versionId);
        if (!$version) {
            $this->runData['request']->setAlert('Version not found.', 'danger');
            header('Location: ' . $redirect);
            exit;
        }
        try {
            $this->scheduler()->edit(function () use ($scriptName, $version, $versionId): void {
                $rows = $this->db->selectColumns('s_queue', ['id'], ['s_queue_script_name' => $scriptName]);
                if (count($rows) !== 1 || isset($this->scheduler()->settings((int)$rows[0]['id'])['state']['claim'])) {
                    throw new \RuntimeException('This job is running or its registration is ambiguous.');
                }
                if (!$this->writeJobCode($scriptName, $version['content'] ?? '')) {
                    throw new \RuntimeException('Failed to restore version.');
                }
                $this->versionService->snapshot('queuejob', $scriptName, $version['content'] ?? '', ['note' => 'Restored version ' . $versionId]);
                $this->runData['request']->setAlert('Version restored successfully.', 'success');
            });
        } catch (\RuntimeException $error) {
            $this->runData['request']->setAlert($error->getMessage(), 'danger');
        }
        header('Location: ' . $redirect);
        exit;
    }

    public function cron() {
        if (!$this->canViewQueue()) {
            throw new \Exception('Access denied.', 403);
        }
        $scheduler = $this->scheduler();
        $this->runData['route']['h1'] = 'Cron Setup';
        $this->runData['route']['meta_title'] = 'Cron Setup';
        $this->runData['route']['breadcrumb'] = [
            'Governance' => $this->runData['route']['rad_admin_url'] . '/governance/changelog',
            'Queue Overview' => $this->runData['route']['rad_admin_url'] . '/queue/overview',
            'Cron Setup' => '',
        ];
        $this->runData['data']['cron_command'] = $scheduler->cronCommand();
        $this->runData['data']['scheduler'] = $scheduler->masterStatus();
        return $this->runData;
    }

    public function schedule() {
        if (!$this->canManageSchedule()) {
            throw new \Exception('Access denied.', 403);
        }
        $id = (int)($this->runData['route']['pathparts'][3] ?? 0);
        $scheduler = $this->scheduler();
        $job = $scheduler->settings($id);
        if ($this->runData['request']->method === 'POST') {
            $post = $this->runData['request']->post;
            $actor = (int)($this->runData['entity']['id'] ?? 0);
            try {
                switch ($post['action'] ?? '') {
                    case 'save':
                        $scheduler->setSchedule($id, $post, $actor);
                        $message = 'Queue schedule saved.';
                        break;
                    case 'pause':
                        $scheduler->setActive($id, false, $actor);
                        $message = 'Queue job paused.';
                        break;
                    case 'activate':
                        $scheduler->setActive($id, true, $actor);
                        $message = 'Queue job active.';
                        break;
                    default:
                        throw new \InvalidArgumentException('Select a queue action.');
                }
                $this->runData['request']->setAlert($message, 'success');
            } catch (\RuntimeException | \InvalidArgumentException $error) {
                $this->runData['request']->setAlert($error->getMessage(), 'danger');
            }
            header('Location: ' . $this->runData['route']['rad_admin_url'] . '/queue/schedule/' . $id, true, 303);
            exit;
        }

        $this->runData['route']['h1'] = 'Job Schedule';
        $this->runData['route']['meta_title'] = 'Job Schedule';
        $this->runData['route']['breadcrumb'] = [
            'Queue Jobs' => $this->runData['route']['rad_admin_url'] . '/queue/jobs',
            $job['s_queue_title'] => '',
        ];
        $this->runData['data']['job'] = $job;
        $this->runData['data']['frequencies'] = $this->getFrequencyOptions();
        $this->runData['data']['timezone'] = $scheduler->timezone();
        $this->runData['data']['can_run'] = $this->canRunQueue();
        return $this->runData;
    }

    public function run() {
        if ($this->runData['request']->method !== 'POST') {
            throw new \Exception('This operation requires POST.', 405);
        }
        if (!$this->canRunQueue()) {
            throw new \Exception('Access denied.', 403);
        }
        try {
            $scheduler = $this->scheduler();
            $id = (int)($this->runData['request']->post['job_id'] ?? 0);
            if ($id === 0) {
                // Accept the previous Admin form field during an upgrade.
                $name = (string)($this->runData['request']->post['job'] ?? '');
                foreach ($scheduler->jobs() as $candidate) {
                    if ($candidate['s_queue_script_name'] === $name) {
                        $id = (int)$candidate['id'];
                        break;
                    }
                }
            }
            $scheduler->requestManual($id);
            $message = 'Manual execution requested. Check Queue History for the outcome.';
            $severity = 'success';
            if (empty($scheduler->masterStatus()['enabled'])) {
                $job = $scheduler->settings($id);
                $result = $scheduler->tick(false, $job['s_queue_script_name'])[0] ?? null;
                if ($result !== null) {
                    $severity = $result['status'] === 'Success' ? 'success' : 'danger';
                    $message = $severity === 'success' ? 'Queue job executed.' : 'Queue job failed. Check Queue History for details.';
                }
            }
            $this->runData['request']->setAlert($message, $severity);
        } catch (\RuntimeException $error) {
            $this->runData['request']->setAlert($error->getMessage(), 'danger');
        }
        header('Location: ' . $this->runData['route']['rad_admin_url'] . '/queue/jobs', true, 303);
        exit;
    }

    private function scheduler(): QueueScheduler {
        return (new QueueService($this->db, $this->runData['logger'], $this->runData['config']))->scheduler();
    }

    private function loadQueues(): array {
        return $this->scheduler()->jobs();
    }

    private function privileges(): \Core\Sys\PrivilegeService {
        return new \Core\Sys\PrivilegeService($this->runData['config'] ?? [], $this->runData['entity'] ?? []);
    }

    private function canManageSchedule(): bool {
        return $this->privileges()->can('idm_manage') || ($this->canManageQueue() && $this->privileges()->canAccessCodeTools());
    }

    private function canRunQueue(): bool {
        return $this->privileges()->can('idm_manage') && $this->privileges()->canAccessCodeTools();
    }

    private function loadJobOptions(): array {
        $rows = $this->db->select('s_queue', [], true, ['s_queue_script_name' => 'ASC']);
        $jobs = [];
        foreach ($rows as $row) {
            if (!empty($row['s_queue_script_name'])) {
                $jobs[] = $row['s_queue_script_name'];
            }
        }
        return array_values(array_unique($jobs));
    }

    private function buildStats(array $history): array {
        $stats = [
            'total' => 0,
            'success' => 0,
            'failure' => 0,
            'avg_duration' => null,
            'last_run' => null,
            'last_success' => null,
            'last_failure' => null,
            'trend' => [],
        ];
        if (empty($history)) {
            return $stats;
        }
        $durations = [];
        foreach ($history as $entry) {
            $stats['total']++;
            $ctx = $entry['context'] ?? [];
            $status = strtolower((string)($ctx['status'] ?? ''));
            $timestamp = $entry['timestamp'] ?? null;
            if ($stats['last_run'] === null && $timestamp) {
                $stats['last_run'] = $timestamp;
            }
            if ($status === 'success') {
                $stats['success']++;
                if ($stats['last_success'] === null && $timestamp) {
                    $stats['last_success'] = $timestamp;
                }
            } elseif ($status === 'failure') {
                $stats['failure']++;
                if ($stats['last_failure'] === null && $timestamp) {
                    $stats['last_failure'] = $timestamp;
                }
            }
            if (!empty($ctx['duration'])) {
                $durations[] = (float)$ctx['duration'];
            }
            if (count($stats['trend']) < 12) {
                $stats['trend'][] = [
                    'status' => $status,
                    'duration' => (float)($ctx['duration'] ?? 0),
                ];
            }
        }
        if (!empty($durations)) {
            $stats['avg_duration'] = round(array_sum($durations) / count($durations), 3);
        }
        return $stats;
    }

    private function buildHistorySummary(array $history): array {
        $summary = [
            'total' => 0,
            'success' => 0,
            'failure' => 0,
            'other' => 0,
            'avg_duration' => null,
            'last_run' => null,
            'by_job' => [],
            'chart' => [
                'status' => ['labels' => [], 'values' => []],
                'jobs' => ['labels' => [], 'values' => []],
            ],
        ];
        if (empty($history)) {
            return $summary;
        }
        $durations = [];
        foreach ($history as $entry) {
            $summary['total']++;
            $ctx = $entry['context'] ?? [];
            $status = strtolower((string)($ctx['status'] ?? 'other'));
            if ($summary['last_run'] === null && !empty($entry['timestamp'])) {
                $summary['last_run'] = $entry['timestamp'];
            }
            if ($status === 'success') {
                $summary['success']++;
            } elseif ($status === 'failure') {
                $summary['failure']++;
            } else {
                $summary['other']++;
            }
            if (!empty($ctx['duration'])) {
                $durations[] = (float)$ctx['duration'];
            }
            $job = $ctx['job'] ?? 'unknown';
            $summary['by_job'][$job] = ($summary['by_job'][$job] ?? 0) + 1;
        }
        if (!empty($durations)) {
            $summary['avg_duration'] = round(array_sum($durations) / count($durations), 3);
        }
        arsort($summary['by_job']);
        $topJobs = array_slice($summary['by_job'], 0, 6, true);
        $summary['chart']['status'] = [
            'labels' => ['Success', 'Failure', 'Other'],
            'values' => [$summary['success'], $summary['failure'], $summary['other']],
        ];
        $summary['chart']['jobs'] = [
            'labels' => array_keys($topJobs),
            'values' => array_values($topJobs),
        ];
        return $summary;
    }

    private function canManageQueue(): bool {
        $entityId = (int)($this->runData['entity']['id'] ?? $this->runData['entity']['entity_id'] ?? 0);
        if ($entityId === 1) {
            return true;
        }
        $priv = new \Core\Sys\PrivilegeService($this->runData['config'] ?? [], $this->runData['entity'] ?? []);
        if ($priv->can('idm_manage')) {
            return true;
        }
        $role = $priv->role();
        return in_array($role, ['system_admin', 'access_admin', 'developer'], true);
    }

    private function canViewQueue(): bool {
        $entityId = (int)($this->runData['entity']['id'] ?? $this->runData['entity']['entity_id'] ?? 0);
        if ($entityId === 1) {
            return true;
        }
        if (!empty($this->runData['entity']['is_logged_in'])) {
            return true;
        }
        $priv = new \Core\Sys\PrivilegeService($this->runData['config'] ?? [], $this->runData['entity'] ?? []);
        $role = $priv->role();
        if (in_array($role, ['system_admin', 'access_admin', 'developer', 'analyst'], true)) {
            return true;
        }
        if ($priv->can('idm_view')) {
            return true;
        }
        return $priv->can('view');
    }

    private function sanitizeDate(string $date): string {
        $dateObj = DateTime::createFromFormat('Y-m-d', $date);
        if ($dateObj === false) {
            return date('Y-m-d');
        }
        return $dateObj->format('Y-m-d');
    }

    private function readQueueLog(string $date): array {
        $date = $this->sanitizeDate($date);
        [$year, $month, $day] = explode('-', $date);
        $month = str_pad($month, 2, '0', STR_PAD_LEFT);
        $day = str_pad($day, 2, '0', STR_PAD_LEFT);
        $base = rtrim($this->runData['config']['dir']['log'] ?? '', '/');
        $dayDir = $base . '/' . $year . '/' . $month . '/' . $day;
        if (!is_dir($dayDir)) {
            return [];
        }
        $files = glob($dayDir . '/*/queue.log') ?: [];
        $legacy = $dayDir . '/queue.log';
        if (is_file($legacy)) {
            $files[] = $legacy;
        }
        $entries = [];
        foreach ($files as $file) {
            $lines = $this->readLogTail($file, 200);
            foreach ($lines as $line) {
                if (!preg_match('/^\[(.*?)\]:\s*(\{.*\})$/', trim($line), $matches)) {
                    continue;
                }
                $payload = json_decode($matches[2], true);
                if (!is_array($payload)) {
                    continue;
                }
                $entries[] = [
                    'timestamp' => $matches[1],
                    'message' => $payload['message'] ?? '',
                    'context' => $payload['context'] ?? [],
                ];
            }
        }
        usort($entries, function ($a, $b) {
            return strcmp($b['timestamp'], $a['timestamp']);
        });
        return $entries;
    }

    private function readQueueLogRange(string $endDate, int $rangeDays): array {
        $rangeDays = max(1, $rangeDays);
        if ($rangeDays === 1) {
            return $this->readQueueLog($endDate);
        }
        $end = \DateTime::createFromFormat('Y-m-d', $this->sanitizeDate($endDate)) ?: new \DateTime();
        $entries = [];
        for ($i = 0; $i < $rangeDays; $i++) {
            $day = (clone $end)->modify('-' . $i . ' day')->format('Y-m-d');
            $entries = array_merge($entries, $this->readQueueLog($day));
        }
        usort($entries, function ($a, $b) {
            return strcmp($b['timestamp'], $a['timestamp']);
        });
        return $entries;
    }

    private function getAvailableLogDates(): array {
        $logDir = rtrim($this->runData['config']['dir']['log'] ?? '', '/');
        if ($logDir === '' || !is_dir($logDir)) {
            return [date('Y-m-d')];
        }
        $dates = [];
        foreach (glob($logDir . '/*', GLOB_ONLYDIR) as $yearPath) {
            $year = basename($yearPath);
            foreach (glob($yearPath . '/*', GLOB_ONLYDIR) as $monthPath) {
                $month = basename($monthPath);
                foreach (glob($monthPath . '/*', GLOB_ONLYDIR) as $dayPath) {
                    $hasLog = !empty(glob($dayPath . '/*/queue.log')) || is_file($dayPath . '/queue.log');
                    if ($hasLog) {
                        $day = basename($dayPath);
                        $dates[] = sprintf('%s-%s-%s', $year, $month, $day);
                    }
                }
            }
        }
        $dates = array_unique($dates);
        rsort($dates);
        return $dates ?: [date('Y-m-d')];
    }

    private function readLogTail(string $file, int $maxLines): array {
        if ($maxLines <= 0) {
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
        while (!$log->eof() && count($lines) < $maxLines) {
            $line = trim((string)$log->fgets());
            if ($line !== '') {
                $lines[] = $line;
            }
        }
        return $lines;
    }

    private function getFrequencyOptions(): array {
        return array_keys(QueueSchedule::MINUTES);
    }

    private function sanitizeScriptName(string $name): string {
        $name = trim($name);
        return QueueScheduler::validName($name) ? $name : '';
    }

    private function sanitizeVersionId(string $versionId): string {
        $versionId = trim($versionId);
        if ($versionId === '') {
            return '';
        }
        return preg_replace('/[^A-Za-z0-9_]/', '', $versionId);
    }

    private function resolveJobRoot(): string {
        $radDir = rtrim($this->runData['config']['dir']['rad'] ?? '', '/');
        return $radDir !== '' ? $radDir . '/data/queue/jobs' : '';
    }

    private function resolveJobPath(string $scriptName): string {
        return rtrim($this->resolveJobRoot(), '/') . '/' . $scriptName . '.php';
    }

    private function ensureJobDirectory(): void {
        $dir = $this->resolveJobRoot();
        if ($dir !== '' && !is_dir($dir)) {
            @mkdir($dir, 0775, true);
        }
    }

    private function readJobCode(string $scriptName): string {
        $path = $this->resolveJobPath($scriptName);
        if (!is_file($path)) {
            return '';
        }
        return $this->normalizeJobCode((string)file_get_contents($path));
    }

    private function writeJobCode(string $scriptName, string $code): bool {
        $path = $this->resolveJobPath($scriptName);
        $directory = $this->resolveJobRoot();
        if ($directory === '' || is_link($path)) {
            return false;
        }
        $temporary = tempnam($directory, '.queue-');
        if ($temporary === false) {
            return false;
        }
        try {
            $permissions = is_file($path) ? (fileperms($path) & 0777) : (0666 & ~umask());
            return file_put_contents($temporary, $this->normalizeJobCode($code)) !== false
                && chmod($temporary, $permissions)
                && rename($temporary, $path);
        } finally {
            if (is_file($temporary)) {
                unlink($temporary);
            }
        }
    }

    private function decorateQueues(array $queues, array $builtins = []): array {
        foreach ($queues as &$queue) {
            $script = $queue['s_queue_script_name'] ?? '';
            $queue['script_exists'] = $queue['issue'] === null;
            $queue['version_count'] = 0;
            $queue['is_builtin'] = in_array($script, $builtins, true);
            if ($script !== '') {
                if ($queue['is_builtin']) {
                    $queue['script_exists'] = true;
                    $queue['version_count'] = 0;
                } else {
                    if (QueueScheduler::validName($script)) {
                        $queue['version_count'] = count($this->versionService->listVersions('queuejob', $script));
                    }
                }
            }
        }
        return $queues;
    }

    private function getProfilePerPage(int $fallback): int {
        $entityId = (int)($this->runData['entity']['id'] ?? 0);
        if ($entityId <= 0) {
            return $fallback;
        }
        $rows = $this->runData['db']->select('s_entity', ['id' => $entityId], true);
        if (empty($rows)) {
            return $fallback;
        }
        $definition = json_decode((string)($rows[0]['s_definition'] ?? '{}'), true);
        $perPage = (int)($definition['profile_prefs']['per_page'] ?? $fallback);
        return $this->isAllowedPerPage($perPage) ? $perPage : $fallback;
    }

    private function saveProfilePerPage(int $perPage): void {
        $entityId = (int)($this->runData['entity']['id'] ?? 0);
        if ($entityId <= 0) {
            return;
        }
        $rows = $this->runData['db']->select('s_entity', ['id' => $entityId], true);
        if (empty($rows)) {
            return;
        }
        $definition = json_decode((string)($rows[0]['s_definition'] ?? '{}'), true);
        if (!is_array($definition)) {
            $definition = [];
        }
        $definition['profile_prefs']['per_page'] = $perPage;
        $this->runData['db']->update('s_entity', [
            's_definition' => json_encode($definition, JSON_UNESCAPED_SLASHES),
        ], ['id' => $entityId]);
    }

    private function isAllowedPerPage(int $perPage): bool {
        return in_array($perPage, [10, 25, 50, 100, 200], true);
    }

    private function loadBuiltinPreview(string $scriptName): string {
        if ($scriptName === 'activity_ingest') {
            return "// Built-in job\n// This job runs Core\\Sys\\QueueService::runActivityIngest()\n// Code is managed in rad/core/sys/QueueService.cls.php\n";
        }
        if ($scriptName === 'changelog_fs_ingest') {
            return "// Built-in job\n// This job runs Core\\Sys\\QueueService::runChangelogFsIngest()\n// Code is managed in rad/core/sys/QueueService.cls.php\n";
        }
        return "// Built-in job\n// Code is managed in core system classes.\n";
    }

    private function defaultJobTemplate(): string {
        return "<?php\n// Queue job: return a callable that receives a context array.\nreturn function (array \$context): array {\n    // \$context['db'], \$context['logger'], \$context['config'] available.\n    return ['status' => 'ok'];\n};\n";
    }

    private function normalizeJobCode(string $code): string {
        if (strpos($code, '&lt;') !== false || strpos($code, '&#039;') !== false || strpos($code, '&gt;') !== false) {
            return html_entity_decode($code, ENT_QUOTES | ENT_HTML5);
        }
        return $code;
    }
}
