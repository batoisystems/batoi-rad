<?php
$formSubmissionUrl = $this->runData['route']['url'];
$space = $this->runData['data']['space'] ?? [];
$radAdminUrl = $this->runData['route']['rad_admin_url'];
$status = isset($space['livestatus']) ? (string)$space['livestatus'] : '1';
$definition = isset($space['s_definition']) ? (string)$space['s_definition'] : '{}';
?>

<div class="uif-card rad-border-0 uif-shadow-sm uif-mb-4 uif-bg-muted">
    <div class="uif-card-body uif-p-4">
        <div class="uif-form-grid-12 rad-grid rad-g-3 uif-items-start">
            <div class="rad-col-lg-8">
                <div class="rad-text-uppercase uif-text-muted uif-text-sm rad-fw-semibold uif-mb-2">Workspace Maintenance</div>
                <h2 class="rad-h3 uif-mb-2">Edit workspace metadata with explicit control</h2>
                <p class="uif-text-muted rad-mb-0">Update identifiers, lifecycle state, ownership, and the JSON definition from one place without losing the workspace context.</p>
            </div>
            <div class="rad-col-lg-4">
                <div class="uif-card rad-border-0 shadow-sm-sm rad-h-full">
                    <div class="uif-card-body">
                        <div class="uif-text-sm uif-text-muted">Workspace</div>
                        <div class="rad-fw-semibold"><?php echo htmlspecialchars((string)($space['s_name'] ?? 'Workspace')); ?></div>
                        <div class="uif-text-sm uif-text-muted uif-mt-2">UID: <?php echo htmlspecialchars((string)($space['uid'] ?? '')); ?></div>
                        <div class="uif-text-sm uif-text-muted">Slug: <?php echo htmlspecialchars((string)($space['s_slug'] ?? '—')); ?></div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<form action="<?php echo htmlspecialchars($formSubmissionUrl); ?>" method="post" class="uif-form-grid-12 rad-grid rad-g-4" novalidate>
    <input type="hidden" name="space_id" value="<?php echo (int)($space['id'] ?? 0); ?>">

    <div class="rad-col-lg-8">
        <div class="uif-card rad-border-0 uif-shadow-sm rad-h-full">
            <div class="uif-card-body">
                <h3 class="rad-h5 uif-mb-3">Workspace Profile</h3>
                <div class="uif-form-grid-12 rad-grid rad-g-3">
                    <div class="uif-col-12">
                        <label for="s_name" class="uif-label">Workspace Name <span class="uif-text-danger">*</span></label>
                        <input type="text" class="uif-input" name="s_name" id="s_name" value="<?php echo htmlspecialchars((string)($space['s_name'] ?? '')); ?>" required autocomplete="off">
                        <div class="rad-field-help">Use a stable, recognizable label for admins and operators.</div>
                    </div>
                    <div class="rad-col-md-6">
                        <label for="s_slug" class="uif-label">Slug</label>
                        <input type="text" class="uif-input" name="s_slug" id="s_slug" value="<?php echo htmlspecialchars((string)($space['s_slug'] ?? '')); ?>" maxlength="50" autocomplete="off">
                        <div class="rad-field-help">Lowercase and URL-friendly. Leave blank only if you want it regenerated from the name.</div>
                    </div>
                    <div class="rad-col-md-6">
                        <label for="livestatus" class="uif-label">Status</label>
                        <select class="uif-input" name="livestatus" id="livestatus">
                            <?php foreach ([
                                '1' => 'Active',
                                '2' => 'Archived',
                                '3' => 'Suspended',
                                '0' => 'Inactive (hidden)',
                            ] as $key => $label) { ?>
                                <option value="<?php echo $key; ?>" <?php echo $status === $key ? 'selected' : ''; ?>><?php echo htmlspecialchars($label); ?></option>
                            <?php } ?>
                        </select>
                    </div>
                    <div class="rad-col-md-6">
                        <label for="s_owner_entity_id" class="uif-label">Owner Entity ID</label>
                        <input type="number" class="uif-input" name="s_owner_entity_id" id="s_owner_entity_id" value="<?php echo isset($space['s_owner_entity_id']) ? (int)$space['s_owner_entity_id'] : ''; ?>" min="1">
                        <div class="rad-field-help">Set the primary accountable user for this workspace.</div>
                    </div>
                    <div class="uif-col-12">
                        <label for="s_description" class="uif-label">Description</label>
                        <textarea class="uif-input" name="s_description" id="s_description" rows="4"><?php echo htmlspecialchars((string)($space['s_description'] ?? '')); ?></textarea>
                        <div class="rad-field-help">Helpful context for team ownership, usage, or environment purpose.</div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="rad-col-lg-4">
        <div class="uif-card rad-border-0 uif-shadow-sm rad-h-full">
            <div class="uif-card-body">
                <h3 class="rad-h5 uif-mb-3">Definition</h3>
                <label for="s_definition" class="uif-label">Workspace JSON <span class="uif-text-danger">*</span></label>
                <textarea class="uif-input rad-font-monospace" name="s_definition" id="s_definition" rows="14" spellcheck="false" required><?php echo htmlspecialchars($definition); ?></textarea>
                <div class="rad-field-help uif-mt-2">Keep this valid JSON. IP restriction and other workspace-scoped settings are merged from here.</div>
            </div>
        </div>
    </div>

    <div class="uif-col-12">
        <div class="uif-flex uif-flex-wrap uif-gap-2">
            <button type="submit" class="uif-btn rad-btn-primary">
                <span class="rad-me-1" data-uif-icon="check-circle" aria-hidden="true"></span>Save Changes
            </button>
            <a href="<?php echo htmlspecialchars($radAdminUrl . '/space/viewone/' . urlencode((string)($space['uid'] ?? ''))); ?>" class="uif-btn uif-btn-outline-neutral">
                <span class="rad-me-1" data-uif-icon="arrow-left" aria-hidden="true"></span>Back to Workspace
            </a>
        </div>
    </div>
</form>

<script>
document.addEventListener('DOMContentLoaded', function() {
    var definitionInput = document.getElementById('s_definition');
    if (definitionInput && !definitionInput.value) {
        definitionInput.value = '{}';
    }
    var nameInput = document.getElementById('s_name');
    var slugInput = document.getElementById('s_slug');
    if (nameInput && slugInput) {
        nameInput.addEventListener('blur', function() {
            if (slugInput.value.trim() !== '') {
                return;
            }
            slugInput.value = (this.value || '')
                .toLowerCase()
                .replace(/[^a-z0-9]+/g, '-')
                .replace(/^-+|-+$/g, '')
                .substring(0, 50);
        });
    }
});
</script>
