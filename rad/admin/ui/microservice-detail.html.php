<?php
$ms = $this->runData['data']['ms'];
$stats = $this->runData['data']['stats'];
$defaultRoute = $this->runData['data']['default_route'] ?? null;
$recentRoutes = $this->runData['data']['recent_routes'] ?? [];
$recentControllers = $this->runData['data']['recent_controllers'] ?? [];
$hasBindings = $this->runData['data']['has_bindings'] ?? false;
$branchCounts = $this->runData['data']['branch_counts'] ?? ['beta_routes' => 0];
$branchCanManage = !empty($this->runData['data']['branch_can_manage']);
$branchCanMerge = !empty($this->runData['data']['branch_can_merge']);
$testHooks = $this->runData['data']['test_hooks'] ?? [];
$bindingRoleGroups = $this->runData['data']['permission_binding_role_groups'] ?? ['platform' => [], 'workspace' => []];
$platformBindingRoles = $bindingRoleGroups['platform'] ?? [];
$workspaceBindingRoles = $bindingRoleGroups['workspace'] ?? [];
$filesystemAudit = $this->runData['data']['filesystem_audit'] ?? [
    'directory' => '',
    'directory_exists' => false,
    'expected_route_pattern' => '',
    'registered_class_files' => [],
    'unregistered_class_files' => [],
    'cleanup_candidates' => [],
];
$unregisteredClassFiles = $filesystemAudit['unregistered_class_files'] ?? [];
$cleanupCandidates = $filesystemAudit['cleanup_candidates'] ?? [];
$canRegisterClassFiles = !empty($this->runData['data']['can_register_class_files']);
$canCleanupFiles = !empty($this->runData['data']['can_cleanup_files']);
$ipRule = $this->runData['data']['ip_access_rule'] ?? ['enabled' => false, 'ips' => [], 'raw' => ''];
?>

<div class="uif-flex uif-flex-wrap uif-justify-between uif-items-center uif-gap-2 uif-mb-3">
    <a href="<?php echo $this->runData['route']['backlink']; ?>" class="uif-btn uif-btn-outline-neutral">
        <span data-uif-icon="arrow-left" aria-hidden="true"></span> Back to Microservicelets
    </a>
    <div class="uif-flex uif-flex-wrap uif-gap-2">
        <a href="<?php echo $this->runData['route']['rad_admin_url'] . '/route/view/' . $ms['uid']; ?>" class="uif-btn uif-btn-outline-neutral">
            <span data-uif-icon="org-chart" aria-hidden="true"></span> View Routes
        </a>
        <a href="<?php echo $this->runData['route']['rad_admin_url'] . '/microservice/ipaccess/' . $ms['uid']; ?>" class="uif-btn uif-btn-outline-neutral">
            <span data-uif-icon="shield-lock" aria-hidden="true"></span> IP Restriction
        </a>
        <a href="<?php echo $this->runData['route']['rad_admin_url'] . '/microservice/sniff/' . $ms['uid']; ?>" class="uif-btn uif-btn-outline-neutral">
            <span data-uif-icon="clipboard-list" aria-hidden="true"></span> Meta Sniff
        </a>
        <a href="<?php echo $this->runData['route']['rad_admin_url'] . '/microservice/edit/' . $ms['uid']; ?>" class="uif-btn uif-btn-outline-primary">
            <span data-uif-icon="edit" aria-hidden="true"></span> Edit
        </a>
        <div class="rad-menu" data-uif="dropdown">
            <button class="uif-btn uif-btn-outline-neutral rad-menu-trigger" type="button" id="msActionsMenu" data-uif-role="trigger" aria-expanded="false">
                <span data-uif-icon="more-vertical" aria-hidden="true"></span> More actions
            </button>
            <ul class="uif-menu-surface rad-menu-end" data-uif-role="panel" hidden aria-labelledby="msActionsMenu">
                <li><h6 class="uif-menu-label">Manage</h6></li>
                <li>
                    <a class="uif-menu-item" data-uif-role="item" href="<?php echo $this->runData['route']['rad_admin_url'] . '/controller/view/' . $ms['uid']; ?>">
                        <span class="rad-me-2" data-uif-icon="columns" aria-hidden="true"></span> View Business Classes
                    </a>
                </li>
                <li>
                    <a class="uif-menu-item" data-uif-role="item" href="<?php echo $this->runData['route']['rad_admin_url'] . '/permissionbindings/view?object_type=ms&object_id=' . $ms['id']; ?>">
                        <span class="rad-me-2" data-uif-icon="key" aria-hidden="true"></span> Permission Bindings
                    </a>
                </li>
                <li>
                    <a class="uif-menu-item" data-uif-role="item" href="<?php echo $this->runData['route']['rad_admin_url'] . '/microservice/export/' . $ms['uid']; ?>">
                        <span class="rad-me-2" data-uif-icon="upload" aria-hidden="true"></span> Export
                    </a>
                </li>
                <?php if ((int)($this->runData['entity']['id'] ?? 0) === 1) { ?>
                    <li><hr class="uif-menu-separator"></li>
                    <li><h6 class="uif-menu-label">Maintenance</h6></li>
                    <li>
                        <button type="button" class="uif-menu-item" data-rad-open data-rad-target="#overwriteBindingsModal">
                            <span class="rad-me-2" data-uif-icon="shield-check" aria-hidden="true"></span> Overwrite Route Permission Bindings
                        </button>
                    </li>
                    <li><hr class="uif-menu-separator"></li>
                    <li><h6 class="uif-menu-label">State</h6></li>
                    <?php if ($ms['livestatus'] == '1') { ?>
                        <li>
                            <a class="uif-menu-item uif-text-danger" data-uif-role="item" href="<?php echo $this->runData['route']['rad_admin_url'] . '/microservice/archive/' . $ms['uid']; ?>">
                                <span class="rad-me-2" data-uif-icon="archive" aria-hidden="true"></span> Archive
                            </a>
                        </li>
                    <?php } else { ?>
                        <li>
                            <a class="uif-menu-item uif-text-success" data-uif-role="item" href="<?php echo $this->runData['route']['rad_admin_url'] . '/microservice/activate/' . $ms['uid']; ?>">
                                <span class="rad-me-2" data-uif-icon="check-circle" aria-hidden="true"></span> Activate
                            </a>
                        </li>
                    <?php } ?>
                <?php } ?>
            </ul>
        </div>
    </div>
