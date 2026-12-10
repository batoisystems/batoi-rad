<?php
$config = $this->runData['data']['telemetry_config'] ?? [];
$summary = $this->runData['data']['telemetry_summary'] ?? [];
$events = $this->runData['data']['telemetry_events'] ?? [];
$tokens = $this->runData['data']['telemetry_tokens'] ?? [];
$priv = $this->runData['data']['privilege_flags'] ?? ['settings' => false, 'manage_tokens' => false];
$radAdminUrl = $this->runData['route']['rad_admin_url'] ?? '';
$activityLastRun = $this->runData['data']['activity_ingest_last_run'] ?? '';
$activityLastRange = $this->runData['data']['activity_ingest_last_range'] ?? null;
$enabled = ($config['enabled'] ?? 'Y') === 'Y';
?>
<div class="uif-card rad-border-0 uif-shadow-sm uif-mb-4">
    <div class="uif-card-body uif-flex uif-flex-col rad-flex-lg-row rad-align-items-lg-center uif-gap-3">
        <div>
            <h2 class="rad-h4 uif-mb-1">Telemetry</h2>
            <p class="uif-text-muted rad-mb-0">Capture and review application telemetry (requests, errors, jobs, custom events). External access available via system APIs.</p>
        </div>
        <div class="rad-ms-lg-auto uif-flex uif-gap-2 uif-flex-wrap">
            <a href="<?php echo $radAdminUrl; ?>/telemetry/export/html" class="uif-btn uif-btn-outline-success uif-btn-sm"><span class="rad-me-1" data-uif-icon="web-page" aria-hidden="true"></span>Export HTML</a>
            <a href="<?php echo $radAdminUrl; ?>/telemetry/export/pdf" class="uif-btn uif-btn-outline-neutral uif-btn-sm"><span class="rad-me-1" data-uif-icon="file-pdf" aria-hidden="true"></span>Export PDF</a>
            <?php if ($priv['settings']) { ?>
                <form method="post" action="<?php echo $radAdminUrl; ?>/telemetry/view" class="rad-d-inline">
                    <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($this->runData['request']->csrf_token); ?>">
                    <input type="hidden" name="telemetry_ingest_logs" value="1">
                    <input type="hidden" name="ingest_date" value="">
                    <button type="submit" class="uif-btn uif-btn-outline-neutral uif-btn-sm" <?php echo $enabled ? '' : 'disabled'; ?>><span class="rad-me-1" data-uif-icon="cloud-download" aria-hidden="true"></span>Ingest from Logs (today)</button>
                </form>
            <?php } ?>
        </div>
    </div>
</div>

<div class="uif-form-grid-12 rad-grid rad-g-3 uif-mb-4">
    <div class="rad-col-md-4">
        <div class="uif-card uif-shadow-sm rad-h-full">
            <div class="uif-card-body">
                <div class="uif-text-muted uif-text-sm">Last Activity Ingest</div>
                <div class="rad-fw-semibold"><?php echo $activityLastRun !== '' ? htmlspecialchars($activityLastRun) : '—'; ?></div>
                <?php if (!empty($activityLastRange['start']) || !empty($activityLastRange['end'])) { ?>
                    <div class="uif-text-sm uif-text-muted">
                        Range: <?php echo htmlspecialchars(($activityLastRange['start'] ?? '') . ' → ' . ($activityLastRange['end'] ?? '')); ?>
                    </div>
                <?php } ?>
                <div class="uif-text-sm uif-text-muted uif-mt-2">
                    Manage queue runs from <a href="<?php echo $radAdminUrl; ?>/queue/overview">Queue Overview</a>.
                </div>
            </div>
        </div>
    </div>
</div>

