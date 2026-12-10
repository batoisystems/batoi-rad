<?php
$entries = $this->runData['data']['errors'];
$metrics = $this->runData['data']['metrics'];
$hourlyChart = $this->runData['data']['hourly_chart'];
$severityChart = $this->runData['data']['severity_chart'];
$topFiles = $this->runData['data']['top_files'];
$topMessages = $this->runData['data']['top_messages'];
$selectedDate = $this->runData['data']['selected_date'];
$availableDates = $this->runData['data']['available_dates'];
$highlightDates = array_slice($availableDates, 0, 12);
$maxDate = $availableDates[0] ?? $selectedDate;
$minDate = $availableDates[array_key_last($availableDates)] ?? $selectedDate;
$deleteUrl = $this->runData['route']['rad_admin_url'] . '/errorlog/deletelog/' . $selectedDate;
$entryLimit = (int)($this->runData['data']['entry_limit'] ?? 0);
$filters = $this->runData['data']['filters'] ?? ['date' => $selectedDate];
$perPagePref = (int)($this->runData['data']['per_page_pref'] ?? 25);
$rangeDays = (int)($filters['range_days'] ?? 1);
$hourFilter = $filters['hour'] ?? '';
$searchQuery = $filters['q'] ?? '';
$exportQuery = http_build_query([
    'date' => $filters['date'] ?? $selectedDate,
    'range_days' => $rangeDays,
    'hour' => $hourFilter,
    'q' => $searchQuery,
]);
$hasFilters = ($filters['date'] ?? $selectedDate) !== $maxDate
    || $rangeDays !== 1
    || $hourFilter !== ''
    || $searchQuery !== '';
?>

<style>
.pagination-hidden { display: none !important; }
.error-analytics canvas { pointer-events: none !important; }
.error-analytics .uif-card-body { position: relative; z-index: 0; }
.error-analytics .uif-btn-outline-danger:hover,
.error-analytics .uif-btn-outline-danger:focus {
    color: #dc3545 !important;
    background-color: rgba(220,53,69,0.08) !important;
    border-color: #dc3545 !important;
}
.error-analytics .uif-btn-danger:hover,
.error-analytics .uif-btn-danger:focus {
    background-color: #c82333;
    border-color: #bd2130;
}
.chartjs-size-monitor,
.chartjs-size-monitor-expand,
.chartjs-size-monitor-shrink {
    pointer-events: none !important;
    position: relative !important;
    display: none !important;
}
</style>

