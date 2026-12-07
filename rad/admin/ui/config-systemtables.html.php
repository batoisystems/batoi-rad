<?php
$inventory = $this->runData['data']['system_table_inventory'] ?? [];
$present = (int)($this->runData['data']['total_present'] ?? 0);
$missing = (int)($this->runData['data']['total_missing'] ?? 0);
?>

<div class="uif-flex rad-justify-content-end uif-gap-2 uif-mb-3">
    <span class="uif-badge rad-text-bg-success">Present: <?php echo $present; ?></span>
    <span class="uif-badge rad-text-bg-secondary">Missing: <?php echo $missing; ?></span>
</div>

<div class="uif-card uif-shadow-sm rad-border-0">
    <div class="uif-card-body uif-p-0">
        <div class="uif-table-scroll">
            <table class="uif-table rad-table-sm rad-mb-0 rad-align-middle">
                <thead class="rad-table-head">
                    <tr>
                        <th>Name</th>
                        <th>Description</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($inventory as $row) { ?>
                        <tr>
                            <td><code><?php echo htmlspecialchars($row['name']); ?></code></td>
                            <td class="uif-text-muted uif-text-sm"><?php echo htmlspecialchars($row['description']); ?></td>
                        </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
