<?php
$plans = $this->runData['data']['plans'] ?? [];
$maps = $this->runData['data']['scope_maps'] ?? ['ms' => [], 'route' => [], 'api' => []];
function tpScopeLabel($plan, $maps) {
    $scope = $plan['s_scope'] ?? '';
    if ($scope === 'microservice') {
        $name = $maps['ms'][$plan['s_ms_id']] ?? '';
        return 'Microservicelet' . ($name ? ': ' . $name : '');
    }
    if ($scope === 'route') {
        $name = $maps['route'][$plan['s_route_id']] ?? '';
        return 'Route' . ($name ? ': ' . $name : '');
    }
    if ($scope === 'api') {
        $name = $maps['api'][$plan['s_apiendpoint_id']] ?? '';
        return 'API' . ($name ? ': ' . $name : '');
    }
    return ucfirst($scope);
}
?>
<div class="uif-card uif-mb-3">
    <div class="uif-card-body">
        <div class="uif-flex uif-flex-wrap uif-justify-between uif-items-center uif-gap-3">
            <div>
                <p class="uif-text-muted rad-mb-0">Plans linked to microservicelets, routes, and API endpoints.</p>
            </div>
            <div class="uif-flex uif-flex-wrap uif-gap-2">
                <a href="<?php echo $this->runData['route']['rad_admin_url']; ?>/testplan/add" class="uif-btn rad-btn-primary uif-btn-sm">
                    <span class="rad-me-1" data-uif-icon="plus-circle" aria-hidden="true"></span>New Plan
                </a>
                <a href="<?php echo $this->runData['route']['rad_admin_url']; ?>/testplan/report" class="uif-btn uif-btn-outline-neutral uif-btn-sm">
                    <span class="rad-me-1" data-uif-icon="bar-chart" aria-hidden="true"></span>Reports
                </a>
            </div>
        </div>
        <form class="uif-form-grid-12 rad-grid rad-row-cols-1 rad-row-cols-lg-4 rad-g-2 uif-items-end uif-mt-3" method="post" action="<?php echo $this->runData['route']['rad_admin_url']; ?>/testplan/generate">
            <div class="rad-col">
                <label for="testplan-view-target_key" class="uif-label uif-text-sm uif-text-muted uif-mb-1">Auto-generate scope</label>
                <select id="testplan-view-target_key" class="uif-input rad-form-select-sm" name="target_key" required>
                    <option value="">Select target</option>
                    <?php if (!empty($maps['ms'])) { ?>
                        <optgroup label="Microservicelets">
                            <?php foreach ($maps['ms'] as $id => $name) { ?>
                                <option value="microservice:<?php echo (int)$id; ?>"><?php echo htmlspecialchars($name); ?></option>
                            <?php } ?>
                        </optgroup>
                    <?php } ?>
                    <?php if (!empty($maps['route'])) { ?>
                        <optgroup label="Routes">
                            <?php foreach ($maps['route'] as $id => $name) { ?>
                                <option value="route:<?php echo (int)$id; ?>"><?php echo htmlspecialchars($name); ?></option>
                            <?php } ?>
                        </optgroup>
                    <?php } ?>
                    <?php if (!empty($maps['api'])) { ?>
                        <optgroup label="API Endpoints">
                            <?php foreach ($maps['api'] as $id => $name) { ?>
                                <option value="api:<?php echo (int)$id; ?>"><?php echo htmlspecialchars($name); ?></option>
                            <?php } ?>
                        </optgroup>
                    <?php } ?>
                </select>
            </div>
            <div class="rad-col">
                <label for="testplan-view-override_name" class="uif-label uif-text-sm uif-text-muted uif-mb-1">Plan name (optional)</label>
                <input id="testplan-view-override_name" type="text" class="uif-input rad-form-control-sm" name="override_name" placeholder="Auto: My plan name">
            </div>
            <div class="rad-col">
                <label for="testplan-view-override_desc" class="uif-label uif-text-sm uif-text-muted uif-mb-1">Description (optional)</label>
                <input id="testplan-view-override_desc" type="text" class="uif-input rad-form-control-sm" name="override_desc" placeholder="Smoke coverage, happy path">
            </div>
            <div class="rad-col rad-display-grid">
                <button type="submit" class="uif-btn uif-btn-sm uif-btn-outline-primary">
                    <span class="rad-me-1" data-uif-icon="spark" aria-hidden="true"></span>Generate &amp; open
                </button>
            </div>
        </form>
    </div>
</div>

<div class="uif-card">
    <div class="uif-card-body">
        <?php if (empty($plans)) { ?>
            <div class="uif-text-muted">No test plans found.</div>
        <?php } else { ?>
            <div class="uif-table-scroll">
                <table class="uif-table rad-align-middle">
                    <thead>
                        <tr>
                            <th>Name</th>
                            <th>Scope</th>
                            <th>Items</th>
                            <th>Runs</th>
                            <th>Last run</th>
                            <th>Status</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($plans as $plan) { ?>
                            <tr>
                                <td><?php echo htmlspecialchars($plan['s_name']); ?></td>
                                <td><?php echo htmlspecialchars(tpScopeLabel($plan, $maps) ?? ''); ?></td>
                                <td><?php echo (int)($plan['item_count'] ?? 0); ?></td>
                                <td><?php echo (int)($plan['run_count'] ?? 0); ?></td>
                                <td class="uif-text-muted uif-text-sm"><?php echo $plan['last_run_at'] ?? '—'; ?></td>
                                <td><?php echo $plan['last_status'] ? htmlspecialchars($plan['last_status']) : '—'; ?></td>
                                <td><a class="uif-btn uif-btn-sm uif-btn-outline-primary" href="<?php echo $this->runData['route']['rad_admin_url']; ?>/testplan/viewone/<?php echo (int)$plan['id']; ?>">Open</a></td>
                            </tr>
                        <?php } ?>
                    </tbody>
                </table>
            </div>
        <?php } ?>
    </div>
</div>
