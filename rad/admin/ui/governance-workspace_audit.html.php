<?php
$report = $this->runData['data']['audit_report'] ?? [];
$summary = $report['summary'] ?? ['ms_total' => 0, 'file_total' => 0, 'issue_total' => 0];
$issues = $report['issues'] ?? [];
$filters = $this->runData['data']['filters'] ?? ['q' => '', 'ms' => '', 'route_id' => '', 'route_uid' => '', 'source' => ''];
$pagination = $this->runData['data']['pagination'] ?? ['page' => 1, 'per_page' => 25, 'total' => 0, 'total_pages' => 1];
$radAdminUrl = $this->runData['route']['rad_admin_url'];
?>

<div class="uif-card rad-border-0 uif-shadow-sm uif-mb-4">
    <div class="uif-card-body uif-flex uif-flex-wrap uif-items-center uif-justify-between uif-gap-3">
        <div>
            <h2 class="rad-h5 uif-mb-1">Workspace SQL Audit</h2>
            <p class="uif-text-muted rad-mb-0">Scans workspace-scoped microservicelets for SQL calls that appear to miss space_id scoping.</p>
        </div>
        <form method="post" action="<?php echo $radAdminUrl; ?>/governance/workspace-audit">
            <input type="hidden" name="action" value="workspace_audit_scan">
            <button type="submit" class="uif-btn rad-btn-primary">
                <span class="rad-me-1" data-uif-icon="plug-zap" aria-hidden="true"></span>Run Scan
            </button>
        </form>
    </div>
</div>

<div class="uif-form-grid-12 rad-grid rad-g-3 uif-mb-4">
    <div class="rad-col-md-4">
        <div class="uif-card uif-shadow-sm rad-h-full">
            <div class="uif-card-body">
                <div class="uif-text-muted uif-text-sm">Workspace microservicelets</div>
                <div class="rad-h4 rad-mb-0"><?php echo (int)($summary['ms_total'] ?? 0); ?></div>
            </div>
        </div>
    </div>
    <div class="rad-col-md-4">
        <div class="uif-card uif-shadow-sm rad-h-full">
            <div class="uif-card-body">
                <div class="uif-text-muted uif-text-sm">Files scanned</div>
                <div class="rad-h4 rad-mb-0"><?php echo (int)($summary['file_total'] ?? 0); ?></div>
            </div>
        </div>
    </div>
    <div class="rad-col-md-4">
        <div class="uif-card uif-shadow-sm rad-h-full">
            <div class="uif-card-body">
                <div class="uif-text-muted uif-text-sm">Potential issues</div>
                <div class="rad-h4 rad-mb-0"><?php echo (int)($summary['issue_total'] ?? 0); ?></div>
            </div>
        </div>
    </div>
</div>

