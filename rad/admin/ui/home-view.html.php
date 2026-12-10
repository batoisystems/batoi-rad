<?php
$adminUrl = $this->runData['route']['rad_admin_url'];
$dashboard = $this->runData['data']['dashboard'] ?? null;
$liteDashboard = !empty($this->runData['data']['lite_dashboard']);
if ($liteDashboard || $dashboard === null) {
    $tasks = [
        ['Application settings', 'Manage configuration parameters.', 'settings', '/config/view'],
        ['Application database', 'Browse tables and records.', 'database', '/appdata/view'],
        ['Users', 'Manage accounts and access.', 'users', '/user/view'],
        ['Roles', 'Review roles and their permissions.', 'shield-lock', '/role/view'],
        ['System health', 'Check the application runtime.', 'heart-pulse', '/governance/health'],
        ['Upgrade status', 'Review available framework updates.', 'package', '/upgrade/view'],
    ];
    $tasks = array_filter($tasks, fn(array $task): bool => \RadAdmin\RadAdminCommunity::pathAllowed(
        $task[3], $this->runData['config'], $this->runData['entity']
    ));
    if (!$liteDashboard) { ?>
        <div class="uif-alert uif-alert-info uif-mb-4">
            Dashboard summaries will appear after the first scheduled refresh.
            To refresh now, run <code>php rad/bin/queue.php --refresh-dashboard</code>.
        </div>
    <?php }
    if ($tasks) { ?>
        <ul class="uif-grid-3 rad-list-unstyled uif-m-0 rad-admin-task-grid" role="list">
            <?php foreach ($tasks as [$label, $description, $icon, $path]) { ?>
                <li>
                    <a class="uif-card rad-admin-task" href="<?php echo htmlspecialchars($adminUrl . $path, ENT_QUOTES, 'UTF-8'); ?>">
                        <span data-uif-icon="<?php echo htmlspecialchars($icon, ENT_QUOTES, 'UTF-8'); ?>" aria-hidden="true"></span>
                        <span>
                            <span class="rad-admin-task-label"><?php echo htmlspecialchars($label, ENT_QUOTES, 'UTF-8'); ?></span>
                            <span class="uif-text-sm uif-text-muted"><?php echo htmlspecialchars($description, ENT_QUOTES, 'UTF-8'); ?></span>
                        </span>
                    </a>
                </li>
            <?php } ?>
        </ul>
    <?php }
    return;
}
$metrics = $dashboard['metrics']['counts'] ?? ['access' => 0, 'error' => 0, 'sql' => 0];
$logDate = $dashboard['metrics']['date'] ?? '';
$recentErrors = $dashboard['recent_activity']['errors'] ?? [];
$recentAccess = $dashboard['recent_activity']['access'] ?? [];
$topWorkspaces = $dashboard['top_workspaces'] ?? [];
$dailySeries = $dashboard['daily_series'] ?? [];
$pendingUpgrades = $dashboard['pending_upgrades'] ?? [];
$acSummary = $dashboard['ac_summary'] ?? ['users_missing_primary' => 0, 'private_ms_unbound' => 0, 'private_route_unbound' => 0];
$bindingIntegrity = $dashboard['binding_integrity'] ?? ['routes_unbound' => 0, 'controllers_unbound' => 0];
$generatedAt = $dashboard['generated_at'] ?? null;
$logHealth = $dashboard['log_health'] ?? [];
$latestSeries = $dailySeries[0] ?? null;
$prevSeries = $dailySeries[1] ?? null;
$deltaAccess = ($latestSeries && $prevSeries) ? ((int)$latestSeries['access'] - (int)$prevSeries['access']) : null;
$deltaError = ($latestSeries && $prevSeries) ? ((int)$latestSeries['error'] - (int)$prevSeries['error']) : null;
$deltaSql = ($latestSeries && $prevSeries) ? ((int)$latestSeries['sql'] - (int)$prevSeries['sql']) : null;
$logStatusLabel = (!empty($logHealth['log_dir_exists']) && !empty($logHealth['latest_day_found'])) ? 'Logs OK' : 'Logs missing';
$logStatusClass = (!empty($logHealth['log_dir_exists']) && !empty($logHealth['latest_day_found'])) ? 'uif-badge-success' : 'uif-badge-warning';
$sparkSeries = array_reverse($dailySeries);
$sparkData = [
    'access' => array_map(fn($point) => ['label' => (string)($point['date'] ?? ''), 'value' => (int)($point['access'] ?? 0)], $sparkSeries),
    'error' => array_map(fn($point) => ['label' => (string)($point['date'] ?? ''), 'value' => (int)($point['error'] ?? 0)], $sparkSeries),
    'sql' => array_map(fn($point) => ['label' => (string)($point['date'] ?? ''), 'value' => (int)($point['sql'] ?? 0)], $sparkSeries),
];
$sparkOptions = [
    'access' => ['type' => 'sparkline', 'height' => 50, 'palette' => ['#0d6efd'], 'table' => 'none'],
    'error' => ['type' => 'sparkline', 'height' => 50, 'palette' => ['#dc3545'], 'table' => 'none'],
    'sql' => ['type' => 'sparkline', 'height' => 50, 'palette' => ['#198754'], 'table' => 'none'],
];
?>

