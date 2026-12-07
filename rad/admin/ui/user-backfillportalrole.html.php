<?php
$updated = $this->runData['data']['backfill']['updated'] ?? [];
$targetRole = $this->runData['data']['backfill']['target_role'] ?? null;
?>

<div class="uif-card uif-shadow-sm">
    <div class="uif-card-body">
        <p>
            Default portal role ID: <strong><?php echo $targetRole ? (int)$targetRole : 'not configured'; ?></strong>
        </p>
        <?php if (empty($updated)): ?>
            <div class="uif-alert uif-alert-info rad-mb-0">
                No SaaS user required changes.
            </div>
        <?php else: ?>
            <div class="uif-alert uif-alert-success">
                <?php echo count($updated); ?> SaaS user(s) were updated.
            </div>
            <div class="uif-table-scroll">
                <table class="uif-table rad-table-sm rad-align-middle">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>UID</th>
                            <th>Name</th>
                            <th>Username</th>
                        </tr>
                    </thead>
                    <tbody>
                    <?php foreach ($updated as $row): ?>
                        <tr>
                            <td><?php echo (int)$row['id']; ?></td>
                            <td><?php echo htmlspecialchars($row['uid'] ?? ''); ?></td>
                            <td><?php echo htmlspecialchars($row['name'] ?? ''); ?></td>
                            <td><?php echo htmlspecialchars($row['username'] ?? ''); ?></td>
                        </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </div>
</div>
