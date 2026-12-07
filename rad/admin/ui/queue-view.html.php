<?php
$queues = $this->runData['data']['queues'] ?? [];
$history = $this->runData['data']['history'] ?? [];
$stats = $this->runData['data']['stats'] ?? [];
$cron = $this->runData['data']['cron'] ?? [];
$radAdminUrl = $this->runData['route']['rad_admin_url'];
$timezone = $this->runData['entity']['timezone'] ?? ($this->runData['config']['sys']['timezone_default'] ?? 'UTC');
$today = (new DateTime('now', new DateTimeZone($timezone)))->format('Y-m-d');
$date = $this->runData['data']['date'] ?? $today;
$dateOptions = $this->runData['data']['date_options'] ?? [$date];

$successRate = $stats['total'] ? round(($stats['success'] / $stats['total']) * 100) : 0;
$trend = $stats['trend'] ?? [];
$maxDuration = 0;
foreach ($trend as $point) {
    $maxDuration = max($maxDuration, (float)($point['duration'] ?? 0));
}
$maxDuration = $maxDuration ?: 1;
?>

<div class="uif-card rad-border-0 uif-shadow-sm uif-mb-4">
    <div class="uif-card-body uif-flex uif-flex-wrap uif-justify-between uif-items-center uif-gap-3">
        <div>
            <h2 class="rad-h5 uif-mb-1">Queue Overview</h2>
            <p class="uif-text-muted rad-mb-0">Monitor scheduled jobs, recent runs, and cron configuration.</p>
        </div>
        <div class="uif-flex uif-flex-wrap uif-gap-2">
            <a href="<?php echo $radAdminUrl; ?>/queue/jobs" class="uif-btn uif-btn-outline-primary uif-btn-sm">Jobs</a>
            <a href="<?php echo $radAdminUrl; ?>/queue/history" class="uif-btn uif-btn-outline-primary uif-btn-sm">History</a>
            <a href="<?php echo $radAdminUrl; ?>/queue/cron" class="uif-btn uif-btn-outline-primary uif-btn-sm">Cron Setup</a>
            <a href="<?php echo $radAdminUrl; ?>/governance/health" class="uif-btn uif-btn-outline-neutral uif-btn-sm">
                <span class="rad-me-1" data-uif-icon="heart-pulse" aria-hidden="true"></span>System Health
            </a>
        </div>
    </div>
</div>

<div class="uif-form-grid-12 rad-grid rad-g-3 uif-mb-4">
    <div class="rad-col-md-3">
        <div class="uif-card uif-shadow-sm rad-h-full">
            <div class="uif-card-body">
                <div class="uif-text-muted uif-text-sm">Total Jobs</div>
                <div class="rad-fs-3 rad-fw-semibold"><?php echo count($queues); ?></div>
                <div class="uif-text-sm uif-text-muted">Scheduled tasks</div>
            </div>
        </div>
    </div>
    <div class="rad-col-md-3">
        <div class="uif-card uif-shadow-sm rad-h-full">
            <div class="uif-card-body">
                <div class="uif-text-muted uif-text-sm">Last Run</div>
                <div class="rad-fw-semibold"><?php echo htmlspecialchars($stats['last_run'] ?? '—'); ?></div>
                <div class="uif-text-sm uif-text-muted">Latest queue execution</div>
            </div>
        </div>
    </div>
    <div class="rad-col-md-3">
        <div class="uif-card uif-shadow-sm rad-h-full">
            <div class="uif-card-body">
                <div class="uif-text-muted uif-text-sm">Success Rate</div>
                <div class="rad-fs-3 rad-fw-semibold"><?php echo (int)$successRate; ?>%</div>
                <div class="uif-text-sm uif-text-muted"><?php echo (int)($stats['success'] ?? 0); ?> success · <?php echo (int)($stats['failure'] ?? 0); ?> failure</div>
            </div>
        </div>
    </div>
    <div class="rad-col-md-3">
        <div class="uif-card uif-shadow-sm rad-h-full">
            <div class="uif-card-body">
                <div class="uif-text-muted uif-text-sm">Avg Duration</div>
                <div class="rad-fs-3 rad-fw-semibold"><?php echo $stats['avg_duration'] !== null ? htmlspecialchars((string)$stats['avg_duration']) . 's' : '—'; ?></div>
                <div class="uif-text-sm uif-text-muted">Latest runs (<?php echo (int)($stats['total'] ?? 0); ?>)</div>
            </div>
        </div>
    </div>
</div>

