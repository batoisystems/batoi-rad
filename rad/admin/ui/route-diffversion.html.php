<?php
$diffData = $this->runData['data']['diff'] ?? [];
$template = $diffData['template'] ?? '';
$version = $diffData['version'] ?? [];
$diff = $diffData['diff'] ?? [];
$part = $diffData['part'] ?? '';
$radAdminUrl = $this->runData['route']['rad_admin_url'];
$backUrl = $this->runData['route']['backlink'] ?? $radAdminUrl . '/route/view';
?>
<div class="rad-container">
    <div class="uif-flex uif-justify-between uif-items-center uif-mb-4 uif-flex-wrap uif-gap-3">
        <div>
            <a class="rad-text-decoration-none uif-text-sm" href="<?php echo $backUrl; ?>">
                <span data-uif-icon="arrow-left" aria-hidden="true"></span> Back to Route
            </a>
            <h2 class="uif-mb-1 uif-mt-2">Route Diff - <?php echo htmlspecialchars($template); ?></h2>
            <div class="uif-text-muted uif-text-sm">Part: <?php echo htmlspecialchars(ucfirst($part)); ?> · Version <?php echo htmlspecialchars($version['id'] ?? ''); ?></div>
        </div>
    </div>

    <?php if (empty($diff)) { ?>
        <div class="uif-alert uif-alert-info">No differences found between this version and the current code.</div>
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
