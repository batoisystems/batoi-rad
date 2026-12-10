<?php
$users = $this->runData['data']['users'];
$numOfUsers = count($users);
$stats = $this->runData['data']['user_stats'] ?? ['total' => 0, 'active' => 0, 'mfa' => 0, 'saas' => 0, 'api' => 0];
$canManage = !empty($this->runData['data']['can_idm_manage']);
$filters = $this->runData['data']['filters'] ?? ['q' => '', 'status' => '', 'mfa' => '', 'agreement' => ''];
$pagination = $this->runData['data']['pagination'] ?? ['page' => 1, 'per_page' => 25, 'total' => $numOfUsers, 'total_pages' => 1];
$currentPage = (int)($pagination['page'] ?? 1);
$perPage = (int)($pagination['per_page'] ?? 25);
$totalUsers = (int)($pagination['total'] ?? $numOfUsers);
$totalPages = max(1, (int)($pagination['total_pages'] ?? 1));
$radAdminUrl = $this->runData['route']['rad_admin_url'];
$queryBase = array_filter([
    'q' => $filters['q'] ?? '',
    'status' => $filters['status'] ?? '',
    'mfa' => $filters['mfa'] ?? '',
    'agreement' => $filters['agreement'] ?? '',
    'per_page' => $perPage,
]);
$prevQuery = http_build_query(array_merge($queryBase, ['page' => max(1, $currentPage - 1)]));
$nextQuery = http_build_query(array_merge($queryBase, ['page' => min($totalPages, $currentPage + 1)]));
?>

<?php if ($numOfUsers === 0): ?>
    <div class="uif-text-center rad-py-5">
        <span class="uif-text-muted" data-uif-icon="users" style="font-size: 6rem;" aria-hidden="true"></span>
        <p class="rad-lead uif-mt-3">No users found. Start by adding your first teammate or application identity.</p>
        <?php if ($canManage) { ?>
            <a href="<?php echo $this->runData['route']['rad_admin_url']; ?>/user/add" class="uif-btn rad-btn-primary">
                <span class="rad-me-1" data-uif-icon="user-plus" aria-hidden="true"></span>Add User
            </a>
        <?php } ?>
    </div>
