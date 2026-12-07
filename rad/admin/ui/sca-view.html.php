<?php
$report = $this->runData['data']['sca'] ?? [];
$summary = [
    'files' => $report['files_scanned'] ?? 0,
    'findings' => $report['findings_total'] ?? 0,
    'high' => $report['severity_counts']['high'] ?? 0,
    'medium' => $report['severity_counts']['medium'] ?? 0,
    'low' => $report['severity_counts']['low'] ?? 0,
    'generated' => $report['generated_at'] ?? '',
];
$findings = $report['findings'] ?? [];
$radAdminUrl = $this->runData['route']['rad_admin_url'] ?? '';
?>
<div class="uif-card rad-border-0 uif-shadow-sm uif-mb-4">
    <div class="uif-card-body uif-flex uif-flex-col rad-flex-lg-row rad-align-items-lg-center uif-gap-3">
        <div>
            <p class="uif-text-muted rad-mb-0">Read-only scan of application code.</p>
        </div>
        <div class="rad-ms-lg-auto uif-flex uif-gap-2 uif-flex-wrap">
            <a href="<?php echo $radAdminUrl; ?>/sca/export/html" class="uif-btn uif-btn-outline-success uif-btn-sm"><span class="rad-me-1" data-uif-icon="web-page" aria-hidden="true"></span>Export HTML</a>
            <a href="<?php echo $radAdminUrl; ?>/sca/export/pdf" class="uif-btn uif-btn-outline-neutral uif-btn-sm"><span class="rad-me-1" data-uif-icon="file-pdf" aria-hidden="true"></span>Export PDF</a>
        </div>
    </div>
</div>

