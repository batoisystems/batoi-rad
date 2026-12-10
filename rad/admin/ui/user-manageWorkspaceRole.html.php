<?php
$user = $this->runData['data']['user'] ?? [];
$assignments = $this->runData['data']['workspace_assignments'] ?? [];
$availableSpaces = $this->runData['data']['available_spaces'] ?? [];
$roles = $this->runData['data']['roles_saas'] ?? [];
$microservices = $this->runData['data']['microservices'] ?? [];
$hasPlatformRole = !empty($this->runData['data']['has_platform_role']);
$history = $this->runData['data']['workspace_role_history'] ?? [];
$radAdminUrl = $this->runData['route']['rad_admin_url'];
$uid = htmlspecialchars($user['uid'] ?? '');
?>

<div class="uif-card uif-mb-3 uif-shadow-sm">
    <div class="uif-card-body">
        <div class="uif-flex uif-flex-col rad-flex-md-row uif-justify-between uif-items-start uif-gap-3">
            <div>
                <h2 class="rad-h5 uif-mb-1">Workspace Roles</h2>
                <div class="uif-text-muted uif-text-sm">Assign one SaaS role per workspace (workspace or microservice scope).</div>
            </div>
            <a class="uif-btn uif-btn-outline-neutral" href="<?php echo $radAdminUrl; ?>/user/viewone/<?php echo $uid; ?>">
                <span data-uif-icon="arrow-left" aria-hidden="true"></span> Back to User
            </a>
        </div>
    </div>
</div>

<?php if (!$hasPlatformRole): ?>
    <div class="uif-alert uif-alert-warning uif-flex uif-items-start uif-gap-2">
        <span class="uif-mt-1" data-uif-icon="shield-alert" aria-hidden="true"></span>
        <div>
            <div class="rad-fw-semibold">Non-SaaS role required</div>
            <div class="uif-text-sm">Assign a platform role before adding workspace roles.</div>
            <a class="uif-btn uif-btn-sm uif-btn-outline-primary uif-mt-2" href="<?php echo $radAdminUrl; ?>/user/managePlatformRole/<?php echo $uid; ?>">Set Non-SaaS Role</a>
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
                <div class="uif-text-muted uif-text-sm"><?php echo htmlspecialchars($history['action'] ?? 'Last updated'); ?></div>
                <div><?php echo htmlspecialchars($history['timestamp'] ?? '—'); ?></div>
            </div>
            <div class="uif-text-right">
                <div class="uif-text-muted uif-text-sm">Actor</div>
                <div><?php echo htmlspecialchars($history['actor'] ?? 'System'); ?></div>
            </div>
        </div>
    </div>
</div>

<div class="uif-card uif-mb-3 uif-shadow-sm">
    <div class="rad-card-header uif-bg-elevated uif-flex uif-justify-between uif-items-center">
        <h3 class="rad-h6 rad-mb-0">Current Workspace Access</h3>
    </div>
    <div class="uif-card-body">
        <?php if (empty($assignments)): ?>
            <div class="uif-text-muted">No workspace roles assigned yet.</div>
        <?php else: ?>
            <div class="uif-table-scroll">
                <table class="uif-table rad-align-middle">
                    <thead>
                        <tr>
                            <th>Workspace</th>
                            <th>Role</th>
                            <th>Scope</th>
                            <th class="uif-text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($assignments as $space): ?>
                            <?php foreach (($space['roles'] ?? []) as $role): ?>
                                <tr>
                                    <td>
                                        <div class="rad-fw-semibold"><?php echo htmlspecialchars($space['name'] ?? 'Workspace'); ?></div>
                                        <div class="uif-text-muted uif-text-sm">ID: <?php echo (int)($space['id'] ?? 0); ?></div>
                                    </td>
                                    <td>
                                        <?php echo htmlspecialchars($role['name'] ?? 'Role'); ?>
                                        <?php if (!empty($role['ms_name'])): ?>
                                            <div class="uif-text-muted uif-text-sm">MS: <?php echo htmlspecialchars($role['ms_name']); ?></div>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <span class="uif-badge uif-bg-surface rad-text-dark">
                                            <?php echo htmlspecialchars($role['scope_level'] ?? 'workspace'); ?>
                                        </span>
                                    </td>
                                    <td class="uif-text-right">
                                        <form method="post" action="<?php echo $radAdminUrl; ?>/user/manageWorkspaceRole/<?php echo $uid; ?>">
                                            <input type="hidden" name="action" value="remove">
                                            <input type="hidden" name="space_id" value="<?php echo (int)($space['id'] ?? 0); ?>">
                                            <input type="hidden" name="role_id" value="<?php echo (int)($role['id'] ?? 0); ?>">
                                            <input type="hidden" name="scope_level" value="<?php echo htmlspecialchars($role['scope_level'] ?? 'workspace'); ?>">
                                            <?php if (!empty($role['ms_id'])): ?>
                                                <input type="hidden" name="ms_id" value="<?php echo (int)$role['ms_id']; ?>">
                                            <?php endif; ?>
                                            <button type="submit" class="uif-btn uif-btn-sm uif-btn-outline-danger">Remove</button>
                                        </form>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </div>
</div>