<div class="uif-card rad-border-0 uif-shadow-sm uif-mb-3">
    <div class="uif-card-body uif-flex uif-flex-wrap uif-items-center uif-justify-between uif-gap-2">
        <div class="uif-text-muted uif-text-sm">
            <?php if ($generatedAt) { ?>
                Last updated <time datetime="<?php echo htmlspecialchars($generatedAt, ENT_QUOTES, 'UTF-8'); ?>"><?php echo htmlspecialchars($generatedAt, ENT_QUOTES, 'UTF-8'); ?></time>
            <?php } ?>
            <?php if ($dashboard['stale']) { ?>
                <span class="uif-badge rad-bg-warning-subtle uif-text-warning rad-ms-1">Refresh overdue</span>
            <?php } ?>
        </div>
        <span class="uif-badge <?php echo $logStatusClass; ?>"><?php echo $logStatusLabel; ?></span>
    </div>
</div>
<?php if (!empty($logHealth) && (empty($logHealth['log_dir_exists']) || empty($logHealth['latest_day_found']))) { ?>
    <div class="uif-alert uif-alert-warning uif-py-2 uif-text-sm uif-mb-3">
        <span class="rad-me-1" data-uif-icon="warning" aria-hidden="true"></span>
        Log health: <?php echo empty($logHealth['log_dir_exists']) ? 'Log directory missing.' : 'No log day found yet.'; ?>
        <a class="rad-ms-2" href="<?php echo $this->runData['route']['rad_admin_url']; ?>/techdocs/view">Review setup</a>
    </div>
<?php } ?>

