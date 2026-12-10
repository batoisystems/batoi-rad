<?php
if (isset($this->runData['data']['lite_tables'])) {
    $tables = $this->runData['data']['lite_tables'];
    $admin = htmlspecialchars($this->runData['route']['rad_admin_url'], ENT_QUOTES, 'UTF-8');
    ?>
    <div class="rad-list-group">
        <?php foreach ($tables as $table) { ?>
            <a class="rad-list-group-item rad-list-group-item-action" href="<?php echo $admin; ?>/appdata/browse/<?php echo rawurlencode($table); ?>">
                <?php echo htmlspecialchars($table, ENT_QUOTES, 'UTF-8'); ?>
            </a>
        <?php } ?>
        <?php if ($tables === []) { ?><p class="uif-text-muted">No application tables on this page.</p><?php } ?>
    </div>
    <?php if ($this->runData['data']['more_tables']) { ?>
        <a class="uif-btn uif-btn-outline-neutral uif-mt-3" href="<?php echo $admin; ?>/appdata/view?after=<?php echo rawurlencode(end($tables)); ?>">Next tables</a>
    <?php }
    return;
}
$appdataList = $this->runData['data']['appdata'] ?? [];
$orphanTables = $this->runData['data']['orphan_tables'] ?? [];
$totalTables = count($appdataList);
$hiddenControllers = $this->runData['data']['hidden_controllers'] ?? [];
$allTables = $this->runData['data']['all_tables'] ?? [];
$inventory = $this->runData['data']['system_table_inventory'] ?? [];
$numberOfData = count($appdataList);
$statusSummary = [
    'active' => 0,
    'inactive' => 0,
    'archived' => 0,
    'suspended' => 0,
];
$filters = $this->runData['data']['filters'] ?? ['q' => '', 'status' => '', 'scope' => '', 'quick' => ''];
$listMode = $this->runData['data']['list_mode'] ?? 'normal';
$microserviceUsage = [];
$orphanCount = count($orphanTables);
foreach ($appdataList as $row) {
    $status = (int)($row['livestatus'] ?? 0);
    if ($status === 1) {
        $statusSummary['active']++;
    } elseif ($status === 2) {
        $statusSummary['archived']++;
    } elseif ($status === 0) {
        $statusSummary['inactive']++;
    } else {
        $statusSummary['suspended']++;
    }
    $msName = $row['s_ms_name'] ?? 'Unknown Microservicelet';
    if (!isset($microserviceUsage[$msName])) {
        $microserviceUsage[$msName] = 0;
    }
    $microserviceUsage[$msName]++;
}
$uniqueMicroservicelets = count($microserviceUsage);
$topMicroservicelets = $microserviceUsage;
arsort($topMicroservicelets);
$topMicroservicelets = array_slice($topMicroservicelets, 0, 5, true);
$syncStatus = $this->runData['data']['sync_status'] ?? null;
$timezone = $this->runData['entity']['timezone'] ?? ($this->runData['config']['sys']['timezone_default'] ?? 'UTC');

if (!function_exists('rad_appdata_badge')) {
    function rad_appdata_badge(?int $status): array {
        $map = [
            0 => ['label' => 'Inactive', 'class' => 'rad-text-bg-secondary'],
            1 => ['label' => 'Active', 'class' => 'rad-text-bg-success'],
            2 => ['label' => 'Archived', 'class' => 'rad-text-bg-danger'],
        ];
        return $map[$status] ?? ['label' => 'Suspended', 'class' => 'rad-text-bg-warning'];
    }
}
?>

