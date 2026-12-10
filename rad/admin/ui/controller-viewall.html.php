<?php
$controllers = $this->runData['data']['controllers'] ?? [];
$filters = $this->runData['data']['filters'] ?? ['search' => '', 'scope' => '', 'livestatus' => ''];
$radUrl = $this->runData['route']['rad_admin_url'];
?>

<div class="uif-card uif-mb-3">
    <div class="uif-card-body">
        <form class="uif-form-grid-12 rad-grid rad-g-2 uif-items-end" method="get">
            <div class="rad-col-md-4">
                <label for="controller-viewall-search" class="uif-label">Search</label>
                <input id="controller-viewall-search" type="text" name="search" class="uif-input" value="<?php echo htmlspecialchars($filters['search'] ?? ''); ?>" placeholder="Business class, data model, or microservice name">
            </div>
            <div class="rad-col-md-3">
                <label for="controller-viewall-scope" class="uif-label">Scope</label>
                <select id="controller-viewall-scope" name="scope" class="uif-input">
                    <option value="">All</option>
                    <option value="global" <?php echo (($filters['scope'] ?? '') === 'global') ? 'selected' : ''; ?>>Global</option>
                    <option value="platform" <?php echo (($filters['scope'] ?? '') === 'platform') ? 'selected' : ''; ?>>Platform</option>
                    <option value="workspace" <?php echo (($filters['scope'] ?? '') === 'workspace') ? 'selected' : ''; ?>>Workspace</option>
                </select>
            </div>
            <div class="rad-col-md-2">
                <label for="controller-viewall-livestatus" class="uif-label">Status</label>
                <select id="controller-viewall-livestatus" name="livestatus" class="uif-input">
                    <option value="">All</option>
                    <option value="1" <?php echo (($filters['livestatus'] ?? '') === '1') ? 'selected' : ''; ?>>Active</option>
                    <option value="2" <?php echo (($filters['livestatus'] ?? '') === '2') ? 'selected' : ''; ?>>Archived</option>
                    <option value="3" <?php echo (($filters['livestatus'] ?? '') === '3') ? 'selected' : ''; ?>>Suspended</option>
                </select>
            </div>
            <div class="rad-col-md-2 rad-display-grid uif-gap-2">
                <button type="submit" class="uif-btn rad-btn-primary"><span class="rad-me-1" data-uif-icon="filter" aria-hidden="true"></span>Filter</button>
                <?php if (($filters['search'] ?? '') !== '' || ($filters['scope'] ?? '') !== '' || ($filters['livestatus'] ?? '') !== '') { ?>
                    <a href="<?php echo $radUrl; ?>/controller/viewall" class="uif-btn uif-btn-outline-neutral">Reset</a>
                <?php } ?>
            </div>
        </form>
    </div>
</div>

<div class="uif-card">
    <div class="uif-card-body">
        <?php if (empty($controllers)) { ?>
            <p class="uif-text-muted rad-mb-0">No controllers found.</p>
        <?php } else { ?>
            <div class="uif-table-scroll">
                <table class="uif-table rad-table-hover rad-align-middle">
                    <thead class="rad-table-head">
                        <tr>
                            <th>Business Class / Data Model</th>
                            <th>Microservicelet</th>
                            <th>Type</th>
                            <th>Scope</th>
                            <th>Status</th>
                            <th class="uif-text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                    <?php foreach ($controllers as $ctrl) {
                        $scope = strtolower($ctrl['s_scope'] ?? ($ctrl['ms_scope'] ?? ''));
                        $status = (string)($ctrl['livestatus'] ?? '0');
                        $type = strtoupper($ctrl['s_type'] ?? '');
                        ?>
                        <tr>
                            <td>
                                <div class="rad-fw-semibold"><?php echo htmlspecialchars($ctrl['s_name'] ?? ''); ?></div>
                                <div class="uif-text-muted uif-text-sm">ID: <?php echo (int)$ctrl['id']; ?> · UID: <?php echo htmlspecialchars($ctrl['uid'] ?? ''); ?></div>
                            </td>
                            <td>
                                <div class="rad-fw-semibold">
                                    <?php if (!empty($ctrl['s_ms_uid'])) { ?>
                                        <a href="<?php echo $radUrl; ?>/microservice/detail/<?php echo htmlspecialchars($ctrl['s_ms_uid']); ?>" class="rad-link-primary rad-text-decoration-none">
                                            <?php echo htmlspecialchars($ctrl['ms_name'] ?? ''); ?>
                                        </a>
                                    <?php } else { ?>
                                        <?php echo htmlspecialchars($ctrl['ms_name'] ?? ''); ?>
                                    <?php } ?>
                                    <?php if (empty($ctrl['s_ms_id'])) { ?>
                                        <span class="uif-badge rad-bg-danger rad-ms-1">Unbound</span>
                                    <?php } ?>
                                </div>
                                <div class="uif-text-muted uif-text-sm">
                                    <?php echo $ctrl['s_ms_id'] ? 'ID: ' . (int)$ctrl['s_ms_id'] . ' · UID: ' . htmlspecialchars($ctrl['s_ms_uid'] ?? '') : 'No microservice linked'; ?>
                                </div>
                            </td>
                            <td><span class="uif-badge rad-bg-secondary"><?php echo $type === 'BL' ? 'Business Class' : ($type === 'DM' ? 'Data Model' : '—'); ?></span></td>
                            <td>
                                <span class="uif-badge rad-bg-<?php echo $scope === 'workspace' ? 'info' : ($scope === 'global' ? 'secondary' : 'success'); ?>">
                                    <?php echo $scope ?: '—'; ?>
                                </span>
                            </td>
                            <td>
                                <span class="uif-badge rad-bg-<?php echo $status === '1' ? 'success' : ($status === '2' ? 'danger' : 'secondary'); ?>">
                                    <?php echo $status === '1' ? 'Active' : ($status === '2' ? 'Archived' : 'Inactive'); ?>
                                </span>
                            </td>
                            <td class="uif-text-right">
                                <div class="rad-btn-group rad-btn-group-sm">
                                    <?php if (!empty($ctrl['s_ms_id'])) { ?>
                                        <a class="uif-btn uif-btn-outline-neutral" href="<?php echo $radUrl; ?>/controller/edit/<?php echo htmlspecialchars($ctrl['uid'] ?? $ctrl['id']); ?>/<?php echo htmlspecialchars($ctrl['s_ms_uid'] ?? $ctrl['s_ms_id']); ?>">
                                            Edit
                                        </a>
                                        <a class="uif-btn uif-btn-outline-primary" href="<?php echo $radUrl; ?>/microservice/detail/<?php echo htmlspecialchars($ctrl['s_ms_uid'] ?? $ctrl['s_ms_id']); ?>">
                                            Microservicelet
                                        </a>
                                    <?php } else { ?>
                                        <button class="uif-btn uif-btn-outline-neutral" disabled title="Link to a microservicelet to edit">Edit</button>
                                    <?php } ?>
                                </div>
                            </td>
                        </tr>
                    <?php } ?>
                    </tbody>
                </table>
            </div>
        <?php } ?>
    </div>
</div>