<div class="uif-form-grid-12 rad-grid rad-g-4">
    <div class="rad-col-xl-7">
        <div class="uif-card uif-shadow-sm uif-mb-4">
            <div class="rad-card-header uif-bg-elevated uif-flex uif-justify-between uif-items-center">
                <h3 class="rad-h6 rad-mb-0">Scheduled Jobs</h3>
                <a class="uif-text-sm rad-text-decoration-none" href="<?php echo $radAdminUrl; ?>/queue/jobs">Manage jobs</a>
            </div>
            <div class="uif-table-scroll">
                <table class="uif-table rad-table-hover rad-align-middle rad-mb-0">
                    <thead class="rad-table-head">
                        <tr>
                            <th>Job</th>
                            <th>Frequency</th>
                            <th>Next run</th>
                            <th>Status</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($queues)) { ?>
                            <tr>
                                <td colspan="5" class="uif-text-muted">No queue jobs found.</td>
                            </tr>
                        <?php } ?>
                        <?php foreach ($queues as $queue): ?>
                            <?php $status = strtolower($queue['s_queue_status'] ?? ''); ?>
                            <tr>
                                <td>
                                    <div class="rad-fw-semibold"><?php echo htmlspecialchars($queue['s_queue_title'] ?? 'Job'); ?></div>
                                    <div class="uif-text-muted uif-text-sm text-monospace"><?php echo htmlspecialchars($queue['s_queue_script_name'] ?? ''); ?></div>
                                </td>
                                <td><?php echo htmlspecialchars($queue['s_execution_frequency'] ?? ''); ?></td>
                                <td class="uif-text-muted uif-text-sm"><?php echo htmlspecialchars($queue['s_next_execution'] ?? ''); ?></td>
                                <td>
                                    <span class="uif-badge <?php echo $status === 'failure' ? 'rad-text-bg-danger' : ($status === 'success' ? 'rad-text-bg-success' : 'rad-text-bg-secondary'); ?>">
                                        <?php echo htmlspecialchars($queue['s_queue_status'] ?? '—'); ?>
                                    </span>
                                </td>
                                <td class="uif-text-right">
                                    <form method="post" action="<?php echo $radAdminUrl; ?>/queue/run" class="rad-d-inline">
                                        <input type="hidden" name="job" value="<?php echo htmlspecialchars($queue['s_queue_script_name'] ?? ''); ?>">
                                        <button type="submit" class="uif-btn uif-btn-sm uif-btn-outline-primary">Run now</button>
                                    </form>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>

        <div class="uif-card uif-shadow-sm">
            <div class="rad-card-header uif-bg-elevated">
                <h3 class="rad-h6 rad-mb-0">Cron Setup</h3>
            </div>
            <div class="uif-card-body">
                <p class="uif-text-muted uif-text-sm">Run the queue from the server scheduler.</p>
                <div class="uif-mb-3">
                    <div class="uif-text-sm uif-text-muted uif-mb-1">Run all due jobs</div>
                    <div class="uif-flex uif-flex-wrap uif-items-start uif-gap-2">
                        <pre class="uif-bg-surface uif-border uif-rounded uif-p-2 uif-text-sm rad-mb-0 rad-flex-grow-1"><code id="cron-all"><?php echo htmlspecialchars($cron['run_all'] ?? ''); ?></code></pre>
                        <button type="button" class="uif-btn uif-btn-outline-neutral uif-btn-sm" data-copy="#cron-all">Copy</button>
                    </div>
                </div>
                <div class="uif-mb-3">
                    <div class="uif-text-sm uif-text-muted uif-mb-1">Run activity ingest only</div>
                    <div class="uif-flex uif-flex-wrap uif-items-start uif-gap-2">
                        <pre class="uif-bg-surface uif-border uif-rounded uif-p-2 uif-text-sm rad-mb-0 rad-flex-grow-1"><code id="cron-activity"><?php echo htmlspecialchars($cron['run_activity'] ?? ''); ?></code></pre>
                        <button type="button" class="uif-btn uif-btn-outline-neutral uif-btn-sm" data-copy="#cron-activity">Copy</button>
                    </div>
                </div>
                <div class="uif-mt-3 uif-text-sm uif-text-muted">
                    Need step-by-step help? <a href="<?php echo $radAdminUrl; ?>/queue/cron">Open Cron Setup guide</a>.
                </div>
            </div>
        </div>
    </div>

    <div class="rad-col-xl-5">
        <div class="uif-card uif-shadow-sm uif-mb-4">
            <div class="rad-card-header uif-bg-elevated uif-flex uif-justify-between uif-items-center">
                <h3 class="rad-h6 rad-mb-0">Recent Runs</h3>
                <form method="get" action="<?php echo $radAdminUrl; ?>/queue/view" class="uif-flex uif-items-center uif-gap-2">
                    <select class="uif-input rad-form-select-sm" name="date" onchange="this.form.submit()">
                        <?php foreach ($dateOptions as $opt): ?>
                            <option value="<?php echo htmlspecialchars($opt); ?>" <?php echo $opt === $date ? 'selected' : ''; ?>><?php echo htmlspecialchars($opt); ?></option>
                        <?php endforeach; ?>
                    </select>
                </form>
            </div>
            <div class="uif-card-body">
                <?php if (empty($history)) { ?>
                    <div class="uif-text-muted">No queue activity logged for this date.</div>
                <?php } else { ?>
                    <div class="rad-vstack uif-gap-3">
                        <?php foreach (array_slice($history, 0, 8) as $entry): ?>
                            <?php $ctx = $entry['context'] ?? []; ?>
                            <div class="uif-border uif-rounded uif-p-2">
                                <div class="uif-text-sm uif-text-muted"><?php echo htmlspecialchars($entry['timestamp'] ?? ''); ?></div>
                                <div class="rad-fw-semibold"><?php echo htmlspecialchars($ctx['job'] ?? $entry['message'] ?? 'Queue run'); ?></div>
                                <div class="uif-text-muted uif-text-sm">
                                    Status: <?php echo htmlspecialchars($ctx['status'] ?? ''); ?>
                                    <?php if (!empty($ctx['duration'])): ?> · <?php echo htmlspecialchars($ctx['duration']); ?>s<?php endif; ?>
                                </div>
                                <?php if (!empty($ctx['error'])): ?>
                                    <div class="uif-text-danger uif-text-sm uif-mt-1"><?php echo htmlspecialchars($ctx['error']); ?></div>
                                <?php endif; ?>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php } ?>
            </div>
        </div>

        <div class="uif-card uif-shadow-sm">
            <div class="rad-card-header uif-bg-elevated">
                <h3 class="rad-h6 rad-mb-0">Run Trend</h3>
            </div>
            <div class="uif-card-body">
                <?php if (empty($trend)) { ?>
                    <div class="uif-text-muted">No run data yet.</div>
                <?php } else { ?>
                    <div class="uif-flex uif-items-end uif-gap-2" style="height:120px;">
                        <?php foreach ($trend as $point): ?>
                            <?php
                            $height = max(12, (int)round(($point['duration'] / $maxDuration) * 100));
                            $color = ($point['status'] === 'failure') ? 'rad-bg-danger' : 'rad-bg-success';
                            ?>
                            <div class="rad-flex-grow-1">
                                <div class="<?php echo $color; ?> uif-rounded" style="height: <?php echo $height; ?>px;"></div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                    <div class="uif-flex uif-justify-between uif-text-muted uif-text-sm uif-mt-2">
                        <span>Last <?php echo count($trend); ?> runs</span>
                        <span>Max <?php echo htmlspecialchars((string)$maxDuration); ?>s</span>
                    </div>
                <?php } ?>
            </div>
        </div>
    </div>
