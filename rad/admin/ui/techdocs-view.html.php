<?php
$summary = $this->runData['data']['summary'] ?? [];
$microservices = $this->runData['data']['microservices'] ?? [];
$routes = $this->runData['data']['routes'] ?? [];
$controllers = $this->runData['data']['controllers'] ?? [];
$routesByMs = $this->runData['data']['routes_by_ms'] ?? [];
$controllersByMs = $this->runData['data']['controllers_by_ms'] ?? [];
$navsets = $this->runData['data']['navsets'] ?? [];
$navitemsBySet = $this->runData['data']['navitems_by_set'] ?? [];
$apiEndpoints = $this->runData['data']['api_endpoints'] ?? [];
$roles = $this->runData['data']['roles'] ?? [];
$workspaces = $this->runData['data']['workspaces'] ?? [];
$bindingsIndex = $this->runData['data']['bindings_index'] ?? [];
$vendors = $this->runData['data']['vendors'] ?? [];
$templates = $this->runData['data']['templates'] ?? [];
$radAdminUrl = $this->runData['route']['rad_admin_url'] ?? '';

$msMap = [];
foreach ($microservices as $ms) {
    $msMap[$ms['id']] = $ms;
}
$roleMap = [];
foreach ($roles as $role) {
    $roleMap[$role['id']] = $role['s_role_name'] ?? ('Role #' . $role['id']);
}
$workspaceCount = count($workspaces);
?>
<div class="uif-card rad-border-0 uif-shadow-sm uif-mb-4">
    <div class="uif-card-body uif-flex uif-flex-col rad-flex-lg-row rad-align-items-lg-center uif-gap-3">
        <div>
            <p class="uif-text-muted rad-mb-0">Auto-assembled view of your application: microservicelets, routes, controllers, navigation, templates, APIs, roles, workspaces, and vendor dependencies.</p>
        </div>
        <div class="rad-ms-lg-auto uif-flex uif-gap-2 uif-flex-wrap">
            <a href="<?php echo $radAdminUrl; ?>/techdocs/accesscontrol" class="uif-btn uif-btn-outline-info uif-btn-sm"><span class="rad-me-1" data-uif-icon="shield-lock" aria-hidden="true"></span>Access Control</a>
            <a href="<?php echo $radAdminUrl; ?>/techdocs/dotphrases" class="uif-btn uif-btn-outline-neutral uif-btn-sm"><span class="rad-me-1" data-uif-icon="more-horizontal" aria-hidden="true"></span>Dot Phrases</a>
            <a href="<?php echo $radAdminUrl; ?>/microservice/view" class="uif-btn uif-btn-outline-primary uif-btn-sm"><span class="rad-me-1" data-uif-icon="box" aria-hidden="true"></span>Microservicelets</a>
            <a href="<?php echo $radAdminUrl; ?>/apiendpoint/view" class="uif-btn uif-btn-outline-neutral uif-btn-sm"><span class="rad-me-1" data-uif-icon="plug-zap" aria-hidden="true"></span>API Catalog</a>
            <a href="<?php echo $radAdminUrl; ?>/techdocs/export/html" class="uif-btn uif-btn-outline-success uif-btn-sm"><span class="rad-me-1" data-uif-icon="web-page" aria-hidden="true"></span>Export HTML</a>
            <a href="<?php echo $radAdminUrl; ?>/techdocs/export/pdf" class="uif-btn uif-btn-outline-neutral uif-btn-sm"><span class="rad-me-1" data-uif-icon="file-pdf" aria-hidden="true"></span>Export PDF</a>
        </div>
    </div>
</div>