<div class="error-analytics" style="position:relative;z-index:0;">
<div class="uif-card uif-mb-4">
    <div class="uif-card-body">
        <form class="uif-form-grid-12 rad-grid rad-g-3 uif-items-end">
            <div class="rad-col-md-4">
                <label for="error-log-date" class="uif-label">Select Date</label>
                <input type="date"
                       id="error-log-date"
                       class="uif-input"
                       name="date"
                       value="<?php echo htmlspecialchars($selectedDate); ?>"
                       min="<?php echo htmlspecialchars($minDate); ?>"
                       max="<?php echo htmlspecialchars($maxDate); ?>">
            </div>
            <div class="rad-col-md-2">
                <label for="error-filter-range-days" class="uif-label">Last N days</label>
                <select class="uif-input" id="error-filter-range-days" name="range_days">
                    <?php foreach ([1, 3, 7, 14, 30] as $opt) { ?>
                        <option value="<?php echo $opt; ?>" <?php echo $rangeDays === $opt ? 'selected' : ''; ?>><?php echo $opt; ?></option>
                    <?php } ?>
                </select>
            </div>
            <div class="rad-col-md-2">
                <label for="error-filter-hour" class="uif-label">Hour</label>
                <select class="uif-input" id="error-filter-hour" name="hour">
                    <option value="">All</option>
                    <?php for ($h = 0; $h < 24; $h++) { ?>
                        <?php $label = sprintf('%02d:00', $h); ?>
                        <option value="<?php echo $h; ?>" <?php echo ((string)$hourFilter === (string)$h) ? 'selected' : ''; ?>><?php echo $label; ?></option>
                    <?php } ?>
                </select>
            </div>
            <div class="rad-col-md-4">
                <label for="error-filter-q" class="uif-label">Search</label>
                <input type="text" id="error-filter-q" name="q" class="uif-input" placeholder="Message, file, request" value="<?php echo htmlspecialchars($searchQuery); ?>">
            </div>
            <div class="rad-col-md-2 uif-flex uif-gap-2">
                <button type="submit" class="uif-btn rad-btn-primary uif-w-full"><span class="rad-me-1" data-uif-icon="search" aria-hidden="true"></span>Load</button>
                <?php if ($hasFilters) { ?>
                    <a href="<?php echo $this->runData['route']['rad_admin_url']; ?>/errorlog/view" class="uif-btn uif-btn-outline-neutral uif-w-full">Reset</a>
                <?php } ?>
            </div>
            <div class="rad-col-md-3 rad-ms-auto uif-text-right uif-flex rad-justify-content-end uif-gap-2">
                <a class="uif-btn uif-btn-outline-neutral" href="<?php echo $this->runData['route']['rad_admin_url']; ?>/errorlog/exportcsv?<?php echo htmlspecialchars($exportQuery); ?>">
                    <span data-uif-icon="download" aria-hidden="true"></span> Export CSV
                </a>
                <button type="button" class="uif-btn uif-btn-outline-danger" data-rad-open data-rad-target="#purgeLogsModal">
                    <span data-uif-icon="trash" aria-hidden="true"></span> Purge Logs
                </button>
            </div>
            <?php if (!empty($availableDates)) { ?>
            <div class="uif-col-12">
                <div class="rad-field-help uif-mb-1">Dates with error logs</div>
                <div class="uif-flex uif-flex-wrap uif-gap-2">
                    <?php foreach ($highlightDates as $dateOption) { 
                        $isSelected = $dateOption === $selectedDate;
                        $formatted = \DateTime::createFromFormat('Y-m-d', $dateOption);
                        $label = $formatted ? $formatted->format('M j') : $dateOption;
                    ?>
                    <button type="button"
                            class="uif-btn uif-btn-sm <?php echo $isSelected ? 'rad-btn-primary uif-text-white' : 'uif-btn-outline-neutral'; ?> error-date-pill"
                            data-date="<?php echo htmlspecialchars($dateOption); ?>">
                        <?php echo htmlspecialchars($label); ?>
                    </button>
                    <?php } ?>
                    <?php if (count($availableDates) > count($highlightDates)) { ?>
                        <span class="uif-text-muted uif-text-sm rad-align-self-center">
                            +<?php echo count($availableDates) - count($highlightDates); ?> more
                        </span>
                    <?php } ?>
                </div>
            </div>
            <?php } ?>
        </form>
</div>
</div>

<?php if ($entryLimit > 0) { ?>
<div class="uif-text-muted uif-text-sm uif-px-2 rad-pb-2">
    Showing the latest <?php echo number_format($entryLimit); ?> log entries to keep analytics responsive.
</div>
<?php } ?>

