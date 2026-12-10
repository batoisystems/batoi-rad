<?php
$user = $this->runData['data']['user'] ?? [];
$platformRoles = $this->runData['data']['platform_roles'] ?? [];
$roleOptions = $this->runData['data']['platform_role_options'] ?? [];
$hasConflict = !empty($this->runData['data']['platform_role_conflict']);
$history = $this->runData['data']['platform_role_history'] ?? [];
$radAdminUrl = $this->runData['route']['rad_admin_url'];
$uid = htmlspecialchars($user['uid'] ?? '');
?>

<div class="uif-card uif-mb-3 uif-shadow-sm">
    <div class="uif-card-body">
        <div class="uif-flex uif-flex-col rad-flex-md-row uif-justify-between uif-items-start uif-gap-3">
            <div>
                <h2 class="rad-h5 uif-mb-1">Non-SaaS Role</h2>
                <div class="uif-text-muted uif-text-sm">Platform-scope role for core application access.</div>
            </div>
            <a class="uif-btn uif-btn-outline-neutral" href="<?php echo $radAdminUrl; ?>/user/viewone/<?php echo $uid; ?>">
                <span data-uif-icon="arrow-left" aria-hidden="true"></span> Back to User
            </a>
        </div>
    </div>
</div>

<?php if ($hasConflict): ?>
    <div class="uif-alert uif-alert-warning uif-flex uif-items-start uif-gap-2">
        <span class="uif-mt-1" data-uif-icon="warning" aria-hidden="true"></span>
        <div>
            <div class="rad-fw-semibold">Multiple platform roles detected</div>
            <div class="uif-text-sm">Select one role to keep. Others will be removed.</div>
        </div>
    </div>
<?php endif; ?>

<div class="uif-card uif-mb-3 uif-shadow-sm">
    <div class="rad-card-header uif-bg-elevated">
        <h3 class="rad-h6 rad-mb-0">Role Audit</h3>
    </div>
    <div class="uif-card-body">
        <div class="uif-flex uif-justify-between uif-items-center">
            <div>
                <div class="uif-text-muted uif-text-sm">Created</div>
                <div><?php echo htmlspecialchars($history['created']['timestamp'] ?? '—'); ?></div>
            </div>
            <div class="uif-text-right">
                <div class="uif-text-muted uif-text-sm">Actor</div>
                <div><?php echo htmlspecialchars($history['created']['actor'] ?? 'System'); ?></div>
            </div>
        </div>
        <hr>
        <div class="uif-flex uif-justify-between uif-items-center">
            <div>
                <div class="uif-text-muted uif-text-sm">Last Updated</div>
                <div><?php echo htmlspecialchars($history['updated']['timestamp'] ?? '—'); ?></div>
            </div>
            <div class="uif-text-right">
                <div class="uif-text-muted uif-text-sm">Actor</div>
                <div><?php echo htmlspecialchars($history['updated']['actor'] ?? 'System'); ?></div>
            </div>
        </div>
    </div>
</div>

<div class="uif-card uif-shadow-sm">
    <div class="rad-card-header uif-bg-elevated">
        <h3 class="rad-h6 rad-mb-0"><?php echo empty($platformRoles) ? 'Add Non-SaaS Role' : 'Current Non-SaaS Role'; ?></h3>
    </div>
    <div class="uif-card-body">
        <?php if (empty($platformRoles)): ?>
            <p class="uif-text-muted">No platform role assigned yet.</p>
        <?php else: ?>
            <div class="uif-flex uif-flex-wrap uif-gap-2 uif-mb-3">
                <?php foreach ($platformRoles as $role): ?>
                    <span class="uif-badge uif-bg-surface rad-text-dark">
                        <?php echo htmlspecialchars($role['name'] ?? 'Role'); ?> (ID <?php echo (int)($role['id'] ?? 0); ?>)
                    </span>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>

        <?php if ($hasConflict && !empty($platformRoles)): ?>
            <div class="rad-list-group uif-mb-3">
                <?php foreach ($platformRoles as $role): ?>
                    <div class="rad-list-group-item uif-flex uif-justify-between uif-items-center">
                        <div>
                            <div class="rad-fw-semibold"><?php echo htmlspecialchars($role['name'] ?? 'Role'); ?></div>
                            <div class="uif-text-muted uif-text-sm">ID <?php echo (int)($role['id'] ?? 0); ?></div>
                        </div>
                        <form method="post" action="<?php echo $radAdminUrl; ?>/user/managePlatformRole/<?php echo $uid; ?>">
                            <input type="hidden" name="action" value="keep_role">
                            <input type="hidden" name="role_id" value="<?php echo (int)($role['id'] ?? 0); ?>">
                            <button type="submit" class="uif-btn uif-btn-sm uif-btn-outline-primary">Keep This Role</button>
                        </form>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>

        <form method="post" action="<?php echo $radAdminUrl; ?>/user/managePlatformRole/<?php echo $uid; ?>" class="uif-form-grid-12 rad-grid rad-g-3 uif-items-end">
            <input type="hidden" name="action" value="<?php echo $hasConflict ? 'keep_role' : 'set_role'; ?>">
            <div class="rad-col-md-8">
                <label for="user-managePlatformRole-role_id" class="uif-label">Select Platform Role</label>
                <select id="user-managePlatformRole-role_id" class="uif-input" name="role_id" required>
                    <option value="">Choose a role</option>
                    <?php foreach ($roleOptions as $role): ?>
                        <option value="<?php echo (int)$role['id']; ?>">
                            <?php echo htmlspecialchars($role['s_role_name'] ?? 'Role'); ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="rad-col-md-4">
                <button type="submit" class="uif-btn rad-btn-primary uif-w-full">
                    <?php echo $hasConflict ? 'Keep This Role' : (empty($platformRoles) ? 'Add Role' : 'Change Role'); ?>
                </button>
            </div>
        </form>
    </div>
</div>