<div class="uif-card rad-border-0 uif-shadow-sm uif-mb-4">
    <div class="rad-card-header uif-bg-elevated">
        <h3 class="rad-h6 rad-mb-0">Visualizations</h3>
        <p class="uif-text-muted uif-text-sm rad-mb-0">Microservicelets, vendor libraries, route scopes, and roles/workspaces.</p>
    </div>
    <div class="uif-card-body">
        <div class="uif-form-grid-12 rad-grid rad-g-3">
            <?php
            $tdCharts = [
                ['id' => 'ms', 'title' => 'Routes & Controllers per Microservicelet'],
                ['id' => 'vendor', 'title' => 'Vendor Library Status'],
                ['id' => 'routes', 'title' => 'Routes by Scope'],
                ['id' => 'roles', 'title' => 'Roles & Workspaces'],
            ];
            foreach ($tdCharts as $chart) { ?>
            <div class="uif-col-12 rad-col-md-6 rad-col-xl-3">
                <div class="uif-border uif-rounded uif-p-3 rad-h-full">
                    <div class="uif-flex uif-justify-between uif-items-center uif-mb-2">
                        <span class="rad-fw-semibold uif-text-sm"><?php echo htmlspecialchars($chart['title']); ?></span>
                        <button type="button" class="uif-btn uif-btn-outline-neutral uif-btn-sm" data-td-chart-download="<?php echo htmlspecialchars($chart['id']); ?>">
                            <span data-uif-icon="download" aria-hidden="true"></span>
                        </button>
                    </div>
                    <canvas id="td-chart-<?php echo htmlspecialchars($chart['id']); ?>" height="180"></canvas>
                </div>
            </div>
            <?php } ?>
        </div>
    </div>
</div>

