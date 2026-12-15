<?php
$queues = $this->runData['data']['queues'] ?? [];
$radAdminUrl = $this->runData['route']['rad_admin_url'];
$canSchedule = $this->runData['data']['can_schedule'] ?? false;
$canRun = $this->runData['data']['can_run'] ?? false;
$canEditCode = $this->runData['data']['can_edit_code'] ?? false;
$jobRoot = $this->runData['data']['job_root'] ?? '';
?>

<div class="uif-card rad-border-0 uif-shadow-sm uif-mb-4">
    <div class="uif-card-body uif-flex uif-flex-wrap uif-justify-between uif-items-center uif-gap-3">
        <div>
            <h2 class="rad-h5 uif-mb-1">Queue Jobs</h2>
            <p class="uif-text-muted rad-mb-0">Review scheduled jobs and trigger runs on demand.</p>
        </div>
        <div class="uif-flex uif-flex-wrap uif-gap-2">
            <?php if ($canEditCode): ?>
            <a href="<?php echo $radAdminUrl; ?>/queue/add" class="uif-btn rad-btn-primary uif-btn-sm">
                <span class="rad-me-1" data-uif-icon="plus" aria-hidden="true"></span>Create Job
            </a>
            <?php endif; ?>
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
                    <th>Schedule</th>
                    <th>Last run</th>
                    <th>Next run</th>
                    <th>State</th>
                    <th>Script</th>
                    <th scope="col">Actions</th>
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
                                <span class="uif-badge uif-badge-info uif-mt-1">Built-in</span>
                            <?php } ?>
                        </td>
                        <td><?php echo htmlspecialchars($queue['schedule_label']); ?>
                            <?php if (isset($queue['state']['retry'])): ?>
                                <div class="uif-text-sm">Retry pending</div>
                            <?php endif; ?></td>
                        <td class="uif-text-muted uif-text-sm"><?php echo htmlspecialchars($queue['s_last_executed'] ?? ''); ?></td>
                        <td class="uif-text-muted uif-text-sm"><?php echo htmlspecialchars($queue['s_next_execution'] ?? ''); ?></td>
                        <td>
                            <div><?php echo ['0' => 'Inactive', '1' => 'Active', '2' => 'Archived', '3' => 'Paused'][$queue['livestatus']] ?? 'Inactive'; ?></div>
                            <?php if ($queue['overdue']): ?><span class="uif-badge uif-badge-warning">Overdue</span><?php endif; ?>
                            <?php if (isset($queue['state']['claim'])): ?><span class="uif-badge uif-badge-info">Running or awaiting recovery</span><?php endif; ?>
                            <?php if (isset($queue['state']['manual'])): ?><span class="uif-badge uif-badge-info">Run requested</span><?php endif; ?>
                            <span class="uif-badge <?php echo $status === 'failure' ? 'uif-badge-danger' : ($status === 'success' ? 'uif-badge-success' : ''); ?>">
                                <?php echo htmlspecialchars($queue['s_queue_status'] ?? 'No runs'); ?>
                            </span>
                        </td>
                        <td>
                            <?php if (!empty($queue['script_exists'])) { ?>
                                <span class="uif-badge uif-badge-success"><?php echo !empty($queue['is_builtin']) ? 'System' : 'Ready'; ?></span>
                            <?php } else { ?>
                                <?php if (!empty($queue['is_builtin'])) { ?>
                                    <span class="uif-badge uif-badge-info">System</span>
                                <?php } else { ?>
                                    <span class="uif-badge uif-badge-warning">Missing</span>
                                <?php } ?>
                            <?php } ?>
                            <div class="uif-text-sm uif-text-muted">
                                <?php if (!empty($queue['is_builtin'])) { ?>
                                    Managed in core
                                <?php } else { ?>
                                    <?php echo (int)($queue['version_count'] ?? 0); ?> versions
                                <?php } ?>
                            </div>
                            <?php if ($queue['issue'] !== null): ?>
                                <div class="uif-text-warning uif-text-sm"><?php echo htmlspecialchars($queue['issue']); ?></div>
                            <?php endif; ?>
                        </td>
                        <td class="uif-text-right">
                            <?php if ($canSchedule && $queue['livestatus'] !== '2'): ?>
                                <a href="<?php echo $radAdminUrl; ?>/queue/schedule/<?php echo (int)$queue['id']; ?>" class="uif-btn uif-btn-sm uif-btn-outline-neutral">Schedule</a>
                            <?php endif; ?>
                            <?php if ($canEditCode && $queue['issue'] === null && empty($queue['is_builtin'])): ?>
                                <a href="<?php echo $radAdminUrl; ?>/queue/edit/<?php echo rawurlencode($queue['s_queue_script_name']); ?>" class="uif-btn uif-btn-sm uif-btn-outline-neutral">Edit code</a>
                            <?php elseif (!empty($queue['is_builtin'])): ?>
                                <a href="<?php echo $radAdminUrl; ?>/queue/viewone/<?php echo rawurlencode($queue['s_queue_script_name']); ?>" class="uif-btn uif-btn-sm uif-btn-outline-neutral">View</a>
                            <?php endif; ?>
                            <?php if ($canRun && $queue['livestatus'] === '1' && $queue['issue'] === null && !isset($queue['state']['claim']) && !isset($queue['state']['manual'])): ?>
                                <form method="post" action="<?php echo $radAdminUrl; ?>/queue/run" class="rad-d-inline">
                                    <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($this->runData['request']->csrf_token); ?>">
                                    <input type="hidden" name="job_id" value="<?php echo (int)$queue['id']; ?>">
                                    <button type="submit" class="uif-btn uif-btn-sm uif-btn-outline-primary">Request run</button>
                                </form>
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
