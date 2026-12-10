<?php
$roles = $this->runData['data']['roles'];
$stats = $this->runData['data']['role_stats'] ?? ['total' => 0, 'saas' => 0, 'non_saas' => 0, 'with_route' => 0];
$numOfRoles = count($roles);
$radAdminUrl = $this->runData['route']['rad_admin_url'];
$canManage = !empty($this->runData['data']['can_idm_manage']);
$filters = $this->runData['data']['filters'] ?? ['q' => '', 'status' => '', 'scope' => '', 'has_route' => '', 'saas' => '', 'page' => 1, 'per_page' => 25];
$pagination = $this->runData['data']['pagination'] ?? ['page' => 1, 'per_page' => 25, 'total' => $numOfRoles, 'total_pages' => 1];
$currentPage = (int)($pagination['page'] ?? 1);
$totalPages = (int)($pagination['total_pages'] ?? 1);
?>

<?php if ($numOfRoles === 0): ?>
    <div class="uif-text-center rad-py-5">
        <span class="uif-text-muted" data-uif-icon="shield-x" style="font-size: 6rem;" aria-hidden="true"></span>
        <p class="rad-lead uif-mt-3">No roles defined yet. Create your first role to manage permissions.</p>
        <?php if ($canManage) { ?>
            <a href="<?php echo $radAdminUrl; ?>/role/add" class="uif-btn rad-btn-primary">
                <span class="rad-me-1" data-uif-icon="plus-circle" aria-hidden="true"></span>Add Role
            </a>
        <?php } ?>
    </div>
