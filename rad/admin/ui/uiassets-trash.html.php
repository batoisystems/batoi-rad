<?php
$stats = $this->runData['data']['archived_stats'] ?? ['count' => 0, 'size' => 0, 'size_readable' => '0 B', 'latest' => null];
$fetchUrl = $this->runData['config']['sys']['base_url'] . '/rad-admin/uiassets/fetcharchived';
$restoreUrl = $this->runData['config']['sys']['base_url'] . '/rad-admin/uiassets/unarchive';
$purgeUrl = $this->runData['config']['sys']['base_url'] . '/rad-admin/uiassets/purgearchive';
$emptyUrl = $this->runData['config']['sys']['base_url'] . '/rad-admin/uiassets/emptytrash';
$timezone = $this->runData['entity']['timezone'] ?? ($this->runData['config']['sys']['timezone_default'] ?? 'UTC');
$latestLabel = $stats['latest'] ? \Core\Sys\TimeHelper::formatUtc($stats['latest'], $timezone) : '—';
?>

<div class="rad-container-wide uif-py-3">
    <div class="uif-card uif-mb-3">
        <div class="uif-card-body uif-flex uif-flex-wrap uif-justify-between uif-items-start uif-gap-3">
            <div>
                <div class="uif-text-muted uif-text-sm">Trash Overview</div>
                <div class="rad-fs-4 rad-fw-semibold"><?php echo (int)$stats['count']; ?> item(s)</div>
                <div class="uif-text-sm uif-text-muted">Total size: <code><?php echo htmlspecialchars($stats['size_readable']); ?></code></div>
                <div class="uif-text-sm uif-text-muted">Latest archive: <?php echo htmlspecialchars($latestLabel); ?></div>
            </div>
            <div class="rad-btn-group" role="group">
                <a href="<?php echo $this->runData['route']['rad_admin_url']; ?>/uiassets/view" class="uif-btn uif-btn-outline-neutral">
                    <span class="rad-me-2" data-uif-icon="arrow-left" aria-hidden="true"></span>Back to Assets
                </a>
            </div>
        </div>
    </div>

    <div class="uif-alert uif-alert-warning uif-border uif-flex uif-flex-wrap uif-justify-between uif-items-center uif-gap-3">
        <div>
            <strong>Reminder:</strong> Archived files stay here until restored or permanently deleted. Emptying the trash removes everything.
        </div>
        <button class="uif-btn uif-btn-outline-danger uif-btn-sm" id="empty-trash-btn">
            <span class="rad-me-1" data-uif-icon="trash" aria-hidden="true"></span>Empty Trash
        </button>
    </div>

    <div id="trash-feedback"></div>

    <div class="uif-card">
        <div class="rad-card-header uif-flex uif-flex-wrap uif-justify-between uif-items-center uif-gap-2">
            <div class="uif-flex uif-items-center uif-gap-2">
                <span class="uif-text-muted" data-uif-icon="archive" aria-hidden="true"></span>
                <strong>Archived Items</strong>
            </div>
            <button class="uif-btn uif-btn-outline-neutral uif-btn-sm" id="refresh-trash-btn">
                <span class="rad-me-1" data-uif-icon="refresh" aria-hidden="true"></span>Refresh
            </button>
        </div>
        <div class="uif-card-body">
            <div id="trash-empty" class="uif-alert uif-alert-info rad-mb-0">No archived files at the moment.</div>
            <div class="uif-table-scroll uif-hidden" id="trash-table-wrapper">
                <table class="uif-table rad-table-striped rad-align-middle" id="trash-table">
                    <thead>
                        <tr>
                            <th>Name</th>
                            <th>Original Path</th>
                            <th>Size</th>
                            <th>Archived On</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody></tbody>
                </table>
            </div>
        </div>
    </div>
</div>
