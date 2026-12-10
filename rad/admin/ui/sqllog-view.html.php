<?php
$sqlLog = $this->runData['data']['sqllog'];
$metrics = $this->runData['data']['metrics'];
$hourlyChart = $this->runData['data']['hourly_chart'];
$typeChart = $this->runData['data']['type_chart'];
$topTables = $this->runData['data']['top_tables'];
$selectedDate = $this->runData['data']['selected_date'];
$dateOptions = $this->runData['data']['date_options'];
$highlightDates = array_slice($dateOptions, 0, 12);
$maxDate = $dateOptions[0] ?? $selectedDate;
$minDate = $dateOptions[array_key_last($dateOptions)] ?? $selectedDate;
$filters = $this->runData['data']['filters'] ?? ['date' => $selectedDate];
$perPagePref = (int)($this->runData['data']['per_page_pref'] ?? 25);
$rangeDays = (int)($filters['range_days'] ?? 1);
$hourFilter = $filters['hour'] ?? '';
$searchQuery = $filters['q'] ?? '';
$typeFilter = $filters['type'] ?? '';
$exportQuery = http_build_query([
    'date' => $filters['date'] ?? $selectedDate,
    'range_days' => $rangeDays,
    'hour' => $hourFilter,
    'q' => $searchQuery,
    'type' => $typeFilter,
]);
$hasFilters = ($filters['date'] ?? $selectedDate) !== $maxDate
    || $rangeDays !== 1
    || $hourFilter !== ''
    || $searchQuery !== ''
    || $typeFilter !== '';
?>