<?php
?>
<script>
document.addEventListener('DOMContentLoaded', function() {
    const metricsUrl = <?php echo json_encode($radAdminUrl . '/telemetry/metrics'); ?>;
    const charts = {};
    const downloadButtons = Array.from(document.querySelectorAll('[data-telemetry-download]'));
    downloadButtons.forEach(btn => btn.disabled = true);

    const colors = {
        red: '#e74c3c',
        orange: '#f39c12',
        green: '#2ecc71',
        blue: '#0d6efd',
        gray: '#95a5a6'
    };

    fetch(metricsUrl, { headers: { 'Accept': 'application/json' } })
        .then(resp => resp.ok ? resp.json() : Promise.reject(new Error('Metrics load failed')))
        .then(renderCharts)
        .catch(err => console.error('Telemetry metrics error', err));

    function renderCharts(data) {
        charts.severity = window.RadAdminCharts.render(document.getElementById('telemetry-chart-severity'), {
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

        const compLabels = Object.keys(data.components || {});
        const compCounts = Object.values(data.components || {});
        charts.components = window.RadAdminCharts.render(document.getElementById('telemetry-chart-components'), {
            type: 'bar',
            data: {
                labels: compLabels,
                datasets: [{
                    label: 'Events',
                    data: compCounts,
                    backgroundColor: colors.blue,
                }]
            },
            options: {plugins: {legend: {display: false}}, scales: {x: {ticks: {autoSkip: false}}}}
        });

        charts.events = window.RadAdminCharts.render(document.getElementById('telemetry-chart-events'), {
            type: 'bar',
            data: {
                labels: ['Events'],
                datasets: [{
                    label: 'Count',
                    data: [data.events || 0],
                    backgroundColor: colors.green,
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
        link.download = 'telemetry-' + key + '.png';
        document.body.appendChild(link);
        link.click();
        document.body.removeChild(link);
        const newWin = window.open(dataUrl, '_blank');
        if (newWin) { newWin.opener = null; }
    };

    document.querySelectorAll('[data-telemetry-download]').forEach(btn => {
        btn.addEventListener('click', (e) => {
            e.preventDefault();
            e.stopPropagation();
            const key = btn.getAttribute('data-telemetry-download');
            triggerDownload(key);
        });
    });
});
</script>

<div class="uif-card rad-border-0 uif-shadow-sm uif-mb-4">
    <div class="rad-card-header uif-bg-elevated">
        <h3 class="rad-h6 rad-mb-0">Visualizations</h3>
        <p class="uif-text-muted uif-text-sm rad-mb-0">Severity mix, component spread, and total events.</p>
    </div>
    <div class="uif-card-body">
        <div class="uif-form-grid-12 rad-grid rad-g-3">
            <?php
            $charts = [
                ['id' => 'severity', 'title' => 'Severity'],
                ['id' => 'components', 'title' => 'Components'],
                ['id' => 'events', 'title' => 'Event Volume'],
            ];
            foreach ($charts as $chart) { ?>
            <div class="uif-col-12 rad-col-md-4">
                <div class="uif-border uif-rounded uif-p-3 rad-h-full">
                    <div class="uif-flex uif-justify-between uif-items-center uif-mb-2">
                        <span class="rad-fw-semibold uif-text-sm"><?php echo htmlspecialchars($chart['title']); ?></span>
                        <button type="button" class="uif-btn uif-btn-outline-neutral uif-btn-sm" data-telemetry-download="<?php echo htmlspecialchars($chart['id']); ?>">
                            <span data-uif-icon="download" aria-hidden="true"></span>
                        </button>
                    </div>
                    <canvas id="telemetry-chart-<?php echo htmlspecialchars($chart['id']); ?>" height="180"></canvas>
                </div>
            </div>
            <?php } ?>
        </div>
    </div>
</div>

<div class="uif-form-grid-12 rad-grid rad-g-3 uif-mb-4">
    <?php
    $statCards = [
        ['label' => 'Events', 'value' => $summary['events'] ?? 0, 'icon' => 'activity', 'tone' => 'primary'],
        ['label' => 'High', 'value' => $summary['high'] ?? 0, 'icon' => 'error', 'tone' => 'danger'],
        ['label' => 'Medium', 'value' => $summary['medium'] ?? 0, 'icon' => 'warning', 'tone' => 'warning'],
        ['label' => 'Low', 'value' => $summary['low'] ?? 0, 'icon' => 'circle-alert', 'tone' => 'secondary'],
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

<div class="uif-card rad-border-0 uif-shadow-sm uif-mb-4">
    <div class="rad-card-header uif-bg-elevated">
        <h3 class="rad-h6 rad-mb-0">Settings</h3>
    </div>
    <div class="uif-card-body">
        <?php if ($priv['settings']) { ?>
            <form method="post" action="<?php echo $radAdminUrl; ?>/telemetry/view">
                <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($this->runData['request']->csrf_token); ?>">
                <input type="hidden" name="telemetry_config_save" value="1">
                <div class="uif-form-grid-12 rad-grid rad-g-3">
                    <div class="rad-col-md-2">
                        <div class="rad-form-check uif-mt-4 rad-pt-2">
                            <input class="rad-form-check-input" type="checkbox" name="enabled" id="telemetry-enabled" value="Y" <?php echo ($config['enabled'] ?? 'Y') === 'Y' ? 'checked' : ''; ?>>
                            <label class="rad-form-check-label" for="telemetry-enabled">Enabled</label>
                        </div>
                    </div>
                    <div class="rad-col-md-3">
                        <label for="telemetry-view-sampling_rate" class="uif-label">Sampling Rate (%)</label>
                        <input id="telemetry-view-sampling_rate" type="number" name="sampling_rate" class="uif-input" value="<?php echo htmlspecialchars($config['sampling_rate'] ?? 100); ?>" min="0" max="100">
                    </div>
                    <div class="rad-col-md-3">
                        <label for="telemetry-view-retention_days" class="uif-label">Retention (days)</label>
                        <input id="telemetry-view-retention_days" type="number" name="retention_days" class="uif-input" value="<?php echo htmlspecialchars($config['retention_days'] ?? 30); ?>" min="1" max="365">
                    </div>
                    <div class="rad-col-md-4">
                        <label class="uif-label">Collectors</label>
                        <div class="rad-form-check">
                            <input class="rad-form-check-input" type="checkbox" name="collect_requests" id="collect-requests" value="Y" <?php echo ($config['collect_requests'] ?? 'Y') === 'Y' ? 'checked' : ''; ?>>
                            <label class="rad-form-check-label" for="collect-requests">Requests</label>
                        </div>
                        <div class="rad-form-check">
                            <input class="rad-form-check-input" type="checkbox" name="collect_errors" id="collect-errors" value="Y" <?php echo ($config['collect_errors'] ?? 'Y') === 'Y' ? 'checked' : ''; ?>>
                            <label class="rad-form-check-label" for="collect-errors">Errors</label>
                        </div>
                        <div class="rad-form-check">
                            <input class="rad-form-check-input" type="checkbox" name="collect_jobs" id="collect-jobs" value="Y" <?php echo ($config['collect_jobs'] ?? 'Y') === 'Y' ? 'checked' : ''; ?>>
                            <label class="rad-form-check-label" for="collect-jobs">Jobs</label>
                        </div>
                    </div>
                    <div class="uif-col-12 uif-text-right">
                        <button class="uif-btn rad-btn-primary" type="submit">Save Settings</button>
                    </div>
                </div>
            </form>
        <?php } else { ?>
            <div class="uif-alert rad-alert-light uif-border rad-mb-0">Settings are restricted to privileged users.</div>
        <?php } ?>
    </div>
</div>

<div class="uif-card rad-border-0 uif-shadow-sm uif-mb-4">
    <div class="rad-card-header uif-bg-elevated uif-flex uif-justify-between uif-items-center">
        <div>
            <h3 class="rad-h6 rad-mb-0">API Tokens</h3>
            <p class="uif-text-muted uif-text-sm rad-mb-0">Generate scoped tokens to access telemetry via system APIs.</p>
        </div>
    </div>
    <div class="uif-card-body">
        <?php if ($priv['manage_tokens']) { ?>
            <form method="post" action="<?php echo $radAdminUrl; ?>/telemetry/view" class="uif-form-grid-12 rad-grid rad-g-2 uif-items-end uif-mb-3">
                <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($this->runData['request']->csrf_token); ?>">
                <input type="hidden" name="telemetry_token_create" value="1">
                <div class="rad-col-md-4">
                    <label class="uif-label">Scopes</label>
                    <div class="rad-form-check">
                        <input class="rad-form-check-input" type="checkbox" name="scopes[]" value="events" id="scope-events" checked>
                        <label class="rad-form-check-label" for="scope-events">Events</label>
                    </div>
                    <div class="rad-form-check">
                        <input class="rad-form-check-input" type="checkbox" name="scopes[]" value="rollups" id="scope-rollups">
                        <label class="rad-form-check-label" for="scope-rollups">Rollups</label>
                    </div>
                    <div class="rad-form-check">
                        <input class="rad-form-check-input" type="checkbox" name="scopes[]" value="stats" id="scope-stats">
                        <label class="rad-form-check-label" for="scope-stats">Stats</label>
                    </div>
                </div>
                <div class="rad-col-md-3">
                    <label for="telemetry-view-expires_at" class="uif-label">Expires At (optional)</label>
                    <input id="telemetry-view-expires_at" type="datetime-local" name="expires_at" class="uif-input">
                </div>
                <div class="rad-col-md-3 uif-text-right">
                    <button type="submit" class="uif-btn uif-btn-outline-primary uif-btn-sm">Create Token</button>
                </div>
            </form>
        <?php } else { ?>
            <div class="uif-alert rad-alert-light uif-border">Token management is restricted to system administrators.</div>
        <?php } ?>

        <?php if (empty($tokens)) { ?>
            <p class="uif-text-muted rad-mb-0">No telemetry tokens created yet.</p>
        <?php } else { ?>
            <div class="uif-table-scroll">
                <table class="uif-table rad-table-sm rad-align-middle">
                    <thead class="uif-text-sm uif-text-muted">
                        <tr>
                            <th>UID</th>
                            <th>Scopes</th>
                            <th>Status</th>
                            <th>Expires</th>
                            <th>Last Used</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($tokens as $token) { ?>
                        <tr>
                            <td class="text-monospace uif-text-sm"><?php echo htmlspecialchars($token['uid'] ?? ''); ?></td>
                            <td class="uif-text-sm"><?php echo htmlspecialchars($token['scopes'] ?? ''); ?></td>
                            <td><span class="uif-badge rad-bg-<?php echo ($token['status'] ?? '') === 'active' ? 'success' : 'secondary'; ?>"><?php echo htmlspecialchars($token['status'] ?? ''); ?></span></td>
                            <td class="uif-text-muted uif-text-sm"><?php echo htmlspecialchars($token['expires_at'] ?? ''); ?></td>
                            <td class="uif-text-muted uif-text-sm"><?php echo htmlspecialchars($token['last_used_at'] ?? ''); ?></td>
                            <td class="uif-text-right">
                                <?php if ($priv['manage_tokens']) { ?>
                                    <a class="uif-btn uif-btn-outline-danger uif-btn-sm" href="<?php echo $radAdminUrl; ?>/telemetry/revoke/<?php echo (int)($token['id'] ?? 0); ?>" onclick="return confirm('Revoke this token?');">Revoke</a>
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

<div class="uif-card rad-border-0 uif-shadow-sm">
    <div class="rad-card-header uif-bg-elevated">
        <h3 class="rad-h6 rad-mb-0">Recent Events</h3>
    </div>
    <div class="uif-card-body">
        <?php if (empty($events)) { ?>
            <p class="uif-text-muted rad-mb-0">No telemetry events recorded yet.</p>
        <?php } else { ?>
            <div class="uif-flex uif-justify-between uif-items-center uif-mb-2">
                <div class="uif-text-muted uif-text-sm">Showing up to 100 recent events</div>
                <a class="uif-btn uif-btn-outline-neutral uif-btn-sm" href="<?php echo $radAdminUrl; ?>/telemetry/list">View all events</a>
            </div>
            <div class="uif-table-scroll">
                <table class="uif-table rad-table-sm rad-align-middle">
                    <thead class="uif-text-sm uif-text-muted">
                        <tr>
                            <th>Time</th>
                            <th>Component</th>
                            <th>Severity</th>
                            <th>Message</th>
                            <th>Duration (ms)</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($events as $event) { ?>
                        <tr>
                            <td class="uif-text-muted uif-text-sm"><?php echo htmlspecialchars($event['created_at'] ?? ''); ?></td>
                            <td class="text-monospace uif-text-sm"><?php echo htmlspecialchars(($event['component_type'] ?? '') . ':' . ($event['component_ref'] ?? '')); ?></td>
                            <td>
                                <?php $sev = strtolower($event['severity'] ?? ''); ?>
                                <span class="uif-badge rad-bg-<?php echo $sev === 'high' ? 'danger' : ($sev === 'medium' ? 'warning' : 'secondary'); ?>">
                                    <?php echo htmlspecialchars(ucfirst($event['severity'] ?? '')); ?>
                                </span>
                            </td>
                            <td class="uif-text-sm"><?php echo htmlspecialchars($event['message'] ?? ''); ?></td>
                            <td class="uif-text-muted uif-text-sm"><?php echo htmlspecialchars($event['duration_ms'] ?? ''); ?></td>
                        </tr>
                        <?php } ?>
                    </tbody>
                </table>
            </div>
        <?php } ?>
    </div>
</div>