</div>

<?php if ((int)($this->runData['entity']['id'] ?? 0) === 1) { ?>
<dialog class="rad-dialog" id="overwriteBindingsModal" aria-labelledby="overwriteBindingsLabel">
    <div class="rad-dialog-panel rad-dialog-lg rad-dialog-center">
        <div class="rad-dialog-content">
            <form method="post" action="<?php echo $this->runData['route']['rad_admin_url'] . '/microservice/overwritebindings/' . $ms['uid']; ?>">
                <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($this->runData['request']->csrf_token ?? '', ENT_QUOTES); ?>">
                <div class="rad-dialog-header">
                    <h5 class="rad-dialog-title" id="overwriteBindingsLabel">Overwrite Route Permission Bindings</h5>
                    <button type="button" class="rad-close" data-rad-close aria-label="Close"><span data-uif-icon="close" aria-hidden="true"></span></button>
                </div>
                <div class="uif-modal-body">
                    <p class="uif-mb-2">
                        This will remove existing <strong>route</strong> bindings for all routes in
                        <strong><?php echo htmlspecialchars($ms['s_name']); ?></strong> and replace them
                        with the <strong>microservicelet</strong> bindings.
                    </p>
                    <div class="uif-alert uif-alert-warning rad-mb-0">
                        <div class="rad-fw-semibold uif-mb-1">Warning</div>
                        <div class="uif-text-sm uif-text-muted">This action cannot be undone. Routes with custom bindings will be overwritten.</div>
                    </div>
                </div>
                <div class="rad-dialog-footer">
                    <button type="button" class="uif-btn uif-btn-outline-neutral" data-rad-close>Cancel</button>
                    <button type="submit" class="uif-btn uif-btn-warning">Overwrite Bindings</button>
                </div>
            </form>
        </div>
    </div>
</dialog>
<?php } ?>

<div class="uif-card uif-mt-3">
    <div class="uif-card-body">
        <h5 class="uif-card-title rad-mb-0">Test Plans</h5>
        <?php
            $this->runData['data']['test_hooks'] = $testHooks;
            $this->runData['data']['test_hook_scope'] = 'microservice';
            $this->runData['data']['test_hook_ref'] = $ms['id'];
            include $this->runData['config']['dir']['admin'].'/ui/partials/test-hooks.html.php';
        ?>
    </div>
