<?php
$memberships = $this->runData['data']['memberships'];
$roles = $this->runData['data']['roles'];
$workspaceRoles = $this->runData['data']['workspace_roles'] ?? [];
$microservices = $this->runData['data']['microservices'];
$spaces = $this->runData['data']['spaces'];
$currentSpace = $this->runData['data']['current_space'] ?? null;
$filters = $this->runData['data']['filters'];
$hasFilters = !empty(array_filter($filters));
$simulation = $this->runData['data']['simulation'] ?? null;
$canManageSimulation = !empty($this->runData['data']['can_idm_manage']);
$pagination = $this->runData['data']['pagination'] ?? ['page' => 1, 'per_page' => 25, 'total' => 0, 'pages' => 1, 'sort' => 'created_desc'];
$csrfToken = htmlspecialchars($this->runData['request']->csrf_token ?? '', ENT_QUOTES, 'UTF-8');
$timezone = $this->runData['entity']['timezone'] ?? ($this->runData['config']['sys']['timezone_default'] ?? 'UTC');
?>

<div class="uif-card uif-mb-4">
    <div class="uif-card-body uif-flex uif-flex-wrap uif-justify-between uif-items-center uif-gap-3">
        <div>
            <p class="uif-text-muted rad-mb-0">Assign workspace roles to entities.</p>
        </div>
        <div class="uif-flex uif-gap-2">
            <?php if (!empty($filters['space_id']) && $currentSpace) { ?>
                <a href="#add-member-card" class="uif-btn rad-btn-primary uif-btn-sm">
                    <span class="rad-me-1" data-uif-icon="user-plus" aria-hidden="true"></span>Add Member
                </a>
            <?php } ?>
            <a href="<?php echo $this->runData['route']['rad_admin_url']; ?>/role/view" class="uif-btn uif-btn-outline-neutral uif-btn-sm">
                <span class="rad-me-1" data-uif-icon="shield-lock" aria-hidden="true"></span>Manage Roles
            </a>
            <button class="uif-btn uif-btn-outline-neutral uif-btn-sm" data-rad-open data-rad-target="#inviteModal">
                <span class="rad-me-1" data-uif-icon="mail-plus" aria-hidden="true"></span>Invite Members
            </button>
        </div>
    </div>
</div>

<?php if (!empty($filters['space_id']) && $currentSpace) { ?>
<div class="uif-card uif-mb-4" id="add-member-card">
    <div class="uif-card-body">
        <div class="uif-flex uif-justify-between uif-items-center uif-flex-wrap uif-gap-2 uif-mb-3">
            <div>
                <h5 class="uif-mb-1">Add Member</h5>
                <div class="uif-text-muted uif-text-sm">
                    Workspace: <?php echo htmlspecialchars($currentSpace['s_name'] ?? ('Workspace #' . (int)$filters['space_id'])); ?>
                    · ID: <?php echo (int)$filters['space_id']; ?>
                </div>
            </div>
        </div>
        <form method="post" class="uif-form-grid-12 rad-grid rad-g-3" id="add-member-form">
            <input type="hidden" name="csrf_token" value="<?php echo $csrfToken; ?>">
            <input type="hidden" name="invite_space_id" value="<?php echo (int)$filters['space_id']; ?>">
            <input type="hidden" name="invite_scope_level" value="workspace">
            <input type="hidden" name="invite_ms_id" value="">
            <input type="hidden" name="invite_entity_id" value="">
            <div class="rad-col-lg-7 rad-position-relative" id="add-member-picker" data-search-endpoint="<?php echo $this->runData['route']['rad_admin_url']; ?>/membership/searchEntities">
                <label for="membership-view-invite_entity" class="uif-label">User</label>
                <input id="membership-view-invite_entity" type="text" name="invite_entity" class="uif-input" placeholder="Search existing users by name, email, or UID" autocomplete="off" required>
                <div class="rad-list-group rad-position-absolute uif-w-full uif-shadow-sm uif-hidden" data-add-member-results style="max-height:220px; overflow:auto; z-index:1020;"></div>
                <div class="rad-field-help uif-text-danger uif-hidden" id="add-member-existing-warning">Membership already exists for this user in this workspace.</div>
            </div>
            <div class="rad-col-lg-5">
                <label for="membership-quick-invite-role" class="uif-label">Workspace Role</label>
                <select id="membership-quick-invite-role" name="invite_role_id" class="uif-input" required>
                    <option value="">Select workspace role</option>
                    <?php foreach ($workspaceRoles as $role) { ?>
                        <option value="<?php echo (int)$role['id']; ?>"><?php echo htmlspecialchars($role['s_role_name']); ?></option>
                    <?php } ?>
                </select>
            </div>
            <div class="uif-col-12">
                <button type="submit" name="invite_membership" value="1" class="uif-btn rad-btn-primary">
                    <span class="rad-me-1" data-uif-icon="user-plus" aria-hidden="true"></span>Add Member
                </button>
            </div>
        </form>
    </div>
</div>
<?php } ?>

