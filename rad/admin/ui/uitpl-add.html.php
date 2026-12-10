<?php
$backUrl = $this->runData['route']['rad_admin_url'] . '/uitpl/view';
?>
<div class="rad-container-wide uif-py-3">
    <div class="uif-card">
        <div class="uif-card-body">
            <form method="post">
                <div class="uif-mb-3">
                    <label for="uitpl-add-template_path" class="uif-label">Template Path (relative to <code>rad/data/uitpl</code>)</label>
                    <input id="uitpl-add-template_path" type="text" class="uif-input" name="template_path" placeholder="auth/forgot-password.php" required>
                    <div class="rad-field-help">Allowed: letters, numbers, dashes, underscores, slashes, and .php extension.</div>
                </div>
                <div class="uif-mb-3">
                    <label for="uitpl-add-template_content" class="uif-label">Template Content</label>
                    <textarea id="uitpl-add-template_content" class="uif-input rad-font-monospace" name="template_content" rows="18" placeholder="&lt;section&gt;...&lt;/section&gt;"></textarea>
                </div>
                <div class="uif-flex uif-gap-2">
                    <button type="submit" class="uif-btn rad-btn-primary">Create Template</button>
                    <a href="<?php echo $backUrl; ?>" class="uif-btn uif-btn-outline-neutral">Cancel</a>
                </div>
            </form>
        </div>
    </div>
</div>
