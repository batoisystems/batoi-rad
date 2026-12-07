<?php
$job = $this->runData['data']['job'] ?? [];
$code = $this->runData['data']['code'] ?? '';
$isBuiltin = !empty($this->runData['data']['is_builtin']);
$radAdminUrl = $this->runData['route']['rad_admin_url'];
$jobRoot = $this->runData['data']['job_root'] ?? '';
$scriptName = $job['s_queue_script_name'] ?? '';
?>

<div class="uif-card rad-border-0 uif-shadow-sm uif-mb-4">
    <div class="uif-card-body uif-flex uif-flex-wrap uif-justify-between uif-items-center uif-gap-3">
        <div>
            <h2 class="rad-h5 uif-mb-1">Queue Job — <?php echo htmlspecialchars($job['s_queue_title'] ?? $scriptName); ?></h2>
            <p class="uif-text-muted rad-mb-0"><?php echo $isBuiltin ? 'Built-in system job (read-only).' : 'Custom queue job.'; ?></p>
        </div>
        <div class="uif-flex uif-flex-wrap uif-gap-2">
            <a href="<?php echo $radAdminUrl; ?>/queue/jobs" class="uif-btn uif-btn-outline-neutral uif-btn-sm">Back to Jobs</a>
            <?php if (!empty($scriptName)) { ?>
                <form method="post" action="<?php echo $radAdminUrl; ?>/queue/run" class="rad-d-inline">
                    <input type="hidden" name="job" value="<?php echo htmlspecialchars($scriptName); ?>">
                    <button type="submit" class="uif-btn uif-btn-outline-primary uif-btn-sm">Run now</button>
                </form>
            <?php } ?>
        </div>
    </div>
</div>

<div class="uif-card uif-shadow-sm uif-mb-4">
    <div class="uif-card-body">
        <div class="uif-form-grid-12 rad-grid rad-g-3">
            <div class="rad-col-md-4">
                <div class="uif-text-muted uif-text-sm">Script name</div>
                <div class="rad-fw-semibold"><?php echo htmlspecialchars($scriptName); ?></div>
            </div>
            <div class="rad-col-md-4">
                <div class="uif-text-muted uif-text-sm">Frequency</div>
                <div class="rad-fw-semibold"><?php echo htmlspecialchars($job['s_execution_frequency'] ?? ''); ?></div>
            </div>
            <div class="rad-col-md-4">
                <div class="uif-text-muted uif-text-sm">Status</div>
                <div class="rad-fw-semibold"><?php echo htmlspecialchars($job['s_queue_status'] ?? '—'); ?></div>
            </div>
            <div class="rad-col-md-4">
                <div class="uif-text-muted uif-text-sm">Last executed</div>
                <div class="rad-fw-semibold"><?php echo htmlspecialchars($job['s_last_executed'] ?? ''); ?></div>
            </div>
            <div class="rad-col-md-4">
                <div class="uif-text-muted uif-text-sm">Next execution</div>
                <div class="rad-fw-semibold"><?php echo htmlspecialchars($job['s_next_execution'] ?? ''); ?></div>
            </div>
            <div class="rad-col-md-4">
                <div class="uif-text-muted uif-text-sm">Script location</div>
                <div class="rad-fw-semibold">
                    <?php if ($isBuiltin) { ?>
                        Managed in core
                    <?php } else { ?>
                        <?php
                        $base = $jobRoot ?: 'rad/data/queue/jobs';
                        echo htmlspecialchars($base . '/' . $scriptName . '.php');
                        ?>
                    <?php } ?>
                </div>
            </div>
        </div>
        <?php if ($isBuiltin) { ?>
            <div class="uif-alert uif-alert-info uif-mt-3 rad-mb-0">
                Built-in jobs are managed in core code and are not versioned here.
            </div>
        <?php } ?>
    </div>
</div>

<div class="uif-card uif-shadow-sm">
    <div class="rad-card-header uif-bg-elevated">
        <h3 class="rad-h6 rad-mb-0">Job code preview</h3>
    </div>
    <div class="uif-card-body">
        <pre class="uif-bg-surface uif-border uif-rounded uif-p-3 rad-mb-0"><code><?php echo htmlspecialchars($code); ?></code></pre>
    </div>
</div>
