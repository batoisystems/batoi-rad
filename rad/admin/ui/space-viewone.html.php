<?php
$space = $this->runData['data']['space'];
$assignments = $this->runData['data']['assignments'] ?? [];
$owner = $this->runData['data']['owner_entity'] ?? null;
$radAdminUrl = $this->runData['route']['rad_admin_url'];
$definition = json_decode($space['s_definition'] ?? '{}', true);
$ipRule = $this->runData['data']['ip_access_rule'] ?? ['enabled' => false, 'ips' => [], 'raw' => ''];
$status = (string)($space['livestatus'] ?? '0');
$statusMap = [
    '1' => ['label' => 'Active', 'class' => 'bg-success-subtle text-success'],
    '2' => ['label' => 'Archived', 'class' => 'bg-secondary-subtle text-secondary'],
    '3' => ['label' => 'Suspended', 'class' => 'bg-warning-subtle text-warning'],
    '0' => ['label' => 'Inactive', 'class' => 'bg-light text-muted'],
];
$statusBadge = $statusMap[$status] ?? ['label' => 'Unknown', 'class' => 'bg-light text-muted'];
$definitionJson = json_encode($definition, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES);
?>

<div class="uif-flex uif-flex-wrap uif-justify-between uif-items-center uif-gap-2 uif-mb-3">
    <div>
        <h2 class="rad-h4 uif-mb-1"><?php echo htmlspecialchars($this->runData['route']['h1']); ?></h2>
        <div class="uif-flex uif-flex-wrap uif-items-center uif-gap-2 uif-mb-1">
            <span class="uif-badge <?php echo htmlspecialchars($statusBadge['class']); ?>"><?php echo htmlspecialchars($statusBadge['label']); ?></span>
            <span class="uif-text-muted uif-text-sm">Slug: <?php echo htmlspecialchars($space['s_slug'] ?? '—'); ?></span>
        </div>
        <div class="uif-text-muted uif-text-sm">UID: <?php echo htmlspecialchars($space['uid']); ?> · ID: <?php echo (int)$space['id']; ?></div>
    </div>
    <div class="rad-btn-group">
        <a href="<?php echo $radAdminUrl; ?>/space/edit/<?php echo $space['uid']; ?>" class="uif-btn rad-btn-primary uif-btn-sm">
            <span class="rad-me-1" data-uif-icon="edit" aria-hidden="true"></span>Edit Workspace
        </a>
        <a href="<?php echo $radAdminUrl; ?>/space/ipaccess/<?php echo $space['uid']; ?>" class="uif-btn uif-btn-outline-neutral uif-btn-sm">
            <span class="rad-me-1" data-uif-icon="shield-lock" aria-hidden="true"></span>IP Restriction
        </a>
        <a href="<?php echo $radAdminUrl; ?>/space/sniff/<?php echo $space['uid']; ?>" class="uif-btn uif-btn-outline-neutral uif-btn-sm">
            <span class="rad-me-1" data-uif-icon="clipboard-list" aria-hidden="true"></span>Meta Sniff
        </a>
        <a href="<?php echo $radAdminUrl; ?>/space/adduser/<?php echo $space['uid']; ?>" class="uif-btn uif-btn-outline-neutral uif-btn-sm">
            <span class="rad-me-1" data-uif-icon="user-plus" aria-hidden="true"></span>Add User
        </a>
        <a href="<?php echo $radAdminUrl; ?>/space/archive/<?php echo $space['uid']; ?>" class="uif-btn uif-btn-outline-danger uif-btn-sm">
            <span class="rad-me-1" data-uif-icon="archive" aria-hidden="true"></span>Archive
        </a>
    </div>
</div>

<?php if (!$assignments): ?>
    <div class="uif-alert uif-alert-warning">
        <strong>No memberships found.</strong> Add users to this workspace so SaaS roles can be enforced.
    </div>
<?php endif; ?>