</div>

<script>
(() => {
    const toast = document.createElement('div');
    toast.className = 'rad-copy-toast';
    toast.setAttribute('role', 'status');
    toast.setAttribute('aria-live', 'polite');
    document.body.appendChild(toast);

    const showToast = (message, isError = false) => {
        toast.textContent = message;
        toast.classList.toggle('is-error', isError);
        toast.classList.add('show');
        clearTimeout(showToast.timer);
        showToast.timer = setTimeout(() => {
            toast.classList.remove('show');
        }, 1800);
    };

    const buttons = document.querySelectorAll('[data-copy]');
    if (!buttons.length) return;
    buttons.forEach((btn) => {
        btn.addEventListener('click', async () => {
            const target = document.querySelector(btn.getAttribute('data-copy'));
            if (!target) return;
            const text = target.textContent || '';
            try {
                await navigator.clipboard.writeText(text.trim());
                showToast('Copied to clipboard');
            } catch (err) {
                showToast('Copy failed', true);
            }
        });
    });
})();
</script>

<style>
.rad-copy-toast {
    position: fixed;
    right: 20px;
    bottom: 20px;
    background: #111827;
    color: #fff;
    padding: 10px 14px;
    border-radius: 8px;
    font-size: 0.85rem;
    box-shadow: 0 8px 20px rgba(15, 23, 42, 0.2);
    opacity: 0;
    transform: translateY(6px);
    transition: opacity 0.2s ease, transform 0.2s ease;
    z-index: 1080;
}
.rad-copy-toast.is-error {
    background: #b42318;
}
.rad-copy-toast.show {
    opacity: 1;
    transform: translateY(0);
}
</style>
