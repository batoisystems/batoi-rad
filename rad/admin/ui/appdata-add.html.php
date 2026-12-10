<?php
$formSubmissionUrl = $this->runData['route']['url'];
$microservices = $this->runData['data']['microservices'] ?? [];
?>
<div class="uif-card uif-shadow-sm rad-border-0">
    <div class="uif-card-body">
        <h5 class="uif-card-title uif-mb-3"><?php echo (strtolower($this->runData['request']->get['scope'] ?? '') === 'global') ? 'Create Global Data Model' : 'Create Scoped Data Model'; ?></h5>
        <p class="uif-text-muted uif-mb-3">
            <?php if (strtolower($this->runData['request']->get['scope'] ?? '') === 'global'): ?>
                Global data models use <code>s_ms_id = 0</code> and are not tied to a microservicelet. A backing <code>a_*</code> table will be created automatically.
            <?php else: ?>
                Scoped data models belong to a specific microservicelet. A backing <code>a_*</code> table will be created automatically.
            <?php endif; ?>
        </p>
        <form action="<?php print $formSubmissionUrl;?>" method="post" class="uif-form-grid-12 rad-grid rad-g-3 needs-validation">
            <div class="rad-col-md-6">
                <label for="s_name" class="uif-label">Data Model Name <span class="uif-text-danger">*</span></label>
                <input type="text" class="uif-input" name="s_name" id="s_name" required autocomplete="off" placeholder="e.g., orders">
                <div class="rad-invalid-feedback">Provide a data model name (alphanumeric/underscore).</div>
            </div>
            <?php $isGlobal = strtolower($this->runData['request']->get['scope'] ?? '') === 'global'; ?>
            <?php if (!$isGlobal): ?>
            <div class="rad-col-md-6">
                <label for="appdata-add-s_ms_id" class="uif-label">Microservicelet <span class="uif-text-danger">*</span></label>
                <select id="appdata-add-s_ms_id" class="uif-input" name="s_ms_id" required>
                    <option value="">Select microservicelet</option>
                    <?php foreach ($microservices as $ms): ?>
                        <option value="<?php echo (int)$ms['id']; ?>">
                            <?php echo htmlspecialchars($ms['s_name'] ?? ''); ?> · ID: <?php echo (int)$ms['id']; ?> · UID: <?php echo htmlspecialchars($ms['uid'] ?? ''); ?>
                        </option>
                    <?php endforeach; ?>
                </select>
                <div class="rad-field-help">Data model will be scoped to this microservicelet.</div>
            </div>
            <?php endif; ?>
            <div class="uif-col-12">
                <label for="s_description" class="uif-label">Description</label>
                <input type="text" class="uif-input" name="s_description" id="s_description" placeholder="Short description (optional)">
            </div>
            <div class="uif-col-12 uif-flex uif-gap-2">
                <button type="submit" class="uif-btn rad-btn-primary"><span class="rad-me-1" data-uif-icon="org-chart" aria-hidden="true"></span>Create Data Model</button>
                <a href="<?php echo htmlspecialchars($this->runData['route']['rad_admin_url'] . '/appdata/view'); ?>" class="uif-btn uif-btn-outline-neutral">Cancel</a>
            </div>
        </form>
    </div>
</div>
