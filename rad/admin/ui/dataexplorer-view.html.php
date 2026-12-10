<?php
$spaces = $this->runData['data']['spaces'] ?? [];
$selectedSpace = $this->runData['data']['selected_space'] ?? null;
$workspaceFiles = $this->runData['data']['workspace_files'] ?? [];
$legacyEntries = $this->runData['data']['legacy_entries'] ?? [];
$globalBucket = $this->runData['data']['global_bucket'] ?? null;
$storageBase = $this->runData['data']['storage_base'] ?? '';
$radAdminUrl = $this->runData['route']['rad_admin_url'];
$baseUrl = rtrim($this->runData['config']['sys']['base_url'] ?? '', '/');
$filters = $this->runData['data']['filters'] ?? ['q' => ''];
$timezone = $this->runData['entity']['timezone'] ?? ($this->runData['config']['sys']['timezone_default'] ?? 'UTC');

$formatBytes = static function ($bytes) {
    if ($bytes >= 1073741824) {
        return round($bytes / 1073741824, 2) . ' GB';
    }
    if ($bytes >= 1048576) {
        return round($bytes / 1048576, 2) . ' MB';
    }
    if ($bytes >= 1024) {
        return round($bytes / 1024, 2) . ' KB';
    }
    return $bytes . ' B';
};

$workspaceUrl = static function ($base, $relative) {
    $segments = array_map('rawurlencode', explode('/', $relative));
    return $base . '/fs-store/' . implode('/', $segments);
};
?>

<div class="uif-card rad-border-0 uif-shadow-sm uif-mb-4">
    <div class="uif-card-body uif-flex uif-flex-col rad-flex-lg-row uif-justify-between uif-gap-3">
        <div>
            <h4 class="uif-mb-1">Workspace Data Explorer</h4>
            <p class="rad-mb-0 uif-text-muted">Browse protected uploads stored under <code><?php echo htmlspecialchars($storageBase); ?></code>. Files are grouped per workspace to keep tenant data isolated.</p>
        </div>
        <div class="uif-flex uif-flex-wrap uif-gap-2">
            <a href="<?php echo $radAdminUrl; ?>/appdata/view" class="uif-btn uif-btn-outline-neutral uif-btn-sm">
                <span class="rad-me-1" data-uif-icon="table" aria-hidden="true"></span>Application Data
            </a>
            <a href="<?php echo $radAdminUrl; ?>/space/view" class="uif-btn uif-btn-outline-neutral uif-btn-sm">
                <span class="rad-me-1" data-uif-icon="building" aria-hidden="true"></span>Workspaces
            </a>
        </div>
    </div>
</div>

