<?php
$route = $this->runData['data']['route'];
$microservice = $this->runData['data']['microservice'];
$history = $this->runData['data']['history'] ?? [];
$hasBindings = $this->runData['data']['route_has_bindings'] ?? false;
$inheritsBindings = $this->runData['data']['route_inherits_bindings'] ?? false;
$permissionLocked = $this->runData['data']['route_permission_locked'] ?? false;
$effectiveBindingSource = $this->runData['data']['route_effective_binding_source'] ?? 'none';
$effectiveBindingGroups = $this->runData['data']['route_effective_binding_role_groups'] ?? ['platform' => [], 'workspace' => []];
$platformBindingRoles = $effectiveBindingGroups['platform'] ?? [];
$workspaceBindingRoles = $effectiveBindingGroups['workspace'] ?? [];
$createdBy = $this->runData['data']['route_created_by'] ?? 'System';
$updatedBy = $this->runData['data']['route_updated_by'] ?? 'System';

$statusMeta = [
    '0' => ['label' => 'Inactive', 'badge' => 'info'],
    '1' => ['label' => 'Active', 'badge' => 'success'],
    '2' => ['label' => 'Archived', 'badge' => 'danger'],
    '3' => ['label' => 'Suspended', 'badge' => 'warning'],
];
$status = $statusMeta[$route['livestatus']] ?? $statusMeta['0'];
$msUid = $microservice['uid'];
$help = $this->runData['data']['route_help'] ?? [];

$codeUrl = $this->runData['route']['rad_admin_url'] . '/route/code/' . $route['uid'] . '/' . $msUid;
$editUrl = $this->runData['route']['rad_admin_url'] . '/route/edit/' . $route['uid'] . '/' . $msUid;
$helpUrl = $help['view_url'] ?? ($this->runData['route']['rad_admin_url'] . '/route/help/' . $route['uid']);
$helpEditUrl = $help['edit_url'] ?? ($this->runData['route']['rad_admin_url'] . '/route/helpedit/' . $route['uid']);
$bindingsUrl = $this->runData['route']['rad_admin_url'] . '/permissionbindings/view?object_type=route&object_id=' . $route['id'];
$toggleUrl = $this->runData['route']['rad_admin_url'] . '/route/' . ($route['livestatus'] == '1' ? 'archive' : 'activate') . '/' . $route['uid'];
?>

<div class="uif-flex uif-justify-between uif-items-center uif-mb-3 uif-flex-wrap uif-gap-2">
    <a href="<?php echo htmlspecialchars($this->runData['route']['backlink']); ?>" class="uif-btn uif-btn-outline-neutral">
        <span data-uif-icon="arrow-left" aria-hidden="true"></span> Back to Microservicelet
    </a>
    <div class="rad-btn-group" role="group" aria-label="Route actions">
        <a href="<?php echo htmlspecialchars($codeUrl); ?>" class="uif-btn uif-btn-outline-neutral"><span data-uif-icon="code" aria-hidden="true"></span> Code</a>
        <a href="<?php echo htmlspecialchars($helpUrl); ?>" class="uif-btn uif-btn-outline-neutral"><span data-uif-icon="book-open" aria-hidden="true"></span> Help</a>
        <a href="<?php echo htmlspecialchars($editUrl); ?>" class="uif-btn uif-btn-outline-primary"><span data-uif-icon="edit" aria-hidden="true"></span> Edit</a>
        <?php if (!$permissionLocked): ?>
            <a href="<?php echo htmlspecialchars($bindingsUrl); ?>" class="uif-btn uif-btn-outline-info"><span data-uif-icon="key" aria-hidden="true"></span> Permissions</a>
        <?php endif; ?>
        <a href="<?php echo htmlspecialchars($toggleUrl); ?>" class="uif-btn btn-outline-<?php echo $route['livestatus'] == '1' ? 'danger' : 'success'; ?>">
            <span data-uif-icon="<?php echo $route['livestatus'] == '1' ? 'archive' : 'check-circle'; ?>" aria-hidden="true"></span>
            <?php echo $route['livestatus'] == '1' ? 'Archive' : 'Activate'; ?>
        </a>
    </div>
</div>