<div class="uif-card uif-mb-4 uif-shadow-sm rad-border-0">
    <div class="uif-card-body">
        <form class="uif-form-grid-12 rad-grid rad-g-3 uif-items-end">
            <div class="rad-col-md-4">
                <label for="sql-log-date" class="uif-label">Select Date</label>
                <input type="date"
                       id="sql-log-date"
                       name="date"
                       class="uif-input"
                       value="<?php echo htmlspecialchars($selectedDate); ?>"
                       min="<?php echo htmlspecialchars($minDate); ?>"
                       max="<?php echo htmlspecialchars($maxDate); ?>">
            </div>
            <div class="rad-col-md-2">
                <label for="sqllog-view-range_days" class="uif-label">Last N days</label>
                <select id="sqllog-view-range_days" class="uif-input" name="range_days">
                    <?php foreach ([1, 3, 7, 14, 30] as $opt) { ?>
                        <option value="<?php echo $opt; ?>" <?php echo $rangeDays === $opt ? 'selected' : ''; ?>><?php echo $opt; ?></option>
                    <?php } ?>
                </select>
            </div>
            <div class="rad-col-md-2">
                <label for="sqllog-view-hour" class="uif-label">Hour</label>
                <select id="sqllog-view-hour" class="uif-input" name="hour">
                    <option value="">All</option>
                    <?php for ($h = 0; $h < 24; $h++) { ?>
                        <?php $label = sprintf('%02d:00', $h); ?>
                        <option value="<?php echo $h; ?>" <?php echo ((string)$hourFilter === (string)$h) ? 'selected' : ''; ?>><?php echo $label; ?></option>
                    <?php } ?>
                </select>
            </div>
            <div class="rad-col-md-2">
                <label for="sqllog-view-type" class="uif-label">Type</label>
                <select id="sqllog-view-type" class="uif-input" name="type">
                    <option value="">All</option>
                    <?php foreach (['SELECT', 'INSERT', 'UPDATE', 'DELETE', 'REPLACE', 'ALTER', 'CREATE', 'DROP'] as $typeOpt) { ?>
                        <option value="<?php echo $typeOpt; ?>" <?php echo strtoupper($typeFilter) === $typeOpt ? 'selected' : ''; ?>><?php echo $typeOpt; ?></option>
                    <?php } ?>
                </select>
            </div>
            <div class="rad-col-md-4">
                <label for="sqllog-view-q" class="uif-label">Search</label>
                <input id="sqllog-view-q" type="text" name="q" class="uif-input" placeholder="Query or parameters" value="<?php echo htmlspecialchars($searchQuery); ?>">
            </div>
            <div class="rad-col-md-2 uif-flex uif-gap-2">
                <button type="submit" class="uif-btn rad-btn-primary uif-w-full"><span class="rad-me-1" data-uif-icon="repeat" aria-hidden="true"></span>Load</button>
                <?php if ($hasFilters) { ?>
                    <a href="<?php echo $this->runData['route']['rad_admin_url']; ?>/sqllog/view" class="uif-btn uif-btn-outline-neutral uif-w-full">Reset</a>
                <?php } ?>
            </div>
            <div class="rad-col-md-3 rad-ms-auto uif-text-right uif-flex rad-justify-content-end uif-gap-2">
                <a class="uif-btn uif-btn-outline-neutral" href="<?php echo $this->runData['route']['rad_admin_url']; ?>/sqllog/exportcsv?<?php echo htmlspecialchars($exportQuery); ?>">
                    <span data-uif-icon="download" aria-hidden="true"></span> Export CSV
                </a>
                <button type="button" class="uif-btn uif-btn-outline-danger" data-rad-open data-rad-target="#sqlPurgeModal">
                    <span data-uif-icon="trash" aria-hidden="true"></span> Purge Logs
                </button>
            </div>
            <?php if (!empty($dateOptions)) { ?>
            <div class="uif-col-12">
                <div class="rad-field-help uif-mb-1">Dates with SQL logs</div>
                <div class="uif-flex uif-flex-wrap uif-gap-2">
                    <?php foreach ($highlightDates as $dateOption) { 
                        $isSelected = $dateOption === $selectedDate;
                        $formatted = \DateTime::createFromFormat('Y-m-d', $dateOption);
                        $label = $formatted ? $formatted->format('M j') : $dateOption;
                    ?>
                    <button type="button"
                            class="uif-btn uif-btn-sm <?php echo $isSelected ? 'rad-btn-primary uif-text-white' : 'uif-btn-outline-neutral'; ?> sql-date-pill"
                            data-date="<?php echo htmlspecialchars($dateOption); ?>">
                        <?php echo htmlspecialchars($label); ?>
                    </button>
                    <?php } ?>
                    <?php if (count($dateOptions) > count($highlightDates)) { ?>
                        <span class="uif-text-muted uif-text-sm rad-align-self-center">
                            +<?php echo count($dateOptions) - count($highlightDates); ?> more
                        </span>
                    <?php } ?>
                </div>
            </div>
            <?php } ?>
        </form>
    </div>
</div>

<dialog class="rad-dialog" id="sqlPurgeModal" aria-labelledby="sqlPurgeModalLabel">
    <div class="rad-dialog-panel">
        <div class="rad-dialog-content">
            <form method="post" action="<?php echo $this->runData['route']['rad_admin_url']; ?>/sqllog/purge">
                <div class="rad-dialog-header">
                    <h5 class="rad-dialog-title" id="sqlPurgeModalLabel">Purge Old SQL Logs</h5>
                    <button type="button" class="rad-close" data-rad-close aria-label="Close"><span data-uif-icon="close" aria-hidden="true"></span></button>
                </div>
                <div class="uif-modal-body">
                    <p class="uif-text-muted uif-mb-3">Select a window to permanently delete SQL logs older than the chosen period.</p>
                    <div class="uif-mb-3">
                        <label for="sql-purge-window" class="uif-label">Remove logs older than</label>
                        <select class="uif-input" id="sql-purge-window" name="purge_window" required>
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
                    <div class="uif-alert uif-alert-warning rad-mb-0" id="sql-purge-warning">
                        Select a window to see what will be removed.
                    </div>
                </div>
                <div class="rad-dialog-footer">
                    <button type="button" class="uif-btn uif-btn-outline-neutral" data-rad-close>Cancel</button>
                    <button type="submit" class="uif-btn uif-btn-danger" id="sql-purge-confirm" disabled>
                        <span data-uif-icon="warning" aria-hidden="true"></span> Confirm Purge
                    </button>
                </div>
            </form>
        </div>
    </div>