</div>
<div class="uif-card uif-mb-4">
    <div class="uif-card-body">
        <div class="uif-flex uif-justify-between uif-items-center uif-flex-wrap uif-gap-3">
            <div>
                <h2 class="rad-h4 uif-mb-1"><?php echo htmlspecialchars($ms['s_name']); ?></h2>
                <p class="uif-text-muted uif-mb-2"><?php echo $ms['s_description'] ? htmlspecialchars($ms['s_description']) : 'No description provided.'; ?></p>
                <div class="uif-flex uif-flex-wrap uif-gap-2">
                    <span class="uif-badge <?php echo $ms['livestatus'] == '1' ? 'rad-bg-success' : 'rad-bg-secondary'; ?>">
                        <?php echo $ms['livestatus'] == '1' ? 'Active' : ($ms['livestatus'] == '2' ? 'Archived' : 'Inactive'); ?>
                    </span>
                    <span class="uif-badge rad-bg-info rad-text-dark"><?php echo htmlspecialchars($ms['s_type']); ?></span>
                    <?php $accessScope = (strtolower($ms['s_scope'] ?? '') === 'global') ? 'public' : 'private'; ?>
                    <span class="uif-badge rad-bg-<?php echo $accessScope === 'private' ? 'primary' : 'secondary'; ?>">
                        <?php echo ucfirst($accessScope); ?> scope
                    </span>
                    <?php
                        $scope = $ms['s_scope'] ?? 'platform';
                        $isSaas = ($scope === 'workspace');
                    ?>
                    <span class="uif-badge rad-bg-<?php echo $isSaas ? 'success' : 'warning rad-text-dark'; ?>">
                        <?php echo $isSaas ? 'SaaS (' . htmlspecialchars($scope) . ')' : 'Non-SaaS (' . htmlspecialchars($scope) . ')'; ?>
                    </span>
                    <?php if ($hasBindings) { ?>
                        <span class="uif-badge rad-bg-info rad-text-dark">Permission bindings active</span>
                    <?php } else { ?>
                        <span class="uif-badge rad-bg-warning rad-text-dark">Legacy roles in use</span>
                    <?php } ?>
                </div>
            </div>
            <div class="uif-text-right">
                <div class="uif-text-sm uif-text-muted">ID</div>
                <span class="rad-fw-semibold"><?php echo (int)$ms['id']; ?></span>
                <div class="uif-mt-2 uif-text-sm uif-text-muted">UID</div>
                <code><?php echo htmlspecialchars($ms['uid']); ?></code>
                <div class="uif-mt-2 uif-text-sm uif-text-muted">Template</div>
                <span class="uif-badge uif-bg-surface rad-text-dark"><?php echo htmlspecialchars($ms['s_tpl_name']); ?></span>
            </div>
        </div>
    </div>
</div>

<div class="uif-card uif-mb-4">
    <div class="uif-card-body">
        <div class="uif-form-grid-12 rad-grid">
            <div class="rad-col-md-4">
                <div class="uif-text-muted rad-text-uppercase uif-text-sm uif-mb-1">Access Scope</div>
                <div class="rad-fw-semibold">
                    <?php echo ucfirst($accessScope); ?>
                </div>
                <div class="uif-text-sm uif-text-muted">Determines public vs private exposure.</div>
            </div>
            <div class="rad-col-md-4">
                <div class="uif-text-muted rad-text-uppercase uif-text-sm uif-mb-1">Scope</div>
                <div class="rad-fw-semibold"><?php echo htmlspecialchars($scope); ?></div>
                <div class="uif-text-sm uif-text-muted">Platform = non-SaaS; Workspace/App/Member Org = SaaS; Global = public.</div>
            </div>
            <div class="rad-col-md-4">
                <div class="uif-text-muted rad-text-uppercase uif-text-sm uif-mb-1">Permission Bindings</div>
                <div class="rad-fw-semibold">
                    <?php if ($hasBindings) { ?>
                        <span class="uif-badge rad-bg-success">Active</span>
                    <?php } else { ?>
                        <span class="uif-badge rad-bg-warning rad-text-dark">None</span>
                    <?php } ?>
                </div>
                <?php if ($scope === 'global') { ?>
                    <div class="uif-text-sm uif-text-muted">Global scope; bindings are not required.</div>
                <?php } else { ?>
                    <div class="uif-text-sm uif-text-muted">Manage via Permission Bindings.</div>
                <?php } ?>
            </div>
            <div class="rad-col-md-4 uif-mt-3">
                <div class="uif-text-muted rad-text-uppercase uif-text-sm uif-mb-1">Platform IP Restriction</div>
                <div class="rad-fw-semibold">
                    <?php if (strtoupper((string)($ms['s_type'] ?? '')) === 'DYN' && strtolower((string)($ms['s_scope'] ?? 'platform')) === 'platform' && !empty($ipRule['enabled'])) { ?>
                        <span class="uif-badge rad-bg-danger"><?php echo (int)count($ipRule['ips'] ?? []); ?> allowed IPs</span>
                    <?php } elseif (strtoupper((string)($ms['s_type'] ?? '')) === 'DYN' && strtolower((string)($ms['s_scope'] ?? 'platform')) === 'platform') { ?>
                        <span class="uif-badge rad-bg-secondary">Disabled</span>
                    <?php } else { ?>
                        <span class="uif-badge uif-bg-surface rad-text-dark uif-border">Not applicable</span>
                    <?php } ?>
                </div>
                <div class="uif-text-sm uif-text-muted">
                    <?php if (strtoupper((string)($ms['s_type'] ?? '')) === 'DYN' && strtolower((string)($ms['s_scope'] ?? 'platform')) === 'platform') { ?>
                        Managed from the Edit screen for this microservicelet.
                    <?php } else { ?>
                        Only platform-scoped DYN microservicelets support microservice-level IP restriction.
                    <?php } ?>
                </div>
            </div>
        </div>
    </div>
