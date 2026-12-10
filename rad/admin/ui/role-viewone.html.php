<?php
$profile = $this->runData['data']['role_profile'] ?? [];
$assignments = $this->runData['data']['role_assignments'] ?? [];
$detailStats = $this->runData['data']['role_detail_stats'] ?? [];
$activity = $this->runData['data']['role_activity'] ?? [];
$diagnostics = $this->runData['data']['role_diagnostics'] ?? [];
$charts = $this->runData['data']['role_charts'] ?? ['scope' => ['labels' => [], 'values' => []], 'spaces' => ['labels' => [], 'values' => []]];
$assignmentPagination = $this->runData['data']['role_assignment_pagination'] ?? ['page' => 1, 'per_page' => 25, 'total' => 0, 'total_pages' => 1];
$assignmentTotal = (int)($assignmentPagination['total'] ?? 0);
$assignmentPage = (int)($assignmentPagination['page'] ?? 1);
$assignmentPages = max(1, (int)($assignmentPagination['total_pages'] ?? 1));
$assignmentPerPage = (int)($assignmentPagination['per_page'] ?? 25);
$radAdminUrl = $this->runData['route']['rad_admin_url'];
$uid = htmlspecialchars($profile['uid'] ?? '');
$roleId = (int)($profile['id'] ?? 0);
$archiveContext = $this->runData['data']['role_archive'] ?? ['assignments' => [], 'assignments_total' => 0, 'replacement_roles' => [], 'can_archive' => false];
$canArchive = !empty($archiveContext['can_archive']);
$archiveAssignments = $archiveContext['assignments'] ?? [];
$archiveAssignmentTotal = (int)($archiveContext['assignments_total'] ?? 0);
$replacementRoles = $archiveContext['replacement_roles'] ?? [];
$statusMeta = $profile['status_meta'] ?? ['label' => 'Status', 'badge' => 'secondary'];
$scopeMeta = $profile['scope_meta'] ?? ['label' => 'Scope', 'badge' => 'secondary'];
$baseAssignmentsUrl = $radAdminUrl . '/role/viewone/' . $uid;
?>

<div class="uif-card uif-mb-3 uif-shadow-sm">
    <div class="uif-card-body uif-flex uif-flex-col rad-flex-md-row uif-justify-between uif-items-start rad-align-items-md-center uif-gap-3">
        <div>
            <h2 class="rad-h4 uif-mb-1"><?php echo htmlspecialchars($profile['name'] ?? 'Role'); ?></h2>
            <div class="uif-text-muted uif-text-sm">UID:
                <span class="role-uid"><?php echo $uid; ?></span>
                <button class="uif-btn rad-btn-link uif-btn-sm uif-p-0 rad-ms-1 copy-uid" data-uid="<?php echo $uid; ?>">
                    <span data-uif-icon="clipboard" aria-hidden="true"></span> Copy
                </button>
            </div>
            <?php if ($roleId > 0): ?>
                <div class="uif-text-muted uif-text-sm">ID: <?php echo $roleId; ?></div>
            <?php endif; ?>
            <?php if (!empty($profile['code'])): ?>
                <div class="uif-text-muted uif-text-sm">Code: <?php echo htmlspecialchars($profile['code']); ?></div>
            <?php endif; ?>
        </div>
        <div class="uif-flex uif-flex-wrap uif-gap-2 uif-items-center">
            <span class="uif-badge rad-bg-<?php echo htmlspecialchars($statusMeta['badge']); ?>">
                <?php echo htmlspecialchars($statusMeta['label']); ?>
            </span>
            <span class="uif-badge rad-bg-<?php echo htmlspecialchars($profile['saas_badge'] ?? 'secondary'); ?>">
                <?php echo htmlspecialchars($profile['saas_label'] ?? 'Role'); ?>
            </span>
            <span class="uif-badge rad-bg-<?php echo htmlspecialchars($scopeMeta['badge']); ?>">
                <?php echo htmlspecialchars($scopeMeta['label']); ?>
            </span>
        </div>
        <div class="rad-btn-group">
            <a href="<?php echo $radAdminUrl; ?>/role/sniff/<?php echo $uid; ?>" class="uif-btn uif-btn-outline-neutral">
                <span class="rad-me-1" data-uif-icon="clipboard-list" aria-hidden="true"></span>Meta Sniff
            </a>
            <a href="<?php echo $radAdminUrl; ?>/role/edit/<?php echo $uid; ?>" class="uif-btn rad-btn-primary">
                <span class="rad-me-1" data-uif-icon="edit" aria-hidden="true"></span>Edit Role
            </a>
            <a href="<?php echo $radAdminUrl; ?>/user/view" class="uif-btn uif-btn-outline-neutral">
                <span class="rad-me-1" data-uif-icon="users" aria-hidden="true"></span>Users
            </a>
            <?php if ($canArchive): ?>
                <button type="button" class="uif-btn uif-btn-outline-danger" data-rad-open data-rad-target="#archiveRoleModal">
                    <span class="rad-me-1" data-uif-icon="archive" aria-hidden="true"></span>Archive Role
                </button>
            <?php endif; ?>
        </div>
    </div>
