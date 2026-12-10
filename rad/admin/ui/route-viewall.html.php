<?php
$routes = $this->runData['data']['routes'] ?? [];
$filters = $this->runData['data']['filters'] ?? ['search' => '', 'scope' => '', 'livestatus' => '', 'has_bindings' => ''];
$radUrl = $this->runData['route']['rad_admin_url'];
?>

<div class="uif-card uif-mb-3">
    <div class="uif-card-body">
        <form class="uif-form-grid-12 rad-grid rad-g-2 uif-items-end" method="get">
            <div class="rad-col-md-4">
                <label for="route-viewall-search" class="uif-label">Search</label>
                <input id="route-viewall-search" type="text" name="search" class="uif-input" value="<?php echo htmlspecialchars($filters['search'] ?? ''); ?>" placeholder="Route or microservice name">
            </div>
            <div class="rad-col-md-3">
                <label for="route-viewall-scope" class="uif-label">Scope</label>
                <select id="route-viewall-scope" name="scope" class="uif-input">
                    <option value="">All</option>
                    <option value="global" <?php echo (($filters['scope'] ?? '') === 'global') ? 'selected' : ''; ?>>Global</option>
                    <option value="platform" <?php echo (($filters['scope'] ?? '') === 'platform') ? 'selected' : ''; ?>>Platform</option>
                    <option value="workspace" <?php echo (($filters['scope'] ?? '') === 'workspace') ? 'selected' : ''; ?>>Workspace</option>
                </select>
            </div>
            <div class="rad-col-md-2">
                <label for="route-viewall-livestatus" class="uif-label">Status</label>
                <select id="route-viewall-livestatus" name="livestatus" class="uif-input">
                    <option value="">All</option>
                    <option value="1" <?php echo (($filters['livestatus'] ?? '') === '1') ? 'selected' : ''; ?>>Active</option>
                    <option value="2" <?php echo (($filters['livestatus'] ?? '') === '2') ? 'selected' : ''; ?>>Archived</option>
                </select>
            </div>
            <div class="rad-col-md-2">
                <label for="route-viewall-has_bindings" class="uif-label">Bindings</label>
                <select id="route-viewall-has_bindings" name="has_bindings" class="uif-input">
                    <option value="">All</option>
                    <option value="Y" <?php echo (($filters['has_bindings'] ?? '') === 'Y') ? 'selected' : ''; ?>>Has bindings</option>
                    <option value="N" <?php echo (($filters['has_bindings'] ?? '') === 'N') ? 'selected' : ''; ?>>No bindings</option>
                </select>
            </div>
            <div class="rad-col-md-2 rad-display-grid uif-gap-2">
                <button type="submit" class="uif-btn rad-btn-primary"><span class="rad-me-1" data-uif-icon="filter" aria-hidden="true"></span>Filter</button>
                <?php if (($filters['search'] ?? '') !== '' || ($filters['scope'] ?? '') !== '' || ($filters['livestatus'] ?? '') !== '' || ($filters['has_bindings'] ?? '') !== '') { ?>
                    <a href="<?php echo $radUrl; ?>/route/viewall" class="uif-btn uif-btn-outline-neutral">Reset</a>
                <?php } ?>
            </div>
        </form>
    </div>
</div>

<div class="uif-card">
    <div class="uif-card-body">
        <?php if (empty($routes)) { ?>
            <p class="uif-text-muted rad-mb-0">No routes found.</p>
        <?php } else { ?>
            <div class="uif-table-scroll">
                <table class="uif-table rad-table-hover rad-align-middle">
                    <thead class="rad-table-head">
                        <tr>
                            <th>Route</th>
                            <th>Microservice</th>
                            <th>Scope</th>
                            <th>Status</th>
                            <th>Bindings</th>
                            <th class="uif-text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                    <?php foreach ($routes as $route) {
                        $scope = strtolower($route['s_scope'] ?? ($route['ms_scope'] ?? ''));
                        $status = (string)($route['livestatus'] ?? '0');
                        $hasBindings = !empty($route['has_bindings']);
                        ?>
                        <tr>
                            <td>
                                <div class="rad-fw-semibold"><?php echo htmlspecialchars($route['s_name'] ?? ''); ?></div>
                                <div class="uif-text-muted uif-text-sm">#<?php echo (int)$route['id']; ?> · <?php echo htmlspecialchars($route['uid'] ?? ''); ?></div>
                                <?php if (!empty($route['s_notification_template'])) { ?>
                                    <div class="uif-text-sm uif-text-muted">Notif template: <?php echo htmlspecialchars($route['s_notification_template']); ?></div>
                                <?php } ?>
                                <?php if (!empty($route['s_activity_template'])) { ?>
                                    <div class="uif-text-sm uif-text-muted">Activity template: <?php echo htmlspecialchars($route['s_activity_template']); ?></div>
                                <?php } ?>
                            </td>
                            <td>
                                <div class="rad-fw-semibold">
                                    <?php if (!empty($route['s_ms_uid'])) { ?>
                                        <a href="<?php echo $radUrl; ?>/microservice/detail/<?php echo htmlspecialchars($route['s_ms_uid']); ?>" class="rad-link-primary rad-text-decoration-none">
                                            <?php echo htmlspecialchars($route['ms_name'] ?? ''); ?>
                                        </a>
                                    <?php } else { ?>
                                        <?php echo htmlspecialchars($route['ms_name'] ?? ''); ?>
                                    <?php } ?>
                                    <?php if (empty($route['s_ms_id'])) { ?>
                                        <span class="uif-badge rad-bg-danger rad-ms-1">Unbound</span>
                                    <?php } ?>
                                </div>
                                <div class="uif-text-muted uif-text-sm">
                                    <?php echo $route['s_ms_id'] ? 'MS #' . (int)$route['s_ms_id'] : 'No microservice linked'; ?>
                                </div>
                            </td>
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
                            <td>
                                <?php if ($hasBindings) { ?>
                                    <span class="uif-badge rad-bg-success">Yes</span>
                                <?php } else { ?>
                                    <span class="uif-badge rad-bg-warning rad-text-dark">None</span>
                                <?php } ?>
                            </td>
                            <td class="uif-text-right">
                                <div class="rad-btn-group rad-btn-group-sm">
                                    <?php if (!empty($route['s_ms_id'])) { ?>
                                        <a class="uif-btn uif-btn-outline-neutral" href="<?php echo $radUrl; ?>/route/edit/<?php echo htmlspecialchars($route['uid'] ?? $route['id']); ?>/<?php echo htmlspecialchars($route['s_ms_uid'] ?? $route['s_ms_id']); ?>">
                                            Edit
                                        </a>
                                        <a class="uif-btn uif-btn-outline-primary" href="<?php echo $radUrl; ?>/microservice/detail/<?php echo htmlspecialchars($route['s_ms_uid'] ?? $route['s_ms_id']); ?>">
                                            Microservicelet
                                        </a>
                                    <?php } else { ?>
                                        <button class="uif-btn uif-btn-outline-neutral" disabled title="Link to a microservicelet to edit">Edit</button>
                                    <?php } ?>
                                    <a class="uif-btn uif-btn-outline-primary" href="<?php echo $radUrl; ?>/permissionbindings/view?object_type=route&object_id=<?php echo (int)$route['id']; ?>">
                                        Bindings
                                    </a>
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
