<?php
$summary = $this->runData['data']['summary'] ?? [];
$vendorHygiene = $this->runData['data']['vendor_hygiene'] ?? ['outdated' => [], 'missing' => []];
$bindingsByType = $this->runData['data']['bindings_by_type'] ?? [];
$queues = $this->runData['data']['queues'] ?? [];
$branches = $this->runData['data']['branches'] ?? [];
$findings = $this->runData['data']['findings'] ?? [];
$recommendations = $this->runData['data']['recommendations'] ?? [];
$radAdminUrl = $this->runData['route']['rad_admin_url'] ?? '';
?>
<div class="uif-card rad-border-0 uif-shadow-sm uif-mb-4">
    <div class="uif-card-body uif-flex uif-flex-col rad-flex-lg-row rad-align-items-lg-center uif-gap-3">
        <div>
            <p class="uif-text-muted rad-mb-0">Snapshot of security, dependency hygiene, access controls, jobs, and governance across your application.</p>
        </div>
        <div class="rad-ms-lg-auto uif-flex uif-gap-2 uif-flex-wrap">
            <a href="<?php echo $radAdminUrl; ?>/techdocs/view" class="uif-btn uif-btn-outline-neutral uif-btn-sm"><span class="rad-me-1" data-uif-icon="rich-text" aria-hidden="true"></span>Technical Docs</a>
            <a href="<?php echo $radAdminUrl; ?>/vendor/view" class="uif-btn uif-btn-outline-primary uif-btn-sm"><span class="rad-me-1" data-uif-icon="puzzle" aria-hidden="true"></span>Vendor Libraries</a>
            <a href="<?php echo $radAdminUrl; ?>/devsecops/export/html" class="uif-btn uif-btn-outline-success uif-btn-sm"><span class="rad-me-1" data-uif-icon="web-page" aria-hidden="true"></span>Export HTML</a>
            <a href="<?php echo $radAdminUrl; ?>/devsecops/export/pdf" class="uif-btn uif-btn-outline-neutral uif-btn-sm"><span class="rad-me-1" data-uif-icon="file-pdf" aria-hidden="true"></span>Export PDF</a>
        </div>
    </div>
</div>

