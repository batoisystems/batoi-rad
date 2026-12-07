<?php
$statusCounts = $this->runData['data']['status_counts'] ?? [];
$scopeCounts = $this->runData['data']['scope_counts'] ?? [];
$recentRuns = $this->runData['data']['recent_runs'] ?? [];
$trend = $this->runData['data']['trend'] ?? [];

$statusMap = [];
foreach ($statusCounts as $row) {
    $statusMap[$row['s_status']] = (int)$row['total'];
}
$scopeMap = [];
foreach ($scopeCounts as $row) {
    $scopeMap[$row['s_scope']] = (int)$row['total'];
}

$totalRuns = array_sum($statusMap);
$passed = $statusMap['passed'] ?? 0;
$failed = $statusMap['failed'] ?? 0;
$inProgress = $statusMap['in_progress'] ?? ($statusMap['pending'] ?? 0);
$blocked = $statusMap['blocked'] ?? 0;
$passRate = $totalRuns > 0 ? round(($passed / $totalRuns) * 100, 1) : 0;
?>

<div class="uif-form-grid-12 rad-grid rad-g-3 uif-mb-4">
    <div class="rad-col-md-3">
        <div class="uif-card rad-h-full">
            <div class="uif-card-body">
                <div class="uif-text-muted uif-text-sm rad-text-uppercase uif-mb-1">Total Runs</div>
                <div class="rad-display-6 rad-mb-0"><?php echo $totalRuns; ?></div>
            </div>
        </div>
    </div>
    <div class="rad-col-md-3">
        <div class="uif-card rad-h-full">
            <div class="uif-card-body">
                <div class="uif-text-muted uif-text-sm rad-text-uppercase uif-mb-1">Passed</div>
                <div class="uif-flex uif-items-center uif-justify-between">
                    <div class="rad-h4 rad-mb-0"><?php echo $passed; ?></div>
                    <span class="uif-badge rad-text-bg-success"><?php echo $passRate; ?>%</span>
                </div>
            </div>
        </div>
    </div>
    <div class="rad-col-md-3">
        <div class="uif-card rad-h-full">
            <div class="uif-card-body">
                <div class="uif-text-muted uif-text-sm rad-text-uppercase uif-mb-1">In Progress</div>
                <div class="rad-h4 rad-mb-0"><?php echo $inProgress; ?></div>
            </div>
        </div>
    </div>
    <div class="rad-col-md-3">
        <div class="uif-card rad-h-full">
            <div class="uif-card-body">
                <div class="uif-text-muted uif-text-sm rad-text-uppercase uif-mb-1">Blocked/Failed</div>
                <div class="rad-h4 rad-mb-0"><?php echo $blocked + $failed; ?></div>
            </div>
        </div>
    </div>
</div>

<div class="uif-card uif-mb-4">
    <div class="uif-card-body">
        <h6 class="uif-card-title uif-mb-3">Run mix by scope</h6>
        <?php if (empty($scopeMap)) { ?>
            <p class="uif-text-muted rad-mb-0">No runs recorded yet.</p>
        <?php } else { ?>
            <?php foreach ($scopeMap as $scope => $count) {
                $pct = $totalRuns > 0 ? round(($count / $totalRuns) * 100) : 0;
                $label = $scope === 'microservice' ? 'Microservicelet' : ($scope === 'api' ? 'API Endpoint' : 'Route');
            ?>
                <div class="uif-mb-2">
                    <div class="uif-flex uif-justify-between uif-text-sm">
                        <span><?php echo htmlspecialchars($label); ?></span>
                        <span class="uif-text-muted"><?php echo $count; ?> runs</span>
                    </div>
                    <div class="uif-progress" style="height: 6px;">
                        <div class="uif-progress-bar" role="progressbar" style="width: <?php echo $pct; ?>%;" aria-valuenow="<?php echo $pct; ?>" aria-valuemin="0" aria-valuemax="100"></div>
                    </div>
                </div>
            <?php } ?>
        <?php } ?>
    </div>
