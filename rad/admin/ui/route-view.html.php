<?php
$routes = $this->runData['data']['route'];
$microservice = $this->runData['data']['ms'];
$totalRoutes = count($routes);
$perPagePref = (int)($this->runData['data']['per_page_pref'] ?? 25);
$canBulkArchive = !empty($this->runData['data']['can_bulk_archive']);
$canBulkDelete = !empty($this->runData['data']['can_bulk_delete']);
$scopeSlug = strtolower($microservice['s_scope'] ?? '');
$isPublicMicroservice = $scopeSlug === 'global';

$statusMeta = [
    '0' => ['label' => 'Inactive', 'badge' => 'info', 'slug' => 'inactive'],
    '1' => ['label' => 'Active', 'badge' => 'success', 'slug' => 'active'],
    '2' => ['label' => 'Archived', 'badge' => 'danger', 'slug' => 'archived'],
    '3' => ['label' => 'Suspended', 'badge' => 'warning', 'slug' => 'suspended'],
];

$activeCount = 0;
$boundCount = 0;
$inheritCount = 0;

$permissionService = $this->runData['permissionService'] ?? null;

foreach ($routes as &$route) {
    $meta = $statusMeta[$route['livestatus']] ?? $statusMeta['0'];
    $route['status_meta'] = $meta;
    if ($meta['slug'] === 'active') {
        $activeCount++;
    }

    $route['scope_slug'] = strtolower($route['s_entity_scope'] ?? 'u');
    $route['scope_label'] = match ($route['scope_slug']) {
        'a' => 'API only',
        'ua' => 'User + API',
        default => 'User only',
    };
    $routeBindings = $permissionService ? $permissionService->hasBindings('route', (int)$route['id']) : false;
    $msBindings = $permissionService ? $permissionService->hasBindings('ms', (int)$microservice['id']) : false;
    $route['binding_slug'] = $routeBindings ? 'bound' : ($msBindings ? 'inherited' : 'none');
    if ($routeBindings) {
        $boundCount++;
    } elseif ($msBindings) {
        $inheritCount++;
    }

    $route['search_blob'] = strtolower(trim($route['s_name'] . ' ' . ($route['s_description'] ?? '') . ' ' . $route['uid'] . ' ' . $route['id']));
}
unset($route);