<?php
$radAssetsUrl = $this->runData['route']['rad_assets_url'] ?? '';
?>
<script>
document.addEventListener('DOMContentLoaded', function() {
    const metricsUrl = <?php echo json_encode($radAdminUrl . '/techdocs/metrics'); ?>;
    const charts = {};
    const downloadButtons = Array.from(document.querySelectorAll('[data-td-chart-download]'));
    downloadButtons.forEach(btn => btn.disabled = true);

    const colors = {
        primary: '#0d6efd',
        success: '#2ecc71',
        warning: '#f39c12',
        danger: '#e74c3c',
        info: '#3498db',
        gray: '#95a5a6',
    };

    fetch(metricsUrl, { headers: { 'Accept': 'application/json' } })
        .then(resp => resp.ok ? resp.json() : Promise.reject(new Error('Metrics load failed')))
        .then(renderCharts)
        .catch((err) => {
            console.error('TechDocs metrics error', err);
        });

    function renderCharts(data) {
        const msLabels = (data.microservices || []).map(m => m.name);
        const msRoutes = (data.microservices || []).map(m => m.routes);
        const msControllers = (data.microservices || []).map(m => m.controllers);

        charts.ms = window.RadAdminCharts.render(document.getElementById('td-chart-ms'), {
            type: 'bar',
            data: {
                labels: msLabels,
                datasets: [{
                    label: 'Routes',
                    data: msRoutes,
                    backgroundColor: colors.primary,
                }, {
                    label: 'Controllers',
                    data: msControllers,
                    backgroundColor: colors.info,
                }]
            },
            options: {plugins: {legend: {position: 'bottom'}}, scales: {x: {stacked: true}, y: {stacked: true}}}
        });

        charts.vendor = window.RadAdminCharts.render(document.getElementById('td-chart-vendor'), {
            type: 'doughnut',
            data: {
                labels: ['Installed', 'Missing'],
                datasets: [{
                    data: [data.vendor?.installed || 0, data.vendor?.missing || 0],
                    backgroundColor: [colors.success, colors.warning],
                }]
            },
            options: {plugins: {legend: {position: 'bottom'}}}
        });

        charts.routes = window.RadAdminCharts.render(document.getElementById('td-chart-routes'), {
            type: 'pie',
            data: {
                labels: ['UA', 'U', 'A'],
                datasets: [{
                    data: [
                        data.routes_by_scope?.UA || 0,
                        data.routes_by_scope?.U || 0,
                        data.routes_by_scope?.A || 0,
                    ],
                    backgroundColor: [colors.info, colors.primary, colors.gray],
                }]
            },
            options: {plugins: {legend: {position: 'bottom'}}}
        });

        charts.roles = window.RadAdminCharts.render(document.getElementById('td-chart-roles'), {
            type: 'bar',
            data: {
                labels: ['Roles', 'Workspaces'],
                datasets: [{
                    label: 'Count',
                    data: [data.roles || 0, data.workspaces || 0],
                    backgroundColor: [colors.success, colors.primary],
                }]
            },
            options: {plugins: {legend: {display: false}}}
        });

        downloadButtons.forEach(btn => btn.disabled = false);
    }

    const triggerDownload = (key) => {
        const chart = charts[key];
        if (!chart || !chart.canvas) {
            alert('Chart not ready yet. Please wait for data to load.');
            return;
        }
        try {
            const dataUrl = chart.canvas.toDataURL('image/png');
            if (!dataUrl) {
                throw new Error('toDataURL returned empty');
            }
            const link = document.createElement('a');
            link.href = dataUrl;
            link.download = 'techdocs-' + key + '.png';
            document.body.appendChild(link);
            link.click();
            document.body.removeChild(link);
            const newWin = window.open(dataUrl, '_blank');
            if (newWin) { newWin.opener = null; }
        } catch (e) {
            console.error('Chart download failed', e);
            alert('Unable to download chart PNG right now. Please try again after the page fully loads.');
        }
    };

    document.querySelectorAll('[data-td-chart-download]').forEach(btn => {
        btn.addEventListener('click', (e) => {
            e.preventDefault();
            e.stopPropagation();
            const key = btn.getAttribute('data-td-chart-download');
            triggerDownload(key);
        });
    });
});
</script>
<div class="uif-form-grid-12 rad-grid rad-g-3 uif-mb-4">
    <?php
    $statCards = [
        ['label' => 'Microservicelets', 'value' => $summary['microservices'] ?? 0, 'icon' => 'box', 'tone' => 'primary'],
        ['label' => 'Routes', 'value' => $summary['routes'] ?? 0, 'icon' => 'route', 'tone' => 'secondary'],
        ['label' => 'Controllers', 'value' => $summary['controllers'] ?? 0, 'icon' => 'org-chart', 'tone' => 'info'],
        ['label' => 'Nav Sets', 'value' => $summary['navsets'] ?? 0, 'icon' => 'list', 'tone' => 'dark'],
        ['label' => 'Templates', 'value' => $summary['templates'] ?? 0, 'icon' => 'file-code', 'tone' => 'warning'],
        ['label' => 'APIs', 'value' => $summary['apis'] ?? 0, 'icon' => 'plug-zap', 'tone' => 'success'],
        ['label' => 'Roles', 'value' => $summary['roles'] ?? 0, 'icon' => 'id', 'tone' => 'danger'],
        ['label' => 'Workspaces', 'value' => $summary['workspaces'] ?? 0, 'icon' => 'building', 'tone' => 'primary'],
    ];
    foreach ($statCards as $card) { ?>
    <div class="uif-col-6 rad-col-lg-3">
        <div class="uif-card rad-border-0 uif-shadow-sm rad-h-full">
            <div class="uif-card-body uif-flex uif-items-center uif-gap-3">
                <span class="uif-badge rad-bg-<?php echo $card['tone']; ?> rad-rounded-circle uif-p-3"><span data-uif-icon="<?php echo htmlspecialchars($card['icon'], ENT_QUOTES, 'UTF-8'); ?>" aria-hidden="true"></span></span>
                <div>
                    <div class="uif-text-muted rad-text-uppercase uif-text-sm"><?php echo $card['label']; ?></div>
                    <div class="rad-h4 rad-mb-0"><?php echo (int)$card['value']; ?></div>
                </div>
            </div>
        </div>
    </div>
    <?php } ?>
</div>

