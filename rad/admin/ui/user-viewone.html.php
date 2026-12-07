<?php
$profile = $this->runData['data']['user_profile'] ?? [];
$spaces = $this->runData['data']['user_spaces'] ?? [];
$nonSaasRole = $this->runData['data']['non_saas_role'] ?? null;
$nonSaasRoleDetail = $this->runData['data']['non_saas_role_detail'] ?? null;
$nonSaasRoleIssues = $this->runData['data']['non_saas_role_issues'] ?? [];
$adminMfaMissingContact = !empty($this->runData['data']['admin_mfa_missing_contact']);
$platformRoles = $this->runData['data']['platform_roles'] ?? [];
$platformRoleConflict = !empty($this->runData['data']['platform_role_conflict']);
$detailStats = $this->runData['data']['user_detail_stats'] ?? ['spaces' => 0, 'roles' => 0];
$activity = $this->runData['data']['user_activity'] ?? [];
$workspaceConflicts = $this->runData['data']['workspace_role_conflicts'] ?? [];
$roleCount = (int)($detailStats['roles'] ?? 0);
$workspaceRoleCount = (int)($detailStats['workspace_roles'] ?? 0);
$spaceCount = (int)($detailStats['spaces'] ?? 0);
$roleDiscrepancy = $workspaceRoleCount > $spaceCount && $spaceCount > 0;
$debugEnabled = !empty($this->runData['data']['debug_priv_enabled']);
$debugPriv = $this->runData['data']['debug_priv'] ?? [];
$radAdminUrl = $this->runData['route']['rad_admin_url'];
$uid = htmlspecialchars($profile['uid'] ?? '');
$entityId = isset($profile['id']) ? (int)$profile['id'] : 0;
$statusMeta = $profile['status_meta'] ?? ['label' => 'Unknown', 'badge' => 'secondary'];
$canManage = !empty($this->runData['data']['can_idm_manage']);
$statusSlug = $statusMeta['slug'] ?? '';
?>