<div class="uif-mb-4">
    <div class="uif-form-grid-12 rad-grid rad-g-3">
        <div class="uif-col-12 rad-col-md-4">
            <div class="uif-card uif-shadow-sm rad-border-0 rad-h-full">
                <div class="uif-card-body">
                    <div class="uif-text-muted rad-text-uppercase uif-text-sm uif-mb-2 uif-flex uif-items-center uif-gap-1">
                        Requests Today <span class="uif-text-muted" data-uif-icon="info" data-uif="tooltip" title="Total access log entries for the latest day." aria-hidden="true"></span>
                    </div>
                    <div class="rad-display-6 rad-fw-semibold"><?php echo number_format($metrics['access']); ?></div>
                    <div class="uif-text-muted uif-text-sm">
                        <?php echo $logDate ? 'Based on latest access log (' . htmlspecialchars($logDate) . ')' : 'No access log snapshot available.'; ?>
                    </div>
                    <?php if ($deltaAccess !== null) { ?>
                        <div class="uif-text-sm <?php echo $deltaAccess >= 0 ? 'uif-text-success' : 'uif-text-danger'; ?>">
                            <?php echo $deltaAccess >= 0 ? '+' : ''; ?><?php echo number_format($deltaAccess); ?> vs previous day
                        </div>
                    <?php } ?>
                    <div class="sparkline" data-uif="chart" data-uif-chart="sparkline" data-uif-data="<?php echo htmlspecialchars(json_encode($sparkData['access']), ENT_QUOTES, 'UTF-8'); ?>" data-uif-options="<?php echo htmlspecialchars(json_encode($sparkOptions['access']), ENT_QUOTES, 'UTF-8'); ?>"></div>
                </div>
            </div>
        </div>
        <div class="uif-col-12 rad-col-md-4">
            <div class="uif-card uif-shadow-sm rad-border-0 rad-h-full">
                <div class="uif-card-body">
                    <div class="uif-text-muted rad-text-uppercase uif-text-sm uif-mb-2 uif-flex uif-items-center uif-gap-1">
                        Errors Today <span class="uif-text-muted" data-uif-icon="info" data-uif="tooltip" title="Total error log entries for the latest day." aria-hidden="true"></span>
                    </div>
                    <div class="rad-display-6 rad-fw-semibold uif-text-danger"><?php echo number_format($metrics['error']); ?></div>
                    <div class="uif-text-muted uif-text-sm">
                        <?php echo $logDate ? 'Latest error log snapshot' : 'No error log snapshot available.'; ?>
                    </div>
                    <?php if ($deltaError !== null) { ?>
                        <div class="uif-text-sm <?php echo $deltaError >= 0 ? 'uif-text-danger' : 'uif-text-success'; ?>">
                            <?php echo $deltaError >= 0 ? '+' : ''; ?><?php echo number_format($deltaError); ?> vs previous day
                        </div>
                    <?php } ?>
                    <div class="sparkline" data-uif="chart" data-uif-chart="sparkline" data-uif-data="<?php echo htmlspecialchars(json_encode($sparkData['error']), ENT_QUOTES, 'UTF-8'); ?>" data-uif-options="<?php echo htmlspecialchars(json_encode($sparkOptions['error']), ENT_QUOTES, 'UTF-8'); ?>"></div>
                </div>
            </div>
        </div>
        <div class="uif-col-12 rad-col-md-4">
            <div class="uif-card uif-shadow-sm rad-border-0 rad-h-full">
                <div class="uif-card-body">
                    <div class="uif-text-muted rad-text-uppercase uif-text-sm uif-mb-2 uif-flex uif-items-center uif-gap-1">
                        SQL Statements <span class="uif-text-muted" data-uif-icon="info" data-uif="tooltip" title="Total sql.log entries for the latest day." aria-hidden="true"></span>
                    </div>
                    <div class="rad-display-6 rad-fw-semibold uif-text-primary"><?php echo number_format($metrics['sql']); ?></div>
                    <div class="uif-text-muted uif-text-sm">
                        <?php echo $logDate ? 'Latest sql.log snapshot' : 'No sql.log snapshot available.'; ?>
                    </div>
                    <?php if ($deltaSql !== null) { ?>
                        <div class="uif-text-sm <?php echo $deltaSql >= 0 ? 'uif-text-primary' : 'uif-text-danger'; ?>">
                            <?php echo $deltaSql >= 0 ? '+' : ''; ?><?php echo number_format($deltaSql); ?> vs previous day
                        </div>
                    <?php } ?>
                    <div class="sparkline" data-uif="chart" data-uif-chart="sparkline" data-uif-data="<?php echo htmlspecialchars(json_encode($sparkData['sql']), ENT_QUOTES, 'UTF-8'); ?>" data-uif-options="<?php echo htmlspecialchars(json_encode($sparkOptions['sql']), ENT_QUOTES, 'UTF-8'); ?>"></div>
                </div>
            </div>
        </div>
    </div>
    <?php if (empty($dailySeries)) { ?>
        <div class="uif-text-muted uif-text-sm uif-mt-2">No historical log series available yet.</div>
    <?php } ?>
</div>

<div class="uif-form-grid-12 rad-grid rad-g-3 uif-mb-4">
    <div class="uif-col-12">
        <div class="uif-card uif-shadow-sm rad-border-0">
            <div class="uif-card-body">
                <div class="uif-flex uif-justify-between uif-items-center uif-mb-2">
                    <h5 class="uif-card-title rad-mb-0">Access Control Snapshot</h5>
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

