<?php
$objectType = $this->runData['data']['object_type'];
$objectId = $this->runData['data']['object_id'];
$bindings = $this->runData['data']['bindings'];
$validBindings = $this->runData['data']['valid_bindings'] ?? $bindings;
$invalidBindings = $this->runData['data']['invalid_bindings'] ?? [];
$roles = $this->runData['data']['roles'];
$rolesById = $this->runData['data']['roles_by_id'] ?? [];
$routesById = $this->runData['data']['routes_by_id'] ?? [];
$msById = $this->runData['data']['ms_by_id'] ?? [];
$objects = $this->runData['data']['objects'];
$objectTypes = $this->runData['data']['object_types'] ?? ['ms' => 'Microservicelet', 'route' => 'Route'];
$routeRestriction = $this->runData['data']['route_public_restricted'] ?? false;
$selectedRouteScope = $this->runData['data']['selected_route_scope'] ?? '';
$msGlobalRestricted = $this->runData['data']['ms_global_restricted'] ?? false;
$childRoutes = $this->runData['data']['child_routes'] ?? [];
$canManage = !empty($this->runData['data']['can_idm_manage']);
$radAdminUrl = $this->runData['route']['rad_admin_url'];
$msOptions = [];
foreach ($objects['ms'] ?? [] as $ms) {
    $label = $ms['s_name'] ?? ('#' . $ms['id']);
    $label .= ' · ID: ' . (int)$ms['id'];
    if (!empty($ms['uid'])) {
        $label .= ' · UID: ' . $ms['uid'];
    }
    $msOptions[] = [
        'id' => (int)$ms['id'],
        'label' => $label,
    ];
}
$routeOptions = [];
foreach ($objects['route'] ?? [] as $route) {
    $label = $route['s_name'] ?? $route['s_href'] ?? ('#' . $route['id']);
    if (!empty($route['is_public_ms'])) {
        $label .= ' (Public MS)';
    }
    $label .= ' · ID: ' . (int)$route['id'];
    if (!empty($route['uid'])) {
        $label .= ' · UID: ' . $route['uid'];
    }
    $msName = $route['ms_name'] ?? '';
    $msId = (int)($route['s_ms_id'] ?? 0);
    if ($msName !== '' || $msId > 0) {
        $label .= ' · MS: ' . ($msName !== '' ? $msName : 'Microservicelet');
        if ($msId > 0) {
            $label .= ' (ID: ' . $msId . ')';
        }
    }
    $routeOptions[] = [
        'id' => (int)$route['id'],
        'label' => $label,
    ];
}
?>

<style>
.permission-bindings-add .uif-btn-success {
    background-color: #198754;
    border-color: #198754;
    color: #fff;
}
.permission-bindings-add .uif-btn-success:hover,
.permission-bindings-add .uif-btn-success:focus {
    background-color: #157347;
    border-color: #146c43;
    color: #fff;
}
</style>

<div class="uif-card uif-mb-4">
    <div class="uif-card-body">
        <div class="uif-alert uif-alert-info">
            Permission bindings restrict access to a microservicelet or route by mapping it to one or more roles. Select the object, review current role bindings, and add or remove roles as needed. Route bindings apply only to private scopes; global routes ignore bindings.
            <?php if ($selectedRouteScope === 'global') { ?>
                <div class="uif-mt-2 rad-mb-0 uif-text-muted uif-text-sm">
                    This route is global; bindings are ignored at runtime.
                </div>
            <?php } ?>
        </div>
        <form method="get" class="uif-form-grid-12 rad-grid rad-g-3">
            <div class="rad-col-md-3">
                <label for="pb-object-type" class="uif-label">Object Type</label>
                <select name="object_type" class="uif-input" id="pb-object-type">
                    <?php foreach ($objectTypes as $key => $label) { ?>
                        <option value="<?php echo $key; ?>" <?php echo $key === $objectType ? 'selected' : ''; ?>><?php echo $label; ?></option>
                    <?php } ?>
                </select>
            </div>
            <div class="rad-col-md-5">
                <label for="pb-object-id" class="uif-label">Object</label>
                <select name="object_id" class="uif-input" id="pb-object-id">
                    <option value="0">Select</option>
                    <?php foreach ($objects[$objectType] as $object) { ?>
                        <option value="<?php echo $object['id']; ?>" <?php echo (int)$object['id'] === (int)$objectId ? 'selected' : ''; ?>>
                            <?php
                            $label = $object['s_name'] ?? $object['s_href'] ?? ('#' . $object['id']);
                            if (($objectType === 'route') && !empty($object['is_public_ms'])) {
                                $label .= ' (Public MS)';
                            }
                            if ($objectType === 'ms') {
                                $label .= ' · ID: ' . (int)$object['id'];
                                if (!empty($object['uid'])) {
                                    $label .= ' · UID: ' . $object['uid'];
                                }
                            } elseif ($objectType === 'route') {
                                $label .= ' · ID: ' . (int)$object['id'];
                                if (!empty($object['uid'])) {
                                    $label .= ' · UID: ' . $object['uid'];
                                }
                                $msName = $object['ms_name'] ?? '';
                                $msId = (int)($object['s_ms_id'] ?? 0);
                                if ($msName !== '' || $msId > 0) {
                                    $label .= ' · MS: ' . ($msName !== '' ? $msName : 'Microservicelet');
                                    if ($msId > 0) {
                                        $label .= ' (ID: ' . $msId . ')';
                                    }
                                }
                            }
                            echo htmlspecialchars($label);
                            ?>
                        </option>
                    <?php } ?>
                </select>
            </div>
            <div class="rad-col-md-2 uif-flex uif-items-end">
                <button type="submit" class="uif-btn rad-btn-primary uif-w-full"><span class="rad-me-1" data-uif-icon="search" aria-hidden="true"></span>Load</button>
            </div>
        </form>
    </div>
