<?php
$sync = $this->runData['data']['sync'] ?? [];
$missingTables = $sync['missing_tables'] ?? [];
$orphanTables = $sync['orphan_tables'] ?? [];
$columnIssues = $sync['column_issues'] ?? [];
$microservices = $this->runData['data']['microservices'] ?? [];
$pending = $this->runData['data']['sync_confirm'] ?? null;
$logs = $this->runData['data']['sync_logs'] ?? [];
$radAdminUrl = $this->runData['route']['rad_admin_url'];
$formUrl = $radAdminUrl . '/appdata/runsync';
$csrfToken = htmlspecialchars($this->runData['request']->csrf_token ?? '', ENT_QUOTES, 'UTF-8');
$timezone = $this->runData['entity']['timezone'] ?? ($this->runData['config']['sys']['timezone_default'] ?? 'UTC');
$metrics = [
    'controllers' => $this->runData['data']['total_controllers'] ?? 0,
    'tables' => $this->runData['data']['total_tables'] ?? 0,
    'missing_tables' => count($missingTables),
    'orphan_tables' => count($orphanTables),
    'column_issues' => count($columnIssues),
];
?>

<div class="uif-card uif-shadow-sm rad-border-0 uif-mb-4">
    <div class="uif-card-body">
        <p class="uif-text-muted rad-mb-0">
            Detect missing tables, orphaned data models, and schema drift across all Data Model controllers. Use the actions below to repair inconsistencies.
        </p>
    </div>
</div>

<div class="uif-card uif-shadow-sm rad-border-0">
    <div class="rad-card-header">
        <strong>Recent sync runs</strong>
        <div class="uif-text-muted uif-text-sm">Latest activity is shown first.</div>
    </div>
    <div class="uif-card-body">
        <?php if (empty($logs)) { ?>
            <p class="uif-text-muted rad-mb-0">No sync activity recorded yet.</p>
        <?php } else { ?>
            <div class="uif-table-scroll">
                <table class="uif-table rad-table-sm rad-align-middle">
                    <thead class="rad-table-head">
                        <tr>
                            <th>Timestamp</th>
                            <th>Summary</th>
                            <th>Result</th>
                            <th>Details</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($logs as $log) { ?>
                            <?php $ts = !empty($log['timestamp']) ? \Core\Sys\TimeHelper::formatUtc($log['timestamp'], $timezone, 'M j, Y g:i a') : null; ?>
                            <tr>
                                <td><?php echo $ts ? htmlspecialchars($ts) : '—'; ?></td>
                                <td><?php echo htmlspecialchars($log['summary'] ?? ''); ?></td>
                                <td>
                                    <span class="uif-badge <?php echo (isset($log['result']) && $log['result'] === 'success') ? 'rad-text-bg-success' : 'rad-text-bg-danger'; ?>">
                                        <?php echo htmlspecialchars(ucfirst($log['result'] ?? '')); ?>
                                    </span>
                                </td>
                                <td class="uif-text-muted uif-text-sm"><?php echo htmlspecialchars($log['details'] ?? ''); ?></td>
                            </tr>
                        <?php } ?>
                    </tbody>
                </table>
            </div>
        <?php } ?>
    </div>
</div>

<div class="uif-form-grid-12 rad-grid rad-g-3 uif-mb-4">
    <div class="rad-col-md-4">
        <div class="uif-card rad-h-full uif-shadow-sm rad-border-0">
            <div class="uif-card-body">
                <div class="uif-text-muted rad-text-uppercase uif-text-sm uif-mb-1">Missing tables</div>
                <div class="rad-display-6"><?php echo count($missingTables); ?></div>
                <small class="uif-text-muted">Controllers without physical tables</small>
            </div>
        </div>
    </div>
    <div class="rad-col-md-4">
        <div class="uif-card rad-h-full uif-shadow-sm rad-border-0">
            <div class="uif-card-body">
                <div class="uif-text-muted rad-text-uppercase uif-text-sm uif-mb-1">Orphan tables</div>
                <div class="rad-display-6"><?php echo count($orphanTables); ?></div>
                <small class="uif-text-muted">Tables without Data Model controllers</small>
            </div>
        </div>
    </div>
    <div class="rad-col-md-4">
        <div class="uif-card rad-h-full uif-shadow-sm rad-border-0">
            <div class="uif-card-body">
                <div class="uif-text-muted rad-text-uppercase uif-text-sm uif-mb-1">Inventory</div>
                <div class="rad-display-6"><?php echo htmlspecialchars($metrics['tables']); ?></div>
                <small class="uif-text-muted">Total a_* tables (controllers: <?php echo htmlspecialchars($metrics['controllers']); ?>)</small>
            </div>
        </div>
    </div>
