<?php
$duplicate = $this->runData['data']['duplicate'] ?? [];
$source = $duplicate['source'] ?? '';
$stats = $duplicate['stats'] ?? [];
$suggested = $duplicate['suggested_name'] ?? ($source . '_copy');
$radAdminUrl = $this->runData['route']['rad_admin_url'];
$backUrl = $this->runData['route']['backlink'] ?? ($radAdminUrl . '/theme/viewone/' . urlencode($source));
?>
<div class="rad-container">
    <div class="uif-flex uif-justify-between uif-items-center uif-mb-4 uif-flex-wrap uif-gap-3">
        <div>
            <a class="rad-text-decoration-none uif-text-sm" href="<?php echo $backUrl; ?>">
                <span data-uif-icon="arrow-left" aria-hidden="true"></span> Back to Template
            </a>
            <h2 class="uif-mb-1 uif-mt-2">Duplicate <?php echo htmlspecialchars($source); ?></h2>
            <div class="uif-text-muted uif-text-sm">Clone the template with a new filename.</div>
        </div>
    </div>

    <div class="uif-form-grid-12 rad-grid rad-g-4">
        <div class="rad-col-lg-7">
            <div class="uif-card uif-mb-4">
                <div class="uif-card-body">
                    <h5 class="uif-card-title uif-mb-3">New Template Details</h5>
                    <form method="post" class="needs-validation" novalidate>
                        <div class="uif-mb-3">
                            <label for="template_name" class="uif-label">Template name</label>
                            <div class="uif-input-group">
                                <span class="uif-input-group-addon">.tpl.php</span>
                                <input type="text"
                                       class="uif-input"
                                       id="template_name"
                                       name="template_name"
                                       value="<?php echo htmlspecialchars($suggested); ?>"
                                       required>
                                <div class="rad-invalid-feedback">Please provide a valid template name.</div>
                            </div>
                            <div class="rad-field-help">Only lowercase letters, numbers, and underscores are allowed.</div>
                        </div>
                        <button type="submit" class="uif-btn rad-btn-primary">
                            <span class="rad-me-1" data-uif-icon="copy" aria-hidden="true"></span>Duplicate Template
                        </button>
                    </form>
                </div>
            </div>
        </div>
        <div class="rad-col-lg-5">
            <div class="uif-card uif-mb-4 rad-h-full">
                <div class="uif-card-body">
                    <h5 class="uif-card-title uif-mb-3">Source Snapshot</h5>
                    <ul class="rad-list-unstyled rad-mb-0">
                        <li class="uif-mb-2"><strong>File:</strong> <?php echo htmlspecialchars($source . '.tpl.php'); ?></li>
                        <li class="uif-mb-2"><strong>Size:</strong> <?php echo $stats['size_human'] ?? '—'; ?></li>
                        <li class="uif-mb-2"><strong>Lines:</strong> <?php echo $stats['lines'] ?? '—'; ?></li>
                        <li class="uif-mb-2"><strong>Updated:</strong> <?php echo $stats['modified'] ?? '—'; ?></li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>
