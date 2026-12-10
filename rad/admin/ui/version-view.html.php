<?php
$snapshots = $this->runData['data']['snapshots'] ?? [];
$channels = $this->runData['data']['channels'] ?? [];
$types = $this->runData['data']['types'] ?? [];
$filters = $this->runData['data']['filters'] ?? ['channel' => '', 'search' => '', 'type' => '', 'page' => 1, 'pages' => 1];
$radAdminUrl = $this->runData['route']['rad_admin_url'];
$timezone = $this->runData['entity']['timezone'] ?? ($this->runData['config']['sys']['timezone_default'] ?? 'UTC');
?>
<div class="uif-card uif-mb-4">
    <div class="uif-card-body">
        <form class="uif-form-grid-12 rad-grid rad-g-3">
            <div class="rad-col-md-3">
                <label for="version-view-channel" class="uif-label">Channel</label>
                <select id="version-view-channel" name="channel" class="uif-input">
                    <option value="">All Channels</option>
                    <?php foreach ($channels as $channel) { ?>
                        <option value="<?php echo htmlspecialchars($channel); ?>" <?php echo $filters['channel'] === $channel ? 'selected' : ''; ?>>
                            <?php echo ucfirst($channel); ?>
                        </option>
                    <?php } ?>
                </select>
            </div>
            <div class="rad-col-md-4">
                <label for="version-view-q" class="uif-label">Search Item</label>
                <input id="version-view-q" type="text" name="q" class="uif-input" value="<?php echo htmlspecialchars($filters['search']); ?>" placeholder="Template ID, Route, etc.">
            </div>
            <div class="rad-col-md-3">
                <label for="version-view-type" class="uif-label">Type</label>
                <select id="version-view-type" name="type" class="uif-input">
                    <option value="">All Types</option>
                    <?php foreach ($types as $typeLabel) { ?>
                        <option value="<?php echo htmlspecialchars($typeLabel); ?>" <?php echo $filters['type'] === $typeLabel ? 'selected' : ''; ?>>
                            <?php echo htmlspecialchars($typeLabel); ?>
                        </option>
                    <?php } ?>
                </select>
            </div>
            <div class="rad-col-md-2 uif-flex uif-items-end">
                <button type="submit" class="uif-btn rad-btn-primary uif-w-full"><span class="rad-me-1" data-uif-icon="search" aria-hidden="true"></span>Filter</button>
            </div>
        </form>
    </div>