if ($totalRoutes > 0) {
?>
<h2 class="rad-h5 uif-mb-1">
    Routes of the Microservicelet <?php echo htmlspecialchars($microservice['s_name']); ?>
</h2>
<div class="uif-text-muted uif-text-sm uif-mb-2">
    ID: <?php echo (int)$microservice['id']; ?> · UID: <?php echo htmlspecialchars($microservice['uid']); ?>
</div>
<div class="uif-text-muted uif-mb-2">
    <?php
        $msStatus = $microservice['livestatus'] == '1' ? ['success','Active'] : ($microservice['livestatus'] == '2' ? ['danger','Archived'] : ['secondary','Inactive']);
        $scope = $microservice['s_scope'] ?? 'platform';
        $scopeLabel = ($scope === 'workspace') ? 'SaaS (workspace)' : 'Non-SaaS';
        $accessBadge = $isPublicMicroservice ? ['primary', 'Public'] : ['success', 'Private'];
    ?>
    <span class="uif-badge rad-bg-<?php echo $msStatus[0]; ?>"><?php echo $msStatus[1]; ?></span>
    <span class="uif-badge rad-bg-<?php echo $accessBadge[0]; ?>"><?php echo $accessBadge[1]; ?></span>
    <span class="uif-badge rad-bg-success"><?php echo htmlspecialchars($scopeLabel); ?></span>
</div>

<div class="uif-flex uif-justify-between uif-items-center uif-flex-wrap uif-gap-2 uif-mb-3">
    <div class="uif-text-muted uif-text-sm">
        Showing <span id="route-visible-count"><?php echo $totalRoutes; ?></span> of <?php echo $totalRoutes; ?> routes
    </div>
    <div class="rad-btn-group">
        <a href="<?php echo $this->runData['route']['rad_admin_url']; ?>/microservice/detail/<?php echo $microservice['uid']; ?>" class="uif-btn uif-btn-outline-neutral">
            <span data-uif-icon="arrow-left" aria-hidden="true"></span> Microservicelet Overview
        </a>
        <a href="<?php echo $this->runData['route']['rad_admin_url']; ?>/route/add/<?php echo $microservice['uid']; ?>" class="uif-btn rad-btn-primary">
            <span class="rad-me-1" data-uif-icon="plus-circle" aria-hidden="true"></span>Add Route
        </a>
        <a href="<?php echo $this->runData['route']['rad_admin_url']; ?>/route/addmultiple/<?php echo $microservice['uid']; ?>" class="uif-btn uif-btn-outline-primary">
            <span class="rad-me-1" data-uif-icon="list-check" aria-hidden="true"></span>Add Multiple Routes
        </a>
    </div>
</div>

<div class="uif-form-grid-12 rad-grid rad-g-3 uif-mb-3">
    <div class="rad-col-md-3">
        <div class="uif-card rad-h-full route-metric-card">
            <div class="uif-card-body">
                <div class="uif-text-muted rad-text-uppercase uif-text-sm">Total Routes</div>
                <div class="rad-display-6 rad-fw-semibold"><?php echo $totalRoutes; ?></div>
                <div class="uif-text-sm uif-text-muted">Under <?php echo htmlspecialchars($microservice['s_name']); ?></div>
            </div>
        </div>
    </div>
    <div class="rad-col-md-3">
        <div class="uif-card rad-h-full route-metric-card">
            <div class="uif-card-body">
                <div class="uif-text-muted rad-text-uppercase uif-text-sm">Active</div>
                <div class="rad-display-6 rad-fw-semibold uif-text-success"><?php echo $activeCount; ?></div>
                <div class="uif-text-sm uif-text-muted">Serving traffic</div>
            </div>
        </div>
    </div>
    <div class="rad-col-md-3">
        <div class="uif-card rad-h-full route-metric-card">
            <div class="uif-card-body">
                <div class="uif-text-muted rad-text-uppercase uif-text-sm">Route Bindings</div>
                <div class="rad-display-6 rad-fw-semibold uif-text-info"><?php echo $boundCount; ?></div>
                <div class="uif-text-sm uif-text-muted">Explicit permission rules</div>
            </div>
        </div>
    </div>
    <div class="rad-col-md-3">
        <div class="uif-card rad-h-full route-metric-card">
            <div class="uif-card-body">
                <div class="uif-text-muted rad-text-uppercase uif-text-sm">Inherited Bindings</div>
                <div class="rad-display-6 rad-fw-semibold uif-text-primary"><?php echo $inheritCount; ?></div>
                <div class="uif-text-sm uif-text-muted">Using microservice rules</div>
            </div>
        </div>
    </div>
</div>

<div class="uif-card uif-mb-3">
    <div class="uif-card-body">
        <?php if ($isPublicMicroservice): ?>
            <div class="uif-alert uif-alert-warning uif-mb-4">
                This microservicelet is <strong>public</strong>; all of its routes are publicly accessible and permission bindings are disabled.
            </div>
        <?php endif; ?>
        <div class="uif-form-grid-12 rad-grid rad-g-3 uif-items-end">
            <div class="rad-col-lg-4">
                <label for="route-filter-search" class="uif-label">Search</label>
                <input type="text" class="uif-input" id="route-filter-search" placeholder="Name, UID, description...">
            </div>
            <div class="rad-col-md-2">
                <label for="route-filter-status" class="uif-label">Status</label>
                <select class="uif-input" id="route-filter-status">
                    <option value="">All</option>
                    <option value="active">Active</option>
                    <option value="inactive">Inactive</option>
                    <option value="archived">Archived</option>
                    <option value="suspended">Suspended</option>
                </select>
            </div>
            <div class="rad-col-md-2">
                <label for="route-filter-scope" class="uif-label">Scope</label>
                <select class="uif-input" id="route-filter-scope">
                    <option value="">All</option>
                    <option value="ua">User + API</option>
                    <option value="u">User only</option>
                    <option value="a">API only</option>
                </select>
            </div>
            <div class="rad-col-md-2">
                <label for="route-filter-binding" class="uif-label">Permissions</label>
                <select class="uif-input" id="route-filter-binding">
                    <option value="">All</option>
                    <option value="public">Public access</option>
                    <option value="bound">Route bindings</option>
                    <option value="inherited">Inherits microservice</option>
                    <option value="none">No bindings</option>
                </select>
            </div>
            <div class="rad-col-md-2 rad-text-md-end">
                <button class="uif-btn uif-btn-outline-neutral uif-w-full" id="route-filter-reset">
                    <span class="rad-me-1" data-uif-icon="rotate-counter-clockwise" aria-hidden="true"></span>Reset
                </button>
            </div>
        </div>
    </div>
</div>

<?php if ($canBulkArchive): ?>
<form method="post" id="route-bulk-archive-form" action="<?php echo $this->runData['route']['rad_admin_url']; ?>/route/bulkarchive/<?php echo htmlspecialchars($microservice['uid']); ?>" data-archive-action="<?php echo $this->runData['route']['rad_admin_url']; ?>/route/bulkarchive/<?php echo htmlspecialchars($microservice['uid']); ?>" data-delete-action="<?php echo $this->runData['route']['rad_admin_url']; ?>/route/bulkdelete/<?php echo htmlspecialchars($microservice['uid']); ?>">
    <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($this->runData['request']->csrf_token ?? '', ENT_QUOTES, 'UTF-8'); ?>">
    <input type="hidden" name="bulk_intent" id="route-bulk-intent" value="archive">
    <div class="uif-flex uif-justify-between uif-items-center uif-flex-wrap uif-gap-2 uif-mb-2">
        <div class="uif-text-sm uif-text-muted">
            Selected routes: <span id="route-selected-count">0</span>
        </div>
        <div class="uif-flex uif-gap-2">
            <button type="button" class="uif-btn uif-btn-sm uif-btn-outline-neutral" id="route-select-visible">Select visible</button>
            <button type="button" class="uif-btn uif-btn-sm uif-btn-outline-neutral" id="route-clear-selection">Clear</button>
            <button type="submit" class="uif-btn uif-btn-sm uif-btn-outline-danger" id="route-bulk-archive-btn" disabled>
                <span class="rad-me-1" data-uif-icon="archive" aria-hidden="true"></span>Bulk Archive
            </button>
            <?php if ($canBulkDelete): ?>
                <button type="button" class="uif-btn uif-btn-sm uif-btn-danger" id="route-bulk-delete-btn" disabled>
                    <span class="rad-me-1" data-uif-icon="trash" aria-hidden="true"></span>Bulk Delete
                </button>
            <?php endif; ?>
        </div>
    </div>
<?php endif; ?>

<div class="uif-card">
    <div class="uif-card-body">
        <div class="uif-table-scroll">
            <table class="uif-table rad-align-middle" id="route-table">
                <thead>
                    <tr>
                        <?php if ($canBulkArchive): ?>
                            <th class="uif-text-center" style="width: 36px;">
                                <input type="checkbox" id="route-select-all-visible" aria-label="Select visible routes">
                            </th>
                        <?php endif; ?>
                        <th>Route</th>
                        <th>Status</th>
                        <th>Scope</th>
                        <th>Permissions</th>
                        <th>Description</th>
                        <th class="uif-text-center">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($routes as $route): ?>
                        <tr
                            data-status="<?php echo $route['status_meta']['slug']; ?>"
                            data-scope="<?php echo htmlspecialchars($route['scope_slug']); ?>"
                            data-binding="<?php echo htmlspecialchars($isPublicMicroservice ? 'public' : $route['binding_slug']); ?>"
                            data-search="<?php echo htmlspecialchars($route['search_blob'], ENT_QUOTES, 'UTF-8'); ?>"
                        >
                            <?php if ($canBulkArchive): ?>
                                <td class="uif-text-center">
                                    <?php if ($route['livestatus'] === '2') { ?>
                                        <input type="checkbox" disabled aria-label="Archived route">
                                    <?php } else { ?>
                                        <input type="checkbox" class="route-row-checkbox" name="route_ids[]" value="<?php echo (int)$route['id']; ?>" aria-label="Select route <?php echo htmlspecialchars($route['s_name'], ENT_QUOTES, 'UTF-8'); ?>">
                                    <?php } ?>
                                </td>
                            <?php endif; ?>
                            <td>
                                <div class="rad-fw-semibold">
                                    <a href="<?php echo $this->runData['route']['rad_admin_url']; ?>/route/detail/<?php echo $route['uid']; ?>">
                                        <?php echo htmlspecialchars($route['s_name']); ?>
                                    </a>
                                </div>
                                <div class="uif-text-muted uif-text-sm">ID: <?php echo $route['id']; ?> &middot; UID: <?php echo htmlspecialchars(substr($route['uid'], 0, 12)); ?>...</div>
                            </td>
                            <td>
                                <span class="uif-badge rad-bg-<?php echo $route['status_meta']['badge']; ?>">
                                    <?php echo $route['status_meta']['label']; ?>
                                </span>
                            </td>
                            <td>
                                <?php if ($route['scope_slug'] === 'a'): ?>
                                    <span class="uif-badge rad-bg-dark-subtle rad-text-dark"><span class="rad-me-1" data-uif-icon="code" aria-hidden="true"></span>API only</span>
                                <?php elseif ($route['scope_slug'] === 'ua'): ?>
                                    <span class="uif-badge rad-bg-success-subtle uif-text-success"><span class="rad-me-1" data-uif-icon="users" aria-hidden="true"></span>User + API</span>
                                <?php else: ?>
                                    <span class="uif-badge rad-bg-primary-subtle uif-text-primary"><span class="rad-me-1" data-uif-icon="user" aria-hidden="true"></span>User only</span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <?php if ($isPublicMicroservice): ?>
                                    <span class="uif-badge uif-bg-surface rad-text-dark">Public access</span>
                                <?php elseif ($route['binding_slug'] === 'bound'): ?>
                                    <span class="uif-badge rad-bg-info rad-text-dark">Route bindings</span>
                                <?php elseif ($route['binding_slug'] === 'inherited'): ?>
                                    <span class="uif-badge rad-bg-primary uif-text-white">Inherits microservice</span>
                                <?php else: ?>
                                    <span class="uif-badge rad-bg-secondary">No bindings</span>
                                <?php endif; ?>
                                <?php if (!$isPublicMicroservice): ?>
                                    <div class="uif-text-sm uif-mt-1">
                                        <a href="<?php echo $this->runData['route']['rad_admin_url']; ?>/permissionbindings/view?object_type=route&object_id=<?php echo $route['id']; ?>" class="rad-link-primary">
                                            Manage route bindings
                                        </a>
                                        <?php if ($route['binding_slug'] === 'inherited'): ?>
                                            <span class="uif-text-muted rad-mx-1">|</span>
                                            <a href="<?php echo $this->runData['route']['rad_admin_url']; ?>/permissionbindings/view?object_type=ms&object_id=<?php echo (int)$microservice['id']; ?>" class="rad-link-secondary">
                                                Manage microservice bindings
                                            </a>
                                        <?php endif; ?>
                                    </div>
                                <?php endif; ?>
                            </td>
                            <td class="uif-text-sm uif-text-muted">
                                <?php echo $route['s_description'] ? htmlspecialchars($route['s_description']) : '—'; ?>
                            </td>
                            <td class="uif-text-center">
                                <div class="rad-btn-group rad-btn-group-sm" role="group">
                                    <a href="<?php echo $this->runData['route']['rad_admin_url']; ?>/route/detail/<?php echo $route['uid']; ?>" class="uif-btn uif-btn-outline-neutral" title="View details">
                                        <span data-uif-icon="eye" aria-hidden="true"></span>
                                    </a>
                                    <a href="<?php echo $this->runData['route']['rad_admin_url']; ?>/route/help/<?php echo $route['uid']; ?>" class="uif-btn uif-btn-outline-neutral" title="View help">
                                        <span data-uif-icon="book-open" aria-hidden="true"></span>
                                    </a>
                                    <a href="<?php echo $this->runData['route']['rad_admin_url']; ?>/route/code/<?php echo $route['uid']; ?>/<?php echo $microservice['uid']; ?>" class="uif-btn uif-btn-outline-primary" title="Edit code">
                                        <span data-uif-icon="code" aria-hidden="true"></span>
                                    </a>
                                    <a href="<?php echo $this->runData['route']['rad_admin_url']; ?>/route/edit/<?php echo $route['uid']; ?>/<?php echo $microservice['uid']; ?>" class="uif-btn uif-btn-outline-success" title="Edit route">
                                        <span data-uif-icon="pencil" aria-hidden="true"></span>
                                    </a>
                                    <?php if (!$isPublicMicroservice): ?>
                                        <a href="<?php echo $this->runData['route']['rad_admin_url']; ?>/permissionbindings/view?object_type=route&object_id=<?php echo $route['id']; ?>" class="uif-btn uif-btn-outline-info" title="Permissions">
                                            <span data-uif-icon="key" aria-hidden="true"></span>
                                        </a>
                                    <?php endif; ?>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        <div class="uif-flex uif-justify-between uif-items-center uif-flex-wrap uif-gap-2 uif-mt-3">
            <div class="uif-text-sm uif-text-muted" id="route-page-summary"></div>
            <div class="uif-flex uif-items-center uif-gap-2">
                <label for="route-page-size" class="uif-label uif-text-sm rad-mb-0">Rows</label>
                <select class="uif-input rad-form-select-sm" id="route-page-size" style="width: auto;" data-pref="<?php echo $perPagePref; ?>">
                    <?php foreach ([10, 25, 50, 100, 200] as $size) { ?>
                        <option value="<?php echo $size; ?>" <?php echo $perPagePref === $size ? 'selected' : ''; ?>><?php echo $size; ?></option>
                    <?php } ?>
                </select>
                <div class="rad-btn-group rad-btn-group-sm" role="group">
                    <button class="uif-btn uif-btn-outline-neutral" id="route-page-prev">Prev</button>
                    <button class="uif-btn uif-btn-outline-neutral" id="route-page-next">Next</button>
                </div>
            </div>
        </div>
    </div>
</div>
<?php if ($canBulkArchive): ?>
</form>
<?php endif; ?>
<?php } else { ?>
<div class="rad-my-5 rad-py-5 uif-text-center">
    <img src="<?php echo $this->runData['route']['rad_assets_url']; ?>/img/no-route.svg" alt="No route created." height="200">
    <h2 class="rad-h4 uif-mt-3 uif-text-center">There is no route available.</h2>
    <a href="<?php echo $this->runData['route']['rad_admin_url']; ?>/route/add/<?php echo $microservice['uid']; ?>" class="uif-btn rad-btn-primary uif-mt-3"><span class="rad-me-1" data-uif-icon="plus-circle" aria-hidden="true"></span> Add Route</a>
    <a href="<?php echo $this->runData['route']['rad_admin_url']; ?>/route/addmultiple/<?php echo $microservice['uid']; ?>" class="uif-btn uif-btn-outline-primary uif-mt-3 rad-ms-2"><span class="rad-me-1" data-uif-icon="list-check" aria-hidden="true"></span> Add Multiple Routes</a>
</div>
<?php } ?>
