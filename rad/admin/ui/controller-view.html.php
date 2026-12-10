<?php
$controllers = $this->runData['data']['controller'];
$microservice = $this->runData['data']['ms'];
$totalControllers = count($controllers);

$statusMeta = [
    '0' => ['label' => 'Inactive', 'badge' => 'info', 'slug' => 'inactive'],
    '1' => ['label' => 'Active', 'badge' => 'success', 'slug' => 'active'],
    '2' => ['label' => 'Archived', 'badge' => 'danger', 'slug' => 'archived'],
    '3' => ['label' => 'Suspended', 'badge' => 'warning', 'slug' => 'suspended'],
];

$activeCount = 0;
$logicCount = 0;
$dataCount = 0;

foreach ($controllers as &$controller) {
    $meta = $statusMeta[$controller['livestatus']] ?? $statusMeta['0'];
    $controller['status_meta'] = $meta;
    if ($meta['slug'] === 'active') {
        $activeCount++;
    }

    $typeSlug = strtolower($controller['s_type'] ?? 'bl');
    $controller['type_slug'] = $typeSlug;
    if ($typeSlug === 'bl') {
        $logicCount++;
    } else {
        $dataCount++;
    }

    $controller['search_blob'] = strtolower(
        trim($controller['s_name'] . ' ' . ($controller['s_description'] ?? '') . ' ' . $controller['uid'] . ' ' . $controller['id'])
    );
}
unset($controller);