</div>

<?php if (!empty($pending)) { ?>
<div class="uif-card rad-border-warning uif-mb-4">
    <div class="rad-card-header rad-bg-warning-subtle uif-text-warning uif-flex uif-justify-between uif-items-center">
        <strong>Pending confirmation</strong>
        <div class="rad-btn-group rad-btn-group-sm">
            <a href="<?php echo $radAdminUrl; ?>/appdata/cancelsync" class="uif-btn uif-btn-outline-warning">Cancel</a>
        </div>
    </div>
    <div class="uif-card-body">
        <p class="uif-mb-3"><?php echo htmlspecialchars($pending['message'] ?? ''); ?></p>
        <form method="post" action="<?php echo $formUrl; ?>" class="rad-d-inline">
            <input type="hidden" name="csrf_token" value="<?php echo $csrfToken; ?>">
            <input type="hidden" name="action" value="<?php echo htmlspecialchars($pending['action']); ?>">
            <input type="hidden" name="confirm" value="1">
            <button class="uif-btn uif-btn-warning">
                <span data-uif-icon="check-square" aria-hidden="true"></span> Confirm and execute
            </button>
        </form>
    </div>
</div>
<?php } ?>

<div class="uif-card uif-shadow-sm rad-border-0 uif-mb-4">
    <div class="rad-card-header uif-flex uif-justify-between uif-items-center">
        <div>
            <strong>Controllers without tables</strong>
            <div class="uif-text-muted uif-text-sm">Create base tables and rebuild columns from metadata.</div>
        </div>
        <form method="post" action="<?php echo $formUrl; ?>">
            <input type="hidden" name="csrf_token" value="<?php echo $csrfToken; ?>">
            <input type="hidden" name="action" value="repair_tables">
            <button class="uif-btn rad-btn-primary uif-btn-sm" <?php echo empty($missingTables) ? 'disabled' : ''; ?>>
                <span data-uif-icon="tool" aria-hidden="true"></span> Create Tables
            </button>
        </form>
    </div>
    <div class="uif-card-body">
        <?php if (empty($missingTables)) { ?>
            <p class="uif-text-muted rad-mb-0">All data models have matching tables.</p>
        <?php } else { ?>
            <div class="uif-table-scroll">
                <table class="uif-table rad-table-sm rad-align-middle">
                    <thead class="rad-table-head">
                        <tr>
                            <th>Controller</th>
                            <th>Microservicelet</th>
                            <th>Expected Table</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($missingTables as $row) {
                            $controller = $row['controller'];
                            $msName = $row['microservice']['s_name'] ?? 'Unknown';
                        ?>
                        <tr>
                            <td><?php echo htmlspecialchars($controller['s_name']); ?></td>
                            <td><?php echo htmlspecialchars($msName); ?></td>
                            <td><code><?php echo htmlspecialchars($row['table']); ?></code></td>
                        </tr>
                        <?php } ?>
                    </tbody>
                </table>
            </div>
        <?php } ?>
    </div>
</div>