<div class="uif-card uif-mb-3 uif-shadow-sm user-hero">
    <div class="uif-card-body">
        <div class="uif-flex uif-flex-col rad-flex-lg-row uif-items-start uif-gap-3">
            <div class="rad-flex-grow-1">
                <div class="uif-flex uif-flex-wrap uif-items-center uif-gap-2 uif-mb-1">
                    <h2 class="rad-h4 rad-mb-0"><?php echo htmlspecialchars($profile['name'] ?? 'User'); ?></h2>
                    <span class="uif-badge rad-bg-<?php echo htmlspecialchars($statusMeta['badge'] ?? 'secondary'); ?>">
                        <?php echo htmlspecialchars($statusMeta['label'] ?? 'Status'); ?>
                    </span>
                    <span class="uif-badge rad-bg-<?php echo ($profile['mfa_slug'] ?? '') === 'enabled' ? 'success' : 'secondary'; ?>">
                        MFA <?php echo htmlspecialchars($profile['mfa_label'] ?? 'Unknown'); ?>
                    </span>
                </div>
                <div class="uif-text-muted uif-text-sm">@<?php echo htmlspecialchars($profile['username'] ?? ''); ?></div>
                <div class="user-meta uif-text-muted uif-text-sm uif-flex uif-items-center uif-flex-wrap uif-gap-3 uif-mt-2">
                    <span>ID: <?php echo $entityId; ?></span>
                    <span class="uif-flex uif-items-center">UID:
                        <span class="user-uid rad-ms-1"><?php echo $uid; ?></span>
                        <button class="uif-btn rad-btn-link uif-btn-sm uif-p-0 rad-ms-1 copy-uid" data-uid="<?php echo $uid; ?>" title="Copy UID">
                            <span data-uif-icon="clipboard" aria-hidden="true"></span>
                        </button>
                    </span>
                </div>
                <div class="user-meta-strip uif-text-muted uif-text-sm uif-flex uif-flex-wrap uif-gap-3 uif-mt-2">
                    <span>Created: <?php echo htmlspecialchars($activity['created']['timestamp'] ?? '—'); ?></span>
                    <span>Updated: <?php echo htmlspecialchars($activity['updated']['timestamp'] ?? '—'); ?></span>
                    <span>Last login: <?php echo htmlspecialchars($activity['last_login']['timestamp'] ?? '—'); ?></span>
                </div>
            </div>
            <?php if ($canManage) { ?>
                <div class="user-actions uif-flex uif-flex-wrap uif-gap-2">
                    <a href="<?php echo $radAdminUrl; ?>/user/edit/<?php echo $uid; ?>" class="uif-btn rad-btn-primary">
                        <span class="rad-me-1" data-uif-icon="edit" aria-hidden="true"></span>Edit User
                    </a>
                    <a href="<?php echo $radAdminUrl; ?>/user/resetPassword/<?php echo $uid; ?>" class="uif-btn uif-btn-outline-primary">
                        <span class="rad-me-1" data-uif-icon="key" aria-hidden="true"></span>Reset Password
                    </a>
                    <a href="<?php echo $radAdminUrl; ?>/user/managePlatformRole/<?php echo $uid; ?>" class="uif-btn uif-btn-outline-neutral">
                        <span class="rad-me-1" data-uif-icon="shield-lock" aria-hidden="true"></span>Non-SaaS Role
                    </a>
                    <a href="<?php echo $radAdminUrl; ?>/user/manageWorkspaceRole/<?php echo $uid; ?>" class="uif-btn uif-btn-outline-neutral">
                        <span class="rad-me-1" data-uif-icon="org-chart" aria-hidden="true"></span>Workspace Roles
                    </a>
                    <?php if ($entityId !== 1): ?>
                        <?php if ($statusSlug !== 'inactive'): ?>
                            <a href="<?php echo $radAdminUrl; ?>/user/deactivate/<?php echo $uid; ?>" class="uif-btn uif-btn-outline-warning">
                                <span class="rad-me-1" data-uif-icon="pause" aria-hidden="true"></span>Deactivate
                            </a>
                        <?php endif; ?>
                        <?php if ($statusSlug !== 'suspended'): ?>
                            <a href="<?php echo $radAdminUrl; ?>/user/suspend/<?php echo $uid; ?>" class="uif-btn uif-btn-outline-warning">
                                <span class="rad-me-1" data-uif-icon="ban" aria-hidden="true"></span>Suspend
                            </a>
                        <?php endif; ?>
                        <?php if ($statusSlug !== 'archived'): ?>
                            <a href="<?php echo $radAdminUrl; ?>/user/archive/<?php echo $uid; ?>" class="uif-btn uif-btn-outline-danger">
                                <span class="rad-me-1" data-uif-icon="archive" aria-hidden="true"></span>Archive
                            </a>
                        <?php endif; ?>
                        <?php if ($statusSlug !== 'active'): ?>
                            <a href="<?php echo $radAdminUrl; ?>/user/activate/<?php echo $uid; ?>" class="uif-btn uif-btn-outline-success">
                                <span class="rad-me-1" data-uif-icon="check-circle" aria-hidden="true"></span>Activate
                            </a>
                        <?php endif; ?>
                    <?php endif; ?>
                </div>
            <?php } ?>
        </div>
    </div>
</div>

<?php if ($debugEnabled) { ?>
    <div class="uif-alert uif-alert-warning">
        <div class="rad-fw-semibold uif-mb-2">User View Debug (dev_debug_flag=Y)</div>
        <pre class="rad-mb-0 uif-text-sm"><?php echo htmlspecialchars(json_encode($debugPriv, JSON_PRETTY_PRINT), ENT_QUOTES, 'UTF-8'); ?></pre>
    </div>
<?php } ?>