<dialog class="rad-dialog" id="purgeLogsModal" aria-labelledby="purgeLogsModalLabel">
    <div class="rad-dialog-panel">
        <div class="rad-dialog-content">
            <form method="post" action="<?php echo $this->runData['route']['rad_admin_url']; ?>/errorlog/purge">
                <div class="rad-dialog-header">
                    <h5 class="rad-dialog-title" id="purgeLogsModalLabel">Purge Old Error Logs</h5>
                    <button type="button" class="rad-close" data-rad-close aria-label="Close"><span data-uif-icon="close" aria-hidden="true"></span></button>
                </div>
                <div class="uif-modal-body">
                    <p class="uif-text-muted uif-mb-3">Select a window to permanently delete logs older than the chosen period.</p>
                    <div class="uif-mb-3">
                        <label for="purge-window" class="uif-label">Remove logs older than</label>
                        <select class="uif-input" id="purge-window" name="purge_window" required>
                            <option value="">Select an option</option>
                            <option value="30">More than last 30 days</option>
                            <option value="60">More than last 60 days</option>
                            <option value="90">More than last 90 days</option>
                            <option value="180">More than last 6 months</option>
                            <option value="365">More than last 1 year</option>
                            <option value="730">More than last 2 years</option>
                            <option value="1095">More than last 3 years</option>
                            <option value="1460">More than last 4 years</option>
                            <option value="1825">More than last 5 years</option>
                            <option value="2190">More than last 6 years</option>
                        </select>
                        <div class="rad-invalid-feedback">Please choose a purge window.</div>
                    </div>
                    <div class="uif-alert uif-alert-warning rad-mb-0" id="purge-warning">
                        Select a window to see what will be removed.
                    </div>
                </div>
                <div class="rad-dialog-footer">
                    <button type="button" class="uif-btn uif-btn-outline-neutral" data-rad-close>Cancel</button>
                    <button type="submit" class="uif-btn uif-btn-danger" id="purge-confirm" disabled>
                        <span data-uif-icon="warning" aria-hidden="true"></span> Confirm Purge
                    </button>
                </div>
            </form>
        </div>
    </div>
</dialog>