</div>

<?php if ($scope !== 'global') { ?>
<div class="uif-card uif-mb-4">
    <div class="rad-card-header uif-flex uif-justify-between uif-items-center">
        <strong>Permission Bindings</strong>
        <div class="uif-flex uif-items-center uif-gap-2">
            <?php if ((int)($this->runData['entity']['id'] ?? 0) === 1) { ?>
                <button type="button" class="uif-btn uif-btn-sm uif-btn-outline-warning" data-rad-open data-rad-target="#overwriteBindingsModal">
                    <span data-uif-icon="repeat" aria-hidden="true"></span> Sync to Routes
                </button>
            <?php } ?>
            <a href="<?php echo $this->runData['route']['rad_admin_url'] . '/permissionbindings/view?object_type=ms&object_id=' . (int)$ms['id']; ?>" class="uif-btn uif-btn-sm uif-btn-outline-neutral">
                <span data-uif-icon="key" aria-hidden="true"></span> Manage
            </a>
        </div>
    </div>
    <div class="uif-card-body">
        <div class="uif-mb-3">
            <div class="uif-text-muted uif-text-sm uif-mb-1">Platform roles</div>
            <?php if (empty($platformBindingRoles)) { ?>
                <div class="uif-text-muted uif-text-sm">No platform roles are bound.</div>
            <?php } else { ?>
                <div class="uif-flex uif-flex-wrap uif-gap-2">
                    <?php foreach ($platformBindingRoles as $role) { ?>
                        <span class="uif-badge rad-bg-primary">
                            <?php echo htmlspecialchars($role['role_name']); ?> (ID: <?php echo (int)$role['role_id']; ?>)
                        </span>
                    <?php } ?>
                </div>
            <?php } ?>
        </div>

        <?php if (strtolower((string)$scope) === 'workspace') { ?>
            <div>
                <div class="uif-text-muted uif-text-sm uif-mb-1">Workspace roles</div>
                <?php if (empty($workspaceBindingRoles)) { ?>
                    <div class="uif-text-muted uif-text-sm">No workspace roles are bound.</div>
                <?php } else { ?>
                    <div class="uif-flex uif-flex-wrap uif-gap-2">
                        <?php foreach ($workspaceBindingRoles as $role) { ?>
                            <span class="uif-badge rad-bg-success">
                                <?php echo htmlspecialchars($role['role_name']); ?> (ID: <?php echo (int)$role['role_id']; ?>)
                            </span>
                        <?php } ?>
                    </div>
                <?php } ?>
            </div>
        <?php } ?>
    </div>
</div>
<?php } ?>

<div class="uif-form-grid-12 rad-grid rad-g-3 uif-mb-4">
    <div class="rad-col-md-4">
        <div class="uif-card rad-h-full">
            <div class="uif-card-body">
                <div class="uif-text-muted rad-text-uppercase uif-text-sm uif-mb-1">Routes</div>
                <div class="rad-display-6"><?php echo $stats['routes']; ?></div>
                <div class="uif-text-sm uif-text-muted">Registered under this Microservicelet</div>
            </div>
        </div>
    </div>
    <div class="rad-col-md-4">
        <div class="uif-card rad-h-full">
            <div class="uif-card-body">
                <div class="uif-text-muted rad-text-uppercase uif-text-sm uif-mb-1">Business Classes & Data Models</div>
                <div class="rad-display-6"><?php echo $stats['controllers']; ?></div>
                <div class="uif-text-sm uif-text-muted">Business classes and data models available</div>
            </div>
        </div>
    </div>
    <div class="rad-col-md-4">
        <div class="uif-card rad-h-full">
            <div class="uif-card-body">
                <div class="uif-text-muted rad-text-uppercase uif-text-sm uif-mb-1">Default Route</div>
                <?php if ($defaultRoute) { ?>
                    <div class="rad-h5 uif-mb-1">
                        <a href="<?php echo $this->runData['route']['rad_admin_url']; ?>/route/detail/<?php echo $defaultRoute['uid']; ?>">
                            <?php echo htmlspecialchars($defaultRoute['s_name']); ?>
                        </a>
                    </div>
                    <div class="uif-text-sm uif-text-muted">ID: <?php echo (int)$defaultRoute['id']; ?> · UID: <?php echo htmlspecialchars($defaultRoute['uid']); ?></div>
                    <p class="uif-text-sm rad-mb-0 uif-text-muted"><?php echo $defaultRoute['s_description'] ? htmlspecialchars($defaultRoute['s_description']) : 'No description.'; ?></p>
                <?php } else { ?>
                    <p class="rad-mb-0">No default route configured.</p>
                    <span class="uif-badge rad-bg-warning rad-text-dark uif-mt-2">Missing default route</span>
                <?php } ?>
            </div>
        </div>
    </div>
