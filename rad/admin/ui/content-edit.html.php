<?php
$branch = $this->runData['data']['branch'] ?? 'live';
$branchStatus = $this->runData['data']['branch_status'] ?? [];
$branchHasBeta = !empty($this->runData['data']['branch_has_beta']);
$branchMissing = !empty($this->runData['data']['branch_missing']);
$branchCanManage = !empty($this->runData['data']['branch_can_manage']);
$branchCanMerge = !empty($this->runData['data']['branch_can_merge']);
$branchHistory = $this->runData['data']['branch_history'] ?? [];
$branchQuery = $branch === 'beta' ? '?branch=beta' : '';
$formSubmissionUrl = $this->runData['route']['url'] . $branchQuery;
$content = $this->runData['data']['content'][0];
$msOptions = $this->runData['data']['content_ms'] ?? [];
?>

<?php if ($branchMissing && $branchCanManage) { ?>
    <div class="uif-alert uif-alert-warning uif-flex uif-justify-between uif-items-center uif-flex-wrap uif-gap-2">
        <div>
            <strong>Beta branch not initialized.</strong>
            <div class="uif-text-sm uif-text-muted">Create a beta branch to edit without affecting live content.</div>
        </div>
        <a href="<?php echo $this->runData['route']['rad_admin_url']; ?>/content/branchcreate/<?php echo urlencode($content['uid'] ?? ''); ?>" class="uif-btn uif-btn-outline-primary uif-btn-sm">
            <span data-uif-icon="branch" aria-hidden="true"></span> Create Beta Branch
        </a>
    </div>
<?php } ?>
<div class="uif-card rad-border-0 uif-shadow-sm uif-mb-3">
    <div class="uif-card-body uif-flex uif-justify-between uif-items-center uif-flex-wrap uif-gap-3">
        <div>
            <div class="uif-text-muted uif-text-sm">Editing branch</div>
            <div class="uif-flex uif-items-center uif-gap-2">
                <span class="uif-badge <?php echo $branch === 'beta' ? 'rad-bg-warning rad-text-dark' : 'rad-bg-success'; ?>">
                    <?php echo strtoupper($branch); ?>
                </span>
                <?php if (!empty($branchStatus['s_status'])) { ?>
                    <span class="uif-badge uif-bg-surface rad-text-dark uif-border">Status: <?php echo htmlspecialchars($branchStatus['s_status']); ?></span>
                <?php } ?>
            </div>
        </div>
        <?php if ($branchCanManage) { ?>
            <div class="uif-flex uif-flex-wrap uif-gap-2">
                <?php if ($branch === 'beta') { ?>
                    <a href="<?php echo $this->runData['route']['rad_admin_url']; ?>/content/edit/<?php echo urlencode($content['uid'] ?? ''); ?>" class="uif-btn uif-btn-outline-neutral uif-btn-sm">
                        Open Live
                    </a>
                    <?php if ($branchCanMerge) { ?>
                        <a href="<?php echo $this->runData['route']['rad_admin_url']; ?>/content/branchmerge/<?php echo urlencode($content['uid'] ?? ''); ?>" class="uif-btn uif-btn-success uif-btn-sm" onclick="return confirm('Merge beta into live?');">
                            Merge to Live
                        </a>
                    <?php } ?>
                    <a href="<?php echo $this->runData['route']['rad_admin_url']; ?>/content/branchdiscard/<?php echo urlencode($content['uid'] ?? ''); ?>" class="uif-btn uif-btn-outline-danger uif-btn-sm" onclick="return confirm('Discard beta branch?');">
                        Discard Beta
                    </a>
                <?php } else { ?>
                    <?php if ($branchHasBeta) { ?>
                        <a href="<?php echo $this->runData['route']['rad_admin_url']; ?>/content/edit/<?php echo urlencode($content['uid'] ?? ''); ?>?branch=beta" class="uif-btn uif-btn-warning uif-btn-sm">
                            Open Beta
                        </a>
                    <?php } else { ?>
                        <a href="<?php echo $this->runData['route']['rad_admin_url']; ?>/content/branchcreate/<?php echo urlencode($content['uid'] ?? ''); ?>" class="uif-btn uif-btn-outline-primary uif-btn-sm">
                            Create Beta Branch
                        </a>
                    <?php } ?>
                <?php } ?>
            </div>
        <?php } ?>
    </div>