<?php
?>
<script>
document.addEventListener('DOMContentLoaded', function() {
    const metricsUrl = <?php echo json_encode($radAdminUrl . '/sca/metrics'); ?>;
    const charts = {};
    const downloadButtons = Array.from(document.querySelectorAll('[data-sca-chart-download]'));
    downloadButtons.forEach(btn => btn.disabled = true);

    const colors = {
        high: '#e74c3c',
        medium: '#f39c12',
        low: '#95a5a6',
        blue: '#0d6efd',
        teal: '#2ecc71',
    };

    fetch(metricsUrl, { headers: { 'Accept': 'application/json' } })
        .then(resp => resp.ok ? resp.json() : Promise.reject(new Error('Metrics load failed')))
        .then(renderCharts)
        .catch(err => console.error('SCA metrics error', err));

    function renderCharts(data) {
        charts.severity = window.RadAdminCharts.render(document.getElementById('sca-chart-severity'), {
            type: 'doughnut',
            data: {
                labels: ['High', 'Medium', 'Low'],
                datasets: [{
                    data: [
                        data.severity?.high || 0,
                        data.severity?.medium || 0,
                        data.severity?.low || 0
                    ],
                    backgroundColor: [colors.high, colors.medium, colors.low]
                }]
            },
            options: {plugins: {legend: {position: 'bottom'}}}
        });

        const ruleLabels = Object.keys(data.rules || {});
        const ruleCounts = Object.values(data.rules || {});
        charts.rules = window.RadAdminCharts.render(document.getElementById('sca-chart-rules'), {
            type: 'bar',
            data: {
                labels: ruleLabels,
                datasets: [{
                    label: 'Findings',
                    data: ruleCounts,
                    backgroundColor: colors.blue,
                }]
            },
            options: {plugins: {legend: {display: false}}, scales: {x: {ticks: {autoSkip: false}}}}
        });

        const moduleLabels = Object.keys(data.modules || {});
        const moduleCounts = Object.values(data.modules || {});
        charts.modules = window.RadAdminCharts.render(document.getElementById('sca-chart-modules'), {
            type: 'bar',
            data: {
                labels: moduleLabels,
                datasets: [{
                    label: 'Findings',
                    data: moduleCounts,
                    backgroundColor: colors.teal,
                }]
            },
            options: {plugins: {legend: {display: false}}, scales: {x: {ticks: {autoSkip: false}}}}
        });

        charts.files = window.RadAdminCharts.render(document.getElementById('sca-chart-files'), {
            type: 'bar',
            data: {
                labels: ['Files Scanned', 'Total Findings'],
                datasets: [{
                    label: 'Count',
                    data: [data.files_scanned || 0, data.findings || 0],
                    backgroundColor: [colors.blue, colors.high],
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
        const dataUrl = chart.canvas.toDataURL('image/png');
        const link = document.createElement('a');
        link.href = dataUrl;
        link.download = 'sca-' + key + '.png';
        document.body.appendChild(link);
        link.click();
        document.body.removeChild(link);
        const newWin = window.open(dataUrl, '_blank');
        if (newWin) { newWin.opener = null; }
    };

    document.querySelectorAll('[data-sca-chart-download]').forEach(btn => {
        btn.addEventListener('click', (e) => {
            e.preventDefault();
            e.stopPropagation();
            const key = btn.getAttribute('data-sca-chart-download');
            triggerDownload(key);
        });
    });
});
</script>

<div class="uif-card rad-border-0 uif-shadow-sm uif-mb-4">
    <div class="rad-card-header uif-bg-elevated">
        <h3 class="rad-h6 rad-mb-0">Visualizations</h3>
        <p class="uif-text-muted uif-text-sm rad-mb-0">Severity distribution, top rules, affected modules, and scan volume.</p>
    </div>
    <div class="uif-card-body">
        <div class="uif-form-grid-12 rad-grid rad-g-3">
            <?php
            $charts = [
                ['id' => 'severity', 'title' => 'Findings by Severity'],
                ['id' => 'rules', 'title' => 'Top Rules'],
                ['id' => 'modules', 'title' => 'Modules'],
                ['id' => 'files', 'title' => 'Files vs Findings'],
            ];
            foreach ($charts as $chart) { ?>
            <div class="uif-col-12 rad-col-md-6 rad-col-xl-3">
                <div class="uif-border uif-rounded uif-p-3 rad-h-full">
                    <div class="uif-flex uif-justify-between uif-items-center uif-mb-2">
                        <span class="rad-fw-semibold uif-text-sm"><?php echo htmlspecialchars($chart['title']); ?></span>
                        <button type="button" class="uif-btn uif-btn-outline-neutral uif-btn-sm" data-sca-chart-download="<?php echo htmlspecialchars($chart['id']); ?>">
                            <span data-uif-icon="download" aria-hidden="true"></span>
                        </button>
                    </div>
                    <canvas id="sca-chart-<?php echo htmlspecialchars($chart['id']); ?>" height="180"></canvas>
                </div>
            </div>
            <?php } ?>
        </div>
    </div>
</div>

<div class="uif-form-grid-12 rad-grid rad-g-3 uif-mb-4">
    <?php
    $statCards = [
        ['label' => 'Files Scanned', 'value' => $summary['files'], 'icon' => 'file-code', 'tone' => 'primary'],
        ['label' => 'Findings', 'value' => $summary['findings'], 'icon' => 'flag', 'tone' => 'danger'],
        ['label' => 'High', 'value' => $summary['high'], 'icon' => 'error', 'tone' => 'danger'],
        ['label' => 'Medium', 'value' => $summary['medium'], 'icon' => 'warning', 'tone' => 'warning'],
        ['label' => 'Low', 'value' => $summary['low'], 'icon' => 'circle-alert', 'tone' => 'secondary'],
        ['label' => 'Generated', 'value' => $summary['generated'], 'icon' => 'history', 'tone' => 'info'],
    ];
    foreach ($statCards as $card) { ?>
    <div class="uif-col-6 rad-col-lg-3">
        <div class="uif-card rad-border-0 uif-shadow-sm rad-h-full">
            <div class="uif-card-body uif-flex uif-items-center uif-gap-3">
                <span class="uif-badge rad-bg-<?php echo $card['tone']; ?> rad-rounded-circle uif-p-3"><span data-uif-icon="<?php echo htmlspecialchars($card['icon'], ENT_QUOTES, 'UTF-8'); ?>" aria-hidden="true"></span></span>
                <div>
                    <div class="uif-text-muted rad-text-uppercase uif-text-sm"><?php echo htmlspecialchars($card['label']); ?></div>
                    <div class="rad-h5 rad-mb-0"><?php echo htmlspecialchars((string)$card['value']); ?></div>
                </div>
            </div>
        </div>
    </div>
    <?php } ?>
</div>

<div class="uif-card rad-border-0 uif-shadow-sm">
    <div class="rad-card-header uif-bg-elevated">
        <h3 class="rad-h6 rad-mb-0">Findings</h3>
    </div>
    <div class="uif-card-body">
        <?php if (empty($findings)) { ?>
            <p class="uif-text-muted rad-mb-0">No findings detected in the scanned files.</p>
        <?php } else { ?>
            <div class="uif-table-scroll">
                <table class="uif-table rad-table-sm rad-align-middle">
                    <thead class="uif-text-sm uif-text-muted">
                        <tr>
                            <th>Severity</th>
                            <th>Rule</th>
                            <th>File</th>
                            <th>Line</th>
                            <th>Snippet</th>
                            <th>Remediation</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($findings as $finding) { ?>
                        <tr>
                            <td>
                                <?php $sev = strtolower($finding['severity'] ?? ''); ?>
                                <span class="uif-badge rad-bg-<?php echo $sev === 'high' ? 'danger' : ($sev === 'medium' ? 'warning' : 'secondary'); ?>">
                                    <?php echo htmlspecialchars(ucfirst($finding['severity'] ?? '')); ?>
                                </span>
                            </td>
                            <td class="uif-text-sm"><?php echo htmlspecialchars($finding['rule'] ?? ''); ?></td>
                            <td class="text-monospace uif-text-sm"><?php echo htmlspecialchars($finding['file'] ?? ''); ?></td>
                            <td class="uif-text-muted uif-text-sm"><?php echo (int)($finding['line'] ?? 0); ?></td>
                            <td class="text-monospace uif-text-sm"><?php echo htmlspecialchars($finding['snippet'] ?? ''); ?></td>
                            <td class="uif-text-sm uif-text-muted"><?php echo htmlspecialchars($finding['remediation'] ?? ''); ?></td>
                        </tr>
                        <?php } ?>
                    </tbody>
                </table>
            </div>
        <?php } ?>
    </div>
</div>