</div>

<div class="uif-form-grid-12 rad-grid rad-g-4 uif-mb-4">
    <div class="rad-col-lg-6">
        <div class="uif-card rad-h-full">
            <div class="rad-card-header uif-bg-elevated uif-flex uif-justify-between uif-items-center">
                <div>
                    <h3 class="rad-h6 rad-mb-0">Unregistered Business Class Files</h3>
                    <p class="uif-text-muted uif-text-sm rad-mb-0">Any <code>*.cls.php</code> file in this microservicelet folder that is not registered in Business Classes.</p>
                </div>
                <span class="uif-badge uif-bg-surface rad-text-dark uif-border"><?php echo count($unregisteredClassFiles); ?> file(s)</span>
            </div>
            <div class="uif-card-body">
                <div class="uif-text-sm uif-text-muted uif-mb-3">
                    Folder: <code><?php echo htmlspecialchars($filesystemAudit['directory'] ?? ''); ?></code>
                </div>
                <?php if (!$filesystemAudit['directory_exists']) { ?>
                    <p class="rad-mb-0 uif-text-muted">The microservicelet folder does not exist yet.</p>
                <?php } elseif (!empty($unregisteredClassFiles)) { ?>
                    <?php if ($canRegisterClassFiles) { ?>
                        <form method="post" action="<?php echo $this->runData['route']['rad_admin_url'] . '/microservice/registerclassfiles/' . $ms['uid']; ?>" class="uif-mb-3">
                            <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($this->runData['request']->csrf_token ?? '', ENT_QUOTES); ?>">
                            <?php foreach ($unregisteredClassFiles as $candidate) { ?>
                                <input type="hidden" name="class_files[]" value="<?php echo htmlspecialchars($candidate['file'], ENT_QUOTES); ?>">
                                <input type="hidden" name="controller_name_map[<?php echo htmlspecialchars($candidate['file'], ENT_QUOTES); ?>]" value="<?php echo htmlspecialchars($candidate['controller_name'] ?? '', ENT_QUOTES); ?>">
                                <input type="hidden" name="class_name_map[<?php echo htmlspecialchars($candidate['file'], ENT_QUOTES); ?>]" value="<?php echo htmlspecialchars($candidate['source_name'] ?? '', ENT_QUOTES); ?>">
                                <input type="hidden" name="source_file_map[<?php echo htmlspecialchars($candidate['file'], ENT_QUOTES); ?>]" value="<?php echo htmlspecialchars($candidate['file'] ?? '', ENT_QUOTES); ?>">
                            <?php } ?>
                            <button type="submit" class="uif-btn uif-btn-sm uif-btn-outline-primary">
                                <span data-uif-icon="plus-circle" aria-hidden="true"></span> Add All as Business Classes
                            </button>
                        </form>
                    <?php } ?>
                    <ul class="rad-list-group rad-list-group-flush">
                        <?php foreach ($unregisteredClassFiles as $candidate) { ?>
                            <li class="rad-list-group-item">
                                <div class="uif-flex uif-justify-between uif-items-start uif-gap-3 uif-flex-wrap">
                                    <div>
                                        <div class="rad-fw-semibold"><?php echo htmlspecialchars($candidate['file']); ?></div>
                                        <div class="uif-text-sm uif-text-muted">Suggested internal key: <?php echo htmlspecialchars($candidate['controller_name']); ?></div>
                                        <?php if (!empty($candidate['declared_class_name'])) { ?>
                                            <div class="uif-text-sm uif-text-muted">Detected class name: <?php echo htmlspecialchars($candidate['declared_class_name']); ?></div>
                                        <?php } ?>
                                        <?php if (empty($candidate['is_registerable'])) { ?>
                                            <div class="uif-text-sm uif-text-warning">Filename does not currently match business class naming rules.</div>
                                        <?php } ?>
                                    </div>
                                    <?php if (!$canRegisterClassFiles) { ?>
                                        <span class="uif-badge uif-bg-surface rad-text-dark uif-border">Read only</span>
                                    <?php } ?>
                                </div>
                                <?php if ($canRegisterClassFiles) { ?>
                                    <form method="post" action="<?php echo $this->runData['route']['rad_admin_url'] . '/microservice/registerclassfiles/' . $ms['uid']; ?>" class="uif-mt-3">
                                        <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($this->runData['request']->csrf_token ?? '', ENT_QUOTES); ?>">
                                        <input type="hidden" name="class_file" value="<?php echo htmlspecialchars($candidate['file'], ENT_QUOTES); ?>">
                                        <div class="uif-form-grid-12 rad-grid rad-g-3 uif-items-end">
                                            <div class="rad-col-md-4">
                                                <label for="microservice-detail-controller_name_map-php-echo-htmlspecialchars-candidate-file-ENT_QUOTES" class="uif-label uif-text-sm uif-text-muted">Internal Key</label>
                                                <input id="microservice-detail-controller_name_map-php-echo-htmlspecialchars-candidate-file-ENT_QUOTES" type="text" class="uif-input rad-form-control-sm" name="controller_name_map[<?php echo htmlspecialchars($candidate['file'], ENT_QUOTES); ?>]" value="<?php echo htmlspecialchars($candidate['controller_name'] ?? ''); ?>">
                                            </div>
                                            <div class="rad-col-md-4">
                                                <label for="microservice-detail-class_name_map-php-echo-htmlspecialchars-candidate-file-ENT_QUOTES" class="uif-label uif-text-sm uif-text-muted">Class Name</label>
                                                <input id="microservice-detail-class_name_map-php-echo-htmlspecialchars-candidate-file-ENT_QUOTES" type="text" class="uif-input rad-form-control-sm" name="class_name_map[<?php echo htmlspecialchars($candidate['file'], ENT_QUOTES); ?>]" value="<?php echo htmlspecialchars($candidate['source_name'] ?? ''); ?>">
                                            </div>
                                            <div class="rad-col-md-4">
                                                <label for="microservice-detail-source_file_map-php-echo-htmlspecialchars-candidate-file-ENT_QUOTES" class="uif-label uif-text-sm uif-text-muted">Source File</label>
                                                <input id="microservice-detail-source_file_map-php-echo-htmlspecialchars-candidate-file-ENT_QUOTES" type="text" class="uif-input rad-form-control-sm" name="source_file_map[<?php echo htmlspecialchars($candidate['file'], ENT_QUOTES); ?>]" value="<?php echo htmlspecialchars($candidate['file'] ?? ''); ?>">
                                            </div>
                                        </div>
                                        <div class="uif-flex uif-justify-between uif-items-center uif-mt-2 uif-flex-wrap uif-gap-2">
                                            <div class="uif-text-sm uif-text-muted">Tip: adjust the internal key when a Data Model already owns the suggested key.</div>
                                            <button type="submit" class="uif-btn uif-btn-sm uif-btn-outline-primary">
                                                Save as Business Class
                                            </button>
                                        </div>
                                    </form>
                                <?php } ?>
                            </li>
                        <?php } ?>
                    </ul>
                <?php } else { ?>
                    <p class="rad-mb-0 uif-text-muted">No unregistered class files found.</p>
                <?php } ?>
            </div>
        </div>
    </div>
    <div class="rad-col-lg-6">
        <div class="uif-card rad-h-full">
            <div class="rad-card-header uif-bg-elevated uif-flex uif-justify-between uif-items-center">
                <div>
                    <h3 class="rad-h6 rad-mb-0">Cleanup Candidates</h3>
                    <p class="uif-text-muted uif-text-sm rad-mb-0">Files that are neither registered business classes nor valid route files for the current microservicelet type.</p>
                </div>
                <span class="uif-badge uif-bg-surface rad-text-dark uif-border"><?php echo count($cleanupCandidates); ?> file(s)</span>
            </div>
            <div class="uif-card-body">
                <div class="uif-text-sm uif-text-muted uif-mb-2">
                    Expected route files: <code><?php echo htmlspecialchars($filesystemAudit['expected_route_pattern'] ?? ''); ?></code>
                </div>
                <div class="uif-text-sm uif-text-muted uif-mb-3">
                    Routes use <code>route.{route_name}.*.php</code>.
                </div>
                <?php if (!$filesystemAudit['directory_exists']) { ?>
                    <p class="rad-mb-0 uif-text-muted">The microservicelet folder does not exist yet.</p>
                <?php } elseif (!empty($cleanupCandidates)) { ?>
                    <?php if ($canCleanupFiles) { ?>
                        <form method="post" action="<?php echo $this->runData['route']['rad_admin_url'] . '/microservice/cleanupfiles/' . $ms['uid']; ?>" class="uif-mb-3">
                            <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($this->runData['request']->csrf_token ?? '', ENT_QUOTES); ?>">
                            <?php foreach ($cleanupCandidates as $candidate) { ?>
                                <input type="hidden" name="cleanup_files[]" value="<?php echo htmlspecialchars($candidate['file'], ENT_QUOTES); ?>">
                            <?php } ?>
                            <button type="submit" class="uif-btn uif-btn-sm uif-btn-outline-danger" onclick="return confirm('Delete all cleanup candidate files from this microservicelet folder?');">
                                <span data-uif-icon="trash" aria-hidden="true"></span> Delete All Cleanup Files
                            </button>
                        </form>
                    <?php } ?>
                    <ul class="rad-list-group rad-list-group-flush">
                        <?php foreach ($cleanupCandidates as $candidate) { ?>
                            <li class="rad-list-group-item uif-flex uif-justify-between uif-items-center uif-gap-3">
                                <div>
                                    <div class="rad-fw-semibold"><?php echo htmlspecialchars($candidate['file']); ?></div>
                                    <div class="uif-text-sm uif-text-muted"><?php echo htmlspecialchars($candidate['reason']); ?></div>
                                </div>
                                <?php if ($canCleanupFiles) { ?>
                                    <form method="post" action="<?php echo $this->runData['route']['rad_admin_url'] . '/microservice/cleanupfiles/' . $ms['uid']; ?>" onsubmit="return confirm('Delete <?php echo htmlspecialchars($candidate['file'], ENT_QUOTES); ?>?');">
                                        <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($this->runData['request']->csrf_token ?? '', ENT_QUOTES); ?>">
                                        <input type="hidden" name="cleanup_file" value="<?php echo htmlspecialchars($candidate['file'], ENT_QUOTES); ?>">
                                        <button type="submit" class="uif-btn uif-btn-sm uif-btn-outline-danger">
                                            Delete / Cleanup
                                        </button>
                                    </form>
                                <?php } else { ?>
                                    <span class="uif-badge uif-bg-surface rad-text-dark uif-border">Read only</span>
                                <?php } ?>
                            </li>
                        <?php } ?>
                    </ul>
                <?php } else { ?>
                    <p class="rad-mb-0 uif-text-muted">No cleanup candidates found.</p>
                <?php } ?>
            </div>
        </div>
    </div>