<div class="uif-card uif-mb-3">
    <div class="uif-card-body">
        <?php
            $testHooks = $this->runData['data']['test_hooks'] ?? [];
            $this->runData['data']['test_hook_scope'] = 'route';
            $this->runData['data']['test_hook_ref'] = $route['id'];
            include $this->runData['config']['dir']['admin'].'/ui/partials/test-hooks.html.php';
        ?>
    </div>
</div>

<div class="uif-card uif-mb-4">
    <div class="uif-card-body">
        <div class="uif-flex uif-justify-between uif-flex-wrap uif-gap-3">
            <div>
                <h2 class="rad-h4 uif-mb-1"><?php echo htmlspecialchars($route['s_name']); ?></h2>
                <p class="uif-text-muted uif-mb-2"><?php echo $route['s_description'] ? htmlspecialchars($route['s_description']) : 'No description provided.'; ?></p>
                <div class="uif-flex uif-flex-wrap uif-gap-2">
                    <span class="uif-badge rad-bg-<?php echo $status['badge']; ?>"><?php echo $status['label']; ?></span>
                    <span class="uif-badge uif-bg-surface rad-text-dark"><span class="rad-me-1" data-uif-icon="org-chart" aria-hidden="true"></span><?php echo htmlspecialchars($microservice['s_name']); ?> (ID: <?php echo (int)$microservice['id']; ?>, UID: <?php echo htmlspecialchars($microservice['uid']); ?>)</span>
                    <span class="uif-badge uif-bg-surface rad-text-dark"><span class="rad-me-1" data-uif-icon="shield-lock" aria-hidden="true"></span><?php echo strtoupper($route['s_entity_scope']); ?> scope</span>
                    <?php if ($permissionLocked): ?>
                        <span class="uif-badge uif-bg-surface rad-text-dark">Public access</span>
                    <?php elseif ($hasBindings): ?>
                        <span class="uif-badge rad-bg-info rad-text-dark">Route bindings active</span>
                    <?php elseif ($inheritsBindings): ?>
                        <span class="uif-badge rad-bg-primary uif-text-white">Inherits microservice bindings</span>
                    <?php else: ?>
                        <span class="uif-badge rad-bg-warning rad-text-dark">No bindings</span>
                    <?php endif; ?>
                    <?php if (empty($route['s_ms_id'])) { ?>
                        <span class="uif-badge rad-bg-danger">Unbound to microservicelet</span>
                    <?php } ?>
                </div>
                <?php if ($permissionLocked): ?>
                    <div class="uif-alert uif-alert-warning uif-mt-3 rad-mb-0">
                        This route belongs to a public microservicelet and remains accessible to everyone. Permission bindings are disabled.
                    </div>
                <?php endif; ?>
            </div>
            <div class="uif-text-right">
                <div class="uif-text-sm uif-text-muted">Route UID</div>
                <code><?php echo htmlspecialchars($route['uid']); ?></code>
                <div class="uif-mt-2 uif-text-sm uif-text-muted">Route ID</div>
                <span class="rad-fw-semibold"><?php echo $route['id']; ?></span>
            </div>
        </div>
    </div>
</div>

<div class="uif-form-grid-12 rad-grid rad-g-3 uif-mb-4">
    <div class="rad-col-md-4">
        <div class="uif-card rad-h-full">
            <div class="uif-card-body">
                <div class="uif-text-muted rad-text-uppercase uif-text-sm uif-mb-1">Created</div>
                <div class="rad-fw-semibold"><?php echo htmlspecialchars($createdBy); ?></div>
                <div class="uif-text-sm uif-text-muted"><?php echo htmlspecialchars($route['createstamp']); ?></div>
            </div>
        </div>
    </div>
    <div class="rad-col-md-4">
        <div class="uif-card rad-h-full">
            <div class="uif-card-body">
                <div class="uif-text-muted rad-text-uppercase uif-text-sm uif-mb-1">Last updated</div>
                <div class="rad-fw-semibold"><?php echo htmlspecialchars($updatedBy); ?></div>
                <div class="uif-text-sm uif-text-muted"><?php echo htmlspecialchars($route['updatestamp']); ?></div>
            </div>
        </div>
    </div>
    <div class="rad-col-md-4">
        <div class="uif-card rad-h-full">
            <div class="uif-card-body">
                <div class="uif-text-muted rad-text-uppercase uif-text-sm uif-mb-1">Template</div>
                <div class="rad-fw-semibold"><?php echo htmlspecialchars($microservice['s_tpl_name']); ?></div>
                <div class="uif-text-sm uif-text-muted">Inherits from microservice</div>
            </div>
        </div>
    </div>