<div class="appdata-hero uif-card uif-shadow-sm rad-border-0 uif-mb-4">
    <div class="uif-card-body uif-flex uif-flex-col rad-flex-lg-row rad-align-items-lg-center uif-justify-between">
        <div>
            <div class="rad-text-uppercase uif-text-sm uif-text-muted uif-mb-1">Application Data</div>
            <h3 class="rad-h4 uif-mb-2">Manage microservicelet data models</h3>
            <p class="uif-text-muted rad-mb-0">Track tables that power your RAD experiences, link them with business classes and data models, and keep your schema documentation organised.</p>
        </div>
        <div class="appdata-hero-cta uif-mt-3 rad-mt-lg-0">
            <div class="rad-btn-group">
                <a href="<?php echo htmlspecialchars($this->runData['route']['rad_admin_url'] . '/appdata/add?scope=global'); ?>" class="uif-btn rad-btn-primary">
                    <span class="rad-me-1" data-uif-icon="globe" aria-hidden="true"></span>New Controller (Global)
                </a>
                <a href="<?php echo htmlspecialchars($this->runData['route']['rad_admin_url'] . '/appdata/add?scope=scoped'); ?>" class="uif-btn uif-btn-outline-primary">
                    <span class="rad-me-1" data-uif-icon="org-chart" aria-hidden="true"></span>New Controller (Scoped)
                </a>
                <a href="<?php echo htmlspecialchars($this->runData['route']['rad_admin_url']); ?>/appdata/sync" class="uif-btn uif-btn-outline-neutral">
                    <span class="rad-me-1" data-uif-icon="org-chart" aria-hidden="true"></span>Sync & Diagnostics
                </a>
            </div>
        </div>
    </div>
</div>

<div class="uif-text-muted uif-text-sm uif-mb-4">
    Global: s_ms_id = 0 for shared/reference data. Scoped: tied to a microservicelet.
</div>

<div class="uif-card uif-mb-3">
    <div class="uif-card-body">
        <div class="uif-flex uif-flex-wrap uif-gap-2 uif-mb-3">
            <?php
                $baseUrl = $this->runData['route']['rad_admin_url'] . '/appdata/view';
                $quickFilters = [
                    ['key' => '', 'label' => 'All'],
                    ['key' => 'global', 'label' => 'Global only'],
                    ['key' => 'missing', 'label' => 'Missing table'],
                    ['key' => 'hidden', 'label' => 'Hidden controllers'],
                    ['key' => 'orphan', 'label' => 'Orphan tables'],
                ];
            ?>
            <?php foreach ($quickFilters as $chip) { ?>
                <?php
                    $params = [
                        'q' => $filters['q'] ?? '',
                        'status' => $filters['status'] ?? '',
                        'scope' => $filters['scope'] ?? '',
                    ];
                    if ($chip['key'] !== '') {
                        $params['quick'] = $chip['key'];
                    }
                    $url = $baseUrl;
                    if (!empty(array_filter($params, function ($v) { return $v !== ''; }))) {
                        $url .= '?' . http_build_query($params);
                    }
                    $isActive = ($filters['quick'] ?? '') === $chip['key'];
                ?>
                <a class="uif-btn uif-btn-sm <?php echo $isActive ? 'rad-btn-primary' : 'uif-btn-outline-neutral'; ?>" href="<?php echo htmlspecialchars($url); ?>">
                    <?php echo htmlspecialchars($chip['label']); ?>
                </a>
            <?php } ?>
        </div>
        <form class="uif-form-grid-12 rad-grid rad-g-2 uif-items-end" method="get">
            <input type="hidden" name="quick" value="<?php echo htmlspecialchars($filters['quick']); ?>">
            <div class="rad-col-md-4">
                <label for="appdata-view-q" class="uif-label">Search</label>
                <input id="appdata-view-q" type="text" name="q" class="uif-input rad-form-control-sm" placeholder="Name, table, description" value="<?php echo htmlspecialchars($filters['q']); ?>">
            </div>
            <div class="rad-col-md-3">
                <label for="appdata-view-status" class="uif-label">Status</label>
                <select id="appdata-view-status" name="status" class="uif-input rad-form-select-sm">
                    <option value="">All</option>
                    <option value="1" <?php echo $filters['status'] === '1' ? 'selected' : ''; ?>>Active</option>
                    <option value="0" <?php echo $filters['status'] === '0' ? 'selected' : ''; ?>>Inactive</option>
                    <option value="2" <?php echo $filters['status'] === '2' ? 'selected' : ''; ?>>Archived</option>
                    <option value="3" <?php echo $filters['status'] === '3' ? 'selected' : ''; ?>>Suspended</option>
                </select>
            </div>
            <div class="rad-col-md-3">
                <label for="appdata-view-scope" class="uif-label">Scope</label>
                <select id="appdata-view-scope" name="scope" class="uif-input rad-form-select-sm">
                    <option value="">All</option>
                    <option value="global" <?php echo $filters['scope'] === 'global' ? 'selected' : ''; ?>>Global</option>
                    <option value="platform" <?php echo $filters['scope'] === 'platform' ? 'selected' : ''; ?>>Platform</option>
                    <option value="workspace" <?php echo $filters['scope'] === 'workspace' ? 'selected' : ''; ?>>Workspace</option>
                </select>
            </div>
            <div class="rad-col-md-2 rad-display-grid uif-gap-2">
                <button type="submit" class="uif-btn rad-btn-primary uif-btn-sm"><span class="rad-me-1" data-uif-icon="filter" aria-hidden="true"></span>Apply</button>
                <?php if ($filters['q'] !== '' || $filters['status'] !== '' || $filters['scope'] !== '' || $filters['quick'] !== '') { ?>
                    <a href="<?php echo $this->runData['route']['rad_admin_url']; ?>/appdata/view" class="uif-btn uif-btn-outline-neutral uif-btn-sm">Reset</a>
                <?php } ?>
            </div>
        </form>
    </div>
