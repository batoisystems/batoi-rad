<?php
$data = $this->runData['data'] ?? [];
$filters = $data['filters'] ?? ['scope' => 'my', 'space_id' => 0, 'event_type' => '', 'actor_id' => 0, 'from' => null, 'to' => null];
$scopeOptions = $data['scope_options'] ?? [];
$spaceOptions = $data['space_options'] ?? [];
$activities = $data['activities'] ?? [];
$metrics = $data['metrics'] ?? ['total' => 0, 'unique_actors' => 0, 'unique_workspaces' => 0];
$pagination = $data['pagination'] ?? ['page' => 1, 'per_page' => 25, 'total' => 0, 'total_pages' => 1];
$chart = $data['chart'] ?? ['daily' => [], 'events' => []];
$isSuperAdmin = $data['is_super_admin'] ?? false;
$lastIngestRun = $data['activity_ingest_last_run'] ?? null;
$lastIngestRange = $data['activity_ingest_last_range'] ?? null;
$hasFilters = !empty($filters['space_id']) || $filters['event_type'] !== '' || ($filters['actor_id'] && $isSuperAdmin) || $filters['from'] || $filters['to'] || !empty($filters['q']);
$currentPage = (int)($pagination['page'] ?? 1);
$perPage = (int)($pagination['per_page'] ?? 25);
$totalPages = max(1, (int)($pagination['total_pages'] ?? 1));
$totalRecords = (int)($pagination['total'] ?? 0);
$queryBase = [
    'scope' => $filters['scope'],
    'space_id' => $filters['space_id'],
    'event_type' => $filters['event_type'],
    'actor_id' => $filters['actor_id'],
    'from' => $filters['from'],
    'to' => $filters['to'],
    'q' => $filters['q'] ?? '',
    'per_page' => $perPage,
];
$prevQuery = http_build_query(array_merge($queryBase, ['page' => max(1, $currentPage - 1)]));
$nextQuery = http_build_query(array_merge($queryBase, ['page' => min($totalPages, $currentPage + 1)]));