<div class="uif-card uif-mb-4">
    <div class="uif-card-body">
        <form class="uif-form-grid-12 rad-grid rad-g-3 uif-items-end" method="get">
            <div class="rad-col-lg-3 rad-col-md-6">
                <label for="membership-view-space_id" class="uif-label">Workspace</label>
                <select id="membership-view-space_id" name="space_id" class="uif-input rad-form-select-sm">
                    <option value="">All workspaces</option>
                    <?php foreach ($spaces as $space) { ?>
                        <option value="<?php echo $space['id']; ?>" <?php echo (int)$filters['space_id'] === (int)$space['id'] ? 'selected' : ''; ?>>
                            <?php echo htmlspecialchars($space['s_name']); ?>
                        </option>
                    <?php } ?>
                </select>
            </div>
            <div class="rad-col-lg-2 rad-col-md-6">
                <label for="membership-view-status" class="uif-label">Status</label>
                <select id="membership-view-status" name="status" class="uif-input rad-form-select-sm">
                    <option value="">All</option>
                    <option value="1" <?php echo $filters['status'] === '1' ? 'selected' : ''; ?>>Active</option>
                    <option value="2" <?php echo $filters['status'] === '2' ? 'selected' : ''; ?>>Archived</option>
                    <option value="3" <?php echo $filters['status'] === '3' ? 'selected' : ''; ?>>Suspended</option>
                </select>
            </div>
            <div class="rad-col-lg-2 rad-col-md-6">
                <label for="membership-view-role_id" class="uif-label">Role</label>
                <select id="membership-view-role_id" name="role_id" class="uif-input rad-form-select-sm">
                    <option value="">All roles</option>
                    <?php foreach ($roles as $role) { ?>
                        <option value="<?php echo $role['id']; ?>" <?php echo (int)$filters['role_id'] === (int)$role['id'] ? 'selected' : ''; ?>>
                            <?php echo htmlspecialchars($role['s_role_name']); ?>
                        </option>
                    <?php } ?>
                </select>
            </div>
            <div class="rad-col-lg-2 rad-col-md-6">
                <label for="membership-view-scope_level" class="uif-label">Scope</label>
                <select id="membership-view-scope_level" name="scope_level" class="uif-input rad-form-select-sm">
                    <option value="">All</option>
                    <option value="workspace" <?php echo $filters['scope_level'] === 'workspace' ? 'selected' : ''; ?>>Workspace</option>
                    <option value="ms" <?php echo $filters['scope_level'] === 'ms' ? 'selected' : ''; ?>>Microservice</option>
                </select>
            </div>
            <div class="rad-col-lg-3 rad-col-md-6">
                <label for="membership-view-ms_id" class="uif-label">Microservicelet</label>
                <select id="membership-view-ms_id" name="ms_id" class="uif-input rad-form-select-sm">
                    <option value="">All microservicelets</option>
                    <?php foreach ($microservices as $ms) { ?>
                        <option value="<?php echo $ms['id']; ?>" <?php echo (int)$filters['ms_id'] === (int)$ms['id'] ? 'selected' : ''; ?>>
                            <?php echo htmlspecialchars($ms['s_name']); ?>
                        </option>
                    <?php } ?>
                </select>
            </div>
            <div class="rad-col-lg-3 rad-col-md-6">
                <label for="membership-view-search" class="uif-label">Search</label>
                <input id="membership-view-search" type="text" name="search" value="<?php echo htmlspecialchars($filters['search']); ?>" class="uif-input rad-form-control-sm" placeholder="Name, membership #, entity #">
            </div>
            <div class="rad-col-lg-2 rad-col-md-6">
                <label for="membership-view-sort" class="uif-label">Sort</label>
                <select id="membership-view-sort" name="sort" class="uif-input rad-form-select-sm">
                    <option value="created_desc" <?php echo ($pagination['sort'] ?? '') === 'created_desc' ? 'selected' : ''; ?>>Newest</option>
                    <option value="created_asc" <?php echo ($pagination['sort'] ?? '') === 'created_asc' ? 'selected' : ''; ?>>Oldest</option>
                    <option value="entity_asc" <?php echo ($pagination['sort'] ?? '') === 'entity_asc' ? 'selected' : ''; ?>>Entity A→Z</option>
                    <option value="entity_desc" <?php echo ($pagination['sort'] ?? '') === 'entity_desc' ? 'selected' : ''; ?>>Entity Z→A</option>
                    <option value="space_asc" <?php echo ($pagination['sort'] ?? '') === 'space_asc' ? 'selected' : ''; ?>>Workspace A→Z</option>
                    <option value="space_desc" <?php echo ($pagination['sort'] ?? '') === 'space_desc' ? 'selected' : ''; ?>>Workspace Z→A</option>
                </select>
            </div>
            <div class="rad-col-lg-2 rad-col-md-6">
                <label for="membership-view-per_page" class="uif-label">Per page</label>
                <select id="membership-view-per_page" name="per_page" class="uif-input rad-form-select-sm">
                    <?php foreach ([25, 50, 100, 200] as $option) { ?>
                        <option value="<?php echo $option; ?>" <?php echo (int)$pagination['per_page'] === $option ? 'selected' : ''; ?>>
                            <?php echo $option; ?>
                        </option>
                    <?php } ?>
                </select>
            </div>
            <div class="rad-col-lg-2 rad-col-md-6 uif-flex uif-gap-2">
                <button type="submit" class="uif-btn rad-btn-primary uif-btn-sm rad-flex-fill"><span class="rad-me-1" data-uif-icon="filter" aria-hidden="true"></span>Filter</button>
                <?php if ($hasFilters) { ?>
                    <a class="uif-btn uif-btn-outline-neutral uif-btn-sm" href="<?php echo $this->runData['route']['rad_admin_url']; ?>/membership/view">
                        Reset
                    </a>
                <?php } ?>
            </div>
            <div class="uif-col-12">
                <div class="rad-form-check">
                    <input class="rad-form-check-input" type="checkbox" value="1" id="missing_role" name="missing_role" <?php echo !empty($filters['missing_role']) ? 'checked' : ''; ?>>
                    <label class="rad-form-check-label" for="missing_role">
                        Only memberships missing a role
                    </label>
                </div>
            </div>
        </form>
    </div>