</div>

<?php if (!empty($orphanTables)) { ?>
<div class="uif-alert uif-alert-warning rad-border-0 uif-shadow-sm">
    <div class="uif-flex uif-justify-between uif-items-center uif-flex-wrap uif-gap-2">
        <div>
            <div class="rad-fw-semibold">Unregistered a_* tables (<?php echo count($orphanTables); ?>)</div>
            <div class="uif-text-muted uif-text-sm">These tables have no data controller yet. Register them via Sync & Diagnostics.</div>
        </div>
        <a href="<?php echo htmlspecialchars($this->runData['route']['rad_admin_url']); ?>/appdata/sync" class="uif-btn uif-btn-sm uif-btn-outline-primary">
            <span class="rad-me-1" data-uif-icon="org-chart" aria-hidden="true"></span>Open Sync
        </a>
    </div>
    <div class="uif-mt-2 uif-flex uif-flex-wrap uif-gap-1">
        <?php foreach ($orphanTables as $table) { ?>
            <span class="uif-badge uif-bg-surface rad-text-dark uif-border"><code><?php echo htmlspecialchars($table); ?></code></span>
        <?php } ?>
    </div>
</div>
<?php } ?>

<?php if (!empty($hiddenControllers)) { ?>
<div class="uif-alert uif-alert-info rad-border-0 uif-shadow-sm">
    <div class="uif-flex uif-justify-between uif-items-center uif-flex-wrap uif-gap-2">
        <div>
            <div class="rad-fw-semibold">Hidden business classes & data models (<?php echo count($hiddenControllers); ?>)</div>
            <div class="uif-text-muted uif-text-sm">These entries exist but are hidden due to microservice visibility or role restrictions.</div>
        </div>
    </div>
    <div class="uif-mt-2 uif-flex uif-flex-wrap uif-gap-1">
        <?php foreach ($hiddenControllers as $ctrl) { ?>
            <span class="uif-badge uif-bg-surface rad-text-dark uif-border">
                <?php echo htmlspecialchars($ctrl['s_name'] ?? ''); ?>
                <span class="uif-text-muted">ID: <?php echo (int)($ctrl['id'] ?? 0); ?> · UID: <?php echo htmlspecialchars($ctrl['uid'] ?? '-'); ?></span>
                <span class="uif-text-muted">(
                    <?php echo (int)($ctrl['s_ms_id'] ?? 0) === 0 ? 'Global' : htmlspecialchars($ctrl['s_ms_name'] ?? ''); ?>
                    · ID: <?php echo (int)($ctrl['s_ms_id'] ?? 0); ?>
                    · UID: <?php echo htmlspecialchars($ctrl['s_ms_uid'] ?? ''); ?>
                )</span>
            </span>
        <?php } ?>
    </div>
</div>
<?php } ?>