</div>

<div class="uif-form-grid-12 rad-grid rad-g-3 uif-mb-3">
    <div class="rad-col-md-4">
        <div class="uif-card rad-h-full uif-shadow-sm role-detail-card">
            <div class="uif-card-body">
                <div class="uif-text-muted rad-text-uppercase uif-text-sm">Assignments</div>
                <div class="rad-display-6 rad-fw-semibold"><?php echo (int)($detailStats['assignments'] ?? 0); ?></div>
                <div class="uif-text-muted uif-text-sm">Users linked to this role</div>
            </div>
        </div>
    </div>
    <div class="rad-col-md-4">
        <div class="uif-card rad-h-full uif-shadow-sm role-detail-card">
            <div class="uif-card-body">
                <div class="uif-text-muted rad-text-uppercase uif-text-sm">Spaces</div>
                <div class="rad-display-6 rad-fw-semibold uif-text-primary"><?php echo (int)($detailStats['spaces'] ?? 0); ?></div>
                <div class="uif-text-muted uif-text-sm">Distinct workspaces</div>
            </div>
        </div>
    </div>
    <div class="rad-col-md-4">
        <div class="uif-card rad-h-full uif-shadow-sm role-detail-card">
            <div class="uif-card-body">
                <div class="uif-text-muted rad-text-uppercase uif-text-sm">Default Route</div>
                <span class="uif-badge rad-bg-<?php echo ($detailStats['has_route'] ?? 'no') === 'yes' ? 'success' : 'warning'; ?>">
                    <?php echo ($detailStats['has_route'] ?? 'no') === 'yes' ? 'Configured' : 'Not Set'; ?>
                </span>
                <div class="uif-text-muted uif-text-sm uif-mt-2">Microservicelet fallback</div>
            </div>
        </div>
    </div>
</div>

<div class="uif-card uif-mb-3">
    <div class="rad-card-header uif-bg-elevated">
        <h3 class="rad-h6 rad-mb-0">Role Diagnostics</h3>
    </div>
    <div class="uif-card-body">
        <?php if (empty($diagnostics)) { ?>
            <div class="uif-text-muted">No issues detected for this role.</div>
        <?php } else { ?>
            <div class="uif-flex uif-flex-wrap uif-gap-2 uif-mb-2">
                <?php if (in_array('missing_default_route', $diagnostics, true)) { ?>
                    <span class="uif-badge rad-bg-warning rad-text-dark">Default route missing</span>
                <?php } ?>
                <?php if (in_array('invalid_scope', $diagnostics, true)) { ?>
                    <span class="uif-badge rad-bg-danger">Invalid scope value</span>
                <?php } ?>
                <?php if (in_array('unused', $diagnostics, true)) { ?>
                    <span class="uif-badge uif-bg-surface rad-text-dark">Unused role</span>
                <?php } ?>
            </div>
            <div class="uif-flex uif-flex-wrap uif-gap-2">
                <a class="uif-btn uif-btn-sm uif-btn-outline-primary" href="<?php echo $radAdminUrl; ?>/role/edit/<?php echo $uid; ?>">
                    <span class="rad-me-1" data-uif-icon="edit" aria-hidden="true"></span>Edit Role
                </a>
                <a class="uif-btn uif-btn-sm uif-btn-outline-neutral" href="<?php echo $radAdminUrl; ?>/role/view">
                    <span class="rad-me-1" data-uif-icon="list" aria-hidden="true"></span>Back to Roles
                </a>
            </div>
        <?php } ?>
    </div>
</div>

