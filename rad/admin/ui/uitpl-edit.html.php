<?php
$detail = $this->runData['data']['template'] ?? [];
$relative = $detail['relative'] ?? '';
$content = $detail['content'] ?? '';
$encoded = rtrim(strtr(base64_encode($relative), '+/', '-_'), '=');
$backUrl = $this->runData['route']['rad_admin_url'] . '/uitpl/viewone/' . $encoded;
?>
<div class="rad-container-wide uif-py-3">
    <div class="uif-card uif-mb-3">
        <div class="uif-card-body uif-flex uif-justify-between uif-flex-wrap uif-gap-2">
            <div>
                <div class="uif-text-muted uif-text-sm">Editing</div>
                <div class="rad-fw-semibold"><?php echo htmlspecialchars($relative); ?></div>
            </div>
            <div class="uif-flex uif-gap-2">
                <a href="<?php echo $backUrl; ?>" class="uif-btn uif-btn-outline-neutral">Back</a>
                <button type="submit" form="uitpl-edit-form" class="uif-btn rad-btn-primary">Save & Version</button>
            </div>
        </div>
    </div>
    <div class="uif-card">
        <div class="uif-card-body">
            <form method="post" id="uitpl-edit-form">
                <input type="hidden" name="template_content" id="uitpl-editor-input" value="<?php echo htmlspecialchars($content); ?>">
                <div id="uitpl-editor"
                     data-language="php"
                     data-content="<?php echo htmlspecialchars($content, ENT_QUOTES, 'UTF-8'); ?>"
                     style="height: 620px;">
                </div>
            </form>
        </div>
    </div>
</div>
