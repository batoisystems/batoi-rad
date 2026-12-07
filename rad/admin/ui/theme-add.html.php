<div class="uif-form-grid-12 rad-grid rad-g-4">
    <div class="rad-col-lg-8">
        <div class="uif-card">
            <div class="uif-card-body">
                <form action="<?php echo htmlspecialchars($this->runData['route']['url']); ?>" method="post">
                    <div class="uif-mb-3">
                        <label for="template_name" class="uif-label">Template File Name <span class="uif-text-danger">*</span></label>
                        <input type="text" class="uif-input" id="template_name" name="template_name" placeholder="e.g. dashboard" required>
                        <small class="uif-text-muted">Use lowercase letters, numbers, or underscores only. The file is saved as <code>name.tpl.php</code>.</small>
                    </div>
                    <div class="uif-mb-3">
                        <label for="template_content" class="uif-label">Initial Content</label>
                        <textarea class="uif-input" id="template_content" name="template_content" rows="12" placeholder="Optional: paste starter markup or leave blank to use the default stub."></textarea>
                    </div>
                    <button type="submit" class="uif-btn rad-btn-primary">
                        <span class="rad-me-1" data-uif-icon="check-circle" aria-hidden="true"></span>Create Template
                    </button>
                </form>
            </div>
        </div>
    </div>
    <div class="rad-col-lg-4">
        <div class="uif-card rad-h-full">
            <div class="uif-card-body">
                <h6 class="uif-card-title">Tips</h6>
                <ul class="uif-text-sm rad-ps-3 rad-mb-0">
                    <li>Avoid spaces or dashes in file names; stick to <code>snake_case</code> for consistency.</li>
                    <li>You can start with an empty template or paste markup above to seed the file.</li>
                    <li>Use the Theme toolbar to jump back to the template list or upload assets.</li>
                </ul>
            </div>
        </div>
    </div>
</div>