<?php if ($canArchive): ?>
<dialog class="rad-dialog" id="archiveRoleModal" aria-labelledby="archiveRoleModalLabel">
    <div class="rad-dialog-panel rad-dialog-lg rad-dialog-scroll">
        <div class="rad-dialog-content">
            <form method="post" action="<?php echo $radAdminUrl; ?>/role/archive/<?php echo $uid; ?>">
                <div class="rad-dialog-header">
                    <h5 class="rad-dialog-title" id="archiveRoleModalLabel">Archive Role</h5>
                    <button type="button" class="rad-close" data-rad-close aria-label="Close"><span data-uif-icon="close" aria-hidden="true"></span></button>
                </div>
                <div class="uif-modal-body">
                    <p class="uif-mb-2">
                        This will archive <strong><?php echo htmlspecialchars($profile['name'] ?? 'Role'); ?></strong>.
                        <?php if ($archiveAssignmentTotal > 0): ?>
                            <?php echo $archiveAssignmentTotal; ?> user assignment(s) must be reassigned first.
                        <?php else: ?>
                            No users are currently assigned to this role.
                        <?php endif; ?>
                    </p>

                    <?php if ($archiveAssignmentTotal > 0): ?>
                        <?php if (empty($replacementRoles)): ?>
                            <div class="uif-alert uif-alert-warning">
                                No replacement role found for this scope. Create a role with the same scope to continue.
                            </div>
                        <?php endif; ?>
                        <div class="uif-mb-3">
                            <label for="role-viewone-replacement_role_id" class="uif-label">Replacement role (same scope)</label>
                            <select id="role-viewone-replacement_role_id" name="replacement_role_id" class="uif-input" <?php echo empty($replacementRoles) ? 'disabled' : 'required'; ?>>
                                <option value="">Select a replacement role</option>
                                <?php foreach ($replacementRoles as $r): ?>
                                    <option value="<?php echo (int)($r['id'] ?? 0); ?>">
                                        <?php echo htmlspecialchars(($r['s_role_name'] ?? 'Role') . ' · ID: ' . ($r['id'] ?? '')); ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                            <div class="rad-field-help">All users assigned to this role will be moved to the selected role.</div>
                        </div>

                        <div class="uif-table-scroll uif-border uif-rounded">
                            <table class="uif-table rad-table-sm rad-mb-0">
                                <thead class="rad-table-head">
                                    <tr>
                                        <th>User</th>
                                        <th>Username</th>
                                        <th>Workspace</th>
                                        <th>MS</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($archiveAssignments as $row): ?>
                                        <tr>
                                            <td><?php echo htmlspecialchars($row['user_name'] ?? ''); ?> (ID: <?php echo (int)($row['user_id'] ?? 0); ?>)</td>
                                            <td><?php echo htmlspecialchars($row['username'] ?? ($row['email'] ?? '')); ?></td>
                                            <td><?php echo htmlspecialchars($row['space_name'] ?? ''); ?></td>
                                            <td><?php echo htmlspecialchars($row['ms_name'] ?? ''); ?></td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    <?php else: ?>
                        <div class="uif-alert uif-alert-warning rad-mb-0">
                            Archiving this role will make it unavailable for assignment.
                        </div>
                    <?php endif; ?>
                </div>
                <div class="rad-dialog-footer">
                    <button type="button" class="uif-btn uif-btn-outline-neutral" data-rad-close>Cancel</button>
                    <button type="submit" class="uif-btn uif-btn-danger" <?php echo ($archiveAssignmentTotal > 0 && empty($replacementRoles)) ? 'disabled' : ''; ?>>Archive Role</button>
                </div>
            </form>
        </div>
    </div>
</dialog>
<?php endif; ?>