</div>

<div class="uif-card uif-mb-4">
    <div class="rad-card-header uif-bg-elevated uif-flex uif-justify-between uif-items-center">
        <div>
            <h3 class="rad-h6 rad-mb-0">Beta Branching</h3>
            <p class="uif-text-muted uif-text-sm rad-mb-0">Create, merge, or discard beta branches for routes in this microservicelet.</p>
        </div>
        <span class="uif-badge uif-bg-surface rad-text-dark uif-border"><?php echo (int)($branchCounts['beta_routes'] ?? 0); ?> beta route(s)</span>
    </div>
    <?php if ($branchCanManage) { ?>
        <div class="uif-card-body uif-flex uif-flex-wrap uif-gap-2">
            <a href="<?php echo $this->runData['route']['rad_admin_url'] . '/microservice/branchcreate/' . $ms['uid']; ?>" class="uif-btn uif-btn-outline-primary uif-btn-sm">
                <span data-uif-icon="branch" aria-hidden="true"></span> Initialize Beta for Routes
            </a>
            <?php if ($branchCanMerge) { ?>
                <a href="<?php echo $this->runData['route']['rad_admin_url'] . '/microservice/branchmerge/' . $ms['uid']; ?>" class="uif-btn uif-btn-success uif-btn-sm" onclick="return confirm('Merge beta code into live for all routes?');">
                    <span data-uif-icon="git-branch" aria-hidden="true"></span> Merge Beta to Live
                </a>
            <?php } ?>
            <a href="<?php echo $this->runData['route']['rad_admin_url'] . '/microservice/branchdiscard/' . $ms['uid']; ?>" class="uif-btn uif-btn-outline-danger uif-btn-sm" onclick="return confirm('Discard beta branches for all routes?');">
                <span data-uif-icon="trash" aria-hidden="true"></span> Discard Beta
            </a>
        </div>
    <?php } else { ?>
        <div class="uif-card-body">
            <p class="uif-text-muted rad-mb-0">Branch controls are available only to system administrators.</p>
        </div>
    <?php } ?>