<?php
$radAssetsUrl = $this->runData['route']['rad_assets_url'] ?? '';
?>
<script>
document.addEventListener('DOMContentLoaded', function() {
    const assetsUrl = <?php echo json_encode($radAssetsUrl); ?>;
    const metricsUrl = <?php echo json_encode($radAdminUrl . '/devsecops/metrics'); ?>;
    let charts = {};

    const downloadButtons = Array.from(document.querySelectorAll('[data-chart-download]'));

    const colors = {
        green: '#2ecc71',
        orange: '#f39c12',
        red: '#e74c3c',
        blue: '#3498db',
        gray: '#95a5a6'
    };

    downloadButtons.forEach(btn => btn.disabled = true);

    fetch(metricsUrl, { headers: {'Accept': 'application/json'} })
        .then(resp => resp.ok ? resp.json() : Promise.reject(new Error('Metrics load failed')))
        .then(renderCharts)
        .catch((err) => {
            console.error('DevSecOps metrics error', err);
            downloadButtons.forEach(btn => btn.disabled = true);
        });

    function renderCharts(data) {
        charts.severity = window.RadAdminCharts.render(document.getElementById('chart-severity'), {
            type: 'doughnut',
            data: {
                labels: ['High', 'Medium', 'Low'],
                datasets: [{
                    data: [
                        data.severity?.high || 0,
                        data.severity?.medium || 0,
                        data.severity?.low || 0
                    ],
                    backgroundColor: [colors.red, colors.orange, colors.gray]
                }]
            },
            options: {plugins: {legend: {position: 'bottom'}}}
        });

        charts.vendor = window.RadAdminCharts.render(document.getElementById('chart-vendor'), {
            type: 'bar',
            data: {
                labels: ['Up-to-date', 'Outdated', 'Missing'],
                datasets: [{
                    label: 'Libraries',
                    data: [
                        data.vendor?.up_to_date || 0,
                        data.vendor?.outdated || 0,
                        data.vendor?.missing || 0
                    ],
                    backgroundColor: [colors.green, colors.orange, colors.blue]
                }]
            },
            options: {plugins: {legend: {display: false}}}
        });

        charts.access = window.RadAdminCharts.render(document.getElementById('chart-access'), {
            type: 'bar',
            data: {
                labels: ['Microservicelets', 'Routes'],
                datasets: [{
                    label: 'Bound',
                    data: [
                        data.access?.microservices_bound || 0,
                        data.access?.routes_bound || 0
                    ],
                    backgroundColor: colors.green
                }, {
                    label: 'Unbound',
                    data: [
                        Math.max(0, (data.access?.microservices_total || 0) - (data.access?.microservices_bound || 0)),
                        Math.max(0, (data.access?.routes_total || 0) - (data.access?.routes_bound || 0))
                    ],
                    backgroundColor: colors.red
                }]
            },
            options: {plugins: {legend: {position: 'bottom'}}, scales: {x: {stacked: true}, y: {stacked: true}}}
        });

        charts.jobs = window.RadAdminCharts.render(document.getElementById('chart-jobs'), {
            type: 'doughnut',
            data: {
                labels: ['Success', 'Failure', 'Unknown'],
                datasets: [{
                    data: [
                        data.jobs?.success || 0,
                        data.jobs?.failure || 0,
                        data.jobs?.unknown || 0
                    ],
                    backgroundColor: [colors.green, colors.red, colors.gray]
                }]
            },
            options: {plugins: {legend: {position: 'bottom'}}}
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
            link.download = 'devsecops-' + key + '.png';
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

    document.querySelectorAll('[data-chart-download]').forEach(btn => {
        btn.addEventListener('click', (e) => {
            e.preventDefault();
            e.stopPropagation();
            const key = btn.getAttribute('data-chart-download');
            try {
                triggerDownload(key);
            } catch (e) {
                console.error('Chart download failed', e);
                alert('Unable to download chart PNG right now. Please try again after the page fully loads.');
            }
        });
    });
});
</script>

<div class="uif-card rad-border-0 uif-shadow-sm uif-mb-4">
    <div class="rad-card-header uif-bg-elevated">
        <h3 class="rad-h6 rad-mb-0">Visualizations</h3>
        <p class="uif-text-muted uif-text-sm rad-mb-0">Findings by severity, dependency hygiene, access coverage, and job status.</p>
    </div>
    <div class="uif-card-body">
        <div class="uif-form-grid-12 rad-grid rad-g-3">
            <?php
            $charts = [
                ['id' => 'severity', 'title' => 'Findings by Severity'],
                ['id' => 'vendor', 'title' => 'Dependency Hygiene'],
                ['id' => 'access', 'title' => 'Access Coverage'],
                ['id' => 'jobs', 'title' => 'Job Status'],
            ];
            foreach ($charts as $chart) { ?>
            <div class="uif-col-12 rad-col-md-6 rad-col-xl-3">
                <div class="uif-border uif-rounded uif-p-3 rad-h-full">
                    <div class="uif-flex uif-justify-between uif-items-center uif-mb-2">
                        <span class="rad-fw-semibold uif-text-sm"><?php echo htmlspecialchars($chart['title']); ?></span>
                        <button type="button" class="uif-btn uif-btn-outline-neutral uif-btn-sm" data-chart-download="<?php echo htmlspecialchars($chart['id']); ?>">
                            <span data-uif-icon="download" aria-hidden="true"></span>
                        </button>
                    </div>
                    <canvas id="chart-<?php echo htmlspecialchars($chart['id']); ?>" height="180"></canvas>
                </div>
            </div>
            <?php } ?>
        </div>
    </div>
</div>

<div class="uif-form-grid-12 rad-grid rad-g-3 uif-mb-4">
    <?php
    $statCards = [
        ['label' => 'Microservicelets', 'value' => $summary['microservices'] ?? 0, 'icon' => 'box', 'tone' => 'primary'],
        ['label' => 'Routes', 'value' => $summary['routes'] ?? 0, 'icon' => 'route', 'tone' => 'secondary'],
        ['label' => 'Controllers', 'value' => $summary['controllers'] ?? 0, 'icon' => 'org-chart', 'tone' => 'info'],
        ['label' => 'Vendors', 'value' => $summary['vendors'] ?? 0, 'icon' => 'puzzle', 'tone' => 'dark'],
        ['label' => 'Outdated Vendors', 'value' => $summary['vendors_outdated'] ?? 0, 'icon' => 'alert', 'tone' => 'warning'],
        ['label' => 'Roles', 'value' => $summary['roles'] ?? 0, 'icon' => 'id', 'tone' => 'success'],
        ['label' => 'Bindings', 'value' => $summary['bindings'] ?? 0, 'icon' => 'key', 'tone' => 'danger'],
        ['label' => 'Jobs', 'value' => $summary['queues'] ?? 0, 'icon' => 'history', 'tone' => 'primary'],
        ['label' => 'Branch Events', 'value' => $summary['branches'] ?? 0, 'icon' => 'git-branch', 'tone' => 'info'],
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

<div class="uif-form-grid-12 rad-grid rad-g-3 uif-mb-4">
    <div class="rad-col-lg-8">
        <div class="uif-card rad-border-0 uif-shadow-sm rad-h-full">
            <div class="rad-card-header uif-bg-elevated uif-flex uif-justify-between uif-items-center">
                <div>
                    <h3 class="rad-h6 rad-mb-0">Findings</h3>
                    <p class="uif-text-muted uif-text-sm rad-mb-0">Security, dependency, and operations findings with severity.</p>
                </div>
            </div>
            <div class="uif-card-body">
                <?php if (empty($findings)) { ?>
                    <p class="uif-text-muted rad-mb-0">No findings detected in this snapshot.</p>
                <?php } else { ?>
                    <div class="rad-list-group rad-list-group-flush">
                        <?php foreach ($findings as $finding) { ?>
                            <div class="rad-list-group-item">
                                <div class="uif-flex uif-justify-between uif-items-start">
                                    <div>
                                        <div class="rad-fw-semibold"><?php echo htmlspecialchars($finding['title'] ?? ''); ?></div>
                                        <div class="uif-text-muted uif-text-sm"><?php echo htmlspecialchars($finding['category'] ?? ''); ?></div>
                                        <?php if (!empty($finding['items'])) { ?>
                                            <ul class="uif-text-sm rad-mb-0 uif-mt-1">
                                                <?php foreach ($finding['items'] as $item) { ?>
                                                    <li><?php echo htmlspecialchars($item); ?></li>
                                                <?php } ?>
                                            </ul>
                                        <?php } ?>
                                    </div>
                                    <span class="uif-badge rad-bg-<?php echo ($finding['severity'] ?? '') === 'high' ? 'danger' : (($finding['severity'] ?? '') === 'medium' ? 'warning' : 'secondary'); ?>">
                                        <?php echo ucfirst($finding['severity'] ?? ''); ?>
                                    </span>
                                </div>
                            </div>
                        <?php } ?>
                    </div>
                <?php } ?>
            </div>
        </div>
    </div>
    <div class="rad-col-lg-4">
        <div class="uif-card rad-border-0 uif-shadow-sm rad-h-full">
            <div class="rad-card-header uif-bg-elevated">
                <h3 class="rad-h6 rad-mb-0">Recommendations</h3>
            </div>
            <div class="uif-card-body">
                <ul class="rad-mb-0">
                    <?php foreach ($recommendations as $rec) { ?>
                        <li class="uif-text-muted uif-text-sm"><?php echo htmlspecialchars($rec); ?></li>
                    <?php } ?>
                </ul>
            </div>
        </div>
    </div>
</div>

<div class="uif-form-grid-12 rad-grid rad-g-3 uif-mb-4">
    <div class="rad-col-lg-6">
        <div class="uif-card rad-border-0 uif-shadow-sm rad-h-full">
            <div class="rad-card-header uif-bg-elevated uif-flex uif-justify-between uif-items-center">
                <div>
                    <h3 class="rad-h6 rad-mb-0">Dependency Hygiene</h3>
                    <p class="uif-text-muted uif-text-sm rad-mb-0">Vendor libraries with version gaps or missing installs.</p>
                </div>
                <a href="<?php echo $radAdminUrl; ?>/vendor/view" class="uif-btn uif-btn-outline-neutral uif-btn-sm">Vendor Library</a>
            </div>
            <div class="uif-card-body">
                <?php $outdated = $vendorHygiene['outdated'] ?? []; $missing = $vendorHygiene['missing'] ?? []; ?>
                <?php if (empty($outdated) && empty($missing)) { ?>
                    <p class="uif-text-muted rad-mb-0">All vendor libraries are aligned with available versions.</p>
                <?php } else { ?>
                    <?php if (!empty($outdated)) { ?>
                        <h6 class="rad-fw-semibold">Outdated</h6>
                        <ul class="uif-text-sm">
                            <?php foreach ($outdated as $v) { ?>
                                <li>
                                    <strong><?php echo htmlspecialchars($v['s_title'] ?? $v['s_handle'] ?? ''); ?></strong>
                                    <span class="uif-text-muted">Installed: <?php echo htmlspecialchars($v['s_version_installed'] ?? 'n/a'); ?> · Available: <?php echo htmlspecialchars($v['s_version_available'] ?? 'n/a'); ?></span>
                                </li>
                            <?php } ?>
                        </ul>
                    <?php } ?>
                    <?php if (!empty($missing)) { ?>
                        <h6 class="rad-fw-semibold uif-mt-3">Not Installed</h6>
                        <ul class="uif-text-sm">
                            <?php foreach ($missing as $v) { ?>
                                <li><?php echo htmlspecialchars($v['s_title'] ?? $v['s_handle'] ?? ''); ?></li>
                            <?php } ?>
                        </ul>
                    <?php } ?>
                <?php } ?>
            </div>
        </div>
    </div>
    <div class="rad-col-lg-6">
        <div class="uif-card rad-border-0 uif-shadow-sm rad-h-full">
            <div class="rad-card-header uif-bg-elevated uif-flex uif-justify-between uif-items-center">
                <div>
                    <h3 class="rad-h6 rad-mb-0">Access & Permissions</h3>
                    <p class="uif-text-muted uif-text-sm rad-mb-0">Bindings across microservicelets, routes, and navigation.</p>
                </div>
                <a href="<?php echo $radAdminUrl; ?>/permissionbindings/view" class="uif-btn uif-btn-outline-neutral uif-btn-sm">Bindings</a>
            </div>
            <div class="uif-card-body">
                <?php if (empty($bindingsByType)) { ?>
                    <p class="uif-text-muted rad-mb-0">No permission bindings recorded.</p>
                <?php } else { ?>
                    <ul class="rad-list-unstyled rad-mb-0">
                        <?php foreach ($bindingsByType as $type => $list) { ?>
                            <li class="uif-mb-2">
                                <span class="uif-badge uif-bg-surface rad-text-dark rad-text-uppercase"><?php echo htmlspecialchars($type); ?></span>
                                <span class="uif-text-muted uif-text-sm rad-ms-1"><?php echo count($list); ?> binding(s)</span>
                            </li>
                        <?php } ?>
                    </ul>
                <?php } ?>
            </div>
        </div>
    </div>
</div>

<div class="uif-card rad-border-0 uif-shadow-sm uif-mb-4">
    <div class="rad-card-header uif-bg-elevated uif-flex uif-justify-between uif-items-center">
        <div>
            <h3 class="rad-h6 rad-mb-0">Jobs & Schedules</h3>
            <p class="uif-text-muted uif-text-sm rad-mb-0">Cron/queue status with next execution times.</p>
        </div>
    </div>
    <div class="uif-card-body">
        <?php if (empty($queues)) { ?>
            <p class="uif-text-muted rad-mb-0">No scheduled jobs configured.</p>
        <?php } else { ?>
            <div class="uif-table-scroll">
                <table class="uif-table rad-table-sm rad-align-middle">
                    <thead class="uif-text-sm uif-text-muted">
                        <tr>
                            <th>Job</th>
                            <th>Status</th>
                            <th>Last Executed</th>
                            <th>Next Execution</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($queues as $q) { ?>
                        <tr>
                            <td>
                                <div class="rad-fw-semibold"><?php echo htmlspecialchars($q['s_queue_title'] ?? $q['s_queue_script_name'] ?? 'Job'); ?></div>
                                <div class="uif-text-muted uif-text-sm text-monospace"><?php echo htmlspecialchars($q['s_queue_script_name'] ?? ''); ?></div>
                            </td>
                            <td>
                                <?php $status = strtolower($q['s_queue_status'] ?? ''); ?>
                                <span class="uif-badge rad-bg-<?php echo $status === 'failure' ? 'danger' : ($status === 'success' ? 'success' : 'secondary'); ?>">
                                    <?php echo $status === '' ? 'Unknown' : ucfirst($status); ?>
                                </span>
                                <?php if (!empty($q['s_error_message'])) { ?>
                                    <div class="uif-text-muted uif-text-sm"><?php echo htmlspecialchars($q['s_error_message']); ?></div>
                                <?php } ?>
                            </td>
                            <td class="uif-text-muted uif-text-sm"><?php echo htmlspecialchars($q['s_last_executed'] ?? ''); ?></td>
                            <td class="uif-text-muted uif-text-sm"><?php echo htmlspecialchars($q['s_next_execution'] ?? ''); ?></td>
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
            <h3 class="rad-h6 rad-mb-0">Branch Events</h3>
            <p class="uif-text-muted uif-text-sm rad-mb-0">Latest beta/live branch actions across routes and microservicelets.</p>
        </div>
    </div>
    <div class="uif-card-body">
        <?php if (empty($branches)) { ?>
            <p class="uif-text-muted rad-mb-0">No branch activity recorded yet.</p>
        <?php } else { ?>
            <div class="uif-table-scroll">
                <table class="uif-table rad-table-sm rad-align-middle">
                    <thead class="uif-text-sm uif-text-muted">
                        <tr>
                            <th>Object</th>
                            <th>Branch</th>
                            <th>Status</th>
                            <th>Note</th>
                            <th>When</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($branches as $entry) { ?>
                            <tr>
                                <td class="rad-fw-semibold">
                                    <?php echo htmlspecialchars($entry['s_object_type'] ?? ''); ?> #<?php echo (int)($entry['s_object_id'] ?? 0); ?>
                                </td>
                                <td><span class="uif-badge uif-bg-surface rad-text-dark"><?php echo htmlspecialchars($entry['s_branch'] ?? 'beta'); ?></span></td>
                                <td><?php echo htmlspecialchars($entry['s_status'] ?? ''); ?></td>
                                <td class="uif-text-muted uif-text-sm"><?php echo htmlspecialchars($entry['s_note'] ?? ''); ?></td>
                                <td class="uif-text-muted uif-text-sm"><?php echo htmlspecialchars($entry['createstamp'] ?? ''); ?></td>
                            </tr>
                        <?php } ?>
                    </tbody>
                </table>
            </div>
        <?php } ?>
    </div>
</div>