</div>

<?php if (empty($memberships)) { ?>
    <div class="uif-alert uif-alert-info">No memberships match the current filters.</div>
<?php } else { ?>
    <?php if ($simulation) { ?>
    <div class="uif-card uif-mb-4">
        <div class="uif-card-body">
            <div class="uif-flex uif-justify-between uif-items-center uif-mb-3">
                <div>
                    <h5 class="uif-card-title rad-mb-0">Role Simulation · Membership #<?php echo (int)$simulation['membership']['id']; ?></h5>
                    <small class="uif-text-muted">Entity: #<?php echo (int)$simulation['membership']['s_entity_id']; ?></small>
                </div>
                <button type="button" class="uif-btn uif-btn-sm uif-btn-outline-neutral" data-rad-toggle="disclosure" data-rad-target="#simulation-details" aria-expanded="true">
                    Toggle Details
                </button>
            </div>
            <div class="rad-collapse show" id="simulation-details">
                <div class="uif-form-grid-12 rad-grid rad-g-4">
                    <div class="rad-col-lg-4">
                        <h6 class="uif-text-muted rad-text-uppercase uif-text-sm">Assigned Roles</h6>
                        <?php if (empty($simulation['roles'])) { ?>
                            <span class="uif-badge rad-bg-warning rad-text-dark">No roles assigned</span>
                        <?php } else { ?>
                            <ul class="rad-list-group rad-list-group-flush">
                                <?php foreach ($simulation['roles'] as $role) { ?>
                                    <li class="rad-list-group-item uif-flex uif-justify-between uif-items-start">
                                        <div>
                                            <div class="rad-fw-semibold"><?php echo htmlspecialchars($role['s_role_name'] ?? ('Role #' . $role['s_role_id'])); ?></div>
                                            <small class="uif-text-muted">
                                                Scope: <?php echo htmlspecialchars($role['scope_label'] ?? $role['s_scope_level']); ?>
                                                <?php if (($role['s_scope_level'] ?? '') === 'ms' && !empty($role['s_ms_id'])) { ?>
                                                    · MS #<?php echo (int)$role['s_ms_id']; ?>
                                                <?php } ?>
                                            </small>
                                        </div>
                                    </li>
                                <?php } ?>
                            </ul>
                        <?php } ?>
                    </div>
                    <div class="rad-col-lg-8">
                        <h6 class="uif-text-muted rad-text-uppercase uif-text-sm">Permission Bindings (by role)</h6>
                        <?php if (empty($simulation['bindings'])) { ?>
                            <p class="uif-text-muted rad-mb-0">No bindings reference these roles.</p>
                        <?php } else { ?>
                            <div class="uif-table-scroll">
                                <table class="uif-table rad-table-sm rad-table-striped">
                                    <thead>
                                        <tr class="uif-text-muted uif-text-sm">
                                            <th>Role</th>
                                            <th>Scope</th>
                                            <th>Object</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php foreach ($simulation['bindings'] as $binding) { ?>
                                            <tr>
                                                <td><?php echo htmlspecialchars($binding['s_role_name'] ?? ('Role #' . $binding['s_role_id'])); ?></td>
                                                <td><?php echo htmlspecialchars($binding['scope_label'] ?? 'Workspace'); ?></td>
                                                <td>
                                                    <div><?php echo htmlspecialchars(strtoupper($binding['s_object_type'])); ?> #<?php echo htmlspecialchars($binding['s_object_id']); ?></div>
                                                    <?php if (!empty($binding['object_name'])) { ?>
                                                        <small class="uif-text-muted"><?php echo htmlspecialchars($binding['object_name']); ?></small>
                                                    <?php } ?>
                                                </td>
                                            </tr>
                                        <?php } ?>
                                    </tbody>
                                </table>
                            </div>
                        <?php } ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <?php } ?>
    <div class="uif-card uif-mb-3">
        <div class="uif-card-body uif-flex uif-flex-wrap uif-justify-between uif-gap-2 uif-items-center">
            <div>
                <div class="uif-text-muted uif-text-sm">Bulk actions apply to selected memberships.</div>
                <div class="uif-text-sm uif-text-muted">
                    Total: <?php echo (int)($pagination['total'] ?? 0); ?> memberships
                </div>
            </div>
            <form method="post" id="bulk-action-form" class="uif-flex uif-flex-wrap uif-gap-2">
                <input type="hidden" name="csrf_token" value="<?php echo $csrfToken; ?>">
                <input type="hidden" name="selected_memberships" id="selected-memberships-input">
                <select name="bulk_action" class="uif-input rad-form-select-sm" style="max-width:200px;">
                    <option value="">Bulk action</option>
                    <option value="activate">Activate</option>
                    <option value="suspend">Suspend</option>
                    <option value="set_role">Set role</option>
                </select>
                <select name="bulk_role_id" class="uif-input rad-form-select-sm uif-hidden" data-bulk-role>
                    <option value="">Role</option>
                    <?php foreach ($roles as $role) { ?>
                        <option value="<?php echo $role['id']; ?>" data-scope="<?php echo htmlspecialchars($role['s_scope']); ?>">
                            <?php echo htmlspecialchars($role['s_role_name']); ?>
                        </option>
                    <?php } ?>
                </select>
                <select name="bulk_scope_level" class="uif-input rad-form-select-sm uif-hidden" data-bulk-scope>
                    <option value="workspace">Workspace</option>
                    <option value="ms">Microservice</option>
                </select>
                <select name="bulk_ms_id" class="uif-input rad-form-select-sm uif-hidden" data-bulk-ms>
                    <option value="">Microservicelet</option>
                    <?php foreach ($microservices as $ms) { ?>
                        <option value="<?php echo $ms['id']; ?>" data-space-id="<?php echo (int)($ms['space_id'] ?? 0); ?>"><?php echo htmlspecialchars($ms['s_name']); ?></option>
                    <?php } ?>
                </select>
                <input type="datetime-local" name="bulk_effective_from" class="uif-input rad-form-control-sm uif-hidden" data-bulk-from>
                <input type="datetime-local" name="bulk_effective_to" class="uif-input rad-form-control-sm uif-hidden" data-bulk-to>
                <button type="submit" class="uif-btn uif-btn-sm uif-btn-outline-primary" data-bulk-submit disabled onclick="return confirm('Apply this bulk action to selected memberships?');">
                    Apply
                </button>
            </form>
        </div>
    </div>

    <div class="uif-card">
        <div class="uif-card-body uif-table-scroll">
            <table class="uif-table rad-table-sm rad-table-hover rad-align-middle rad-mb-0" id="membership-table">
                <thead>
                    <tr>
                        <th style="width:35px;"><input type="checkbox" id="bulk-select-all" aria-label="Select all displayed memberships"></th>
                        <th>Membership</th>
                        <th>Entity</th>
                        <th>Workspace</th>
                        <th>Role</th>
                        <th style="width: 320px;">Set Role</th>
                    </tr>
                </thead>
                <tbody>
                <?php foreach ($memberships as $membership) { ?>
                    <tr data-membership-id="<?php echo $membership['id']; ?>" data-entity-id="<?php echo (int)($membership['s_entity_id'] ?? 0); ?>" data-space-id="<?php echo (int)($membership['space_id'] ?? 0); ?>">
                        <td><input type="checkbox" class="bulk-select" aria-label="Select membership <?php echo (int)$membership['id']; ?>" value="<?php echo $membership['id']; ?>"></td>
                        <td>
                            <div class="uif-flex uif-justify-between uif-items-start">
                                <div>
                                    <strong>#<?php echo $membership['id']; ?></strong><br>
                                    <small class="uif-text-muted">Entity membership</small><br>
                                    <span class="uif-badge rad-bg-<?php echo (string)$membership['livestatus'] === '1' ? 'success' : 'secondary'; ?>">
                                        <?php
                                            $status = (string)($membership['livestatus'] ?? '');
                                            echo $status === '1' ? 'Active' : ($status === '2' ? 'Archived' : ($status === '3' ? 'Suspended' : 'Inactive'));
                                        ?>
                                    </span>
                                    <?php if (!empty($membership['createstamp'])) { ?>
                                        <div class="uif-text-sm uif-text-muted">Created: <?php echo htmlspecialchars($membership['createstamp']); ?></div>
                                    <?php } ?>
                                    <?php if (!empty($membership['updatestamp'])) { ?>
                                        <div class="uif-text-sm uif-text-muted">Updated: <?php echo htmlspecialchars($membership['updatestamp']); ?></div>
                                    <?php } ?>
                                </div>
                                <form method="post" class="rad-ms-2 uif-flex uif-gap-1">
                                    <input type="hidden" name="csrf_token" value="<?php echo $csrfToken; ?>">
                                    <input type="hidden" name="membership_id" value="<?php echo $membership['id']; ?>">
                                    <button type="submit" name="simulate_membership" value="1" class="uif-btn uif-btn-sm uif-btn-outline-neutral" title="Simulate effective access" <?php echo !$canManageSimulation ? 'disabled' : ''; ?>>
                                        <span data-uif-icon="trend-up" aria-hidden="true"></span>
                                    </button>
                                    <?php if ($simulation && (int)$simulation['membership']['id'] === (int)$membership['id']) { ?>
                                        <button type="submit" name="export_simulation" value="1" class="uif-btn uif-btn-sm uif-btn-outline-primary" title="Export simulation CSV" <?php echo !$canManageSimulation ? 'disabled' : ''; ?>>
                                            <span data-uif-icon="download" aria-hidden="true"></span>
                                        </button>
                                    <?php } ?>
                                </form>
                            </div>
                        </td>
                        <td>
                            <div class="rad-fw-semibold">
                                <?php if (!empty($membership['entity_uid'])) { ?>
                                    <a href="<?php echo $this->runData['route']['rad_admin_url']; ?>/user/viewone/<?php echo htmlspecialchars($membership['entity_uid']); ?>">
                                        <?php echo htmlspecialchars($membership['principal_display']); ?>
                                    </a>
                                <?php } else { ?>
                                    <?php echo htmlspecialchars($membership['principal_display']); ?>
                                <?php } ?>
                            </div>
                            <div class="uif-text-muted uif-text-sm"><?php echo htmlspecialchars($membership['principal_label']); ?></div>
                        </td>
                        <td>
                            <?php if (!empty($membership['space_uid'])) { ?>
                                <a href="<?php echo $this->runData['route']['rad_admin_url']; ?>/space/viewone/<?php echo htmlspecialchars($membership['space_uid']); ?>">
                                    <?php echo htmlspecialchars($membership['space_name'] ?? '—'); ?>
                                </a><br>
                            <?php } else { ?>
                                <?php echo htmlspecialchars($membership['space_name'] ?? '—'); ?><br>
                            <?php } ?>
                            <small class="uif-text-muted">ID: <?php echo (int)$membership['space_id']; ?></small>
                        </td>
                        <td>
                            <?php
                            $roleId = (int)($membership['s_role_id'] ?? 0);
                            $roleName = $membership['s_role_name'] ?? ($roleId ? ('Role #' . $roleId) : null);
                            $scopeLevel = $membership['s_scope_level'] ?? 'workspace';
                            $scope = $membership['s_scope'] ?? 'workspace';
                            $msId = $membership['s_ms_id'] ?? null;
                            $msName = $membership['ms_name'] ?? null;
                            $isSaas = in_array($scope, ['workspace', 'ms'], true);
                            $isInactive = (string)($membership['livestatus'] ?? '') !== '1';
                            ?>
                            <?php if ($roleId <= 0) { ?>
                                <span class="uif-badge rad-bg-warning rad-text-dark">None</span>
                            <?php } else { ?>
                                <div class="uif-flex uif-justify-between uif-items-start uif-gap-2">
                                    <div>
                                        <span class="rad-fw-semibold"><?php echo htmlspecialchars($roleName); ?></span>
                                        <small class="uif-text-muted">
                                            · <?php echo htmlspecialchars($scopeLevel); ?>
                                            <?php if ($scopeLevel === 'ms' && !empty($msId)) { ?>
                                                (<?php echo htmlspecialchars($msName ?: ('MS #' . $msId)); ?>)
                                            <?php } ?>
                                            <?php if ($isSaas) { ?> · <span class="uif-badge rad-bg-info rad-text-dark">SaaS</span><?php } else { ?> · <span class="uif-badge uif-bg-surface rad-text-dark">Non-SaaS</span><?php } ?>
                                        </small>
                                        <?php if (!empty($membership['s_effective_from']) || !empty($membership['s_effective_to'])) { ?>
                                            <div class="uif-text-sm uif-text-muted">
                                                Effective:
                                                <?php echo !empty($membership['s_effective_from']) ? htmlspecialchars($membership['s_effective_from']) : 'Now'; ?>
                                                → <?php echo !empty($membership['s_effective_to']) ? htmlspecialchars($membership['s_effective_to']) : 'No end'; ?>
                                            </div>
                                        <?php } ?>
                                        <?php if ($scopeLevel === 'ms' && empty($msId)) { ?>
                                            <div class="uif-text-sm uif-text-danger">MS role missing microservicelet</div>
                                        <?php } ?>
                                        <?php if ($isInactive) { ?>
                                            <div class="uif-text-sm uif-text-warning">Inactive membership with role</div>
                                        <?php } ?>
                                    </div>
                                    <form method="post" class="rad-mb-0">
                                        <input type="hidden" name="csrf_token" value="<?php echo $csrfToken; ?>">
                                        <input type="hidden" name="membership_id" value="<?php echo (int)$membership['id']; ?>">
                                        <button type="submit" name="remove_membership_role" value="1" class="uif-btn uif-btn-sm uif-btn-outline-danger" onclick="return confirm('Remove this role assignment?');">
                                            <span data-uif-icon="close" aria-hidden="true"></span>
                                        </button>
                                    </form>
                                </div>
                            <?php } ?>
                        </td>
                        <td>
                            <form method="post" class="uif-form-grid-12 rad-grid rad-gx-2 rad-gy-1">
                                <input type="hidden" name="csrf_token" value="<?php echo $csrfToken; ?>">
                                <input type="hidden" name="membership_id" value="<?php echo $membership['id']; ?>">
                                <div class="uif-col-12">
                                    <select name="role_id" class="uif-input rad-form-select-sm role-selector" data-scope-target="scope-<?php echo $membership['id']; ?>" required <?php echo $isInactive ? 'disabled' : ''; ?>>
                                        <option value="">Select role</option>
                                        <?php foreach ($roles as $role) { ?>
                                            <option value="<?php echo $role['id']; ?>" data-scope="<?php echo htmlspecialchars($role['s_scope']); ?>" <?php echo (int)$role['id'] === $roleId ? 'selected' : ''; ?>>
                                                <?php echo htmlspecialchars($role['s_role_name']); ?>
                                            </option>
                                        <?php } ?>
                                    </select>
                                </div>
                                <div class="uif-col-6">
                                    <select name="scope_level" class="uif-input rad-form-select-sm scope-selector" id="scope-<?php echo $membership['id']; ?>" data-target="ms-<?php echo $membership['id']; ?>" <?php echo $isInactive ? 'disabled' : ''; ?>>
                                        <option value="workspace" <?php echo $scopeLevel === 'workspace' ? 'selected' : ''; ?>>Workspace</option>
                                        <option value="ms" <?php echo $scopeLevel === 'ms' ? 'selected' : ''; ?>>Microservice</option>
                                    </select>
                                </div>
                                <div class="uif-col-6">
                                    <select name="s_ms_id" class="uif-input rad-form-select-sm <?php echo $scopeLevel === 'ms' ? '' : 'uif-hidden'; ?> ms-selector" id="ms-<?php echo $membership['id']; ?>" data-space-id="<?php echo (int)$membership['space_id']; ?>" <?php echo $isInactive ? 'disabled' : ''; ?>>
                                        <option value="">Microservicelet</option>
                                        <?php foreach ($microservices as $ms) { ?>
                                            <option value="<?php echo $ms['id']; ?>" data-space-id="<?php echo (int)($ms['space_id'] ?? 0); ?>" <?php echo (int)$msId === (int)$ms['id'] ? 'selected' : ''; ?>>
                                                <?php echo htmlspecialchars($ms['s_name']); ?>
                                            </option>
                                        <?php } ?>
                                    </select>
                                </div>
                                <div class="uif-col-6">
                                    <label class="uif-label uif-text-sm" for="s_effective_from-<?php echo (int)$membership['id']; ?>">Effective from</label>
                                    <input id="s_effective_from-<?php echo (int)$membership['id']; ?>" type="datetime-local" name="s_effective_from" class="uif-input rad-form-control-sm" value="<?php echo !empty($membership['s_effective_from']) ? htmlspecialchars(\Core\Sys\TimeHelper::formatUtc($membership['s_effective_from'], $timezone, 'Y-m-d\\TH:i')) : ''; ?>" <?php echo $isInactive ? 'disabled' : ''; ?>>
                                </div>
                                <div class="uif-col-6">
                                    <label class="uif-label uif-text-sm" for="s_effective_to-<?php echo (int)$membership['id']; ?>">Effective to</label>
                                    <input id="s_effective_to-<?php echo (int)$membership['id']; ?>" type="datetime-local" name="s_effective_to" class="uif-input rad-form-control-sm" value="<?php echo !empty($membership['s_effective_to']) ? htmlspecialchars(\Core\Sys\TimeHelper::formatUtc($membership['s_effective_to'], $timezone, 'Y-m-d\\TH:i')) : ''; ?>" <?php echo $isInactive ? 'disabled' : ''; ?>>
                                </div>
                                <div class="uif-col-12">
                                    <button type="submit" name="assign_membership_role" value="1" class="uif-btn uif-btn-sm rad-btn-primary uif-w-full" <?php echo $isInactive ? 'disabled' : ''; ?>>
                                        <span class="rad-me-1" data-uif-icon="plus-circle" aria-hidden="true"></span>Set Role
                                    </button>
                                    <?php if ($isInactive) { ?>
                                        <div class="rad-field-help uif-text-warning">Activate membership to assign a role.</div>
                                    <?php } ?>
                                </div>
                            </form>
                        </td>
                    </tr>
                <?php } ?>
                </tbody>
            </table>
        </div>
    </div>

    <?php
    $jsPath = $this->runData['config']['dir']['admin'] . '/ui/membership-view.js.php';
    if (file_exists($jsPath)) {
        include $jsPath;
    }
    ?>
<?php } ?>

