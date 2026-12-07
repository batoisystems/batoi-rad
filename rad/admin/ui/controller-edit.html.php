<?php
$formSubmissionUrl = $this->runData['route']['url'];
$controller = $this->runData['data']['controller'];
$ms = $this->runData['data']['ms'];
$runtime = $this->runData['data']['controller_runtime'] ?? [];
$isBusinessLogic = strtoupper((string)($controller['s_type'] ?? 'BL')) === 'BL';
$detailUrl = $this->runData['route']['rad_admin_url'] . '/controller/detail/' . $controller['uid'];
$microserviceUrl = $this->runData['route']['rad_admin_url'] . '/microservice/detail/' . $ms['uid'];
$codeUrl = $this->runData['route']['rad_admin_url'] . '/controller/code/' . $ms['uid'] . '/' . $controller['s_name'];
$schemaUrl = $this->runData['route']['rad_admin_url'] . '/controller/viewschema/' . $controller['uid'] . '/' . $ms['uid'];
$recordsUrl = $this->runData['route']['rad_admin_url'] . '/controller/viewrecords/' . $controller['uid'] . '/' . $ms['uid'];
$typeLabel = $isBusinessLogic ? 'Business Class' : 'Data Model';
$sourceStatus = !empty($runtime['file_exists']) ? 'Available on disk' : 'Missing on disk';
?>

<div class="uif-flex uif-justify-between uif-items-center uif-mb-3 uif-flex-wrap uif-gap-2">
    <a href="<?php echo htmlspecialchars($detailUrl); ?>" class="uif-btn uif-btn-outline-neutral">
        <span data-uif-icon="arrow-left" aria-hidden="true"></span> Back to Detail
    </a>
    <div class="rad-btn-group" role="group" aria-label="Controller quick actions">
        <a href="<?php echo htmlspecialchars($microserviceUrl); ?>" class="uif-btn uif-btn-outline-neutral">
            <span data-uif-icon="box" aria-hidden="true"></span> Microservicelet
        </a>
        <?php if ($isBusinessLogic): ?>
        <a href="<?php echo htmlspecialchars($codeUrl); ?>" class="uif-btn uif-btn-outline-primary">
            <span data-uif-icon="code" aria-hidden="true"></span> Code
        </a>
        <?php else: ?>
        <a href="<?php echo htmlspecialchars($schemaUrl); ?>" class="uif-btn uif-btn-outline-primary">
            <span data-uif-icon="org-chart" aria-hidden="true"></span> Schema
        </a>
        <a href="<?php echo htmlspecialchars($recordsUrl); ?>" class="uif-btn uif-btn-outline-success">
            <span data-uif-icon="table" aria-hidden="true"></span> Records
        </a>
        <?php endif; ?>
    </div>
</div>

<div class="uif-card uif-shadow-sm rad-border-0 uif-mb-4">
    <div class="uif-card-body">
        <div class="uif-flex uif-justify-between uif-items-start uif-flex-wrap uif-gap-3">
            <div>
                <div class="uif-text-muted uif-text-sm rad-text-uppercase uif-mb-1">Editing <?php echo htmlspecialchars($typeLabel); ?></div>
                <h2 class="rad-h4 uif-mb-1"><?php echo htmlspecialchars($controller['s_name']); ?></h2>
                <p class="uif-text-muted uif-mb-2"><?php echo $controller['s_description'] ? htmlspecialchars($controller['s_description']) : 'No description provided yet.'; ?></p>
                <div class="uif-flex uif-flex-wrap uif-gap-2">
                    <span class="uif-badge uif-bg-surface rad-text-dark"><?php echo htmlspecialchars($typeLabel); ?></span>
                    <span class="uif-badge uif-bg-surface rad-text-dark"><?php echo htmlspecialchars($ms['s_name']); ?></span>
                    <?php if ($isBusinessLogic): ?>
                    <span class="uif-badge <?php echo !empty($runtime['file_exists']) ? 'rad-bg-success-subtle uif-text-success' : 'rad-bg-warning-subtle uif-text-warning'; ?>">
                        <?php echo htmlspecialchars($sourceStatus); ?>
                    </span>
                    <?php else: ?>
                    <span class="uif-badge rad-bg-info-subtle uif-text-info"><?php echo htmlspecialchars($runtime['table_name'] ?? ('a_' . ($controller['s_name'] ?? ''))); ?></span>
                    <?php endif; ?>
                </div>
            </div>
            <div class="uif-text-right">
                <div class="uif-text-sm uif-text-muted">Controller UID</div>
                <code><?php echo htmlspecialchars($controller['uid']); ?></code>
                <div class="uif-text-sm uif-text-muted uif-mt-2">Microservicelet UID</div>
                <code><?php echo htmlspecialchars($ms['uid']); ?></code>
            </div>
        </div>
    </div>
</div>

