<?php
$microservices = $this->runData['data']['ms'];
$filters = $this->runData['data']['filters'] ?? ['q' => '', 'scope' => '', 'status' => ''];
$numberOfMesh = count($microservices);
$perPagePref = (int)($this->runData['data']['per_page_pref'] ?? 25);

$statusMeta = [
    '0' => ['label' => 'Inactive', 'badge' => 'info', 'slug' => 'inactive'],
    '1' => ['label' => 'Active', 'badge' => 'success', 'slug' => 'active'],
    '2' => ['label' => 'Archived', 'badge' => 'danger', 'slug' => 'archived'],
    '3' => ['label' => 'Suspended', 'badge' => 'warning', 'slug' => 'suspended'],
];

$activeCount = 0;
$privateCount = 0;
$saasCount = 0;
$bindingsCount = 0;
$legacyCount = 0;

foreach ($microservices as &$ms) {
    $meta = $statusMeta[$ms['livestatus']] ?? $statusMeta['0'];
    $ms['status_meta'] = $meta;
    if ($meta['slug'] === 'active') {
        $activeCount++;
    }

    $ms['scope_slug'] = (strtolower($ms['s_scope'] ?? '') === 'global') ? 'public' : 'private';
    if ($ms['scope_slug'] === 'private') {
        $privateCount++;
    }

    $scope = $ms['s_scope'] ?? 'platform';
    $ms['saas_slug'] = ($scope === 'workspace') ? 'saas' : 'non-saas';
    if ($ms['saas_slug'] === 'saas') {
        $saasCount++;
    }

    $ms['type_slug'] = 'dyn';

    $ms['has_bindings'] = $this->runData['permissionService']->hasBindings('ms', (int)$ms['id']);
    if ($ms['has_bindings']) {
        $bindingsCount++;
    } else {
        $legacyCount++;
    }

    $ms['search_blob'] = strtolower(
        trim(
            ($ms['s_name'] ?? '') . ' ' .
            ($ms['s_description'] ?? '') . ' ' .
            ($ms['s_tpl_name'] ?? '') . ' ' .
            $ms['uid'] . ' ' .
            $ms['id']
        )
    );
}
unset($ms);

