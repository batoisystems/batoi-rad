<?php
$history = $this->runData['data']['history'] ?? [];
$radAdminUrl = $this->runData['route']['rad_admin_url'];
$timezone = $this->runData['entity']['timezone'] ?? ($this->runData['config']['sys']['timezone_default'] ?? 'UTC');
$today = (new DateTime('now', new DateTimeZone($timezone)))->format('Y-m-d');
$date = $this->runData['data']['date'] ?? $today;
$dateOptions = $this->runData['data']['date_options'] ?? [$date];
$rangeDays = (int)($this->runData['data']['range_days'] ?? 1);
$jobFilter = $this->runData['data']['job_filter'] ?? '';
$jobOptions = $this->runData['data']['job_options'] ?? [];
$builtinJobs = $this->runData['data']['builtin_jobs'] ?? [];
$summary = $this->runData['data']['summary'] ?? [];
$page = (int)($this->runData['data']['page'] ?? 1);
$perPage = (int)($this->runData['data']['per_page'] ?? 25);
$pages = (int)($this->runData['data']['pages'] ?? 1);
$total = (int)($this->runData['data']['history_total'] ?? 0);

$queryBase = [
    'date' => $date,
    'range_days' => $rangeDays,
    'job' => $jobFilter,
    'per_page' => $perPage,
];
$baseUrl = $radAdminUrl . '/queue/history';
$statusChart = $summary['chart']['status'] ?? ['labels' => [], 'values' => []];
$jobChart = $summary['chart']['jobs'] ?? ['labels' => [], 'values' => []];
$chartPoints = static fn(array $series): array => array_map(
    static fn(string $label, $value): array => ['label' => $label, 'value' => (int)$value],
    $series['labels'],
    $series['values']
);
$successRate = ($summary['total'] ?? 0) ? round((($summary['success'] ?? 0) / ($summary['total'] ?? 1)) * 100) : 0;
?>

<div class="uif-card rad-border-0 uif-shadow-sm uif-mb-4">
    <div class="uif-card-body uif-flex uif-flex-wrap uif-justify-between uif-items-center uif-gap-3">
        <div>
            <h2 class="rad-h5 uif-mb-1">Queue History</h2>
            <p class="uif-text-muted rad-mb-0">Explore run history, status trends, and job health.</p>
        </div>
        <div class="uif-flex uif-flex-wrap uif-gap-2">
            <a href="<?php echo $radAdminUrl; ?>/queue/overview" class="uif-btn uif-btn-outline-neutral uif-btn-sm">Overview</a>
            <a href="<?php echo $radAdminUrl; ?>/queue/jobs" class="uif-btn uif-btn-outline-neutral uif-btn-sm">Jobs</a>
        </div>
    </div>
</div>

<div class="uif-card uif-shadow-sm uif-mb-4">
    <div class="uif-card-body">
        <form method="get" action="<?php echo $baseUrl; ?>" class="uif-form-grid-12 rad-grid rad-g-3 uif-items-end">
            <div class="rad-col-md-3">
                <label for="queue-history-date" class="uif-label uif-text-sm uif-text-muted">Date</label>
                <select id="queue-history-date" class="uif-input rad-form-select-sm" name="date">
                    <?php foreach ($dateOptions as $opt): ?>
                        <option value="<?php echo htmlspecialchars($opt); ?>" <?php echo $opt === $date ? 'selected' : ''; ?>><?php echo htmlspecialchars($opt); ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="rad-col-md-3">
                <label for="queue-history-job" class="uif-label uif-text-sm uif-text-muted">Job</label>
                <select id="queue-history-job" class="uif-input rad-form-select-sm" name="job">
                    <option value="">All jobs</option>
                    <?php foreach ($jobOptions as $job): ?>
                        <option value="<?php echo htmlspecialchars($job); ?>" <?php echo $jobFilter === $job ? 'selected' : ''; ?>><?php echo htmlspecialchars($job); ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="rad-col-md-2">
                <label for="queue-history-range_days" class="uif-label uif-text-sm uif-text-muted">Last N days</label>
                <select id="queue-history-range_days" class="uif-input rad-form-select-sm" name="range_days">
                    <?php foreach ([1, 3, 7, 14, 30] as $opt): ?>
                        <option value="<?php echo $opt; ?>" <?php echo $rangeDays === $opt ? 'selected' : ''; ?>><?php echo $opt; ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="rad-col-md-2">
                <label for="queue-history-per_page" class="uif-label uif-text-sm uif-text-muted">Per page</label>
                <select id="queue-history-per_page" class="uif-input rad-form-select-sm" name="per_page">
                    <?php foreach ([25, 50, 100, 150, 200] as $opt): ?>
                        <option value="<?php echo $opt; ?>" <?php echo $perPage === $opt ? 'selected' : ''; ?>><?php echo $opt; ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="rad-col-md-2 uif-text-right">
                <button type="submit" class="uif-btn rad-btn-primary uif-btn-sm">Apply</button>
            </div>
        </form>
    </div>