<div class="uif-form-grid-12 rad-grid rad-g-3 uif-mb-3">
    <div class="rad-col-lg-6">
        <div class="uif-card rad-h-full">
            <div class="rad-card-header uif-bg-elevated">
                <h3 class="rad-h6 rad-mb-0">Role Summary</h3>
            </div>
            <div class="uif-card-body">
                <dl class="uif-form-grid-12 rad-grid rad-mb-0">
                    <dt class="rad-col-sm-4 uif-text-muted">Scope</dt>
                    <dd class="rad-col-sm-8">
                        <span class="uif-badge rad-bg-<?php echo htmlspecialchars($scopeMeta['badge']); ?>">
                            <?php echo htmlspecialchars($scopeMeta['label']); ?>
                        </span>
                    </dd>

                    <dt class="rad-col-sm-4 uif-text-muted">SaaS Availability</dt>
                    <dd class="rad-col-sm-8">
                        <span class="uif-badge rad-bg-<?php echo htmlspecialchars($profile['saas_badge'] ?? 'secondary'); ?>">
                            <?php echo htmlspecialchars($profile['saas_label'] ?? 'Unknown'); ?>
                        </span>
                    </dd>

                    <dt class="rad-col-sm-4 uif-text-muted">Default Route</dt>
                    <dd class="rad-col-sm-8">
                        <?php if (!empty($profile['default_route']['uid'])): ?>
                            <a href="<?php echo $radAdminUrl; ?>/route/detail/<?php echo htmlspecialchars($profile['default_route']['uid']); ?>">
                                <?php echo htmlspecialchars(($profile['default_route']['ms_name'] ? $profile['default_route']['ms_name'] . ' · ' : '') . $profile['default_route']['name']); ?>
                            </a>
                        <?php else: ?>
                            <span class="uif-text-muted">Not configured</span>
                        <?php endif; ?>
                    </dd>

                    <dt class="rad-col-sm-4 uif-text-muted">Assignments by Scope</dt>
                    <dd class="rad-col-sm-8">
                        <span class="uif-badge rad-bg-secondary rad-me-1">Workspace: <?php echo (int)($detailStats['workspace_assignments'] ?? 0); ?></span>
                        <span class="uif-badge rad-bg-info rad-text-dark">MS: <?php echo (int)($detailStats['ms_assignments'] ?? 0); ?></span>
                    </dd>

                    <dt class="rad-col-sm-4 uif-text-muted">Created</dt>
                    <dd class="rad-col-sm-8">
                        <?php echo htmlspecialchars($activity['created']['timestamp'] ?? '—'); ?>
                        <span class="uif-text-muted uif-text-sm">by <?php echo htmlspecialchars($activity['created']['actor'] ?? 'System'); ?></span>
                    </dd>

                    <dt class="rad-col-sm-4 uif-text-muted">Updated</dt>
                    <dd class="rad-col-sm-8">
                        <?php echo htmlspecialchars($activity['updated']['timestamp'] ?? '—'); ?>
                        <span class="uif-text-muted uif-text-sm">by <?php echo htmlspecialchars($activity['updated']['actor'] ?? 'System'); ?></span>
                    </dd>
                </dl>
            </div>
        </div>
    </div>
    <div class="rad-col-lg-6">
        <div class="uif-card rad-h-full">
            <div class="rad-card-header uif-bg-elevated">
                <h3 class="rad-h6 rad-mb-0">Description</h3>
            </div>
            <div class="uif-card-body">
                <?php if (!empty($profile['description'])): ?>
                    <p class="rad-mb-0"><?php echo nl2br(htmlspecialchars($profile['description'])); ?></p>
                <?php else: ?>
                    <p class="uif-text-muted rad-mb-0">No description provided.</p>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<div class="uif-card uif-mb-3">
    <div class="rad-card-header uif-bg-elevated uif-flex uif-justify-between uif-items-center">
        <div>
            <h3 class="rad-h6 rad-mb-0">User Assignments</h3>
            <div class="uif-text-muted uif-text-sm">Total <?php echo $assignmentTotal; ?> record(s)</div>
        </div>
        <form class="uif-flex uif-items-center uif-gap-2" method="get" action="<?php echo $baseAssignmentsUrl; ?>">
            <input type="hidden" name="assignments_page" value="1">
            <label for="role-viewone-assignments_per_page" class="uif-text-sm uif-text-muted">Per page</label>
            <select id="role-viewone-assignments_per_page" name="assignments_per_page" class="uif-input rad-form-select-sm" onchange="this.form.submit()">
                <?php foreach ([10, 25, 50, 100, 200] as $option) { ?>
                    <option value="<?php echo $option; ?>" <?php echo $assignmentPerPage === $option ? 'selected' : ''; ?>>
                        <?php echo $option; ?>
                    </option>
                <?php } ?>
            </select>
        </form>
    </div>
    <div class="uif-card-body">
        <?php if (empty($assignments)): ?>
            <div class="uif-text-muted">No users currently assigned to this role.</div>
        <?php else: ?>
            <div class="uif-table-scroll">
                <table class="uif-table rad-align-middle">
                    <thead>
                        <tr>
                            <th>Workspace</th>
                            <th>Scope</th>
                            <th>User</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($assignments as $assignment): ?>
                            <tr>
                                <td>
                                    <?php if (!empty($assignment['space_uid'])): ?>
                                        <span class="rad-fw-semibold"><?php echo htmlspecialchars($assignment['space_name']); ?></span>
                                    <?php else: ?>
                                        <span class="uif-text-muted">Global</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <?php
                                        $scopeLevel = strtolower((string)($assignment['scope_level'] ?? 'workspace'));
                                        $scopeLabel = $scopeLevel === 'ms' ? 'MS' : 'Workspace';
                                        $scopeBadge = $scopeLevel === 'ms' ? 'info' : 'secondary';
                                    ?>
                                    <span class="uif-badge rad-bg-<?php echo $scopeBadge; ?>"><?php echo $scopeLabel; ?></span>
                                    <?php if ($scopeLevel === 'ms' && !empty($assignment['ms_name'])) { ?>
                                        <div class="uif-text-muted uif-text-sm"><?php echo htmlspecialchars($assignment['ms_name']); ?></div>
                                    <?php } ?>
                                </td>
                                <td>
                                    <?php echo htmlspecialchars($assignment['user_name']); ?>
                                    <div class="uif-text-muted uif-text-sm">@<?php echo htmlspecialchars($assignment['username']); ?></div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
            <div class="uif-flex uif-justify-between uif-items-center uif-mt-3">
                <div class="uif-text-muted uif-text-sm">Page <?php echo $assignmentPage; ?> of <?php echo $assignmentPages; ?></div>
                <nav aria-label="Assignments pagination">
                    <ul class="uif-pagination rad-pagination-sm rad-mb-0">
                        <?php
                        $prevPage = max(1, $assignmentPage - 1);
                        $nextPage = min($assignmentPages, $assignmentPage + 1);
                        $prevUrl = $baseAssignmentsUrl . '?assignments_page=' . $prevPage . '&assignments_per_page=' . $assignmentPerPage;
                        $nextUrl = $baseAssignmentsUrl . '?assignments_page=' . $nextPage . '&assignments_per_page=' . $assignmentPerPage;
                        ?>
                        <li class="rad-page-item <?php echo $assignmentPage <= 1 ? 'disabled' : ''; ?>">
                            <a class="rad-page-link" href="<?php echo $prevUrl; ?>">Previous</a>
                        </li>
                        <li class="rad-page-item active"><span class="rad-page-link"><?php echo $assignmentPage; ?></span></li>
                        <li class="rad-page-item <?php echo $assignmentPage >= $assignmentPages ? 'disabled' : ''; ?>">
                            <a class="rad-page-link" href="<?php echo $nextUrl; ?>">Next</a>
                        </li>
                    </ul>
                </nav>
            </div>
        <?php endif; ?>
    </div>
