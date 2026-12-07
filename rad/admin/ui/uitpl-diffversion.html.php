<?php
$detail = $this->runData['data']['template'] ?? [];
$relative = $detail['relative'] ?? '';
$version = $detail['version'] ?? '';
$diff = $this->runData['data']['diff'] ?? [];
?>
<div class="rad-container-wide uif-py-3">
    <div class="uif-card uif-mb-3">
        <div class="uif-card-body uif-flex uif-justify-between uif-flex-wrap uif-gap-2">
            <div>
                <div class="uif-text-muted uif-text-sm">Diff</div>
                <div class="rad-fw-semibold"><?php echo htmlspecialchars($relative); ?></div>
                <div class="uif-text-sm uif-text-muted">Version: <code><?php echo htmlspecialchars($version); ?></code></div>
            </div>
            <a href="<?php echo $this->runData['route']['backlink']; ?>" class="uif-btn uif-btn-outline-neutral">Back</a>
        </div>
    </div>
    <div class="uif-card">
        <div class="uif-card-body">
            <?php if (empty($diff)) { ?>
                <div class="uif-alert uif-alert-warning rad-mb-0">No diff available.</div>
            <?php } else { ?>
                <div class="uif-table-scroll">
                    <table class="uif-table rad-table-sm rad-font-monospace">
                        <thead>
                            <tr>
                                <th style="width:60px;">Old</th>
                                <th style="width:60px;">New</th>
                                <th>Content</th>
                            </tr>
                        </thead>
                        <tbody>
                        <?php foreach ($diff as $row) {
                            $type = $row['type'] ?? '';
                            $old = $row['old'] ?? '';
                            $new = $row['new'] ?? '';
                            $oldLine = $row['old_line'] ?? '';
                            $newLine = $row['new_line'] ?? '';
                            $tone = $type === 'insert' ? 'table-success' : ($type === 'delete' ? 'table-danger' : ($type === 'replace' ? 'table-warning' : ''));
                            $content = $type === 'delete' ? $old : $new;
                        ?>
                            <tr class="<?php echo $tone; ?>">
                                <td><?php echo htmlspecialchars((string)$oldLine); ?></td>
                                <td><?php echo htmlspecialchars((string)$newLine); ?></td>
                                <td><?php echo htmlspecialchars($content); ?></td>
                            </tr>
                        <?php } ?>
                        </tbody>
                    </table>
                </div>
            <?php } ?>
        </div>
    </div>
</div>
