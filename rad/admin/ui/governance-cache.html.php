<?php
$summary = $this->runData['data']['cache_summary'] ?? [];
$services = $summary['services'] ?? [];
$radAdminUrl = $this->runData['route']['rad_admin_url'] ?? '';
$enabled = !empty($summary['enabled']);
$baseDir = $summary['base_dir'] ?? '';
$totalEntries = (int)($summary['total_entries'] ?? 0);
$totalSize = $summary['total_size_label'] ?? '0 B';
?>

<div class="uif-card rad-border-0 uif-shadow-sm uif-mb-4">
    <div class="uif-card-body uif-flex uif-flex-wrap uif-items-center uif-justify-between uif-gap-3">
        <div>
            <h2 class="rad-h5 uif-mb-1">Cache Overview</h2>
            <p class="uif-text-muted rad-mb-0">File cache for route/content payloads.</p>
        </div>
        <div class="uif-text-right">
            <div class="uif-text-muted uif-text-sm">Base directory</div>
            <div class="rad-fw-semibold"><?php echo htmlspecialchars($baseDir ?: 'Not configured'); ?></div>
        </div>
    </div>
</div>

<div class="uif-form-grid-12 rad-grid rad-g-4 uif-mb-4">
    <div class="rad-col-lg-4">
        <div class="uif-card uif-shadow-sm rad-h-full">
            <div class="uif-card-body">
                <div class="uif-text-muted uif-text-sm">Status</div>
                <div class="rad-h5 uif-mb-3"><?php echo $enabled ? 'Enabled' : 'Disabled'; ?></div>
                <div class="uif-text-muted uif-text-sm">Entries</div>
                <div class="rad-h4 uif-mb-3"><?php echo $totalEntries; ?></div>
                <div class="uif-text-muted uif-text-sm">Total size</div>
                <div class="rad-h4 rad-mb-0"><?php echo htmlspecialchars($totalSize); ?></div>
            </div>
        </div>
    </div>
    <div class="rad-col-lg-8">
        <div class="uif-card uif-shadow-sm rad-h-full">
            <div class="uif-card-body">
                <h3 class="rad-h6">Purge Cache</h3>
                <p class="uif-text-muted uif-text-sm">Clear cached route/content payloads when you want to force a rebuild.</p>
                <form method="post" action="<?php echo $radAdminUrl; ?>/governance/cache">
                    <input type="hidden" name="action" value="purge_all">
                    <button type="submit" class="uif-btn uif-btn-outline-danger">
                        <span class="rad-me-1" data-uif-icon="trash" aria-hidden="true"></span>Mass Purge
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>