<?php
$pages = (int)($pagination['pages'] ?? 1);
$page = (int)($pagination['page'] ?? 1);
if ($pages > 1) {
    $query = $this->runData['request']->get;
    $baseUrl = $this->runData['route']['rad_admin_url'] . '/membership/view';
    $prevPage = max(1, $page - 1);
    $nextPage = min($pages, $page + 1);
    $query['page'] = $prevPage;
    $prevUrl = $baseUrl . '?' . http_build_query($query);
    $query['page'] = $nextPage;
    $nextUrl = $baseUrl . '?' . http_build_query($query);
?>
    <div class="uif-flex rad-justify-content-end uif-items-center uif-gap-2 uif-mt-3">
        <span class="uif-text-muted uif-text-sm">Page <?php echo $page; ?> of <?php echo $pages; ?></span>
        <div class="rad-btn-group">
            <a class="uif-btn uif-btn-outline-neutral uif-btn-sm <?php echo $page <= 1 ? 'disabled' : ''; ?>" href="<?php echo htmlspecialchars($prevUrl); ?>">Prev</a>
            <a class="uif-btn uif-btn-outline-neutral uif-btn-sm <?php echo $page >= $pages ? 'disabled' : ''; ?>" href="<?php echo htmlspecialchars($nextUrl); ?>">Next</a>
        </div>
    </div>
<?php } ?>