</div>
<?php if (!empty($branchHistory)) { ?>
    <div class="uif-card rad-border-0 uif-shadow-sm uif-mb-3">
        <div class="uif-card-body">
            <h6 class="uif-mb-2">Branch Timeline</h6>
            <div class="uif-table-scroll">
                <table class="uif-table rad-table-sm rad-align-middle rad-mb-0">
                    <thead class="uif-text-sm uif-text-muted">
                        <tr>
                            <th>Status</th>
                            <th>Note</th>
                            <th>When</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($branchHistory as $entry) { ?>
                            <tr>
                                <td class="rad-fw-semibold"><?php echo htmlspecialchars($entry['s_status'] ?? ''); ?></td>
                                <td><?php echo htmlspecialchars($entry['s_note'] ?? ''); ?></td>
                                <td class="uif-text-muted uif-text-sm"><?php echo htmlspecialchars($entry['createstamp'] ?? ''); ?></td>
                            </tr>
                        <?php } ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
<?php } ?>

<form id="editForm" name="editForm" action="<?php echo $formSubmissionUrl; ?>" method="post" class="needs-validation" novalidate>
    <input type="hidden" name="id" value="<?php echo (int)$content['id']; ?>">
    <div class="uif-card uif-mb-3">
        <div class="uif-card-body">
            <div class="uif-form-grid-12 rad-grid rad-g-3">
                <div class="rad-col-lg-8">
                    <label for="s_title" class="uif-label">Title <span class="uif-text-danger">*</span></label>
                    <input type="text" class="uif-input" name="s_title" id="s_title" value="<?php echo htmlspecialchars($content['s_title']); ?>" required>
                    <div class="rad-invalid-feedback">Please provide a title.</div>
                </div>
                <div class="rad-col-lg-4">
                    <label for="s_type" class="uif-label">Type <span class="uif-text-danger">*</span></label>
                    <select class="uif-input" name="s_type" id="s_type" required>
                        <option value="I" <?php if ($content['s_type'] === 'I') echo 'selected'; ?>>Static Block</option>
                        <option value="J" <?php if ($content['s_type'] === 'J') echo 'selected'; ?>>Journal Block</option>
                        <option value="C" <?php if ($content['s_type'] === 'C') echo 'selected'; ?>>Common Block</option>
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
                    data-uif-editor-status="true"><?php echo htmlspecialchars($content['s_content']); ?></textarea>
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
                            <option value="<?php echo (int)$ms['id']; ?>" <?php if ($content['s_ms_id'] == $ms['id']) echo 'selected'; ?>>
                                <?php echo htmlspecialchars($ms['s_name']); ?> · ID: <?php echo (int)$ms['id']; ?> · UID: <?php echo htmlspecialchars($ms['uid'] ?? ''); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                    <div class="rad-invalid-feedback">Select a microservicelet.</div>
                </div>
                <div class="rad-col-md-6">
                    <label for="s_slug" class="uif-label">Slug <span class="uif-text-danger">*</span></label>
                    <input type="text" class="uif-input" name="s_slug" id="s_slug" value="<?php echo htmlspecialchars($content['s_slug']); ?>" required>
                    <div class="rad-invalid-feedback">Slug is required.</div>
                </div>
                <div class="rad-col-md-6">
                    <label for="s_meta_title" class="uif-label">Meta Title <span class="uif-text-danger">*</span></label>
                    <input type="text" class="uif-input" name="s_meta_title" id="s_meta_title" value="<?php echo htmlspecialchars($content['s_meta_title']); ?>" required>
                    <div class="rad-invalid-feedback">Meta title is required.</div>
                </div>
                <div class="rad-col-md-6">
                    <label for="s_meta_description" class="uif-label">Meta Description</label>
                    <textarea class="uif-input" name="s_meta_description" id="s_meta_description" rows="2"><?php echo htmlspecialchars($content['s_meta_description']); ?></textarea>
                </div>
                <div class="uif-col-12">
                    <label for="s_definition" class="uif-label">Definition (JSON)</label>
                    <textarea class="uif-input" name="s_definition" id="s_definition" rows="3"><?php echo htmlspecialchars($content['s_definition']); ?></textarea>
                </div>
            </div>
        </div>
    </div>

    <div class="uif-text-right">
        <button id="submit-button" type="submit" class="uif-btn rad-btn-primary">
            <span data-uif-icon="check-circle" aria-hidden="true"></span> Update Block
        </button>
    </div>
</form>
