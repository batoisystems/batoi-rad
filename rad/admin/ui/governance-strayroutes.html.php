<?php
$entries = $this->runData['data']['entries'] ?? [];
$filters = $this->runData['data']['filters'] ?? ['ms' => '', 'type' => '', 'status' => '', 'q' => ''];
$pagination = $this->runData['data']['pagination'] ?? ['page' => 1, 'per_page' => 25, 'total' => 0, 'total_pages' => 1];
$canRemediate = !empty($this->runData['data']['can_remediate']);
$radAdminUrl = $this->runData['route']['rad_admin_url'];
?>

<div class="uif-card rad-border-0 uif-shadow-sm uif-mb-4">
    <div class="uif-card-body uif-flex uif-flex-wrap uif-items-center uif-justify-between uif-gap-3">
        <div>
            <h2 class="rad-h5 uif-mb-1">Stray Routes &amp; Controllers</h2>
            <p class="uif-text-muted rad-mb-0">Find filesystem route/controller files missing from system tables and DB rows with missing files.</p>
        </div>
        <a class="uif-btn uif-btn-outline-neutral" href="<?php echo $radAdminUrl; ?>/governance/strayroutes">
            <span class="rad-me-1" data-uif-icon="repeat" aria-hidden="true"></span>Run Scan
        </a>
    </div>
</div>

<div class="uif-card uif-shadow-sm uif-mb-4">
    <div class="rad-card-header uif-bg-elevated">
        <h3 class="rad-h6 rad-mb-0">Filters</h3>
    </div>
    <div class="uif-card-body">
        <form method="get" action="<?php echo $radAdminUrl; ?>/governance/strayroutes" class="uif-form-grid-12 rad-grid rad-g-2 uif-items-end">
            <div class="uif-col-12 rad-col-lg-4">
                <label for="governance-strayroutes-q" class="uif-label">Search</label>
                <input id="governance-strayroutes-q" type="text" class="uif-input" name="q" value="<?php echo htmlspecialchars($filters['q'] ?? ''); ?>" placeholder="ms name, id, uid, file">
            </div>
            <div class="uif-col-12 rad-col-lg-3">
                <label for="governance-strayroutes-ms" class="uif-label">Microservicelet</label>
                <input id="governance-strayroutes-ms" type="text" class="uif-input" name="ms" value="<?php echo htmlspecialchars($filters['ms'] ?? ''); ?>" placeholder="ms name">
            </div>
            <div class="uif-col-6 rad-col-lg-2">
                <label for="governance-strayroutes-type" class="uif-label">Type</label>
                <select id="governance-strayroutes-type" name="type" class="uif-input">
                    <option value="">All</option>
                    <option value="route" <?php echo ($filters['type'] === 'route') ? 'selected' : ''; ?>>Route</option>
                    <option value="controller" <?php echo ($filters['type'] === 'controller') ? 'selected' : ''; ?>>Controller</option>
                </select>
            </div>
            <div class="uif-col-6 rad-col-lg-2">
                <label for="governance-strayroutes-status" class="uif-label">Status</label>
                <select id="governance-strayroutes-status" name="status" class="uif-input">
                    <option value="">All</option>
                    <option value="file_only" <?php echo ($filters['status'] === 'file_only') ? 'selected' : ''; ?>>File only</option>
                    <option value="db_only" <?php echo ($filters['status'] === 'db_only') ? 'selected' : ''; ?>>DB only</option>
                </select>
            </div>
            <div class="uif-col-6 rad-col-lg-1">
                <label for="governance-strayroutes-per_page" class="uif-label">Per page</label>
                <select id="governance-strayroutes-per_page" name="per_page" class="uif-input">
                    <?php foreach ([10,25,50,100,200] as $opt): ?>
                        <option value="<?php echo $opt; ?>" <?php echo ($pagination['per_page'] == $opt) ? 'selected' : ''; ?>><?php echo $opt; ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="uif-col-6 rad-col-lg-1 rad-display-grid">
                <button type="submit" class="uif-btn uif-btn-outline-neutral">Apply</button>
            </div>
        </form>
    </div>
</div>