<div class="uif-form-grid-12 rad-grid rad-g-4">
    <div class="rad-col-lg-8">
        <div class="uif-card uif-shadow-sm rad-border-0">
            <div class="rad-card-header uif-bg-elevated">
                <strong>Edit Metadata</strong>
            </div>
            <div class="uif-card-body">
                <div class="uif-alert uif-alert-info">
                    The internal controller key is locked on this page. Renaming it would require coordinated updates to Business Class files or Data Model tables.
                </div>
                <form action="<?php print $formSubmissionUrl; ?>" method="post" class="needs-validation" novalidate>
                    <input type="hidden" name="controller_id" value="<?php echo htmlspecialchars($controller['uid']); ?>">
                    <div class="uif-mb-3">
                        <label for="s_name" class="uif-label">Internal Key</label>
                        <input type="text" class="uif-input" name="s_name" id="s_name" value="<?php echo htmlspecialchars($controller['s_name']); ?>" readonly>
                        <div class="rad-field-help">Stable internal identifier used by RAD runtime, route definitions, and linked assets.</div>
                    </div>
                    <div class="uif-mb-3">
                        <label for="s_description" class="uif-label">Description</label>
                        <textarea class="uif-input" name="s_description" id="s_description" rows="4" required><?php echo htmlspecialchars($controller['s_description']); ?></textarea>
                        <div class="rad-invalid-feedback">Description is required.</div>
                        <div class="rad-field-help">Use the description to explain the purpose of this <?php echo strtolower($typeLabel); ?> to other admins.</div>
                    </div>
                    <div class="uif-mb-3">
                        <label for="s_type" class="uif-label">Type</label>
                        <input type="text" class="uif-input" id="s_type" value="<?php echo htmlspecialchars($typeLabel . ' (' . ($controller['s_type'] ?? '') . ')'); ?>" readonly>
                    </div>
                    <div class="uif-flex uif-gap-2 uif-flex-wrap">
                        <button type="submit" class="uif-btn rad-btn-primary">
                            <span data-uif-icon="check-circle" aria-hidden="true"></span> Save Changes
                        </button>
                        <a href="<?php echo htmlspecialchars($detailUrl); ?>" class="uif-btn uif-btn-outline-neutral">
                            Cancel
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <div class="rad-col-lg-4">
        <div class="uif-card uif-shadow-sm rad-border-0 uif-mb-4">
            <div class="rad-card-header uif-bg-elevated">
                <strong>Runtime Info</strong>
            </div>
            <div class="uif-card-body">
                <dl class="uif-form-grid-12 rad-grid rad-mb-0">
                    <dt class="rad-col-sm-5 uif-text-muted">Internal Key</dt>
                    <dd class="rad-col-sm-7"><code><?php echo htmlspecialchars($controller['s_name']); ?></code></dd>
                    <?php if ($isBusinessLogic): ?>
                    <dt class="rad-col-sm-5 uif-text-muted">Source File</dt>
                    <dd class="rad-col-sm-7"><code class="rad-text-break"><?php echo htmlspecialchars($runtime['source_file'] ?? ''); ?></code></dd>
                    <dt class="rad-col-sm-5 uif-text-muted">Class Name</dt>
                    <dd class="rad-col-sm-7"><code><?php echo htmlspecialchars($runtime['class_name'] ?? ''); ?></code></dd>
                    <dt class="rad-col-sm-5 uif-text-muted">Resolved Path</dt>
                    <dd class="rad-col-sm-7"><code class="rad-text-break"><?php echo htmlspecialchars($runtime['file_path'] ?? ''); ?></code></dd>
                    <dt class="rad-col-sm-5 uif-text-muted">Source Status</dt>
                    <dd class="rad-col-sm-7"><?php echo htmlspecialchars($sourceStatus); ?></dd>
                    <?php else: ?>
                    <dt class="rad-col-sm-5 uif-text-muted">Table</dt>
                    <dd class="rad-col-sm-7"><code><?php echo htmlspecialchars($runtime['table_name'] ?? ('a_' . ($controller['s_name'] ?? ''))); ?></code></dd>
                    <dt class="rad-col-sm-5 uif-text-muted">Resolved Path</dt>
                    <dd class="rad-col-sm-7 uif-text-muted">Not applicable for Data Models</dd>
                    <?php endif; ?>
                </dl>
            </div>
        </div>

        <div class="uif-card uif-shadow-sm rad-border-0">
            <div class="rad-card-header uif-bg-elevated">
                <strong>Tips</strong>
            </div>
            <div class="uif-card-body">
                <ul class="rad-mb-0 rad-ps-3">
                    <li>Use this page for metadata updates only. Identity changes should be handled through a dedicated rename workflow.</li>
                    <li>For Business Classes, edit PHP logic from the <strong>Code</strong> page rather than trying to change runtime file metadata here.</li>
                    <li>For Data Models, use <strong>Schema</strong> and <strong>Records</strong> to manage structure and data safely.</li>
                </ul>
            </div>
        </div>
    </div>
</div>