if ($numberOfMesh > 0) {
?>
    <div class="uif-flex uif-justify-between uif-items-center uif-flex-wrap uif-gap-2 uif-mb-3">
        <div class="uif-text-muted uif-text-sm">
            Showing <span id="ms-visible-count"><?php echo $numberOfMesh; ?></span> of <?php echo $numberOfMesh; ?> microservicelets
        </div>
        <div class="uif-flex uif-flex-wrap uif-gap-2">
            <a href="<?php echo $this->runData['route']['rad_admin_url']; ?>/devguide/diagrams" class="uif-btn uif-btn-outline-primary">
                <span class="rad-me-1" data-uif-icon="org-chart" aria-hidden="true"></span>Architecture Diagrams
            </a>
            <?php if (!empty($this->runData['config']['sys']['ai_code_assist_enabled'])) { ?>
            <a href="<?php echo $this->runData['route']['rad_admin_url']; ?>/microservice/aiwizard" class="uif-btn uif-btn-outline-info">
                <span class="rad-me-1" data-uif-icon="spark" aria-hidden="true"></span>AI Wizard
            </a>
            <?php } ?>
            <a href="<?php echo $this->runData['route']['rad_admin_url']; ?>/microservice/add" class="uif-btn rad-btn-primary">
                <span class="rad-me-1" data-uif-icon="plus-circle" aria-hidden="true"></span>Add Microservicelet
            </a>
            <a href="<?php echo $this->runData['route']['rad_admin_url']; ?>/microservice/import" class="uif-btn uif-btn-outline-neutral">
                <span data-uif-icon="download" aria-hidden="true"></span> Import
            </a>
            <?php if ((int)($this->runData['entity']['id'] ?? 0) === 1) { ?>
                <a href="<?php echo $this->runData['route']['rad_admin_url']; ?>/microservice/trash_clean"
                   class="uif-btn uif-btn-outline-danger"
                   onclick="return confirm('This will permanently delete all archived microservicelets and their routes, controllers, data fields/methods, and content blocks. Continue?');">
                    <span class="rad-me-1" data-uif-icon="trash" aria-hidden="true"></span>Delete Archived Microservicelets
                </a>
            <?php } ?>
    </div>
</div>

<div class="uif-card uif-mb-3">
    <div class="uif-card-body">
        <form class="uif-form-grid-12 rad-grid rad-g-3" method="get">
            <div class="rad-col-md-4">
                <label for="microservice-view-q" class="uif-label uif-text-sm uif-text-muted">Search</label>
                <input id="microservice-view-q" type="text" name="q" class="uif-input rad-form-control-sm" placeholder="Name, UID, description" value="<?php echo htmlspecialchars($filters['q']); ?>">
            </div>
            <div class="rad-col-md-4">
                <label for="microservice-view-scope" class="uif-label uif-text-sm uif-text-muted">Scope</label>
                <select id="microservice-view-scope" name="scope" class="uif-input rad-form-select-sm">
                    <option value="">All</option>
                    <option value="global" <?php echo $filters['scope'] === 'global' ? 'selected' : ''; ?>>Global</option>
                    <option value="platform" <?php echo $filters['scope'] === 'platform' ? 'selected' : ''; ?>>Platform</option>
                    <option value="workspace" <?php echo $filters['scope'] === 'workspace' ? 'selected' : ''; ?>>Workspace</option>
                </select>
            </div>
            <div class="rad-col-md-4">
                <label for="microservice-view-status" class="uif-label uif-text-sm uif-text-muted">Status</label>
                <select id="microservice-view-status" name="status" class="uif-input rad-form-select-sm">
                    <option value="">All</option>
                    <option value="1" <?php echo $filters['status'] === '1' ? 'selected' : ''; ?>>Active</option>
                    <option value="2" <?php echo $filters['status'] === '2' ? 'selected' : ''; ?>>Archived</option>
                    <option value="3" <?php echo $filters['status'] === '3' ? 'selected' : ''; ?>>Suspended</option>
                </select>
            </div>
            <div class="uif-col-12 uif-flex rad-justify-content-end uif-gap-2">
                <button type="submit" class="uif-btn rad-btn-primary uif-btn-sm"><span class="rad-me-1" data-uif-icon="filter" aria-hidden="true"></span>Apply</button>
                <?php if ($filters['q'] !== '' || $filters['scope'] !== '' || $filters['status'] !== '') { ?>
                    <a href="<?php echo $this->runData['route']['rad_admin_url']; ?>/microservice/view" class="uif-btn uif-btn-outline-neutral uif-btn-sm">Reset</a>
                <?php } ?>
            </div>
        </form>
    </div>
</div>

<div class="uif-form-grid-12 rad-grid rad-g-3 uif-mb-3">
    <div class="rad-col-md-3">
        <div class="uif-card rad-h-full uif-shadow-sm ms-metric-card">
            <div class="uif-card-body">
                <div class="uif-text-muted rad-text-uppercase uif-text-sm">Total</div>
                <div class="rad-display-6 rad-fw-semibold"><?php echo $numberOfMesh; ?></div>
                <div class="uif-text-muted uif-text-sm">Registered microservicelets</div>
            </div>
        </div>
    </div>
    <div class="rad-col-md-3">
        <div class="uif-card rad-h-full uif-shadow-sm ms-metric-card">
            <div class="uif-card-body">
                <div class="uif-text-muted rad-text-uppercase uif-text-sm">Active</div>
                <div class="rad-display-6 rad-fw-semibold uif-text-success"><?php echo $activeCount; ?></div>
                <div class="uif-text-muted uif-text-sm">Currently serving traffic</div>
            </div>
        </div>
    </div>
    <div class="rad-col-md-3">
        <div class="uif-card rad-h-full uif-shadow-sm ms-metric-card">
            <div class="uif-card-body">
                <div class="uif-text-muted rad-text-uppercase uif-text-sm">Private Scope</div>
                <div class="rad-display-6 rad-fw-semibold uif-text-primary"><?php echo $privateCount; ?></div>
                <div class="uif-text-muted uif-text-sm">Restricted microservicelets</div>
            </div>
        </div>
    </div>
    <div class="rad-col-md-3">
        <div class="uif-card rad-h-full uif-shadow-sm ms-metric-card">
            <div class="uif-card-body">
                <div class="uif-text-muted rad-text-uppercase uif-text-sm">SaaS Ready</div>
                <div class="rad-display-6 rad-fw-semibold uif-text-info"><?php echo $saasCount; ?></div>
                <div class="uif-text-muted uif-text-sm">Enabled for SaaS spaces</div>
            </div>
        </div>
    </div>
</div>

<div class="uif-card uif-mb-3">
    <div class="uif-card-body">
        <div class="uif-form-grid-12 rad-grid rad-g-3 uif-items-end">
            <div class="rad-col-lg-4">
                <label for="ms-filter-search" class="uif-label">Search</label>
                <input type="text" class="uif-input" id="ms-filter-search" placeholder="Name, ID, template, description...">
            </div>
            <div class="rad-col-md-2 rad-col-lg-2">
                <label for="ms-filter-status" class="uif-label">Status</label>
                <select class="uif-input" id="ms-filter-status">
                    <option value="">All</option>
                    <option value="active">Active</option>
                    <option value="inactive">Inactive</option>
                    <option value="archived">Archived</option>
                    <option value="suspended">Suspended</option>
                </select>
            </div>
            <div class="rad-col-md-2 rad-col-lg-2">
                <label for="ms-filter-scope" class="uif-label">Scope</label>
                <select class="uif-input" id="ms-filter-scope">
                    <option value="">All</option>
                    <option value="private">Private</option>
                    <option value="public">Public</option>
                </select>
            </div>
            <div class="rad-col-md-2 rad-col-lg-2">
                <label for="ms-filter-saas" class="uif-label">SaaS</label>
                <select class="uif-input" id="ms-filter-saas">
                    <option value="">All</option>
                    <option value="saas">Enabled</option>
                    <option value="non-saas">Disabled</option>
                </select>
            </div>
            <div class="rad-col-md-2 rad-col-lg-2">
                <label for="ms-filter-binding" class="uif-label">Permissions</label>
                <select class="uif-input" id="ms-filter-binding">
                    <option value="">All</option>
                    <option value="bound">Bindings Active</option>
                    <option value="legacy">Legacy Roles</option>
                </select>
            </div>
            <div class="rad-col-md-2 rad-col-lg-2 rad-text-lg-end">
                <button class="uif-btn uif-btn-outline-neutral uif-w-full" id="ms-filter-reset">
                    <span class="rad-me-1" data-uif-icon="rotate-counter-clockwise" aria-hidden="true"></span>Reset
                </button>
            </div>
        </div>
    </div>
</div>

<div class="uif-card">
    <div class="uif-card-body">
        <div class="uif-table-scroll">
            <table class="uif-table rad-table-hover rad-align-middle" id="ms-table">
                <thead>
                    <tr>
                        <th>Microservicelet</th>
                        <th>Status</th>
                        <th>Type</th>
                        <th>Scope</th>
                        <th>SaaS</th>
                        <th>User Roles</th>
                        <th>Template</th>
                        <th>Default Route</th>
                        <th class="uif-text-center">Details</th>
                    </tr>
                </thead>
                <tbody>
                <?php foreach ($microservices as $ms): ?>
                    <?php
                        $routeLink = '<span class="uif-text-muted uif-text-sm">Not configured</span>';
                        if (!empty($ms['s_default_route_id'])) {
                            $routeRow = $this->runData['db']->select('s_msroute', ['id' => $ms['s_default_route_id']], true);
                            if (!empty($routeRow)) {
                                $routeName = htmlspecialchars($routeRow[0]['s_name']);
                                $routeUid = htmlspecialchars($routeRow[0]['uid']);
                                $routeId = (int)$routeRow[0]['id'];
                                $routeLink = '<a href="' . $this->runData['route']['rad_admin_url'] . '/route/detail/' . $routeRow[0]['uid'] . '">' . $routeName . '</a>'
                                    . '<div class="uif-text-muted uif-text-sm">ID: ' . $routeId . ' · UID: ' . $routeUid . '</div>';
                            }
                        }
                        $searchBlob = htmlspecialchars($ms['search_blob'], ENT_QUOTES, 'UTF-8');
                        $uidPreview = $ms['uid'] ? substr($ms['uid'], 0, 12) : 'n/a';
                    ?>
                    <tr
                        data-status="<?php echo $ms['status_meta']['slug']; ?>"
                        data-scope="<?php echo htmlspecialchars($ms['scope_slug']); ?>"
                        data-saas="<?php echo htmlspecialchars($ms['saas_slug']); ?>"
                        data-binding="<?php echo $ms['has_bindings'] ? 'bound' : 'legacy'; ?>"
                        data-search="<?php echo $searchBlob; ?>"
                    >
                        <td>
                            <div class="rad-fw-semibold"><?php echo htmlspecialchars($ms['s_name']); ?></div>
                            <div class="uif-text-muted uif-text-sm">ID: <?php echo $ms['id']; ?> &middot; UID: <?php echo htmlspecialchars($uidPreview); ?>...</div>
                        </td>
                        <td>
                            <span class="uif-badge rad-bg-<?php echo $ms['status_meta']['badge']; ?>">
                                <?php echo $ms['status_meta']['label']; ?>
                            </span>
                        </td>
                        <td>
                            Dynamic (DYN)
                        </td>
                        <td>
                            <?php if ($ms['scope_slug'] === 'private'): ?>
                                <span class="uif-badge uif-bg-surface uif-text-success"><span class="rad-me-1" data-uif-icon="lock" aria-hidden="true"></span>Private</span>
                            <?php else: ?>
                                <span class="uif-badge uif-bg-surface uif-text-info"><span class="rad-me-1" data-uif-icon="unlock" aria-hidden="true"></span>Public</span>
                            <?php endif; ?>
                        </td>
                        <td>
                            <?php if ($ms['saas_slug'] === 'saas'): ?>
                                <span class="uif-badge rad-bg-primary-subtle uif-text-primary"><span class="rad-me-1" data-uif-icon="check-circle" aria-hidden="true"></span>Enabled</span>
                            <?php else: ?>
                                <span class="uif-badge rad-bg-secondary-subtle uif-text-muted"><span class="rad-me-1" data-uif-icon="ban" aria-hidden="true"></span>Disabled</span>
                            <?php endif; ?>
                        </td>
                        <td>
                            <?php if ($ms['has_bindings']): ?>
                                <span class="uif-badge rad-bg-info rad-text-dark">Bindings active</span>
                            <?php else: ?>
                                <span class="uif-badge rad-bg-warning rad-text-dark">Legacy roles</span>
                            <?php endif; ?>
                        </td>
                        <td><?php echo htmlspecialchars($ms['s_tpl_name'] ?: 'Default'); ?></td>
                        <td>
                            <?php echo $routeLink; ?>
                            <?php if (empty($ms['s_default_route_id'])) { ?>
                                <div><span class="uif-badge rad-bg-warning rad-text-dark">Missing default route</span></div>
                            <?php } ?>
                        </td>
                        <td class="uif-text-center">
                            <a href="<?php echo $this->runData['route']['rad_admin_url'] . '/microservice/detail/' . $ms['uid']; ?>" class="uif-btn uif-btn-sm uif-btn-outline-neutral" title="View details">
                                <span data-uif-icon="eye" aria-hidden="true"></span>
                            </a>
                        </td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        <div class="uif-flex uif-justify-between uif-items-center uif-flex-wrap uif-gap-2 uif-mt-3">
            <div class="uif-text-sm uif-text-muted" id="ms-page-summary"></div>
            <div class="uif-flex uif-items-center uif-gap-2">
                <label for="ms-page-size" class="uif-label uif-text-sm rad-mb-0">Rows</label>
                <select class="uif-input rad-form-select-sm" id="ms-page-size" style="width: auto;" data-pref="<?php echo $perPagePref; ?>">
                    <?php foreach ([10, 25, 50, 100, 200] as $size) { ?>
                        <option value="<?php echo $size; ?>" <?php echo $perPagePref === $size ? 'selected' : ''; ?>><?php echo $size; ?></option>
                    <?php } ?>
                </select>
                <div class="rad-btn-group rad-btn-group-sm" role="group">
                    <button class="uif-btn uif-btn-outline-neutral" id="ms-page-prev">Prev</button>
                    <button class="uif-btn uif-btn-outline-neutral" id="ms-page-next">Next</button>
                </div>
            </div>
        </div>
    </div>
</div>
<?php } else { ?>
<div class="rad-my-5 rad-py-5 uif-text-center">
    <img src="<?php echo $this->runData['route']['rad_assets_url']; ?>/img/no-ms.svg" alt="No microservice available." height="200">
    <h2 class="rad-h4 uif-mt-3 uif-text-center">There is no Microservicelet available.</h2>
    <a href="<?php echo $this->runData['route']['rad_admin_url']; ?>/microservice/add" class="uif-btn rad-btn-primary uif-mt-3"><span class="rad-me-1" data-uif-icon="plus-circle" aria-hidden="true"></span> Add Microservicelet</a>
</div>
<?php } ?>