</div>

<?php if (!$permissionLocked): ?>
<div class="uif-card uif-mb-4">
    <div class="rad-card-header uif-flex uif-justify-between uif-items-center">
        <strong>Permission Bindings</strong>
        <div class="uif-flex uif-items-center uif-gap-2">
            <a href="<?php echo $this->runData['route']['rad_admin_url'] . '/permissionbindings/view?object_type=route&object_id=' . (int)$route['id']; ?>" class="uif-btn uif-btn-sm uif-btn-outline-neutral">
                <span data-uif-icon="key" aria-hidden="true"></span> Manage
            </a>
            <span class="uif-badge rad-bg-<?php echo $effectiveBindingSource === 'direct' ? 'info' : ($effectiveBindingSource === 'inherited' ? 'primary' : 'secondary'); ?>">
                Effective source: <?php echo htmlspecialchars($effectiveBindingSource); ?>
            </span>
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

        <?php if (strtolower((string)($microservice['s_scope'] ?? 'platform')) === 'workspace') { ?>
            <div class="uif-mb-2">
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

        <div class="uif-text-sm uif-text-muted uif-mt-3">
            <?php if ($effectiveBindingSource === 'direct') { ?>
                Effective access is using direct route bindings.
            <?php } elseif ($effectiveBindingSource === 'inherited') { ?>
                Effective access is inherited from microservicelet bindings.
            <?php } else { ?>
                No effective bindings were found for this route.
            <?php } ?>
        </div>
    </div>
</div>
<?php endif; ?>

<div class="uif-card uif-mb-4">
    <div class="rad-card-header uif-flex uif-justify-between uif-items-center">
        <strong>Help Content</strong>
        <div class="uif-flex uif-gap-2">
            <a href="<?php echo htmlspecialchars($helpUrl); ?>" class="uif-btn uif-btn-sm uif-btn-outline-neutral">
                <span data-uif-icon="eye" aria-hidden="true"></span> View Help
            </a>
            <a href="<?php echo htmlspecialchars($helpEditUrl); ?>" class="uif-btn uif-btn-sm uif-btn-outline-primary">
                <span data-uif-icon="edit" aria-hidden="true"></span> Edit Help
            </a>
        </div>
    </div>
    <div class="uif-card-body">
        <div class="uif-form-grid-12 rad-grid rad-g-3">
            <div class="rad-col-md-4">
                <div class="uif-text-muted rad-text-uppercase uif-text-sm uif-mb-1">Status</div>
                <div class="rad-fw-semibold"><?php echo !empty($help['exists']) ? 'Available' : 'Not created'; ?></div>
                <div class="uif-text-sm uif-text-muted uif-mt-2">
                    <?php echo !empty($help['beta_exists']) ? 'Beta Help file available.' : 'No beta Help file detected.'; ?>
                </div>
            </div>
            <div class="rad-col-md-4">
                <div class="uif-text-muted rad-text-uppercase uif-text-sm uif-mb-1">Live File</div>
                <code><?php echo htmlspecialchars($help['live_path'] ?? ''); ?></code>
            </div>
            <div class="rad-col-md-4">
                <div class="uif-text-muted rad-text-uppercase uif-text-sm uif-mb-1">Beta File</div>
                <code><?php echo htmlspecialchars($help['beta_path'] ?? ''); ?></code>
            </div>
        </div>
        <div class="uif-mt-3">
            <div class="uif-text-muted rad-text-uppercase uif-text-sm uif-mb-1">Excerpt</div>
            <p class="rad-mb-0 uif-text-muted"><?php echo htmlspecialchars($help['excerpt'] ?? 'No help content created yet.'); ?></p>
        </div>
    </div>
</div>

<div class="uif-card uif-mb-4">
    <div class="rad-card-header">
        <strong>Route Metadata</strong>
    </div>
    <div class="uif-card-body">
        <div class="uif-form-grid-12 rad-grid">
            <div class="rad-col-md-6">
                <dl class="uif-form-grid-12 rad-grid rad-mb-0">
                    <dt class="rad-col-sm-4 uif-text-muted">Entity Scope</dt>
                    <dd class="rad-col-sm-8"><?php echo htmlspecialchars($route['s_entity_scope']); ?></dd>
                    <dt class="rad-col-sm-4 uif-text-muted">Access Roles</dt>
                    <dd class="rad-col-sm-8 uif-text-muted">Deprecated (use Permission Bindings)</dd>
                    <dt class="rad-col-sm-4 uif-text-muted">Service Definition</dt>
                    <dd class="rad-col-sm-8"><code><?php echo $route['s_service_definition'] ? htmlspecialchars($route['s_service_definition']) : '{}'; ?></code></dd>
                </dl>
            </div>
            <div class="rad-col-md-6">
                <dl class="uif-form-grid-12 rad-grid rad-mb-0">
                    <dt class="rad-col-sm-4 uif-text-muted">Microservicelet</dt>
                    <dd class="rad-col-sm-8">
                        <a href="<?php echo $this->runData['route']['rad_admin_url']; ?>/microservice/detail/<?php echo $microservice['uid']; ?>">
                            <?php echo htmlspecialchars($microservice['s_name']); ?>
                        </a>
                        <div class="uif-text-muted uif-text-sm">ID: <?php echo (int)$microservice['id']; ?> · UID: <?php echo htmlspecialchars($microservice['uid']); ?></div>
                    </dd>
                    <dt class="rad-col-sm-4 uif-text-muted">Livestatus</dt>
                    <dd class="rad-col-sm-8"><?php echo $status['label']; ?></dd>
                    <dt class="rad-col-sm-4 uif-text-muted">Default Route</dt>
                    <dd class="rad-col-sm-8"><?php echo ($microservice['s_default_route_id'] == $route['id']) ? 'Yes' : 'No'; ?></dd>
                </dl>
            </div>
        </div>
    </div>
</div>

<div class="uif-card uif-mb-4">
    <div class="rad-card-header uif-flex uif-justify-between uif-items-center">
        <strong>Update History</strong>
        <span class="uif-text-muted uif-text-sm"><?php echo count($history); ?> entries</span>
    </div>
    <div class="uif-card-body">
        <?php if (empty($history)) { ?>
            <p class="rad-mb-0 uif-text-muted">No version history recorded for this route yet.</p>
        <?php } else { ?>
            <div class="uif-table-scroll">
                <table class="uif-table rad-table-sm rad-align-middle">
                    <thead>
                        <tr>
                            <th>Version</th>
                            <th>Modified By</th>
                            <th>Timestamp</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($history as $entry): ?>
                            <?php $collapseId = 'history-' . $entry['id']; ?>
                            <tr>
                                <td>#<?php echo $entry['s_version_number'] ?? ($entry['id']); ?></td>
                                <td><?php echo htmlspecialchars($entry['modifier_label']); ?></td>
                                <td><span class="uif-text-muted uif-text-sm"><?php echo htmlspecialchars($entry['s_modified_timestamp'] ?? ''); ?></span></td>
                                <td class="uif-text-right">
                                    <?php if (!empty($entry['snapshot'])): ?>
                                        <button class="uif-btn uif-btn-sm uif-btn-outline-neutral" type="button" data-rad-toggle="disclosure" data-rad-target="#<?php echo $collapseId; ?>">
                                            View snapshot
                                        </button>
                                    <?php else: ?>
                                        <span class="uif-text-muted uif-text-sm">No snapshot</span>
                                    <?php endif; ?>
                                </td>
                            </tr>
                            <?php if (!empty($entry['snapshot'])): ?>
                                <tr class="rad-collapse" id="<?php echo $collapseId; ?>" hidden>
                                    <td colspan="4">
                                        <pre class="rad-bg-dark rad-text-light uif-rounded uif-p-3 rad-mb-0"><?php echo htmlspecialchars($entry['snapshot']); ?></pre>
                                    </td>
                                </tr>
                            <?php endif; ?>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php } ?>
    </div>
</div>