if (!function_exists('rad_activity_space_label')) {
    function rad_activity_space_label(array $spaceOptions, array $row): string {
        $spaceId = (int)($row['space_id'] ?? 0);
        if ($spaceId === 0) {
            return 'Global';
        }
        return $spaceOptions[$spaceId] ?? ('Workspace #' . $spaceId);
    }
}
?>
<style>
.activity-timeline {
    position: relative;
    padding-left: 2rem;
    border-left: 2px solid #e9ecef;
}
.activity-card {
    position: relative;
}
.activity-card::before {
    content: '';
    position: absolute;
    left: -2.1rem;
    top: 1rem;
    width: 12px;
    height: 12px;
    background: #0d6efd;
    border-radius: 50%;
    box-shadow: 0 0 0 3px rgba(13,110,253,.25);
}
</style>
<div class="uif-card uif-mb-3 uif-shadow-sm rad-border-0">
    <div class="uif-card-body">
        <div class="uif-flex uif-flex-wrap uif-justify-between uif-items-start uif-gap-3">
            <div>
                <div class="uif-text-muted uif-text-sm rad-text-uppercase">Activity Feed</div>
                <div class="rad-h5 uif-mb-1">Track system actions, workspace events, and account changes.</div>
                <div class="uif-text-muted uif-text-sm">Filters refine the timeline and charts below.</div>
            </div>
            <?php if ($isSuperAdmin) { ?>
                <div class="uif-text-right">
                    <div class="rad-fw-semibold">Activity Ingest</div>
                    <div class="uif-text-sm uif-text-muted">Sync access logs into the activity timeline.</div>
                    <?php if (!empty($lastIngestRun)) { ?>
                        <div class="uif-text-sm uif-text-muted">
                            Last run: <?php echo htmlspecialchars($lastIngestRun); ?>
                            <?php if (!empty($lastIngestRange['start']) || !empty($lastIngestRange['end'])) { ?>
                                <span class="rad-ms-2">
                                    (<?php echo htmlspecialchars(($lastIngestRange['start'] ?? '') . ' → ' . ($lastIngestRange['end'] ?? '')); ?>)
                                </span>
                            <?php } ?>
                        </div>
                    <?php } ?>
                    <form method="post" class="uif-mt-2">
                        <input type="hidden" name="action" value="ingest_activity_auto">
                        <button type="submit" class="uif-btn uif-btn-outline-primary uif-btn-sm">Run Activity Ingest Now</button>
                    </form>
                </div>
            <?php } ?>
        </div>
        <form class="uif-form-grid-12 rad-grid rad-g-3 uif-mt-3" method="get">
            <div class="rad-col-md-3">
                <label for="activity-view-scope" class="uif-label uif-text-sm uif-text-muted">Scope</label>
                <select id="activity-view-scope" name="scope" class="uif-input rad-form-select-sm">
                    <?php foreach ($scopeOptions as $value => $label) { ?>
                        <option value="<?php echo htmlspecialchars($value); ?>" <?php echo $filters['scope'] === $value ? 'selected' : ''; ?>>
                            <?php echo htmlspecialchars($label); ?>
                        </option>
                    <?php } ?>
                </select>
            </div>
            <div class="rad-col-md-3">
                <label for="activity-view-space_id" class="uif-label uif-text-sm uif-text-muted">Workspace</label>
                <select id="activity-view-space_id" name="space_id" class="uif-input rad-form-select-sm">
                    <option value="0">All</option>
                    <?php foreach ($spaceOptions as $spaceId => $name) { ?>
                        <option value="<?php echo $spaceId; ?>" <?php echo ($filters['space_id'] == $spaceId) ? 'selected' : ''; ?>>
                            <?php echo htmlspecialchars($name); ?>
                        </option>
                    <?php } ?>
                </select>
            </div>
            <div class="rad-col-md-3">
                <label for="activity-view-event_type" class="uif-label uif-text-sm uif-text-muted">Event Type</label>
                <input id="activity-view-event_type" type="text" name="event_type" class="uif-input rad-form-control-sm" placeholder="e.g. membership_role_assign" value="<?php echo htmlspecialchars($filters['event_type']); ?>">
            </div>
            <?php if ($isSuperAdmin) { ?>
                <div class="rad-col-md-3">
                    <label for="activity-view-actor_id" class="uif-label uif-text-sm uif-text-muted">Actor (User ID)</label>
                    <input id="activity-view-actor_id" type="number" name="actor_id" class="uif-input rad-form-control-sm" value="<?php echo (int)$filters['actor_id']; ?>" min="0">
                </div>
            <?php } ?>
            <div class="rad-col-md-3">
                <label for="activity-view-from" class="uif-label uif-text-sm uif-text-muted">From</label>
                <input id="activity-view-from" type="date" name="from" class="uif-input rad-form-control-sm" value="<?php echo htmlspecialchars($filters['from'] ?? ''); ?>">
            </div>
            <div class="rad-col-md-3">
                <label for="activity-view-to" class="uif-label uif-text-sm uif-text-muted">To</label>
                <input id="activity-view-to" type="date" name="to" class="uif-input rad-form-control-sm" value="<?php echo htmlspecialchars($filters['to'] ?? ''); ?>">
            </div>
            <div class="rad-col-md-3">
                <label for="activity-view-q" class="uif-label uif-text-sm uif-text-muted">Search</label>
                <input id="activity-view-q" type="text" name="q" class="uif-input rad-form-control-sm" placeholder="Message, event, object..." value="<?php echo htmlspecialchars($filters['q'] ?? ''); ?>">
            </div>
            <div class="rad-col-md-3 uif-flex uif-items-end uif-gap-2">
                <button type="submit" class="uif-btn rad-btn-primary uif-btn-sm rad-flex-grow-1">Apply</button>
                <?php if ($hasFilters) { ?>
                    <a href="<?php echo $this->runData['route']['rad_admin_url']; ?>/activity/view" class="uif-btn uif-btn-outline-neutral uif-btn-sm rad-flex-grow-1">Reset</a>
                <?php } ?>
            </div>
        </form>
    </div>
</div>