<div class="uif-card">
    <div class="uif-card-body">
        <div class="uif-flex uif-justify-between uif-items-center uif-mb-3">
            <h6 class="uif-card-title rad-mb-0">Snapshots</h6>
            <div class="uif-text-muted uif-text-sm"><?php echo count($snapshots); ?> entries</div>
        </div>
        <?php if (empty($snapshots)) { ?>
            <div class="uif-alert uif-alert-info rad-mb-0">No snapshots matched your filters.</div>
        <?php } else { ?>
            <form method="post" action="<?php echo $radAdminUrl; ?>/version/bulk">
                <div class="uif-form-grid-12 rad-grid uif-mb-3">
                    <div class="rad-col-md-4">
                        <select name="bulk_action" class="uif-input rad-form-select-sm">
                            <option value="">Bulk Action</option>
                            <option value="purge">Purge Selected</option>
                            <option value="restore">Restore Selected</option>
                        </select>
                    </div>
                    <div class="rad-col-md-2">
                        <button type="submit" class="uif-btn uif-btn-sm uif-btn-secondary uif-w-full">Apply</button>
                    </div>
                </div>
                <div class="uif-table-scroll">
                <table class="uif-table rad-table-sm rad-align-middle">
                    <thead>
                        <tr>
                            <th><input type="checkbox" id="version-select-all" aria-label="Select all displayed versions"></th>
                            <th>Channel</th>
                            <th>Item</th>
                            <th>Type</th>
                            <th>Version</th>
                            <th>Timestamp</th>
                            <th>User</th>
                            <th>Size</th>
                            <th>Note</th>
                            <th class="uif-text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($snapshots as $snapshot) { ?>
                            <tr>
                                <td>
                                    <input type="checkbox" name="snapshots[]" aria-label="Select version <?php echo htmlspecialchars(($snapshot['item'] ?? '') . ' ' . ($snapshot['id'] ?? ''), ENT_QUOTES, 'UTF-8'); ?>" value="<?php echo htmlspecialchars(($snapshot['channel'] ?? '') . '|' . ($snapshot['item'] ?? '') . '|' . ($snapshot['id'] ?? '')); ?>">
                                </td>
                                <td><?php echo htmlspecialchars(ucfirst($snapshot['channel'] ?? '')); ?></td>
                                <td><code><?php echo htmlspecialchars($snapshot['item'] ?? ''); ?></code></td>
                                <td><?php echo htmlspecialchars($snapshot['type'] ?? ''); ?></td>
                                <td class="rad-fw-semibold"><?php echo htmlspecialchars($snapshot['id'] ?? ''); ?></td>
                                <td><?php echo isset($snapshot['timestamp']) ? \Core\Sys\TimeHelper::formatUtc($snapshot['timestamp'], $timezone) : '—'; ?></td>
                                <td><?php echo htmlspecialchars($snapshot['user'] ?? 'RAD Admin'); ?></td>
                                <td><?php echo htmlspecialchars($snapshot['size_human'] ?? '—'); ?></td>
                                <td><?php echo htmlspecialchars($snapshot['note'] ?? ''); ?></td>
                                <td class="uif-text-right">
                                    <?php if (($snapshot['channel'] ?? '') === 'template') { ?>
                                        <div class="rad-btn-group rad-btn-group-sm">
                                            <a href="<?php echo $radAdminUrl; ?>/template/diffversion/<?php echo urlencode($snapshot['item']); ?>/<?php echo urlencode($snapshot['id']); ?>" class="uif-btn uif-btn-outline-info">
                                                <span data-uif-icon="arrow-left-right" aria-hidden="true"></span>
                                            </a>
                                            <a href="<?php echo $radAdminUrl; ?>/template/downloadversion/<?php echo urlencode($snapshot['item']); ?>/<?php echo urlencode($snapshot['id']); ?>" class="uif-btn uif-btn-outline-primary">
                                                <span data-uif-icon="download" aria-hidden="true"></span>
                                            </a>
                                        </div>
                                    <?php } ?>
                                </td>
                            </tr>
                        <?php } ?>
                    </tbody>
                </table>
                </div>
            </form>
        <?php } ?>
        <nav class="uif-mt-3">
            <ul class="uif-pagination rad-pagination-sm rad-mb-0">
                <?php
                $page = $filters['page'] ?? 1;
                $pages = $filters['pages'] ?? 1;
                $queryBase = http_build_query([
                    'channel' => $filters['channel'] ?? '',
                    'q' => $filters['search'] ?? '',
                    'type' => $filters['type'] ?? '',
                ]);
                ?>
                <li class="rad-page-item <?php echo $page <= 1 ? 'disabled' : ''; ?>">
                    <a class="rad-page-link" href="<?php echo $radAdminUrl; ?>/version/view?<?php echo $queryBase; ?>&page=<?php echo max(1, $page - 1); ?>" aria-label="Previous">
                        <span aria-hidden="true">&laquo;</span>
                    </a>
                </li>
                <?php for ($p = 1; $p <= $pages; $p++) { ?>
                    <li class="rad-page-item <?php echo $p == $page ? 'active' : ''; ?>">
                        <a class="rad-page-link" href="<?php echo $radAdminUrl; ?>/version/view?<?php echo $queryBase; ?>&page=<?php echo $p; ?>"><?php echo $p; ?></a>
                    </li>
                <?php } ?>
                <li class="rad-page-item <?php echo $page >= $pages ? 'disabled' : ''; ?>">
                    <a class="rad-page-link" href="<?php echo $radAdminUrl; ?>/version/view?<?php echo $queryBase; ?>&page=<?php echo min($pages, $page + 1); ?>" aria-label="Next">
                        <span aria-hidden="true">&raquo;</span>
                    </a>
                </li>
            </ul>
        </nav>
    </div>
</div>
<script>
(function(){
    var master = document.getElementById('version-select-all');
    if (!master) return;
    master.addEventListener('change', function() {
        var checkboxes = document.querySelectorAll('input[name="snapshots[]"]');
        checkboxes.forEach(function(cb) {
            cb.checked = master.checked;
        });
    });
})();
</script>