<div class="uif-card rad-border-0 uif-shadow-sm uif-mb-4">
    <div class="rad-card-header uif-bg-elevated uif-flex uif-justify-between uif-items-center">
        <div>
            <h3 class="rad-h6 rad-mb-0">Microservicelets</h3>
            <p class="uif-text-muted uif-text-sm rad-mb-0">Base units of the app. Each entry aggregates its routes, controllers, and role bindings.</p>
        </div>
        <a href="<?php echo $radAdminUrl; ?>/microservice/view" class="uif-btn uif-btn-outline-neutral uif-btn-sm">Manage</a>
    </div>
    <div class="uif-card-body">
        <?php if (empty($microservices)) { ?>
            <p class="uif-text-muted rad-mb-0">No microservicelets recorded.</p>
        <?php } else { ?>
            <div class="uif-table-scroll">
                <table class="uif-table rad-align-middle">
                    <thead class="uif-text-sm uif-text-muted">
                        <tr>
                            <th>Name</th>
                            <th>Type</th>
                            <th>Routes</th>
                            <th>Controllers</th>
                            <th>Roles</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($microservices as $ms) {
                            $msRoutes = $routesByMs[$ms['id']] ?? [];
                            $msControllers = $controllersByMs[$ms['id']] ?? [];
                            $msRoles = $bindingsIndex['ms'][$ms['id']] ?? [];
                        ?>
                        <tr>
                            <td>
                                <div class="rad-fw-semibold"><?php echo htmlspecialchars($ms['s_name'] ?? ''); ?></div>
                                <div class="uif-text-muted uif-text-sm"><?php echo htmlspecialchars($ms['s_description'] ?? ''); ?></div>
                            </td>
                            <td class="uif-text-muted uif-text-sm"><?php echo htmlspecialchars($ms['s_type'] ?? ''); ?></td>
                            <td class="uif-text-muted uif-text-sm"><?php echo count($msRoutes); ?> route(s)</td>
                            <td class="uif-text-muted uif-text-sm"><?php echo count($msControllers); ?> controller(s)</td>
                            <td class="uif-text-muted uif-text-sm">
                                <?php if (empty($msRoles)) { ?>
                                    — 
                                <?php } else { ?>
                                    <?php foreach ($msRoles as $bind) {
                                        $roleName = $bind['role']['s_role_name'] ?? ($roleMap[$bind['s_role_id']] ?? 'Role');
                                    ?>
                                        <span class="uif-badge uif-bg-surface rad-text-dark rad-me-1 uif-mb-1"><?php echo htmlspecialchars($roleName); ?></span>
                                    <?php } ?>
                                <?php } ?>
                            </td>
                        </tr>
                        <?php } ?>
                    </tbody>
                </table>
            </div>
        <?php } ?>
    </div>
</div>

<div class="uif-card rad-border-0 uif-shadow-sm uif-mb-4">
    <div class="rad-card-header uif-bg-elevated uif-flex uif-justify-between uif-items-center">
        <div>
            <h3 class="rad-h6 rad-mb-0">Dependency Outline</h3>
            <p class="uif-text-muted uif-text-sm rad-mb-0">Microservicelet → routes → controllers → vendor libraries.</p>
        </div>
        <a href="<?php echo $radAdminUrl; ?>/techdocs/graph" class="uif-btn uif-btn-outline-neutral uif-btn-sm"><span class="rad-me-1" data-uif-icon="org-chart" aria-hidden="true"></span>Graph JSON</a>
    </div>
    <div class="uif-card-body">
        <?php
        $graph = $this->runData['data']['graph'] ?? [];
        if (empty($graph)) { ?>
            <p class="uif-text-muted rad-mb-0">No dependencies to display.</p>
        <?php } else { ?>
            <div class="rad-list-group rad-list-group-flush">
                <?php foreach ($graph as $entry) {
                    $ms = $entry['ms'] ?? [];
                    $msTitle = $ms['s_name'] ?? 'Microservice';
                    $routesForMs = $entry['routes'] ?? [];
                    $controllersForMs = $entry['controllers'] ?? [];
                    $vendorsForMs = $entry['vendors'] ?? [];
                ?>
                <div class="rad-list-group-item">
                    <div class="rad-fw-semibold uif-mb-2"><?php echo htmlspecialchars($msTitle); ?></div>
                    <div class="uif-text-sm uif-text-muted uif-mb-1">Routes → Controllers → Vendors</div>
                    <div class="uif-flex uif-flex-wrap uif-gap-2 uif-items-start">
                        <div>
                            <div class="rad-text-uppercase uif-text-muted uif-text-sm">Routes</div>
                            <?php if (empty($routesForMs)) { ?>
                                <div class="uif-text-muted uif-text-sm">—</div>
                            <?php } else { ?>
                                <?php foreach ($routesForMs as $route) { ?>
                                    <div class="uif-badge uif-bg-surface rad-text-dark rad-me-1 uif-mb-1"><?php echo htmlspecialchars($route['s_name'] ?? ''); ?></div>
                                <?php } ?>
                            <?php } ?>
                        </div>
                        <div>
                            <div class="rad-text-uppercase uif-text-muted uif-text-sm">Controllers</div>
                            <?php if (empty($controllersForMs)) { ?>
                                <div class="uif-text-muted uif-text-sm">—</div>
                            <?php } else { ?>
                                <?php foreach ($controllersForMs as $ctrl) { ?>
                                    <div class="uif-badge rad-bg-primary uif-text-white rad-me-1 uif-mb-1"><?php echo htmlspecialchars($ctrl['s_name'] ?? ''); ?></div>
                                <?php } ?>
                            <?php } ?>
                        </div>
                        <div>
                            <div class="rad-text-uppercase uif-text-muted uif-text-sm">Vendors</div>
                            <?php if (empty($vendorsForMs)) { ?>
                                <div class="uif-text-muted uif-text-sm">—</div>
                            <?php } else { ?>
                                <?php foreach ($vendorsForMs as $vendor) { ?>
                                    <div class="uif-badge rad-bg-secondary uif-text-white rad-me-1 uif-mb-1"><?php echo htmlspecialchars($vendor['s_title'] ?? $vendor['s_handle'] ?? ''); ?></div>
                                <?php } ?>
                            <?php } ?>
                        </div>
                    </div>
                </div>
                <?php } ?>
            </div>
        <?php } ?>
    </div>
