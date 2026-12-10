<?php
$radAdminUrl = $this->runData['route']['rad_admin_url'] ?? '';
$rolesByScope = $this->runData['data']['roles_by_scope'] ?? ['platform' => [], 'workspace' => [], 'ms' => []];
$msGroups = $this->runData['data']['ms_groups'] ?? [];
$bindingMap = $this->runData['data']['binding_map'] ?? [];
$activeScope = $this->runData['data']['active_scope'] ?? 'platform';
$perMsLimit = (int)($this->runData['data']['per_ms_limit'] ?? 50);

if (!function_exists('iam_role_label')) {
    function iam_role_label(array $role): string {
        $label = $role['s_role_name'] ?? 'Role';
        $label .= ' · ID: ' . (int)$role['id'];
        return $label;
    }
}
?>

<style>
    .pm-table th,
    .pm-table td { vertical-align: middle; }
    .pm-table th { font-weight: 600; }
    .pm-table .pm-role-header { min-width: 140px; }
    .pm-table .pm-role-header .rad-bi { font-size: 0.9rem; }
    .pm-table .pm-role-header .uif-text-muted { line-height: 1.2; }
    .pm-table .pm-route-row td:first-child { width: 180px; }
    .pm-table .pm-route-row td:nth-child(2) { min-width: 240px; }
    .pm-table .pm-route-row .uif-btn { padding: .25rem .4rem; }
    .pm-table .pm-role-cell span { display: inline-block; width: 20px; text-align: center; }
</style>

<div class="uif-card uif-mb-4">
    <div class="uif-card-body uif-flex uif-flex-wrap uif-justify-between uif-items-center uif-gap-3">
        <div>
            <h2 class="rad-h5 uif-mb-1">Privilege Matrix</h2>
            <p class="uif-text-muted rad-mb-0">Routes grouped by microservicelet with role bindings by scope.</p>
        </div>
        <div class="uif-flex uif-flex-wrap uif-gap-2 uif-items-center">
            <input aria-label="Search Privilege matrix" type="search" class="uif-input rad-form-control-sm" id="pm-search" placeholder="Search by role, route, or microservicelet ID/name">
            <select class="uif-input rad-form-select-sm rad-w-auto" id="pm-limit">
                <option value="25" <?php echo $perMsLimit === 25 ? 'selected' : ''; ?>>25 routes per MS</option>
                <option value="50" <?php echo $perMsLimit === 50 ? 'selected' : ''; ?>>50 routes per MS</option>
                <option value="100" <?php echo $perMsLimit === 100 ? 'selected' : ''; ?>>100 routes per MS</option>
                <option value="200" <?php echo $perMsLimit === 200 ? 'selected' : ''; ?>>200 routes per MS</option>
                <option value="0" <?php echo $perMsLimit === 0 ? 'selected' : ''; ?>>All routes</option>
            </select>
        </div>
    </div>
</div>

<ul class="rad-navigation rad-tab-list uif-mb-3" id="pm-tabs" role="tablist" data-rad-tabs>
    <li class="rad-nav-item" role="presentation">
        <button class="rad-nav-link <?php echo $activeScope === 'platform' ? 'active' : ''; ?>" role="tab" data-rad-target="#pm-platform" type="button" data-scope="platform">Platform</button>
    </li>
    <li class="rad-nav-item" role="presentation">
        <button class="rad-nav-link <?php echo $activeScope === 'workspace' ? 'active' : ''; ?>" role="tab" data-rad-target="#pm-workspace" type="button" data-scope="workspace">Workspace</button>
    </li>
    <li class="rad-nav-item" role="presentation">
        <button class="rad-nav-link <?php echo $activeScope === 'ms' ? 'active' : ''; ?>" role="tab" data-rad-target="#pm-ms" type="button" data-scope="ms">MS</button>
    </li>
</ul>