<div class="uif-card uif-shadow-sm rad-border-0 uif-mb-4">
    <div class="rad-card-header uif-flex uif-justify-between uif-items-center">
        <div>
            <strong>Schema inconsistencies</strong>
            <div class="uif-text-muted uif-text-sm">Add missing columns to align metadata and tables.</div>
        </div>
        <form method="post" action="<?php echo $formUrl; ?>">
            <input type="hidden" name="csrf_token" value="<?php echo $csrfToken; ?>">
            <input type="hidden" name="action" value="sync_columns">
            <button class="uif-btn uif-btn-outline-primary uif-btn-sm" <?php echo empty($columnIssues) ? 'disabled' : ''; ?>>
                <span data-uif-icon="repeat" aria-hidden="true"></span> Sync All
            </button>
        </form>
    </div>
    <div class="uif-card-body">
        <?php if (empty($columnIssues)) { ?>
            <p class="uif-text-muted rad-mb-0">No schema differences detected.</p>
        <?php } else { ?>
            <div class="uif-table-scroll">
                <table class="uif-table rad-table-sm rad-align-middle">
                    <thead class="rad-table-head">
                        <tr>
                            <th>Controller</th>
                            <th>Scope</th>
                            <th>Missing Columns</th>
                            <th>Extra Columns</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($columnIssues as $issue) {
                            $controller = $issue['controller'];
                            $scope = ((int)($controller['s_ms_id'] ?? 0) === 0) ? 'Global' : 'Microservicelet';
                        ?>
                        <tr>
                            <td><?php echo htmlspecialchars($controller['s_name']); ?></td>
                            <td>
                                <?php echo htmlspecialchars($scope); ?>
                                <?php if ((int)($controller['s_ms_id'] ?? 0) === 0): ?>
                                    <span class="uif-badge rad-text-bg-secondary rad-ms-1">s_ms_id = 0</span>
                                <?php endif; ?>
                            </td>
                            <td><?php echo empty($issue['missing']) ? '<span class="uif-text-muted">None</span>' : htmlspecialchars(implode(', ', $issue['missing'])); ?></td>
                            <td><?php echo empty($issue['extra']) ? '<span class="uif-text-muted">None</span>' : htmlspecialchars(implode(', ', $issue['extra'])); ?></td>
                            <td>
                                <form method="post" action="<?php echo $formUrl; ?>" class="rad-d-inline">
                                    <input type="hidden" name="csrf_token" value="<?php echo $csrfToken; ?>">
                                    <input type="hidden" name="action" value="sync_columns">
                                    <input type="hidden" name="controller_id" value="<?php echo (int)$controller['id']; ?>">
                                    <button class="uif-btn uif-btn-sm uif-btn-outline-neutral">
                                        <span data-uif-icon="wand" aria-hidden="true"></span> Sync
                                    </button>
                                </form>
                            </td>
                        </tr>
                        <?php } ?>
                    </tbody>
                </table>
            </div>
        <?php } ?>
    </div>
</div>

<div class="uif-card uif-shadow-sm rad-border-0 uif-mb-4">
    <div class="rad-card-header">
        <strong>Tables without Data Model controllers</strong>
        <div class="uif-text-muted uif-text-sm">Register orphan <code>a_*</code> tables by linking them to a microservicelet.</div>
    </div>
    <div class="uif-card-body">
        <?php if (empty($orphanTables)) { ?>
            <p class="uif-text-muted rad-mb-0">No orphan tables detected.</p>
        <?php } else { ?>
            <div class="uif-table-scroll">
                <table class="uif-table rad-table-sm rad-align-middle">
                    <thead class="rad-table-head">
                        <tr>
                            <th>Table</th>
                            <th>Register as</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($orphanTables as $table) { ?>
                        <tr>
                            <td><code><?php echo htmlspecialchars($table); ?></code></td>
                            <td>
                                <form class="uif-form-grid-12 rad-grid rad-g-2 uif-items-center" method="post" action="<?php echo $formUrl; ?>">
                                    <input type="hidden" name="csrf_token" value="<?php echo $csrfToken; ?>">
                                    <input type="hidden" name="action" value="register_table">
                                    <input type="hidden" name="table_name" value="<?php echo htmlspecialchars($table); ?>">
                                    <input type="hidden" name="microservice_id" value="0">
                                    <div class="rad-col-auto">
                                        <span class="uif-badge rad-text-bg-secondary">Global (s_ms_id = 0)</span>
                                    </div>
                                    <div class="rad-col-auto">
                                        <button class="uif-btn uif-btn-sm uif-btn-outline-primary">
                                            <span data-uif-icon="plus-circle" aria-hidden="true"></span> Register
                                        </button>
                                    </div>
                                </form>
                            </td>
                            <td></td>
                        </tr>
                        <?php } ?>
                    </tbody>
                </table>
            </div>
        <?php } ?>
    </div>
</div>