</div>

<div class="uif-form-grid-12 rad-grid rad-g-3 uif-mb-4">
    <div class="rad-col-lg-7">
        <div class="uif-card rad-border-0 uif-shadow-sm rad-h-full">
            <div class="rad-card-header uif-bg-elevated uif-flex uif-justify-between uif-items-center">
                <div>
                    <h3 class="rad-h6 rad-mb-0">Routes</h3>
                    <p class="uif-text-muted uif-text-sm rad-mb-0">Per microservicelet. Includes scope, degree, and role bindings.</p>
                </div>
                <a href="<?php echo $radAdminUrl; ?>/microservice/view" class="uif-btn uif-btn-outline-neutral uif-btn-sm">View Routes</a>
            </div>
            <div class="uif-card-body">
                <?php if (empty($routes)) { ?>
                    <p class="uif-text-muted rad-mb-0">No routes configured.</p>
                <?php } else { ?>
                    <div class="uif-table-scroll">
                        <table class="uif-table rad-table-sm rad-align-middle">
                            <thead class="uif-text-sm uif-text-muted">
                                <tr>
                                    <th>Route</th>
                                    <th>Microservicelet</th>
                                    <th>Scope</th>
                                    <th>Roles</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($routes as $route) {
                                    $bindings = $bindingsIndex['route'][$route['id']] ?? [];
                                ?>
                                <tr>
                                    <td>
                                        <div class="rad-fw-semibold text-monospace"><?php echo htmlspecialchars($route['s_name'] ?? ''); ?></div>
                                        <div class="uif-text-muted uif-text-sm"><?php echo htmlspecialchars($route['s_description'] ?? ''); ?></div>
                                    </td>
                                    <td class="uif-text-muted uif-text-sm"><?php echo htmlspecialchars($msMap[$route['s_ms_id']]['s_name'] ?? ''); ?></td>
                                    <td class="uif-text-muted uif-text-sm rad-text-uppercase"><?php echo htmlspecialchars($route['s_entity_scope'] ?? ''); ?></td>
                                    <td class="uif-text-muted uif-text-sm">
                                        <?php if (empty($bindings)) { ?>
                                            —
                                        <?php } else { ?>
                                            <?php foreach ($bindings as $bind) {
                                                $roleName = $bind['role']['s_role_name'] ?? ($roleMap[$bind['s_role_id']] ?? 'Role');
                                            ?>
                                                <span class="uif-badge uif-bg-surface rad-text-dark rad-me-1 uif-mb-1"><?php echo htmlspecialchars($roleName); ?></span>
                                            <?php } ?>
                                        <?php } ?>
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
    <div class="rad-col-lg-5">
        <div class="uif-card rad-border-0 uif-shadow-sm rad-h-full">
            <div class="rad-card-header uif-bg-elevated uif-flex uif-justify-between uif-items-center">
                <div>
                    <h3 class="rad-h6 rad-mb-0">Controllers</h3>
                    <p class="uif-text-muted uif-text-sm rad-mb-0">Business (BL) and Data (DM) controllers grouped by microservicelet.</p>
                </div>
                <a href="<?php echo $radAdminUrl; ?>/microservice/view" class="uif-btn uif-btn-outline-neutral uif-btn-sm">Manage</a>
            </div>
            <div class="uif-card-body">
                <?php if (empty($controllers)) { ?>
                    <p class="uif-text-muted rad-mb-0">No controllers defined.</p>
                <?php } else { ?>
                    <div class="rad-list-group rad-list-group-flush">
                        <?php foreach ($controllers as $controller) { ?>
                            <div class="rad-list-group-item">
                                <div class="uif-flex uif-justify-between uif-items-start">
                                    <div>
                                        <div class="rad-fw-semibold"><?php echo htmlspecialchars($controller['s_name'] ?? ''); ?></div>
                                        <div class="uif-text-muted uif-text-sm"><?php echo htmlspecialchars($controller['s_description'] ?? ''); ?></div>
                                        <div class="uif-text-muted uif-text-sm"><?php echo htmlspecialchars($msMap[$controller['s_ms_id']]['s_name'] ?? ''); ?></div>
                                    </div>
                                    <span class="uif-badge rad-bg-<?php echo ($controller['s_type'] ?? '') === 'DM' ? 'info' : 'primary'; ?>">
                                        <?php echo ($controller['s_type'] ?? '') === 'DM' ? 'Data' : 'Business'; ?>
                                    </span>
                                </div>
                            </div>
                        <?php } ?>
                    </div>
                <?php } ?>
            </div>
        </div>
    </div>
</div>

<div class="uif-form-grid-12 rad-grid rad-g-3 uif-mb-4">
    <div class="rad-col-lg-6">
        <div class="uif-card rad-border-0 uif-shadow-sm rad-h-full">
            <div class="rad-card-header uif-bg-elevated uif-flex uif-justify-between uif-items-center">
                <div>
                    <h3 class="rad-h6 rad-mb-0">Navigation</h3>
                    <p class="uif-text-muted uif-text-sm rad-mb-0">Nav sets and their items; useful to see how UI maps to routes/controllers.</p>
                </div>
                <a href="<?php echo $radAdminUrl; ?>/nav/view" class="uif-btn uif-btn-outline-neutral uif-btn-sm">Nav Studio</a>
            </div>
            <div class="uif-card-body">
                <?php if (empty($navsets)) { ?>
                    <p class="uif-text-muted rad-mb-0">No navigation sets defined.</p>
                <?php } else { ?>
                    <div class="rad-accordion" id="navAccordion">
                        <?php $idx = 0; foreach ($navsets as $navset) {
                            $items = $navitemsBySet[$navset['id']] ?? [];
                            $idx++;
                        ?>
                        <div class="rad-accordion-item">
                            <h2 class="rad-accordion-header" id="heading-<?php echo $idx; ?>">
                                <button class="rad-accordion-trigger <?php echo $idx > 1 ? 'collapsed' : ''; ?>" type="button" data-rad-toggle="disclosure" data-rad-target="#collapse-<?php echo $idx; ?>">
                                    <span class="rad-me-2 rad-fw-semibold"><?php echo htmlspecialchars($navset['s_name'] ?? ''); ?></span>
                                    <span class="uif-badge uif-bg-surface rad-text-dark"><?php echo count($items); ?> item(s)</span>
                                </button>
                            </h2>
                            <div id="collapse-<?php echo $idx; ?>" class="rad-accordion-panel rad-collapse <?php echo $idx === 1 ? 'show' : ''; ?>" data-rad-group="#navAccordion" <?php echo $idx !== 1 ? 'hidden' : ''; ?>>
                                <div class="rad-accordion-body">
                                    <?php if (empty($items)) { ?>
                                        <p class="uif-text-muted uif-text-sm rad-mb-0">No items in this set.</p>
                                    <?php } else { ?>
                                        <ul class="rad-list-unstyled rad-mb-0">
                                            <?php foreach ($items as $item) { ?>
                                                <li class="uif-mb-1">
                                                    <span class="rad-fw-semibold"><?php echo htmlspecialchars($item['s_title'] ?? ''); ?></span>
                                                    <?php if (!empty($item['s_route_name'])) { ?>
                                                        <span class="uif-text-muted uif-text-sm rad-ms-1">→ <?php echo htmlspecialchars($item['s_route_name']); ?></span>
                                                    <?php } ?>
                                                </li>
                                            <?php } ?>
                                        </ul>
                                    <?php } ?>
                                </div>
                            </div>
                        </div>
                        <?php } ?>
                    </div>
                <?php } ?>
            </div>
        </div>
    </div>
    <div class="rad-col-lg-6">
        <div class="uif-card rad-border-0 uif-shadow-sm rad-h-full">
            <div class="rad-card-header uif-bg-elevated uif-flex uif-justify-between uif-items-center">
                <div>
                    <h3 class="rad-h6 rad-mb-0">Templates (Views)</h3>
                    <p class="uif-text-muted uif-text-sm rad-mb-0">Filesystem templates powering the application experience.</p>
                </div>
                <a href="<?php echo $radAdminUrl; ?>/theme/view" class="uif-btn uif-btn-outline-neutral uif-btn-sm">Theme</a>
            </div>
            <div class="uif-card-body">
                <?php if (empty($templates)) { ?>
                    <p class="uif-text-muted rad-mb-0">No templates detected under <code>rad/theme</code>.</p>
                <?php } else { ?>
                    <div class="uif-table-scroll">
                        <table class="uif-table rad-table-sm rad-align-middle">
                            <thead class="uif-text-sm uif-text-muted">
                                <tr>
                                    <th>Template</th>
                                    <th>Modified</th>
                                    <th class="uif-text-right">Size</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($templates as $tpl) { ?>
                                <tr>
                                    <td class="text-monospace uif-text-sm"><?php echo htmlspecialchars($tpl['path']); ?></td>
                                    <td class="uif-text-muted uif-text-sm"><?php echo htmlspecialchars($tpl['modified']); ?></td>
                                    <td class="uif-text-muted uif-text-sm uif-text-right"><?php echo number_format((int)$tpl['size'] / 1024, 1); ?> KB</td>
                                </tr>
                                <?php } ?>
                            </tbody>
                        </table>
                    </div>
                <?php } ?>
            </div>
        </div>
    </div>
</div>

<div class="uif-form-grid-12 rad-grid rad-g-3 uif-mb-4">
    <div class="rad-col-lg-6">
        <div class="uif-card rad-border-0 uif-shadow-sm rad-h-full">
            <div class="rad-card-header uif-bg-elevated uif-flex uif-justify-between uif-items-center">
                <div>
                    <h3 class="rad-h6 rad-mb-0">API Endpoints</h3>
                    <p class="uif-text-muted uif-text-sm rad-mb-0">System and application APIs with target and type.</p>
                </div>
                <a href="<?php echo $radAdminUrl; ?>/apiendpoint/view" class="uif-btn uif-btn-outline-neutral uif-btn-sm">API Catalog</a>
            </div>
            <div class="uif-card-body">
                <?php if (empty($apiEndpoints)) { ?>
                    <p class="uif-text-muted rad-mb-0">No API endpoints found.</p>
                <?php } else { ?>
                    <div class="rad-list-group rad-list-group-flush">
                        <?php foreach ($apiEndpoints as $api) { ?>
                            <div class="rad-list-group-item">
                                <div class="rad-fw-semibold"><?php echo htmlspecialchars($api['s_name'] ?? ''); ?></div>
                                <div class="uif-text-muted uif-text-sm text-monospace"><?php echo htmlspecialchars($api['s_slug'] ?? ''); ?></div>
                                <div class="uif-text-muted uif-text-sm"><?php echo htmlspecialchars($api['s_type'] ?? ''); ?> → <?php echo htmlspecialchars($api['s_target'] ?? ''); ?></div>
                            </div>
                        <?php } ?>
                    </div>
                <?php } ?>
            </div>
        </div>
    </div>
    <div class="rad-col-lg-6">
        <div class="uif-card rad-border-0 uif-shadow-sm rad-h-full">
            <div class="rad-card-header uif-bg-elevated uif-flex uif-justify-between uif-items-center">
                <div>
                    <h3 class="rad-h6 rad-mb-0">Roles &amp; Workspaces</h3>
                    <p class="uif-text-muted uif-text-sm rad-mb-0">Roles, scopes, and workspace coverage.</p>
                </div>
                <a href="<?php echo $radAdminUrl; ?>/user/view" class="uif-btn uif-btn-outline-neutral uif-btn-sm">Manage Roles</a>
            </div>
            <div class="uif-card-body">
                <div class="uif-mb-3">
                    <div class="rad-fw-semibold">Roles</div>
                    <?php if (empty($roles)) { ?>
                        <p class="uif-text-muted uif-text-sm rad-mb-0">No roles defined.</p>
                    <?php } else { ?>
                        <ul class="rad-list-inline rad-mb-0">
                            <?php foreach ($roles as $role) { ?>
                                <li class="rad-list-inline-item uif-mb-1">
                                    <span class="uif-badge uif-bg-surface rad-text-dark"><?php echo htmlspecialchars($role['s_role_name'] ?? ''); ?> (<?php echo htmlspecialchars($role['s_scope'] ?? ''); ?>)</span>
                                </li>
                            <?php } ?>
                        </ul>
                    <?php } ?>
                </div>
                <div>
                    <div class="rad-fw-semibold">Workspaces</div>
                    <?php if ($workspaceCount === 0) { ?>
                        <p class="uif-text-muted uif-text-sm rad-mb-0">No workspaces configured.</p>
                    <?php } else { ?>
                        <ul class="rad-list-inline rad-mb-0">
                            <?php foreach ($workspaces as $ws) { ?>
                                <li class="rad-list-inline-item uif-mb-1">
                                    <span class="uif-badge rad-bg-secondary"><?php echo htmlspecialchars($ws['s_name'] ?? ''); ?></span>
                                </li>
                            <?php } ?>
                        </ul>
                    <?php } ?>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="uif-card rad-border-0 uif-shadow-sm uif-mb-4">
    <div class="rad-card-header uif-bg-elevated uif-flex uif-justify-between uif-items-center">
        <div>
            <h3 class="rad-h6 rad-mb-0">Vendor Dependencies</h3>
            <p class="uif-text-muted uif-text-sm rad-mb-0">Libraries (service_type_id = 3) referenced by the application.</p>
        </div>
        <a href="<?php echo $radAdminUrl; ?>/vendor/view" class="uif-btn uif-btn-outline-neutral uif-btn-sm">Vendor Library</a>
    </div>
    <div class="uif-card-body">
        <?php if (empty($vendors)) { ?>
            <p class="uif-text-muted rad-mb-0">No vendor libraries catalogued.</p>
        <?php } else { ?>
            <div class="uif-form-grid-12 rad-grid rad-g-3">
                <?php foreach ($vendors as $vendor) { ?>
                    <div class="rad-col-lg-4">
                        <div class="uif-border uif-rounded uif-p-3 rad-h-full">
                            <div class="rad-fw-semibold"><?php echo htmlspecialchars($vendor['s_title'] ?? $vendor['s_handle'] ?? ''); ?></div>
                            <div class="uif-text-muted uif-text-sm uif-mb-2"><?php echo htmlspecialchars($vendor['s_summary'] ?? ''); ?></div>
                            <div class="uif-text-muted uif-text-sm">
                                Version: <?php echo htmlspecialchars($vendor['s_version_installed'] ?? $vendor['s_version_available'] ?? 'n/a'); ?><br>
                                Path: <span class="text-monospace"><?php echo htmlspecialchars($vendor['s_install_path'] ?? ''); ?></span>
                            </div>
                        </div>
                    </div>
                <?php } ?>
            </div>
        <?php } ?>
    </div>
</div>
