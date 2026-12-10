<?php
$assets_dir = $this->runData['config']['dir']['assets'];
$relativePath = $this->runData['data']['innerAssetDirectory'] ?? '';
$pathparts = $relativePath === '' ? [] : array_values(array_filter(explode('/', $relativePath)));
$filters = $this->runData['data']['filters'] ?? ['q' => ''];
$encodedPath = $relativePath ? '/' . implode('/', array_map('rawurlencode', $pathparts)) : '';

if ($relativePath !== '') {
    $fetchUrl = $this->runData['config']['sys']['base_url'] . '/rad-admin/uiassets/fetchfiles/' . $relativePath;
    $uploadUrl = $this->runData['config']['sys']['base_url'] . '/rad-admin/uiassets/uploadfiles/' . $relativePath;
} else {
    $fetchUrl = $this->runData['config']['sys']['base_url'] . '/rad-admin/uiassets/fetchfiles/';
    $uploadUrl = $this->runData['config']['sys']['base_url'] . '/rad-admin/uiassets/uploadfiles/';
}

$dir = rtrim($assets_dir, '/') . ($relativePath ? '/' . $relativePath : '');
$stats = $this->runData['data']['assetStats'] ?? ['files' => 0, 'folders' => 0, 'size' => 0, 'latest_name' => null, 'latest_time' => 0];
$timezone = $this->runData['entity']['timezone'] ?? ($this->runData['config']['sys']['timezone_default'] ?? 'UTC');
$humanSize = function ($bytes) {
    if ($bytes <= 0) {
        return '0 KB';
    }
    $units = ['B', 'KB', 'MB', 'GB'];
    $power = (int)floor(log($bytes, 1024));
    return round($bytes / pow(1024, $power), 1) . ' ' . $units[$power];
};
$latestLabel = $stats['latest_name'] ? $stats['latest_name'] . ' · ' . \Core\Sys\TimeHelper::formatUtc($stats['latest_time'], $timezone) : '—';
?>

