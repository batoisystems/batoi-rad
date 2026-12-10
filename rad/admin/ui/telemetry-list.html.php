<?php
$events = $this->runData['data']['telemetry_events'] ?? [];
$filters = $this->runData['data']['telemetry_filters'] ?? [];
$pager = $this->runData['data']['telemetry_pagination'] ?? ['page' => 1, 'pages' => 1, 'total' => 0];
$radAdminUrl = $this->runData['route']['rad_admin_url'] ?? '';
?>
<div class="uif-card rad-border-0 uif-shadow-sm uif-mb-4">
    <div class="uif-card-body uif-flex uif-flex-col rad-flex-lg-row rad-align-items-lg-center uif-gap-3">
        <div>
            <h2 class="rad-h4 uif-mb-1">Telemetry Events</h2>
            <p class="uif-text-muted rad-mb-0">Filter and browse telemetry events. Export filtered results as CSV.</p>
        </div>
        <div class="rad-ms-lg-auto uif-flex uif-gap-2 uif-flex-wrap">
            <a href="<?php echo $radAdminUrl; ?>/telemetry/exportcsv?<?php echo http_build_query($filters); ?>" class="uif-btn uif-btn-outline-neutral uif-btn-sm"><span class="rad-me-1" data-uif-icon="download" aria-hidden="true"></span>Export CSV</a>
            <a href="<?php echo $radAdminUrl; ?>/telemetry/view" class="uif-btn uif-btn-outline-primary uif-btn-sm"><span class="rad-me-1" data-uif-icon="arrow-left" aria-hidden="true"></span>Back to Telemetry</a>
        </div>
    </div>
</div>

<div class="uif-card rad-border-0 uif-shadow-sm uif-mb-3">
    <div class="uif-card-body">
        <form class="uif-form-grid-12 rad-grid rad-g-3 uif-items-end" method="get" action="<?php echo $radAdminUrl; ?>/telemetry/list">
            <div class="rad-col-md-3">
                <label for="telemetry-list-severity" class="uif-label">Severity</label>
                <select id="telemetry-list-severity" name="severity" class="uif-input">
                    <option value="">Any</option>
                    <?php foreach (['high','medium','low'] as $sev) { ?>
                        <option value="<?php echo $sev; ?>" <?php echo ($filters['severity'] ?? '') === $sev ? 'selected' : ''; ?>><?php echo ucfirst($sev); ?></option>
                    <?php } ?>
                </select>
            </div>
            <div class="rad-col-md-3">
                <label for="telemetry-list-component_type" class="uif-label">Component Type</label>
                <select id="telemetry-list-component_type" name="component_type" class="uif-input">
                    <option value="">Any</option>
                    <?php foreach (['route','controller','job','vendor','custom','error'] as $type) { ?>
                        <option value="<?php echo $type; ?>" <?php echo ($filters['component_type'] ?? '') === $type ? 'selected' : ''; ?>><?php echo ucfirst($type); ?></option>
                    <?php } ?>
                </select>
            </div>
            <div class="rad-col-md-4">
                <label for="telemetry-list-q" class="uif-label">Search (message/component)</label>
                <input id="telemetry-list-q" type="search" name="q" class="uif-input" value="<?php echo htmlspecialchars($filters['search'] ?? ''); ?>">
            </div>
            <div class="rad-col-md-2 uif-text-right">
                <button class="uif-btn rad-btn-primary" type="submit">Apply</button>
            </div>
        </form>
    </div>
</div>

<div class="uif-card rad-border-0 uif-shadow-sm">
    <div class="rad-card-header uif-bg-elevated uif-flex uif-justify-between uif-items-center">
        <h3 class="rad-h6 rad-mb-0">Events (<?php echo (int)$pager['total']; ?>)</h3>
    </div>
    <div class="uif-card-body">
        <?php if (empty($events)) { ?>
            <p class="uif-text-muted rad-mb-0">No events found for the selected filters.</p>
        <?php } else { ?>
            <div class="uif-table-scroll">
                <table class="uif-table rad-table-sm rad-align-middle">
                    <thead class="uif-text-sm uif-text-muted">
                        <tr>
                            <th>Time</th>
                            <th>Component</th>
                            <th>Severity</th>
                            <th>Message</th>
                            <th>Duration (ms)</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($events as $event) { ?>
                        <tr>
                            <td class="uif-text-muted uif-text-sm"><?php echo htmlspecialchars($event['created_at'] ?? ''); ?></td>
                            <td class="text-monospace uif-text-sm"><?php echo htmlspecialchars(($event['component_type'] ?? '') . ':' . ($event['component_ref'] ?? '')); ?></td>
                            <td>
                                <?php $sev = strtolower($event['severity'] ?? ''); ?>
                                <span class="uif-badge rad-bg-<?php echo $sev === 'high' ? 'danger' : ($sev === 'medium' ? 'warning' : 'secondary'); ?>">
                                    <?php echo htmlspecialchars(ucfirst($event['severity'] ?? '')); ?>
                                </span>
                            </td>
                            <td class="uif-text-sm"><?php echo htmlspecialchars($event['message'] ?? ''); ?></td>
                            <td class="uif-text-muted uif-text-sm"><?php echo htmlspecialchars($event['duration_ms'] ?? ''); ?></td>
                        </tr>
                        <?php } ?>
                    </tbody>
                </table>
            </div>
            <?php if ($pager['pages'] > 1) { ?>
                <nav aria-label="Telemetry pagination" class="uif-mt-3">
                    <ul class="uif-pagination rad-pagination-sm rad-mb-0">
                        <?php for ($i = 1; $i <= $pager['pages']; $i++) {
                            $query = $filters;
                            $query['page'] = $i;
                            $url = $radAdminUrl . '/telemetry/list?' . http_build_query($query);
                            $active = $i === (int)$pager['page'];
                        ?>
                        <li class="rad-page-item <?php echo $active ? 'active' : ''; ?>">
                            <a class="rad-page-link" href="<?php echo $url; ?>"><?php echo $i; ?></a>
                        </li>
                        <?php } ?>
                    </ul>
                </nav>
            <?php } ?>
        <?php } ?>
    </div>
</div>
