<?php
$queues = $this->runData['data']['queues'] ?? [];
$radAdminUrl = $this->runData['route']['rad_admin_url'];
$jobRoot = $this->runData['data']['job_root'] ?? '';
?>

<div class="uif-card rad-border-0 uif-shadow-sm uif-mb-4">
    <div class="uif-card-body uif-flex uif-flex-wrap uif-justify-between uif-items-center uif-gap-3">
        <div>
            <h2 class="rad-h5 uif-mb-1">Queue Jobs</h2>
            <p class="uif-text-muted rad-mb-0">Review scheduled jobs and trigger runs on demand.</p>
        </div>
        <div class="uif-flex uif-flex-wrap uif-gap-2">
            <a href="<?php echo $radAdminUrl; ?>/queue/add" class="uif-btn rad-btn-primary uif-btn-sm">
                <span class="rad-me-1" data-uif-icon="plus" aria-hidden="true"></span>Create Job
            </a>
            <a href="<?php echo $radAdminUrl; ?>/queue/overview" class="uif-btn uif-btn-outline-neutral uif-btn-sm">Overview</a>
            <a href="<?php echo $radAdminUrl; ?>/queue/history" class="uif-btn uif-btn-outline-neutral uif-btn-sm">History</a>
        </div>
    </div>
</div>

<div class="uif-alert rad-alert-light uif-border uif-flex uif-flex-wrap uif-justify-between uif-items-center uif-gap-3 uif-mb-4">
    <div>
        <div class="rad-fw-semibold">Job scripts</div>
        <div class="uif-text-sm uif-text-muted">Stored in <code><?php echo htmlspecialchars($jobRoot ?: 'rad/data/queue/jobs'); ?></code></div>
    </div>
    <a href="<?php echo $radAdminUrl; ?>/queue/cron" class="uif-btn uif-btn-outline-neutral uif-btn-sm">
        <span class="rad-me-1" data-uif-icon="terminal" aria-hidden="true"></span>Cron Setup
    </a>
</div>

<div class="uif-card uif-shadow-sm">
    <div class="uif-table-scroll">
        <table class="uif-table rad-table-hover rad-align-middle rad-mb-0">
            <thead class="rad-table-head">
                <tr>
                    <th>Job</th>
                    <th>Frequency</th>
                    <th>Last run</th>
                    <th>Next run</th>
                    <th>Status</th>
                    <th>Script</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($queues)) { ?>
                    <tr>
                        <td colspan="7" class="uif-text-muted">No queue jobs found.</td>
                    </tr>
                <?php } ?>
                <?php foreach ($queues as $queue): ?>
                    <?php $status = strtolower($queue['s_queue_status'] ?? ''); ?>
                    <tr>
                        <td>
                            <div class="rad-fw-semibold"><?php echo htmlspecialchars($queue['s_queue_title'] ?? 'Job'); ?></div>
                            <div class="uif-text-muted uif-text-sm text-monospace"><?php echo htmlspecialchars($queue['s_queue_script_name'] ?? ''); ?></div>
                            <?php if (!empty($queue['is_builtin'])) { ?>
                                <span class="uif-badge rad-text-bg-info uif-mt-1">Built-in</span>
                            <?php } ?>
                        </td>
                        <td><?php echo htmlspecialchars($queue['s_execution_frequency'] ?? ''); ?></td>
                        <td class="uif-text-muted uif-text-sm"><?php echo htmlspecialchars($queue['s_last_executed'] ?? ''); ?></td>
                        <td class="uif-text-muted uif-text-sm"><?php echo htmlspecialchars($queue['s_next_execution'] ?? ''); ?></td>
                        <td>
                            <span class="uif-badge <?php echo $status === 'failure' ? 'rad-text-bg-danger' : ($status === 'success' ? 'rad-text-bg-success' : 'rad-text-bg-secondary'); ?>">
                                <?php echo htmlspecialchars($queue['s_queue_status'] ?? '—'); ?>
                            </span>
                        </td>
                        <td>
                            <?php if (!empty($queue['script_exists'])) { ?>
                                <span class="uif-badge rad-text-bg-success"><?php echo !empty($queue['is_builtin']) ? 'System' : 'Ready'; ?></span>
                            <?php } else { ?>
                                <?php if (!empty($queue['is_builtin'])) { ?>
                                    <span class="uif-badge rad-text-bg-info">System</span>
                                <?php } else { ?>
                                    <span class="uif-badge rad-text-bg-warning">Missing</span>
                                <?php } ?>
                            <?php } ?>
                            <div class="uif-text-sm uif-text-muted">
                                <?php if (!empty($queue['is_builtin'])) { ?>
                                    Managed in core
                                <?php } else { ?>
                                    <?php echo (int)($queue['version_count'] ?? 0); ?> versions
                                <?php } ?>
                            </div>
                        </td>
                        <td class="uif-text-right">
                            <?php if (!empty($queue['s_queue_script_name'])) { ?>
                                <?php if (!empty($queue['is_builtin'])) { ?>
                                    <a href="<?php echo $radAdminUrl; ?>/queue/viewone/<?php echo urlencode($queue['s_queue_script_name'] ?? ''); ?>" class="uif-btn uif-btn-sm uif-btn-outline-neutral">
                                        View
                                    </a>
                                <?php } else { ?>
                                    <a href="<?php echo $radAdminUrl; ?>/queue/edit/<?php echo urlencode($queue['s_queue_script_name'] ?? ''); ?>" class="uif-btn uif-btn-sm uif-btn-outline-neutral">
                                        Edit
                                    </a>
                                <?php } ?>
                            <?php } ?>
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
