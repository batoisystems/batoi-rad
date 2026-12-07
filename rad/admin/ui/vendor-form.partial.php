<?php
$radAdminUrl = $this->runData['route']['rad_admin_url'];
$vendorData = $vendorData ?? [];
$actionUrl = $actionUrl ?? ($radAdminUrl . '/vendor/add');
$submitLabel = $submitLabel ?? 'Save';
$showHandleInput = $showHandleInput ?? true;
?>
<form action="<?php echo $actionUrl; ?>" method="post">
    <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($this->runData['request']->csrf_token); ?>">
    <div class="uif-form-grid-12 rad-grid rad-g-3">
        <div class="rad-col-md-6">
            <label class="uif-label">Library Name <span class="uif-text-danger">*</span></label>
            <input type="text" name="s_title" class="uif-input" value="<?php echo htmlspecialchars($vendorData['s_title'] ?? ''); ?>" required>
        </div>
        <div class="rad-col-md-6">
            <label class="uif-label">Handle (folder name)</label>
            <input type="text" name="s_handle" class="uif-input" value="<?php echo htmlspecialchars($vendorData['s_handle'] ?? ''); ?>" <?php echo $showHandleInput ? '' : 'readonly'; ?>>
            <small class="uif-text-muted">Matches the directory under <code>rad/vendor/handle</code>.</small>
        </div>
        <div class="rad-col-md-6">
            <label class="uif-label">Category</label>
            <input type="text" name="s_category" class="uif-input" value="<?php echo htmlspecialchars($vendorData['s_category'] ?? ''); ?>" placeholder="Messaging, Payments, Security...">
        </div>
        <div class="rad-col-md-6">
            <label class="uif-label">Documentation URL</label>
            <input type="url" name="s_doc_url" class="uif-input" value="<?php echo htmlspecialchars($vendorData['s_doc_url'] ?? ''); ?>">
        </div>
        <div class="rad-col-md-6">
            <label class="uif-label">Source/Repository URL</label>
            <input type="url" name="s_source_url" class="uif-input" value="<?php echo htmlspecialchars($vendorData['s_source_url'] ?? ''); ?>">
        </div>
        <div class="rad-col-md-6">
            <label class="uif-label">Install Path</label>
            <input type="text" name="s_install_path" class="uif-input" value="<?php echo htmlspecialchars($vendorData['s_install_path'] ?? ''); ?>" placeholder="<?php echo htmlspecialchars($this->runData['config']['dir']['vendor'] . '/your-library'); ?>">
        </div>
        <div class="rad-col-md-6">
            <label class="uif-label">Latest Version (available)</label>
            <input type="text" name="s_version_available" class="uif-input" value="<?php echo htmlspecialchars($vendorData['s_version_available'] ?? ''); ?>">
        </div>
        <div class="rad-col-md-6">
            <label class="uif-label">Installed Version</label>
            <input type="text" name="s_version_installed" class="uif-input" value="<?php echo htmlspecialchars($vendorData['s_version_installed'] ?? ''); ?>">
        </div>
        <div class="uif-col-12">
            <label class="uif-label">Summary</label>
            <textarea name="s_summary" class="uif-input" rows="2"><?php echo htmlspecialchars($vendorData['s_summary'] ?? ''); ?></textarea>
        </div>
        <div class="uif-col-12">
            <label class="uif-label">Usage Notes</label>
            <textarea name="s_usage_notes" class="uif-input" rows="6" placeholder="Use HTML; wrap code in &lt;pre&gt;&lt;code&gt;...&lt;/code&gt;&lt;/pre&gt;."><?php echo $vendorData['s_usage_notes'] ?? ''; ?></textarea>
        </div>
        <div class="uif-col-12 uif-text-right">
            <button type="submit" class="uif-btn rad-btn-primary"><?php echo htmlspecialchars($submitLabel); ?></button>
        </div>
    </div>
</form>