</dialog>

<?php if (!empty($sqlLog)) { ?>
<div class="uif-form-grid-12 rad-grid rad-g-3 uif-mb-4">
    <div class="rad-col-md-3">
        <div class="uif-card uif-shadow-sm rad-border-0 rad-h-full">
            <div class="uif-card-body">
                <div class="uif-text-muted rad-text-uppercase uif-text-sm uif-mb-2">Total Queries</div>
                <div class="rad-display-6 rad-fw-semibold"><?php echo number_format($metrics['total']); ?></div>
                <div class="uif-text-muted uif-text-sm">Captured for <?php echo htmlspecialchars($selectedDate); ?></div>
            </div>
        </div>
    </div>
    <div class="rad-col-md-3">
        <div class="uif-card uif-shadow-sm rad-border-0 rad-h-full">
            <div class="uif-card-body">
                <div class="uif-text-muted rad-text-uppercase uif-text-sm uif-mb-2">Reads</div>
                <div class="rad-display-6 rad-fw-semibold uif-text-success"><?php echo number_format($metrics['reads']); ?></div>
                <div class="uif-text-muted uif-text-sm">SELECT statements</div>
            </div>
        </div>
    </div>
    <div class="rad-col-md-3">
        <div class="uif-card uif-shadow-sm rad-border-0 rad-h-full">
            <div class="uif-card-body">
                <div class="uif-text-muted rad-text-uppercase uif-text-sm uif-mb-2">Writes</div>
                <div class="rad-display-6 rad-fw-semibold uif-text-primary"><?php echo number_format($metrics['writes']); ?></div>
                <div class="uif-text-muted uif-text-sm">INSERT/UPDATE/DELETE</div>
            </div>
        </div>
    </div>
    <div class="rad-col-md-3">
        <div class="uif-card uif-shadow-sm rad-border-0 rad-h-full">
            <div class="uif-card-body">
                <div class="uif-text-muted rad-text-uppercase uif-text-sm uif-mb-2">Avg Parameters</div>
                <div class="rad-display-6 rad-fw-semibold"><?php echo number_format($metrics['avg_params'], 2); ?></div>
                <div class="uif-text-muted uif-text-sm">Per executed query</div>
            </div>
        </div>
    </div>
</div>

<div class="uif-form-grid-12 rad-grid rad-g-4 uif-mb-4">
    <div class="rad-col-lg-8">
        <div class="uif-card uif-shadow-sm rad-border-0 rad-h-full">
            <div class="uif-card-body">
                <div class="uif-flex uif-justify-between uif-items-center uif-mb-3">
                    <h5 class="uif-card-title rad-mb-0">Hourly Throughput</h5>
                    <span class="uif-badge uif-bg-surface rad-text-dark">queries/hour</span>
                </div>
                <canvas id="sqlHourlyChart" height="180"></canvas>
            </div>
        </div>
    </div>
    <div class="rad-col-lg-4">
        <div class="uif-card uif-shadow-sm rad-border-0 rad-h-full">
            <div class="uif-card-body">
                <h5 class="uif-card-title uif-mb-3">Query Mix</h5>
                <canvas id="sqlTypeChart" height="220"></canvas>
            </div>
        </div>
    </div>
</div>

<div class="uif-form-grid-12 rad-grid rad-g-4 uif-mb-4">
    <div class="rad-col-lg-5">
        <div class="uif-card uif-shadow-sm rad-border-0 rad-h-full">
            <div class="uif-card-body">
                <h5 class="uif-card-title uif-mb-3">Top Tables</h5>
                <?php if (!empty($topTables)) { ?>
                    <ul class="rad-list-group rad-list-group-flush">
                        <?php foreach ($topTables as $table) { ?>
                        <li class="rad-list-group-item uif-flex uif-justify-between uif-items-center">
                            <span class="rad-text-truncate" style="max-width: 230px;"><?php echo htmlspecialchars($table['table']); ?></span>
                            <span class="uif-badge rad-bg-primary-subtle uif-text-primary"><?php echo number_format($table['count']); ?></span>
                        </li>
                        <?php } ?>
                    </ul>
                <?php } else { ?>
                    <p class="uif-text-muted rad-mb-0">Insufficient data to rank tables.</p>
                <?php } ?>
            </div>
        </div>
    </div>
</div>

<div class="uif-card uif-shadow-sm rad-border-0">
    <div class="uif-card-body">
        <div class="uif-flex uif-flex-wrap uif-justify-between uif-items-center uif-mb-3">
            <h5 class="uif-card-title uif-mb-2">SQL Statement Details</h5>
            <div class="uif-flex uif-gap-2 uif-mb-2">
                <input aria-label="Search SQL log" type="search" id="sql-log-search" class="uif-input" placeholder="Search query or table…">
                <select id="sql-page-size" class="uif-input" style="width: 120px;" data-pref="<?php echo $perPagePref; ?>">
                    <?php foreach ([25, 50, 100, 200] as $size) { ?>
                        <option value="<?php echo $size; ?>" <?php echo $perPagePref === $size ? 'selected' : ''; ?>><?php echo $size; ?> / page</option>
                    <?php } ?>
                </select>
            </div>
        </div>
        <div class="uif-table-scroll">
            <table class="uif-table rad-table-striped rad-table-hover rad-align-middle" id="sql-log-table">
                <thead class="rad-table-head">
                    <tr>
                        <th class="uif-text-sm">Timestamp</th>
                        <th class="uif-text-sm">Query</th>
                        <th class="uif-text-sm">Type</th>
                        <th class="uif-text-sm">Table</th>
                        <th class="uif-text-sm uif-text-right">Parameters</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($sqlLog as $index => $entry) { 
                        $detailId = 'sql-log-detail-' . $index;
                        $params = $entry['params'] ?? [];
                        $paramCount = $entry['param_count'] ?? 0;
                        $primaryTable = $entry['primary_table'] ?? '';
                        $searchBlob = $entry['search_blob'] ?? '';
                    ?>
                    <tr class="sql-log-row" data-detail-id="<?php echo $detailId; ?>" data-search="<?php echo htmlspecialchars($searchBlob, ENT_QUOTES); ?>">
                        <td class="uif-text-sm rad-text-nowrap">
                            <button class="uif-btn rad-btn-link uif-btn-sm uif-p-0 rad-me-2 sql-log-toggle rad-collapsed" type="button"
                                    data-rad-toggle="disclosure" data-rad-target="#<?php echo $detailId; ?>"
                                    aria-expanded="false" aria-controls="<?php echo $detailId; ?>">
                                <span data-uif-icon="chevron-down" aria-hidden="true"></span>
                            </button>
                            <div class="rad-fw-semibold"><?php echo htmlspecialchars($entry['timestamp']); ?></div>
                        </td>
                        <td class="uif-text-sm rad-text-truncate" style="max-width: 340px;" title="<?php echo htmlspecialchars($entry['query']); ?>">
                            <?php echo htmlspecialchars($entry['query']); ?>
                        </td>
                        <td class="uif-text-sm">
                            <span class="uif-badge rad-bg-secondary-subtle uif-text-muted rad-text-uppercase"><?php echo htmlspecialchars($entry['query_type']); ?></span>
                        </td>
                        <td class="uif-text-sm">
                            <?php if ($primaryTable) { ?>
                                <span class="rad-fw-semibold"><?php echo htmlspecialchars($primaryTable); ?></span>
                            <?php } else { ?>
                                <span class="uif-text-muted">n/a</span>
                            <?php } ?>
                        </td>
                        <td class="uif-text-sm uif-text-right">
                            <?php echo $paramCount ? $paramCount . ' values' : '-'; ?>
                        </td>
                    </tr>
                    <tr class="sql-log-detail rad-collapse uif-bg-muted" id="<?php echo $detailId; ?>" hidden>
                        <td colspan="5" class="rad-border-top">
                            <div class="uif-form-grid-12 rad-grid rad-g-4 uif-text-sm uif-py-3">
                                <div class="rad-col-md-7">
                                    <div class="rad-text-uppercase uif-text-muted uif-text-sm uif-mb-2">Statement</div>
                                    <pre class="rad-bg-dark rad-text-light uif-rounded uif-p-3 rad-mb-0" style="white-space: pre-wrap;"><?php echo htmlspecialchars($entry['query']); ?></pre>
                                </div>
                                <div class="rad-col-md-5">
                                    <div class="uif-flex uif-justify-between uif-items-center uif-mb-2">
                                        <span class="rad-text-uppercase uif-text-muted uif-text-sm">Parameters</span>
                                        <span class="uif-badge uif-bg-surface rad-text-dark"><?php echo $paramCount; ?></span>
                                    </div>
                                    <?php if ($paramCount) { ?>
                                        <ul class="rad-list-group rad-list-group-flush">
                                            <?php foreach ($params as $key => $value) { 
                                                $displayValue = is_scalar($value) ? $value : json_encode($value);
                                            ?>
                                            <li class="rad-list-group-item uif-flex uif-justify-between uif-items-start">
                                                <span class="rad-fw-semibold rad-me-2"><?php echo htmlspecialchars((string)$key); ?></span>
                                                <span class="rad-text-break uif-text-muted"><?php echo htmlspecialchars((string)$displayValue); ?></span>
                                            </li>
                                            <?php } ?>
                                        </ul>
                                    <?php } else { ?>
                                        <p class="uif-text-muted rad-mb-0">No bound parameters.</p>
                                    <?php } ?>
                                </div>
                            </div>
                        </td>
                    </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>
        <div class="uif-flex uif-justify-between uif-items-center uif-mt-3" id="sql-log-pagination">
            <div class="uif-text-sm uif-text-muted" id="sql-log-count"></div>
            <div class="rad-btn-group" role="group" aria-label="Pagination controls">
                <button class="uif-btn uif-btn-outline-neutral uif-btn-sm" id="sql-prev-page">Prev</button>
                <button class="uif-btn uif-btn-outline-neutral uif-btn-sm" id="sql-next-page">Next</button>
            </div>
        </div>
    </div>
</div>

<?php } else { ?>
<div class="rad-my-5 rad-py-5 uif-text-center">
    <img src="<?php echo $this->runData['route']['rad_assets_url'];?>/img/no-sql-log.svg" alt="No SQL log yet today." height="200">
    <h2 class="rad-h4 uif-mt-3 uif-text-center">No SQL activity for the selected date.</h2>
    <p class="uif-text-muted">Choose a different day from the filter above.</p>
</div>
<?php } ?>

<style>
.sql-log-toggle .rad-bi {
    transition: transform 0.2s ease;
}
.sql-log-toggle:not(.rad-collapsed) .rad-bi {
    transform: rotate(180deg);
}
</style>

<script>
(function() {
    const hourlyData = <?php echo json_encode($hourlyChart); ?>;
    const typeData = <?php echo json_encode($typeChart); ?>;
    const availableDates = <?php echo json_encode($dateOptions); ?>;
    const availableSet = new Set(availableDates);
    const dateInput = document.getElementById('sql-log-date');
    let lastValidDate = dateInput ? dateInput.value : '';

    if (dateInput) {
        dateInput.addEventListener('input', enforceDate);
        dateInput.addEventListener('change', enforceDate);
        document.querySelectorAll('.sql-date-pill').forEach(btn => {
            btn.addEventListener('click', () => {
                dateInput.value = btn.dataset.date;
                dateInput.form.submit();
            });
        });
    }

    const purgeSelect = document.getElementById('sql-purge-window');
    const purgeWarning = document.getElementById('sql-purge-warning');
    const purgeConfirm = document.getElementById('sql-purge-confirm');
    if (purgeSelect && purgeWarning && purgeConfirm) {
        purgeSelect.addEventListener('change', function() {
            const label = this.options[this.selectedIndex]?.text || '';
            if (label) {
                purgeWarning.textContent = 'This will delete SQL logs ' + label.toLowerCase() + '. This action cannot be undone.';
                purgeConfirm.disabled = false;
            } else {
                purgeWarning.textContent = 'Select a window to see what will be removed.';
                purgeConfirm.disabled = true;
            }
        });
    }

    function enforceDate(event) {
        const value = event.target.value;
        if (value && availableSet.has(value)) {
            lastValidDate = value;
            event.target.setCustomValidity('');
            return;
        }
        if (!value) { return; }
        event.target.value = lastValidDate;
        event.target.setCustomValidity('Select a date that has SQL log data.');
        event.target.reportValidity();
        setTimeout(() => event.target.setCustomValidity(''), 2500);
    }

    if (hourlyData.labels && hourlyData.labels.length) {
        const ctx = document.getElementById('sqlHourlyChart');
        if (ctx) {
            window.RadAdminCharts.render(ctx, {
                type: 'line',
                data: {
                    labels: hourlyData.labels,
                    datasets: [{
                        label: 'Queries',
                        borderColor: '#0d6efd',
                        backgroundColor: 'rgba(13,110,253,0.15)',
                        data: hourlyData.counts,
                        tension: 0.3,
                        fill: true
                    }]
                },
                options: {
                    scales: { y: { beginAtZero: true } },
                    plugins: { legend: { display: false } }
                }
            });
        }
    }

    if (typeData.labels && typeData.labels.length) {
        const ctxType = document.getElementById('sqlTypeChart');
        if (ctxType) {
            window.RadAdminCharts.render(ctxType, {
                type: 'doughnut',
                data: {
                    labels: typeData.labels,
                    datasets: [{
                        data: typeData.counts,
                        backgroundColor: ['#0d6efd', '#6610f2', '#198754', '#ffc107', '#dc3545', '#0dcaf0', '#adb5bd']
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

    const table = document.getElementById('sql-log-table');
    if (!table) { return; }
    const rows = Array.from(table.querySelectorAll('tr.sql-log-row'));
    const detailMap = new Map();
    rows.forEach(row => {
        const detailId = row.dataset.detailId;
        const detailRow = document.getElementById(detailId);
        if (detailRow) {
            detailMap.set(row, detailRow);
        }
    });

    const pageSizeSelect = document.getElementById('sql-page-size');
    const searchInput = document.getElementById('sql-log-search');
    const prevBtn = document.getElementById('sql-prev-page');
    const nextBtn = document.getElementById('sql-next-page');
    const countLabel = document.getElementById('sql-log-count');
    let filteredRows = rows.slice();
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

        rows.forEach(row => row.classList.add('uif-hidden'));
        detailMap.forEach(detail => detail.classList.add('uif-hidden'));
        filteredRows.slice(start, end).forEach(row => {
            row.classList.remove('uif-hidden');
            const detail = detailMap.get(row);
            if (detail) {
                detail.classList.remove('uif-hidden');
            }
        });

        countLabel.textContent = total
            ? `Showing ${start + 1}-${Math.min(end, total)} of ${total} queries`
            : 'No matching queries';

        prevBtn.disabled = currentPage === 1;
        nextBtn.disabled = currentPage === totalPages || total === 0;
    }

    function applyFilters() {
        const query = (searchInput.value || '').toLowerCase();
        filteredRows = rows.filter(row => {
            const haystack = (row.dataset.search || row.textContent || '').toLowerCase();
            return haystack.includes(query);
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
})();
</script>
