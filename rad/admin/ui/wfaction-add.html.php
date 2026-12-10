<?php
$radAdminUrl = $this->runData['route']['rad_admin_url'] ?? '';
$states = $this->runData['data']['wf_states'] ?? [];
?>
<div class="uif-card uif-shadow-sm rad-border-0">
    <div class="uif-card-body">
        <h5 class="uif-card-title uif-mb-3">Add Workflow Transition</h5>
        <form method="post" action="<?php echo $radAdminUrl; ?>/wfaction/add">
            <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($this->runData['request']->csrf_token); ?>">
            <div class="uif-mb-3">
                <label for="wfaction-add-s_name" class="uif-label">Name <span class="uif-text-danger">*</span></label>
                <input id="wfaction-add-s_name" type="text" name="s_name" class="uif-input" required>
            </div>
            <div class="uif-form-grid-12 rad-grid rad-g-3 uif-mb-3">
                <div class="rad-col-md-6">
                    <label for="wfaction-add-s_wf_state_id" class="uif-label">From State</label>
                    <select id="wfaction-add-s_wf_state_id" name="s_wf_state_id" class="uif-input" required>
                        <option value="">Select</option>
                        <?php foreach ($states as $state) { ?>
                            <option value="<?php echo (int)$state['id']; ?>"><?php echo htmlspecialchars($state['s_name']); ?></option>
                        <?php } ?>
                    </select>
                </div>
                <div class="rad-col-md-6">
                    <label for="wfaction-add-s_next_wf_state_id" class="uif-label">To State</label>
                    <select id="wfaction-add-s_next_wf_state_id" name="s_next_wf_state_id" class="uif-input" required>
                        <option value="">Select</option>
                        <?php foreach ($states as $state) { ?>
                            <option value="<?php echo (int)$state['id']; ?>"><?php echo htmlspecialchars($state['s_name']); ?></option>
                        <?php } ?>
                    </select>
                </div>
            </div>
            <div class="uif-flex uif-gap-2">
                <button type="submit" class="uif-btn rad-btn-primary"><span class="rad-me-1" data-uif-icon="check-circle" aria-hidden="true"></span>Save</button>
                <a href="<?php echo $radAdminUrl; ?>/telemetry/view" class="uif-btn uif-btn-outline-neutral">Cancel</a>
            </div>
        </form>
    </div>
</div>