<?php if (!empty($entries)) { ?>
<div class="uif-form-grid-12 rad-grid rad-g-3 uif-mb-4">
    <div class="rad-col-md-4">
        <div class="uif-card uif-shadow-sm rad-border-0 rad-h-full">
            <div class="uif-card-body">
                <div class="uif-text-muted rad-text-uppercase uif-text-sm uif-mb-2">Logged Errors</div>
                <div class="rad-display-6 rad-fw-semibold"><?php echo number_format($metrics['total']); ?></div>
                <div class="uif-text-muted uif-text-sm">Total exceptions on <?php echo htmlspecialchars($selectedDate); ?></div>
            </div>
        </div>
    </div>
    <div class="rad-col-md-4">
        <div class="uif-card uif-shadow-sm rad-border-0 rad-h-full">
            <div class="uif-card-body">
                <div class="uif-text-muted rad-text-uppercase uif-text-sm uif-mb-2">Affected Files</div>
                <div class="rad-display-6 rad-fw-semibold"><?php echo number_format($metrics['unique_files']); ?></div>
                <div class="uif-text-muted uif-text-sm">Unique PHP files involved</div>
            </div>
        </div>
    </div>
    <div class="rad-col-md-4">
        <div class="uif-card uif-shadow-sm rad-border-0 rad-h-full">
            <div class="uif-card-body">
                <div class="uif-text-muted rad-text-uppercase uif-text-sm uif-mb-2">Distinct Messages</div>
                <div class="rad-display-6 rad-fw-semibold"><?php echo number_format($metrics['unique_messages']); ?></div>
                <div class="uif-text-muted uif-text-sm">Different error statements</div>
            </div>
        </div>
    </div>
</div>

<div class="uif-form-grid-12 rad-grid rad-g-4 uif-mb-4">
    <div class="rad-col-lg-8">
        <div class="uif-card rad-h-full uif-shadow-sm rad-border-0">
            <div class="uif-card-body">
                <div class="uif-flex uif-justify-between uif-mb-3">
                    <h5 class="uif-card-title rad-mb-0">Hourly Error Trend</h5>
                    <span class="uif-badge uif-bg-surface rad-text-dark">per hour</span>
                </div>
                <canvas id="errorHourlyChart" height="180"></canvas>
            </div>
        </div>
    </div>
    <div class="rad-col-lg-4">
        <div class="uif-card rad-h-full uif-shadow-sm rad-border-0">
            <div class="uif-card-body">
                <div class="uif-flex uif-justify-between uif-mb-3">
                    <h5 class="uif-card-title rad-mb-0">Severity Breakdown</h5>
                </div>
                <canvas id="severityChart" height="180"></canvas>
            </div>
        </div>
    </div>
</div>

<div class="uif-form-grid-12 rad-grid rad-g-4 uif-mb-4">
    <div class="rad-col-lg-6">
        <div class="uif-card rad-h-full uif-shadow-sm rad-border-0">
            <div class="uif-card-body">
                <h5 class="uif-card-title uif-mb-3">Files Triggering Most Errors</h5>
                <?php if (!empty($topFiles)) { ?>
                    <ul class="rad-list-group rad-list-group-flush">
                        <?php foreach ($topFiles as $file) { ?>
                            <li class="rad-list-group-item uif-flex uif-justify-between uif-items-center">
                                <span class="rad-text-truncate" style="max-width: 75%;" title="<?php echo htmlspecialchars($file['file']); ?>">
                                    <?php echo htmlspecialchars($file['file']); ?>
                                </span>
                                <span class="uif-badge rad-bg-secondary"><?php echo $file['count']; ?></span>
                            </li>
                        <?php } ?>
                    </ul>
                <?php } else { ?>
                    <p class="uif-text-muted rad-mb-0">No file data.</p>
                <?php } ?>
            </div>
        </div>
    </div>
    <div class="rad-col-lg-6">
        <div class="uif-card rad-h-full uif-shadow-sm rad-border-0">
            <div class="uif-card-body">
                <h5 class="uif-card-title uif-mb-3">Recurring Messages</h5>
                <?php if (!empty($topMessages)) { ?>
                    <ul class="rad-list-group rad-list-group-flush">
                        <?php foreach ($topMessages as $message) { ?>
                            <li class="rad-list-group-item">
                                <div class="uif-flex uif-justify-between">
                                    <span class="rad-text-truncate rad-me-3" style="max-width: 80%;" title="<?php echo htmlspecialchars($message['message']); ?>">
                                        <?php echo htmlspecialchars($message['message']); ?>
                                    </span>
                                    <span class="uif-badge rad-bg-secondary"><?php echo $message['count']; ?></span>
                                </div>
                            </li>
                        <?php } ?>
                    </ul>
                <?php } else { ?>
                    <p class="uif-text-muted rad-mb-0">No repeating messages.</p>
                <?php } ?>
            </div>
        </div>
    </div>
</div>

<div class="uif-card uif-shadow-sm rad-border-0">
    <div class="uif-card-body">
        <div class="uif-flex uif-justify-between uif-flex-wrap uif-items-center uif-mb-3">
            <h5 class="uif-card-title uif-mb-2">Log Entries</h5>
            <div class="uif-flex uif-gap-2 uif-mb-2">
                <input type="search" id="error-search" aria-label="Filter displayed error log entries" class="uif-input" placeholder="Search errors…">
                <select id="error-page-size" aria-label="Log entries per page" class="uif-input" style="width: 120px;" data-pref="<?php echo $perPagePref; ?>">
                    <?php foreach ([25, 50, 100, 200] as $size) { ?>
                        <option value="<?php echo $size; ?>" <?php echo $perPagePref === $size ? 'selected' : ''; ?>><?php echo $size; ?> / page</option>
                    <?php } ?>
                </select>
            </div>
        </div>
        <div class="uif-table-scroll">
            <table class="uif-table rad-table-striped rad-table-hover rad-align-middle" id="error-log-table">
                <thead class="rad-table-head">
                    <tr>
                        <th class="uif-text-sm">Timestamp</th>
                        <th class="uif-text-sm">Type</th>
                        <th class="uif-text-sm uif-text-center">Response</th>
                        <th class="uif-text-sm">File</th>
                        <th class="uif-text-sm uif-text-right">Line</th>
                        <th class="uif-text-sm">Message</th>
                        <th class="uif-text-sm">Request</th>
                        <th class="uif-text-sm uif-text-right">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($entries as $index => $entry) { 
                        $detailId = 'error-detail-' . $index;
                        $entryJson = htmlspecialchars(json_encode($entry, JSON_UNESCAPED_SLASHES), ENT_QUOTES, 'UTF-8');
                    ?>
                        <tr class="log-row" data-detail="<?php echo $detailId; ?>" data-entry="<?php echo $entryJson; ?>">
                            <td class="uif-text-sm"><?php echo htmlspecialchars($entry['timestamp']); ?></td>
                            <td class="uif-text-sm"><span class="uif-badge rad-bg-dark-subtle rad-text-uppercase"><?php echo htmlspecialchars($entry['error_type']); ?></span></td>
                            <td class="uif-text-sm uif-text-center">
                                <?php
                                    $status = $entry['status_code'] ?? $entry['response_code'] ?? $entry['error_code'] ?? null;
                                    if ($status) {
                                        $badgeClass = 'rad-bg-secondary';
                                        if ($status >= 500) {
                                            $badgeClass = 'rad-bg-danger';
                                        } elseif ($status >= 400) {
                                            $badgeClass = 'bg-warning text-dark';
                                        } elseif ($status >= 300) {
                                            $badgeClass = 'bg-info text-dark';
                                        } elseif ($status >= 200) {
                                            $badgeClass = 'rad-bg-success';
                                        }
                                        echo '<span class="uif-badge '.$badgeClass.'">'.htmlspecialchars($status).'</span>';
                                    } else {
                                        echo '<span class="uif-text-muted">—</span>';
                                    }
                                ?>
                            </td>
                            <td class="uif-text-sm rad-text-truncate" style="max-width: 220px;" title="<?php echo htmlspecialchars($entry['file_path']); ?>">
                                <?php echo htmlspecialchars($entry['file_path']); ?>
                            </td>
                            <td class="uif-text-sm uif-text-right"><?php echo htmlspecialchars($entry['line_number'] ?? '-'); ?></td>
                            <td class="uif-text-sm rad-text-truncate" style="max-width: 260px;" title="<?php echo htmlspecialchars($entry['message']); ?>">
                                <?php echo htmlspecialchars(mb_strimwidth($entry['message'], 0, 120, '…')); ?>
                            </td>
                            <td class="uif-text-sm rad-text-truncate" style="max-width: 220px;">
                                <?php if (!empty($entry['request_method'])) { ?>
                                    <span class="uif-badge uif-bg-surface rad-text-dark uif-border rad-me-1 rad-text-uppercase"><?php echo htmlspecialchars($entry['request_method']); ?></span>
                                <?php } ?>
                                <?php echo htmlspecialchars($entry['request_uri'] ?? '-'); ?>
                            </td>
                            <td class="uif-text-sm uif-text-right">
                                <button class="uif-btn uif-btn-sm uif-btn-outline-neutral" data-rad-toggle="disclosure" data-rad-target="#<?php echo $detailId; ?>" aria-expanded="false" aria-controls="<?php echo $detailId; ?>">
                                    Details
                                </button>
                            </td>
                        </tr>
                        <tr class="rad-collapse uif-bg-surface detail-row" id="<?php echo $detailId; ?>" hidden>
                            <td colspan="7">
                                <div class="uif-flex uif-flex-col uif-gap-2">
                                    <div>
                                        <strong>Full Message:</strong>
                                        <div class="rad-text-break"><?php echo nl2br(htmlspecialchars($entry['message'])); ?></div>
                                    </div>
                                    <div class="uif-text-sm uif-text-muted">
                                        <strong>File:</strong> <?php echo htmlspecialchars($entry['file_path'] ?? ''); ?>
                                        <?php if (!empty($entry['line_number'])) { ?>
                                            &middot; <strong>Line:</strong> <?php echo htmlspecialchars($entry['line_number']); ?>
                                        <?php } ?>
                                    </div>
                                    <div class="uif-flex uif-flex-wrap uif-gap-3 uif-text-sm uif-text-muted">
                                        <?php if (!empty($entry['reference'])) { ?>
                                            <span><strong>Reference:</strong> <?php echo htmlspecialchars($entry['reference']); ?></span>
                                        <?php } ?>
                                        <?php if (!empty($entry['request_host'])) { ?>
                                            <span><strong>Host:</strong> <?php echo htmlspecialchars($entry['request_host']); ?></span>
                                        <?php } ?>
                                        <?php if (!empty($entry['request_method'])) { ?>
                                            <span><strong>Method:</strong> <?php echo htmlspecialchars($entry['request_method']); ?></span>
                                        <?php } ?>
                                        <?php if (!empty($entry['request_uri'])) { ?>
                                            <span><strong>URI:</strong> <?php echo htmlspecialchars($entry['request_uri']); ?></span>
                                        <?php } ?>
                                        <?php if (!empty($entry['referer'])) { ?>
                                            <span><strong>Referer:</strong> <?php echo htmlspecialchars($entry['referer']); ?></span>
                                        <?php } ?>
                                        <?php if (!empty($entry['user_id']) || !empty($entry['user_name'])) { ?>
                                            <span><strong>User:</strong>
                                                <?php echo htmlspecialchars($entry['user_name'] ?? ''); ?>
                                                <?php if (!empty($entry['user_id'])) { ?> (ID: <?php echo htmlspecialchars($entry['user_id']); ?>)<?php } ?>
                                            </span>
                                        <?php } ?>
                                    </div>
                                    <div class="uif-flex uif-flex-wrap uif-gap-2">
                                        <button class="uif-btn uif-btn-outline-neutral uif-btn-sm copy-error" data-entry="<?php echo $entryJson; ?>">
                                            <span data-uif-icon="clipboard" aria-hidden="true"></span> Copy Details
                                        </button>
<?php if (!empty($this->runData['config']['sys']['ai_code_assist_enabled'])) { ?>
                                        <button class="uif-btn uif-btn-outline-primary uif-btn-sm ai-insight-btn" data-entry="<?php echo $entryJson; ?>">
                                            <span data-uif-icon="spark" aria-hidden="true"></span> AI Fix Advice
                                        </button>
<?php } ?>
                                    </div>
                                    <div class="ai-response uif-alert rad-alert-secondary uif-hidden rad-mb-0"></div>
                                </div>
                            </td>
                        </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>
        <div class="uif-flex uif-justify-between uif-items-center uif-mt-3" id="error-log-pagination">
            <div class="uif-text-sm uif-text-muted" id="error-log-count"></div>
            <div class="rad-btn-group" role="group" aria-label="Pagination controls">
                <button class="uif-btn uif-btn-outline-neutral uif-btn-sm" id="error-prev">Prev</button>
                <button class="uif-btn uif-btn-outline-neutral uif-btn-sm" id="error-next">Next</button>
            </div>
        </div>
    </div>
</div>

<?php } else { ?>
<div class="rad-my-5 rad-py-5 uif-text-center">
    <img src="<?php echo $this->runData['route']['rad_assets_url'];?>/img/no-error-log.svg" alt="No errors logged." height="200">
    <h2 class="rad-h4 uif-mt-3 uif-text-center">No error log for this date.</h2>
    <p class="uif-text-muted">Select another date that contains an error log.</p>
</div>
<?php } ?>
</div>

<script>
(function() {
    const hourlyData = <?php echo json_encode($hourlyChart); ?>;
    const severityData = <?php echo json_encode($severityChart); ?>;
    const availableDates = <?php echo json_encode($availableDates); ?>;
    const availableSet = new Set(availableDates);
    const dateInput = document.getElementById('error-log-date');
    let lastValid = dateInput ? dateInput.value : '';

    if (dateInput) {
        dateInput.addEventListener('input', enforceAvailable);
        dateInput.addEventListener('change', enforceAvailable);
        document.querySelectorAll('.error-date-pill').forEach(btn => {
            btn.addEventListener('click', () => {
                dateInput.value = btn.dataset.date;
                dateInput.form.submit();
            });
        });
    }

    function enforceAvailable(event) {
        const value = event.target.value;
        if (value && availableSet.has(value)) {
            lastValid = value;
            event.target.setCustomValidity('');
            return;
        }
        if (!value) { return; }
        event.target.value = lastValid;
        event.target.setCustomValidity('Select a date that has error log data.');
        event.target.reportValidity();
        setTimeout(() => event.target.setCustomValidity(''), 2500);
    }

    if (hourlyData.labels && hourlyData.labels.length) {
        const ctx = document.getElementById('errorHourlyChart');
        if (ctx) {
            window.RadAdminCharts.render(ctx, {
                type: 'line',
                data: {
                    labels: hourlyData.labels,
                    datasets: [{
                        label: 'Errors',
                        borderColor: '#dc3545',
                        backgroundColor: 'rgba(220,53,69,0.1)',
                        tension: 0.3,
                        data: hourlyData.counts,
                        fill: true
                    }]
                },
                options: {
                    scales: {
                        y: { beginAtZero: true, title: { display: true, text: 'Count' } }
                    },
                    plugins: { legend: { display: false } }
                }
            });
        }
    }

    if (severityData.labels && severityData.labels.length) {
        const pieCtx = document.getElementById('severityChart');
        if (pieCtx) {
            window.RadAdminCharts.render(pieCtx, {
                type: 'doughnut',
                data: {
                    labels: severityData.labels,
                    datasets: [{
                        data: severityData.counts,
                        backgroundColor: ['#dc3545', '#ffc107', '#0d6efd', '#20c997', '#6f42c1'],
                    }]
                },
                options: {
                    plugins: {
                        legend: { position: 'bottom' }
                    }
                }
            });
        }
    }

    const table = document.getElementById('error-log-table');
    if (!table) { return; }
    const tableBody = table.querySelector('tbody');
    const summaryRows = Array.from(tableBody.querySelectorAll('tr.log-row'));
    const detailMap = new Map();
    summaryRows.forEach(row => {
        const detailId = row.dataset.detail;
        if (detailId) {
            const detailRow = document.getElementById(detailId);
            if (detailRow) {
                detailMap.set(row, detailRow);
            }
        }
    });
    let filteredRows = summaryRows.slice();
    const pageSizeSelect = document.getElementById('error-page-size');
    const searchInput = document.getElementById('error-search');
    const prevBtn = document.getElementById('error-prev');
    const nextBtn = document.getElementById('error-next');
    const countLabel = document.getElementById('error-log-count');
    if (pageSizeSelect) {
        const pref = parseInt(pageSizeSelect.dataset.pref || '0', 10);
        if (pref) {
            pageSizeSelect.value = String(pref);
        }
    }
    let pageSize = parseInt(pageSizeSelect.value, 10);
    let currentPage = 1;

    function renderPagination() {
        const total = filteredRows.length;
        const totalPages = Math.max(1, Math.ceil(total / pageSize));
        currentPage = Math.min(currentPage, totalPages);
        const start = (currentPage - 1) * pageSize;
        const end = start + pageSize;

        summaryRows.forEach(row => {
            row.classList.add('uif-hidden');
            const detail = detailMap.get(row);
            if (detail) {
                detail.classList.add('pagination-hidden');
                detail.classList.remove('show');
            }
        });
        filteredRows.slice(start, end).forEach(row => {
            row.classList.remove('uif-hidden');
            const detail = detailMap.get(row);
            if (detail) {
                detail.classList.remove('pagination-hidden');
            }
        });

        countLabel.textContent = total
            ? `Showing ${start + 1}-${Math.min(end, total)} of ${total} errors`
            : 'No matching entries';

        prevBtn.disabled = currentPage === 1;
        nextBtn.disabled = currentPage === totalPages || total === 0;
    }

    function applyFilters() {
        const query = searchInput.value.toLowerCase();
        filteredRows = summaryRows.filter(row => {
            const entryExtra = (row.dataset.entry || '').toLowerCase();
            return (row.textContent.toLowerCase() + entryExtra).includes(query);
        });
        currentPage = 1;
        renderPagination();
    }

    searchInput.addEventListener('input', applyFilters);
    pageSizeSelect.addEventListener('change', () => {
        const url = new URL(window.location.href);
        url.searchParams.set('per_page', pageSizeSelect.value);
        fetch(url.toString(), { credentials: 'same-origin' });
        pageSize = parseInt(pageSizeSelect.value, 10);
        currentPage = 1;
        renderPagination();
    });
    prevBtn.addEventListener('click', () => {
        if (currentPage > 1) {
            currentPage--;
            renderPagination();
        }
    });
    nextBtn.addEventListener('click', () => {
        const totalPages = Math.max(1, Math.ceil(filteredRows.length / pageSize));
        if (currentPage < totalPages) {
            currentPage++;
            renderPagination();
        }
    });

    renderPagination();

    const analyzeUrl = '<?php echo $this->runData['route']['rad_admin_url']; ?>/errorlog/analyze';
    document.querySelectorAll('.copy-error').forEach(btn => {
        btn.addEventListener('click', () => {
            const data = JSON.parse(btn.dataset.entry || '{}');
            const text = [
                `Timestamp: ${data.timestamp || ''}`,
                `Type: ${data.error_type || ''}`,
                data.error_code ? `Code: ${data.error_code}` : '',
                `File: ${data.file_path || ''}`,
                data.line_number ? `Line: ${data.line_number}` : '',
                `Message: ${data.message || ''}`
            ].filter(Boolean).join('\n');
            navigator.clipboard.writeText(text).then(() => {
                btn.textContent = 'Copied!';
                setTimeout(() => btn.innerHTML = '<span data-uif-icon="clipboard" aria-hidden="true"></span> Copy Details', 1200);
            }).catch(() => alert('Unable to copy to clipboard.'));
        });
    });

    document.querySelectorAll('.ai-insight-btn').forEach(btn => {
        btn.addEventListener('click', () => {
            const data = JSON.parse(btn.dataset.entry || '{}');
            const container = btn.closest('.detail-row')?.querySelector('.ai-response');
            if (!container) { return; }
            container.classList.remove('uif-hidden', 'uif-alert-success', 'uif-alert-danger');
            container.classList.add('rad-alert-secondary');
            container.innerHTML = '<span class="uif-spinner rad-spinner-sm rad-me-2"></span>Generating advice…';

            fetch(analyzeUrl, {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify(data)
            })
            .then(async response => {
                const text = await response.text();
                let payload = {};
                if (text) {
                    try {
                        payload = JSON.parse(text);
                    } catch (err) {
                        throw new Error('Invalid JSON response: ' + text.substring(0, 120));
                    }
                }
                if (!response.ok) {
                    throw new Error(payload.error || ('HTTP ' + response.status));
                }
                return payload;
            })
            .then(res => {
                if (res && res.advice) {
                    container.classList.remove('rad-alert-secondary', 'uif-alert-danger');
                    container.classList.add('uif-alert-success');
                    container.innerHTML = '<strong>AI Advice:</strong><br>' + renderMarkdown(res.advice);
                } else {
                    throw new Error(res.error || 'Could not generate advice.');
                }
            })
            .catch(err => {
                container.classList.remove('rad-alert-secondary');
                container.classList.add('uif-alert-danger');
                container.textContent = err.message || 'Unable to reach AI service.';
            });
        });
    });

    function renderMarkdown(text) {
        if (!text) {
            return '';
        }
        const escaped = String(text)
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;');
        const fenceToken = '___CODEBLOCK___';
        const fences = [];
        let html = escaped.replace(/```([\s\S]*?)```/g, (_, code) => {
            fences.push(code.trim());
            return fenceToken;
        });

        html = html
            .replace(/^### (.+)$/gm, '<h6 class="uif-mt-3">$1</h6>')
            .replace(/^## (.+)$/gm, '<h5 class="uif-mt-3">$1</h5>')
            .replace(/^# (.+)$/gm, '<h4 class="uif-mt-3">$1</h4>')
            .replace(/\*\*(.+?)\*\*/g, '<strong>$1</strong>')
            .replace(/`([^`]+)`/g, '<code>$1</code>')
            .replace(/^\s*-\s+(.+)$/gm, '<li>$1</li>');

        html = html.replace(/(<li>[\s\S]*?<\/li>)/g, '<ul class="uif-mb-2">$1</ul>');
        html = html.replace(/\n{2,}/g, '</p><p>').replace(/\n/g, '<br>');
        html = '<p>' + html + '</p>';

        let idx = 0;
        html = html.replace(new RegExp(fenceToken, 'g'), () => {
            const code = fences[idx++] || '';
            return '<pre class="uif-bg-surface uif-border uif-rounded uif-p-2"><code>' + code + '</code></pre>';
        });
        return html;
    }
})();
</script>