<?php else: ?>
    <div class="uif-flex uif-justify-between uif-items-center uif-flex-wrap uif-gap-2 uif-mb-3">
        <div class="uif-text-muted uif-text-sm">
            Showing <span id="user-visible-count"><?php echo $numOfUsers; ?></span> of <?php echo $totalUsers; ?> users
        </div>
        <div class="rad-btn-group">
            <a href="<?php echo $this->runData['route']['rad_admin_url']; ?>/role/view" class="uif-btn uif-btn-outline-neutral">
                <span class="rad-me-1" data-uif-icon="org-chart" aria-hidden="true"></span>Roles
            </a>
            <a href="<?php echo $this->runData['route']['rad_admin_url']; ?>/user/diagnostics" class="uif-btn uif-btn-outline-neutral">
                <span class="rad-me-1" data-uif-icon="activity" aria-hidden="true"></span>Role Diagnostics
            </a>
            <?php if ($canManage) { ?>
                <a href="<?php echo $this->runData['route']['rad_admin_url']; ?>/user/add" class="uif-btn rad-btn-primary">
                    <span class="rad-me-1" data-uif-icon="user-plus" aria-hidden="true"></span>Add User
                </a>
            <?php } ?>
        </div>
    </div>

    <div class="uif-form-grid-12 rad-grid rad-g-3 uif-mb-3">
        <div class="rad-col-md-3">
            <div class="uif-card rad-h-full uif-shadow-sm user-metric-card">
                <div class="uif-card-body">
                    <div class="uif-text-muted rad-text-uppercase uif-text-sm">Total</div>
                    <div class="rad-display-6 rad-fw-semibold"><?php echo $stats['total']; ?></div>
                    <div class="uif-text-muted uif-text-sm">Directory entries</div>
                </div>
            </div>
        </div>
        <div class="rad-col-md-3">
            <div class="uif-card rad-h-full uif-shadow-sm user-metric-card">
                <div class="uif-card-body">
                    <div class="uif-text-muted rad-text-uppercase uif-text-sm">Active</div>
                    <div class="rad-display-6 rad-fw-semibold uif-text-success"><?php echo $stats['active']; ?></div>
                    <div class="uif-text-muted uif-text-sm">Able to sign in</div>
                </div>
            </div>
        </div>
        <div class="rad-col-md-3">
            <div class="uif-card rad-h-full uif-shadow-sm user-metric-card">
                <div class="uif-card-body">
                    <div class="uif-text-muted rad-text-uppercase uif-text-sm">MFA Enabled</div>
                    <div class="rad-display-6 rad-fw-semibold uif-text-info"><?php echo $stats['mfa']; ?></div>
                    <div class="uif-text-muted uif-text-sm">Using MFA or OTP</div>
                </div>
            </div>
        </div>
    </div>

    <form class="uif-card uif-mb-3" method="get" action="<?php echo $radAdminUrl; ?>/user/view">
        <div class="uif-card-body">
            <div class="uif-form-grid-12 rad-grid rad-g-3 uif-items-end">
                <div class="rad-col-lg-4">
                    <label for="user-filter-search" class="uif-label">Search</label>
                    <input type="text" class="uif-input" id="user-filter-search" name="q" value="<?php echo htmlspecialchars($filters['q'] ?? ''); ?>" placeholder="Name, username, UID, email...">
                </div>
                <div class="rad-col-md-2 rad-col-lg-2">
                    <label for="user-filter-status" class="uif-label">Status</label>
                    <select class="uif-input" id="user-filter-status" name="status">
                        <option value="">All</option>
                        <option value="1" <?php echo ($filters['status'] ?? '') === '1' ? 'selected' : ''; ?>>Active</option>
                        <option value="0" <?php echo ($filters['status'] ?? '') === '0' ? 'selected' : ''; ?>>Inactive</option>
                        <option value="2" <?php echo ($filters['status'] ?? '') === '2' ? 'selected' : ''; ?>>Archived</option>
                        <option value="3" <?php echo ($filters['status'] ?? '') === '3' ? 'selected' : ''; ?>>Suspended</option>
                    </select>
                </div>
                <div class="rad-col-md-2 rad-col-lg-2">
                    <label for="user-filter-mfa" class="uif-label">MFA</label>
                    <select class="uif-input" id="user-filter-mfa" name="mfa">
                        <option value="">All</option>
                        <option value="enabled" <?php echo ($filters['mfa'] ?? '') === 'enabled' ? 'selected' : ''; ?>>Enabled</option>
                        <option value="disabled" <?php echo ($filters['mfa'] ?? '') === 'disabled' ? 'selected' : ''; ?>>Disabled</option>
                    </select>
                </div>
                <div class="rad-col-md-2 rad-col-lg-2">
                    <label for="user-filter-agreement" class="uif-label">Agreement</label>
                    <select class="uif-input" id="user-filter-agreement" name="agreement">
                        <option value="">All</option>
                        <option value="signed" <?php echo ($filters['agreement'] ?? '') === 'signed' ? 'selected' : ''; ?>>Signed</option>
                        <option value="pending" <?php echo ($filters['agreement'] ?? '') === 'pending' ? 'selected' : ''; ?>>Pending</option>
                    </select>
                </div>
                <div class="rad-col-md-2 rad-col-lg-2">
                    <label for="user-filter-per-page" class="uif-label">Per page</label>
                    <select class="uif-input" id="user-filter-per-page" name="per_page">
                        <?php foreach ([25, 50, 100, 200] as $size) { ?>
                            <option value="<?php echo $size; ?>" <?php echo $perPage === $size ? 'selected' : ''; ?>><?php echo $size; ?></option>
                        <?php } ?>
                    </select>
                </div>
                <div class="rad-col-md-2 rad-col-lg-2 rad-text-lg-end">
                    <button class="uif-btn rad-btn-primary uif-w-full" type="submit">
                        <span class="rad-me-1" data-uif-icon="filter" aria-hidden="true"></span>Apply
                    </button>
                </div>
                <div class="rad-col-md-2 rad-col-lg-2 rad-text-lg-end">
                    <?php if (!empty($filters['q']) || ($filters['status'] ?? '') !== '' || !empty($filters['mfa']) || !empty($filters['agreement'])) { ?>
                        <a class="uif-btn uif-btn-outline-neutral uif-w-full" id="user-filter-reset" href="<?php echo $this->runData['route']['rad_admin_url']; ?>/user/view">
                            <span class="rad-me-1" data-uif-icon="rotate-counter-clockwise" aria-hidden="true"></span>Reset
                        </a>
                    <?php } ?>
                </div>
            </div>
        </div>
    </form>


    <div class="uif-card">
        <div class="uif-card-body">
            <div class="uif-table-scroll">
                <table class="uif-table rad-align-middle user-table" id="user-table">
                    <thead>
                        <tr>
                            <th>User</th>
                            <th>Contact</th>
                            <th>Access</th>
                            <th>Agreements</th>
                            <th>Workspaces</th>
                            <th class="uif-text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                    <?php foreach ($users as $user): ?>
                        <?php
                            $statusMeta = $user['status_meta'];
                            $uid = htmlspecialchars($user['uid'] ?? '');
                            $email = htmlspecialchars($user['primary_email'] ?: '—');
                            $mobile = htmlspecialchars($user['primary_mobile'] ?: '—');
                            $username = htmlspecialchars($user['s_identity'] ?? '');
                            $displayName = htmlspecialchars($user['s_name'] ?? 'Unnamed');
                            $accessLabel = $user['access_ips'] ? htmlspecialchars($user['access_ips']) : '—';
                            $editDisabledClass = $user['is_protected'] ? ' disabled' : '';
                            $editDisabledAttrs = $user['is_protected'] ? ' tabindex="-1" aria-disabled="true"' : '';
                            $entityId = (int)($user['id'] ?? 0);
                        ?>
                        <tr
                            data-search="<?php echo htmlspecialchars($user['search_blob']); ?>"
                            data-status="<?php echo htmlspecialchars($user['status_slug']); ?>"
                            data-mfa="<?php echo htmlspecialchars($user['mfa_slug']); ?>"
                            data-agreement="<?php echo htmlspecialchars($user['agreement_slug']); ?>"
                        >
                            <td>
                                <div class="rad-fw-semibold"><?php echo $displayName; ?></div>
                                <div class="uif-text-muted uif-text-sm">@<?php echo $username; ?></div>
                                <div class="uif-text-muted uif-text-sm">ID: <?php echo $entityId; ?> · UID: <span class="user-uid"><?php echo $uid; ?></span>
                                    <button type="button" class="uif-btn rad-btn-link uif-btn-sm uif-p-0 rad-ms-1 copy-uid" data-uid="<?php echo $uid; ?>">
                                        <span data-uif-icon="clipboard" aria-hidden="true"></span>
                                    </button>
                                </div>
                            </td>
                            <td>
                                <div class="uif-text-muted uif-text-sm">Email</div>
                                <div><?php echo $email; ?></div>
                                <div class="uif-text-muted uif-text-sm uif-mt-1">Mobile</div>
                                <div><?php echo $mobile; ?></div>
                            </td>
                            <td>
                                <span class="uif-badge rad-bg-<?php echo htmlspecialchars($statusMeta['badge']); ?> rad-me-1">
                                    <?php echo htmlspecialchars($statusMeta['label']); ?>
                                </span>
                                <span class="uif-badge uif-bg-surface rad-text-dark">
                                    <?php echo htmlspecialchars($user['login_mode_label']); ?>
                                </span>
                                <div class="uif-text-muted uif-text-sm uif-mt-2">
                                    IP Restriction: <?php echo $accessLabel; ?>
                                </div>
                            </td>
                            <td>
                                <span class="uif-badge rad-bg-<?php echo $user['mfa_slug'] === 'enabled' ? 'success' : 'secondary'; ?> rad-me-1">
                                    MFA <?php echo htmlspecialchars($user['mfa_label']); ?>
                                </span>
                                <span class="uif-badge rad-bg-<?php echo $user['agreement_slug'] === 'signed' ? 'success' : 'warning'; ?>">
                                    Agreement <?php echo htmlspecialchars($user['agreement_label']); ?>
                                </span>
                            </td>
                            <td>
                                <div class="rad-fw-semibold"><?php echo (int)$user['spaces_count']; ?> space(s)</div>
                                <div class="uif-text-muted uif-text-sm">Membership footprint</div>
                            </td>
                            <td class="uif-text-right">
                                <div class="rad-btn-group user-actions">
                                    <a href="<?php echo $this->runData['route']['rad_admin_url']; ?>/user/viewone/<?php echo $uid; ?>" class="uif-btn uif-btn-outline-primary uif-btn-sm">
                                        <span data-uif-icon="eye" aria-hidden="true"></span>
                                    </a>
                                    <?php if ($canManage) { ?>
                                        <a href="<?php echo $this->runData['route']['rad_admin_url']; ?>/user/edit/<?php echo $uid; ?>" class="uif-btn uif-btn-outline-neutral uif-btn-sm<?php echo $editDisabledClass; ?>"<?php echo $editDisabledAttrs; ?>>
                                            <span data-uif-icon="pencil" aria-hidden="true"></span>
                                        </a>
                                    <?php } ?>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
            </div>

            <div class="uif-flex uif-justify-between uif-items-center uif-flex-wrap uif-gap-2 uif-mt-3">
                <div class="uif-text-muted uif-text-sm" id="user-page-summary">
                    <?php
                        $start = $totalUsers === 0 ? 0 : (($currentPage - 1) * $perPage + 1);
                        $end = min($totalUsers, $currentPage * $perPage);
                        echo $totalUsers === 0 ? 'No users match the selected filters.' : "Showing {$start}–{$end} of {$totalUsers}";
                    ?>
                </div>
                <div class="rad-btn-group" role="group">
                    <a class="uif-btn uif-btn-outline-neutral uif-btn-sm<?php echo $currentPage <= 1 ? ' disabled' : ''; ?>" id="user-page-prev"
                       href="<?php echo $currentPage <= 1 ? '#' : ($radAdminUrl . '/user/view?' . $prevQuery); ?>"<?php echo $currentPage <= 1 ? ' tabindex="-1" aria-disabled="true"' : ''; ?>>
                        <span data-uif-icon="arrow-left" aria-hidden="true"></span>
                    </a>
                    <a class="uif-btn uif-btn-outline-neutral uif-btn-sm<?php echo $currentPage >= $totalPages ? ' disabled' : ''; ?>" id="user-page-next"
                       href="<?php echo $currentPage >= $totalPages ? '#' : ($radAdminUrl . '/user/view?' . $nextQuery); ?>"<?php echo $currentPage >= $totalPages ? ' tabindex="-1" aria-disabled="true"' : ''; ?>>
                        <span data-uif-icon="arrow-right" aria-hidden="true"></span>
                    </a>
                </div>
            </div>
        </div>
    </div>
<?php endif; ?>