<div class="rad-tab-panels">
    <?php foreach (['platform' => 'Platform', 'workspace' => 'Workspace', 'ms' => 'MS'] as $scopeKey => $scopeLabel) { ?>
        <?php $roles = $rolesByScope[$scopeKey] ?? []; ?>
        <div class="rad-tab-panel fade <?php echo $activeScope === $scopeKey ? 'show active' : ''; ?>" id="pm-<?php echo $scopeKey; ?>" role="tabpanel">
            <?php if (empty($roles)) { ?>
                <div class="uif-alert uif-alert-info">No <?php echo htmlspecialchars($scopeLabel); ?> roles found.</div>
                <?php continue; ?>
            <?php } ?>

            <?php foreach ($msGroups as $group) { ?>
                <?php
                $msName = $group['ms_name'] ?? 'Unknown';
                $msId = (int)($group['ms_id'] ?? 0);
                $routes = $group['routes'] ?? [];
                if (empty($routes)) {
                    continue;
                }
                ?>
                <div class="uif-card uif-mb-4 pm-group" data-ms="<?php echo htmlspecialchars(strtolower($msName)); ?>" data-ms-id="<?php echo $msId; ?>">
                    <div class="rad-card-header uif-bg-elevated uif-flex uif-justify-between uif-items-center">
                        <div>
                            <strong><?php echo htmlspecialchars($msName); ?></strong>
                            <span class="uif-text-muted uif-text-sm">ID: <?php echo $msId; ?></span>
                        </div>
                        <span class="uif-badge rad-text-bg-light">
                            <?php echo count($routes); ?> of <?php echo (int)($group['routes_total'] ?? count($routes)); ?> routes
                        </span>
                    </div>
                    <div class="uif-table-scroll">
                        <table class="uif-table rad-table-sm rad-align-middle rad-mb-0 pm-table">
                            <thead class="rad-table-head">
                                <tr>
                                    <th class="rad-text-nowrap">Microservicelet</th>
                                    <th class="rad-text-nowrap">Route</th>
                                    <?php foreach ($roles as $role) { ?>
                                        <th class="uif-text-center pm-role-header" data-role="<?php echo htmlspecialchars(strtolower($role['s_role_name'] ?? '')); ?>" data-role-id="<?php echo (int)$role['id']; ?>">
                                            <div class="uif-flex uif-flex-col uif-items-center">
                                                <div class="uif-flex uif-items-center uif-gap-1">
                                                    <span><?php echo htmlspecialchars($role['s_role_name'] ?? 'Role'); ?></span>
                                                    <?php if (!empty($role['uid'])) { ?>
                                                        <a href="<?php echo $radAdminUrl; ?>/role/edit/<?php echo $role['uid']; ?>" class="rad-text-decoration-none uif-text-muted" title="Edit role">
                                                            <span data-uif-icon="edit" aria-hidden="true"></span>
                                                        </a>
                                                    <?php } ?>
                                                </div>
                                                <span class="uif-text-muted uif-text-sm">ID: <?php echo (int)$role['id']; ?></span>
                                            </div>
                                        </th>
                                    <?php } ?>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($routes as $index => $route) { ?>
                                    <?php
                                    $routeId = (int)($route['id'] ?? 0);
                                    $routeName = $route['s_name'] ?? $route['s_href'] ?? ('Route #' . $routeId);
                                    $routeUid = $route['uid'] ?? '';
                                    ?>
                                    <tr class="pm-route-row" data-route="<?php echo htmlspecialchars(strtolower($routeName)); ?>" data-route-id="<?php echo $routeId; ?>">
                                        <td class="rad-text-nowrap">
                                            <?php if ($index === 0) { ?>
                                                <strong><?php echo htmlspecialchars($msName); ?></strong>
                                                <div class="uif-text-muted uif-text-sm">ID: <?php echo $msId; ?></div>
                                            <?php } ?>
                                        </td>
                                        <td>
                                            <div class="uif-flex uif-items-center uif-gap-2">
                                                <div>
                                                    <div class="rad-fw-semibold"><?php echo htmlspecialchars($routeName); ?></div>
                                                    <div class="uif-text-muted uif-text-sm">ID: <?php echo $routeId; ?></div>
                                                </div>
                                                <?php if ($routeId > 0) { ?>
                                                    <a class="uif-btn uif-btn-sm uif-btn-outline-neutral" href="<?php echo $radAdminUrl; ?>/permissionbindings/view?object_type=route&object_id=<?php echo $routeId; ?>" title="Edit bindings">
                                                        <span data-uif-icon="key" aria-hidden="true"></span>
                                                    </a>
                                                <?php } ?>
                                            </div>
                                        </td>
                                        <?php foreach ($roles as $role) { ?>
                                            <?php $hasBinding = !empty($bindingMap[$routeId][(int)$role['id']]); ?>
                                            <td class="uif-text-center pm-role-cell" data-role-id="<?php echo (int)$role['id']; ?>">
                                                <?php if ($hasBinding) { ?>
                                                    <span class="uif-text-success rad-fw-semibold">✓</span>
                                                <?php } else { ?>
                                                    <span class="uif-text-muted">✕</span>
                                                <?php } ?>
                                            </td>
                                        <?php } ?>
                                    </tr>
                                <?php } ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            <?php } ?>
        </div>
    <?php } ?>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    var searchInput = document.getElementById('pm-search');
    var limitSelect = document.getElementById('pm-limit');
    var activeScope = '<?php echo htmlspecialchars($activeScope); ?>';

    function applySearch() {
        var q = (searchInput ? searchInput.value.trim().toLowerCase() : '');
        document.querySelectorAll('.pm-group').forEach(function (group) {
            var msText = (group.getAttribute('data-ms') || '') + ' ' + (group.getAttribute('data-ms-id') || '');
            var anyRowVisible = false;
            group.querySelectorAll('.pm-route-row').forEach(function (row) {
                var routeText = (row.getAttribute('data-route') || '') + ' ' + (row.getAttribute('data-route-id') || '');
                var showRow = q === '' || msText.indexOf(q) !== -1 || routeText.indexOf(q) !== -1;
                row.style.display = showRow ? '' : 'none';
                if (showRow) {
                    anyRowVisible = true;
                }
            });

            var matchingRoleColumns = [];
            group.querySelectorAll('.pm-role-header').forEach(function (header) {
                var roleText = (header.getAttribute('data-role') || '') + ' ' + (header.getAttribute('data-role-id') || '');
                var match = q === '' || roleText.indexOf(q) !== -1;
                header.style.display = match ? '' : 'none';
                if (match) {
                    matchingRoleColumns.push(header.getAttribute('data-role-id'));
                }
            });
            group.querySelectorAll('.pm-role-cell').forEach(function (cell) {
                var roleId = cell.getAttribute('data-role-id');
                if (q === '' || matchingRoleColumns.indexOf(roleId) !== -1) {
                    cell.style.display = '';
                } else {
                    cell.style.display = 'none';
                }
            });

            group.style.display = anyRowVisible ? '' : 'none';
        });
    }

    if (searchInput) {
        searchInput.addEventListener('input', applySearch);
    }

    document.querySelectorAll('#pm-tabs [role="tab"]').forEach(function (tab) {
        tab.addEventListener('rad:tab-activated', function (event) {
            var scope = event.target.getAttribute('data-scope') || 'platform';
            activeScope = scope;
            var url = new URL(window.location.href);
            url.searchParams.set('scope', scope);
            url.searchParams.set('per_ms_limit', limitSelect ? (limitSelect.value || '50') : '50');
            window.history.replaceState({}, '', url.toString());
        });
    });

    if (limitSelect) {
        limitSelect.addEventListener('change', function () {
            var url = new URL(window.location.href);
            url.searchParams.set('per_ms_limit', limitSelect.value);
            url.searchParams.set('scope', activeScope);
            window.location.href = url.toString();
        });
    }

});
</script>