<div class="uif-form-grid-12 rad-grid rad-g-3 uif-mb-3">
    <div class="rad-col-md-3">
        <div class="uif-card rad-border-0 uif-shadow-sm rad-h-full">
            <div class="uif-card-body">
                <div class="uif-text-muted uif-text-sm rad-text-uppercase">Total Activities</div>
                <div class="rad-h4 rad-mb-0"><?php echo number_format($metrics['total']); ?></div>
            </div>
        </div>
    </div>
    <div class="rad-col-md-3">
        <div class="uif-card rad-border-0 uif-shadow-sm rad-h-full">
            <div class="uif-card-body">
                <div class="uif-text-muted uif-text-sm rad-text-uppercase">Unique Actors</div>
                <div class="rad-h4 rad-mb-0"><?php echo number_format($metrics['unique_actors']); ?></div>
            </div>
        </div>
    </div>
    <div class="rad-col-md-3">
        <div class="uif-card rad-border-0 uif-shadow-sm rad-h-full">
            <div class="uif-card-body">
                <div class="uif-text-muted uif-text-sm rad-text-uppercase">Workspaces Touched</div>
                <div class="rad-h4 rad-mb-0"><?php echo number_format($metrics['unique_workspaces']); ?></div>
            </div>
        </div>
    </div>
    <div class="rad-col-md-3">
        <div class="uif-card rad-border-0 uif-shadow-sm rad-h-full">
            <div class="uif-card-body">
                <div class="uif-text-muted uif-text-sm rad-text-uppercase">Current Page</div>
                <div class="rad-h4 rad-mb-0"><?php echo $currentPage; ?> / <?php echo $totalPages; ?></div>
            </div>
        </div>
    </div>
</div>

<div class="uif-form-grid-12 rad-grid rad-g-3 uif-mb-4">
    <div class="rad-col-lg-7">
        <div class="uif-card rad-border-0 uif-shadow-sm rad-h-full">
            <div class="uif-card-body">
                <div class="uif-flex uif-justify-between uif-items-center uif-mb-2">
                    <div class="rad-fw-semibold">Activity volume (last 14 days)</div>
                    <div class="uif-text-muted uif-text-sm">Filtered view</div>
                </div>
                <div class="rad-activity-chart" data-chart="daily" data-series='<?php echo htmlspecialchars(json_encode($chart['daily'])); ?>'>
                    <div class="uif-text-muted uif-text-sm">No chart data.</div>
                </div>
            </div>
        </div>
    </div>
    <div class="rad-col-lg-5">
        <div class="uif-card rad-border-0 uif-shadow-sm rad-h-full">
            <div class="uif-card-body">
                <div class="rad-fw-semibold uif-mb-2">Top event types</div>
                <div class="rad-activity-chart" data-chart="events" data-series='<?php echo htmlspecialchars(json_encode($chart['events'])); ?>'>
                    <div class="uif-text-muted uif-text-sm">No chart data.</div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php if (empty($activities)) { ?>
    <div class="uif-alert rad-alert-secondary">
        No activity records found for the selected filters.
        <?php if (($filters['scope'] ?? '') !== 'all') { ?>
            <div class="uif-mt-1">Try widening the scope to “All” or clearing the search.</div>
        <?php } ?>
    </div>
<?php } ?>