</div>

<div class="uif-form-grid-12 rad-grid rad-g-3 uif-mb-4">
    <div class="rad-col-md-3">
        <div class="uif-card uif-shadow-sm rad-h-full">
            <div class="uif-card-body">
                <div class="uif-text-muted uif-text-sm">Runs</div>
                <div class="rad-fs-3 rad-fw-semibold"><?php echo (int)($summary['total'] ?? 0); ?></div>
                <div class="uif-text-sm uif-text-muted"><?php echo htmlspecialchars($summary['last_run'] ?? '—'); ?> latest</div>
            </div>
        </div>
    </div>
    <div class="rad-col-md-3">
        <div class="uif-card uif-shadow-sm rad-h-full">
            <div class="uif-card-body">
                <div class="uif-text-muted uif-text-sm">Success Rate</div>
                <div class="rad-fs-3 rad-fw-semibold"><?php echo $successRate; ?>%</div>
                <div class="uif-text-sm uif-text-muted"><?php echo (int)($summary['success'] ?? 0); ?> success · <?php echo (int)($summary['failure'] ?? 0); ?> failure</div>
            </div>
        </div>
    </div>
    <div class="rad-col-md-3">
        <div class="uif-card uif-shadow-sm rad-h-full">
            <div class="uif-card-body">
                <div class="uif-text-muted uif-text-sm">Average Duration</div>
                <div class="rad-fs-3 rad-fw-semibold"><?php echo $summary['avg_duration'] !== null ? htmlspecialchars((string)$summary['avg_duration']) . 's' : '—'; ?></div>
                <div class="uif-text-sm uif-text-muted">Across filtered runs</div>
            </div>
        </div>
    </div>
    <div class="rad-col-md-3">
        <div class="uif-card uif-shadow-sm rad-h-full">
            <div class="uif-card-body">
                <div class="uif-text-muted uif-text-sm">Results</div>
                <div class="uif-flex uif-flex-wrap uif-gap-2 uif-mt-2">
                    <span class="uif-badge uif-badge-success"><?php echo (int)($summary['success'] ?? 0); ?> success</span>
                    <span class="uif-badge uif-badge-danger"><?php echo (int)($summary['failure'] ?? 0); ?> failure</span>
                    <span class="uif-badge"><?php echo (int)($summary['other'] ?? 0); ?> other</span>
                </div>
            </div>
        </div>
    </div>
</div>