<div class="uif-form-grid-12 rad-grid rad-g-3 uif-mb-3">
    <div class="rad-col-lg-6">
        <?php if ($platformRoleConflict): ?>
            <div class="uif-alert uif-alert-warning uif-flex uif-items-start uif-gap-2">
                <span class="uif-mt-1" data-uif-icon="warning" aria-hidden="true"></span>
                <div>
                    <div class="rad-fw-semibold">Multiple platform roles detected</div>
                    <div class="uif-text-sm uif-mb-2">Select a single Non-SaaS role to keep and remove the rest.</div>
                    <?php if ($canManage): ?>
                        <a class="uif-btn uif-btn-sm uif-btn-outline-primary" href="<?php echo $radAdminUrl; ?>/user/managePlatformRole/<?php echo $uid; ?>">Resolve Roles</a>
                    <?php endif; ?>
                </div>
            </div>
        <?php elseif ($adminMfaMissingContact): ?>
            <div class="uif-alert uif-alert-danger uif-flex uif-items-start uif-gap-2">
                <span class="uif-mt-1" data-uif-icon="shield-alert" aria-hidden="true"></span>
                <div>
                    <div class="rad-fw-semibold">Admin MFA needs contact info</div>
                    <div class="uif-text-sm uif-mb-2">Administrator login requires an email or mobile number to deliver MFA codes.</div>
                    <?php if ($canManage): ?>
                        <a class="uif-btn uif-btn-sm uif-btn-outline-danger" href="<?php echo $radAdminUrl; ?>/user/edit/<?php echo $uid; ?>">Add contact</a>
                    <?php endif; ?>
                </div>
            </div>
        <?php elseif (!empty($nonSaasRoleIssues)): ?>
            <div class="uif-alert uif-alert-warning uif-flex uif-items-start uif-gap-2">
                <span class="uif-mt-1" data-uif-icon="warning" aria-hidden="true"></span>
                <div>
                    <div class="rad-fw-semibold">Platform role needs attention</div>
                    <div class="uif-text-sm uif-mb-2"><?php echo htmlspecialchars(implode('. ', $nonSaasRoleIssues)); ?></div>
                    <?php if ($canManage): ?>
                        <a class="uif-btn uif-btn-sm uif-btn-outline-primary" href="<?php echo $radAdminUrl; ?>/user/managePlatformRole/<?php echo $uid; ?>">Fix role</a>
                    <?php endif; ?>
                </div>
            </div>
        <?php elseif (!$nonSaasRole): ?>
            <div class="uif-alert uif-alert-warning uif-flex uif-items-start uif-gap-2">
                <span class="uif-mt-1" data-uif-icon="warning" aria-hidden="true"></span>
                <div>
                    <div class="rad-fw-semibold">Platform role not set</div>
                    <div class="uif-text-sm uif-mb-2">Assign a platform role to enable non-SaaS access.</div>
                    <?php if ($canManage): ?>
                        <a class="uif-btn uif-btn-sm uif-btn-outline-primary" href="<?php echo $radAdminUrl; ?>/user/managePlatformRole/<?php echo $uid; ?>">Add Non-SaaS Role</a>
                    <?php endif; ?>
                </div>
            </div>
        <?php else: ?>
            <div class="uif-card uif-shadow-sm rad-mb-0">
                <div class="uif-card-body uif-flex uif-items-center uif-gap-3">
                    <span class="uif-text-primary rad-fs-3" data-uif-icon="shield-lock" aria-hidden="true"></span>
                    <div>
                        <div class="uif-text-muted rad-text-uppercase uif-text-sm">Platform Role</div>
                        <div class="rad-fw-semibold"><?php echo htmlspecialchars($nonSaasRole['name'] ?? 'Role'); ?></div>
                        <div class="uif-text-muted uif-text-sm">ID <?php echo (int)($nonSaasRole['id'] ?? 0); ?></div>
                        <?php if ($nonSaasRoleDetail): ?>
                            <div class="uif-text-muted uif-text-sm uif-mt-1">
                                Scope: <?php echo htmlspecialchars($nonSaasRoleDetail['scope'] ?? 'platform'); ?>
                            </div>
                            <div class="uif-text-muted uif-text-sm">
                                Default route:
                                <?php if (!empty($nonSaasRoleDetail['default_route'])): ?>
                                    <?php echo htmlspecialchars($nonSaasRoleDetail['default_route']['ms_name'] ?? ''); ?>
                                    <?php if (!empty($nonSaasRoleDetail['default_route']['ms_name'])): ?> / <?php endif; ?>
                                    <?php echo htmlspecialchars($nonSaasRoleDetail['default_route']['name'] ?? ''); ?>
                                <?php else: ?>
                                    Not set
                                <?php endif; ?>
                            </div>
                        <?php endif; ?>
                    </div>
                    <?php if ($canManage): ?>
                        <div class="rad-ms-auto">
                            <a class="uif-btn uif-btn-sm uif-btn-outline-neutral" href="<?php echo $radAdminUrl; ?>/user/managePlatformRole/<?php echo $uid; ?>"><span data-uif-icon="pencil" aria-hidden="true"></span> Change</a>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        <?php endif; ?>
    </div>
    <div class="rad-col-lg-6">
        <div class="uif-card uif-shadow-sm rad-h-full workspace-summary">
            <div class="uif-card-body uif-flex uif-flex-col uif-gap-2">
                <div class="uif-flex uif-items-center uif-gap-2">
                    <span class="uif-text-primary rad-fs-4" data-uif-icon="org-chart" aria-hidden="true"></span>
                    <div>
                        <div class="uif-text-muted rad-text-uppercase uif-text-sm">Workspace Access</div>
                        <div class="rad-fw-semibold"><?php echo (int)($detailStats['spaces'] ?? 0); ?> workspace(s)</div>
                    </div>
                </div>
                <div class="uif-text-muted uif-text-sm">Total workspace roles: <?php echo $workspaceRoleCount; ?></div>
                <?php if (!empty($workspaceConflicts)): ?>
                    <div class="uif-alert uif-alert-warning uif-py-2 uif-px-2 rad-mb-0">
                        <div class="uif-text-sm rad-fw-semibold">Multiple roles in one or more workspaces</div>
                        <div class="uif-text-sm uif-text-muted">Resolve to keep one role per workspace.</div>
                        <a class="uif-btn uif-btn-sm uif-btn-outline-warning uif-mt-2" href="<?php echo $radAdminUrl; ?>/user/diagnostics?only_issues=Y&issue_type=workspace_conflict&user_uid=<?php echo $uid; ?>">
                            <span class="rad-me-1" data-uif-icon="tool" aria-hidden="true"></span>Open Role Diagnostics
                        </a>
                    </div>
                <?php elseif ($roleDiscrepancy): ?>
                    <div class="uif-alert uif-alert-warning uif-py-2 uif-px-2 rad-mb-0">
                        <div class="uif-text-sm rad-fw-semibold">Workspace roles exceed workspace count</div>
                        <div class="uif-text-sm uif-text-muted">Review diagnostics to keep one role per workspace.</div>
                        <a class="uif-btn uif-btn-sm uif-btn-outline-warning uif-mt-2" href="<?php echo $radAdminUrl; ?>/user/diagnostics?only_issues=Y&issue_type=workspace_conflict&user_uid=<?php echo $uid; ?>">
                            <span class="rad-me-1" data-uif-icon="tool" aria-hidden="true"></span>Open Role Diagnostics
                        </a>
                    </div>
                <?php endif; ?>
                <?php if ($canManage): ?>
                    <div class="rad-mt-auto">
                        <a href="<?php echo $radAdminUrl; ?>/user/manageWorkspaceRole/<?php echo $uid; ?>" class="uif-btn uif-btn-outline-primary uif-btn-sm">
                            <span class="rad-me-1" data-uif-icon="org-chart" aria-hidden="true"></span>Manage Workspace Roles
                        </a>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<div class="uif-form-grid-12 rad-grid rad-g-3 uif-mb-3">
    <div class="rad-col-md-3">
        <div class="uif-card rad-h-full uif-shadow-sm user-detail-card">
            <div class="uif-card-body">
                <div class="uif-text-muted rad-text-uppercase uif-text-sm">Spaces</div>
                <div class="rad-display-6 rad-fw-semibold"><?php echo (int)($detailStats['spaces'] ?? 0); ?></div>
                <div class="uif-text-muted uif-text-sm">Active workspace assignments</div>
            </div>
        </div>
    </div>
    <div class="rad-col-md-3">
        <div class="uif-card rad-h-full uif-shadow-sm user-detail-card">
            <div class="uif-card-body">
                <div class="uif-text-muted rad-text-uppercase uif-text-sm">Roles</div>
                <div class="rad-display-6 rad-fw-semibold"><?php echo (int)($detailStats['roles'] ?? 0); ?></div>
                <div class="uif-text-muted uif-text-sm">Total mapped roles</div>
            </div>
        </div>
    </div>
    <div class="rad-col-md-3">
        <div class="uif-card rad-h-full uif-shadow-sm user-detail-card">
            <div class="uif-card-body">
                <div class="uif-text-muted rad-text-uppercase uif-text-sm">Agreement</div>
                <span class="uif-badge rad-bg-<?php echo ($detailStats['agreement_slug'] ?? '') === 'signed' ? 'success' : 'warning'; ?>">
                    <?php echo htmlspecialchars($detailStats['agreement_label'] ?? 'Pending'); ?>
                </span>
                <div class="uif-text-muted uif-text-sm uif-mt-2">Platform agreement status</div>
            </div>
        </div>
    </div>
    <div class="rad-col-md-3">
        <div class="uif-card rad-h-full uif-shadow-sm user-detail-card">
            <div class="uif-card-body">
                <div class="uif-text-muted rad-text-uppercase uif-text-sm">MFA</div>
                <span class="uif-badge rad-bg-<?php echo ($detailStats['mfa_slug'] ?? '') === 'enabled' ? 'success' : 'secondary'; ?>">
                    <?php echo htmlspecialchars($detailStats['mfa_label'] ?? 'Disabled'); ?>
                </span>
                <div class="uif-text-muted uif-text-sm uif-mt-2">Multi-factor enforcement</div>
            </div>
        </div>
    </div>