<?php if (!empty($activities)) { ?>
<div class="uif-card rad-border-0 uif-shadow-sm">
    <div class="uif-card-body">
        <div class="uif-flex uif-flex-wrap uif-justify-between uif-items-center uif-gap-3 uif-mb-3">
            <div class="rad-fw-semibold">Activity Timeline</div>
            <div class="uif-flex uif-items-center uif-gap-2">
                <span class="uif-text-muted uif-text-sm">Rows per page</span>
                <form method="get" class="uif-flex uif-items-center uif-gap-2">
                    <?php foreach ($queryBase as $key => $value) { ?>
                        <input type="hidden" name="<?php echo htmlspecialchars($key); ?>" value="<?php echo htmlspecialchars((string)$value); ?>">
                    <?php } ?>
                    <select aria-label="Results per page" name="per_page" class="uif-input rad-form-select-sm rad-w-auto" onchange="this.form.submit()">
                        <?php foreach ([25, 50, 100, 200] as $size) { ?>
                            <option value="<?php echo $size; ?>" <?php echo $perPage === $size ? 'selected' : ''; ?>><?php echo $size; ?></option>
                        <?php } ?>
                    </select>
                </form>
            </div>
        </div>
        <div class="uif-table-scroll">
            <table class="uif-table rad-table-hover rad-align-middle">
                <thead class="rad-table-head">
                    <tr>
                        <th>When</th>
                        <th>Event</th>
                        <th>Message</th>
                        <th>Workspace</th>
                        <th>Actor</th>
                        <th>Scope</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($activities as $activity) { ?>
                        <tr>
                            <td class="uif-text-muted uif-text-sm">
                                <div class="rad-fw-semibold"><?php echo htmlspecialchars($activity['relative_time']); ?></div>
                                <div><?php echo htmlspecialchars($activity['createstamp'] ?? ''); ?></div>
                            </td>
                            <td>
                                <?php if (!empty($activity['event_label'])) { ?>
                                    <span class="uif-badge rad-bg-secondary-subtle rad-text-dark uif-border"><?php echo htmlspecialchars($activity['event_label']); ?></span>
                                <?php } ?>
                            </td>
                            <td>
                                <div class="rad-fw-semibold"><?php echo htmlspecialchars($activity['s_message'] ?? ''); ?></div>
                                <?php if (!empty($activity['metadata_pairs'])) { ?>
                                    <div class="uif-text-muted uif-text-sm">
                                        <?php foreach ($activity['metadata_pairs'] as $pair) { ?>
                                            <span class="rad-me-2"><?php echo htmlspecialchars($pair['label'] . ': ' . $pair['value']); ?></span>
                                        <?php } ?>
                                    </div>
                                <?php } ?>
                            </td>
                            <td class="uif-text-muted uif-text-sm"><?php echo htmlspecialchars(rad_activity_space_label($spaceOptions, $activity)); ?></td>
                            <td class="uif-text-muted uif-text-sm">
                                <?php echo $activity['actor_name'] ? htmlspecialchars($activity['actor_name']) : 'ID ' . (int)($activity['s_actor_id'] ?? 0); ?>
                            </td>
                            <td>
                                <span class="uif-badge <?php echo $activity['scope'] === 'user' ? 'rad-bg-info' : ($activity['scope'] === 'workspace' ? 'rad-bg-primary' : 'rad-bg-secondary'); ?>">
                                    <?php echo htmlspecialchars($activity['scope_label']); ?>
                                </span>
                            </td>
                            <td class="uif-text-right">
                                <?php if (!empty($activity['link'])) { ?>
                                    <a href="<?php echo htmlspecialchars($activity['link']); ?>" target="_blank" class="uif-btn uif-btn-outline-primary uif-btn-sm">Open</a>
                                <?php } ?>
                            </td>
                        </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>
        <div class="uif-flex uif-justify-between uif-items-center uif-mt-3">
            <div class="uif-text-muted uif-text-sm">
                Showing <?php echo count($activities); ?> of <?php echo number_format($totalRecords); ?> records
            </div>
            <div class="rad-btn-group">
                <a class="uif-btn uif-btn-outline-neutral uif-btn-sm <?php echo $currentPage <= 1 ? 'disabled' : ''; ?>" href="<?php echo $this->runData['route']['rad_admin_url']; ?>/activity/view?<?php echo $prevQuery; ?>">Previous</a>
                <span class="uif-btn uif-btn-outline-neutral uif-btn-sm disabled"><?php echo $currentPage; ?> / <?php echo $totalPages; ?></span>
                <a class="uif-btn uif-btn-outline-neutral uif-btn-sm <?php echo $currentPage >= $totalPages ? 'disabled' : ''; ?>" href="<?php echo $this->runData['route']['rad_admin_url']; ?>/activity/view?<?php echo $nextQuery; ?>">Next</a>
            </div>
        </div>
    </div>
</div>
<?php } ?>

<script>
(function () {
    function renderBar(container, data) {
        if (!Array.isArray(data) || data.length === 0) {
            return;
        }
        container.innerHTML = '';
        var max = 0;
        data.forEach(function (row) {
            var total = parseInt(row.total || row.count || 0, 10);
            if (total > max) {
                max = total;
            }
        });
        data.forEach(function (row) {
            var label = row.day || row.event_key || row.label || 'Event';
            var total = parseInt(row.total || row.count || 0, 10);
            var percent = max > 0 ? Math.round((total / max) * 100) : 0;
            var line = document.createElement('div');
            line.className = 'uif-flex uif-items-center uif-gap-2 uif-mb-2';
            line.innerHTML = '<div class="uif-text-sm uif-text-muted" style="width:120px;overflow:hidden;text-overflow:ellipsis;white-space:nowrap;">' +
                label + '</div><div class="rad-flex-grow-1"><div class="uif-progress" style="height:8px;"><div class="uif-progress-bar rad-bg-primary" style="width:' +
                percent + '%"></div></div></div><div class="uif-text-sm rad-fw-semibold" style="width:40px;text-align:right;">' + total + '</div>';
            container.appendChild(line);
        });
    }

    var daily = document.querySelector('[data-chart="daily"]');
    if (daily && daily.dataset.series) {
        renderBar(daily, JSON.parse(daily.dataset.series || '[]'));
    }
    var events = document.querySelector('[data-chart="events"]');
    if (events && events.dataset.series) {
        renderBar(events, JSON.parse(events.dataset.series || '[]'));
    }
})();
</script>
