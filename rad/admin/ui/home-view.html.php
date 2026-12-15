<?php
$adminUrl = $this->runData['route']['rad_admin_url'];
$dashboard = $this->runData['data']['dashboard'] ?? null;
$showOperations = !empty($this->runData['data']['show_operations']);
$showCodeTools = !empty($this->runData['data']['show_code_tools']);
$escape = static fn (string $value): string => htmlspecialchars($value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
$canOpen = fn (string $path): bool => \RadAdmin\RadAdminCommunity::pathAllowed(
    $path, $this->runData['config'], $this->runData['entity']
);
$tasks = [
    ['Application settings', 'Manage configuration parameters.', 'settings', '/config/view'],
    ['Application database', 'Browse tables and records.', 'database', '/appdata/tables'],
    ['Users', 'Manage accounts and access.', 'users', '/user/view'],
    ['Roles', 'Review roles and permissions.', 'shield-lock', '/role/view'],
    ['System health', 'Check the application runtime.', 'heart-pulse', '/governance/health'],
    ['Upgrade status', 'Review database migrations.', 'package', '/upgrade/view'],
];
if ($showCodeTools) {
    array_unshift($tasks, ['Microservicelets', 'Manage routes and business classes.', 'box', '/microservice']);
    $tasks = array_merge($tasks, [
        ['New workspace', 'Set up a workspace.', 'plus-circle', '/space/add'],
        ['Memberships', 'Manage workspace members.', 'users', '/membership/view'],
        ['Permission bindings', 'Review access to resources.', 'key', '/permissionbindings/view'],
        ['All RAD Admin', 'Find a page or tool.', 'grid', '/all/view'],
    ]);
}
$tasks = array_filter($tasks, static fn (array $task): bool => $canOpen($task[3]));
?>

<div class="rad-dashboard">
<?php if ($showOperations) {
    $operations = $dashboard['operations'] ?? null;
    $generatedAt = $dashboard['generated_at'] ?? null;
    $metrics = $dashboard['metrics']['counts'] ?? [];
    $logDate = $dashboard['metrics']['date'] ?? null;
    $stale = !empty($dashboard['stale']);
    $series = array_reverse(array_slice($dashboard['daily_series'] ?? [], 0, 7));
    $formatDate = static function (string $value, string $format): string {
        $date = \DateTimeImmutable::createFromFormat(strlen($value) === 10 ? '!Y-m-d' : '!Y-m-d H:i:s', $value);
        return $date === false ? $value : $date->format($format);
    };
    $snapshotDate = $generatedAt ? substr($generatedAt, 0, 10) : null;
    $attention = [];
    if ($operations === null || $stale) {
        $attention[] = [
            'warning',
            $operations === null ? 'Waiting for a dashboard refresh' : 'Dashboard refresh overdue',
            $operations === null ? 'Queue and migration summaries will appear after the scheduled refresh.'
                : 'The dashboard shows the last saved results.',
            'Check the scheduler',
            '/queue/cron',
        ];
    }
    if ($dashboard !== null && empty($dashboard['log_health']['log_dir_exists'])) {
        $attention[] = ['warning', 'Log directory unavailable', 'Application logs could not be found.', 'Check system health', '/governance/health'];
    }
    if ($logDate && !empty($metrics['error'])) {
        $errors = (int)$metrics['error'];
        $description = sprintf('%s %s on %s.', number_format($errors), $errors === 1 ? 'log entry' : 'log entries', $formatDate($logDate, 'j M Y'));
        $attention[] = ['danger', 'Errors recorded', $description, 'Review error log', '/errorlog/view?date=' . rawurlencode($logDate)];
    }
    if (!empty($operations['failed_jobs'])) {
        $jobs = (int)$operations['failed_jobs'];
        $description = number_format($jobs) . ($jobs === 1 ? ' active job failed on its latest run.' : ' active jobs failed on their latest run.');
        $attention[] = ['danger', 'Queue job failures', $description, 'Review queue jobs', '/queue/jobs'];
    }
    if (!empty($operations['upgrades_requiring_review'])) {
        $upgrades = (int)$operations['upgrades_requiring_review'];
        $description = number_format($upgrades) . ($upgrades === 1 ? ' migration needs review.' : ' migrations need review.');
        $attention[] = ['warning', 'Database upgrades to review', $description, 'Review database upgrades', '/upgrade/view'];
    }
    $eventTypes = [
        'access' => ['activity', 'Application request logged', 'accesslog/view'],
        'created' => ['plus-circle', 'Record created', 'activity/view?scope=system'],
        'updated' => ['activity', 'Record updated', 'activity/view?scope=system'],
        'archived' => ['package', 'Record archived', 'activity/view?scope=system'],
        'event' => ['activity', 'Application event recorded', 'activity/view?scope=system'],
        'error' => ['circle-alert', 'Application error logged', 'errorlog/view'],
    ];
    $events = [];
    foreach ($operations['activity'] ?? [] as $entry) {
        $type = $entry['type'];
        $timestamp = (string)$entry['timestamp'];
        $key = $type . ' ' . $timestamp;
        $events[$key] ??= ['type' => $type, 'timestamp' => $timestamp, 'count' => 0];
        $events[$key]['count']++;
    }
    $stats = [
        'access' => ['Requests', 'activity'],
        'error' => ['Logged errors', 'circle-alert'],
        'sql' => ['SQL log entries', 'database'],
    ];
?>
    <section class="uif-card rad-dashboard-panel rad-dashboard-attention" aria-labelledby="rad-dashboard-attention">
        <header class="rad-dashboard-panel-heading">
            <h2 id="rad-dashboard-attention">Needs attention</h2>
            <?php if ($generatedAt) { ?>
                <p class="rad-dashboard-meta" <?php if ($stale) { ?>data-stale<?php } ?>>
                    <span data-uif-icon="clock" aria-hidden="true"></span>
                    <span>Snapshot updated <time datetime="<?php echo $escape(str_replace(' ', 'T', $generatedAt)); ?>"><?php echo $escape($formatDate($generatedAt, 'j M, H:i:s')); ?></time></span>
                </p>
            <?php } ?>
        </header>
        <?php if ($attention === []) { ?>
            <p class="rad-dashboard-clear">
                <span class="rad-dashboard-icon" data-uif-icon="check-circle" aria-hidden="true"></span>
                <span>The latest snapshot flagged no items.</span>
            </p>
        <?php } else { ?>
            <ul class="rad-list-unstyled rad-dashboard-alerts" role="list">
                <?php foreach ($attention as [$severity, $title, $description, $label, $path]) { ?>
                    <li class="rad-dashboard-alert" data-tone="<?php echo $escape($severity); ?>">
                        <span class="rad-dashboard-icon" data-uif-icon="<?php echo $severity === 'danger' ? 'circle-alert' : 'warning'; ?>" aria-hidden="true"></span>
                        <div>
                            <p class="rad-dashboard-alert-title">
                                <strong><?php echo $escape($title); ?></strong>
                                <span class="uif-badge uif-badge-<?php echo $escape($severity); ?>"><?php echo $severity === 'danger' ? 'Investigate' : 'Review'; ?></span>
                            </p>
                            <p class="rad-dashboard-meta"><?php echo $escape($description); ?></p>
                        </div>
                        <a class="rad-dashboard-link rad-dashboard-alert-action" href="<?php echo $escape($adminUrl . $path); ?>">
                            <?php echo $escape($label); ?>
                            <span data-uif-icon="arrow-right" aria-hidden="true"></span>
                        </a>
                    </li>
                <?php } ?>
            </ul>
        <?php } ?>
    </section>

    <section class="rad-dashboard-trends" aria-labelledby="rad-dashboard-trends">
        <header class="rad-dashboard-panel-heading">
            <div>
                <h2 id="rad-dashboard-trends">Activity trends</h2>
                <?php if ($logDate && $series !== []) { ?>
                    <p class="rad-dashboard-meta">Totals for <time datetime="<?php echo $escape($logDate); ?>"><?php echo $escape($formatDate($logDate, 'j M Y')); ?></time></p>
                <?php } ?>
            </div>
            <a class="rad-dashboard-link" href="<?php echo $escape($adminUrl . '/accesslog/view' . ($logDate ? '?date=' . rawurlencode($logDate) : '')); ?>">
                Open access log <span data-uif-icon="arrow-right" aria-hidden="true"></span>
            </a>
        </header>
        <?php if ($logDate && $series !== []) { ?>
            <div class="rad-dashboard-stats">
                <?php foreach ($stats as $kind => [$label, $icon]) {
                    $points = array_map(static fn (array $day): array => [
                        'label' => $day['date'],
                        'value' => (int)($day[$kind] ?? 0),
                    ], $series);
                ?>
                    <div class="uif-card rad-dashboard-panel rad-dashboard-stat" data-metric="<?php echo $escape($kind); ?>">
                        <div class="rad-dashboard-stat-heading">
                            <span class="rad-dashboard-icon" data-uif-icon="<?php echo $escape($icon); ?>" aria-hidden="true"></span>
                            <h3><?php echo $escape($label); ?></h3>
                        </div>
                        <p class="rad-dashboard-total"><?php echo number_format((int)($metrics[$kind] ?? 0)); ?></p>
                        <div class="rad-dashboard-chart" aria-hidden="true">
                            <div data-uif="chart" data-uif-chart="bar" data-uif-data="<?php echo $escape((string)json_encode($points)); ?>"
                                data-uif-options='{"height":60,"margin":{"left":0,"right":0,"top":2,"bottom":0},"axes":false,"grid":false,"table":false,"tooltip":false,"focusable":false}'></div>
                            <div class="rad-dashboard-chart-dates">
                                <span><?php echo $escape($formatDate($series[0]['date'], 'j M')); ?></span>
                                <?php if (count($series) > 1) { ?><span><?php echo $escape($formatDate($series[array_key_last($series)]['date'], 'j M')); ?></span><?php } ?>
                            </div>
                        </div>
                    </div>
                <?php } ?>
            </div>
            <details class="rad-dashboard-details">
                <summary>Show daily totals</summary>
                <p class="rad-dashboard-meta">Charts cover up to seven recorded days. Each has its own scale.</p>
                <div class="uif-table-scroll">
                    <table class="uif-table rad-table-sm">
                        <caption>Application log totals by recorded date</caption>
                        <thead><tr><th scope="col">Date</th><?php foreach ($stats as [$label]) { ?><th scope="col"><?php echo $escape($label); ?></th><?php } ?></tr></thead>
                        <tbody>
                            <?php foreach (array_reverse($series) as $point) { ?>
                                <tr>
                                    <th scope="row"><time datetime="<?php echo $escape($point['date']); ?>"><?php echo $escape($point['date']); ?></time></th>
                                    <?php foreach (array_keys($stats) as $kind) { ?><td><?php echo number_format((int)($point[$kind] ?? 0)); ?></td><?php } ?>
                                </tr>
                            <?php } ?>
                        </tbody>
                    </table>
                </div>
            </details>
        <?php } else { ?>
            <p class="uif-card rad-dashboard-panel rad-dashboard-empty">Charts and totals will appear when a snapshot contains application logs.</p>
        <?php } ?>
    </section>
<?php } ?>

<?php if ($showOperations || $tasks) { ?>
    <div class="rad-dashboard-work<?php echo $showOperations && $tasks ? ' rad-dashboard-work-columns' : ''; ?>">
        <?php if ($showOperations) { ?>
            <section class="uif-card rad-dashboard-panel rad-dashboard-activity" aria-labelledby="rad-dashboard-recent">
                <header class="rad-dashboard-panel-heading">
                    <h2 id="rad-dashboard-recent">Recent activity</h2>
                    <a class="rad-dashboard-link" href="<?php echo $escape($adminUrl . '/activity/view?scope=system'); ?>">
                        Open activity feed <span data-uif-icon="arrow-right" aria-hidden="true"></span>
                    </a>
                </header>
                <?php if ($events) { ?>
                    <ol class="rad-list-unstyled rad-dashboard-events" role="list">
                        <?php foreach ($events as $event) {
                            [$icon, $label, $path] = $eventTypes[$event['type']] ?? $eventTypes['event'];
                            $timestamp = $event['timestamp'];
                            $date = substr($timestamp, 0, 10);
                            if (in_array($event['type'], ['error', 'access'], true)) {
                                $path .= '?date=' . rawurlencode($date);
                            }
                            $timeLabel = $formatDate($timestamp, $date === $snapshotDate ? 'H:i:s' : 'j M Y, H:i:s');
                        ?>
                            <li>
                                <a class="rad-dashboard-event" href="<?php echo $escape($adminUrl . '/' . $path); ?>" <?php if ($event['type'] === 'error') { ?>data-tone="danger"<?php } ?>>
                                    <span class="rad-dashboard-icon" data-uif-icon="<?php echo $escape($icon); ?>" aria-hidden="true"></span>
                                    <span class="rad-dashboard-event-title">
                                        <span><?php echo $escape($label); ?></span>
                                        <?php if ($event['count'] > 1) { ?><span class="uif-badge"><?php echo (int)$event['count']; ?> events</span><?php } ?>
                                    </span>
                                    <time class="rad-dashboard-meta" datetime="<?php echo $escape(str_replace(' ', 'T', $timestamp)); ?>" title="<?php echo $escape($formatDate($timestamp, 'j M Y, H:i:s')); ?>"><?php echo $escape($timeLabel); ?></time>
                                </a>
                            </li>
                        <?php } ?>
                    </ol>
                <?php } else { ?>
                    <p class="rad-dashboard-empty"><?php echo $operations === null ? 'Activity will appear after the scheduled refresh.' : 'The snapshot contains no recent activity.'; ?></p>
                <?php } ?>
            </section>
        <?php } ?>

        <?php if ($tasks) { ?>
            <section class="uif-card rad-dashboard-panel rad-dashboard-actions" aria-labelledby="rad-dashboard-actions">
                <header class="rad-dashboard-panel-heading">
                    <h2 id="rad-dashboard-actions">Quick actions</h2>
                </header>
                <ul class="rad-list-unstyled rad-admin-task-grid" role="list">
                    <?php foreach ($tasks as [$label, $description, $icon, $path]) { ?>
                        <li>
                            <a class="rad-admin-task" href="<?php echo $escape($adminUrl . $path); ?>">
                                <span class="rad-dashboard-icon" data-uif-icon="<?php echo $escape($icon); ?>" aria-hidden="true"></span>
                                <span>
                                    <span class="rad-admin-task-label"><?php echo $escape($label); ?></span>
                                    <span class="rad-dashboard-meta"><?php echo $escape($description); ?></span>
                                </span>
                                <span class="rad-dashboard-task-arrow" data-uif-icon="arrow-right" aria-hidden="true"></span>
                            </a>
                        </li>
                    <?php } ?>
                </ul>
            </section>
        <?php } ?>
    </div>
<?php } ?>
</div>

<?php
if (!$showCodeTools || !$dashboard) {
    return;
}
$topWorkspaces = $dashboard['top_workspaces'] ?? [];
$acSummary = $dashboard['ac_summary'] ?? [];
$bindingIntegrity = $dashboard['binding_integrity'] ?? [];
?>

<div class="uif-form-grid-12 rad-grid rad-g-3 uif-mb-4">
    <div class="uif-col-12">
        <div class="uif-card uif-shadow-sm rad-border-0">
            <div class="uif-card-body">
                <div class="uif-flex uif-justify-between uif-items-center uif-mb-2">
                    <h2 class="uif-card-title rad-mb-0">Access control snapshot</h2>
                    <a class="uif-btn uif-btn-sm uif-btn-outline-neutral" href="<?php echo $this->runData['route']['rad_admin_url']; ?>/permissionbindings/view">
                        <span class="rad-me-1" data-uif-icon="key" aria-hidden="true"></span>Bindings
                    </a>
                </div>
                <p class="uif-text-muted uif-text-sm uif-mb-2">The last dashboard snapshot reflects the permission tables. Global-scoped microservicelets and routes do not require bindings.</p>
                <div class="uif-mb-3">
                    <div class="uif-text-muted rad-text-uppercase uif-text-sm uif-mb-2">Bindings</div>
                    <div class="uif-form-grid-12 rad-grid rad-g-1 rad-row-cols-1 rad-row-cols-sm-2 rad-row-cols-lg-3">
                        <div class="rad-col">
                            <div class="uif-border uif-rounded uif-p-2 uif-bg-muted rad-h-full uif-text-sm uif-flex uif-flex-col rad-border-start rad-border-3 <?php echo $acSummary['private_ms_unbound'] ? 'rad-border-warning' : 'rad-border-success'; ?>">
                                <div class="uif-text-muted uif-text-sm uif-flex uif-items-center uif-gap-1">
                                    <span class="rad-text-truncate" style="max-width: calc(100% - 1.25rem);">Private MS without binding</span>
                                    <span class="uif-text-muted" data-uif-icon="info" data-uif="tooltip" title="Counts non-global microservicelets missing a permission binding." aria-hidden="true"></span>
                                </div>
                                <div class="rad-fs-5 rad-fw-semibold rad-mb-0 <?php echo $acSummary['private_ms_unbound'] ? 'uif-text-warning' : 'uif-text-success'; ?>">
                                    <?php echo (int)$acSummary['private_ms_unbound']; ?>
                                </div>
                                <div class="rad-mt-auto rad-pt-1 rad-border-top">
                                    <a class="uif-text-sm" href="<?php echo $this->runData['route']['rad_admin_url']; ?>/permissionbindings/view?object_type=ms">Fix now</a>
                                </div>
                            </div>
                        </div>
                        <div class="rad-col">
                            <div class="uif-border uif-rounded uif-p-2 uif-bg-muted rad-h-full uif-text-sm uif-flex uif-flex-col rad-border-start rad-border-3 <?php echo $acSummary['private_route_unbound'] ? 'rad-border-warning' : 'rad-border-success'; ?>">
                                <div class="uif-text-muted uif-text-sm uif-flex uif-items-center uif-gap-1">
                                    <span class="rad-text-truncate" style="max-width: calc(100% - 1.25rem);">Private routes without binding</span>
                                    <span class="uif-text-muted" data-uif-icon="info" data-uif="tooltip" title="Routes under non-global microservicelets without a binding." aria-hidden="true"></span>
                                </div>
                                <div class="rad-fs-5 rad-fw-semibold rad-mb-0 <?php echo $acSummary['private_route_unbound'] ? 'uif-text-warning' : 'uif-text-success'; ?>">
                                    <?php echo (int)$acSummary['private_route_unbound']; ?>
                                </div>
                                <div class="rad-mt-auto rad-pt-1 rad-border-top">
                                    <a class="uif-text-sm" href="<?php echo $this->runData['route']['rad_admin_url']; ?>/permissionbindings/view?object_type=route">Fix now</a>
                                </div>
                            </div>
                        </div>
                        <div class="rad-col">
                            <div class="uif-border uif-rounded uif-p-2 uif-bg-muted rad-h-full uif-text-sm uif-flex uif-flex-col rad-border-start rad-border-3 <?php echo $bindingIntegrity['routes_unbound'] ? 'rad-border-danger' : 'rad-border-success'; ?>">
                                <div class="uif-text-muted uif-text-sm rad-text-truncate" title="Routes not linked to a microservicelet">Routes not linked to a microservicelet</div>
                                <div class="rad-fs-5 rad-fw-semibold rad-mb-0 <?php echo $bindingIntegrity['routes_unbound'] ? 'uif-text-danger' : 'uif-text-success'; ?>">
                                    <?php echo (int)$bindingIntegrity['routes_unbound']; ?>
                                </div>
                                <div class="rad-mt-auto rad-pt-1 rad-border-top">
                                    <a class="uif-text-sm" href="<?php echo $this->runData['route']['rad_admin_url']; ?>/route/viewall">Fix now</a>
                                </div>
                            </div>
                        </div>
                        <div class="rad-col">
                            <div class="uif-border uif-rounded uif-p-2 uif-bg-muted rad-h-full uif-text-sm uif-flex uif-flex-col rad-border-start rad-border-3 <?php echo $bindingIntegrity['controllers_unbound'] ? 'rad-border-danger' : 'rad-border-success'; ?>">
                                <div class="uif-text-muted uif-text-sm rad-text-truncate" title="Controllers not linked to a microservicelet">Controllers not linked to a microservicelet</div>
                                <div class="rad-fs-5 rad-fw-semibold rad-mb-0 <?php echo $bindingIntegrity['controllers_unbound'] ? 'uif-text-danger' : 'uif-text-success'; ?>">
                                    <?php echo (int)$bindingIntegrity['controllers_unbound']; ?>
                                </div>
                                <div class="rad-mt-auto rad-pt-1 rad-border-top">
                                    <a class="uif-text-sm" href="<?php echo $this->runData['route']['rad_admin_url']; ?>/controller/viewall">Fix now</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="uif-mb-3">
                    <div class="uif-text-muted rad-text-uppercase uif-text-sm uif-mb-2">Membership hygiene</div>
                    <div class="uif-form-grid-12 rad-grid rad-g-1 rad-row-cols-1 rad-row-cols-sm-2 rad-row-cols-lg-3">
                        <div class="rad-col">
                            <div class="uif-border uif-rounded uif-p-2 uif-bg-muted rad-h-full uif-text-sm uif-flex uif-flex-col rad-border-start rad-border-3 <?php echo $acSummary['users_missing_primary'] ? 'rad-border-danger' : 'rad-border-success'; ?>">
                                <div class="uif-text-muted uif-text-sm rad-text-truncate" title="Users missing primary role">Users missing primary role</div>
                                <div class="rad-fs-5 rad-fw-semibold rad-mb-0 <?php echo $acSummary['users_missing_primary'] ? 'uif-text-danger' : 'uif-text-success'; ?>">
                                    <?php echo (int)$acSummary['users_missing_primary']; ?>
                                </div>
                                <div class="rad-mt-auto rad-pt-1 rad-border-top">
                                    <a class="uif-text-sm" href="<?php echo $this->runData['route']['rad_admin_url']; ?>/user/view">Fix now</a>
                                </div>
                            </div>
                        </div>
                        <div class="rad-col">
                            <div class="uif-border uif-rounded uif-p-2 uif-bg-muted rad-h-full uif-text-sm uif-flex uif-flex-col rad-border-start rad-border-3 <?php echo $acSummary['memberships_missing_role'] ? 'rad-border-danger' : 'rad-border-success'; ?>">
                                <div class="uif-text-muted uif-text-sm uif-flex uif-items-center uif-gap-1">
                                    <span class="rad-text-truncate" style="max-width: calc(100% - 1.25rem);">Memberships missing role</span>
                                    <span class="uif-text-muted" data-uif-icon="info" data-uif="tooltip" title="Active workspace memberships without a role assignment." aria-hidden="true"></span>
                                </div>
                                <div class="rad-fs-5 rad-fw-semibold rad-mb-0 <?php echo $acSummary['memberships_missing_role'] ? 'uif-text-danger' : 'uif-text-success'; ?>">
                                    <?php echo (int)$acSummary['memberships_missing_role']; ?>
                                </div>
                                <div class="rad-mt-auto rad-pt-1 rad-border-top">
                                    <a class="uif-text-sm" href="<?php echo $this->runData['route']['rad_admin_url']; ?>/membership/view">Fix now</a>
                                </div>
                            </div>
                        </div>
                        <div class="rad-col">
                            <div class="uif-border uif-rounded uif-p-2 uif-bg-muted rad-h-full uif-text-sm uif-flex uif-flex-col rad-border-start rad-border-3 <?php echo $acSummary['memberships_ms_missing_ms'] ? 'rad-border-danger' : 'rad-border-success'; ?>">
                                <div class="uif-text-muted uif-text-sm uif-flex uif-items-center uif-gap-1">
                                    <span class="rad-text-truncate" style="max-width: calc(100% - 1.25rem);">MS memberships missing MS</span>
                                    <span class="uif-text-muted" data-uif-icon="info" data-uif="tooltip" title="Memberships with ms scope but missing microservicelet selection." aria-hidden="true"></span>
                                </div>
                                <div class="rad-fs-5 rad-fw-semibold rad-mb-0 <?php echo $acSummary['memberships_ms_missing_ms'] ? 'uif-text-danger' : 'uif-text-success'; ?>">
                                    <?php echo (int)$acSummary['memberships_ms_missing_ms']; ?>
                                </div>
                                <div class="rad-mt-auto rad-pt-1 rad-border-top">
                                    <a class="uif-text-sm" href="<?php echo $this->runData['route']['rad_admin_url']; ?>/membership/view">Fix now</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div>
                    <div class="uif-text-muted rad-text-uppercase uif-text-sm uif-mb-2">Role health</div>
                    <div class="uif-form-grid-12 rad-grid rad-g-1 rad-row-cols-1 rad-row-cols-sm-2 rad-row-cols-lg-3">
                        <div class="rad-col">
                            <div class="uif-border uif-rounded uif-p-2 uif-bg-muted rad-h-full uif-text-sm uif-flex uif-flex-col rad-border-start rad-border-3 <?php echo $acSummary['roles_missing_default_route'] ? 'rad-border-warning' : 'rad-border-success'; ?>">
                                <div class="uif-text-muted uif-text-sm uif-flex uif-items-center uif-gap-1">
                                    <span class="rad-text-truncate" style="max-width: calc(100% - 1.25rem);">Roles missing default route</span>
                                    <span class="uif-text-muted" data-uif-icon="info" data-uif="tooltip" title="Roles without a default landing route configured." aria-hidden="true"></span>
                                </div>
                                <div class="rad-fs-5 rad-fw-semibold rad-mb-0 <?php echo $acSummary['roles_missing_default_route'] ? 'uif-text-warning' : 'uif-text-success'; ?>">
                                    <?php echo (int)$acSummary['roles_missing_default_route']; ?>
                                </div>
                                <div class="rad-mt-auto rad-pt-1 rad-border-top">
                                    <a class="uif-text-sm" href="<?php echo $this->runData['route']['rad_admin_url']; ?>/role/view">Fix now</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="uif-form-grid-12 rad-grid rad-g-4 uif-mb-4">
    <div class="uif-col-12">
        <div class="uif-card uif-shadow-sm rad-border-0 rad-h-full">
            <div class="uif-card-body">
                <div class="uif-flex uif-justify-between uif-items-center uif-mb-3">
                    <h2 class="uif-card-title rad-mb-0">Top workspaces</h2>
                    <a class="uif-btn uif-btn-sm uif-btn-outline-neutral" href="<?php echo $this->runData['route']['rad_admin_url']; ?>/space/view">Manage workspaces</a>
                </div>
                <?php if (!empty($topWorkspaces)) { ?>
                    <div class="uif-table-scroll">
                        <table class="uif-table rad-table-borderless rad-align-middle">
                            <thead>
                                <tr class="uif-text-muted uif-text-sm">
                                    <th>Name</th>
                                    <th>Owner</th>
                                    <th>Status</th>
                                    <th class="uif-text-right">Members</th>
                                    <th class="uif-text-right">Bindings</th>
                                    <th>Last Activity</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($topWorkspaces as $workspace) {
                                    $status = (int)($workspace['livestatus'] ?? 1);
                                    $statusMap = [
                                        1 => ['label' => 'Active', 'class' => 'uif-badge-success'],
                                        2 => ['label' => 'Archived', 'class' => 'bg-secondary-subtle text-secondary'],
                                        3 => ['label' => 'Suspended', 'class' => 'uif-badge-warning'],
                                        0 => ['label' => 'Inactive', 'class' => 'bg-light text-muted'],
                                    ];
                                    $badge = $statusMap[$status] ?? ['label' => 'Unknown', 'class' => 'bg-light text-muted'];
                                ?>
                                <tr>
                                    <td><a href="<?php echo $this->runData['route']['rad_admin_url'] . '/space/viewone/' . urlencode($workspace['uid']); ?>" class="rad-fw-semibold"><?php echo htmlspecialchars($workspace['s_name']); ?></a></td>
                                    <td class="uif-text-muted uif-text-sm">
                                        <?php echo htmlspecialchars($workspace['owner_name'] ?? 'Unassigned'); ?>
                                        <?php if (!empty($workspace['owner_identity'])) { ?>
                                            <div class="uif-text-muted uif-text-sm">@<?php echo htmlspecialchars($workspace['owner_identity']); ?></div>
                                        <?php } ?>
                                    </td>
                                    <td><span class="uif-badge <?php echo $badge['class']; ?>"><?php echo $badge['label']; ?></span></td>
                                    <td class="uif-text-right"><?php echo number_format($workspace['member_count']); ?></td>
                                    <td class="uif-text-right"><?php echo number_format($workspace['binding_count']); ?></td>
                                    <td><?php echo htmlspecialchars($workspace['last_member_activity'] ?: 'No activity'); ?></td>
                                </tr>
                                <?php } ?>
                            </tbody>
                        </table>
                    </div>
                <?php } else { ?>
                    <p class="uif-text-muted rad-mb-0">No workspace data available.</p>
                <?php } ?>
            </div>
        </div>
    </div>
</div>