</div>

<?php
$selectedObject = null;
if ($objectId > 0) {
    foreach ($objects[$objectType] as $candidate) {
        if ((int)$candidate['id'] === (int)$objectId) {
            $selectedObject = $candidate;
            break;
        }
    }
}
$objectLink = null;
$objectLinkLabel = '';
if ($selectedObject) {
    $baseUrl = $this->runData['route']['rad_admin_url'];
    if ($objectType === 'ms' && !empty($selectedObject['uid'])) {
        $objectLink = $baseUrl . '/microservice/detail/' . $selectedObject['uid'];
        $objectLinkLabel = 'Go to Microservicelet';
    } elseif ($objectType === 'route' && !empty($selectedObject['uid'])) {
        $msRow = $this->runData['db']->select('s_ms', ['id' => $selectedObject['s_ms_id']], true);
        if (!empty($msRow)) {
            $objectLink = $baseUrl . '/route/edit/' . $selectedObject['uid'] . '/' . $msRow[0]['uid'];
            $objectLinkLabel = 'Go to Route';
        }
    }
}
?>

<?php if ($objectId > 0) { ?>
    <?php
    $routeMeta = null;
    if ($objectType === 'route') {
        $routeMeta = $selectedObject ?: ($routesById[$objectId] ?? null);
    }
    $msMeta = null;
    if ($objectType === 'ms') {
        $msMeta = $selectedObject ?: ($msById[$objectId] ?? null);
    } elseif ($objectType === 'route' && $routeMeta) {
        $msMeta = $msById[(int)($routeMeta['s_ms_id'] ?? 0)] ?? null;
    }
    $boundScopes = ['platform' => 0, 'workspace' => 0, 'ms' => 0, 'other' => 0];
    foreach ($validBindings as $binding) {
        $scope = strtolower((string)($rolesById[(int)$binding['s_role_id']]['s_scope'] ?? ''));
        if ($scope === 'platform') {
            $boundScopes['platform']++;
        } elseif ($scope === 'workspace') {
            $boundScopes['workspace']++;
        } elseif ($scope === 'ms') {
            $boundScopes['ms']++;
        } else {
            $boundScopes['other']++;
        }
    }
    ?>
    <?php if ($objectType === 'route' && $routeMeta) { ?>
        <div class="uif-card uif-mb-4">
            <div class="uif-card-body uif-flex uif-flex-wrap uif-justify-between uif-gap-3">
                <div>
                    <div class="uif-text-muted uif-text-sm">Route</div>
                    <h6 class="uif-mb-1"><?php echo htmlspecialchars($routeMeta['s_name'] ?? $routeMeta['s_href'] ?? ('Route #' . (int)$objectId)); ?></h6>
                    <div class="uif-text-muted uif-text-sm">
                        ID: <?php echo (int)($routeMeta['id'] ?? $objectId); ?>
                        <?php if (!empty($routeMeta['uid'])) { ?> · UID: <?php echo htmlspecialchars($routeMeta['uid']); ?><?php } ?>
                    </div>
                    <?php if (!empty($routeMeta['ms_name']) || !empty($routeMeta['s_ms_id'])) { ?>
                        <div class="uif-text-muted uif-text-sm">
                            MS: <?php echo htmlspecialchars($routeMeta['ms_name'] ?? 'Microservicelet'); ?>
                            <?php if (!empty($routeMeta['s_ms_id'])) { ?> (ID: <?php echo (int)$routeMeta['s_ms_id']; ?>)<?php } ?>
                        </div>
                    <?php } ?>
                </div>
                <div class="uif-text-right">
                    <div class="uif-text-muted uif-text-sm">Scope</div>
                    <span class="uif-badge <?php echo $selectedRouteScope === 'public' ? 'rad-bg-secondary' : 'rad-bg-primary'; ?>">
                        <?php echo htmlspecialchars($selectedRouteScope ?: 'private'); ?>
                    </span>
                    <?php if ($objectLink) { ?>
                        <div class="uif-mt-2">
                            <a href="<?php echo $objectLink; ?>" class="uif-btn uif-btn-sm uif-btn-outline-neutral">
                                <span data-uif-icon="external-link" aria-hidden="true"></span> <?php echo $objectLinkLabel; ?>
                            </a>
                        </div>
                    <?php } ?>
                </div>
            </div>
        </div>
    <?php } ?>
    <div class="uif-card">
        <div class="uif-card-body">
            <div class="uif-flex uif-flex-wrap uif-items-center uif-justify-between uif-gap-2 uif-mb-3">
                <div>
                    <h6 class="uif-card-title uif-mb-1">Bindings</h6>
                    <div class="uif-text-muted uif-text-sm">Valid roles bound: <?php echo (int)count($validBindings); ?></div>
                </div>
                <div class="uif-flex uif-flex-wrap uif-gap-2">
                    <button type="button" class="uif-btn uif-btn-sm uif-btn-outline-neutral pb-filter-btn active" data-scope="all">All</button>
                    <button type="button" class="uif-btn uif-btn-sm uif-btn-outline-neutral pb-filter-btn" data-scope="platform">Platform (<?php echo (int)$boundScopes['platform']; ?>)</button>
                    <button type="button" class="uif-btn uif-btn-sm uif-btn-outline-neutral pb-filter-btn" data-scope="workspace">Workspace (<?php echo (int)$boundScopes['workspace']; ?>)</button>
                    <button type="button" class="uif-btn uif-btn-sm uif-btn-outline-neutral pb-filter-btn" data-scope="ms">MS (<?php echo (int)$boundScopes['ms']; ?>)</button>
                </div>
            </div>

            <div class="uif-form-grid-12 rad-grid rad-g-3">
                <div class="rad-col-lg-8">
                    <?php if (empty($validBindings)) { ?>
                        <div class="uif-alert uif-alert-info">No bindings found for this object.</div>
                    <?php } else { ?>
                        <div class="rad-list-group">
                            <?php foreach ($validBindings as $binding) { ?>
                                <?php
                                $roleRow = $rolesById[(int)$binding['s_role_id']] ?? null;
                                $roleScope = strtolower((string)($roleRow['s_scope'] ?? ''));
                                $roleScopeLabel = $roleScope !== '' ? ucfirst($roleScope) : 'General';
                                $scopeBadge = $roleScope === 'platform' ? 'primary' : ($roleScope === 'workspace' ? 'success' : ($roleScope === 'ms' ? 'info' : 'secondary'));
                                $roleLabel = $roleRow['s_role_name'] ?? ('Role #' . (int)$binding['s_role_id']);
                                ?>
                                <div class="rad-list-group-item uif-flex uif-justify-between uif-items-start uif-gap-3 pb-binding-row" data-role-scope="<?php echo htmlspecialchars($roleScope !== '' ? $roleScope : 'other'); ?>">
                                    <div>
                                        <div class="rad-fw-semibold"><?php echo htmlspecialchars($roleLabel); ?></div>
                                        <div class="uif-text-muted uif-text-sm">Role ID: <?php echo (int)$binding['s_role_id']; ?></div>
                                        <span class="uif-badge rad-bg-<?php echo $scopeBadge; ?>"><?php echo htmlspecialchars($roleScopeLabel); ?></span>
                                    </div>
                                    <?php if ($canManage) { ?>
                                        <form method="post" onsubmit="return confirm('Remove this binding?');">
                                            <input type="hidden" name="binding_id" value="<?php echo (int)$binding['id']; ?>">
                                            <button type="submit" class="uif-btn uif-btn-sm uif-btn-outline-danger"><span data-uif-icon="trash" aria-hidden="true"></span> Remove</button>
                                        </form>
                                    <?php } ?>
                                </div>
                            <?php } ?>
                        </div>
                    <?php } ?>
                    <?php if (!empty($invalidBindings)) { ?>
                        <div class="uif-mt-4">
                            <div class="uif-flex uif-justify-between uif-items-center uif-flex-wrap uif-gap-2 uif-mb-2">
                                <div>
                                    <h6 class="uif-card-title uif-mb-1 uif-text-warning">Legacy / Incompatible Bindings</h6>
                                    <div class="uif-text-muted uif-text-sm">These bindings no longer match the current role-scope rules for this object.</div>
                                </div>
                                <?php if ($canManage) { ?>
                                    <form method="post" onsubmit="return confirm('Remove all incompatible bindings for this object?');">
                                        <input type="hidden" name="cleanup_invalid_bindings" value="1">
                                        <button type="submit" class="uif-btn uif-btn-sm uif-btn-outline-danger">
                                            <span data-uif-icon="trash" aria-hidden="true"></span> Cleanup Invalid Bindings
                                        </button>
                                    </form>
                                <?php } ?>
                            </div>
                            <div class="rad-list-group">
                                <?php foreach ($invalidBindings as $binding) { ?>
                                    <?php
                                    $roleRow = $rolesById[(int)$binding['s_role_id']] ?? null;
                                    $roleScope = strtolower((string)($roleRow['s_scope'] ?? ''));
                                    $roleScopeLabel = $roleScope !== '' ? ucfirst($roleScope) : 'General';
                                    $roleLabel = $roleRow['s_role_name'] ?? ('Role #' . (int)$binding['s_role_id']);
                                    ?>
                                    <div class="rad-list-group-item uif-flex uif-justify-between uif-items-start uif-gap-3 rad-border-warning-subtle">
                                        <div>
                                            <div class="rad-fw-semibold"><?php echo htmlspecialchars($roleLabel); ?></div>
                                            <div class="uif-text-muted uif-text-sm">Role ID: <?php echo (int)$binding['s_role_id']; ?></div>
                                            <span class="uif-badge rad-bg-warning rad-text-dark"><?php echo htmlspecialchars($roleScopeLabel); ?></span>
                                            <span class="uif-badge uif-bg-surface rad-text-dark uif-border">Invalid for this object</span>
                                        </div>
                                        <?php if ($canManage) { ?>
                                            <form method="post" onsubmit="return confirm('Remove this incompatible binding?');">
                                                <input type="hidden" name="binding_id" value="<?php echo (int)$binding['id']; ?>">
                                                <button type="submit" class="uif-btn uif-btn-sm uif-btn-outline-danger"><span data-uif-icon="trash" aria-hidden="true"></span> Remove</button>
                                            </form>
                                        <?php } ?>
                                    </div>
                                <?php } ?>
                            </div>
                        </div>
                    <?php } ?>
                </div>
                <div class="rad-col-lg-4">
                    <div class="uif-border uif-rounded uif-p-3 rad-h-full">
                        <div class="uif-text-muted uif-text-sm uif-mb-1">Binding target</div>
                        <?php if ($objectType === 'route' && $routeMeta) { ?>
                            <div class="rad-fw-semibold"><?php echo htmlspecialchars($routeMeta['s_name'] ?? $routeMeta['s_href'] ?? ('Route #' . (int)$objectId)); ?></div>
                            <div class="uif-text-muted uif-text-sm">Route ID: <?php echo (int)($routeMeta['id'] ?? $objectId); ?></div>
                            <?php if (!empty($routeMeta['uid'])) { ?>
                                <div class="uif-text-muted uif-text-sm">UID: <?php echo htmlspecialchars($routeMeta['uid']); ?></div>
                            <?php } ?>
                        <?php } elseif ($objectType === 'ms' && $msMeta) { ?>
                            <div class="rad-fw-semibold"><?php echo htmlspecialchars($msMeta['s_name'] ?? ('Microservicelet #' . (int)$objectId)); ?></div>
                            <div class="uif-text-muted uif-text-sm">MS ID: <?php echo (int)($msMeta['id'] ?? $objectId); ?></div>
                            <?php if (!empty($msMeta['uid'])) { ?>
                                <div class="uif-text-muted uif-text-sm">UID: <?php echo htmlspecialchars($msMeta['uid']); ?></div>
                            <?php } ?>
                        <?php } ?>
                        <?php if ($msMeta) { ?>
                            <div class="uif-text-muted uif-text-sm uif-mt-2">Microservicelet</div>
                            <div class="rad-fw-semibold"><?php echo htmlspecialchars($msMeta['s_name'] ?? 'Microservicelet'); ?></div>
                            <div class="uif-text-muted uif-text-sm">ID: <?php echo (int)($msMeta['id'] ?? 0); ?></div>
                        <?php } ?>
                        <?php if ($objectType === 'route') { ?>
                            <div class="uif-text-muted uif-text-sm uif-mt-2">Scope</div>
                            <span class="uif-badge <?php echo $selectedRouteScope === 'public' ? 'rad-bg-secondary' : 'rad-bg-primary'; ?>">
                                <?php echo htmlspecialchars($selectedRouteScope ?: 'private'); ?>
                            </span>
                        <?php } ?>
                    </div>
                </div>
            </div>

            <?php if ($canManage) { ?>
                <hr>

                <h6 class="uif-card-title">Add Binding</h6>
                <?php if ($objectType === 'ms' && $msGlobalRestricted): ?>
                    <div class="uif-alert uif-alert-warning">
                        Global microservicelets do not support permission bindings.
                    </div>
                <?php elseif ($objectType === 'route' && $routeRestriction): ?>
                    <div class="uif-alert uif-alert-warning">
                        Routes under public microservicelets are already open to all users and APIs. Access control cannot be configured for these routes.
                    </div>
                <?php else: ?>
                <?php
                $boundRoleIds = array_map(function ($binding) {
                    return (int)$binding['s_role_id'];
                }, $validBindings);
                $availableRoles = array_values(array_filter($roles, function ($role) use ($boundRoleIds) {
                    return !in_array((int)$role['id'], $boundRoleIds, true);
                }));
                ?>
                <form method="post" class="uif-form-grid-12 rad-grid rad-g-3 permission-bindings-add">
                    <input type="hidden" name="object_type" value="<?php echo htmlspecialchars($objectType); ?>">
                    <input type="hidden" name="object_id" value="<?php echo (int)$objectId; ?>">

                    <div class="rad-col-md-5">
                        <label for="permissionbindings-view-role_id" class="uif-label">Role</label>
                        <select id="permissionbindings-view-role_id" name="role_id" class="uif-input" required>
                            <option value="">Select a role</option>
                            <?php foreach ($availableRoles as $role) { ?>
                                <?php
                                $scope = strtolower($role['s_scope'] ?? '');
                                $scopeLabel = $scope !== '' ? ucfirst($scope) : 'General';
                                ?>
                                <option value="<?php echo $role['id']; ?>">
                                    <?php echo htmlspecialchars($role['s_role_name']); ?> (ID: <?php echo (int)$role['id']; ?> · <?php echo htmlspecialchars($scopeLabel); ?>)
                                </option>
                            <?php } ?>
                        </select>
                    </div>
                    <?php if ($objectType === 'ms' && !$msGlobalRestricted) { ?>
                        <div class="uif-col-12">
                            <div class="uif-border uif-rounded uif-p-3">
                                <div class="rad-fw-semibold uif-mb-2">Route Binding Propagation</div>
                                <div class="uif-text-muted uif-text-sm uif-mb-3">
                                    Reset child route bindings only if you want affected routes to fall back to the parent microservicelet bindings at runtime.
                                </div>
                                <div class="uif-flex uif-flex-col uif-gap-2">
                                    <label class="rad-form-check">
                                        <input class="rad-form-check-input pb-propagation-mode" type="radio" name="route_binding_propagation" value="none" checked>
                                        <span class="rad-form-check-label">Do not change child route bindings</span>
                                    </label>
                                    <label class="rad-form-check">
                                        <input class="rad-form-check-input pb-propagation-mode" type="radio" name="route_binding_propagation" value="inherit_all">
                                        <span class="rad-form-check-label">Reset all child routes to inherit this microservicelet</span>
                                    </label>
                                    <label class="rad-form-check">
                                        <input class="rad-form-check-input pb-propagation-mode" type="radio" name="route_binding_propagation" value="inherit_selected">
                                        <span class="rad-form-check-label">Reset selected child routes to inherit this microservicelet</span>
                                    </label>
                                </div>
                                <div class="uif-alert uif-alert-warning uif-mt-3 rad-mb-0">
                                    Resetting a route to inherit removes its explicit route-level bindings.
                                </div>
                                <div class="pb-route-picker uif-hidden uif-mt-3">
                                    <?php if (empty($childRoutes)) { ?>
                                        <div class="uif-alert uif-alert-info rad-mb-0">No child routes are available for this microservicelet.</div>
                                    <?php } else { ?>
                                        <div class="uif-table-scroll">
                                            <table class="uif-table rad-table-sm rad-align-middle rad-mb-0">
                                                <thead>
                                                    <tr>
                                                        <th style="width: 36px;"></th>
                                                        <th>Route</th>
                                                        <th>Current state</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <?php foreach ($childRoutes as $childRoute) { ?>
                                                        <?php
                                                        $state = $childRoute['binding_state'] ?? 'none';
                                                        $stateLabel = $state === 'route' ? 'Route bindings' : ($state === 'inherits' ? 'Inherits microservice' : 'No bindings');
                                                        $stateBadge = $state === 'route' ? 'info text-dark' : ($state === 'inherits' ? 'primary' : 'secondary');
                                                        $routeLabel = $childRoute['s_name'] ?: ($childRoute['s_href'] ?: ('Route #' . (int)$childRoute['id']));
                                                        ?>
                                                        <tr>
                                                            <td>
                                                                <input type="checkbox" name="route_ids[]" value="<?php echo (int)$childRoute['id']; ?>">
                                                            </td>
                                                            <td>
                                                                <div class="rad-fw-semibold"><?php echo htmlspecialchars($routeLabel); ?></div>
                                                                <div class="uif-text-muted uif-text-sm">ID: <?php echo (int)$childRoute['id']; ?><?php if (!empty($childRoute['uid'])) { ?> · UID: <?php echo htmlspecialchars($childRoute['uid']); ?><?php } ?></div>
                                                            </td>
                                                            <td>
                                                                <span class="uif-badge rad-bg-<?php echo $stateBadge; ?>"><?php echo htmlspecialchars($stateLabel); ?></span>
                                                            </td>
                                                        </tr>
                                                    <?php } ?>
                                                </tbody>
                                            </table>
                                        </div>
                                    <?php } ?>
                                </div>
                            </div>
                        </div>
                    <?php } ?>
                    <div class="rad-col-md-2 uif-flex uif-items-end">
                        <button type="submit" class="uif-btn uif-btn-success uif-w-full uif-flex uif-items-center uif-justify-center uif-gap-2 uif-text-white">
                            <span data-uif-icon="plus-circle" aria-hidden="true"></span>
                            <span>Add</span>
                        </button>
                    </div>
                </form>

                <div class="uif-mt-4">
                    <h6 class="uif-card-title">Bulk Add Roles</h6>
                    <?php if (empty($availableRoles)) { ?>
                        <div class="uif-alert uif-alert-info rad-mb-0">All roles are already bound to this object.</div>
                    <?php } else { ?>
                        <div class="uif-flex uif-flex-wrap uif-gap-2 uif-mb-3">
                            <button type="button" class="uif-btn uif-btn-sm uif-btn-outline-neutral" id="pb-select-all">Select all</button>
                            <button type="button" class="uif-btn uif-btn-sm uif-btn-outline-neutral" id="pb-clear-all">Clear</button>
                            <input type="text" class="uif-input rad-form-control-sm rad-w-auto" id="pb-filter" placeholder="Filter roles">
                        </div>
                        <form method="post" class="permission-bindings-bulk">
                            <input type="hidden" name="object_type" value="<?php echo htmlspecialchars($objectType); ?>">
                            <input type="hidden" name="object_id" value="<?php echo (int)$objectId; ?>">
                            <div class="uif-form-grid-12 rad-grid rad-g-2" id="pb-role-grid">
                                <?php foreach ($availableRoles as $role) {
                                    $scope = strtolower($role['s_scope'] ?? '');
                                    $scopeLabel = $scope !== '' ? ucfirst($scope) : 'General';
                                    $scopeTone = $scope === 'platform' ? 'primary' : ($scope === 'workspace' ? 'success' : 'secondary');
                                ?>
                                    <div class="rad-col-md-4 pb-role-item" data-role="<?php echo htmlspecialchars(strtolower($role['s_role_name'])); ?>">
                                        <label class="uif-border uif-rounded uif-p-2 uif-w-full uif-flex uif-items-center uif-gap-2">
                                            <input type="checkbox" name="role_ids[]" value="<?php echo (int)$role['id']; ?>">
                                            <div>
                                                <div class="rad-fw-semibold"><?php echo htmlspecialchars($role['s_role_name']); ?></div>
                                                <div class="uif-text-muted uif-text-sm">ID: <?php echo (int)$role['id']; ?></div>
                                                <span class="uif-badge rad-bg-<?php echo $scopeTone; ?>"><?php echo htmlspecialchars($scopeLabel); ?></span>
                                            </div>
                                        </label>
                                    </div>
                                <?php } ?>
                            </div>
                            <?php if ($objectType === 'ms' && !$msGlobalRestricted) { ?>
                                <div class="uif-border uif-rounded uif-p-3 uif-mt-3">
                                    <div class="rad-fw-semibold uif-mb-2">Route Binding Propagation</div>
                                    <div class="uif-text-muted uif-text-sm uif-mb-3">
                                        Use this only if affected child routes should stop using their explicit route bindings and inherit from the microservicelet.
                                    </div>
                                    <div class="uif-flex uif-flex-col uif-gap-2">
                                        <label class="rad-form-check">
                                            <input class="rad-form-check-input pb-propagation-mode" type="radio" name="route_binding_propagation" value="none" checked>
                                            <span class="rad-form-check-label">Do not change child route bindings</span>
                                        </label>
                                        <label class="rad-form-check">
                                            <input class="rad-form-check-input pb-propagation-mode" type="radio" name="route_binding_propagation" value="inherit_all">
                                            <span class="rad-form-check-label">Reset all child routes to inherit this microservicelet</span>
                                        </label>
                                        <label class="rad-form-check">
                                            <input class="rad-form-check-input pb-propagation-mode" type="radio" name="route_binding_propagation" value="inherit_selected">
                                            <span class="rad-form-check-label">Reset selected child routes to inherit this microservicelet</span>
                                        </label>
                                    </div>
                                    <div class="pb-route-picker uif-hidden uif-mt-3">
                                        <?php if (empty($childRoutes)) { ?>
                                            <div class="uif-alert uif-alert-info rad-mb-0">No child routes are available for this microservicelet.</div>
                                        <?php } else { ?>
                                            <div class="uif-table-scroll">
                                                <table class="uif-table rad-table-sm rad-align-middle rad-mb-0">
                                                    <thead>
                                                        <tr>
                                                            <th style="width: 36px;"></th>
                                                            <th>Route</th>
                                                            <th>Current state</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        <?php foreach ($childRoutes as $childRoute) { ?>
                                                            <?php
                                                            $state = $childRoute['binding_state'] ?? 'none';
                                                            $stateLabel = $state === 'route' ? 'Route bindings' : ($state === 'inherits' ? 'Inherits microservice' : 'No bindings');
                                                            $stateBadge = $state === 'route' ? 'info text-dark' : ($state === 'inherits' ? 'primary' : 'secondary');
                                                            $routeLabel = $childRoute['s_name'] ?: ($childRoute['s_href'] ?: ('Route #' . (int)$childRoute['id']));
                                                            ?>
                                                            <tr>
                                                                <td>
                                                                    <input type="checkbox" name="route_ids[]" value="<?php echo (int)$childRoute['id']; ?>">
                                                                </td>
                                                                <td>
                                                                    <div class="rad-fw-semibold"><?php echo htmlspecialchars($routeLabel); ?></div>
                                                                    <div class="uif-text-muted uif-text-sm">ID: <?php echo (int)$childRoute['id']; ?><?php if (!empty($childRoute['uid'])) { ?> · UID: <?php echo htmlspecialchars($childRoute['uid']); ?><?php } ?></div>
                                                                </td>
                                                                <td>
                                                                    <span class="uif-badge rad-bg-<?php echo $stateBadge; ?>"><?php echo htmlspecialchars($stateLabel); ?></span>
                                                                </td>
                                                            </tr>
                                                        <?php } ?>
                                                    </tbody>
                                                </table>
                                            </div>
                                        <?php } ?>
                                    </div>
                                </div>
                            <?php } ?>
                            <div class="uif-mt-3">
                                <button type="submit" class="uif-btn uif-btn-success uif-text-white">
                                    <span class="rad-me-1" data-uif-icon="check-square" aria-hidden="true"></span>Apply bindings
                                </button>
                            </div>
                        </form>
                    <?php } ?>
                </div>
                <?php endif; ?>
            <?php } ?>
        </div>
    </div>
<?php } else { ?>
    <div class="uif-alert uif-alert-info">Select an object to view or add bindings.</div>
<?php } ?>

