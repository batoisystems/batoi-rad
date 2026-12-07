<?php
$plan = $this->runData['data']['plan'] ?? [];
$items = $this->runData['data']['items'] ?? [];
$runs = $this->runData['data']['runs'] ?? [];
$maps = $this->runData['data']['scope_maps'] ?? ['ms' => [], 'route' => [], 'api' => []];

function tpScopeLabelDetail($plan, $maps) {
    $scope = $plan['s_scope'] ?? '';
    if ($scope === 'microservice') {
        $name = $maps['ms'][$plan['s_ms_id']] ?? '';
        return $name ? "Microservicelet: {$name}" : 'Microservicelet';
    }
    if ($scope === 'route') {
        $name = $maps['route'][$plan['s_route_id']] ?? '';
        return $name ? "Route: {$name}" : 'Route';
    }
    if ($scope === 'api') {
        $name = $maps['api'][$plan['s_apiendpoint_id']] ?? '';
        return $name ? "API: {$name}" : 'API';
    }
    return ucfirst($scope);
}
?>

<div class="uif-card uif-mb-3">
    <div class="uif-card-body">
        <h4 class="uif-mb-1"><?php echo htmlspecialchars($plan['s_name'] ?? 'Test Plan'); ?></h4>
        <div class="uif-text-muted uif-mb-2"><?php echo htmlspecialchars($plan['s_description'] ?? ''); ?></div>
        <div class="uif-text-sm uif-text-muted">Scope: <?php echo htmlspecialchars(tpScopeLabelDetail($plan, $maps)); ?></div>
    </div>
</div>

<div class="uif-form-grid-12 rad-grid rad-g-3">
    <div class="rad-col-lg-7">
        <div class="uif-card">
            <div class="uif-card-body">
                <h5 class="uif-card-title">Test Items</h5>
                <?php if (empty($items)) { ?>
                    <div class="uif-text-muted">No items defined.</div>
                <?php } else { ?>
                    <div class="uif-table-scroll">
                        <table class="uif-table rad-align-middle">
                            <thead>
                                <tr>
                                    <th>Name</th>
                                    <th>Type</th>
                                    <th>URL</th>
                                    <th>Expected</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($items as $item) { ?>
                                    <tr>
                                        <td><?php echo htmlspecialchars($item['s_name']); ?></td>
                                        <td><?php echo htmlspecialchars($item['s_type']); ?></td>
                                        <td class="uif-text-sm uif-text-muted"><?php echo htmlspecialchars($item['s_url'] ?? ''); ?></td>
                                        <td class="uif-text-sm uif-text-muted"><?php echo htmlspecialchars($item['s_expected'] ?? ''); ?></td>
                                    </tr>
                                <?php } ?>
                            </tbody>
                        </table>
                    </div>
                <?php } ?>
            </div>
        </div>
    </div>
    <div class="rad-col-lg-5">
        <div class="uif-card rad-h-full">
            <div class="uif-card-body">
                <h5 class="uif-card-title">Recent Runs</h5>
                <?php if (empty($runs)) { ?>
                    <div class="uif-text-muted">No runs yet.</div>
                <?php } else { ?>
                    <div class="uif-table-scroll">
                        <table class="uif-table rad-align-middle">
                            <thead>
                                <tr>
                                    <th>Started</th>
                                    <th>Status</th>
                                    <th>Passed</th>
                                    <th>Failed</th>
                                    <th>Blocked</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($runs as $run) { ?>
                                    <tr>
                                        <td class="uif-text-sm uif-text-muted"><?php echo htmlspecialchars($run['createstamp']); ?></td>
                                        <td><?php echo htmlspecialchars($run['s_status']); ?></td>
                                        <td><?php echo (int)($run['passed_count'] ?? 0); ?></td>
                                        <td><?php echo (int)($run['failed_count'] ?? 0); ?></td>
                                        <td><?php echo (int)($run['blocked_count'] ?? 0); ?></td>
                                    </tr>
                                <?php } ?>
                            </tbody>
                        </table>
                    </div>
                <?php } ?>
            </div>
        </div>
    </div>
</div>
