<?php
$job = $this->runData['data']['job'];
$policy = $job['policy'];
$timezone = $this->runData['data']['timezone'];
$admin = $this->runData['route']['rad_admin_url'];
$id = (int)$job['id'];
$csrf = htmlspecialchars($this->runData['request']->csrf_token);
$once = isset($policy['at']) ? (new DateTimeImmutable('@' . $policy['at']))->setTimezone($timezone)->format('Y-m-d\TH:i') : '';
$active = $job['livestatus'] === '1';
$locked = $job['livestatus'] === '2' || isset($job['state']['claim']);
$status = ['0' => 'Inactive', '1' => 'Active', '2' => 'Archived', '3' => 'Paused'][$job['livestatus']] ?? 'Inactive';
?>

<div class="uif-card uif-shadow-sm uif-mb-4">
    <div class="uif-card-body">
        <div class="uif-flex uif-flex-wrap uif-items-center uif-justify-between uif-gap-3">
            <div>
                <h2 class="rad-h5 uif-mb-1"><?php echo htmlspecialchars($job['s_queue_title'] ?? $job['s_queue_script_name']); ?></h2>
                <p class="uif-text-muted uif-mb-0"><?php echo htmlspecialchars($job['schedule_label']); ?> · <?php echo $status; ?></p>
            </div>
            <div class="uif-flex uif-flex-wrap uif-gap-2">
                <a href="<?php echo $admin; ?>/queue/jobs" class="uif-btn uif-btn-outline-neutral">Queue Jobs</a>
                <a href="<?php echo $admin; ?>/queue/history?job=<?php echo rawurlencode($job['s_queue_script_name'] ?? ''); ?>" class="uif-btn uif-btn-outline-neutral">Job History</a>
                <?php if (!$locked && ($active || $job['issue'] === null)): ?>
                    <form method="post">
                        <input type="hidden" name="csrf_token" value="<?php echo $csrf; ?>">
                        <button class="uif-btn uif-btn-outline-primary" name="action" type="submit" value="<?php echo $active ? 'pause' : 'activate'; ?>"><?php echo $active ? 'Pause job' : ($status === 'Paused' ? 'Resume job' : 'Activate job'); ?></button>
                    </form>
                <?php endif; ?>
                <?php if ($active && !$locked && $job['issue'] === null && !isset($job['state']['manual']) && !empty($this->runData['data']['can_run'])): ?>
                    <form method="post" action="<?php echo $admin; ?>/queue/run">
                        <input type="hidden" name="csrf_token" value="<?php echo $csrf; ?>">
                        <input type="hidden" name="job_id" value="<?php echo $id; ?>">
                        <button class="uif-btn uif-btn-outline-primary" type="submit">Request run</button>
                    </form>
                <?php endif; ?>
            </div>
        </div>
        <p class="uif-mt-3 uif-mb-0">Next scheduled run <strong><?php echo htmlspecialchars($job['s_next_execution'] ?? 'None'); ?></strong></p>
        <?php if ($job['issue'] !== null): ?>
            <p class="uif-alert uif-alert-warning uif-mt-3"><?php echo htmlspecialchars($job['issue']); ?></p>
        <?php endif; ?>
        <?php if (isset($job['state']['claim'])): ?>
            <p class="uif-alert uif-alert-info uif-mt-3">This run is in progress or awaiting recovery. Check Job History before making changes.</p>
        <?php endif; ?>
    </div>
</div>

<?php if (!$locked && $job['issue'] === null): ?>
    <div class="uif-card uif-shadow-sm">
        <div class="uif-card-body">
            <h3 class="rad-h6">Schedule and execution</h3>
            <form method="post">
                <input type="hidden" name="csrf_token" value="<?php echo $csrf; ?>">
                <input type="hidden" name="action" value="save">
                <div class="uif-form-grid-12 rad-grid rad-g-3">
                    <div class="rad-col-md-12">
                        <label class="uif-label" for="queue-schedule-type">Schedule type</label>
                        <select id="queue-schedule-type" name="type" class="uif-input">
                            <?php foreach (['interval' => 'Interval', 'calendar' => 'Calendar', 'once' => 'One time', 'manual' => 'Manual only'] as $key => $label): ?>
                                <option value="<?php echo $key; ?>" <?php echo $policy['type'] === $key ? 'selected' : ''; ?>><?php echo $label; ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="rad-col-md-4" data-schedule-type="interval">
                        <label class="uif-label" for="queue-schedule-interval">Interval</label>
                        <select id="queue-schedule-interval" name="interval" class="uif-input">
                            <?php foreach ($this->runData['data']['frequencies'] as $frequency): ?>
                                <option value="<?php echo htmlspecialchars($frequency); ?>" <?php echo ($policy['interval'] ?? '') === $frequency ? 'selected' : ''; ?>><?php echo htmlspecialchars($frequency); ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="rad-col-md-4" data-schedule-type="calendar">
                        <label class="uif-label" for="queue-schedule-weekday">Calendar days</label>
                        <select id="queue-schedule-weekday" name="weekday" class="uif-input">
                            <?php foreach (['Daily', 'Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday', 'Sunday'] as $key => $label): ?>
                                <option value="<?php echo $key; ?>" <?php echo ($policy['weekday'] ?? 0) === $key ? 'selected' : ''; ?>><?php echo $label; ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="rad-col-md-4" data-schedule-type="calendar">
                        <label class="uif-label" for="queue-schedule-time">Calendar time</label>
                        <input id="queue-schedule-time" type="time" name="time" class="uif-input" value="<?php echo htmlspecialchars($policy['time'] ?? '09:00'); ?>" aria-describedby="queue-schedule-zone">
                    </div>
                    <div class="rad-col-md-4" data-schedule-type="once">
                        <label class="uif-label" for="queue-schedule-once">One-time date and time</label>
                        <input id="queue-schedule-once" type="datetime-local" name="once" class="uif-input" value="<?php echo htmlspecialchars($once); ?>" aria-describedby="queue-schedule-zone">
                    </div>
                    <p id="queue-schedule-zone" class="rad-col-md-12 uif-text-muted uif-text-sm uif-mb-0">Calendar and one-time schedules use <?php echo htmlspecialchars($timezone->getName()); ?>.</p>
                    <div class="rad-col-md-4">
                        <label class="uif-label" for="queue-schedule-timeout">Timeout in seconds</label>
                        <input id="queue-schedule-timeout" type="number" min="1" max="45" required name="timeout" class="uif-input" value="<?php echo (int)$policy['timeout']; ?>">
                    </div>
                    <div class="rad-col-md-4">
                        <label class="uif-label" for="queue-schedule-retries">Automatic retries</label>
                        <input id="queue-schedule-retries" type="number" min="0" max="3" required name="retries" class="uif-input" value="<?php echo (int)$policy['retries']; ?>" aria-describedby="queue-retry-help">
                        <div id="queue-retry-help" class="rad-field-help">Keep at zero unless the job can safely repeat after failure or interruption.</div>
                    </div>
                    <div class="rad-col-md-12">
                        <button type="submit" class="uif-btn rad-btn-primary">Save schedule</button>
                    </div>
                </div>
            </form>
        </div>
    </div>
    <script>
    (() => {
        const select = document.getElementById('queue-schedule-type');
        const fields = select.form.querySelectorAll('[data-schedule-type]');
        const update = () => fields.forEach((field) => {
            const applies = field.dataset.scheduleType === select.value;
            field.hidden = !applies;
            field.querySelector('input, select').disabled = !applies;
        });
        select.addEventListener('change', update);
        update();
    })();
    </script>
<?php endif; ?>
