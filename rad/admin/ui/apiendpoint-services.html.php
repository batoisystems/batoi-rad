<?php
$systemCatalog = $this->runData['data']['system_catalog'] ?? ['tables' => [], 'services' => []];
$namedEndpoints = $this->runData['data']['named_endpoints'] ?? [];
$apiNavActive = 'catalog';
include __DIR__ . '/apiendpoint-nav.partial.php';
?>

<div class="uif-card uif-mb-4 rad-border-0 uif-shadow-sm">
    <div class="uif-card-body">
        <h4 class="uif-mb-1">System Target Catalog</h4>
        <p class="rad-mb-0 uif-text-muted">Reference list of all tables and service callables the gateway accepts. Update <code>api_services.php</code> / config files to change this roster.</p>
    </div>
</div>

<div class="uif-card uif-mb-4">
    <div class="uif-card-body">
        <h5 class="uif-card-title uif-mb-3">System Tables</h5>
        <?php if (!empty($systemCatalog['tables'])) { ?>
            <div class="uif-flex uif-flex-wrap uif-gap-2">
                <?php foreach ($systemCatalog['tables'] as $table) { ?>
                    <span class="uif-badge rad-text-bg-light"><?php echo htmlspecialchars($table); ?></span>
                <?php } ?>
            </div>
        <?php } else { ?>
            <p class="uif-text-muted rad-mb-0">No tables are currently whitelisted for the System API.</p>
        <?php } ?>
    </div>
</div>

<div class="uif-card uif-mb-4">
    <div class="uif-card-body">
        <h5 class="uif-card-title uif-mb-3">Service Presets</h5>
        <?php if (!empty($systemCatalog['services'])) { ?>
            <div class="uif-table-scroll">
                <table class="uif-table rad-table-striped rad-table-hover rad-table-sm rad-align-middle rad-mb-0">
                    <thead>
                        <tr>
                            <th>Label</th>
                            <th>Key</th>
                            <th>Callable</th>
                            <th>Arguments</th>
                            <th>Description</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($systemCatalog['services'] as $service) { ?>
                            <tr>
                                <td><?php echo htmlspecialchars($service['label']); ?></td>
                                <td><code><?php echo htmlspecialchars($service['key']); ?></code></td>
                                <td><small><?php echo htmlspecialchars($service['callable']); ?></small></td>
                                <td>
                                    <?php if (!empty($service['args_hint'])) { ?>
                                        <code><?php echo htmlspecialchars(implode(', ', $service['args_hint'])); ?></code>
                                    <?php } else { ?>
                                        <span class="uif-text-muted">—</span>
                                    <?php } ?>
                                </td>
                                <td><small class="uif-text-muted"><?php echo htmlspecialchars($service['description'] ?? ''); ?></small></td>
                            </tr>
                        <?php } ?>
                    </tbody>
                </table>
            </div>
        <?php } else { ?>
            <p class="uif-text-muted rad-mb-0">No service presets are registered.</p>
        <?php } ?>
    </div>
</div>

<?php if (!empty($namedEndpoints)) { ?>
    <div class="uif-card">
        <div class="uif-card-body">
            <h5 class="uif-card-title uif-mb-3">Named Endpoints</h5>
            <div class="uif-table-scroll">
                <table class="uif-table rad-table-sm rad-table-striped rad-mb-0">
                    <thead>
                        <tr>
                            <th>Name</th>
                            <th>Slug</th>
                            <th>Type</th>
                            <th>Target</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($namedEndpoints as $endpoint) { ?>
                            <tr>
                                <td><?php echo htmlspecialchars($endpoint['s_name']); ?></td>
                                <td><code><?php echo htmlspecialchars($endpoint['s_slug']); ?></code></td>
                                <td><?php echo htmlspecialchars($endpoint['s_type']); ?></td>
                                <td><?php echo htmlspecialchars($endpoint['s_target']); ?></td>
                            </tr>
                        <?php } ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
<?php } ?>