<div class="uif-card uif-shadow-sm uif-mb-4">
    <div class="rad-card-header uif-bg-elevated uif-flex uif-flex-wrap uif-items-center uif-justify-between uif-gap-2">
        <h3 class="rad-h6 rad-mb-0">Findings</h3>
        <div class="uif-flex uif-items-center uif-gap-2">
            <span class="uif-text-muted uif-text-sm"><?php echo (int)$pagination['total']; ?> records</span>
            <?php if ($canRemediate && !empty($entries)): ?>
                <form method="post" action="<?php echo $radAdminUrl; ?>/governance/strayroutes" class="uif-flex uif-items-center uif-gap-2">
                    <input type="hidden" name="action" value="bulk_delete_files">
                    <?php foreach ($entries as $row): ?>
                        <?php if (($row['status'] ?? '') === 'file_only'): ?>
                            <input type="hidden" name="files[]" value="<?php echo htmlspecialchars((string)($row['file'] ?? '')); ?>">
                            <input type="hidden" name="ms_names[]" value="<?php echo htmlspecialchars((string)($row['ms_name'] ?? '')); ?>">
                        <?php endif; ?>
                    <?php endforeach; ?>
                    <input type="hidden" name="delete_mode" value="trash">
                    <button type="submit" class="uif-btn uif-btn-outline-danger uif-btn-sm">Trash all file-only</button>
                </form>
                <form method="post" action="<?php echo $radAdminUrl; ?>/governance/strayroutes" class="uif-flex uif-items-center uif-gap-2">
                    <input type="hidden" name="action" value="bulk_generate_files">
                    <?php foreach ($entries as $idx => $row): ?>
                        <?php if (($row['status'] ?? '') === 'db_only'): ?>
                            <input type="hidden" name="items[<?php echo (int)$idx; ?>][ms_id]" value="<?php echo htmlspecialchars((string)($row['ms_id'] ?? '')); ?>">
                            <input type="hidden" name="items[<?php echo (int)$idx; ?>][ms_name]" value="<?php echo htmlspecialchars((string)($row['ms_name'] ?? '')); ?>">
                            <input type="hidden" name="items[<?php echo (int)$idx; ?>][type]" value="<?php echo htmlspecialchars((string)($row['type'] ?? '')); ?>">
                            <input type="hidden" name="items[<?php echo (int)$idx; ?>][key]" value="<?php echo htmlspecialchars((string)($row['key'] ?? '')); ?>">
                        <?php endif; ?>
                    <?php endforeach; ?>
                    <button type="submit" class="uif-btn uif-btn-outline-primary uif-btn-sm">Generate files for DB-only</button>
                </form>
            <?php endif; ?>
        </div>
    </div>
    <div class="uif-card-body">
        <?php if (empty($entries)): ?>
            <div class="uif-alert uif-alert-success rad-mb-0">No stray files or missing records found.</div>
        <?php else: ?>
            <div class="uif-table-scroll">
                <table class="uif-table rad-align-middle">
                    <thead>
                        <tr>
                            <th>Microservicelet</th>
                            <th>Type</th>
                            <th>Key</th>
                            <th>File</th>
                            <th>Status</th>
                            <?php if ($canRemediate): ?>
                                <th class="uif-text-right">Action</th>
                            <?php endif; ?>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($entries as $row): ?>
                            <tr>
                                <td>
                                    <div class="rad-fw-semibold"><?php echo htmlspecialchars($row['ms_name'] ?? ''); ?></div>
                                    <div class="uif-text-muted uif-text-sm">ID: <?php echo htmlspecialchars((string)($row['ms_id'] ?? '')); ?></div>
                                    <div class="uif-text-muted uif-text-sm">UID: <?php echo htmlspecialchars((string)($row['ms_uid'] ?? '')); ?></div>
                                </td>
                                <td><span class="uif-badge rad-text-bg-light"><?php echo htmlspecialchars($row['type'] ?? ''); ?></span></td>
                                <td class="uif-text-muted uif-text-sm"><?php echo htmlspecialchars((string)($row['key'] ?? '')); ?></td>
                                <td class="uif-text-muted uif-text-sm"><?php echo htmlspecialchars((string)($row['file'] ?? '')); ?></td>
                                <td>
                                    <?php if (($row['status'] ?? '') === 'file_only'): ?>
                                        <span class="uif-badge rad-text-bg-warning">File only</span>
                                    <?php elseif (($row['status'] ?? '') === 'db_only'): ?>
                                        <span class="uif-badge rad-text-bg-danger">DB only</span>
                                    <?php else: ?>
                                        <span class="uif-badge rad-text-bg-secondary"><?php echo htmlspecialchars((string)($row['status'] ?? '')); ?></span>
                                    <?php endif; ?>
                                </td>
                                <?php if ($canRemediate): ?>
                                    <td class="uif-text-right">
                                        <?php if (($row['status'] ?? '') === 'file_only'): ?>
                                            <form method="post" action="<?php echo $radAdminUrl; ?>/governance/strayroutes" class="rad-d-inline-flex uif-items-center uif-gap-2">
                                                <input type="hidden" name="action" value="delete_file">
                                                <input type="hidden" name="file" value="<?php echo htmlspecialchars((string)($row['file'] ?? '')); ?>">
                                                <input type="hidden" name="ms_name" value="<?php echo htmlspecialchars((string)($row['ms_name'] ?? '')); ?>">
                                                <input type="hidden" name="delete_mode" value="trash">
                                                <button type="submit" class="uif-btn uif-btn-outline-danger uif-btn-sm">Delete File</button>
                                                <label class="rad-form-check rad-form-check-inline rad-mb-0 uif-text-muted uif-text-sm">
                                                    <input class="rad-form-check-input" type="checkbox" name="delete_mode" value="permanent">
                                                    <span class="rad-form-check-label">Permanent</span>
                                                </label>
                                            </form>
                                        <?php elseif (($row['status'] ?? '') === 'db_only'): ?>
                                            <form method="post" action="<?php echo $radAdminUrl; ?>/governance/strayroutes" class="rad-d-inline-flex uif-items-center uif-gap-2">
                                                <input type="hidden" name="action" value="generate_file">
                                                <input type="hidden" name="ms_id" value="<?php echo htmlspecialchars((string)($row['ms_id'] ?? '')); ?>">
                                                <input type="hidden" name="ms_name" value="<?php echo htmlspecialchars((string)($row['ms_name'] ?? '')); ?>">
                                                <input type="hidden" name="type" value="<?php echo htmlspecialchars((string)($row['type'] ?? '')); ?>">
                                                <input type="hidden" name="key" value="<?php echo htmlspecialchars((string)($row['key'] ?? '')); ?>">
                                                <button type="submit" class="uif-btn uif-btn-outline-primary uif-btn-sm">Generate File</button>
                                            </form>
                                        <?php endif; ?>
                                    </td>
                                <?php endif; ?>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </div>