<div class="uif-card uif-mb-4">
    <div class="uif-card-body">
        <div class="uif-flex uif-justify-between uif-items-center uif-mb-3">
            <h5 class="uif-card-title rad-mb-0">Workspace Buckets</h5>
            <span class="uif-text-muted uif-text-sm"><?php echo count($spaces); ?> workspace<?php echo count($spaces) === 1 ? '' : 's'; ?></span>
        </div>
        <form class="uif-form-grid-12 rad-grid rad-g-2 uif-mb-3 uif-items-end" method="get">
            <div class="rad-col-md-8">
                <label for="dataexplorer-view-q" class="uif-label uif-text-sm uif-text-muted">Search</label>
                <input id="dataexplorer-view-q" type="text" name="q" class="uif-input rad-form-control-sm" placeholder="Workspace name or UID" value="<?php echo htmlspecialchars($filters['q']); ?>">
            </div>
            <div class="rad-col-md-4 uif-flex uif-gap-2">
                <button type="submit" class="uif-btn rad-btn-primary uif-btn-sm rad-flex-fill"><span class="rad-me-1" data-uif-icon="filter" aria-hidden="true"></span>Apply</button>
                <?php if (!empty($filters['q'])) { ?>
                    <a class="uif-btn uif-btn-outline-neutral uif-btn-sm rad-flex-fill" href="<?php echo $radAdminUrl; ?>/dataexplorer/view">Reset</a>
                <?php } ?>
            </div>
        </form>
        <div class="uif-table-scroll">
            <table class="uif-table rad-table-hover rad-align-middle">
                <thead class="uif-text-muted uif-text-sm">
                    <tr>
                        <th>Name</th>
                        <th>UID</th>
                        <th class="uif-text-right">Files</th>
                        <th class="uif-text-right">Storage</th>
                        <th>Path</th>
                        <th class="uif-text-right">Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($spaces as $space) { ?>
                        <tr>
                            <td><?php echo htmlspecialchars($space['name']); ?></td>
                            <td><code><?php echo htmlspecialchars($space['uid']); ?></code></td>
                            <td class="uif-text-right"><?php echo number_format($space['stats']['files']); ?></td>
                            <td class="uif-text-right"><?php echo $formatBytes($space['stats']['size']); ?></td>
                            <td><small class="uif-text-muted"><?php echo htmlspecialchars($space['stats']['relative']); ?></small></td>
                            <td class="uif-text-right">
                                <a class="uif-btn uif-btn-sm uif-btn-outline-primary" href="<?php echo $radAdminUrl; ?>/dataexplorer/view/<?php echo rawurlencode($space['uid']); ?>">
                                    <span class="rad-me-1" data-uif-icon="folder-open" aria-hidden="true"></span>Browse
                                </a>
                            </td>
                        </tr>
                    <?php } ?>
                    <?php if (empty($spaces)) { ?>
                        <tr><td colspan="6" class="uif-text-center uif-text-muted">No workspaces found.</td></tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php if ($selectedSpace) { ?>
    <div class="uif-card uif-mb-4 rad-border-0 uif-shadow-sm">
        <div class="uif-card-body">
            <div class="uif-flex uif-justify-between uif-items-center uif-mb-3">
                <div>
                    <div class="uif-text-muted uif-text-sm rad-text-uppercase uif-mb-1">Currently Viewing</div>
                    <h5 class="rad-mb-0"><?php echo htmlspecialchars($selectedSpace['name']); ?></h5>
                    <small class="uif-text-muted">Bucket: <code><?php echo htmlspecialchars($selectedSpace['stats']['relative']); ?></code></small>
                </div>
                <a href="<?php echo $radAdminUrl; ?>/dataexplorer/view" class="uif-btn uif-btn-outline-neutral uif-btn-sm">
                    <span class="rad-me-1" data-uif-icon="arrow-left" aria-hidden="true"></span>All workspaces
                </a>
            </div>
            <div class="uif-form-grid-12 rad-grid rad-g-3 uif-mb-3">
                <div class="rad-col-sm-4">
                    <div class="uif-border uif-rounded uif-px-3 uif-py-2">
                        <div class="uif-text-muted uif-text-sm">Files</div>
                        <div class="rad-fs-4 rad-fw-semibold"><?php echo number_format($selectedSpace['stats']['files']); ?></div>
                    </div>
                </div>
                <div class="rad-col-sm-4">
                    <div class="uif-border uif-rounded uif-px-3 uif-py-2">
                        <div class="uif-text-muted uif-text-sm">Storage Used</div>
                        <div class="rad-fs-4 rad-fw-semibold"><?php echo $formatBytes($selectedSpace['stats']['size']); ?></div>
                    </div>
                </div>
                <div class="rad-col-sm-4">
                    <div class="uif-border uif-rounded uif-px-3 uif-py-2">
                        <div class="uif-text-muted uif-text-sm">Physical Path</div>
                        <div class="rad-text-break uif-text-sm"><?php echo htmlspecialchars($selectedSpace['stats']['path']); ?></div>
                    </div>
                </div>
            </div>
            <div class="uif-table-scroll">
                <table class="uif-table rad-table-striped rad-table-hover rad-align-middle">
                    <thead class="uif-text-muted uif-text-sm">
                        <tr>
                            <th>File</th>
                            <th>Relative path</th>
                            <th class="uif-text-right">Size</th>
                            <th>Modified</th>
                            <th class="uif-text-right">Download</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($workspaceFiles as $file) { ?>
                            <tr>
                                <td><?php echo htmlspecialchars($file['name']); ?></td>
                                <td><code><?php echo htmlspecialchars($file['subpath']); ?></code></td>
                                <td class="uif-text-right"><?php echo $formatBytes($file['size']); ?></td>
                                <td><?php echo \Core\Sys\TimeHelper::formatUtc($file['modified'], $timezone, 'Y-m-d H:i'); ?></td>
                                <td class="uif-text-right">
                                    <a class="uif-btn uif-btn-sm uif-btn-outline-neutral" href="<?php echo $workspaceUrl($baseUrl, $file['relative']); ?>" target="_blank" rel="noopener">
                                        <span data-uif-icon="download" aria-hidden="true"></span>
                                    </a>
                                </td>
                            </tr>
                        <?php } ?>
                        <?php if (empty($workspaceFiles)) { ?>
                            <tr><td colspan="5" class="uif-text-center uif-text-muted">No files stored for this workspace yet.</td></tr>
                        <?php } ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
<?php } ?>

<?php if ($globalBucket) { ?>
<div class="uif-card uif-mb-4">
    <div class="uif-card-body">
        <h5 class="uif-card-title uif-mb-3">Non-SaaS / Global Bucket</h5>
        <div class="uif-form-grid-12 rad-grid rad-g-3">
            <div class="rad-col-md-4">
                <div class="uif-border uif-rounded uif-px-3 uif-py-2">
                    <div class="uif-text-muted uif-text-sm">Location</div>
                    <div><code><?php echo htmlspecialchars($globalBucket['relative']); ?></code></div>
                    <small class="uif-text-muted"><?php echo htmlspecialchars($storageBase . '/' . $globalBucket['relative']); ?></small>
                </div>
            </div>
            <div class="rad-col-md-4">
                <div class="uif-border uif-rounded uif-px-3 uif-py-2">
                    <div class="uif-text-muted uif-text-sm">Type</div>
                    <div><?php echo $globalBucket['is_dir'] ? 'Folder' : 'File'; ?></div>
                </div>
            </div>
            <div class="rad-col-md-4">
                <div class="uif-border uif-rounded uif-px-3 uif-py-2">
                    <div class="uif-text-muted uif-text-sm">Storage</div>
                    <div class="rad-fs-4 rad-fw-semibold"><?php echo $formatBytes($globalBucket['size']); ?></div>
                </div>
            </div>
        </div>
    </div>
</div>
<?php } ?>

<div class="uif-card uif-mb-4">
    <div class="uif-card-body">
        <h5 class="uif-card-title uif-mb-3">Legacy Upload Buckets</h5>
        <p class="uif-text-muted uif-text-sm uif-mb-3">Items below exist directly under <code><?php echo htmlspecialchars($storageBase); ?></code>. Consider moving them into workspace buckets.</p>
        <div class="uif-table-scroll">
            <table class="uif-table rad-table-sm rad-align-middle">
                <thead class="uif-text-muted uif-text-sm">
                    <tr>
                        <th>Name</th>
                        <th>Type</th>
                        <th class="uif-text-right">Size</th>
                        <th>Modified</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($legacyEntries as $entry) { ?>
                        <tr>
                            <td><?php echo htmlspecialchars($entry['name']); ?></td>
                            <td><?php echo $entry['is_dir'] ? 'Folder' : 'File'; ?></td>
                            <td class="uif-text-right"><?php echo $formatBytes($entry['size']); ?></td>
                            <td><?php echo \Core\Sys\TimeHelper::formatUtc($entry['modified'], $timezone, 'Y-m-d H:i'); ?></td>
                        </tr>
                    <?php } ?>
                    <?php if (empty($legacyEntries)) { ?>
                        <tr><td colspan="4" class="uif-text-center uif-text-muted">No legacy items detected.</td></tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
