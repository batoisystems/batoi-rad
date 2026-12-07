<?php
$lastRun = $this->runData['data']['last_run'];
$logTail = $this->runData['data']['log_tail'];
$upgrades = $this->runData['data']['upgrades'] ?? [];
?>

<div class="uif-card uif-mb-4">
    <div class="uif-card-body uif-flex uif-flex-wrap uif-justify-between uif-items-center uif-gap-3">
        <div>
            <h5 class="uif-card-title uif-mb-1">Upgrade Database</h5>
            <p class="uif-text-muted rad-mb-0">
                Upgrade scripts are versioned by ID and checksum. The RAD Admin and CLI runners share the database migration ledger and execution lock.
            </p>
        </div>
    </div>
</div>

<?php if (!empty($upgrades)) {
    $latestAppliedId = null;
    foreach ($upgrades as $upgradeMeta) {
        if (!empty($upgradeMeta['applied'])) {
            if ($latestAppliedId === null || strcmp($upgradeMeta['id'], $latestAppliedId) > 0) {
                $latestAppliedId = $upgradeMeta['id'];
            }
        }
    }

    $sortedUpgrades = $upgrades;
    usort($sortedUpgrades, function ($a, $b) {
        $aTime = $a['executed_at'] ?? '';
        $bTime = $b['executed_at'] ?? '';
        $aPending = empty($aTime);
        $bPending = empty($bTime);
        if ($aPending && !$bPending) {
            return -1;
        }
        if ($bPending && !$aPending) {
            return 1;
        }
        if ($aPending && $bPending) {
            return strcmp($b['id'], $a['id']);
        }
        $timeComparison = strcmp($bTime, $aTime);
        if ($timeComparison !== 0) {
            return $timeComparison;
        }
        return strcmp($b['id'], $a['id']);
    });
?>
    <div class="uif-card uif-mb-4">
        <div class="uif-card-body">
            <h6 class="uif-card-title">Upgrade Status</h6>
            <div class="uif-table-scroll">
                <table class="uif-table rad-table-sm rad-table-hover rad-align-middle rad-mb-0">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Description</th>
                            <th>Status</th>
                            <th>Executed At</th>
                            <th class="uif-text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($sortedUpgrades as $upgrade) { ?>
                            <tr>
                                <td><code><?php echo htmlspecialchars($upgrade['id']); ?></code></td>
                                <td><?php echo htmlspecialchars($upgrade['description']); ?></td>
                                <td>
                                    <?php if ($upgrade['applied']) { ?>
                                        <span class="uif-badge rad-bg-success rad-me-2">Applied</span>
                                    <?php } else { ?>
                                        <span class="uif-badge rad-bg-warning rad-text-dark"><?php echo htmlspecialchars(ucfirst($upgrade['status'] ?? 'pending')); ?></span>
                                    <?php } ?>
                                    <?php if (empty($upgrade['checksum_valid'])) { ?>
                                        <span class="uif-badge rad-bg-danger rad-ms-1">Checksum changed</span>
                                    <?php } ?>
                                </td>
                                <td><?php echo $upgrade['executed_at'] ? htmlspecialchars($upgrade['executed_at']) : '—'; ?></td>
                                <td class="uif-text-right">
                                    <div class="rad-d-inline-flex uif-gap-2">
                                        <?php if (!$upgrade['applied'] && !$upgrade['locked']) { ?>
                                            <form method="post" class="rad-mb-0">
                                                <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($this->runData['request']->csrf_token ?? '', ENT_QUOTES, 'UTF-8'); ?>">
                                                <button type="submit" name="run_upgrade" value="1" class="uif-btn uif-btn-sm rad-btn-primary">
                                                    <span class="rad-me-1" data-uif-icon="repeat" aria-hidden="true"></span>Run Upgrade
                                                </button>
                                            </form>
                                        <?php } elseif ($upgrade['locked']) { ?>
                                            <span class="uif-badge rad-bg-secondary rad-align-self-center">Locked</span>
                                        <?php } ?>
                                        <?php if ($upgrade['applied'] && !empty($upgrade['has_rollback']) && $latestAppliedId === $upgrade['id']) { ?>
                                            <form method="post" class="rad-mb-0">
                                                <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($this->runData['request']->csrf_token ?? '', ENT_QUOTES, 'UTF-8'); ?>">
                                                <button type="submit" name="run_rollback" value="<?php echo htmlspecialchars($upgrade['id']); ?>" class="uif-btn uif-btn-sm uif-btn-outline-danger">
                                                    <span class="rad-me-1" data-uif-icon="corner-down-left" aria-hidden="true"></span>Rollback
                                                </button>
                                            </form>
                                        <?php } ?>
                                    </div>
                                </td>
                            </tr>
                        <?php } ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
<?php } else { ?>
    <div class="uif-alert uif-alert-info">No upgrade scripts were found in <code>rad/upgrades</code>.</div>
<?php } ?>

<?php if ($lastRun) { ?>
    <div class="uif-card uif-mb-4">
        <div class="uif-card-body">
            <h6 class="uif-card-title">Last Execution</h6>
            <p class="uif-mb-1">
                <strong>Status:</strong>
                <?php echo $lastRun['success'] ? '<span class="uif-badge rad-bg-success">Success</span>' : '<span class="uif-badge rad-bg-danger">Failed</span>'; ?>
            </p>
            <p class="uif-mb-2"><strong>Executed At:</strong> <?php echo htmlspecialchars($lastRun['executed_at']); ?></p>
            <?php if (!empty($lastRun['log_file'])) { ?>
                <p class="uif-text-muted uif-mb-2"><strong>Log File:</strong> <?php echo htmlspecialchars($lastRun['log_file']); ?></p>
            <?php } ?>
            <?php if (!empty($lastRun['output'])) { ?>
                <pre class="rad-mb-0"><code><?php echo htmlspecialchars(implode(PHP_EOL, $lastRun['output'])); ?></code></pre>
            <?php } else { ?>
                <p class="uif-text-muted rad-mb-0">No output was produced.</p>
            <?php } ?>
        </div>
    </div>
<?php } ?>

<div class="uif-card">
    <div class="uif-card-body">
        <h6 class="uif-card-title">Upgrade Log Tail</h6>
        <?php if (!empty($logTail)) { ?>
            <pre class="rad-mb-0"><code><?php echo htmlspecialchars(implode(PHP_EOL, $logTail)); ?></code></pre>
        <?php } else { ?>
            <p class="uif-text-muted rad-mb-0">No upgrade log entries yet.</p>
        <?php } ?>
    </div>
</div>