</div>

<div class="uif-card uif-mb-3">
    <div class="rad-card-header uif-bg-elevated uif-flex uif-justify-between uif-items-center">
        <h3 class="rad-h6 rad-mb-0">Assignment Charts</h3>
        <span class="uif-text-muted uif-text-sm">Scope and workspace distribution</span>
    </div>
    <div class="uif-card-body">
        <div class="uif-form-grid-12 rad-grid rad-g-3">
            <div class="rad-col-lg-6">
                <div class="uif-border uif-rounded uif-p-3 rad-h-full">
                    <div class="uif-text-sm uif-text-muted uif-mb-2">Assignments by scope</div>
                    <canvas id="role-chart-scope" height="180"></canvas>
                </div>
            </div>
            <div class="rad-col-lg-6">
                <div class="uif-border uif-rounded uif-p-3 rad-h-full">
                    <div class="uif-text-sm uif-text-muted uif-mb-2">Top workspaces</div>
                    <canvas id="role-chart-spaces" height="180"></canvas>
                </div>
            </div>
        </div>
    </div>
</div>


<script>
(function() {
    const scopeChart = document.getElementById('role-chart-scope');
    const spaceChart = document.getElementById('role-chart-spaces');
    const scopeData = <?php echo json_encode($charts['scope'] ?? ['labels' => [], 'values' => []]); ?>;
    const spaceData = <?php echo json_encode($charts['spaces'] ?? ['labels' => [], 'values' => []]); ?>;

    if (scopeChart && scopeData.labels && scopeData.labels.length) {
        window.RadAdminCharts.render(scopeChart, {
            type: 'bar',
            data: {
                labels: scopeData.labels,
                datasets: [{
                    label: 'Assignments',
                    data: scopeData.values || [],
                    backgroundColor: ['#0d6efd', '#17a2b8']
                }]
            },
            options: {
                responsive: true,
                plugins: { legend: { display: false } },
                scales: { y: { beginAtZero: true } }
            }
        });
    }

    if (spaceChart && spaceData.labels && spaceData.labels.length) {
        window.RadAdminCharts.render(spaceChart, {
            type: 'bar',
            data: {
                labels: spaceData.labels,
                datasets: [{
                    label: 'Assignments',
                    data: spaceData.values || [],
                    backgroundColor: '#6c757d'
                }]
            },
            options: {
                responsive: true,
                plugins: { legend: { display: false } },
                scales: { y: { beginAtZero: true } }
            }
        });
    }
})();
</script>