</div>

<?php if (($pagination['total_pages'] ?? 1) > 1): ?>
<nav class="uif-flex uif-justify-between uif-items-center">
    <div class="uif-text-muted uif-text-sm">
        Showing page <?php echo (int)$pagination['page']; ?> of <?php echo (int)$pagination['total_pages']; ?>
    </div>
    <ul class="uif-pagination rad-mb-0">
        <?php
        $baseParams = $filters;
        $baseParams['per_page'] = $pagination['per_page'];
        $baseQuery = http_build_query(array_filter($baseParams, fn($v) => $v !== '' && $v !== null));
        $baseUrl = $radAdminUrl . '/governance/strayroutes' . ($baseQuery ? '?' . $baseQuery . '&' : '?');
        $prevPage = max(1, (int)$pagination['page'] - 1);
        $nextPage = min((int)$pagination['total_pages'], (int)$pagination['page'] + 1);
        ?>
        <li class="rad-page-item <?php echo ($pagination['page'] <= 1) ? 'disabled' : ''; ?>">
            <a class="rad-page-link" href="<?php echo $baseUrl . 'page=' . $prevPage; ?>">Prev</a>
        </li>
        <li class="rad-page-item <?php echo ($pagination['page'] >= $pagination['total_pages']) ? 'disabled' : ''; ?>">
            <a class="rad-page-link" href="<?php echo $baseUrl . 'page=' . $nextPage; ?>">Next</a>
        </li>
    </ul>
</nav>
<?php endif; ?>
