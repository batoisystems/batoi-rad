<?php
$formSubmissionUrl = $this->runData['route']['url'];
$msOptions = $this->runData['data']['content_ms'] ?? [];
?>

<form id="addForm" name="addForm" action="<?php echo $formSubmissionUrl; ?>" method="post" class="needs-validation" novalidate>
    <div class="uif-card uif-mb-3">
        <div class="uif-card-body">
            <div class="uif-form-grid-12 rad-grid rad-g-3">
                <div class="rad-col-lg-8">
                    <label for="s_title" class="uif-label">Title <span class="uif-text-danger">*</span></label>
                    <input type="text" class="uif-input" name="s_title" id="s_title" required autocomplete="off">
                    <div class="rad-invalid-feedback">Please provide a title.</div>
                </div>
                <div class="rad-col-lg-4">
                    <label for="s_type" class="uif-label">Type <span class="uif-text-danger">*</span></label>
                    <select class="uif-input" name="s_type" id="s_type" required>
                        <option value="I">Static Block</option>
                        <option value="J">Journal Block</option>
                        <option value="C">Common Block</option>
                    </select>
                    <div class="rad-invalid-feedback">Choose a content type.</div>
                </div>
            </div>

            <div class="uif-mt-3">
                <label for="s_content" class="uif-label">Content Block Body <span class="uif-text-danger">*</span></label>
                <textarea
                    class="uif-input"
                    name="s_content"
                    id="s_content"
                    rows="12"
                    required
                    data-uif="editor"
                    data-uif-mode="html"
                    data-uif-toolbar="undo redo bold italic strike heading quote code ul ol link image table preview source"
                    data-uif-editor-height="400px"
                    data-uif-editor-status="true"></textarea>
                <div class="rad-invalid-feedback">Content block body cannot be empty.</div>
            </div>
        </div>
    </div>

    <div class="uif-card uif-mb-3">
        <div class="rad-card-header">Placement & Metadata</div>
        <div class="uif-card-body">
            <div class="uif-form-grid-12 rad-grid rad-g-3">
                <div class="rad-col-md-6">
                    <label for="s_ms_id" class="uif-label">Microservicelet <span class="uif-text-danger">*</span></label>
                    <select class="uif-input" name="s_ms_id" id="s_ms_id" required>
                        <?php foreach ($msOptions as $ms): ?>
                            <option value="<?php echo (int)$ms['id']; ?>">
                                <?php echo htmlspecialchars($ms['s_name']); ?> · ID: <?php echo (int)$ms['id']; ?> · UID: <?php echo htmlspecialchars($ms['uid'] ?? ''); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                    <div class="rad-invalid-feedback">Select a microservicelet.</div>
                </div>
                <div class="rad-col-md-6">
                    <label for="s_slug" class="uif-label">Slug <span class="uif-text-danger">*</span></label>
                    <input type="text" class="uif-input" name="s_slug" id="s_slug" required>
                    <div class="rad-invalid-feedback">Slug is required.</div>
                </div>
                <div class="rad-col-md-6">
                    <label for="s_meta_title" class="uif-label">Meta Title <span class="uif-text-danger">*</span></label>
                    <input type="text" class="uif-input" name="s_meta_title" id="s_meta_title" required>
                    <div class="rad-invalid-feedback">Meta title is required.</div>
                </div>
                <div class="rad-col-md-6">
                    <label for="s_meta_description" class="uif-label">Meta Description</label>
                    <textarea class="uif-input" name="s_meta_description" id="s_meta_description" rows="2"></textarea>
                </div>
                <div class="uif-col-12">
                    <label for="s_definition" class="uif-label">Definition (JSON)</label>
                    <textarea class="uif-input" name="s_definition" id="s_definition" rows="3" placeholder='{"key":"value"}'></textarea>
                    <small class="uif-text-muted">Optional JSON metadata for templates.</small>
                </div>
            </div>
        </div>
    </div>

    <div class="uif-text-right">
        <button id="submit-button" type="submit" class="uif-btn rad-btn-primary">
            <span data-uif-icon="check-circle" aria-hidden="true"></span> Save Block
        </button>
    </div>
</form>