<div class="uif-card uif-shadow-sm rad-border-0 uif-mb-4">
    <div class="uif-card-body">
        <div class="uif-flex uif-justify-between uif-items-center uif-mb-2">
            <h5 class="uif-card-title rad-mb-0">Quick Actions</h5>
            <a class="uif-btn uif-btn-sm uif-btn-outline-neutral" href="<?php echo $this->runData['route']['rad_admin_url']; ?>/user/view">
                Users & Roles
            </a>
        </div>
        <div class="uif-form-grid-12 rad-grid rad-g-2">
            <div class="uif-col-6 rad-col-lg-3">
                <a class="uif-btn uif-btn-outline-primary uif-btn-sm uif-w-full" href="<?php echo $this->runData['route']['rad_admin_url']; ?>/space/add"><span class="rad-me-1" data-uif-icon="plus-circle" aria-hidden="true"></span>New Workspace</a>
            </div>
            <div class="uif-col-6 rad-col-lg-3">
                <a class="uif-btn uif-btn-outline-primary uif-btn-sm uif-w-full" href="<?php echo $this->runData['route']['rad_admin_url']; ?>/membership/view"><span class="rad-me-1" data-uif-icon="users" aria-hidden="true"></span>Manage Members</a>
            </div>
            <div class="uif-col-6 rad-col-lg-3">
                <a class="uif-btn uif-btn-outline-neutral uif-btn-sm uif-w-full" href="<?php echo $this->runData['route']['rad_admin_url']; ?>/permissionbindings/view"><span class="rad-me-1" data-uif-icon="key" aria-hidden="true"></span>Bindings</a>
            </div>
            <div class="uif-col-6 rad-col-lg-3">
                <a class="uif-btn uif-btn-outline-neutral uif-btn-sm uif-w-full" href="<?php echo $this->runData['route']['rad_admin_url']; ?>/accesslog/view"><span class="rad-me-1" data-uif-icon="activity" aria-hidden="true"></span>View Logs</a>
            </div>
            <div class="uif-col-6 rad-col-lg-3">
                <a class="uif-btn uif-btn-outline-neutral uif-btn-sm uif-w-full" href="<?php echo $this->runData['route']['rad_admin_url']; ?>/microservice/view"><span class="rad-me-1" data-uif-icon="box" aria-hidden="true"></span>Microservicelets</a>
            </div>
            <div class="uif-col-6 rad-col-lg-3">
                <a class="uif-btn uif-btn-outline-neutral uif-btn-sm uif-w-full" href="<?php echo $this->runData['route']['rad_admin_url']; ?>/upgrade/view"><span class="rad-me-1" data-uif-icon="repeat" aria-hidden="true"></span>Upgrades</a>
            </div>
            <div class="uif-col-12 rad-col-lg-6">
                <a class="uif-btn uif-btn-outline-neutral uif-btn-sm uif-w-full" href="<?php echo $this->runData['route']['rad_admin_url']; ?>/all/view"><span class="rad-me-1" data-uif-icon="grid" aria-hidden="true"></span>All RAD Admin</a>
            </div>
        </div>
    </div>
</div>