</div>

<div class="uif-card uif-mb-4">
    <div class="uif-card-body">
        <h6 class="uif-card-title uif-mb-3">Outcome trend (last 14 days)</h6>
        <?php if (empty($trend)) { ?>
            <p class="uif-text-muted rad-mb-0">Trend not available yet.</p>
        <?php } else { ?>
            <div class="uif-table-scroll">
                <table class="uif-table rad-table-sm rad-align-middle rad-mb-0">
                    <thead>
                        <tr>
                            <th>Date</th>
                            <th>Passed</th>
                            <th>Failed</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($trend as $row) { ?>
                            <tr>
                                <td><?php echo htmlspecialchars($row['d']); ?></td>
                                <td>
                                    <div class="uif-flex uif-items-center uif-gap-2">
                                        <span class="uif-badge rad-text-bg-success"><?php echo (int)$row['passed']; ?></span>
                                        <div class="uif-progress rad-flex-grow-1" style="height: 6px;">
                                            <div class="uif-progress-bar rad-bg-success" style="width: <?php echo min(100, ((int)$row['passed'] * 10)); ?>%;"></div>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <div class="uif-flex uif-items-center uif-gap-2">
                                        <span class="uif-badge rad-text-bg-danger"><?php echo (int)$row['failed']; ?></span>
                                        <div class="uif-progress rad-flex-grow-1" style="height: 6px;">
                                            <div class="uif-progress-bar rad-bg-danger" style="width: <?php echo min(100, ((int)$row['failed'] * 10)); ?>%;"></div>
                                        </div>
                                    </div>
                                </td>
                            </tr>
                        <?php } ?>
                    </tbody>
                </table>
            </div>
        <?php } ?>
    </div>
</div>

<div class="uif-card">
    <div class="uif-card-body">
        <div class="uif-flex uif-justify-between uif-items-center uif-mb-2">
            <h6 class="uif-card-title rad-mb-0">Recent Runs</h6>
            <a href="<?php echo $this->runData['route']['rad_admin_url']; ?>/testplan/view" class="uif-btn uif-btn-sm uif-btn-outline-neutral">Back to plans</a>
        </div>
        <?php if (empty($recentRuns)) { ?>
            <p class="uif-text-muted rad-mb-0">No runs recorded yet.</p>
        <?php } else { ?>
            <div class="uif-table-scroll">
                <table class="uif-table rad-table-sm rad-align-middle rad-mb-0">
                    <thead>
                        <tr>
                            <th>Plan</th>
                            <th>Scope</th>
                            <th>Status</th>
                            <th>Started</th>
                            <th>Passed</th>
                            <th>Failed</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($recentRuns as $run) { ?>
                            <tr>
                                <td><?php echo htmlspecialchars($run['plan_name'] ?? ''); ?></td>
                                <td class="uif-text-muted uif-text-sm"><?php echo htmlspecialchars($run['s_scope'] ?? ''); ?></td>
                                <td><span class="uif-badge rad-text-bg-light"><?php echo htmlspecialchars($run['s_status'] ?? ''); ?></span></td>
                                <td class="uif-text-muted uif-text-sm"><?php echo htmlspecialchars($run['createstamp']); ?></td>
                                <td><?php echo (int)($run['passed_count'] ?? 0); ?></td>
                                <td><?php echo (int)($run['failed_count'] ?? 0); ?></td>
                                <td class="uif-text-right">
                                    <a class="uif-btn uif-btn-sm uif-btn-outline-primary" href="<?php echo $this->runData['route']['rad_admin_url']; ?>/testrun/viewone/<?php echo (int)$run['id']; ?>">Open</a>
                                </td>
                            </tr>
                        <?php } ?>
                    </tbody>
                </table>
            </div>
        <?php } ?>
    </div>
</div>
