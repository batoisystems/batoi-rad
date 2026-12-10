<?php
$spaces = $this->runData['data']['spaces'] ?? [];
$phrase = $this->runData['data']['phrase'] ?? [];
$radAdminUrl = $this->runData['route']['rad_admin_url'];
$isEdit = !empty($phrase);
$actionUrl = $this->runData['route']['url'];
?>

<div class="uif-flex uif-justify-between uif-items-center uif-mb-3">
    <div>
        <h2 class="rad-h4 rad-mb-0"><?php echo htmlspecialchars($this->runData['route']['h1']); ?></h2>
        <p class="uif-text-muted rad-mb-0">Create reusable snippets for platform or SaaS scopes.</p>
    </div>
    <a href="<?php echo $radAdminUrl; ?>/dotphrase/view" class="uif-btn uif-btn-outline-neutral uif-btn-sm">
        <span data-uif-icon="arrow-left" aria-hidden="true"></span> Back
    </a>
</div>

<div class="uif-card">
    <div class="uif-card-body">
        <form method="post">
            <div class="uif-mb-3">
                <label for="dotphrase-edit-s_phrase" class="uif-label">Phrase <span class="uif-text-danger">*</span></label>
                <input id="dotphrase-edit-s_phrase" type="text" name="s_phrase" class="uif-input" value="<?php echo htmlspecialchars($phrase['s_phrase'] ?? ''); ?>" required>
                <small class="uif-text-muted">Suggestion: prefix with dot (e.g., <code>.addr</code>)</small>
            </div>
            <div class="uif-mb-3">
                <label for="dotphrase-edit-s_content" class="uif-label">Content <span class="uif-text-danger">*</span></label>
                <textarea id="dotphrase-edit-s_content" name="s_content" class="uif-input" rows="5" required><?php echo htmlspecialchars($phrase['s_content'] ?? ''); ?></textarea>
            </div>
            <div class="uif-form-grid-12 rad-grid rad-g-3">
                <div class="rad-col-md-4">
                    <label for="dotphrase-edit-s_scope" class="uif-label">Scope <span class="uif-text-danger">*</span></label>
                    <select id="dotphrase-edit-s_scope" name="s_scope" class="uif-input" required>
                        <?php foreach (['platform'=>'Platform (non-SaaS)','workspace'=>'Workspace (SaaS)'] as $k=>$label): ?>
                            <option value="<?php echo $k; ?>" <?php echo (($phrase['s_scope'] ?? 'platform') === $k) ? 'selected' : ''; ?>><?php echo $label; ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="rad-col-md-4">
                    <label for="dotphrase-edit-space_id" class="uif-label">Workspace (for SaaS)</label>
                    <select id="dotphrase-edit-space_id" name="space_id" class="uif-input">
                        <option value="0">None</option>
                        <?php foreach ($spaces as $space): ?>
                            <option value="<?php echo $space['id']; ?>" <?php echo ((int)($phrase['space_id'] ?? 0) === (int)$space['id']) ? 'selected' : ''; ?>>
                                <?php echo htmlspecialchars($space['s_name']); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="rad-col-md-4">
                    <label for="dotphrase-edit-s_is_public" class="uif-label">Visibility</label>
                    <select id="dotphrase-edit-s_is_public" name="s_is_public" class="uif-input">
                        <option value="N" <?php echo (($phrase['s_is_public'] ?? 'N') === 'N') ? 'selected' : ''; ?>>Private (owner only)</option>
                        <option value="Y" <?php echo (($phrase['s_is_public'] ?? 'N') === 'Y') ? 'selected' : ''; ?>>Public (within scope)</option>
                    </select>
                </div>
            </div>
            <div class="uif-form-grid-12 rad-grid rad-g-3 uif-mt-3">
                <div class="rad-col-md-6">
                    <label for="dotphrase-edit-s_owner_id" class="uif-label">Owner Entity ID (optional)</label>
                    <input id="dotphrase-edit-s_owner_id" type="number" name="s_owner_id" class="uif-input" value="<?php echo htmlspecialchars($phrase['s_owner_id'] ?? ''); ?>" placeholder="Entity id (user)">
                </div>
                <div class="rad-col-md-6">
                    <label for="dotphrase-edit-s_tags" class="uif-label">Tags (JSON array, optional)</label>
                    <input id="dotphrase-edit-s_tags" type="text" name="s_tags" class="uif-input" value="<?php echo htmlspecialchars($phrase['s_tags'] ?? ''); ?>" placeholder='["billing","addr"]'>
                </div>
            </div>
            <div class="uif-mt-3">
                <label for="dotphrase-edit-s_description" class="uif-label">Description</label>
                <input id="dotphrase-edit-s_description" type="text" name="s_description" class="uif-input" value="<?php echo htmlspecialchars($phrase['s_description'] ?? ''); ?>">
            </div>
            <div class="uif-mt-4">
                <button type="submit" class="uif-btn rad-btn-primary"><?php echo $isEdit ? 'Save Changes' : 'Create'; ?></button>
                <a href="<?php echo $radAdminUrl; ?>/dotphrase/view" class="uif-btn uif-btn-outline-neutral">Cancel</a>
            </div>
        </form>
    </div>
</div>
