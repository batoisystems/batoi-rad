<?php
$command = $this->runData['data']['cron_command'] ?? null;
$scheduler = $this->runData['data']['scheduler'] ?? [];
$radAdminUrl = $this->runData['route']['rad_admin_url'];
?>

<div class="uif-card uif-shadow-sm uif-mb-4">
    <div class="uif-card-body">
        <div class="uif-flex uif-flex-wrap uif-justify-between uif-items-center uif-gap-3">
            <h2 class="rad-h5 uif-mb-0">Master scheduler</h2>
            <div class="uif-flex uif-gap-2">
                <a href="<?php echo $radAdminUrl; ?>/queue/overview" class="uif-btn uif-btn-outline-neutral uif-btn-sm">Overview</a>
                <a href="<?php echo $radAdminUrl; ?>/queue/jobs" class="uif-btn uif-btn-outline-neutral uif-btn-sm">Jobs</a>
            </div>
        </div>
        <p class="uif-text-muted">Install this crontab line once per RAD installation. Each job keeps its own schedule in Queue Jobs.</p>
        <?php if ($command !== null): ?>
            <label for="rad-queue-crontab" class="uif-label">Crontab line</label>
            <div class="uif-flex uif-flex-wrap uif-items-start uif-gap-2">
                <textarea id="rad-queue-crontab" class="uif-input rad-flex-grow-1" rows="2" readonly spellcheck="false"><?php echo htmlspecialchars($command); ?></textarea>
                <button id="rad-queue-crontab-copy" type="button" class="uif-btn uif-btn-outline-primary" hidden>Copy command</button>
            </div>
            <div id="rad-queue-copy-status" class="uif-text-sm" role="status"></div>
        <?php else: ?>
            <p class="uif-alert uif-alert-warning">A compatible PHP CLI or private scheduler path could not be verified. Set <code>RAD_QUEUE_PHP_BINARY</code> to an absolute PHP CLI path or ask the host administrator to verify the installation.</p>
        <?php endif; ?>
        <h3 class="rad-h6 uif-mt-4">Cutover</h3>
        <ol>
            <li>Save the old cron entries and review the job schedules in RAD Admin.</li>
            <li>Disable every old queue and dashboard trigger, then wait for any running jobs to finish.</li>
            <li>Run the verified PHP and script from the crontab line with <code>--dry-run</code> to review due jobs. Run it again with <code>--activate</code>, then install the crontab line above.</li>
            <li>Check the scheduler heartbeat and execution history in Queue Overview.</li>
        </ol>
        <p class="uif-mb-0">Current mode <strong><?php echo empty($scheduler['enabled']) ? 'Legacy' : 'Master'; ?></strong></p>
    </div>
</div>

<script>
(() => {
    const button = document.getElementById('rad-queue-crontab-copy');
    if (!button) return;
    const field = document.getElementById('rad-queue-crontab');
    const status = document.getElementById('rad-queue-copy-status');
    button.hidden = false;
    button.addEventListener('click', async () => {
        try {
            await navigator.clipboard.writeText(field.value);
            status.textContent = 'Command copied.';
        } catch {
            field.focus();
            field.select();
            status.textContent = 'Command selected. Use your device’s copy shortcut.';
        }
    });
})();
</script>
