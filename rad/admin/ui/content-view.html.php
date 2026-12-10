<?php
$content = $this->runData['data']['content'];
$stats = $this->runData['data']['content_stats'] ?? ['total' => 0, 'active' => 0, 'archived' => 0, 'static' => 0, 'journal' => 0, 'common' => 0];
$radAdminUrl = $this->runData['route']['rad_admin_url'];
$filters = $this->runData['data']['filters'] ?? ['q' => '', 'status' => '', 'type' => ''];
$perPagePref = (int)($this->runData['data']['per_page_pref'] ?? 25);
?>

<?php if ($stats['total'] === 0): ?>
<div class="uif-text-center rad-py-5">
    <span class="uif-text-muted" data-uif-icon="file-text" style="font-size: 6rem;" aria-hidden="true"></span>
    <p class="rad-lead uif-mt-3">No content blocks yet. Create your first one to reuse across microservicelets.</p>
    <a href="<?php echo $radAdminUrl; ?>/content/add" class="uif-btn rad-btn-primary">
        <span class="rad-me-1" data-uif-icon="plus-circle" aria-hidden="true"></span>Add Content Block
    </a>
</div>
<?php else: ?>
    <div class="uif-flex uif-justify-between uif-items-center uif-flex-wrap uif-gap-2 uif-mb-3">
        <div class="uif-text-muted uif-text-sm">
            Showing <span id="content-visible-count"><?php echo $stats['total']; ?></span> of <?php echo $stats['total']; ?> blocks
        </div>
        <a href="<?php echo $radAdminUrl; ?>/content/add" class="uif-btn rad-btn-primary">
            <span class="rad-me-1" data-uif-icon="plus-circle" aria-hidden="true"></span>Add Content Block
        </a>
    </div>

    <div class="uif-form-grid-12 rad-grid rad-g-3 uif-mb-3">
        <div class="rad-col-md-3">
            <div class="uif-card rad-h-full uif-shadow-sm content-metric-card">
                <div class="uif-card-body">
                    <div class="uif-text-muted rad-text-uppercase uif-text-sm">Total</div>
                    <div class="rad-display-6 rad-fw-semibold"><?php echo $stats['total']; ?></div>
                    <div class="uif-text-muted uif-text-sm">Content blocks</div>
                </div>
            </div>
        </div>
        <div class="rad-col-md-3">
            <div class="uif-card rad-h-full uif-shadow-sm content-metric-card">
                <div class="uif-card-body">
                    <div class="uif-text-muted rad-text-uppercase uif-text-sm">Active</div>
                    <div class="rad-display-6 rad-fw-semibold uif-text-success"><?php echo $stats['active']; ?></div>
                    <div class="uif-text-muted uif-text-sm">Currently available</div>
                </div>
            </div>
        </div>
        <div class="rad-col-md-3">
            <div class="uif-card rad-h-full uif-shadow-sm content-metric-card">
                <div class="uif-card-body">
                    <div class="uif-text-muted rad-text-uppercase uif-text-sm">Static Blocks</div>
                    <div class="rad-display-6 rad-fw-semibold uif-text-primary"><?php echo $stats['static']; ?></div>
                    <div class="uif-text-muted uif-text-sm">UI fragments</div>
                </div>
            </div>
        </div>
        <div class="rad-col-md-3">
            <div class="uif-card rad-h-full uif-shadow-sm content-metric-card">
                <div class="uif-card-body">
                    <div class="uif-text-muted rad-text-uppercase uif-text-sm">Common/Journal</div>
                    <div class="rad-display-6 rad-fw-semibold uif-text-info"><?php echo $stats['common'] + $stats['journal']; ?></div>
                    <div class="uif-text-muted uif-text-sm">Reusable entries</div>
                </div>
            </div>
        </div>
    </div>

    <div class="uif-card uif-mb-3">
        <div class="uif-card-body">
            <div class="uif-form-grid-12 rad-grid rad-g-3 uif-items-end">
                <div class="rad-col-lg-4">
                    <label for="content-filter-search" class="uif-label">Search</label>
                    <input type="text" class="uif-input" id="content-filter-search" name="q" placeholder="Title, slug, content..." value="<?php echo htmlspecialchars($filters['q']); ?>">
                </div>
                <div class="rad-col-md-2 rad-col-lg-2">
                    <label for="content-filter-status" class="uif-label">Status</label>
                    <select class="uif-input" id="content-filter-status" name="status">
                        <option value="">All</option>
                        <option value="active" <?php echo $filters['status'] === 'active' ? 'selected' : ''; ?>>Active</option>
                        <option value="archived" <?php echo $filters['status'] === 'archived' ? 'selected' : ''; ?>>Archived</option>
                    </select>
                </div>
                <div class="rad-col-md-2 rad-col-lg-2">
                    <label for="content-filter-type" class="uif-label">Type</label>
                    <select class="uif-input" id="content-filter-type" name="type">
                        <option value="">All</option>
                        <option value="i" <?php echo $filters['type'] === 'i' ? 'selected' : ''; ?>>Static</option>
                        <option value="j" <?php echo $filters['type'] === 'j' ? 'selected' : ''; ?>>Journal</option>
                        <option value="c" <?php echo $filters['type'] === 'c' ? 'selected' : ''; ?>>Common</option>
                    </select>
                </div>
                <div class="rad-col-md-2 rad-col-lg-2">
                    <label for="content-page-size" class="uif-label">Rows per page</label>
                    <select class="uif-input" id="content-page-size" data-pref="<?php echo $perPagePref; ?>">
                        <?php foreach ([10, 25, 50, 100, 200] as $size) { ?>
                            <option value="<?php echo $size; ?>" <?php echo $perPagePref === $size ? 'selected' : ''; ?>><?php echo $size; ?></option>
                        <?php } ?>
                    </select>
                </div>
                <div class="rad-col-md-2 rad-col-lg-2 rad-text-lg-end">
                    <button class="uif-btn uif-btn-outline-neutral uif-w-full" id="content-filter-reset" type="reset">
                        <span class="rad-me-1" data-uif-icon="rotate-counter-clockwise" aria-hidden="true"></span>Reset
                    </button>
                </div>
            </div>
        </div>
    </div>

    <div class="uif-card">
        <div class="uif-card-body">
            <div class="uif-table-scroll">
                <table class="uif-table rad-align-middle" id="content-table">
                    <thead>
                        <tr>
                            <th>Title</th>
                            <th>Slug</th>
                            <th>Type</th>
                            <th>Microservicelet</th>
                            <th>Updated</th>
                            <th class="uif-text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                    <?php foreach ($content as $row): ?>
                        <tr
                            data-search="<?php echo htmlspecialchars($row['search_blob']); ?>"
                            data-status="<?php echo htmlspecialchars($row['livestatus_slug']); ?>"
                            data-type="<?php echo htmlspecialchars($row['type_slug']); ?>"
                        >
                            <td>
                                <div class="rad-fw-semibold"><?php echo htmlspecialchars($row['s_title'] ?? 'Untitled'); ?></div>
                                <div class="uif-text-muted uif-text-sm">ID: <?php echo (int)($row['id'] ?? 0); ?> · UID: <?php echo htmlspecialchars($row['uid'] ?? '-'); ?></div>
                                <div class="uif-text-muted uif-text-sm">Created by <?php echo htmlspecialchars($row['created_name']); ?></div>
                            </td>
                            <td>
                                <code><?php echo htmlspecialchars($row['s_slug']); ?></code>
                            </td>
                            <td>
                                <span class="uif-badge uif-bg-surface rad-text-dark"><?php echo htmlspecialchars($row['type_label']); ?></span>
                            </td>
                            <td>
                                <?php if (!empty($row['ms_meta']['uid'])): ?>
                                    <a href="<?php echo $radAdminUrl; ?>/microservice/detail/<?php echo htmlspecialchars($row['ms_meta']['uid']); ?>" class="rad-text-decoration-none">
                                        <?php echo htmlspecialchars($row['ms_meta']['name']); ?>
                                    </a>
                                    <div class="uif-text-muted uif-text-sm">ID: <?php echo (int)($row['s_ms_id'] ?? 0); ?> · UID: <?php echo htmlspecialchars($row['ms_meta']['uid']); ?></div>
                                <?php else: ?>
                                    <span class="uif-text-muted">Not linked</span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <div class="rad-fw-semibold"><?php echo htmlspecialchars($row['formatted_updated']); ?></div>
                                <div class="uif-text-muted uif-text-sm">By <?php echo htmlspecialchars($row['updated_name']); ?></div>
                            </td>
                            <td class="uif-text-right">
                                <div class="rad-btn-group content-actions">
                                    <a href="<?php echo $radAdminUrl; ?>/content/edit/<?php echo htmlspecialchars($row['uid']); ?>" class="uif-btn uif-btn-outline-primary uif-btn-sm">
                                        <span data-uif-icon="pencil" aria-hidden="true"></span>
                                    </a>
                                    <?php if ($row['livestatus_slug'] === 'active'): ?>
                                        <a href="<?php echo $radAdminUrl; ?>/content/archive/<?php echo htmlspecialchars($row['uid']); ?>" class="uif-btn uif-btn-outline-danger uif-btn-sm">
                                            <span data-uif-icon="archive" aria-hidden="true"></span>
                                        </a>
                                    <?php else: ?>
                                        <a href="<?php echo $radAdminUrl; ?>/content/restore/<?php echo htmlspecialchars($row['uid']); ?>" class="uif-btn uif-btn-outline-success uif-btn-sm">
                                            <span data-uif-icon="rotate-counter-clockwise" aria-hidden="true"></span>
                                        </a>
                                    <?php endif; ?>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
            </div>

            <div class="uif-flex uif-justify-between uif-items-center uif-flex-wrap uif-gap-2 uif-mt-3">
                <div class="uif-text-muted uif-text-sm" id="content-page-summary"></div>
                <div class="rad-btn-group" role="group">
                    <button class="uif-btn uif-btn-outline-neutral uif-btn-sm" id="content-page-prev">
                        <span data-uif-icon="arrow-left" aria-hidden="true"></span>
                    </button>
                    <button class="uif-btn uif-btn-outline-neutral uif-btn-sm" id="content-page-next">
                        <span data-uif-icon="arrow-right" aria-hidden="true"></span>
                    </button>
                </div>
            </div>
        </div>
    </div>
<?php endif; ?>