</div>

<div class="uif-form-grid-12 rad-grid rad-g-3 uif-mb-3">
    <div class="rad-col-lg-6">
        <div class="uif-card rad-h-full">
            <div class="rad-card-header uif-bg-elevated">
                <h3 class="rad-h6 rad-mb-0">Profile & Contact</h3>
            </div>
            <div class="uif-card-body">
                <dl class="uif-form-grid-12 rad-grid rad-mb-0">
                    <dt class="rad-col-sm-4 uif-text-muted">Full Name</dt>
                    <dd class="rad-col-sm-8"><?php echo htmlspecialchars($profile['name'] ?? '—'); ?></dd>

                    <dt class="rad-col-sm-4 uif-text-muted">Email</dt>
                    <dd class="rad-col-sm-8"><?php echo htmlspecialchars($profile['email'] ?? '—'); ?></dd>

                    <dt class="rad-col-sm-4 uif-text-muted">Mobile</dt>
                    <dd class="rad-col-sm-8"><?php echo htmlspecialchars($profile['mobile'] ?? '—'); ?></dd>

                    <dt class="rad-col-sm-4 uif-text-muted">Login Mode</dt>
                    <dd class="rad-col-sm-8">
                        <span class="uif-badge uif-bg-surface rad-text-dark">
                            <?php echo htmlspecialchars($profile['login_mode_label'] ?? 'Human'); ?>
                        </span>
                    </dd>

                    <dt class="rad-col-sm-4 uif-text-muted">IP Restriction</dt>
                    <dd class="rad-col-sm-8"><?php echo htmlspecialchars($profile['access_ips'] ?: 'Not set'); ?></dd>
                </dl>
            </div>
        </div>
    </div>
    <div class="rad-col-lg-6">
        <div class="uif-card rad-h-full">
            <div class="rad-card-header uif-bg-elevated">
                <h3 class="rad-h6 rad-mb-0">Security & Activity</h3>
            </div>
            <div class="uif-card-body">
                <ul class="rad-list-group rad-list-group-flush">
                    <li class="rad-list-group-item uif-flex uif-justify-between uif-items-center rad-px-0">
                        <div>
                            <div class="rad-fw-semibold">Created</div>
                            <div class="uif-text-muted uif-text-sm">by <?php echo htmlspecialchars($activity['created']['actor'] ?? 'System'); ?></div>
                        </div>
                        <div class="uif-text-muted"><?php echo htmlspecialchars($activity['created']['timestamp'] ?? '—'); ?></div>
                    </li>
                    <li class="rad-list-group-item uif-flex uif-justify-between uif-items-center rad-px-0">
                        <div>
                            <div class="rad-fw-semibold">Last Updated</div>
                            <div class="uif-text-muted uif-text-sm">by <?php echo htmlspecialchars($activity['updated']['actor'] ?? 'System'); ?></div>
                        </div>
                        <div class="uif-text-muted"><?php echo htmlspecialchars($activity['updated']['timestamp'] ?? '—'); ?></div>
                    </li>
                    <li class="rad-list-group-item uif-flex uif-justify-between uif-items-center rad-px-0">
                        <div>
                            <div class="rad-fw-semibold">Last Login</div>
                            <div class="uif-text-muted uif-text-sm">Latest session created</div>
                        </div>
                        <div class="uif-text-muted"><?php echo htmlspecialchars($activity['last_login']['timestamp'] ?? '—'); ?></div>
                    </li>
                </ul>
            </div>
        </div>
    </div>