</div>

<div class="uif-form-grid-12 rad-grid rad-g-4">
    <div class="rad-col-lg-6">
        <div class="uif-card rad-h-full">
            <div class="rad-card-header uif-flex uif-justify-between uif-items-center">
                <h5 class="uif-card-title rad-mb-0">Recent Routes</h5>
                <a href="<?php echo $this->runData['route']['rad_admin_url'] . '/route/view/' . $ms['uid']; ?>" class="uif-btn uif-btn-sm uif-btn-outline-neutral">
                    View all
                </a>
            </div>
            <div class="uif-card-body">
                <?php if (!empty($recentRoutes)) { ?>
                    <ul class="rad-list-group rad-list-group-flush">
                        <?php foreach ($recentRoutes as $route) { ?>
                            <li class="rad-list-group-item uif-flex uif-justify-between uif-items-center">
                                <div>
                                    <div class="rad-fw-semibold"><?php echo htmlspecialchars($route['s_name']); ?></div>
                                    <div class="uif-text-sm uif-text-muted">ID: <?php echo (int)$route['id']; ?> · UID: <?php echo htmlspecialchars($route['uid']); ?></div>
                                    <div class="uif-text-sm uif-text-muted"><?php echo $route['s_description'] ? htmlspecialchars($route['s_description']) : 'No description.'; ?></div>
                                </div>
                                <div class="rad-btn-group rad-btn-group-sm" role="group">
                                    <a href="<?php echo $this->runData['route']['rad_admin_url']; ?>/route/detail/<?php echo $route['uid']; ?>" class="uif-btn uif-btn-outline-neutral">
                                        View
                                    </a>
                                    <a href="<?php echo $this->runData['route']['rad_admin_url']; ?>/route/help/<?php echo $route['uid']; ?>" class="uif-btn uif-btn-outline-neutral">
                                        Help
                                    </a>
                                    <a href="<?php echo $this->runData['route']['rad_admin_url'] . '/route/code/' . $route['uid'] . '/' . $ms['uid']; ?>" class="uif-btn uif-btn-outline-primary">
                                        Code
                                    </a>
                                </div>
                            </li>
                        <?php } ?>
                    </ul>
                <?php } else { ?>
                    <p class="rad-mb-0 uif-text-muted">No routes available.</p>
                <?php } ?>
            </div>
        </div>
    </div>
    <div class="rad-col-lg-6">
        <div class="uif-card rad-h-full">
            <div class="rad-card-header uif-flex uif-justify-between uif-items-center">
                <h5 class="uif-card-title rad-mb-0">Recent Business Classes & Data Models</h5>
                <a href="<?php echo $this->runData['route']['rad_admin_url'] . '/controller/view/' . $ms['uid']; ?>" class="uif-btn uif-btn-sm uif-btn-outline-neutral">
                    View all
                </a>
            </div>
            <div class="uif-card-body">
                <?php if (!empty($recentControllers)) { ?>
                    <ul class="rad-list-group rad-list-group-flush">
                        <?php foreach ($recentControllers as $controller) { ?>
                            <li class="rad-list-group-item uif-flex uif-justify-between uif-items-center">
                                <div>
                                    <div class="rad-fw-semibold"><?php echo htmlspecialchars($controller['s_name']); ?></div>
                                    <div class="uif-text-sm uif-text-muted">ID: <?php echo (int)$controller['id']; ?> · UID: <?php echo htmlspecialchars($controller['uid']); ?></div>
                                    <div class="uif-text-sm uif-text-muted"><?php echo $controller['s_description'] ? htmlspecialchars($controller['s_description']) : 'No description.'; ?></div>
                                </div>
                                <div class="rad-btn-group rad-btn-group-sm" role="group">
                                    <a href="<?php echo $this->runData['route']['rad_admin_url']; ?>/controller/detail/<?php echo $controller['uid']; ?>" class="uif-btn uif-btn-outline-neutral">
                                        View
                                    </a>
                                    <a href="<?php echo $this->runData['route']['rad_admin_url'] . '/controller/code/' . $ms['uid'] . '/' . $controller['s_name']; ?>" class="uif-btn uif-btn-outline-primary">
                                        Code
                                    </a>
                                </div>
                            </li>
                        <?php } ?>
                    </ul>
                <?php } else { ?>
                    <p class="rad-mb-0 uif-text-muted">No controllers available.</p>
                <?php } ?>
            </div>
        </div>
    </div>
</div>