<div class="uif-form-grid-12 rad-grid rad-g-3">
    <div class="rad-col-lg-6">
        <div class="uif-card uif-shadow-sm rad-h-full">
            <div class="rad-card-header uif-bg-elevated">
                <h3 class="rad-h6 rad-mb-0">Change Role for Existing Workspace</h3>
            </div>
            <div class="uif-card-body">
                <form method="post" action="<?php echo $radAdminUrl; ?>/user/manageWorkspaceRole/<?php echo $uid; ?>" class="rad-vstack uif-gap-3">
                    <input type="hidden" name="action" value="change">
                    <div>
                        <label for="user-manageWorkspaceRole-space_id" class="uif-label">Workspace</label>
                        <select id="user-manageWorkspaceRole-space_id" class="uif-input" name="space_id" required>
                            <option value="">Choose workspace</option>
                            <?php foreach ($assignments as $space): ?>
                                <option value="<?php echo (int)($space['id'] ?? 0); ?>"><?php echo htmlspecialchars($space['name'] ?? 'Workspace'); ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div>
                        <label for="user-manageWorkspaceRole-role_id" class="uif-label">Role</label>
                        <select id="user-manageWorkspaceRole-role_id" class="uif-input role-select" name="role_id" required>
                            <option value="">Choose role</option>
                            <?php foreach ($roles as $role): ?>
                                <option value="<?php echo (int)$role['id']; ?>" data-scope="<?php echo htmlspecialchars($role['s_scope']); ?>">
                                    <?php echo htmlspecialchars($role['s_role_name'] ?? 'Role'); ?> (<?php echo htmlspecialchars($role['s_scope']); ?>)
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="ms-select" style="display:none;">
                        <label for="user-manageWorkspaceRole-ms_id" class="uif-label">Microservice (required for ms scope)</label>
                        <select id="user-manageWorkspaceRole-ms_id" class="uif-input" name="ms_id">
                            <option value="">Choose microservice</option>
                            <?php foreach ($microservices as $ms): ?>
                                <option value="<?php echo (int)$ms['id']; ?>"><?php echo htmlspecialchars($ms['s_name'] ?? 'Microservice'); ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <button type="submit" class="uif-btn rad-btn-primary">Change Role</button>
                </form>
            </div>
        </div>
    </div>
    <div class="rad-col-lg-6">
        <div class="uif-card uif-shadow-sm rad-h-full">
            <div class="rad-card-header uif-bg-elevated">
                <h3 class="rad-h6 rad-mb-0">Add Workspace Association</h3>
            </div>
            <div class="uif-card-body">
                <form method="post" action="<?php echo $radAdminUrl; ?>/user/manageWorkspaceRole/<?php echo $uid; ?>" class="rad-vstack uif-gap-3">
                    <input type="hidden" name="action" value="add">
                    <div>
                        <label for="user-addWorkspaceRole-space_id" class="uif-label">Workspace</label>
                        <select id="user-addWorkspaceRole-space_id" class="uif-input" name="space_id" required>
                            <option value="">Choose workspace</option>
                            <?php foreach ($availableSpaces as $space): ?>
                                <?php
                                $spaceId = (int)($space['id'] ?? 0);
                                $isAssigned = in_array($spaceId, $assignedSpaceIds ?? [], true);
                                ?>
                                <?php if (!$isAssigned): ?>
                                    <option value="<?php echo $spaceId; ?>" data-assigned="0">
                                        <?php echo htmlspecialchars($space['s_name'] ?? 'Workspace'); ?>
                                    </option>
                                <?php endif; ?>
                            <?php endforeach; ?>
                        </select>
                        <div class="uif-text-muted uif-text-sm uif-mt-2">Workspace-scoped roles are limited to one per workspace. MS roles can be added per microservice.</div>
                    </div>
                    <div>
                        <label for="user-addWorkspaceRole-role_id" class="uif-label">Role</label>
                        <select id="user-addWorkspaceRole-role_id" class="uif-input role-select" name="role_id" required>
                            <option value="">Choose role</option>
                            <?php foreach ($roles as $role): ?>
                                <option value="<?php echo (int)$role['id']; ?>" data-scope="<?php echo htmlspecialchars($role['s_scope']); ?>">
                                    <?php echo htmlspecialchars($role['s_role_name'] ?? 'Role'); ?> (<?php echo htmlspecialchars($role['s_scope']); ?>)
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="ms-select" style="display:none;">
                        <label for="user-addWorkspaceRole-ms_id" class="uif-label">Microservice (required for ms scope)</label>
                        <select id="user-addWorkspaceRole-ms_id" class="uif-input" name="ms_id">
                            <option value="">Choose microservice</option>
                            <?php foreach ($microservices as $ms): ?>
                                <option value="<?php echo (int)$ms['id']; ?>"><?php echo htmlspecialchars($ms['s_name'] ?? 'Microservice'); ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <button type="submit" class="uif-btn uif-btn-outline-primary">Add Workspace Role</button>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const updateScopeFields = (wrapper) => {
        const select = wrapper.querySelector('.role-select');
        const msWrap = wrapper.querySelector('.ms-select');
        if (!select || !msWrap) {
            return;
        }
        const scope = select.options[select.selectedIndex]?.dataset?.scope || '';
        msWrap.style.display = scope === 'ms' ? 'block' : 'none';
    };

    document.querySelectorAll('form').forEach(form => {
        if (!form.querySelector('.role-select')) {
            return;
        }
        updateScopeFields(form);
        form.querySelector('.role-select').addEventListener('change', () => updateScopeFields(form));
    });
});
</script>