<?php else: ?>
    <div class="uif-flex uif-justify-between uif-items-center uif-flex-wrap uif-gap-2 uif-mb-3">
        <div class="uif-text-muted uif-text-sm">
            Showing <?php echo number_format($pagination['total']); ?> role(s)
        </div>
        <div class="rad-btn-group">
            <?php
                $sniffQuery = http_build_query(array_filter([
                    'q' => $filters['q'],
                    'status' => $filters['status'],
                    'scope' => $filters['scope'],
                    'has_route' => $filters['has_route'],
                    'saas' => $filters['saas'],
                ], function ($value) {
                    return $value !== '';
                }));
                $sniffUrl = $radAdminUrl . '/role/sniff' . ($sniffQuery !== '' ? '?' . $sniffQuery : '');
            ?>
            <a href="<?php echo $sniffUrl; ?>" class="uif-btn uif-btn-outline-neutral">
                <span class="rad-me-1" data-uif-icon="clipboard-list" aria-hidden="true"></span>Meta Sniff
            </a>
            <a href="<?php echo $radAdminUrl; ?>/user/view" class="uif-btn uif-btn-outline-neutral">
                <span class="rad-me-1" data-uif-icon="users" aria-hidden="true"></span>Users
            </a>
            <?php if ($canManage) { ?>
                <a href="<?php echo $radAdminUrl; ?>/role/add" class="uif-btn rad-btn-primary">
                    <span class="rad-me-1" data-uif-icon="plus-circle" aria-hidden="true"></span>Add Role
                </a>
            <?php } ?>
        </div>
    </div>

    <div class="uif-form-grid-12 rad-grid rad-g-3 uif-mb-3">
        <div class="rad-col-md-3">
            <div class="uif-card rad-h-full uif-shadow-sm role-metric-card">
                <div class="uif-card-body">
                    <div class="uif-text-muted rad-text-uppercase uif-text-sm">Total</div>
                    <div class="rad-display-6 rad-fw-semibold"><?php echo $stats['total']; ?></div>
                    <div class="uif-text-muted uif-text-sm">Defined roles</div>
                </div>
            </div>
        </div>
        <div class="rad-col-md-3">
            <div class="uif-card rad-h-full uif-shadow-sm role-metric-card">
                <div class="uif-card-body">
                    <div class="uif-text-muted rad-text-uppercase uif-text-sm">SaaS Ready</div>
                    <div class="rad-display-6 rad-fw-semibold uif-text-info"><?php echo $stats['saas']; ?></div>
                    <div class="uif-text-muted uif-text-sm">Available to workspaces</div>
                </div>
            </div>
        </div>
        <div class="rad-col-md-3">
            <div class="uif-card rad-h-full uif-shadow-sm role-metric-card">
                <div class="uif-card-body">
                    <div class="uif-text-muted rad-text-uppercase uif-text-sm">Non-SaaS</div>
                    <div class="rad-display-6 rad-fw-semibold uif-text-muted"><?php echo $stats['non_saas']; ?></div>
                    <div class="uif-text-muted uif-text-sm">Platform/API roles</div>
                </div>
            </div>
        </div>
        <div class="rad-col-md-3">
            <div class="uif-card rad-h-full uif-shadow-sm role-metric-card">
                <div class="uif-card-body">
                    <div class="uif-text-muted rad-text-uppercase uif-text-sm">Default Route</div>
                    <div class="rad-display-6 rad-fw-semibold uif-text-success"><?php echo $stats['with_route']; ?></div>
                    <div class="uif-text-muted uif-text-sm">Roles mapped to routes</div>
                </div>
            </div>
        </div>
    </div>

    <form class="uif-card uif-mb-3" method="get" action="<?php echo $radAdminUrl; ?>/role/view">
        <div class="uif-card-body">
            <div class="uif-form-grid-12 rad-grid rad-g-3 uif-items-end">
                <div class="rad-col-lg-4">
                    <label for="role-filter-search" class="uif-label">Search</label>
                    <input type="text" class="uif-input" id="role-filter-search" name="q" placeholder="Title, scope, code, UID..." value="<?php echo htmlspecialchars($filters['q']); ?>">
                </div>
                <div class="rad-col-md-2 rad-col-lg-2">
                    <label for="role-filter-status" class="uif-label">Status</label>
                    <select class="uif-input" id="role-filter-status" name="status">
                        <option value="">All</option>
                        <option value="1" <?php echo $filters['status'] === '1' ? 'selected' : ''; ?>>Active</option>
                        <option value="0" <?php echo $filters['status'] === '0' ? 'selected' : ''; ?>>Inactive</option>
                        <option value="2" <?php echo $filters['status'] === '2' ? 'selected' : ''; ?>>Archived</option>
                        <option value="3" <?php echo $filters['status'] === '3' ? 'selected' : ''; ?>>Suspended</option>
                    </select>
                </div>
                <div class="rad-col-md-2 rad-col-lg-2">
                    <label for="role-filter-saas" class="uif-label">SaaS</label>
                    <select class="uif-input" id="role-filter-saas" name="saas">
                        <option value="">All</option>
                        <option value="saas" <?php echo $filters['saas'] === 'saas' ? 'selected' : ''; ?>>SaaS</option>
                        <option value="non_saas" <?php echo $filters['saas'] === 'non_saas' ? 'selected' : ''; ?>>Non-SaaS</option>
                    </select>
                </div>
                <div class="rad-col-md-2 rad-col-lg-2">
                    <label for="role-filter-scope" class="uif-label">Scope</label>
                    <select class="uif-input" id="role-filter-scope" name="scope">
                        <option value="">All</option>
                        <option value="global" <?php echo $filters['scope'] === 'global' ? 'selected' : ''; ?>>Global</option>
                        <option value="platform" <?php echo $filters['scope'] === 'platform' ? 'selected' : ''; ?>>Platform</option>
                        <option value="workspace" <?php echo $filters['scope'] === 'workspace' ? 'selected' : ''; ?>>Workspace</option>
                    </select>
                </div>
                <div class="rad-col-md-2 rad-col-lg-2">
                    <label for="role-filter-route" class="uif-label">Default Route</label>
                    <select class="uif-input" id="role-filter-route" name="has_route">
                        <option value="">All</option>
                        <option value="yes" <?php echo $filters['has_route'] === 'yes' ? 'selected' : ''; ?>>Has Route</option>
                        <option value="no" <?php echo $filters['has_route'] === 'no' ? 'selected' : ''; ?>>Not Set</option>
                    </select>
                </div>
                <div class="rad-col-md-2 rad-col-lg-2 rad-text-lg-end">
                    <button class="uif-btn rad-btn-primary uif-w-full" type="submit">
                        <span class="rad-me-1" data-uif-icon="filter" aria-hidden="true"></span>Apply
                    </button>
                </div>
                <div class="rad-col-md-2 rad-col-lg-2 rad-text-lg-end">
                    <?php if (!empty($filters['q']) || !empty($filters['status']) || !empty($filters['scope']) || !empty($filters['has_route']) || !empty($filters['saas'])): ?>
                        <a class="uif-btn uif-btn-outline-neutral uif-w-full" id="role-filter-reset" href="<?php echo $radAdminUrl; ?>/role/view">
                            <span class="rad-me-1" data-uif-icon="rotate-counter-clockwise" aria-hidden="true"></span>Reset
                        </a>
                    <?php endif; ?>
                </div>
                <div class="rad-col-md-2 rad-col-lg-2">
                    <label for="role-filter-page-size" class="uif-label">Per page</label>
                    <select class="uif-input" id="role-filter-page-size" name="per_page">
                        <?php foreach ([25, 50, 100, 200] as $size) { ?>
                            <option value="<?php echo $size; ?>" <?php echo (int)$filters['per_page'] === $size ? 'selected' : ''; ?>><?php echo $size; ?></option>
                        <?php } ?>
                    </select>
                </div>
            </div>
        </div>
    </form>


    <div class="uif-card">
        <div class="uif-card-body">
            <div class="uif-table-scroll">
                <table class="uif-table rad-align-middle role-table" id="role-table">
                    <thead>
                        <tr>
                            <th>Role</th>
                            <th>Scope & Status</th>
                            <th>Default Route</th>
                            <th>Description</th>
                            <th class="uif-text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                    <?php foreach ($roles as $role): ?>
                        <?php
                            $uid = htmlspecialchars($role['uid'] ?? '');
                            $statusMeta = $role['status_meta'] ?? ['label' => 'Status', 'badge' => 'secondary'];
                            $scopeMeta = $role['scope_meta'] ?? ['label' => 'Scope', 'badge' => 'secondary'];
                            $routeInfo = $role['default_route'] ?? null;
                            $routeLabel = $routeInfo ? ($routeInfo['ms_name'] ? $routeInfo['ms_name'] . ' · ' : '') . $routeInfo['name'] : 'Not configured';
                            $routeUrl = ($routeInfo && !empty($routeInfo['uid'])) ? $radAdminUrl . '/route/detail/' . htmlspecialchars($routeInfo['uid']) : '';
                            $canEdit = (int)($role['id'] ?? 0) !== 1;
                            $diagnostics = $role['diagnostics'] ?? [];
                        ?>
                        <tr
                            data-search="<?php echo htmlspecialchars($role['search_blob']); ?>"
                            data-status="<?php echo htmlspecialchars($role['status_slug']); ?>"
                            data-saas="<?php echo htmlspecialchars($role['saas_slug']); ?>"
                            data-scope="<?php echo htmlspecialchars($role['scope_slug']); ?>"
                            data-route="<?php echo htmlspecialchars($role['has_route']); ?>"
                        >
                            <td>
                                <div class="rad-fw-semibold">
                                    <a href="<?php echo $radAdminUrl; ?>/role/viewone/<?php echo $uid; ?>">
                                        <?php echo htmlspecialchars($role['s_role_name'] ?? 'Role'); ?>
                                    </a>
                                </div>
                                <div class="uif-text-muted uif-text-sm">ID: <?php echo (int)($role['id'] ?? 0); ?></div>
                                <div class="uif-text-muted uif-text-sm">UID:
                                    <span class="role-uid"><?php echo $uid; ?></span>
                                    <button type="button" class="uif-btn rad-btn-link uif-btn-sm uif-p-0 rad-ms-1 copy-uid" data-uid="<?php echo $uid; ?>">
                                        <span data-uif-icon="clipboard" aria-hidden="true"></span>
                                    </button>
                                </div>
                                <?php if (!empty($role['s_code'])): ?>
                                    <div class="uif-text-muted uif-text-sm">Code: <?php echo htmlspecialchars($role['s_code']); ?></div>
                                <?php endif; ?>
                                <?php if (!empty($diagnostics)): ?>
                                    <div class="uif-mt-1 uif-flex uif-flex-wrap uif-gap-1">
                                        <?php if (in_array('missing_default_route', $diagnostics, true)) { ?>
                                            <span class="uif-badge rad-bg-warning rad-text-dark">Default route missing</span>
                                        <?php } ?>
                                        <?php if (in_array('unused', $diagnostics, true)) { ?>
                                            <span class="uif-badge uif-bg-surface rad-text-dark">Unused</span>
                                        <?php } ?>
                                    </div>
                                <?php endif; ?>
                            </td>
                            <td>
                                <span class="uif-badge rad-bg-<?php echo htmlspecialchars($statusMeta['badge']); ?> rad-me-1">
                                    <?php echo htmlspecialchars($statusMeta['label']); ?>
                                </span>
                                <span class="uif-badge rad-bg-<?php echo htmlspecialchars($role['saas_badge']); ?> rad-me-1">
                                    <?php echo htmlspecialchars($role['saas_label']); ?>
                                </span>
                                <span class="uif-badge rad-bg-<?php echo htmlspecialchars($scopeMeta['badge']); ?>">
                                    <?php echo htmlspecialchars($scopeMeta['label']); ?>
                                </span>
                            </td>
                            <td>
                                <?php if ($routeInfo && $routeUrl): ?>
                                    <a href="<?php echo $routeUrl; ?>" class="rad-text-decoration-none">
                                        <?php echo htmlspecialchars($routeLabel); ?>
                                    </a>
                                <?php else: ?>
                                    <span class="uif-text-muted">Not configured</span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <?php if (!empty($role['description_excerpt'])): ?>
                                    <div class="uif-text-muted"><?php echo htmlspecialchars($role['description_excerpt']); ?></div>
                                <?php else: ?>
                                    <span class="uif-text-muted uif-text-sm">No description.</span>
                                <?php endif; ?>
                            </td>
                            <td class="uif-text-right">
                                <div class="rad-btn-group role-actions">
                                    <a href="<?php echo $radAdminUrl; ?>/role/viewone/<?php echo $uid; ?>" class="uif-btn uif-btn-outline-primary uif-btn-sm">
                                        <span data-uif-icon="eye" aria-hidden="true"></span>
                                    </a>
                                    <a href="<?php echo $radAdminUrl; ?>/role/edit/<?php echo $uid; ?>" class="uif-btn uif-btn-outline-neutral uif-btn-sm<?php echo $canEdit ? '' : ' disabled'; ?>"<?php echo $canEdit ? '' : ' tabindex="-1" aria-disabled="true"'; ?>>
                                        <span data-uif-icon="pencil" aria-hidden="true"></span>
                                    </a>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
            </div>

            <div class="uif-flex uif-justify-between uif-items-center uif-flex-wrap uif-gap-2 uif-mt-3">
                <div class="uif-text-muted uif-text-sm">
                    Page <?php echo $currentPage; ?> of <?php echo $totalPages; ?>
                </div>
                <div class="rad-btn-group" role="group">
                    <?php
                        $queryBase = [
                            'q' => $filters['q'],
                            'status' => $filters['status'],
                            'scope' => $filters['scope'],
                            'has_route' => $filters['has_route'],
                            'saas' => $filters['saas'],
                            'per_page' => $filters['per_page'],
                        ];
                        $prevQuery = http_build_query(array_merge($queryBase, ['page' => max(1, $currentPage - 1)]));
                        $nextQuery = http_build_query(array_merge($queryBase, ['page' => min($totalPages, $currentPage + 1)]));
                    ?>
                    <a class="uif-btn uif-btn-outline-neutral uif-btn-sm<?php echo $currentPage <= 1 ? ' disabled' : ''; ?>" href="<?php echo $radAdminUrl . '/role/view?' . $prevQuery; ?>">
                        <span data-uif-icon="arrow-left" aria-hidden="true"></span>
                    </a>
                    <a class="uif-btn uif-btn-outline-neutral uif-btn-sm<?php echo $currentPage >= $totalPages ? ' disabled' : ''; ?>" href="<?php echo $radAdminUrl . '/role/view?' . $nextQuery; ?>">
                        <span data-uif-icon="arrow-right" aria-hidden="true"></span>
                    </a>
                </div>
            </div>
        </div>
    </div>
<?php endif; ?>