<div class="uif-card uif-shadow-sm rad-border-0 uif-mb-4">
    <div class="uif-card-body uif-flex uif-justify-between uif-items-center uif-flex-wrap uif-gap-2">
        <div>
            <h5 class="uif-mb-1">Data Model Sync Utility</h5>
            <small class="uif-text-muted">Scan for missing tables or schema drift across all application data models.</small>
            <?php if (!empty($syncStatus)) { ?>
                <div class="uif-mt-2">
                    <?php
                        $result = strtolower($syncStatus['result'] ?? '');
                        $badgeClass = $result === 'success' ? 'rad-text-bg-success' : 'rad-text-bg-danger';
                        $time = !empty($syncStatus['timestamp']) ? \Core\Sys\TimeHelper::formatUtc($syncStatus['timestamp'], $timezone, 'M j, g:i a') : '';
                    ?>
                    <span class="uif-badge <?php echo $badgeClass; ?>">
                        Last run: <?php echo htmlspecialchars(ucfirst($syncStatus['result'] ?? '')); ?><?php echo $time ? ' · ' . htmlspecialchars($time) : ''; ?>
                    </span>
                </div>
            <?php } ?>
        </div>
        <a href="<?php echo htmlspecialchars($this->runData['route']['rad_admin_url']); ?>/appdata/sync" class="uif-btn uif-btn-outline-primary">
            <span data-uif-icon="org-chart" aria-hidden="true"></span> Open Sync Tool
        </a>
    </div>
    <?php if (!empty($allTables)) { ?>
        <div class="rad-border-top uif-px-3 uif-py-2 uif-flex uif-flex-wrap uif-items-center uif-gap-2">
            <div class="rad-fw-semibold uif-text-sm">Detected a_* tables (<?php echo count($allTables); ?>)</div>
            <div class="uif-flex uif-flex-wrap uif-gap-1">
                <?php foreach ($allTables as $tbl) { ?>
                    <span class="uif-badge uif-bg-surface rad-text-dark uif-border"><code><?php echo htmlspecialchars($tbl); ?></code></span>
                <?php } ?>
            </div>
        </div>
    <?php } ?>
</div>

