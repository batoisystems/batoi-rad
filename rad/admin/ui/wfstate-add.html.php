<?php
$radAdminUrl = $this->runData['route']['rad_admin_url'] ?? '';
?>
<div class="uif-card uif-shadow-sm rad-border-0">
    <div class="uif-card-body">
        <h5 class="uif-card-title uif-mb-3">Add Workflow State</h5>
        <form method="post" action="<?php echo $radAdminUrl; ?>/wfstate/add">
            <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($this->runData['request']->csrf_token); ?>">
            <div class="uif-mb-3">
                <label for="wfstate-add-s_name" class="uif-label">Name <span class="uif-text-danger">*</span></label>
                <input id="wfstate-add-s_name" type="text" name="s_name" class="uif-input" required>
            </div>
            <div class="uif-mb-3">
                <label for="wfstate-add-s_flow_order" class="uif-label">Flow order</label>
                <input id="wfstate-add-s_flow_order" type="number" name="s_flow_order" class="uif-input" min="0" step="1">
                <div class="rad-field-help">Optional ordering for visualisation.</div>
            </div>
            <div class="uif-mb-3">
                <label for="wfstate-add-s_definition" class="uif-label">Definition (JSON)</label>
                <textarea id="wfstate-add-s_definition" name="s_definition" class="uif-input" rows="4" placeholder='{ "initial": true }'></textarea>
                <div class="rad-field-help">Store any workflow metadata (e.g., initial/terminal flags) as JSON.</div>
            </div>
            <div class="uif-flex uif-gap-2">
                <button type="submit" class="uif-btn rad-btn-primary"><span class="rad-me-1" data-uif-icon="check-circle" aria-hidden="true"></span>Save</button>
                <a href="<?php echo $radAdminUrl; ?>/wfstate/view" class="uif-btn uif-btn-outline-neutral">Cancel</a>
            </div>
        </form>
    </div>
</div>