<script>
document.addEventListener('DOMContentLoaded', function () {
    var selectAllBtn = document.getElementById('pb-select-all');
    var clearAllBtn = document.getElementById('pb-clear-all');
    var filterInput = document.getElementById('pb-filter');
    var grid = document.getElementById('pb-role-grid');
    var objectTypeSelect = document.getElementById('pb-object-type');
    var objectSelect = document.getElementById('pb-object-id');
    var msOptions = <?php echo json_encode($msOptions, JSON_INVALID_UTF8_SUBSTITUTE); ?>;
    var routeOptions = <?php echo json_encode($routeOptions, JSON_INVALID_UTF8_SUBSTITUTE); ?>;

    function applyScopeFilter(scope) {
        document.querySelectorAll('.pb-binding-row').forEach(function (row) {
            var rowScope = (row.getAttribute('data-role-scope') || 'other').toLowerCase();
            if (scope === 'all' || rowScope === scope) {
                row.classList.remove('uif-hidden');
            } else {
                row.classList.add('uif-hidden');
            }
        });
    }

    function populateObjects(list, selectedId) {
        if (!objectSelect) {
            return;
        }
        objectSelect.innerHTML = '';
        var placeholder = document.createElement('option');
        placeholder.value = '0';
        placeholder.textContent = 'Select';
        objectSelect.appendChild(placeholder);
        list.forEach(function (item) {
            var opt = document.createElement('option');
            opt.value = String(item.id);
            opt.textContent = item.label;
            if (selectedId && String(item.id) === String(selectedId)) {
                opt.selected = true;
            }
            objectSelect.appendChild(opt);
        });
    }

    if (objectTypeSelect && objectSelect) {
        objectTypeSelect.addEventListener('change', function () {
            var type = objectTypeSelect.value;
            var currentId = objectSelect.value;
            var list = type === 'route' ? routeOptions : msOptions;
            var exists = list.some(function (item) { return String(item.id) === String(currentId); });
            populateObjects(list, exists ? currentId : '');
        });
    }

    if (grid) {
        var items = grid.querySelectorAll('.pb-role-item');
        if (selectAllBtn) {
            selectAllBtn.addEventListener('click', function () {
                grid.querySelectorAll('input[type="checkbox"]').forEach(function (cb) {
                    cb.checked = true;
                });
            });
        }
        if (clearAllBtn) {
            clearAllBtn.addEventListener('click', function () {
                grid.querySelectorAll('input[type="checkbox"]').forEach(function (cb) {
                    cb.checked = false;
                });
            });
        }
        if (filterInput) {
            filterInput.addEventListener('input', function () {
                var q = this.value.toLowerCase();
                items.forEach(function (item) {
                    var name = item.getAttribute('data-role') || '';
                    item.style.display = name.indexOf(q) !== -1 ? '' : 'none';
                });
            });
        }
    }

    document.querySelectorAll('.pb-filter-btn').forEach(function (btn) {
        btn.addEventListener('click', function () {
            var scope = (btn.getAttribute('data-scope') || 'all').toLowerCase();
            document.querySelectorAll('.pb-filter-btn').forEach(function (b) { b.classList.remove('active'); });
            btn.classList.add('active');
            applyScopeFilter(scope);
        });
    });

    document.querySelectorAll('form').forEach(function (form) {
        var propagationInputs = form.querySelectorAll('.pb-propagation-mode');
        var routePicker = form.querySelector('.pb-route-picker');
        if (!propagationInputs.length || !routePicker) {
            return;
        }
        function syncRoutePicker() {
            var selectedMode = '';
            propagationInputs.forEach(function (input) {
                if (input.checked) {
                    selectedMode = input.value;
                }
            });
            routePicker.classList.toggle('uif-hidden', selectedMode !== 'inherit_selected');
        }
        propagationInputs.forEach(function (input) {
            input.addEventListener('change', syncRoutePicker);
        });
        syncRoutePicker();
    });
});
</script>
