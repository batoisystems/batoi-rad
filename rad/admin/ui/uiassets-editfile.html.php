<?php
$assetPath = $this->runData['data']['asset_relative'] ?? '';
$assetFile = $this->runData['data']['asset_filename'] ?? basename($assetPath);
$assetPublicUrl = $this->runData['data']['asset_public_url'] ?? '';
$extension = $this->runData['data']['asset_extension'] ?? '';

$encodedSegments = array_map('rawurlencode', array_filter(explode('/', $assetPath), function ($segment) {
    return $segment !== '';
}));
$encodedPath = implode('/', $encodedSegments);
$downloadUrl = $this->runData['route']['rad_admin_url'] . '/uiassets/download/' . $encodedPath;
$previewUrl = $this->runData['route']['rad_admin_url'] . '/uiassets/preview/' . $encodedPath;
$saveUrl = $this->runData['config']['sys']['base_url'] . '/rad-admin/uiassets/savefile';
$aiUrl = $this->runData['config']['sys']['base_url'] . '/rad-admin/uiassets/aiassist';
?>

<div class="rad-container-wide uif-py-3">
    <div class="uif-card uif-mb-3">
        <div class="uif-card-body uif-flex uif-flex-wrap uif-justify-between uif-items-start uif-gap-3">
            <div>
                <div class="uif-text-muted uif-text-sm">Editing Asset</div>
                <div class="rad-fw-semibold rad-fs-5"><?php echo htmlspecialchars($assetFile); ?></div>
                <div class="uif-text-sm uif-text-muted">Path: <code><?php echo htmlspecialchars('/assets/' . $assetPath); ?></code></div>
                <div class="uif-text-sm uif-text-muted">Public URL: <code id="asset-public-url"><?php echo htmlspecialchars($assetPublicUrl); ?></code></div>
            </div>
            <div class="rad-btn-group rad-btn-group-sm" role="group">
                <a class="uif-btn uif-btn-outline-neutral" href="<?php echo htmlspecialchars($downloadUrl); ?>" target="_blank">
                    <span class="rad-me-1" data-uif-icon="download" aria-hidden="true"></span>Download
                </a>
                <a class="uif-btn uif-btn-outline-neutral" href="<?php echo htmlspecialchars($previewUrl); ?>" target="_blank">
                    <span class="rad-me-1" data-uif-icon="eye" aria-hidden="true"></span>Preview
                </a>
                <button class="uif-btn uif-btn-outline-neutral" type="button" id="asset-copy-url">
                    <span class="rad-me-1" data-uif-icon="link" aria-hidden="true"></span>Copy URL
                </button>
            </div>
        </div>
    </div>

<?php if (!empty($this->runData['config']['sys']['ai_code_assist_enabled'])) { ?>
    <div class="uif-alert rad-alert-light uif-border uif-flex uif-flex-wrap uif-justify-between uif-items-center uif-gap-3">
        <div class="uif-flex uif-items-center uif-gap-2">
            <span class="uif-text-primary"><span data-uif-icon="wand" aria-hidden="true"></span></span>
            <div>
                <strong>AI Assist</strong>
                <div class="uif-text-sm uif-text-muted">Place the cursor inside the editor and press <kbd>Shift</kbd> + <kbd>Space</kbd> to request inline help.</div>
            </div>
        </div>
        <div class="uif-flex uif-items-center uif-gap-2">
            <button type="button" class="uif-btn uif-btn-outline-primary uif-btn-sm" id="asset-ai-btn">
                <span class="rad-me-1" data-uif-icon="spark" aria-hidden="true"></span>Ask AI
            </button>
            <small class="uif-text-muted" id="asset-ai-status">Ready.</small>
        </div>
    </div>

<?php } ?>
    <div class="uif-card">
            <div class="rad-card-header uif-flex uif-flex-wrap uif-justify-between uif-items-center uif-gap-2">
                <div class="rad-btn-group rad-btn-group-sm" role="group">
                    <button class="uif-btn uif-btn-outline-neutral" id="asset-format-btn">
                        <span class="rad-me-1" data-uif-icon="code" aria-hidden="true"></span>Format
                    </button>
                    <button class="uif-btn uif-btn-outline-neutral" id="asset-wrap-btn">
                        <span class="rad-me-1" data-uif-icon="textarea" aria-hidden="true"></span>Wrap
                    </button>
                    <button class="uif-btn uif-btn-outline-neutral" id="asset-undo-btn" title="Undo">
                        <span data-uif-icon="rotate-counter-clockwise" aria-hidden="true"></span>
                    </button>
                    <button class="uif-btn uif-btn-outline-neutral" id="asset-redo-btn" title="Redo">
                        <span data-uif-icon="refresh" aria-hidden="true"></span>
                    </button>
                </div>
                <div class="uif-text-sm uif-text-muted" id="asset-save-status">No changes yet.</div>
            </div>
        <div class="uif-card-body uif-p-0">
            <div id="asset-editor"
                 data-path="<?php echo htmlspecialchars($assetPath); ?>"
                 data-extension="<?php echo htmlspecialchars($extension); ?>"
                 data-save-url="<?php echo htmlspecialchars($saveUrl); ?>"
                 data-ai-url="<?php echo htmlspecialchars($aiUrl); ?>"
                 style="height: 620px;">
            </div>
        </div>
    </div>
</div>