<section class="rad-history-tabs" data-uif="tabs">
    <div class="uif-tabs" data-uif-role="tablist" aria-label="Queue history views">
        <button class="uif-btn uif-btn-outline-neutral" type="button" data-uif-role="tab">Runs</button>
        <button class="uif-btn uif-btn-outline-neutral" type="button" data-uif-role="tab">Analytics</button>
    </div>
    <div class="uif-mb-4" data-uif-role="tabpanel">
        <div class="uif-card uif-shadow-sm">
            <div class="uif-card-body">
                <div class="uif-flex uif-justify-between uif-items-center uif-flex-wrap uif-gap-2 uif-mb-3">
                    <div class="uif-text-muted uif-text-sm">
                        Showing <?php echo count($history); ?> of <?php echo $total; ?> run(s).
                    </div>
                    <div class="uif-text-sm uif-text-muted">
                        Page <?php echo $page; ?> of <?php echo $pages; ?>
                    </div>
                </div>
                <?php if (empty($history)) { ?>
                    <div class="uif-text-muted">No queue activity logged for the selected filters.</div>
                <?php } else { ?>
                    <div class="uif-table-scroll">
                        <table class="uif-table rad-table-hover rad-align-middle rad-mb-0">
                            <thead class="rad-table-head">
                                <tr>
                                    <th>When</th>
                                    <th>Job</th>
                                    <th>Status</th>
                                    <th>Duration</th>
                                    <th>Error</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($history as $entry): ?>
                                    <?php $ctx = $entry['context'] ?? []; ?>
                                    <?php $status = strtolower($ctx['status'] ?? ''); ?>
                                    <?php $jobName = (string)($ctx['job'] ?? $entry['message'] ?? 'Queue run'); ?>
                                    <tr>
                                        <td class="uif-text-sm uif-text-muted"><?php echo htmlspecialchars($entry['timestamp'] ?? ''); ?></td>
                                        <td class="rad-fw-semibold">
                                            <?php echo htmlspecialchars($jobName); ?>
                                            <?php if ($jobName !== '' && in_array($jobName, $builtinJobs, true)) { ?>
                                                <span class="uif-badge uif-badge-info rad-ms-2">Built-in</span>
                                            <?php } ?>
                                        </td>
                                        <td>
                                            <span class="uif-badge <?php echo $status === 'failure' ? 'uif-badge-danger' : ($status === 'success' ? 'uif-badge-success' : ''); ?>">
                                                <?php echo htmlspecialchars($ctx['status'] ?? '—'); ?>
                                            </span>
                                            <?php if (!empty($ctx['trigger'])): ?>
                                                <div class="uif-text-muted uif-text-sm"><?php echo htmlspecialchars(ucfirst($ctx['trigger'])); ?> · attempt <?php echo (int)$ctx['attempt']; ?></div>
                                                <div class="uif-text-muted uif-text-sm">Slot <?php echo htmlspecialchars($ctx['scheduled_at'] ?? ''); ?></div>
                                                <?php if (!empty($ctx['retry_at'])): ?>
                                                    <div class="uif-text-muted uif-text-sm">Retry <?php echo htmlspecialchars($ctx['retry_at']); ?></div>
                                                <?php endif; ?>
                                            <?php endif; ?>
                                        </td>
                                        <td class="uif-text-sm uif-text-muted"><?php echo !empty($ctx['duration']) ? htmlspecialchars((string)$ctx['duration']) . 's' : '—'; ?></td>
                                        <td class="uif-text-sm uif-text-muted">
                                            <?php echo !empty($ctx['error']) ? htmlspecialchars((string)$ctx['error']) : '—'; ?>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php } ?>
            </div>
        </div>

        <?php if ($pages > 1) { ?>
            <nav class="uif-mt-4" aria-label="Queue history pages">
                <ul class="uif-pagination uif-justify-center">
                    <?php
                    $prev = max(1, $page - 1);
                    $next = min($pages, $page + 1);
                    $queryBaseStr = http_build_query($queryBase);
                    ?>
                    <li class="rad-page-item <?php echo $page <= 1 ? 'disabled' : ''; ?>">
                        <?php if ($page > 1) { ?>
                            <a class="rad-page-link" href="<?php echo htmlspecialchars($baseUrl . '?' . $queryBaseStr . '&page=' . $prev); ?>">Previous</a>
                        <?php } ?>
                    </li>
                    <?php for ($p = 1; $p <= $pages; $p++) { ?>
                        <li class="rad-page-item <?php echo $p === $page ? 'active' : ''; ?>">
                            <a class="rad-page-link" <?php if ($p === $page) { ?>aria-current="page"<?php } ?> href="<?php echo htmlspecialchars($baseUrl . '?' . $queryBaseStr . '&page=' . $p); ?>"><?php echo $p; ?></a>
                        </li>
                    <?php } ?>
                    <li class="rad-page-item <?php echo $page >= $pages ? 'disabled' : ''; ?>">
                        <?php if ($page < $pages) { ?>
                            <a class="rad-page-link" href="<?php echo htmlspecialchars($baseUrl . '?' . $queryBaseStr . '&page=' . $next); ?>">Next</a>
                        <?php } ?>
                    </li>
                </ul>
            </nav>
        <?php } ?>
    </div>
    <div data-uif-role="tabpanel" tabindex="0">
        <div class="uif-form-grid-12 rad-grid rad-g-3 uif-mb-4">
            <div class="rad-col-md-5 rad-run-chart rad-run-chart">
                <div class="uif-card uif-shadow-sm rad-h-full">
                    <div class="rad-card-header uif-bg-elevated uif-flex uif-justify-between uif-items-center">
                        <h3 class="rad-h6 rad-mb-0">Status Mix</h3>
                        <span class="uif-text-sm uif-text-muted">Filtered runs</span>
                    </div>
                    <div class="uif-card-body">
                        <?php if (empty($statusChart['labels'])) { ?>
                            <div class="uif-text-muted">No chart data available.</div>
                        <?php } else { ?>
                            <div class="rad-chart-visual" aria-hidden="true" data-uif="chart" data-uif-chart="donut"
                                 data-uif-data="<?php echo htmlspecialchars(json_encode($chartPoints($statusChart), JSON_INVALID_UTF8_SUBSTITUTE), ENT_QUOTES, "UTF-8"); ?>"></div>
                            <details class="uif-mt-2">
                                <summary>Show chart data</summary>
                                <table class="uif-table rad-table-sm">
                                    <caption>Runs by result</caption>
                                    <thead><tr><th scope="col">Name</th><th scope="col">Runs</th></tr></thead>
                                    <tbody>
                                        <?php foreach ($chartPoints($statusChart) as $point) { ?>
                                            <tr><th scope="row"><?php echo htmlspecialchars($point['label']); ?></th><td><?php echo $point['value']; ?></td></tr>
                                        <?php } ?>
                                    </tbody>
                                </table>
                            </details>
                        <?php } ?>
                    </div>
                </div>
            </div>
            <div class="rad-col-md-7 rad-run-chart rad-run-chart">
                <div class="uif-card uif-shadow-sm rad-h-full">
                    <div class="rad-card-header uif-bg-elevated uif-flex uif-justify-between uif-items-center">
                        <h3 class="rad-h6 rad-mb-0">Top Jobs</h3>
                        <span class="uif-text-sm uif-text-muted">By run count</span>
                    </div>
                    <div class="uif-card-body">
                        <?php if (empty($jobChart['labels'])) { ?>
                            <div class="uif-text-muted">No chart data available.</div>
                        <?php } else { ?>
                            <div class="rad-chart-visual" aria-hidden="true" data-uif="chart" data-uif-chart="bar"
                                 data-uif-data="<?php echo htmlspecialchars(json_encode($chartPoints($jobChart), JSON_INVALID_UTF8_SUBSTITUTE), ENT_QUOTES, "UTF-8"); ?>"></div>
                            <details class="uif-mt-2">
                                <summary>Show chart data</summary>
                                <table class="uif-table rad-table-sm">
                                    <caption>Runs by job</caption>
                                    <thead><tr><th scope="col">Name</th><th scope="col">Runs</th></tr></thead>
                                    <tbody>
                                        <?php foreach ($chartPoints($jobChart) as $point) { ?>
                                            <tr><th scope="row"><?php echo htmlspecialchars($point['label']); ?></th><td><?php echo $point['value']; ?></td></tr>
                                        <?php } ?>
                                    </tbody>
                                </table>
                            </details>
                        <?php } ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