<div class="uif-card uif-shadow-sm">
    <div class="rad-card-header uif-bg-elevated">
        <h3 class="rad-h6 rad-mb-0">Cached Microservicelets</h3>
    </div>
    <div class="uif-card-body">
        <?php if (empty($services)): ?>
            <div class="uif-text-muted">No cache entries found.</div>
        <?php else: ?>
            <div class="rad-accordion" id="cacheServices">
                <?php foreach ($services as $index => $service): ?>
                    <?php
                        $serviceId = 'cacheService' . $index;
                        $msName = $service['ms_name'] ?? 'unknown';
                        $entries = (int)($service['entries'] ?? 0);
                        $sizeLabel = $service['size_label'] ?? '0 B';
                        $types = $service['types'] ?? [];
                    ?>
                    <div class="rad-accordion-item">
                        <h2 class="rad-accordion-header" id="<?php echo $serviceId; ?>Heading">
                            <button class="rad-accordion-trigger <?php echo $index === 0 ? '' : 'collapsed'; ?>" type="button" data-rad-toggle="disclosure" data-rad-target="#<?php echo $serviceId; ?>" aria-expanded="<?php echo $index === 0 ? 'true' : 'false'; ?>" aria-controls="<?php echo $serviceId; ?>">
                                <span class="rad-fw-semibold rad-me-2"><?php echo htmlspecialchars($msName); ?></span>
                                <span class="uif-badge rad-text-bg-light rad-me-2"><?php echo $entries; ?> entries</span>
                                <span class="uif-badge rad-text-bg-light"><?php echo htmlspecialchars($sizeLabel); ?></span>
                            </button>
                        </h2>
                        <div id="<?php echo $serviceId; ?>" class="rad-accordion-panel rad-collapse <?php echo $index === 0 ? 'show' : ''; ?>" aria-labelledby="<?php echo $serviceId; ?>Heading" data-rad-group="#cacheServices" <?php echo $index !== 0 ? 'hidden' : ''; ?>>
                            <div class="rad-accordion-body">
                                <div class="uif-flex uif-flex-wrap uif-items-center uif-justify-between uif-gap-2 uif-mb-3">
                                    <div class="uif-text-muted uif-text-sm">Microservicelet cache entries by type.</div>
                                    <form method="post" action="<?php echo $radAdminUrl; ?>/governance/cache">
                                        <input type="hidden" name="action" value="purge_ms">
                                        <input type="hidden" name="ms_name" value="<?php echo htmlspecialchars($msName); ?>">
                                        <button type="submit" class="uif-btn uif-btn-outline-danger uif-btn-sm">Purge <?php echo htmlspecialchars($msName); ?></button>
                                    </form>
                                </div>

                                <?php if (empty($types)): ?>
                                    <div class="uif-text-muted">No cache types recorded.</div>
                                <?php else: ?>
                                    <?php foreach ($types as $typeEntry): ?>
                                        <?php
                                            $typeName = $typeEntry['type'] ?? '';
                                            $typeCount = (int)($typeEntry['count'] ?? 0);
                                            $typeSize = $typeEntry['size_label'] ?? '0 B';
                                            $items = $typeEntry['items'] ?? [];
                                        ?>
                                        <div class="uif-border uif-rounded uif-p-3 uif-mb-3">
                                            <div class="uif-flex uif-flex-wrap uif-items-center uif-justify-between uif-gap-2 uif-mb-2">
                                                <div>
                                                    <span class="rad-fw-semibold"><?php echo htmlspecialchars($typeName); ?></span>
                                                    <span class="uif-text-muted uif-text-sm rad-ms-2"><?php echo $typeCount; ?> variants</span>
                                                    <span class="uif-text-muted uif-text-sm rad-ms-2"><?php echo htmlspecialchars($typeSize); ?></span>
                                                </div>
                                                <form method="post" action="<?php echo $radAdminUrl; ?>/governance/cache">
                                                    <input type="hidden" name="action" value="purge_type">
                                                    <input type="hidden" name="ms_name" value="<?php echo htmlspecialchars($msName); ?>">
                                                    <input type="hidden" name="cache_type" value="<?php echo htmlspecialchars($typeName); ?>">
                                                    <button type="submit" class="uif-btn uif-btn-outline-danger uif-btn-sm">Purge type</button>
                                                </form>
                                            </div>

                                            <?php if (!empty($items)): ?>
                                                <div class="uif-table-scroll">
                                                    <table class="uif-table rad-table-sm rad-align-middle rad-mb-0">
                                                        <thead>
                                                            <tr>
                                                                <th>Item ID</th>
                                                                <th>Variants</th>
                                                                <th>Size</th>
                                                                <th>Actions</th>
                                                            </tr>
                                                        </thead>
                                                        <tbody>
                                                            <?php foreach ($items as $item): ?>
                                                                <tr>
                                                                    <td><?php echo htmlspecialchars($item['id'] ?? ''); ?></td>
                                                                    <td><?php echo (int)($item['variants'] ?? 0); ?></td>
                                                                    <td><?php echo htmlspecialchars($item['size_label'] ?? '0 B'); ?></td>
                                                                    <td>
                                                                        <form method="post" action="<?php echo $radAdminUrl; ?>/governance/cache" class="rad-d-inline">
                                                                            <input type="hidden" name="action" value="purge_item">
                                                                            <input type="hidden" name="ms_name" value="<?php echo htmlspecialchars($msName); ?>">
                                                                            <input type="hidden" name="cache_type" value="<?php echo htmlspecialchars($typeName); ?>">
                                                                            <input type="hidden" name="cache_id" value="<?php echo htmlspecialchars($item['id'] ?? ''); ?>">
                                                                            <button type="submit" class="uif-btn uif-btn-outline-danger uif-btn-sm">Purge</button>
                                                                        </form>
                                                                    </td>
                                                                </tr>
                                                            <?php endforeach; ?>
                                                        </tbody>
                                                    </table>
                                                </div>
                                            <?php else: ?>
                                                <div class="uif-text-muted uif-text-sm">No cached items for this type.</div>
                                            <?php endif; ?>
                                        </div>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</div>
