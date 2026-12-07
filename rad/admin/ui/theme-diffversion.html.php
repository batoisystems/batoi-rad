<?php
$diffData = $this->runData['data']['diff'] ?? [];
$template = $diffData['template'] ?? '';
$version = $diffData['version'] ?? [];
$diff = $diffData['diff'] ?? [];
$radAdminUrl = $this->runData['route']['rad_admin_url'];
$backUrl = $this->runData['route']['backlink'] ?? ($radAdminUrl . '/theme/viewone/' . urlencode($template));
?>
<div class="rad-container">
    <div class="uif-flex uif-justify-between uif-items-center uif-mb-4 uif-flex-wrap uif-gap-3">
        <div>
            <a class="rad-text-decoration-none uif-text-sm" href="<?php echo $backUrl; ?>">
                <span data-uif-icon="arrow-left" aria-hidden="true"></span> Back to Template
            </a>
            <h2 class="uif-mb-1 uif-mt-2">Diff: <?php echo htmlspecialchars($template); ?></h2>
            <div class="uif-text-muted uif-text-sm">
                Version <?php echo htmlspecialchars($version['id'] ?? ''); ?> vs Current
            </div>
        </div>
        <div class="uif-flex uif-gap-2">
            <a href="<?php echo $radAdminUrl; ?>/theme/downloadversion/<?php echo urlencode($template); ?>/<?php echo urlencode($version['id'] ?? ''); ?>" class="uif-btn uif-btn-outline-primary uif-btn-sm">
                <span data-uif-icon="download" aria-hidden="true"></span> Download Version
            </a>
            <form action="<?php echo $radAdminUrl; ?>/theme/restoreversion/<?php echo urlencode($template); ?>/<?php echo urlencode($version['id'] ?? ''); ?>" method="post">
                <button type="submit" class="uif-btn uif-btn-danger uif-btn-sm" onclick="return confirm('Restore this version?');">
                    <span data-uif-icon="rotate-counter-clockwise" aria-hidden="true"></span> Restore
                </button>
            </form>
        </div>
    </div>

    <?php if (empty($diff)) { ?>
        <div class="uif-alert uif-alert-info">No differences found between this version and the current template.</div>
    <?php } else { ?>
        <div class="diff-viewer uif-card">
            <div class="uif-card-body">
                <div class="uif-form-grid-12 rad-grid">
                    <div class="rad-col-md-6">
                        <h6 class="uif-text-muted uif-mb-2">Version <?php echo htmlspecialchars($version['id'] ?? ''); ?></h6>
                    </div>
                    <div class="rad-col-md-6">
                        <h6 class="uif-text-muted uif-mb-2">Current</h6>
                    </div>
                </div>
                <?php foreach ($diff as $chunk) { ?>
                    <div class="uif-form-grid-12 rad-grid uif-text-sm diff-row diff-<?php echo $chunk['type']; ?>">
                        <div class="rad-col-md-6">
                            <div class="diff-line">
                                <span class="diff-lineno"><?php echo $chunk['old_line'] ?? ''; ?></span>
                                <pre><?php echo htmlspecialchars($chunk['old'] ?? ''); ?></pre>
                            </div>
                        </div>
                        <div class="rad-col-md-6">
                            <div class="diff-line">
                                <span class="diff-lineno"><?php echo $chunk['new_line'] ?? ''; ?></span>
                                <pre><?php echo htmlspecialchars($chunk['new'] ?? ''); ?></pre>
                            </div>
                        </div>
                    </div>
                <?php } ?>
            </div>
        </div>
    <?php } ?>
</div>
<style>
.diff-viewer pre {
    margin: 0;
    background: transparent;
    border: none;
    white-space: pre-wrap;
}
.diff-row {
    border-bottom: 1px solid #f1f3f5;
    padding: 6px 0;
}
.diff-line {
    display: flex;
    gap: 12px;
}
.diff-lineno {
    width: 40px;
    text-align: right;
    color: #6c757d;
}
.diff-equal {
    background: #fff;
}
.diff-insert {
    background: #e8f7ee;
}
.diff-delete {
    background: #fdecea;
}
.diff-replace {
    background: #fff7e6;
}
</style>