<div class="uif-card uif-shadow-sm uif-mb-4">
    <div class="rad-card-header uif-bg-elevated uif-flex uif-items-center uif-justify-between">
        <h3 class="rad-h6 rad-mb-0">Findings</h3>
        <span class="uif-text-muted uif-text-sm"><?php echo htmlspecialchars($report['generated_at'] ?? 'No report yet'); ?></span>
    </div>
    <div class="uif-card-body">
        <form method="get" action="<?php echo $radAdminUrl; ?>/governance/workspace-audit" class="uif-form-grid-12 rad-grid rad-g-2 uif-items-end uif-mb-3">
            <div class="uif-col-12 rad-col-lg-3">
                <label for="governance-workspace_audit-q" class="uif-label">Search</label>
                <input id="governance-workspace_audit-q" type="text" class="uif-input" name="q" value="<?php echo htmlspecialchars($filters['q'] ?? ''); ?>" placeholder="File, snippet, route">
            </div>
            <div class="uif-col-12 rad-col-lg-3">
                <label for="governance-workspace_audit-ms" class="uif-label">Microservicelet</label>
                <input id="governance-workspace_audit-ms" type="text" class="uif-input" name="ms" value="<?php echo htmlspecialchars($filters['ms'] ?? ''); ?>" placeholder="ms name">
            </div>
            <div class="uif-col-6 rad-col-lg-2">
                <label for="governance-workspace_audit-route_id" class="uif-label">Route ID</label>
                <input id="governance-workspace_audit-route_id" type="text" class="uif-input" name="route_id" value="<?php echo htmlspecialchars($filters['route_id'] ?? ''); ?>">
            </div>
            <div class="uif-col-6 rad-col-lg-2">
                <label for="governance-workspace_audit-route_uid" class="uif-label">Route UID</label>
                <input id="governance-workspace_audit-route_uid" type="text" class="uif-input" name="route_uid" value="<?php echo htmlspecialchars($filters['route_uid'] ?? ''); ?>">
            </div>
            <div class="uif-col-6 rad-col-lg-2">
                <label for="governance-workspace_audit-source" class="uif-label">Source</label>
                <select id="governance-workspace_audit-source" name="source" class="uif-input">
                    <option value="">All</option>
                    <option value="route" <?php echo ($filters['source'] === 'route') ? 'selected' : ''; ?>>Route</option>
                    <option value="template" <?php echo ($filters['source'] === 'template') ? 'selected' : ''; ?>>Template</option>
                </select>
            </div>
            <div class="uif-col-6 rad-col-lg-1">
                <label for="governance-workspace_audit-per_page" class="uif-label">Per page</label>
                <select id="governance-workspace_audit-per_page" name="per_page" class="uif-input">
                    <?php foreach ([10,25,50,100,200] as $opt): ?>
                        <option value="<?php echo $opt; ?>" <?php echo ($pagination['per_page'] == $opt) ? 'selected' : ''; ?>><?php echo $opt; ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="uif-col-6 rad-col-lg-1 rad-display-grid">
                <button type="submit" class="uif-btn uif-btn-outline-neutral">Apply</button>
            </div>
        </form>
        <?php if (empty($issues)): ?>
            <div class="uif-alert uif-alert-success rad-mb-0">No issues found in the latest scan.</div>
        <?php else: ?>
            <div class="uif-table-scroll">
                <table class="uif-table rad-align-middle">
                    <thead>
                        <tr>
                            <th>Microservicelet</th>
                            <th>Location</th>
                            <th>Call</th>
                            <th>Tables</th>
                            <th>Snippet</th>
                            <th class="uif-text-right">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($issues as $issue): ?>
                            <tr>
                                <td><?php echo htmlspecialchars($issue['ms_name'] ?? ''); ?></td>
                                <td>
                                    <?php if (($issue['source'] ?? '') === 'template'): ?>
                                        <div class="uif-text-sm uif-text-muted">Template</div>
                                        <div class="rad-fw-semibold"><?php echo htmlspecialchars($issue['template'] ?? ''); ?></div>
                                        <div class="uif-text-muted uif-text-sm"><?php echo htmlspecialchars($issue['file'] ?? ''); ?></div>
                                    <?php else: ?>
                                        <div class="uif-text-sm uif-text-muted">Route</div>
                                        <div class="rad-fw-semibold">ID: <?php echo htmlspecialchars($issue['route_id'] ?? ''); ?></div>
                                        <div class="uif-text-muted uif-text-sm">UID: <?php echo htmlspecialchars($issue['route_uid'] ?? ''); ?></div>
                                        <?php if (!empty($issue['route_name'])): ?>
                                            <div class="uif-text-muted uif-text-sm"><?php echo htmlspecialchars($issue['route_name']); ?></div>
                                        <?php endif; ?>
                                        <div class="uif-text-muted uif-text-sm"><?php echo htmlspecialchars($issue['file'] ?? ''); ?></div>
                                    <?php endif; ?>
                                </td>
                                <td><span class="uif-badge rad-text-bg-warning"><?php echo htmlspecialchars($issue['call_type'] ?? ''); ?></span></td>
                                <td class="uif-text-muted uif-text-sm">
                                    <?php echo htmlspecialchars(implode(', ', $issue['tables'] ?? [])); ?>
                                </td>
                                <td class="uif-text-muted uif-text-sm"><?php echo htmlspecialchars($issue['snippet'] ?? ''); ?></td>
                                <td class="uif-text-right">
                                    <form method="post" action="<?php echo $radAdminUrl; ?>/governance/workspace-audit" class="rad-d-inline">
                                        <input type="hidden" name="action" value="workspace_audit_ignore">
                                        <input type="hidden" name="ignore_key" value="<?php echo htmlspecialchars($issue['key'] ?? ''); ?>">
                                        <button type="submit" class="uif-btn uif-btn-outline-neutral uif-btn-sm">Ignore</button>
                                    </form>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </div>
</div>

<?php if (($pagination['total_pages'] ?? 1) > 1): ?>
<nav class="uif-flex uif-justify-between uif-items-center">
    <div class="uif-text-muted uif-text-sm">
        Showing page <?php echo (int)$pagination['page']; ?> of <?php echo (int)$pagination['total_pages']; ?>
        (<?php echo (int)$pagination['total']; ?> issues)
    </div>
    <ul class="uif-pagination rad-mb-0">
        <?php
        $baseParams = $filters;
        $baseParams['per_page'] = $pagination['per_page'];
        $baseQuery = http_build_query(array_filter($baseParams, fn($v) => $v !== '' && $v !== null));
        $baseUrl = $radAdminUrl . '/governance/workspace-audit' . ($baseQuery ? '?' . $baseQuery . '&' : '?');
        $prevPage = max(1, (int)$pagination['page'] - 1);
        $nextPage = min((int)$pagination['total_pages'], (int)$pagination['page'] + 1);
        ?>
        <li class="rad-page-item <?php echo ($pagination['page'] <= 1) ? 'disabled' : ''; ?>">
            <a class="rad-page-link" href="<?php echo $baseUrl . 'page=' . $prevPage; ?>">Prev</a>
        </li>
        <li class="rad-page-item <?php echo ($pagination['page'] >= $pagination['total_pages']) ? 'disabled' : ''; ?>">
            <a class="rad-page-link" href="<?php echo $baseUrl . 'page=' . $nextPage; ?>">Next</a>
        </li>
    </ul>
</nav>
<?php endif; ?>
