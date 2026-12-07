<?php
$cron = $this->runData['data']['cron'] ?? [];
$cronJobs = $this->runData['data']['cron_jobs'] ?? [];
$radAdminUrl = $this->runData['route']['rad_admin_url'];
?>

<div class="uif-card rad-border-0 uif-shadow-sm uif-mb-4">
    <div class="uif-card-body uif-flex uif-flex-wrap uif-justify-between uif-items-center uif-gap-3">
        <div>
            <h2 class="rad-h5 uif-mb-1">Cron Setup</h2>
            <p class="uif-text-muted rad-mb-0">Run the queue from the server scheduler.</p>
        </div>
        <div class="uif-flex uif-flex-wrap uif-gap-2">
            <a href="<?php echo $radAdminUrl; ?>/queue/overview" class="uif-btn uif-btn-outline-neutral uif-btn-sm">Overview</a>
            <a href="<?php echo $radAdminUrl; ?>/queue/history" class="uif-btn uif-btn-outline-neutral uif-btn-sm">History</a>
        </div>
    </div>
</div>

<div class="uif-card uif-shadow-sm uif-mb-4">
    <div class="uif-card-body">
        <h3 class="rad-h6">Recommended cron commands</h3>
        <p class="uif-text-muted uif-text-sm">Set the frequency in the server scheduler.</p>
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
    </div>
</div>

<div class="uif-card uif-shadow-sm uif-mb-4">
    <div class="uif-card-body">
        <div class="uif-flex uif-flex-wrap uif-justify-between uif-items-center uif-gap-2 uif-mb-3">
            <div>
                <h3 class="rad-h6 uif-mb-1">Per-job cron commands</h3>
                <p class="uif-text-muted uif-text-sm rad-mb-0">Use these when you want different schedules per job.</p>
            </div>
        </div>
        <?php if (empty($cronJobs)) { ?>
            <div class="uif-text-muted uif-text-sm">No queue jobs found.</div>
        <?php } else { ?>
            <div class="uif-table-scroll">
                <table class="uif-table rad-table-sm rad-align-middle">
                    <thead>
                        <tr class="uif-text-muted uif-text-sm">
                            <th>Job</th>
                            <th>Frequency</th>
                            <th>Recommended cron</th>
                            <th>Command</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($cronJobs as $index => $job): ?>
                            <tr>
                                <td>
                                    <div class="rad-fw-semibold"><?php echo htmlspecialchars($job['title'] ?? $job['script']); ?></div>
                                    <div class="uif-text-muted uif-text-sm text-monospace"><?php echo htmlspecialchars($job['script']); ?></div>
                                    <?php if (!empty($job['is_builtin'])): ?>
                                        <span class="uif-badge rad-text-bg-secondary">System</span>
                                    <?php endif; ?>
                                </td>
                                <td class="uif-text-muted uif-text-sm"><?php echo htmlspecialchars($job['frequency'] ?? ''); ?></td>
                                <td class="uif-text-muted uif-text-sm text-monospace"><?php echo htmlspecialchars($job['cron'] ?? ''); ?></td>
                                <td>
                                    <?php $codeId = 'cron-job-' . $index; ?>
                                    <div class="uif-flex uif-flex-wrap uif-items-start uif-gap-2">
                                        <pre class="uif-bg-surface uif-border uif-rounded uif-p-2 uif-text-sm rad-mb-0 rad-flex-grow-1"><code id="<?php echo $codeId; ?>"><?php echo htmlspecialchars($job['run'] ?? ''); ?></code></pre>
                                        <button type="button" class="uif-btn uif-btn-outline-neutral uif-btn-sm" data-copy="#<?php echo $codeId; ?>">Copy</button>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php } ?>
    </div>
</div>

<div class="uif-card uif-shadow-sm">
    <div class="uif-card-body">
        <h3 class="rad-h6">cPanel hints</h3>
        <ul class="uif-text-sm uif-text-muted rad-mb-0">
            <li>Use the PHP-less curl command shown above in “Add New Cron Job”.</li>
            <li>Set the schedule to match your queue frequency (e.g., */5 * * * *).</li>
            <li>Confirm the command hits the correct domain (same as base_url).</li>
        </ul>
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