<dialog class="rad-dialog invite-members-modal" id="inviteModal" aria-labelledby="inviteModalLabel">
    <div class="rad-dialog-panel rad-dialog-lg rad-dialog-center">
        <div class="rad-dialog-content">
            <form method="post">
                <input type="hidden" name="csrf_token" value="<?php echo $csrfToken; ?>">
                <div class="rad-dialog-header">
                    <h5 class="rad-dialog-title" id="inviteModalLabel">Invite Membership</h5>
                    <button type="button" class="rad-close" data-rad-close aria-label="Close"><span data-uif-icon="close" aria-hidden="true"></span></button>
                </div>
                <div class="uif-modal-body">
                    <div class="uif-form-grid-12 rad-grid rad-g-3">
                        <div class="rad-col-md-6">
                            <label for="membership-view-invite_space_id" class="uif-label">Workspace</label>
                            <select id="membership-view-invite_space_id" name="invite_space_id" class="uif-input" required>
                                <option value="">Select workspace</option>
                                <?php foreach ($spaces as $space) { ?>
                                    <option value="<?php echo $space['id']; ?>"><?php echo htmlspecialchars($space['s_name']); ?></option>
                                <?php } ?>
                            </select>
                        </div>
                        <div class="rad-col-md-6 rad-position-relative" id="invite-entity-picker" data-search-endpoint="<?php echo $this->runData['route']['rad_admin_url']; ?>/membership/searchEntities">
                            <label class="uif-label">User (ID, email, or UID)</label>
                            <input type="hidden" name="invite_entity_id" value="">
                            <input type="text" name="invite_entity" class="uif-input" placeholder="Search by name, email, UID" autocomplete="off" required>
                            <div class="rad-list-group rad-position-absolute uif-w-full uif-shadow-sm uif-hidden" data-invite-entity-results style="max-height:220px; overflow:auto; z-index:1020;"></div>
                            <div class="rad-field-help uif-text-danger uif-hidden" id="invite-existing-warning">Membership already exists for this user.</div>
                        </div>
                        <div class="uif-col-12">
                            <div class="rad-form-check">
                                <input class="rad-form-check-input" type="checkbox" value="1" id="invite_create_user" name="invite_create_user">
                                <label class="rad-form-check-label" for="invite_create_user">Create a new user instead</label>
                            </div>
                        </div>
                        <div class="rad-col-md-6 uif-hidden" id="invite-new-name">
                            <label for="membership-view-invite_new_name" class="uif-label">New user name</label>
                            <input id="membership-view-invite_new_name" type="text" name="invite_new_name" class="uif-input" placeholder="Full name">
                        </div>
                        <div class="rad-col-md-6 uif-hidden" id="invite-new-identity">
                            <label for="membership-view-invite_new_identity" class="uif-label">New user username / email</label>
                            <input id="membership-view-invite_new_identity" type="text" name="invite_new_identity" class="uif-input" placeholder="username or email">
                        </div>
                        <div class="rad-col-md-6 uif-hidden" id="invite-new-email">
                            <label for="membership-view-invite_new_email" class="uif-label">New user email (optional)</label>
                            <input id="membership-view-invite_new_email" type="email" name="invite_new_email" class="uif-input" placeholder="email@example.com">
                        </div>
                        <div class="rad-col-md-6 uif-hidden" id="invite-new-password">
                            <label for="membership-view-invite_new_password" class="uif-label">New user password</label>
                            <input id="membership-view-invite_new_password" type="text" name="invite_new_password" class="uif-input" placeholder="Minimum 8 characters">
                            <div class="rad-form-check uif-mt-2">
                                <input class="rad-form-check-input" type="checkbox" value="1" id="invite_new_autopass" name="invite_new_autopass">
                                <label class="rad-form-check-label" for="invite_new_autopass">Auto-generate password</label>
                            </div>
                        </div>
                        <div class="rad-col-md-6">
                            <label for="membership-view-invite_role_id" class="uif-label">Role (optional)</label>
                            <select id="membership-view-invite_role_id" name="invite_role_id" class="uif-input role-selector">
                                <option value="">No role yet</option>
                                <?php foreach ($roles as $role) { ?>
                                    <option value="<?php echo $role['id']; ?>" data-scope="<?php echo htmlspecialchars($role['s_scope']); ?>">
                                        <?php echo htmlspecialchars($role['s_role_name']); ?>
                                    </option>
                                <?php } ?>
                            </select>
                        </div>
                        <div class="rad-col-md-6">
                            <label for="membership-view-invite_scope_level" class="uif-label">Scope</label>
                            <select id="membership-view-invite_scope_level" name="invite_scope_level" class="uif-input scope-selector" data-target="invite-ms-id">
                                <option value="workspace">Workspace</option>
                                <option value="ms">Microservice</option>
                            </select>
                        </div>
                        <div class="rad-col-md-6 uif-hidden" id="invite-ms-wrapper">
                            <label for="invite-ms-id" class="uif-label">Microservicelet</label>
                            <select name="invite_ms_id" class="uif-input ms-selector" id="invite-ms-id">
                                <option value="">Microservicelet</option>
                                <?php foreach ($microservices as $ms) { ?>
                                    <option value="<?php echo $ms['id']; ?>" data-space-id="<?php echo (int)($ms['space_id'] ?? 0); ?>"><?php echo htmlspecialchars($ms['s_name']); ?></option>
                                <?php } ?>
                            </select>
                        </div>
                        <div class="rad-col-md-6">
                            <label for="membership-view-invite_effective_from" class="uif-label">Effective from</label>
                            <input id="membership-view-invite_effective_from" type="datetime-local" name="invite_effective_from" class="uif-input">
                        </div>
                        <div class="rad-col-md-6">
                            <label for="membership-view-invite_effective_to" class="uif-label">Effective to</label>
                            <input id="membership-view-invite_effective_to" type="datetime-local" name="invite_effective_to" class="uif-input">
                        </div>
                        <div class="uif-col-12">
                            <label for="membership-view-invite_notes" class="uif-label">Notes</label>
                            <textarea id="membership-view-invite_notes" name="invite_notes" class="uif-input" rows="2" placeholder="Optional notes for admins (not stored yet)." disabled></textarea>
                        </div>
                    </div>
                </div>
                <div class="rad-dialog-footer">
                    <button type="button" class="uif-btn uif-btn-outline-neutral" data-rad-close>Cancel</button>
                    <button type="submit" name="invite_membership" value="1" class="uif-btn rad-btn-primary">Create Membership</button>
                </div>
            </form>
        </div>
    </div>
</dialog>
