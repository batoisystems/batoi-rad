<?php
$fsFolders = $this->runData['data']['fs_folders'] ?? [];
$uncataloged = $this->runData['data']['uncataloged'] ?? [];
$catalogLookup = $this->runData['data']['catalog_lookup'] ?? [];
$vendorRoot = $this->runData['data']['vendor_root'] ?? '';
$radAdminUrl = $this->runData['route']['rad_admin_url'];
$counts = [
    'catalogued' => max(0, count($fsFolders) - count($uncataloged)),
    'uncataloged' => count($uncataloged),
];
?>
<div class="uif-card rad-border-0 uif-shadow-sm uif-mb-4">
    <div class="uif-card-body uif-flex uif-flex-col rad-flex-lg-row rad-align-items-lg-center uif-gap-3">
        <div>
            <div class="rad-fw-semibold">Filesystem libraries</div>
            <div class="uif-text-muted uif-text-sm">Detected under <code><?php echo htmlspecialchars($vendorRoot ?: 'rad/vendor'); ?></code></div>
        </div>
        <div class="rad-ms-lg-auto uif-flex uif-flex-wrap uif-gap-2">
            <span class="uif-badge rad-bg-success">Catalogued: <?php echo (int)$counts['catalogued']; ?></span>
            <span class="uif-badge rad-bg-warning rad-text-dark">Uncatalogued: <?php echo (int)$counts['uncataloged']; ?></span>
            <a href="<?php echo $radAdminUrl; ?>/vendor/view" class="uif-btn uif-btn-outline-neutral uif-btn-sm"><span class="rad-me-1" data-uif-icon="collection" aria-hidden="true"></span>View catalog</a>
        </div>
    </div>
</div>
<?php if (empty($fsFolders)) { ?>
    <div class="uif-card rad-border-0 uif-shadow-sm">
        <div class="uif-card-body uif-text-muted">No folders found in <code>rad/vendor</code>.</div>
    </div>
<?php } else { ?>
    <div class="uif-card rad-border-0 uif-shadow-sm">
        <div class="uif-card-body">
            <div class="uif-table-scroll">
                <table class="uif-table rad-align-middle">
                    <thead class="uif-text-sm uif-text-muted rad-text-uppercase">
                        <tr>
                            <th scope="col">Folder</th>
                            <th scope="col">Suggested handle</th>
                            <th scope="col">Status</th>
                            <th scope="col">Last modified</th>
                            <th scope="col" class="uif-text-right">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($fsFolders as $folder) {
                            $catalogId = $folder['catalog_id'] ?? null;
                            $catalogEntry = $catalogId && isset($catalogLookup[$catalogId]) ? $catalogLookup[$catalogId] : null;
                            $isCatalogued = (bool)$catalogEntry;
                            $statusClass = $isCatalogued ? 'success' : 'warning text-dark';
                            $statusLabel = $isCatalogued ? 'Catalogued' : 'Not catalogued';
                            $detailUrl = $isCatalogued ? $radAdminUrl . '/vendor/detail/' . $catalogEntry['uid'] : '';
                            $addUrl = $radAdminUrl . '/vendor/add?handle=' . urlencode($folder['suggested_handle'] ?? $folder['name']) . '&path=' . urlencode($folder['path']);
                        ?>
                        <tr>
                            <td class="text-monospace">
                                <?php echo htmlspecialchars($folder['name']); ?>
                                <div class="uif-text-muted uif-text-sm"><?php echo htmlspecialchars($folder['path']); ?></div>
                            </td>
                            <td class="uif-text-muted uif-text-sm text-monospace">
                                <?php echo htmlspecialchars($folder['suggested_handle'] ?? $folder['name']); ?>
                            </td>
                            <td>
                                <span class="uif-badge rad-bg-<?php echo $statusClass; ?>"><?php echo $statusLabel; ?></span>
                                <?php if ($isCatalogued) { ?>
                                    <div class="uif-text-sm uif-text-muted"><?php echo htmlspecialchars($catalogEntry['s_title'] ?? $catalogEntry['s_handle']); ?></div>
                                <?php } ?>
                            </td>
                            <td class="uif-text-muted uif-text-sm"><?php echo htmlspecialchars($folder['last_modified'] ?? ''); ?></td>
                            <td class="uif-text-right">
                                <?php if ($isCatalogued) { ?>
                                    <a class="uif-btn uif-btn-sm uif-btn-outline-primary" href="<?php echo $detailUrl; ?>"><span class="rad-me-1" data-uif-icon="external-link" aria-hidden="true"></span>View</a>
                                <?php } else { ?>
                                    <a class="uif-btn uif-btn-sm uif-btn-outline-success" href="<?php echo $addUrl; ?>"><span class="rad-me-1" data-uif-icon="plus-circle" aria-hidden="true"></span>Add to catalog</a>
                                <?php } ?>
                            </td>
                        </tr>
                        <?php } ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
<?php } ?>
