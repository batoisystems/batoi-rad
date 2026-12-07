<?php
$diffData = $this->runData['data']['diff'] ?? [];
$template = $diffData['template'] ?? '';
$version = $diffData['version'] ?? [];
$diff = $diffData['diff'] ?? [];
$branch = $diffData['branch'] ?? 'live';
$microserviceName = $diffData['microservice_name'] ?? '';
$controllerName = $diffData['controller_name'] ?? '';
$radAdminUrl = $this->runData['route']['rad_admin_url'];
$backUrl = $this->runData['route']['backlink'] ?? $radAdminUrl . '/controller/view';
$timezone = $this->runData['entity']['timezone'] ?? ($this->runData['config']['sys']['timezone_default'] ?? 'UTC');
$branchQuery = '?branch=' . ($branch === 'beta' ? 'beta' : 'live');
$downloadUrl = $radAdminUrl . '/controller/downloadversion/' . urlencode($this->runData['route']['pathparts'][3] ?? '') . '/' . urlencode($this->runData['route']['pathparts'][4] ?? '') . '/' . urlencode($version['id'] ?? '') . $branchQuery;
$restoreUrl = $radAdminUrl . '/controller/restoreversion/' . urlencode($this->runData['route']['pathparts'][3] ?? '') . '/' . urlencode($this->runData['route']['pathparts'][4] ?? '') . '/' . urlencode($version['id'] ?? '') . $branchQuery;
$currentLabel = $branch === 'beta' ? 'Current Beta' : 'Current Live';
?>
<div class="uif-flex uif-justify-between uif-items-center uif-mb-4 uif-flex-wrap uif-gap-3">
    <div>
        <a class="rad-text-decoration-none uif-text-sm" href="<?php echo htmlspecialchars($backUrl); ?>">
            <span data-uif-icon="arrow-left" aria-hidden="true"></span> Back to Controller Code
        </a>
        <h2 class="uif-mb-1 uif-mt-2">Controller Diff</h2>
        <div class="uif-text-muted uif-text-sm">
            <?php echo htmlspecialchars($template); ?> · Branch: <?php echo htmlspecialchars(strtoupper($branch)); ?>
        </div>
    </div>
    <div class="uif-flex uif-flex-wrap uif-gap-2">
        <a href="<?php echo htmlspecialchars($downloadUrl); ?>" class="uif-btn uif-btn-outline-primary">
            <span data-uif-icon="download" aria-hidden="true"></span> Download Version
        </a>
        <form action="<?php echo htmlspecialchars($restoreUrl); ?>" method="post" class="rad-d-inline">
            <button type="submit" class="uif-btn uif-btn-outline-danger" onclick="return confirm('Restore this version to the current branch?');">
                <span data-uif-icon="rotate-counter-clockwise" aria-hidden="true"></span> Restore This Version
            </button>
        </form>
    </div>
</div>

<div class="uif-form-grid-12 rad-grid rad-g-3 uif-mb-4">
    <div class="rad-col-md-3">
        <div class="uif-card rad-h-full">
            <div class="uif-card-body">
                <div class="uif-text-muted rad-text-uppercase uif-text-sm uif-mb-1">Microservicelet</div>
                <div class="rad-fw-semibold"><?php echo htmlspecialchars($microserviceName ?: 'n/a'); ?></div>
            </div>
        </div>
    </div>
    <div class="rad-col-md-3">
        <div class="uif-card rad-h-full">
            <div class="uif-card-body">
                <div class="uif-text-muted rad-text-uppercase uif-text-sm uif-mb-1">Controller</div>
                <div class="rad-fw-semibold"><?php echo htmlspecialchars($controllerName ?: 'n/a'); ?></div>
            </div>
        </div>
    </div>
    <div class="rad-col-md-3">
        <div class="uif-card rad-h-full">
            <div class="uif-card-body">
                <div class="uif-text-muted rad-text-uppercase uif-text-sm uif-mb-1">Version</div>
                <div class="rad-fw-semibold rad-text-break"><?php echo htmlspecialchars($version['id'] ?? ''); ?></div>
                <div class="uif-text-sm uif-text-muted"><?php echo isset($version['timestamp']) ? \Core\Sys\TimeHelper::formatUtc($version['timestamp'], $timezone) : 'Timestamp unavailable'; ?></div>
            </div>
        </div>
    </div>
    <div class="rad-col-md-3">
        <div class="uif-card rad-h-full">
            <div class="uif-card-body">
                <div class="uif-text-muted rad-text-uppercase uif-text-sm uif-mb-1">Saved By</div>
                <div class="rad-fw-semibold"><?php echo htmlspecialchars($version['user'] ?? 'RAD Admin'); ?></div>
                <div class="uif-text-sm uif-text-muted"><?php echo htmlspecialchars($version['note'] ?? 'No note recorded.'); ?></div>
            </div>
        </div>
    </div>
</div>

<div class="uif-alert rad-alert-light uif-border uif-mb-4">
    Review the left side as the saved version and the right side as the current branch content. Restoring will replace the current branch file with the selected saved version.
</div>

<?php if (empty($diff)) { ?>
    <div class="uif-alert uif-alert-info">No differences found between this version and the current controller code.</div>
<?php } else { ?>
    <div class="uif-card diff-viewer">
        <div class="rad-card-header uif-flex uif-justify-between uif-items-center uif-flex-wrap uif-gap-2">
            <strong>Diff Viewer</strong>
            <span class="uif-text-muted uif-text-sm"><?php echo count($diff); ?> change row(s)</span>
        </div>
        <div class="uif-card-body">
            <div class="uif-form-grid-12 rad-grid uif-mb-2">
                <div class="rad-col-md-6">
                    <h6 class="uif-text-muted rad-mb-0">Saved Version <?php echo htmlspecialchars($version['id'] ?? ''); ?></h6>
                </div>
                <div class="rad-col-md-6">
                    <h6 class="uif-text-muted rad-mb-0"><?php echo htmlspecialchars($currentLabel); ?></h6>
                </div>
            </div>
            <?php foreach ($diff as $chunk) { ?>
                <div class="uif-form-grid-12 rad-grid uif-text-sm diff-row diff-<?php echo htmlspecialchars($chunk['type'] ?? 'equal'); ?>">
                    <div class="rad-col-md-6">
                        <div class="diff-line">
                            <span class="diff-lineno"><?php echo htmlspecialchars((string)($chunk['old_line'] ?? '')); ?></span>
                            <pre><?php echo htmlspecialchars($chunk['old'] ?? ''); ?></pre>
                        </div>
                    </div>
                    <div class="rad-col-md-6">
                        <div class="diff-line">
                            <span class="diff-lineno"><?php echo htmlspecialchars((string)($chunk['new_line'] ?? '')); ?></span>
                            <pre><?php echo htmlspecialchars($chunk['new'] ?? ''); ?></pre>
                        </div>
                    </div>
                </div>
            <?php } ?>
        </div>
    </div>
<?php } ?>
<style>
.diff-viewer pre {
    margin: 0;
    background: transparent;
    border: none;
    white-space: pre-wrap;
    word-break: break-word;
}
.diff-row {
    border-bottom: 1px solid #f1f3f5;
    padding: 8px 0;
}
.diff-line {
    display: flex;
    gap: 12px;
    align-items: flex-start;
}
.diff-lineno {
    width: 40px;
    flex: 0 0 40px;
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