if ($totalControllers > 0) {
?>
<div class="uif-flex uif-justify-between uif-items-center uif-flex-wrap uif-gap-2 uif-mb-3">
    <div class="uif-text-muted uif-text-sm">
        Showing <span id="controller-visible-count"><?php echo $totalControllers; ?></span> of <?php echo $totalControllers; ?> items
    </div>
    <div class="rad-btn-group">
        <a href="<?php echo $this->runData['route']['rad_admin_url']; ?>/microservice/detail/<?php echo $microservice['uid']; ?>" class="uif-btn uif-btn-outline-neutral">
            <span data-uif-icon="arrow-left" aria-hidden="true"></span> Microservicelet Overview
        </a>
        <a href="<?php echo $this->runData['route']['rad_admin_url']; ?>/controller/add/<?php echo $microservice['uid']; ?>" class="uif-btn rad-btn-primary">
            <span class="rad-me-1" data-uif-icon="plus-circle" aria-hidden="true"></span>Add Business Class / Data Model
        </a>
    </div>
</div>

<div class="uif-text-muted uif-text-sm uif-mb-3">
    Microservicelet: <?php echo htmlspecialchars($microservice['s_name']); ?> (ID: <?php echo (int)$microservice['id']; ?> · UID: <?php echo htmlspecialchars($microservice['uid']); ?>)
</div>

<div class="uif-form-grid-12 rad-grid rad-g-3 uif-mb-3">
    <div class="rad-col-md-3">
        <div class="uif-card rad-h-full controller-metric-card">
            <div class="uif-card-body">
                <div class="uif-text-muted rad-text-uppercase uif-text-sm">Total</div>
                <div class="rad-display-6 rad-fw-semibold"><?php echo $totalControllers; ?></div>
                <div class="uif-text-sm uif-text-muted">Business Classes & Data Models in <?php echo htmlspecialchars($microservice['s_name']); ?></div>
            </div>
        </div>
    </div>
    <div class="rad-col-md-3">
        <div class="uif-card rad-h-full controller-metric-card">
            <div class="uif-card-body">
                <div class="uif-text-muted rad-text-uppercase uif-text-sm">Active</div>
                <div class="rad-display-6 rad-fw-semibold uif-text-success"><?php echo $activeCount; ?></div>
                <div class="uif-text-sm uif-text-muted">Currently live</div>
            </div>
        </div>
    </div>
    <div class="rad-col-md-3">
        <div class="uif-card rad-h-full controller-metric-card">
            <div class="uif-card-body">
                <div class="uif-text-muted rad-text-uppercase uif-text-sm">Business Classes</div>
                <div class="rad-display-6 rad-fw-semibold uif-text-primary"><?php echo $logicCount; ?></div>
                <div class="uif-text-sm uif-text-muted">Business logic classes</div>
            </div>
        </div>
    </div>
    <div class="rad-col-md-3">
        <div class="uif-card rad-h-full controller-metric-card">
            <div class="uif-card-body">
                <div class="uif-text-muted rad-text-uppercase uif-text-sm">Data Models</div>
                <div class="rad-display-6 rad-fw-semibold uif-text-info"><?php echo $dataCount; ?></div>
                <div class="uif-text-sm uif-text-muted">Schema-driven data models</div>
            </div>
        </div>
    </div>
</div>

<div class="uif-card uif-mb-3">
    <div class="uif-card-body">
        <div class="uif-form-grid-12 rad-grid rad-g-3 uif-items-end">
            <div class="rad-col-lg-4">
                <label for="controller-filter-search" class="uif-label">Search</label>
                <input type="text" class="uif-input" id="controller-filter-search" placeholder="Name, UID, description...">
            </div>
            <div class="rad-col-md-2">
                <label for="controller-filter-status" class="uif-label">Status</label>
                <select class="uif-input" id="controller-filter-status">
                    <option value="">All</option>
                    <option value="active">Active</option>
                    <option value="inactive">Inactive</option>
                    <option value="archived">Archived</option>
                    <option value="suspended">Suspended</option>
                </select>
            </div>
            <div class="rad-col-md-2">
                <label for="controller-filter-type" class="uif-label">Type</label>
                <select class="uif-input" id="controller-filter-type">
                    <option value="">All</option>
                    <option value="bl">Business Class</option>
                    <option value="dm">Data Model</option>
                </select>
            </div>
            <div class="rad-col-md-2 rad-text-md-end">
                <button class="uif-btn uif-btn-outline-neutral uif-w-full" id="controller-filter-reset">
                    <span class="rad-me-1" data-uif-icon="rotate-counter-clockwise" aria-hidden="true"></span>Reset
                </button>
            </div>
        </div>
    </div>
</div>

<div class="uif-card">
    <div class="uif-card-body">
        <div class="uif-table-scroll">
            <table class="uif-table rad-align-middle" id="controller-table">
                <thead>
                    <tr>
                        <th>Business Class / Data Model</th>
                        <th>Status</th>
                        <th>Type</th>
                        <th>Description</th>
                        <th class="uif-text-center">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($controllers as $controller): ?>
                        <tr
                            data-status="<?php echo $controller['status_meta']['slug']; ?>"
                            data-type="<?php echo htmlspecialchars($controller['type_slug']); ?>"
                            data-search="<?php echo htmlspecialchars($controller['search_blob'], ENT_QUOTES, 'UTF-8'); ?>"
                        >
                            <td>
                                <div class="rad-fw-semibold">
                                    <a href="<?php echo $this->runData['route']['rad_admin_url']; ?>/controller/detail/<?php echo $controller['uid']; ?>">
                                        <?php echo htmlspecialchars($controller['s_name']); ?>
                                    </a>
                                </div>
                                <div class="uif-text-muted uif-text-sm">ID: <?php echo $controller['id']; ?> &middot; UID: <?php echo htmlspecialchars(substr($controller['uid'], 0, 12)); ?>...</div>
                            </td>
                            <td>
                                <span class="uif-badge rad-bg-<?php echo $controller['status_meta']['badge']; ?>">
                                    <?php echo $controller['status_meta']['label']; ?>
                                </span>
                            </td>
                            <td>
                                <?php if ($controller['type_slug'] === 'bl'): ?>
                                    <span class="uif-badge rad-bg-primary-subtle uif-text-primary"><span class="rad-me-1" data-uif-icon="code" aria-hidden="true"></span>Business</span>
                                <?php else: ?>
                                    <span class="uif-badge rad-bg-info-subtle uif-text-info"><span class="rad-me-1" data-uif-icon="table" aria-hidden="true"></span>Data</span>
                                <?php endif; ?>
                            </td>
                            <td class="uif-text-sm uif-text-muted">
                                <?php echo $controller['s_description'] ? htmlspecialchars($controller['s_description']) : '—'; ?>
                            </td>
                            <td class="uif-text-center">
                                <div class="rad-btn-group rad-btn-group-sm" role="group">
                                    <a href="<?php echo $this->runData['route']['rad_admin_url']; ?>/controller/detail/<?php echo $controller['uid']; ?>" class="uif-btn uif-btn-outline-neutral" title="View details">
                                        <span data-uif-icon="eye" aria-hidden="true"></span>
                                    </a>
                                    <?php if ($controller['type_slug'] === 'bl'): ?>
                                        <a href="<?php echo $this->runData['route']['rad_admin_url']; ?>/controller/code/<?php echo $microservice['uid']; ?>/<?php echo $controller['s_name']; ?>" class="uif-btn uif-btn-outline-primary" title="Edit code">
                                            <span data-uif-icon="code" aria-hidden="true"></span>
                                        </a>
                                    <?php else: ?>
                                        <a href="<?php echo $this->runData['route']['rad_admin_url']; ?>/controller/viewschema/<?php echo $controller['uid']; ?>/<?php echo $microservice['uid']; ?>" class="uif-btn uif-btn-outline-primary" title="View schema">
                                            <span data-uif-icon="org-chart" aria-hidden="true"></span>
                                        </a>
                                    <?php endif; ?>
                                    <a href="<?php echo $this->runData['route']['rad_admin_url']; ?>/controller/edit/<?php echo $controller['uid']; ?>/<?php echo $microservice['uid']; ?>" class="uif-btn uif-btn-outline-success" title="Edit controller">
                                        <span data-uif-icon="pencil" aria-hidden="true"></span>
                                    </a>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
<?php } else { ?>
<div class="rad-my-5 rad-py-5 uif-text-center">
    <img src="<?php echo $this->runData['route']['rad_assets_url']; ?>/img/no-controller.svg" alt="No controller created." height="200">
    <h2 class="rad-h4 uif-mt-3 uif-text-center">There is no controller available.</h2>
    <a href="<?php echo $this->runData['route']['rad_admin_url']; ?>/controller/add/<?php echo $microservice['uid']; ?>" class="uif-btn rad-btn-primary uif-mt-3"><span class="rad-me-1" data-uif-icon="plus-circle" aria-hidden="true"></span> Add Controller</a>
    <a href="<?php echo $this->runData['route']['rad_admin_url']; ?>/microservice/view" class="uif-btn uif-btn-outline-neutral uif-mt-3"><span data-uif-icon="arrow-left" aria-hidden="true"></span> Back to Microservicelets</a>
</div>
<?php } ?>
