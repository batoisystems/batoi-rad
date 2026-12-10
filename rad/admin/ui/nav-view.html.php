<?php
$navsets = $this->runData['data']['navsets'] ?? [];
$selectedNavsetId = (int)($this->runData['data']['selected_navset'] ?? 0);
$navitems = $this->runData['data']['navitems'] ?? [];
$locations = $this->runData['data']['locations'] ?? [];
$scopes = $this->runData['data']['scopes'] ?? [];
$microservices = $this->runData['data']['microservices'] ?? [];
$roles = $this->runData['data']['roles'] ?? [];
$filters = $this->runData['data']['filters'] ?? ['q' => ''];
$roleMap = [];
foreach ($roles as $roleRow) {
    $roleMap[(int)$roleRow['id']] = $roleRow['s_role_name'] ?? ('Role #' . $roleRow['id']);
}
$selectedNavset = null;
foreach ($navsets as $candidate) {
    if ((int)$candidate['id'] === $selectedNavsetId) {
        $selectedNavset = $candidate;
        break;
    }
}
$navItemById = [];
foreach ($navitems as $item) {
    $navItemById[(int)$item['id']] = $item;
}
$radUrl = $this->runData['route']['rad_admin_url'];
?>

<div id="nav-admin-app"
     data-navset="<?php echo $selectedNavsetId; ?>"
     data-navset-save="<?php echo htmlspecialchars($radUrl . '/nav/savenavset'); ?>"
     data-navset-delete="<?php echo htmlspecialchars($radUrl . '/nav/deletenavset'); ?>"
     data-navset-order="<?php echo htmlspecialchars($radUrl . '/nav/sortnavsets'); ?>"
     data-item-save="<?php echo htmlspecialchars($radUrl . '/nav/saveitem'); ?>"
     data-item-archive="<?php echo htmlspecialchars($radUrl . '/nav/archive'); ?>"
     data-item-activate="<?php echo htmlspecialchars($radUrl . '/nav/activate'); ?>"
     data-item-order="<?php echo htmlspecialchars($radUrl . '/nav/saveorder'); ?>"
     data-view-base="<?php echo htmlspecialchars($radUrl . '/nav/view'); ?>">

    <div class="uif-form-grid-12 rad-grid rad-g-4">
        <div class="rad-col-lg-4">
                <div class="uif-card rad-h-full uif-shadow-sm">
                    <div class="rad-card-header uif-flex uif-justify-between uif-items-center">
                        <div>
                            <h5 class="rad-mb-0">Navigation Sets</h5>
                            <span class="uif-text-muted uif-text-sm">Drag to reorder • Group menus</span>
                        </div>
                        <button class="uif-btn uif-btn-sm rad-btn-primary" id="navset-add-btn" data-rad-open data-rad-target="#navsetModal">
                            <span data-uif-icon="plus-circle" aria-hidden="true"></span> Add
                        </button>
                    </div>
                    <div class="uif-card-body uif-p-0">
                        <div class="uif-p-3 rad-border-bottom">
                            <form class="uif-flex uif-gap-2" method="get" action="<?php echo $radUrl; ?>/nav/view">
                                <div class="uif-input-group rad-input-group-sm">
                                    <span class="uif-input-group-addon"><span data-uif-icon="search" aria-hidden="true"></span></span>
                                    <input aria-label="Search Navigation sets" type="text" name="q" class="uif-input" placeholder="Search nav set" value="<?php echo htmlspecialchars($filters['q'] ?? ''); ?>">
                                </div>
                                <?php if (!empty($filters['q'])) { ?>
                                    <a href="<?php echo $radUrl; ?>/nav/view" class="uif-btn uif-btn-outline-neutral uif-btn-sm">Reset</a>
                                <?php } ?>
                            </form>
                        </div>
                        <?php if (empty($navsets)) { ?>
                            <div class="uif-p-4 uif-text-center uif-text-muted">
                                <p class="uif-mb-2 rad-fw-semibold">No Navigation Sets yet.</p>
                                <button class="uif-btn uif-btn-sm rad-btn-primary" id="navset-add-btn-empty" data-rad-open data-rad-target="#navsetModal">
                                    <span class="rad-me-1" data-uif-icon="plus-circle" aria-hidden="true"></span>Add Navigation Set
                            </button>
                        </div>
                    <?php } else { ?>
                        <div class="rad-list-group rad-list-group-flush navset-list">
<?php foreach ($navsets as $navset) {
                                $isSelected = (int)$navset['id'] === $selectedNavsetId;
                                $rolesAssigned = array_filter(array_map(static fn($roleId) => $roleMap[$roleId] ?? ('Role #' . $roleId), $navset['access_roles'] ?? []));
                                ?>
                                <div class="rad-list-group-item navset-row uif-flex uif-justify-between uif-items-center <?php echo $isSelected ? 'active' : ''; ?>" draggable="true" data-navset-id="<?php echo (int)$navset['id']; ?>">
                                    <div class="uif-flex uif-items-start">
                                        <div class="rad-me-2 uif-text-muted drag-handle" style="cursor:grab;"><span data-uif-icon="drag" aria-hidden="true"></span></div>
                                        <div>
                                            <div class="rad-fw-semibold"><?php echo htmlspecialchars($navset['s_name'] ?? 'Untitled'); ?></div>
                                            <?php if (!empty($rolesAssigned)) { ?>
                                                <div class="uif-text-sm rad-opacity-75">
                                                    <span class="rad-me-1" data-uif-icon="users" aria-hidden="true"></span><?php echo htmlspecialchars(implode(', ', $rolesAssigned)); ?>
                                                </div>
                                            <?php } ?>
                                        </div>
                                    </div>
                                    <div class="rad-btn-group rad-btn-group-sm">
                                        <a href="<?php echo htmlspecialchars($radUrl . '/nav/view/' . $navset['id']); ?>" class="uif-btn uif-btn-outline-neutral<?php echo $isSelected ? ' active' : ''; ?>">
                                            <span data-uif-icon="eye" aria-hidden="true"></span>
                                        </a>
                                        <button class="uif-btn uif-btn-outline-neutral navset-edit"
                                                data-rad-open
                                                data-rad-target="#navsetModal"
                                                data-navset="<?php echo htmlspecialchars(json_encode($navset, JSON_UNESCAPED_UNICODE), ENT_QUOTES, 'UTF-8'); ?>">
                                            <span data-uif-icon="pencil" aria-hidden="true"></span>
                                        </button>
                                    </div>
                                </div>
                            <?php } ?>
                        </div>
                    <?php } ?>
                </div>
            </div>
        </div>
        <div class="rad-col-lg-8">
            <?php if (!$selectedNavset) { ?>
                <div class="uif-card uif-shadow-sm">
                    <div class="uif-card-body uif-text-center uif-text-muted rad-py-5">
                        <p class="uif-mb-2 rad-fw-semibold">Select or create a nav set to configure entries.</p>
                        <p class="rad-mb-0">Nav sets define where menus render and who can see them.</p>
                    </div>
                </div>
            <?php } else { ?>
                <div class="uif-card uif-shadow-sm uif-mb-4">
                    <div class="uif-card-body">
                        <div class="uif-flex uif-justify-between uif-items-center uif-flex-wrap uif-gap-2">
                            <div>
                                <h5 class="uif-mb-1"><?php echo htmlspecialchars($selectedNavset['s_name']); ?></h5>
                                <div class="uif-text-muted uif-text-sm">
                                    <span><span class="rad-me-1" data-uif-icon="hash" aria-hidden="true"></span>ID <?php echo (int)$selectedNavset['id']; ?></span>
                                </div>
                            </div>
                            <div class="rad-btn-group">
                                <button class="uif-btn uif-btn-outline-neutral navset-edit"
                                        data-rad-open
                                        data-rad-target="#navsetModal"
                                        data-navset="<?php echo htmlspecialchars(json_encode($selectedNavset, JSON_UNESCAPED_UNICODE), ENT_QUOTES, 'UTF-8'); ?>">
                                    <span data-uif-icon="edit" aria-hidden="true"></span> Edit Nav Set
                                </button>
                                <button class="uif-btn uif-btn-outline-danger navset-delete" data-navset-id="<?php echo (int)$selectedNavset['id']; ?>">
                                    <span data-uif-icon="archive" aria-hidden="true"></span> Archive
                                </button>
                            </div>
                        </div>
                        <?php if (!empty($selectedNavset['s_description'])) { ?>
                            <p class="uif-mt-3 rad-mb-0"><?php echo nl2br(htmlspecialchars($selectedNavset['s_description'])); ?></p>
                        <?php } ?>
                    </div>
                </div>

                <div class="uif-card uif-shadow-sm">
                    <div class="rad-card-header uif-flex uif-justify-between uif-items-center uif-flex-wrap uif-gap-2">
                        <div>
                            <h5 class="rad-mb-0">Navigation Items</h5>
                            <span class="uif-text-muted uif-text-sm">Drag to reorder. Items inherit nav set scope &amp; roles unless overridden.</span>
                        </div>
                        <div class="rad-btn-group">
                            <button class="uif-btn uif-btn-sm uif-btn-outline-neutral" id="navitem-refresh"><span data-uif-icon="repeat" aria-hidden="true"></span> Refresh</button>
                            <button class="uif-btn uif-btn-sm rad-btn-primary" id="navitem-add-btn" data-rad-open data-rad-target="#navitemModal">
                                <span data-uif-icon="plus-circle" aria-hidden="true"></span> Add Item
                            </button>
                        </div>
                    </div>
                    <div class="uif-card-body uif-p-0">
                        <?php if (empty($navitems)) { ?>
                            <div class="uif-p-4 uif-text-center uif-text-muted">
                                No menu entries yet. Add your first link or route.
                            </div>
                        <?php } else { ?>
                            <div class="uif-table-scroll">
                                <table class="uif-table rad-table-hover rad-align-middle rad-mb-0">
                                    <thead class="rad-table-head">
                                    <tr>
                                        <th style="width:35%">Label</th>
                                        <th>Destination</th>
                                        <th>Parent</th>
                                        <th class="uif-text-right">Actions</th>
                                    </tr>
                                    </thead>
                                    <tbody id="nav-items-body">
                                    <?php foreach ($navitems as $item) {
                                        $isInactive = $item['livestatus'] !== '1';
                                        $parentLabel = '';
                                        $parentId = $item['s_parent_nav_id'] ?? ($item['s_parent_id'] ?? 0);
                                        if (!empty($parentId) && isset($navItemById[(int)$parentId])) {
                                            $parentLabel = $navItemById[(int)$parentId]['s_name'] ?? ('#' . $parentId);
                                        }
                                        ?>
                                        <tr data-id="<?php echo (int)$item['id']; ?>" draggable="true" class="<?php echo $isInactive ? 'rad-table-secondary' : ''; ?>">
                                            <td>
                                                <div class="rad-fw-semibold"><?php echo htmlspecialchars($item['s_name']); ?></div>
                                                <div class="uif-text-muted uif-text-sm">#<?php echo (int)$item['id']; ?></div>
                                            </td>
                                            <td>
                                                <div class="rad-text-truncate" style="max-width:240px;"><?php echo htmlspecialchars($item['s_href']); ?></div>
                                                <div class="uif-text-sm uif-text-muted"><?php echo htmlspecialchars(strtoupper($item['s_target'] ?? '_self')); ?> · <?php echo htmlspecialchars(ucfirst($item['s_device'] ?? 'all')); ?></div>
                                            </td>
                                            <td><?php echo $parentLabel ? htmlspecialchars($parentLabel) : '<span class="uif-text-muted">None</span>'; ?></td>
                                            <td class="uif-text-right">
                                                <div class="rad-btn-group rad-btn-group-sm">
                                                    <button class="uif-btn uif-btn-outline-neutral navitem-edit"
                                                            data-rad-open
                                                            data-rad-target="#navitemModal"
                                                            data-navitem="<?php echo htmlspecialchars(json_encode($item, JSON_UNESCAPED_UNICODE), ENT_QUOTES, 'UTF-8'); ?>">
                                                        <span data-uif-icon="pencil" aria-hidden="true"></span>
                                                    </button>
                                                    <?php if ($isInactive) { ?>
                                                        <button class="uif-btn uif-btn-outline-success navitem-activate" data-nav-id="<?php echo (int)$item['id']; ?>">
                                                            <span data-uif-icon="check-circle" aria-hidden="true"></span>
                                                        </button>
                                                    <?php } else { ?>
                                                        <button class="uif-btn uif-btn-outline-danger navitem-archive" data-nav-id="<?php echo (int)$item['id']; ?>">
                                                            <span data-uif-icon="archive" aria-hidden="true"></span>
                                                        </button>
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
            <?php } ?>
        </div>
    </div>
</div>

<!-- Nav Set Modal -->
<dialog class="rad-dialog" id="navsetModal" aria-labelledby="navsetModalTitle">
    <div class="rad-dialog-panel rad-dialog-lg">
        <div class="rad-dialog-content">
            <form id="navset-form">
                <div class="rad-dialog-header">
                    <h5 class="rad-dialog-title" id="navsetModalTitle">Navigation Set</h5>
                    <button type="button" class="rad-close" data-rad-close aria-label="Close"><span data-uif-icon="close" aria-hidden="true"></span></button>
                </div>
                <div class="uif-modal-body">
                    <input type="hidden" name="navset_id" id="navset-id">
                    <div class="uif-form-grid-12 rad-grid rad-g-3">
                        <div class="rad-col-md-6">
                            <label for="navset-name" class="uif-label">Display name</label>
                            <input type="text" class="uif-input" name="s_name" id="navset-name" required maxlength="255">
                        </div>
                        <div class="rad-col-md-6">
                            <label for="navset-ms" class="uif-label">Link to Microservicelet (optional)</label>
                            <select class="uif-input" name="s_ms_id" id="navset-ms">
                                <option value="0">None (global/standalone)</option>
                                <?php foreach ($microservices as $ms) { ?>
                                    <option value="<?php echo (int)$ms['id']; ?>"><?php echo htmlspecialchars($ms['s_name']); ?></option>
                                <?php } ?>
                            </select>
                            <div class="rad-field-help">Nav sets can stand alone or attach to a microservicelet.</div>
                        </div>
                        <div class="uif-col-12">
                            <label for="navset-description" class="uif-label">Description</label>
                            <textarea class="uif-input" name="s_description" id="navset-description" rows="3"></textarea>
                            <div class="rad-field-help">Optional notes for this navigation set.</div>
                        </div>
                        <div class="uif-col-12" id="navset-role-wrapper">
                            <label class="uif-label">Roles (visibility)</label>
                            <div class="uif-border uif-rounded uif-p-2" style="max-height: 180px; overflow-y: auto;">
                                <?php foreach ($roles as $roleRow) { ?>
                                    <div class="rad-form-check">
                                        <input class="rad-form-check-input navset-role-check" type="checkbox" value="<?php echo (int)$roleRow['id']; ?>" id="navset-role-<?php echo (int)$roleRow['id']; ?>">
                                        <label class="rad-form-check-label" for="navset-role-<?php echo (int)$roleRow['id']; ?>">
                                            <?php echo htmlspecialchars($roleRow['s_role_name']); ?>
                                        </label>
                                    </div>
                                <?php } ?>
                            </div>
                            <div class="rad-field-help">Leave empty for public visibility.</div>
                        </div>
                    </div>
                </div>
                <div class="rad-dialog-footer">
                    <button type="button" class="uif-btn uif-btn-outline-neutral" data-rad-close>Cancel</button>
                    <button type="submit" class="uif-btn rad-btn-primary">Save Nav Set</button>
                </div>
            </form>
        </div>
    </div>
</dialog>

<!-- Nav Item Modal -->
<dialog class="rad-dialog" id="navitemModal" aria-labelledby="navitemModalTitle">
    <div class="rad-dialog-panel rad-dialog-lg">
        <div class="rad-dialog-content">
            <form id="navitem-form">
                <div class="rad-dialog-header">
                    <h5 class="rad-dialog-title" id="navitemModalTitle">Nav Item</h5>
                    <button type="button" class="rad-close" data-rad-close aria-label="Close"><span data-uif-icon="close" aria-hidden="true"></span></button>
                </div>
                <div class="uif-modal-body">
                    <input type="hidden" name="nav_id" id="navitem-id">
                    <input type="hidden" name="s_navset_id" id="navitem-navset-id" value="<?php echo $selectedNavsetId; ?>">
                    <div class="uif-form-grid-12 rad-grid rad-g-3">
                        <div class="rad-col-md-6">
                            <label for="navitem-name" class="uif-label">Label</label>
                            <input type="text" class="uif-input" name="s_name" id="navitem-name" required maxlength="255">
                        </div>
                        <div class="rad-col-md-6">
                            <label for="navitem-href" class="uif-label">Destination URL / Route</label>
                            <input type="text" class="uif-input" name="s_href" id="navitem-href" required maxlength="512">
                            <div class="rad-field-help">Supports absolute URLs or RAD routes. For SaaS, include the slug segment at runtime.</div>
                            <div class="rad-field-help uif-text-sm uif-text-muted">
                                Examples: Platform DYN: <code>/ms_name/route_name</code> • Workspace DYN: <code>/{workspace_prefix}/{space_slug}/ms_name/route_name</code>
                            </div>
                        </div>
                        <div class="rad-col-md-4">
                            <label for="navitem-icon" class="uif-label">Icon</label>
                            <input type="text" class="uif-input" name="s_icon" id="navitem-icon" maxlength="120" placeholder="home">
                        </div>
                        <div class="rad-col-md-4">
                            <label for="navitem-target" class="uif-label">Target</label>
                            <select class="uif-input" name="s_target" id="navitem-target">
                                <option value="_self">Same tab</option>
                                <option value="_blank">New tab</option>
                                <option value="_parent">Parent frame</option>
                                <option value="_top">Top frame</option>
                            </select>
                        </div>
                        <div class="rad-col-md-4">
                            <label for="navitem-device" class="uif-label">Device visibility</label>
                            <select class="uif-input" name="s_device" id="navitem-device">
                                <option value="all">All devices</option>
                                <option value="desktop">Desktop</option>
                                <option value="mobile">Mobile</option>
                            </select>
                        </div>
                        <div class="rad-col-md-6">
                            <label for="navitem-parent" class="uif-label">Parent item</label>
                            <select class="uif-input" name="s_parent_nav_id" id="navitem-parent">
                                <option value="0">None</option>
                                <?php foreach ($navitems as $item) { ?>
                                    <option value="<?php echo (int)$item['id']; ?>" data-nav-name="<?php echo htmlspecialchars($item['s_name']); ?>">
                                        <?php echo htmlspecialchars($item['s_name']); ?>
                                    </option>
                                <?php } ?>
                            </select>
                        </div>
                        <div class="rad-col-md-6">
                            <label for="navitem-badge" class="uif-label">Badge label</label>
                            <input type="text" class="uif-input" name="s_badge" id="navitem-badge" maxlength="64" placeholder="New">
                        </div>
                        <div class="uif-col-12">
                            <label for="navitem-meta-title" class="uif-label">Link title</label>
                            <input type="text" class="uif-input" name="s_meta_title" id="navitem-meta-title" maxlength="255" placeholder="Tooltip or accessibility label">
                        </div>
                        <div class="uif-col-12">
                            <label for="navitem-meta" class="uif-label">Optional metadata (JSON)</label>
                            <input type="text" class="uif-input" name="s_meta" id="navitem-meta" maxlength="255" placeholder='{\"ga\":\"nav_home\",\"pill\":\"new\"}'>
                            <div class="rad-field-help">For theme/UI hooks or analytics. Leave blank if not needed.</div>
                        </div>
                    </div>
                </div>
            <div class="rad-dialog-footer">
                <button type="button" class="uif-btn uif-btn-outline-neutral" data-rad-close>Cancel</button>
                <button type="submit" class="uif-btn rad-btn-primary">Save Item</button>
                </div>
            </form>
        </div>
    </div>
</dialog>
