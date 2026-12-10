<?php
$accessLog = $this->runData['data']['accesslog'];
$requestGroups = $this->runData['data']['request_groups'];
$metrics = $this->runData['data']['metrics'];
$hourlyChart = $this->runData['data']['hourly_chart'];
$topEndpoints = $this->runData['data']['top_endpoints'];
$selectedDate = $this->runData['data']['selected_date'];
$availableDates = $this->runData['data']['date_options'] ?? [];
$highlightDates = array_slice($availableDates, 0, 12);
$maxDate = $availableDates[0] ?? $selectedDate;
$minDate = $availableDates[array_key_last($availableDates)] ?? $selectedDate;
$entryLimit = (int)($this->runData['data']['entry_limit'] ?? 0);
$filters = $this->runData['data']['filters'] ?? ['date' => $selectedDate];
$rangeDays = (int)($filters['range_days'] ?? 1);
$hourFilter = $filters['hour'] ?? '';
$searchQuery = $filters['q'] ?? '';
$perPagePref = (int)($this->runData['data']['per_page_pref'] ?? 25);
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

<div class="uif-card uif-mb-4">
    <div class="uif-card-body">
        <form class="uif-form-grid-12 rad-grid rad-g-3 uif-items-end">
            <div class="rad-col-md-4">
                <label for="log-date" class="uif-label">Select Date</label>
                <input type="date"
                       name="date"
                       id="log-date"
                       class="uif-input"
                       value="<?php echo htmlspecialchars($selectedDate); ?>"
                       min="<?php echo htmlspecialchars($minDate); ?>"
                       max="<?php echo htmlspecialchars($maxDate); ?>">
            </div>
            <div class="rad-col-md-2">
                <label for="access-filter-range-days" class="uif-label">Last N days</label>
                <select class="uif-input" id="access-filter-range-days" name="range_days">
                    <?php foreach ([1, 3, 7, 14, 30] as $opt) { ?>
                        <option value="<?php echo $opt; ?>" <?php echo $rangeDays === $opt ? 'selected' : ''; ?>><?php echo $opt; ?></option>
                    <?php } ?>
                </select>
            </div>
            <div class="rad-col-md-2">
                <label for="access-filter-hour" class="uif-label">Hour</label>
                <select class="uif-input" id="access-filter-hour" name="hour">
                    <option value="">All</option>
                    <?php for ($h = 0; $h < 24; $h++) { ?>
                        <?php $label = sprintf('%02d:00', $h); ?>
                        <option value="<?php echo $h; ?>" <?php echo ((string)$hourFilter === (string)$h) ? 'selected' : ''; ?>><?php echo $label; ?></option>
                    <?php } ?>
                </select>
            </div>
            <div class="rad-col-md-4">
                <label for="access-filter-q" class="uif-label">Search</label>
                <input type="text" id="access-filter-q" name="q" class="uif-input" placeholder="URI, user, IP, session" value="<?php echo htmlspecialchars($searchQuery); ?>">
            </div>
            <div class="rad-col-md-2 uif-flex uif-gap-2">
                <button type="submit" class="uif-btn rad-btn-primary uif-w-full"><span class="rad-me-1" data-uif-icon="repeat" aria-hidden="true"></span>Load</button>
                <?php if ($hasFilters) { ?>
                    <a href="<?php echo $this->runData['route']['rad_admin_url']; ?>/accesslog/view" class="uif-btn uif-btn-outline-neutral uif-w-full">Reset</a>
                <?php } ?>
            </div>
            <div class="rad-col-md-3 rad-ms-auto uif-text-right uif-flex rad-justify-content-end uif-gap-2">
                <a class="uif-btn uif-btn-outline-neutral" href="<?php echo $this->runData['route']['rad_admin_url']; ?>/accesslog/exportcsv?<?php echo htmlspecialchars($exportQuery); ?>">
                    <span data-uif-icon="download" aria-hidden="true"></span> Export CSV
                </a>
                <button type="button" class="uif-btn uif-btn-outline-danger" data-rad-open data-rad-target="#accessPurgeModal">
                    <span data-uif-icon="trash" aria-hidden="true"></span> Purge Logs
                </button>
            </div>
            <?php if (!empty($availableDates)) { ?>
            <div class="uif-col-12">
                <div class="rad-field-help uif-mb-1">Dates with access logs</div>
                <div class="uif-flex uif-flex-wrap uif-gap-2">
                    <?php foreach ($highlightDates as $dateOption) { 
                        $isSelected = $dateOption === $selectedDate;
                        $formatted = \DateTime::createFromFormat('Y-m-d', $dateOption);
                        $label = $formatted ? $formatted->format('M j') : $dateOption;
                    ?>
                    <button type="button"
                            class="uif-btn uif-btn-sm <?php echo $isSelected ? 'rad-btn-primary uif-text-white' : 'uif-btn-outline-neutral'; ?> access-date-pill"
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

<dialog class="rad-dialog" id="accessPurgeModal" aria-labelledby="accessPurgeModalLabel">
    <div class="rad-dialog-panel">
        <div class="rad-dialog-content">
            <form method="post" action="<?php echo $this->runData['route']['rad_admin_url']; ?>/accesslog/purge">
                <div class="rad-dialog-header">
                    <h5 class="rad-dialog-title" id="accessPurgeModalLabel">Purge Old Access Logs</h5>
                    <button type="button" class="rad-close" data-rad-close aria-label="Close"><span data-uif-icon="close" aria-hidden="true"></span></button>
                </div>
                <div class="uif-modal-body">
                    <p class="uif-text-muted uif-mb-3">Select a window to permanently delete access logs older than the chosen period.</p>
                    <div class="uif-mb-3">
                        <label for="access-purge-window" class="uif-label">Remove logs older than</label>
                        <select class="uif-input" id="access-purge-window" name="purge_window" required>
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
                    <div class="uif-alert uif-alert-warning rad-mb-0" id="access-purge-warning">
                        Select a window to see what will be removed.
                    </div>
                </div>
                <div class="rad-dialog-footer">
                    <button type="button" class="uif-btn uif-btn-outline-neutral" data-rad-close>Cancel</button>
                    <button type="submit" class="uif-btn uif-btn-danger" id="access-purge-confirm" disabled>
                        <span data-uif-icon="warning" aria-hidden="true"></span> Confirm Purge
                    </button>
                </div>
            </form>
        </div>
    </div>
</dialog>

<?php if (!empty($requestGroups)) { ?>
<div class="uif-form-grid-12 rad-grid rad-g-3 uif-mb-4">
    <div class="rad-col-md-4">
        <div class="uif-card uif-shadow-sm rad-border-0 rad-h-full">
            <div class="uif-card-body">
                <div class="uif-text-muted rad-text-uppercase uif-text-sm uif-mb-2">Requests</div>
                <div class="rad-display-6 rad-fw-semibold"><?php echo number_format($metrics['requests']); ?></div>
                <div class="uif-text-muted uif-text-sm">Total hits for <?php echo htmlspecialchars($selectedDate); ?></div>
            </div>
        </div>
    </div>
    <div class="rad-col-md-4">
        <div class="uif-card uif-shadow-sm rad-border-0 rad-h-full">
            <div class="uif-card-body">
                <div class="uif-text-muted rad-text-uppercase uif-text-sm uif-mb-2">Avg. Execution Time</div>
                <div class="rad-display-6 rad-fw-semibold"><?php echo number_format($metrics['avg_time'], 4); ?>s</div>
                <div class="uif-text-muted uif-text-sm">Across all tracked requests</div>
            </div>
        </div>
    </div>
    <div class="rad-col-md-4">
        <div class="uif-card uif-shadow-sm rad-border-0 rad-h-full">
            <div class="uif-card-body">
                <div class="uif-text-muted rad-text-uppercase uif-text-sm uif-mb-2">Unique IPs</div>
                <div class="rad-display-6 rad-fw-semibold"><?php echo number_format($metrics['unique_ips']); ?></div>
                <div class="uif-text-muted uif-text-sm">Distinct sources generating traffic</div>
            </div>
        </div>
    </div>
</div>

<div class="uif-form-grid-12 rad-grid rad-g-4 uif-mb-4">
    <div class="rad-col-lg-8">
        <div class="uif-card rad-h-full uif-shadow-sm rad-border-0">
            <div class="uif-card-body">
                <div class="uif-flex uif-justify-between uif-items-center uif-mb-3">
                    <h5 class="uif-card-title rad-mb-0">Requests & Response Time</h5>
                    <span class="uif-badge uif-bg-surface rad-text-dark">hourly</span>
                </div>
                <canvas id="trafficChart" height="180"></canvas>
            </div>
        </div>
    </div>
    <div class="rad-col-lg-4">
        <div class="uif-card rad-h-full uif-shadow-sm rad-border-0">
            <div class="uif-card-body">
                <h5 class="uif-card-title uif-mb-3">Top Endpoints</h5>
                <?php if (!empty($topEndpoints)) { ?>
                    <ul class="rad-list-group rad-list-group-flush">
                        <?php foreach ($topEndpoints as $endpoint) { ?>
                            <li class="rad-list-group-item uif-flex uif-flex-col">
                                <div class="rad-fw-semibold rad-text-truncate" title="<?php echo htmlspecialchars($endpoint['uri']); ?>">
                                    <?php echo htmlspecialchars($endpoint['uri']); ?>
                                </div>
                                <div class="uif-flex uif-justify-between uif-text-muted uif-text-sm">
                                    <span><?php echo number_format($endpoint['count']); ?> hits</span>
                                    <span><?php echo number_format($endpoint['avg_time'], 4); ?>s avg</span>
                                </div>
                            </li>
                        <?php } ?>
                    </ul>
                <?php } else { ?>
                    <p class="uif-text-muted rad-mb-0">No endpoint data available.</p>
                <?php } ?>
            </div>
        </div>
    </div>
</div>

<div class="uif-card uif-shadow-sm rad-border-0">
    <div class="uif-card-body">
        <div class="uif-flex uif-flex-wrap uif-justify-between uif-items-center uif-mb-3">
            <h5 class="uif-card-title uif-mb-2">Request Details</h5>
            <div class="uif-flex uif-gap-2 uif-mb-2">
                <input type="search" id="log-search" aria-label="Filter displayed access log entries" class="uif-input" placeholder="Search logs…">
                <select id="page-size" aria-label="Log entries per page" class="uif-input" style="width: 120px;" data-pref="<?php echo $perPagePref; ?>">
                    <?php foreach ([25, 50, 100, 200] as $size) { ?>
                        <option value="<?php echo $size; ?>" <?php echo $perPagePref === $size ? 'selected' : ''; ?>><?php echo $size; ?> / page</option>
                    <?php } ?>
                </select>
            </div>
        </div>
        <div class="uif-table-scroll">
            <table class="uif-table rad-table-striped rad-table-hover rad-align-middle" id="access-log-table">
                <thead class="rad-table-head">
                    <tr>
                        <th class="uif-text-sm">Timestamp</th>
                        <th class="uif-text-sm">Request</th>
                        <th class="uif-text-sm">User</th>
                        <th class="uif-text-sm">Assets</th>
                        <th class="uif-text-sm uif-text-right">Execution Time (s)</th>
                    </tr>
                </thead>
                <tbody>
                    <?php 
                    foreach ($requestGroups as $rowIndex => $group) {
                        $parent = $group['parent'] ?? null;
                        $children = $group['children'] ?? [];
                        $primary = $parent ?? ($children[0] ?? []);
                        $detailId = 'log-detail-' . $rowIndex;
                        $userAgentRaw = $primary['user_agent'] ?? '';
                        preg_match('/\(([^)]+)\)/', $userAgentRaw, $osInfo);
                        preg_match('/(Chrome|Firefox|Safari|Edge)\/([\d\.]+)/', $userAgentRaw, $browserInfo);
                        $userAgentPretty = [];
                        if (!empty($osInfo[1])) {
                            $userAgentPretty[] = $osInfo[1];
                        }
                        if (!empty($browserInfo[1])) {
                            $userAgentPretty[] = $browserInfo[1] . ' ' . ($browserInfo[2] ?? '');
                        }
                        $uaLabel = $userAgentPretty ? implode(' • ', $userAgentPretty) : $userAgentRaw;
                        $queryString = $primary['query_string'] ?? '';
                        $methodLabel = strtoupper($primary['method'] ?? 'GET');
                        $assetSummaryParts = [];
                        if (!empty($group['asset_types'])) {
                            foreach ($group['asset_types'] as $label => $count) {
                                $assetSummaryParts[] = $count . ' ' . $label;
                            }
                        }
                        $searchPieces = [
                            $primary['timestamp'] ?? '',
                            $primary['ip'] ?? '',
                            $primary['uri'] ?? '',
                            $primary['path'] ?? '',
                            $queryString,
                            $primary['user_agent'] ?? '',
                            $primary['user_label'] ?? '',
                            $primary['user_id'] ?? '',
                        ];
                        foreach ($children as $child) {
                            $searchPieces[] = $child['uri'] ?? '';
                        }
                        $searchAttr = strtolower(implode(' ', array_filter($searchPieces, static function ($item) {
                            return $item !== '';
                        })));
                        $userLabel = $primary['user_label'] ?? 'Guest';
                        $username = $primary['username'] ?? '';
                        $childCount = $group['child_count'] ?? count($children);
                        $isAssetOnly = !$parent;
                    ?>
                    <tr class="log-row-summary" data-detail-id="<?php echo $detailId; ?>" data-search="<?php echo htmlspecialchars($searchAttr, ENT_QUOTES); ?>">
                        <td class="uif-text-sm rad-text-nowrap">
                            <button class="uif-btn rad-btn-link uif-btn-sm uif-p-0 rad-me-2 log-toggle rad-collapsed" type="button"
                                    data-rad-toggle="disclosure" data-rad-target="#<?php echo $detailId; ?>"
                                    aria-expanded="false" aria-label="Request details at <?php echo htmlspecialchars($primary['timestamp'] ?? '', ENT_QUOTES, 'UTF-8'); ?>" aria-controls="<?php echo $detailId; ?>">
                                <span data-uif-icon="chevron-down" aria-hidden="true"></span>
                            </button>
                            <div class="rad-fw-semibold"><?php echo htmlspecialchars($primary['timestamp'] ?? ''); ?></div>
                            <div class="uif-text-muted uif-text-sm"><?php echo htmlspecialchars($primary['ip'] ?? ''); ?></div>
                        </td>
                        <td class="uif-text-sm">
                            <div class="uif-flex uif-items-center uif-gap-2">
                                <span class="uif-badge rad-text-uppercase rad-bg-primary-subtle uif-text-primary rad-fw-semibold"><?php echo htmlspecialchars($methodLabel); ?></span>
                                <div class="rad-text-truncate" style="max-width: 260px;">
                                    <span class="rad-fw-semibold"><?php echo htmlspecialchars($primary['path'] ?? $primary['uri'] ?? '/'); ?></span>
                                    <?php if ($queryString !== '') { ?>
                                        <span class="uif-text-muted">?<?php echo htmlspecialchars($queryString); ?></span>
                                    <?php } ?>
                                    <?php if ($isAssetOnly) { ?>
                                        <span class="uif-badge rad-bg-warning-subtle uif-text-warning rad-ms-1">asset</span>
                                    <?php } ?>
                                </div>
                                <a href="<?php echo htmlspecialchars($primary['full_url'] ?? $primary['uri'] ?? '#'); ?>" class="rad-text-decoration-none" target="_blank" rel="noopener" title="Open request">
                                    <span data-uif-icon="external-link" aria-hidden="true"></span>
                                </a>
                            </div>
                        </td>
                        <td class="uif-text-sm">
                            <div class="uif-flex uif-items-center uif-gap-2">
                                <div class="rad-fw-semibold rad-mb-0"><?php echo htmlspecialchars($userLabel); ?></div>
                                <?php if (!empty($primary['user_id'])) { ?>
                                    <span class="uif-badge uif-bg-surface rad-text-dark uif-border">#<?php echo (int)$primary['user_id']; ?></span>
                                <?php } ?>
                            </div>
                            <div class="uif-text-muted uif-text-sm">
                                <?php if ($username) { ?>
                                    <span class="rad-me-2 uif-text-muted">@<?php echo htmlspecialchars($username); ?></span>
                                <?php } ?>
                                <span class="rad-text-truncate rad-d-inline-block" style="max-width: 200px;"><?php echo htmlspecialchars($uaLabel); ?></span>
                            </div>
                        </td>
                        <td class="uif-text-sm">
                            <?php if ($childCount) { ?>
                                <div class="rad-fw-semibold"><?php echo (int)$childCount; ?> dependent</div>
                                <?php if ($assetSummaryParts) { ?>
                                    <div class="uif-text-muted uif-text-sm"><?php echo htmlspecialchars(implode(', ', $assetSummaryParts)); ?></div>
                                <?php } ?>
                            <?php } else { ?>
                                <span class="uif-text-muted">-</span>
                            <?php } ?>
                        </td>
                        <td class="uif-text-sm uif-text-right"><?php echo number_format($primary['execution_time'] ?? 0, 4); ?></td>
                    </tr>
                    <tr class="log-row-detail rad-collapse uif-bg-muted" id="<?php echo $detailId; ?>" hidden>
                        <td colspan="5" class="rad-border-top">
                            <div class="uif-form-grid-12 rad-grid rad-g-4 uif-text-sm uif-py-3">
                                <?php if ($isAssetOnly) { ?>
                                    <div class="uif-col-12">
                                        <div class="uif-alert uif-alert-warning uif-py-2 rad-mb-0">
                                            Asset request captured without a preceding page view (possibly due to caching or CDN prefetch).
                                        </div>
                                    </div>
                                <?php } ?>
                                <div class="rad-col-md-4">
                                    <div class="rad-text-uppercase uif-text-muted uif-text-sm uif-mb-1">Full URL</div>
                                    <div class="rad-text-break">
                                        <a href="<?php echo htmlspecialchars($primary['full_url'] ?? '#'); ?>" target="_blank" rel="noopener">
                                            <?php echo htmlspecialchars($primary['full_url'] ?? $primary['uri'] ?? ''); ?>
                                        </a>
                                    </div>
                                    <?php if (!empty($primary['fragment'])) { ?>
                                        <div class="uif-text-muted uif-mt-2">Fragment: <span class="rad-fw-semibold">#<?php echo htmlspecialchars($primary['fragment']); ?></span></div>
                                    <?php } ?>
                                    <div class="uif-mt-3">
                                        <div class="rad-text-uppercase uif-text-muted uif-text-sm">Execution</div>
                                        <div class="rad-fw-semibold"><?php echo number_format($primary['execution_time'] ?? 0, 4); ?> seconds</div>
                                        <?php if ($childCount) { ?>
                                            <div class="uif-text-muted uif-text-sm">Dependencies: <?php echo (int)$childCount; ?></div>
                                        <?php } ?>
                                    </div>
                                </div>
                                <div class="rad-col-md-4">
                                    <div class="rad-text-uppercase uif-text-muted uif-text-sm uif-mb-2">Query Parameters</div>
                                    <?php if (!empty($primary['query_params'])) { ?>
                                        <ul class="rad-list-unstyled rad-mb-0">
                                            <?php foreach ($primary['query_params'] as $paramKey => $paramValue) { 
                                                $displayValue = is_array($paramValue) ? json_encode($paramValue) : (string)$paramValue;
                                            ?>
                                                <li class="uif-mb-1">
                                                    <span class="rad-fw-semibold"><?php echo htmlspecialchars($paramKey); ?></span>
                                                    <span class="uif-text-muted">= <?php echo htmlspecialchars($displayValue); ?></span>
                                                </li>
                                            <?php } ?>
                                        </ul>
                                    <?php } else { ?>
                                        <p class="uif-text-muted rad-mb-0">No query parameters supplied.</p>
                                    <?php } ?>
                                </div>
                                <div class="rad-col-md-4">
                                    <div class="rad-text-uppercase uif-text-muted uif-text-sm uif-mb-1">Client Context</div>
                                    <div class="uif-mb-2"><span class="uif-text-muted">IP:</span> <span class="rad-fw-semibold"><?php echo htmlspecialchars($primary['ip'] ?? ''); ?></span></div>
                                    <div class="uif-mb-2">
                                        <span class="uif-text-muted">User:</span>
                                        <?php if (!empty($primary['user_id'])) { ?>
                                            <span class="rad-fw-semibold"><?php echo htmlspecialchars($userLabel); ?></span>
                                            <span class="uif-badge rad-bg-secondary-subtle uif-text-muted rad-ms-2">#<?php echo (int)$primary['user_id']; ?></span>
                                        <?php } else { ?>
                                            <span class="rad-fw-semibold">Guest (not signed in)</span>
                                        <?php } ?>
                                    </div>
                                    <?php if ($username) { ?>
                                        <div class="uif-mb-2"><span class="uif-text-muted">Username:</span> <span class="rad-fw-semibold"><?php echo htmlspecialchars($username); ?></span></div>
                                    <?php } ?>
                                    <?php if (!empty($primary['referrer'])) { ?>
                                        <div class="uif-mb-2"><span class="uif-text-muted">Referrer:</span> <span class="rad-text-break"><?php echo htmlspecialchars($primary['referrer']); ?></span></div>
                                    <?php } ?>
                                    <div class="uif-text-muted uif-text-sm uif-mb-1">User Agent</div>
                                    <div class="uif-border uif-rounded uif-bg-elevated uif-p-2 rad-text-break"><?php echo htmlspecialchars($primary['user_agent'] ?? ''); ?></div>
                                </div>
                                <div class="uif-col-12">
                                    <div class="uif-flex uif-justify-between uif-items-center uif-mb-2">
                                        <div class="rad-text-uppercase uif-text-muted uif-text-sm">Dependent Requests</div>
                                        <span class="uif-badge uif-bg-surface rad-text-dark"><?php echo (int)$childCount; ?> assets</span>
                                    </div>
                                    <?php if (!empty($children)) { ?>
                                        <div class="uif-table-scroll">
                                            <table class="uif-table rad-table-sm rad-table-striped rad-align-middle">
                                                <thead>
                                                    <tr>
                                                        <th>Type</th>
                                                        <th>URI</th>
                                                        <th>Method</th>
                                                        <th class="uif-text-right">Exec (s)</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <?php foreach ($children as $child) { 
                                                        $childQuery = $child['query_string'] ?? '';
                                                        $childType = $child['asset_type'] ?? '';
                                                    ?>
                                                    <tr>
                                                        <td><?php echo htmlspecialchars($childType); ?></td>
                                                        <td>
                                                            <div class="rad-text-truncate" style="max-width: 320px;">
                                                                <span class="rad-fw-semibold"><?php echo htmlspecialchars($child['path'] ?? $child['uri'] ?? ''); ?></span>
                                                                <?php if ($childQuery !== '') { ?>
                                                                    <span class="uif-text-muted">?<?php echo htmlspecialchars($childQuery); ?></span>
                                                                <?php } ?>
                                                            </div>
                                                        </td>
                                                        <td><?php echo htmlspecialchars(strtoupper($child['method'] ?? 'GET')); ?></td>
                                                        <td class="uif-text-right"><?php echo number_format($child['execution_time'] ?? 0, 4); ?></td>
                                                    </tr>
                                                    <?php } ?>
                                                </tbody>
                                            </table>
                                        </div>
                                    <?php } else { ?>
                                        <p class="uif-text-muted rad-mb-0">No dependent assets captured for this request.</p>
                                    <?php } ?>
                                </div>
                            </div>
                        </td>
                    </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>
        <div class="uif-flex uif-justify-between uif-items-center uif-mt-3" id="log-pagination">
            <div class="uif-text-sm uif-text-muted" id="log-count"></div>
            <div class="rad-btn-group" role="group" aria-label="Pagination controls">
                <button class="uif-btn uif-btn-outline-neutral uif-btn-sm" id="prev-page">Prev</button>
                <button class="uif-btn uif-btn-outline-neutral uif-btn-sm" id="next-page">Next</button>
            </div>
        </div>
    </div>
</div>

<?php } else { ?>
<div class="rad-my-5 rad-py-5 uif-text-center">
    <img src="<?php echo $this->runData['route']['rad_assets_url'];?>/img/no-access-log.svg" alt="No access log for this date." height="200">
    <h2 class="rad-h4 uif-mt-3 uif-text-center">No access log for the selected date.</h2>
    <p class="uif-text-muted">Choose a different day from the filter above.</p>
</div>
<?php } ?>

<style>
.log-toggle .rad-bi {
    transition: transform 0.2s ease;
}
.log-toggle:not(.rad-collapsed) .rad-bi {
    transform: rotate(180deg);
}
</style>

<script>
(function() {
    const hourlyData = <?php echo json_encode($hourlyChart); ?>;
    const dateInput = document.getElementById('log-date');
    const availableDates = <?php echo json_encode($availableDates); ?>;
    const availableSet = new Set(availableDates);
    let lastValidDate = dateInput ? dateInput.value : '';

    if (dateInput) {
        dateInput.addEventListener('input', enforceAvailableDates);
        dateInput.addEventListener('change', enforceAvailableDates);
        document.querySelectorAll('.access-date-pill').forEach(btn => {
            btn.addEventListener('click', () => {
                dateInput.value = btn.dataset.date;
                dateInput.form.submit();
            });
        });
    }

    function enforceAvailableDates(event) {
        const value = event.target.value;
        if (value === '') { return; }
        if (availableSet.has(value)) {
            lastValidDate = value;
            event.target.setCustomValidity('');
            return;
        }
        event.target.value = lastValidDate;
        event.target.setCustomValidity('Select a date that has access log data.');
        event.target.reportValidity();
        setTimeout(() => event.target.setCustomValidity(''), 2500);
    }

    if (hourlyData.labels && hourlyData.labels.length) {
        const ctx = document.getElementById('trafficChart');
        if (ctx) {
            window.RadAdminCharts.render(ctx, {
                type: 'bar',
                data: {
                    labels: hourlyData.labels,
                    datasets: [
                        {
                            label: 'Requests',
                            backgroundColor: 'rgba(13,110,253,0.6)',
                            borderColor: 'rgba(13,110,253,1)',
                            borderWidth: 1,
                            data: hourlyData.requests
                        },
                        {
                            label: 'Avg Time (s)',
                            type: 'line',
                            borderColor: '#ffc107',
                            backgroundColor: 'rgba(255,193,7,0.2)',
                            yAxisID: 'y1',
                            data: hourlyData.avg_time
                        }
                    ]
                },
                options: {
                    scales: {
                        y: { beginAtZero: true, title: { display: true, text: 'Requests' } },
                        y1: { beginAtZero: true, position: 'right', grid: { drawOnChartArea: false }, title: { display: true, text: 'Seconds' } }
                    },
                    interaction: { mode: 'index', intersect: false },
                    plugins: {
                        legend: { display: true }
                    }
                }
            });
        }
    }

    const purgeSelect = document.getElementById('access-purge-window');
    const purgeWarning = document.getElementById('access-purge-warning');
    const purgeConfirm = document.getElementById('access-purge-confirm');
    if (purgeSelect && purgeWarning && purgeConfirm) {
        purgeSelect.addEventListener('change', function() {
            const label = this.options[this.selectedIndex]?.text || '';
            if (label) {
                purgeWarning.textContent = 'This will delete access logs ' + label.toLowerCase() + '. This action cannot be undone.';
                purgeConfirm.disabled = false;
            } else {
                purgeWarning.textContent = 'Select a window to see what will be removed.';
                purgeConfirm.disabled = true;
            }
        });
    }

    const table = document.getElementById('access-log-table');
    if (!table) { return; }
    const tableBody = table.querySelector('tbody');
    const summaryRows = Array.from(tableBody.querySelectorAll('tr.log-row-summary'));
    const detailMap = new Map();
    summaryRows.forEach(row => {
        const detailId = row.dataset.detailId;
        if (detailId) {
            const detailRow = tableBody.querySelector('#' + detailId);
            if (detailRow) {
                detailMap.set(row, detailRow);
            }
        }
    });
    let filteredRows = summaryRows.slice();
    const pageSizeSelect = document.getElementById('page-size');
    const searchInput = document.getElementById('log-search');
    const prevBtn = document.getElementById('prev-page');
    const nextBtn = document.getElementById('next-page');
    const countLabel = document.getElementById('log-count');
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

        summaryRows.forEach(row => row.classList.add('uif-hidden'));
        detailMap.forEach(detail => detail.classList.add('uif-hidden'));

        filteredRows.slice(start, end).forEach(row => {
            row.classList.remove('uif-hidden');
            const detail = detailMap.get(row);
            if (detail) {
                detail.classList.remove('uif-hidden');
            }
        });

        countLabel.textContent = total
            ? `Showing ${start + 1}-${Math.min(end, total)} of ${total} requests`
            : 'No matching requests';

        prevBtn.disabled = currentPage === 1;
        nextBtn.disabled = currentPage === totalPages || total === 0;
    }

    function applyFilters() {
        const query = searchInput.value.toLowerCase();
        filteredRows = summaryRows.filter(row => {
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