<?php if ($numberOfData > 0) { ?>
<div class="uif-form-grid-12 rad-grid rad-g-3 uif-mb-4 appdata-stats">
    <div class="uif-col-6 rad-col-md-3">
        <div class="uif-card uif-shadow-sm rad-border-0 rad-h-full">
            <div class="uif-card-body">
                <div class="uif-text-muted rad-text-uppercase uif-text-sm uif-mb-1">Tables</div>
                <div class="rad-display-6 rad-fw-semibold"><?php echo number_format($numberOfData); ?></div>
                <small class="uif-text-muted">Tracked data models</small>
            </div>
        </div>
    </div>
    <div class="uif-col-6 rad-col-md-3">
        <div class="uif-card uif-shadow-sm rad-border-0 rad-h-full">
            <div class="uif-card-body">
                <div class="uif-text-muted rad-text-uppercase uif-text-sm uif-mb-1">Active</div>
                <div class="rad-display-6 rad-fw-semibold uif-text-success"><?php echo number_format($statusSummary['active']); ?></div>
                <small class="uif-text-muted">Serving live traffic</small>
            </div>
        </div>
    </div>
    <div class="uif-col-6 rad-col-md-3">
        <div class="uif-card uif-shadow-sm rad-border-0 rad-h-full">
            <div class="uif-card-body">
                <div class="uif-text-muted rad-text-uppercase uif-text-sm uif-mb-1">Inactive</div>
                <div class="rad-display-6 rad-fw-semibold uif-text-muted"><?php echo number_format($statusSummary['inactive']); ?></div>
                <small class="uif-text-muted">Awaiting activation</small>
            </div>
        </div>
    </div>
    <div class="uif-col-6 rad-col-md-3">
        <div class="uif-card uif-shadow-sm rad-border-0 rad-h-full">
            <div class="uif-card-body">
                <div class="uif-text-muted rad-text-uppercase uif-text-sm uif-mb-1">Microservicelets</div>
                <div class="rad-display-6 rad-fw-semibold uif-text-primary"><?php echo number_format($uniqueMicroservicelets); ?></div>
                <small class="uif-text-muted">Owning a data model</small>
            </div>
        </div>
    </div>
    <div class="uif-col-6 rad-col-md-3">
        <div class="uif-card uif-shadow-sm rad-border-0 rad-h-full">
            <div class="uif-card-body">
                <div class="uif-text-muted rad-text-uppercase uif-text-sm uif-mb-1">Orphan Tables</div>
                <div class="rad-display-6 rad-fw-semibold uif-text-warning"><?php echo number_format($orphanCount); ?></div>
                <small class="uif-text-muted">Tables without a model</small>
            </div>
        </div>
    </div>
</div>

<div class="uif-form-grid-12 rad-grid rad-g-3 uif-mb-4">
    <div class="rad-col-lg-8">
        <div class="uif-card uif-shadow-sm rad-border-0 rad-h-full appdata-quick-actions">
            <div class="uif-card-body">
                <div class="uif-flex uif-justify-between uif-items-center uif-mb-3 uif-flex-wrap uif-gap-3">
                    <div>
                        <h5 class="uif-card-title rad-mb-0">Quick actions</h5>
                        <small class="uif-text-muted">Speed up day-to-day modelling work</small>
                    </div>
                    <a href="<?php echo htmlspecialchars($this->runData['route']['rad_admin_url'] . '/appdata/add'); ?>" class="uif-btn uif-btn-sm uif-btn-outline-primary">
                        <span class="rad-me-1" data-uif-icon="org-chart" aria-hidden="true"></span>New from scratch
                    </a>
                </div>
                <div class="uif-form-grid-12 rad-grid rad-g-3">
                    <div class="rad-col-md-6">
                        <div class="appdata-quick-card uif-border uif-rounded-lg uif-p-3 rad-h-full">
                            <div class="uif-flex uif-items-center uif-mb-2">
                                <span class="appdata-quick-icon uif-text-primary rad-me-2"><span data-uif-icon="cloud-upload" aria-hidden="true"></span></span>
                                <strong>Import table definition</strong>
                            </div>
                            <p class="uif-text-muted uif-text-sm uif-mb-2">Start from an existing SQL table using the execute SQL tool.</p>
                            <a class="uif-text-sm" href="<?php echo htmlspecialchars($this->runData['route']['rad_admin_url'] . '/appdata/executesql'); ?>">Open SQL console <span class="rad-ms-1" data-uif-icon="arrow-up-right" aria-hidden="true"></span></a>
                        </div>
                    </div>
                    <div class="rad-col-md-6">
                            <div class="appdata-quick-card uif-border uif-rounded-lg uif-p-3 rad-h-full">
                                <div class="uif-flex uif-items-center uif-mb-2">
                                    <span class="appdata-quick-icon uif-text-warning rad-me-2"><span data-uif-icon="workflow" aria-hidden="true"></span></span>
                                    <strong>Review linked business classes</strong>
                                </div>
                                <p class="uif-text-muted uif-text-sm uif-mb-2">Ensure the right business logic is reading/writing your tables.</p>
                                <a class="uif-text-sm" href="<?php echo htmlspecialchars($this->runData['route']['rad_admin_url'] . '/controller/view'); ?>">Go to business classes <span class="rad-ms-1" data-uif-icon="arrow-up-right" aria-hidden="true"></span></a>
                            </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="rad-col-lg-4">
        <div class="uif-card uif-shadow-sm rad-border-0 rad-h-full appdata-usage-card">
            <div class="uif-card-body">
                <h5 class="uif-card-title">Usage highlights</h5>
                <p class="uif-text-muted uif-text-sm uif-mb-3">Top microservicelets owning data tables.</p>
                <?php if (!empty($topMicroservicelets)) { ?>
                    <ul class="rad-list-group rad-list-group-flush appdata-usage-list">
                        <?php foreach ($topMicroservicelets as $msName => $count) { ?>
                            <li class="rad-list-group-item uif-flex uif-justify-between uif-items-center">
                                <span class="rad-fw-semibold"><?php echo htmlspecialchars($msName); ?></span>
                                <span class="uif-badge rad-rounded-pill rad-text-bg-light"><?php echo number_format($count); ?></span>
                            </li>
                        <?php } ?>
                    </ul>
                <?php } else { ?>
                    <p class="uif-text-muted rad-mb-0">Data will appear once tables are registered.</p>
                <?php } ?>
            </div>
        </div>
    </div>
</div>

<div class="uif-card uif-shadow-sm rad-border-0">
    <div class="rad-card-header rad-border-0 uif-bg-elevated uif-flex uif-flex-wrap uif-justify-between uif-items-center uif-gap-2">
        <div>
            <h5 class="rad-mb-0">
                <?php echo $listMode === 'hidden' ? 'Hidden data models' : ($listMode === 'orphan' ? 'Orphan tables' : 'All application data tables'); ?>
            </h5>
            <small class="uif-text-muted">Search, sort, and export the current catalogue.</small>
        </div>
        <div class="uif-flex uif-flex-wrap uif-gap-2">
            <div class="rad-table-tools uif-input-group rad-input-group-sm">
                <span class="uif-input-group-addon"><span data-uif-icon="search" aria-hidden="true"></span></span>
                <input type="search" class="uif-input" placeholder="Search table" aria-label="Search tables" data-uif-table-filter="#msTable">
            </div>
            <a href="<?php echo htmlspecialchars($this->runData['route']['rad_admin_url'] . '/appdata/add'); ?>" class="uif-btn uif-btn-sm uif-btn-outline-primary">
                <span class="rad-me-1" data-uif-icon="plus" aria-hidden="true"></span>Table
            </a>
            <a href="<?php echo htmlspecialchars($this->runData['route']['rad_admin_url'] . '/appdata/executesql'); ?>" class="uif-btn uif-btn-sm uif-btn-outline-neutral">
                <span class="rad-me-1" data-uif-icon="terminal" aria-hidden="true"></span>SQL
            </a>
        </div>
    </div>
    <div class="uif-card-body">
        <div class="uif-table-scroll">
            <table
                class="uif-table rad-table-hover rad-align-middle"
                id="msTable"
                data-uif="table"
            >
                <thead class="rad-table-head">
                    <tr>
                        <th data-uif-sort="asc">Data Model</th>
                        <th data-uif-sort="asc">Table</th>
                        <th data-uif-sort="asc">Status</th>
                        <th data-uif-sort="asc">Microservicelet</th>
                        <th data-uif-sort="asc">Description</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($appdataList as $appdata) { ?>
                        <?php $badge = rad_appdata_badge(isset($appdata['livestatus']) ? (int)$appdata['livestatus'] : null); ?>
                        <tr>
                            <td>
                                <div class="rad-fw-semibold"><?php echo htmlspecialchars($appdata['s_name'] ?? 'Unknown'); ?></div>
                                <small class="uif-text-muted">ID: <?php echo (int)($appdata['id'] ?? 0); ?> · UID: <?php echo htmlspecialchars($appdata['uid'] ?? '-'); ?></small>
                            </td>
                            <td>
                                <div class="rad-fw-semibold"><code><?php echo htmlspecialchars($appdata['s_table_name'] ?? ''); ?></code></div>
                                <?php
                                    echo !empty($appdata['table_exists'])
                                        ? '<span class="uif-badge rad-text-bg-success">Table exists</span>'
                                        : '<span class="uif-badge rad-text-bg-warning">Missing table</span>';
                                ?>
                                <?php if (!empty($appdata['is_orphan_table'])) { ?>
                                    <span class="uif-badge rad-text-bg-danger">Orphan</span>
                                <?php } ?>
                            </td>
                            <td>
                                <?php if ($appdata['livestatus'] === null) { ?>
                                    <span class="uif-text-muted">—</span>
                                <?php } else { ?>
                                    <span class="uif-badge <?php echo $badge['class']; ?>"><?php echo $badge['label']; ?></span>
                                <?php } ?>
                            </td>
                            <td>
                                <?php if (!empty($appdata['s_ms_uid'])) { ?>
                                    <a href="<?php echo htmlspecialchars($this->runData['route']['rad_admin_url'] . '/microservice/detail/' . $appdata['s_ms_uid']); ?>" class="rad-fw-semibold">
                                        <?php echo htmlspecialchars($appdata['s_ms_name'] ?? 'Microservicelet'); ?>
                                    </a>
                                    <div class="uif-text-sm uif-text-muted">ID: <?php echo (int)($appdata['s_ms_id'] ?? 0); ?> · UID: <?php echo htmlspecialchars($appdata['s_ms_uid']); ?></div>
                                <?php } else { ?>
                                    <?php echo htmlspecialchars($appdata['s_ms_name'] ?? ''); ?>
                                    <div class="uif-text-sm uif-text-muted">ID: 0 · UID: —</div>
                                <?php } ?>
                            </td>
                            <td class="uif-text-muted"><?php echo htmlspecialchars($appdata['s_description'] ?? '—'); ?></td>
                            <td>
                                <?php if (!empty($appdata['uid'])) { ?>
                                    <a href="<?php echo htmlspecialchars($this->runData['route']['rad_admin_url'] . '/controller/detail/' . ($appdata['uid'] ?? '')); ?>" class="uif-btn uif-btn-sm uif-btn-outline-primary">
                                        <span data-uif-icon="eye" aria-hidden="true"></span> View
                                    </a>
                                <?php } else { ?>
                                    <a href="<?php echo htmlspecialchars($this->runData['route']['rad_admin_url']); ?>/appdata/sync" class="uif-btn uif-btn-sm uif-btn-outline-neutral">
                                        <span data-uif-icon="org-chart" aria-hidden="true"></span> Sync
                                    </a>
                                <?php } ?>
                            </td>
                        </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
<?php } else { ?>
<div class="uif-text-center rad-py-5">
    <img src="<?php echo htmlspecialchars($this->runData['route']['rad_assets_url']); ?>/img/no-ms.svg" alt="No application data table created." height="200">
    <h2 class="rad-h4 uif-mt-3">No application data tables yet</h2>
    <p class="uif-text-muted">Start by creating a table or import an existing SQL schema.</p>
    <div class="uif-flex uif-justify-center uif-gap-2">
        <a href="<?php echo htmlspecialchars($this->runData['route']['rad_admin_url'] . '/appdata/add'); ?>" class="uif-btn rad-btn-primary">
            <span class="rad-me-1" data-uif-icon="plus-circle" aria-hidden="true"></span>Create table
        </a>
        <a href="<?php echo htmlspecialchars($this->runData['route']['rad_admin_url'] . '/appdata/executesql'); ?>" class="uif-btn uif-btn-outline-neutral">
            <span class="rad-me-1" data-uif-icon="terminal" aria-hidden="true"></span>Execute SQL
        </a>
    </div>
</div>
<?php } ?>