<div class="rad-container-wide uif-py-3">
    <div class="uif-card uif-mb-4">
        <div class="uif-card-body">
            <div class="rad-btn-toolbar rad-stacked-toolbar" role="toolbar">
                <div class="rad-btn-group" role="group">
                    <a href="<?php echo $this->runData['route']['rad_admin_url']; ?>/theme/view" class="uif-btn uif-btn-outline-primary">
                        <span class="rad-me-2" data-uif-icon="code" aria-hidden="true"></span>Theme Templates
                    </a>
                    <a href="<?php echo $this->runData['route']['rad_admin_url']; ?>/uiassets/view" class="uif-btn rad-btn-primary uif-text-white">
                        <span class="rad-me-2" data-uif-icon="media-library" aria-hidden="true"></span>Theme Assets
                    </a>
                </div>
                <div class="rad-btn-group uif-mt-2 rad-mt-md-0 rad-ms-md-2" role="group">
                    <a href="#upload-panel" class="uif-btn uif-btn-outline-neutral">
                        <span class="rad-me-2" data-uif-icon="cloud-upload" aria-hidden="true"></span>Upload Files
                    </a>
                    <a href="<?php echo $this->runData['route']['rad_admin_url']; ?>/uiassets/trash" class="uif-btn uif-btn-outline-danger">
                        <span class="rad-me-2" data-uif-icon="trash" aria-hidden="true"></span>Trash
                    </a>
                </div>
            </div>
        </div>
    </div>

    <div id="asset-feedback" class="uif-mb-3"></div>

    <div class="uif-form-grid-12 rad-grid rad-g-3 uif-mb-4">
        <div class="rad-col-md-3">
            <div class="uif-card rad-h-full rad-border-0 rad-bg-primary-subtle">
                <div class="uif-card-body">
                    <div class="uif-text-muted uif-text-sm">Total Items</div>
                    <div class="rad-fs-3 rad-fw-bold"><?php echo ($stats['files'] + $stats['folders']); ?></div>
                </div>
            </div>
        </div>
        <div class="rad-col-md-3">
            <div class="uif-card rad-h-full rad-border-0 rad-bg-success-subtle">
                <div class="uif-card-body">
                    <div class="uif-text-muted uif-text-sm">Files</div>
                    <div class="rad-fs-4 rad-fw-semibold"><?php echo $stats['files']; ?></div>
                </div>
            </div>
        </div>
        <div class="rad-col-md-3">
            <div class="uif-card rad-h-full rad-border-0 rad-bg-info-subtle">
                <div class="uif-card-body">
                    <div class="uif-text-muted uif-text-sm">Storage Used</div>
                    <div class="rad-fs-5 rad-fw-semibold"><?php echo $humanSize($stats['size']); ?></div>
                </div>
            </div>
        </div>
        <div class="rad-col-md-3">
            <div class="uif-card rad-h-full rad-border-0 rad-bg-warning-subtle">
                <div class="uif-card-body">
                    <div class="uif-text-muted uif-text-sm">Latest Update</div>
                    <div class="uif-text-sm rad-fw-semibold"><?php echo htmlspecialchars($latestLabel); ?></div>
                </div>
            </div>
        </div>
    </div>

    <div class="uif-form-grid-12 rad-grid">
        <div class="uif-col-12">
            <div class="uif-card uif-mb-3">
                <div class="uif-card-body">
                    <form class="uif-form-grid-12 rad-grid rad-g-2 uif-items-end" method="get">
                        <div class="rad-col-md-6 rad-col-lg-4">
                            <label class="uif-label uif-text-sm uif-text-muted uif-mb-1">Search by name or path</label>
                            <div class="uif-input-group rad-input-group-sm">
                                <span class="uif-input-group-addon"><span data-uif-icon="search" aria-hidden="true"></span></span>
                                <input aria-label="Search Files and folders" type="text" name="q" class="uif-input" placeholder="Filter files/folders" value="<?php echo htmlspecialchars($filters['q']); ?>">
                            </div>
                        </div>
                        <div class="rad-col-md-6 rad-col-lg-3 uif-flex uif-gap-2">
                            <button type="submit" class="uif-btn rad-btn-primary uif-btn-sm rad-flex-grow-1"><span data-uif-icon="filter" aria-hidden="true"></span> Apply</button>
                            <?php if ($filters['q'] !== '') { ?>
                                <a class="uif-btn uif-btn-outline-neutral uif-btn-sm rad-flex-grow-1" href="<?php echo $this->runData['route']['rad_admin_url']; ?>/uiassets/view<?php echo $encodedPath; ?>">Reset</a>
                            <?php } ?>
                        </div>
                    </form>
                </div>
            </div>
        </div>
        <!-- Left Panel: File and Folder Listing -->
        <div class="rad-col-lg-8 uif-mb-3">
            <div class="uif-card">
                <div class="rad-card-header uif-flex uif-flex-wrap uif-justify-between uif-items-center uif-gap-2">
                    <div id="view-controls">
                        <ul class="rad-navigation rad-tab-list rad-card-header-tabs" role="tablist" data-rad-tabs>
                            <li class="rad-nav-item">
                                <a class="rad-nav-link active" id="folder-view-tab" role="tab" href="#folder-view">
                                    <span data-uif-icon="folder" aria-hidden="true"></span> Folders
                                </a>
                            </li>
                            <li class="rad-nav-item">
                                <a class="rad-nav-link" id="list-view-tab" role="tab" href="#list-view">
                                    <span data-uif-icon="list" aria-hidden="true"></span> List View
                                </a>
                            </li>
                        </ul>
                    </div>
                    <div class="uif-input-group" style="max-width: 320px;">
                        <span class="uif-input-group-addon"><span data-uif-icon="search" aria-hidden="true"></span></span>
                        <input type="text" aria-label="Filter files and folders" id="asset-search" class="uif-input" placeholder="Filter files and folders">
                    </div>
                </div>
                <div class="uif-card-body rad-tab-panels">
                    <div id="folder-view" class="rad-tab-panel active" role="tabpanel">
                        <div class="file-browser folder-view">
                            <!-- Content will be loaded dynamically -->
                        </div>
                    </div>
                    <div id="list-view" class="rad-tab-panel" role="tabpanel" hidden>
                        <table class="uif-table rad-table-striped rad-table-hover">
                            <thead>
                                <tr>
                                    <th scope="col" data-sort="icon" aria-sort="none"><button type="button" class="uif-table-sort-button">Icon <span class="sort-icon" aria-hidden="true"></span></button></th>
                                    <th scope="col" data-sort="name" aria-sort="none"><button type="button" class="uif-table-sort-button">File Name <span class="sort-icon" aria-hidden="true"></span></button></th>
                                    <th scope="col" data-sort="type" aria-sort="none"><button type="button" class="uif-table-sort-button">Type <span class="sort-icon" aria-hidden="true"></span></button></th>
                                    <th scope="col" data-sort="size" aria-sort="none"><button type="button" class="uif-table-sort-button">Size <span class="sort-icon" aria-hidden="true"></span></button></th>
                                    <th scope="col" data-sort="updated" aria-sort="none"><button type="button" class="uif-table-sort-button">Last Updated <span class="sort-icon" aria-hidden="true"></span></button></th>
                                    <th>
                                        Actions
                                    </th>
                                </tr>
                            </thead>
                            <tbody>
                                <!-- Content will be loaded dynamically -->
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <!-- Right Panel: File Upload Section -->
        <div class="rad-col-lg-4">
            <div class="uif-card">
                <div class="rad-card-header">
                    <span data-uif-icon="cloud-upload" aria-hidden="true"></span> Upload Files
                </div>
                <div class="uif-card-body" id="upload-panel">
                    <div id="drop-area" class="uif-border rad-border-secondary uif-rounded uif-p-3 uif-flex uif-flex-col uif-items-center uif-justify-center" style="height: 300px;">
                        <form class="my-form uif-flex uif-flex-col uif-items-center">
                            <div class="uif-mb-3">
                                <span class="rad-display-4 uif-text-muted" data-uif-icon="cloud-upload" aria-hidden="true"></span>
                            </div>
                            <p class="uif-text-muted uif-text-center uif-mb-3">Drag and drop files or folders here, or click below to upload.</p>
                            <input type="file" id="fileElem" class="uif-hidden" multiple accept="*/*">
                            <label class="upload-label uif-btn rad-btn-primary uif-mb-3" for="fileElem">
                                <span data-uif-icon="upload" aria-hidden="true"></span> Select Files
                            </label>
                        </form>
                        <div class="uif-w-full uif-mb-3">
                            <progress id="progress-bar" max="100" value="0" class="uif-w-full"></progress>
                        </div>
                        <div id="upload-message" class="uif-text-center uif-w-full"></div>
                        <div id="gallery" class="uif-text-center uif-w-full"></div>
                    </div>
                </div>
            </div>
        </div>
    </div>

</div>
