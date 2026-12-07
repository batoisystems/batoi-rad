<?php
$hooks = $this->runData['data']['test_hooks'] ?? [];
$hookScope = $this->runData['data']['test_hook_scope'] ?? null;
$hookRef = $this->runData['data']['test_hook_ref'] ?? null;
$canGenerate = $hookScope && $hookRef;
?>
<div class="uif-card">
    <div class="uif-card-body">
        <h6 class="uif-card-title uif-mb-2">Test Plans</h6>
        <?php if (empty($hooks)) { ?>
            <div class="uif-flex uif-justify-between uif-items-center uif-flex-wrap uif-gap-2">
                <div class="uif-text-muted uif-text-sm rad-mb-0">No test plans available for this scope.</div>
                <?php if ($canGenerate) { ?>
                    <form method="post" action="<?php echo $this->runData['route']['rad_admin_url']; ?>/testplan/generate" class="rad-mb-0">
                        <input type="hidden" name="scope" value="<?php echo htmlspecialchars($hookScope); ?>">
                        <input type="hidden" name="ref_id" value="<?php echo (int)$hookRef; ?>">
                        <button type="submit" class="uif-btn uif-btn-sm rad-btn-primary">
                            <span class="rad-me-1" data-uif-icon="spark" aria-hidden="true"></span>Create auto plan
                        </button>
                    </form>
                <?php } ?>
            </div>
        <?php } else { ?>
            <div class="rad-list-group rad-list-group-flush">
                <?php foreach ($hooks as $plan) { ?>
                    <div class="rad-list-group-item">
                        <div class="uif-flex uif-justify-between uif-items-center">
                            <div>
                                <div class="rad-fw-semibold"><?php echo htmlspecialchars($plan['s_name']); ?></div>
                                <div class="uif-text-muted uif-text-sm"><?php echo htmlspecialchars($plan['s_description'] ?? ''); ?></div>
                            </div>
                            <div class="uif-flex uif-gap-2">
                                <a href="<?php echo $this->runData['route']['rad_admin_url']; ?>/testplan/viewone/<?php echo (int)$plan['id']; ?>" class="uif-btn uif-btn-sm uif-btn-outline-primary">Open</a>
                                <a href="<?php echo $this->runData['route']['rad_admin_url']; ?>/testplan/createtestrun/<?php echo (int)$plan['id']; ?>" class="uif-btn uif-btn-sm rad-btn-primary">New Run</a>
                            </div>
                        </div>
                    </div>
                <?php } ?>
            </div>
            <?php if ($canGenerate) { ?>
                <div class="uif-mt-3">
                    <form method="post" action="<?php echo $this->runData['route']['rad_admin_url']; ?>/testplan/generate" class="rad-d-inline">
                        <input type="hidden" name="scope" value="<?php echo htmlspecialchars($hookScope); ?>">
                        <input type="hidden" name="ref_id" value="<?php echo (int)$hookRef; ?>">
                        <button type="submit" class="uif-btn uif-btn-sm uif-btn-outline-neutral">
                            <span class="rad-me-1" data-uif-icon="spark" aria-hidden="true"></span>Auto-build from this scope
                        </button>
                    </form>
                    <a href="<?php echo $this->runData['route']['rad_admin_url']; ?>/testplan/add?scope=<?php echo urlencode($hookScope); ?>&ref_id=<?php echo (int)$hookRef; ?>" class="uif-btn uif-btn-sm uif-btn-outline-primary rad-ms-2">
                        <span class="rad-me-1" data-uif-icon="plus-circle" aria-hidden="true"></span>New plan
                    </a>
                </div>
            <?php } ?>
        <?php } ?>
    </div>
</div>