<div class="uif-form-grid-12 rad-grid rad-g-3">
    <div class="rad-col-lg-5">
        <div class="uif-card rad-h-full uif-shadow-sm">
            <div class="uif-card-body">
                <h5 class="uif-card-title uif-mb-3">Workspace Details</h5>
                <dl class="uif-form-grid-12 rad-grid rad-mb-0">
                    <dt class="rad-col-sm-4 uif-text-muted">Name</dt>
                    <dd class="rad-col-sm-8"><?php echo htmlspecialchars($space['s_name']); ?></dd>

                    <dt class="rad-col-sm-4 uif-text-muted">Description</dt>
                    <dd class="rad-col-sm-8"><?php echo htmlspecialchars($space['s_description'] ?? '—'); ?></dd>

                    <dt class="rad-col-sm-4 uif-text-muted">Owner</dt>
                    <dd class="rad-col-sm-8">
                        <?php if ($owner): ?>
                            <?php echo htmlspecialchars($owner['s_name'] ?? $owner['s_identity'] ?? ('Entity #' . (int)$owner['id'])); ?>
                        <?php elseif (!empty($space['s_owner_entity_id'])): ?>
                            Entity #<?php echo (int)$space['s_owner_entity_id']; ?>
                        <?php else: ?>
                            —
                        <?php endif; ?>
                    </dd>

                    <dt class="rad-col-sm-4 uif-text-muted">Created</dt>
                    <dd class="rad-col-sm-8"><?php echo htmlspecialchars($space['createstamp'] ?? '—'); ?></dd>

                    <dt class="rad-col-sm-4 uif-text-muted">DYN IP Restriction</dt>
                    <dd class="rad-col-sm-8">
                        <?php if (!empty($ipRule['enabled'])): ?>
                            <span class="uif-badge rad-bg-danger"><?php echo (int)count($ipRule['ips'] ?? []); ?> allowed IPs</span>
                        <?php else: ?>
                            <span class="uif-badge rad-bg-secondary">Disabled</span>
                        <?php endif; ?>
                        <div class="uif-text-sm uif-text-muted uif-mt-1">Controls workspace-scoped DYN access for this workspace.</div>
                    </dd>

                    <dt class="rad-col-sm-4 uif-text-muted">Definition</dt>
                    <dd class="rad-col-sm-8">
                        <details>
                            <summary class="uif-text-sm rad-text-primary-emphasis">View JSON definition</summary>
                            <pre class="uif-mt-2 rad-mb-0 uif-text-sm uif-bg-surface uif-p-2 uif-rounded"><?php echo htmlspecialchars((string)$definitionJson); ?></pre>
                        </details>
                    </dd>
                </dl>
            </div>
        </div>
    </div>
    <div class="rad-col-lg-7">
        <div class="uif-card rad-h-full uif-shadow-sm">
            <div class="uif-card-body">
                <div class="uif-flex uif-justify-between uif-items-center uif-mb-3">
                    <h5 class="uif-card-title rad-mb-0">Users & Roles</h5>
                    <a href="<?php echo $radAdminUrl; ?>/membership/view?space_id=<?php echo (int)$space['id']; ?>" class="uif-btn uif-btn-sm uif-btn-outline-neutral">
                        View Memberships
                    </a>
                </div>
                <?php if (!empty($assignments)): ?>
                    <div class="uif-table-scroll">
                        <table class="uif-table rad-table-sm rad-align-middle rad-mb-0">
                            <thead>
                                <tr>
                                    <th>User</th>
                                    <th>Role</th>
                                    <th class="uif-text-right">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($assignments as $assignment): ?>
                                    <?php if (empty($assignment['role_id'])) { continue; } ?>
                                    <tr>
                                        <td>
                                            <div class="rad-fw-semibold"><?php echo htmlspecialchars($assignment['user_name'] ?? 'Unknown'); ?></div>
                                            <div class="uif-text-muted uif-text-sm"><?php echo htmlspecialchars($assignment['user_identity'] ?? ''); ?></div>
                                        </td>
                                        <td>
                                            <span class="uif-badge uif-bg-surface rad-text-dark">
                                                <?php echo htmlspecialchars($assignment['role_name'] ?? 'Unknown Role'); ?>
                                            </span>
                                        </td>
                                        <td class="uif-text-right">
                                            <a href="<?php echo $radAdminUrl . '/space/removeUser/' . $space['uid'] . '/' . $assignment['role_id'] . '/' . $assignment['user_id']; ?>" class="uif-btn uif-btn-outline-danger uif-btn-sm" title="Remove User from Role">
                                                <span data-uif-icon="trash" aria-hidden="true"></span>
                                            </a>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php else: ?>
                    <p class="uif-text-muted rad-mb-0">No users associated with this workspace yet.</p>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<div class="uif-mt-3">
    <a href="<?php echo $radAdminUrl; ?>/space/view" class="uif-btn uif-btn-outline-neutral uif-btn-sm">
        <span data-uif-icon="arrow-left" aria-hidden="true"></span> Back to Workspaces
    </a>
</div>