<div class="uif-form-grid-12 rad-grid rad-g-4 uif-mb-4">
    <div class="rad-col-lg-12">
        <div class="uif-card uif-shadow-sm rad-border-0">
            <div class="uif-card-body">
                <ul class="rad-navigation rad-tab-list uif-mb-3" role="tablist" data-rad-tabs>
                    <li class="rad-nav-item" role="presentation">
                        <button class="rad-nav-link active" role="tab" data-rad-target="#tab-errors" type="button">Recent Errors</button>
                    </li>
                    <li class="rad-nav-item" role="presentation">
                        <button class="rad-nav-link" role="tab" data-rad-target="#tab-requests" type="button">Recent Requests</button>
                    </li>
                </ul>
                <div class="rad-tab-panels">
                    <div class="rad-tab-panel fade show active" id="tab-errors" role="tabpanel">
                        <div class="uif-flex uif-justify-between uif-items-center uif-mb-3">
                            <h5 class="uif-card-title rad-mb-0">Recent Errors</h5>
                            <a class="uif-btn uif-btn-sm uif-btn-outline-neutral" href="<?php echo $this->runData['route']['rad_admin_url']; ?>/errorlog/view">View log</a>
                        </div>
                        <?php if (!empty($recentErrors)) { ?>
                            <div class="rad-list-group rad-list-group-flush">
                                <?php foreach ($recentErrors as $entry) { ?>
                                <div class="rad-list-group-item">
                                    <div class="uif-text-muted uif-text-sm"><?php echo htmlspecialchars($entry['timestamp']); ?></div>
                                    <pre class="rad-mb-0 rad-text-break recent-payload"><?php echo htmlspecialchars($entry['payload']); ?></pre>
                                </div>
                                <?php } ?>
                            </div>
                        <?php } else { ?>
                            <p class="uif-text-muted rad-mb-0">No errors recorded for the latest day.</p>
                        <?php } ?>
                    </div>
                    <div class="rad-tab-panel fade" id="tab-requests" role="tabpanel">
                        <div class="uif-flex uif-justify-between uif-items-center uif-mb-3">
                            <h5 class="uif-card-title rad-mb-0">Recent Requests</h5>
                            <a class="uif-btn uif-btn-sm uif-btn-outline-neutral" href="<?php echo $this->runData['route']['rad_admin_url']; ?>/accesslog/view">View log</a>
                        </div>
                        <?php if (!empty($recentAccess)) { ?>
                            <div class="rad-list-group rad-list-group-flush">
                                <?php foreach ($recentAccess as $entry) { ?>
                                <div class="rad-list-group-item">
                                    <div class="uif-text-muted uif-text-sm"><?php echo htmlspecialchars($entry['timestamp']); ?></div>
                                    <pre class="rad-mb-0 rad-text-break recent-payload"><?php echo htmlspecialchars($entry['payload']); ?></pre>
                                </div>
                                <?php } ?>
                            </div>
                        <?php } else { ?>
                            <p class="uif-text-muted rad-mb-0">No request records for the latest day.</p>
                        <?php } ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="uif-form-grid-12 rad-grid rad-g-4 uif-mb-4">
    <div class="rad-col-lg-8">
        <div class="uif-card uif-shadow-sm rad-border-0 rad-h-full">
            <div class="uif-card-body">
                <div class="uif-flex uif-justify-between uif-items-center uif-mb-3">
                    <h5 class="uif-card-title rad-mb-0">Top Workspaces</h5>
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
    <div class="rad-col-lg-4">
        <div class="uif-card uif-shadow-sm rad-border-0 rad-h-full">
            <div class="uif-card-body uif-flex uif-flex-col">
                <div class="uif-flex uif-justify-between uif-items-center uif-mb-3">
                    <h5 class="uif-card-title rad-mb-0">Pending Upgrades</h5>
                    <a class="uif-btn uif-btn-sm uif-btn-outline-neutral" href="<?php echo $this->runData['route']['rad_admin_url']; ?>/upgrade/view">Upgrade center</a>
                </div>
                <?php if (!empty($pendingUpgrades)) { ?>
                    <ul class="rad-list-group rad-list-group-flush uif-mb-3">
                        <?php foreach ($pendingUpgrades as $upgrade) { ?>
                        <li class="rad-list-group-item">
                            <div class="rad-fw-semibold"><?php echo htmlspecialchars($upgrade['id']); ?></div>
                            <div class="uif-text-muted uif-text-sm"><?php echo htmlspecialchars($upgrade['description']); ?></div>
                        </li>
                        <?php } ?>
                    </ul>
                <?php } else { ?>
                    <p class="uif-text-muted">No pending upgrade scripts detected.</p>
                <?php } ?>
                <a href="<?php echo $this->runData['route']['rad_admin_url']; ?>/membership/view" class="uif-btn uif-btn-outline-primary uif-btn-sm rad-mt-auto">
                    <span class="rad-me-1" data-uif-icon="users" aria-hidden="true"></span>Review memberships
                </a>
            </div>
        </div>
    </div>
</div>



<style>
.sparkline {
    height: 50px;
    margin-top: 0.5rem;
}
.sparkline .uif-chart-svg {
    width: 100% !important;
    height: 50px !important;
}
.dashboard-link {
    color: #0d6efd;
    transition: color 0.15s ease;
}
.dashboard-link:hover,
.dashboard-link:focus {
    color: #0a58ca;
    text-decoration: none;
}
.recent-payload {
    max-height: 120px;
    overflow: hidden;
}
.recent-payload.is-expanded {
    max-height: none;
}
</style>
<script>
(function () {
    document.querySelectorAll('[data-uif="tooltip"]').forEach(function (el) {
        if (window.RadAdminUI && window.RadAdminUI.initTooltips) {
            window.RadAdminUI.initTooltips(el.parentNode || document);
        }
    });
    document.querySelectorAll('.recent-payload').forEach(function (el) {
        el.addEventListener('click', function () {
            el.classList.toggle('is-expanded');
        });
    });

    if (window.BatoiUIF && window.BatoiUIF.chart && typeof window.BatoiUIF.chart.init === 'function') {
        document.querySelectorAll('[data-uif="chart"]').forEach(function (el) {
            if (!el.querySelector('.uif-chart-svg')) {
                window.BatoiUIF.chart.init(el);
            }
        });
    }
})();
</script>
    
</div>