</div>

<div class="uif-card uif-mb-3">
    <div class="rad-card-header uif-bg-elevated uif-flex uif-justify-between uif-items-center">
        <h3 class="rad-h6 rad-mb-0">Workspace Access</h3>
        <?php if ($canManage): ?>
            <a class="uif-btn uif-btn-sm uif-btn-outline-neutral" href="<?php echo $radAdminUrl; ?>/user/manageWorkspaceRole/<?php echo $uid; ?>">
                <span data-uif-icon="pencil" aria-hidden="true"></span> Manage
            </a>
        <?php endif; ?>
    </div>
    <div class="uif-card-body">
        <?php if (!empty($spaces)): ?>
            <div class="uif-table-scroll">
                <table class="uif-table rad-align-middle">
                    <thead>
                        <tr>
                            <th>Workspace</th>
                            <th>Roles</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($spaces as $space): ?>
                            <tr>
                                <td>
                                    <div class="rad-fw-semibold"><?php echo htmlspecialchars($space['name'] ?? 'Space'); ?></div>
                                    <div class="uif-text-muted uif-text-sm">ID: <?php echo (int)($space['id'] ?? 0); ?></div>
                                </td>
                                <td>
                                    <?php if (!empty($space['roles'])): ?>
                                        <?php foreach ($space['roles'] as $role): ?>
                                            <span class="uif-badge uif-bg-surface rad-text-dark rad-me-1 uif-mb-1" title="Scope: <?php echo htmlspecialchars($role['scope_level'] ?? 'workspace'); ?>">
                                                <?php echo htmlspecialchars($role['name'] ?? 'Role'); ?>
                                                <?php if (!empty($role['ms_name'])): ?>
                                                    <span class="uif-text-muted">(MS: <?php echo htmlspecialchars($role['ms_name']); ?>)</span>
                                                <?php endif; ?>
                                            </span>
                                        <?php endforeach; ?>
                                    <?php else: ?>
                                        <span class="uif-text-muted">No roles assigned</span>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php else: ?>
            <div class="uif-text-muted">No workspace roles assigned yet. Use Manage Workspace Roles to link this user to a workspace.</div>
        <?php endif; ?>
    </div>
</div>
