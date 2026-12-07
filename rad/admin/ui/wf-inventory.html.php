<?php
$states = $this->runData['data']['wf_states'] ?? [];
$actions = $this->runData['data']['wf_actions'] ?? [];
$radAdminUrl = $this->runData['route']['rad_admin_url'] ?? '';
?>

<div class="uif-card uif-shadow-sm rad-border-0 uif-mb-4">
    <div class="uif-card-body uif-flex uif-flex-wrap uif-justify-between uif-items-center uif-gap-2">
        <div>
            <div class="uif-text-muted uif-text-sm">States and transitions available for binding to data controllers.</div>
        </div>
        <div class="rad-btn-group">
            <a href="<?php echo $radAdminUrl; ?>/wfstate/add" class="uif-btn rad-btn-primary uif-btn-sm"><span class="rad-me-1" data-uif-icon="plus-circle" aria-hidden="true"></span>Add State</a>
            <a href="<?php echo $radAdminUrl; ?>/wfaction/add" class="uif-btn uif-btn-outline-primary uif-btn-sm"><span class="rad-me-1" data-uif-icon="org-chart" aria-hidden="true"></span>Add Transition</a>
        </div>
    </div>
</div>

<div class="uif-form-grid-12 rad-grid rad-g-3">
    <div class="uif-col-12 rad-col-lg-6">
        <div class="uif-card rad-border-0 uif-shadow-sm rad-h-full">
            <div class="rad-card-header uif-bg-elevated">
                <h6 class="rad-mb-0">States</h6>
                <div class="uif-text-muted uif-text-sm">Initial and terminal states highlighted.</div>
            </div>
            <div class="uif-card-body uif-p-0">
                <div class="uif-table-scroll">
                    <table class="uif-table rad-table-sm rad-mb-0 rad-align-middle">
                        <thead class="rad-table-head">
                            <tr>
                                <th>Name</th>
                                <th class="uif-text-right">Order</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($states)) { ?>
                                <tr><td colspan="2" class="uif-text-muted uif-text-center uif-text-sm uif-py-3">No states defined.</td></tr>
                            <?php } ?>
                            <?php foreach ($states as $state) { ?>
                                <tr>
                                    <td><?php echo htmlspecialchars($state['s_name'] ?? ''); ?></td>
                                    <td class="uif-text-right uif-text-muted"><?php echo htmlspecialchars($state['s_flow_order'] ?? ''); ?></td>
                                </tr>
                            <?php } ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
    <div class="uif-col-12 rad-col-lg-6">
        <div class="uif-card rad-border-0 uif-shadow-sm rad-h-full">
            <div class="rad-card-header uif-bg-elevated">
                <h6 class="rad-mb-0">Transitions</h6>
                <div class="uif-text-muted uif-text-sm">Allowed moves between states.</div>
            </div>
            <div class="uif-card-body uif-p-0">
                <div class="uif-table-scroll">
                    <table class="uif-table rad-table-sm rad-mb-0 rad-align-middle">
                        <thead class="rad-table-head">
                            <tr>
                                <th>Name</th>
                                <th>From → To</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($actions)) { ?>
                                <tr><td colspan="2" class="uif-text-muted uif-text-center uif-text-sm uif-py-3">No transitions defined.</td></tr>
                            <?php } ?>
                            <?php foreach ($actions as $action) { ?>
                                <tr>
                                    <td><?php echo htmlspecialchars($action['s_name'] ?? ''); ?></td>
                                    <td>
                                        <span class="rad-fw-semibold"><?php echo htmlspecialchars($action['from_state'] ?? ''); ?></span>
                                        <span data-uif-icon="arrow-right" aria-hidden="true"></span>
                                        <span class="rad-fw-semibold"><?php echo htmlspecialchars($action['to_state'] ?? ''); ?></span>
                                    </td>
                                </tr>
                            <?php } ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
