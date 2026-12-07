<?php
$detail = $this->runData['data']['template'] ?? [];
$relative = $detail['relative'] ?? '';
$stats = $detail['stats'] ?? [];
$versions = $detail['versions'] ?? [];
$encoded = rtrim(strtr(base64_encode($relative), '+/', '-_'), '=');
$editUrl = $this->runData['route']['rad_admin_url'] . '/uitpl/edit/' . $encoded;
$previewUrl = $this->runData['route']['rad_admin_url'] . '/uitpl/preview/' . $encoded;
$backUrl = $this->runData['route']['rad_admin_url'] . '/uitpl/view';
$timezone = $this->runData['entity']['timezone'] ?? ($this->runData['config']['sys']['timezone_default'] ?? 'UTC');
?>
<div class="rad-container-wide uif-py-3">
    <div class="uif-card uif-mb-4">
        <div class="uif-card-body uif-flex uif-flex-wrap uif-justify-between uif-gap-3">
            <div>
                <h3 class="uif-mb-1"><?php echo htmlspecialchars($relative); ?></h3>
                <div class="uif-text-muted uif-text-sm">Path: <code>rad/data/uitpl/<?php echo htmlspecialchars($relative); ?></code></div>
                <div class="uif-text-sm uif-text-muted">Size: <?php echo htmlspecialchars($stats['size_human'] ?? ''); ?> · Modified: <?php echo !empty($stats['modified']) ? \Core\Sys\TimeHelper::formatUtc($stats['modified'], $timezone) : 'NA'; ?></div>
            </div>
            <div class="uif-flex uif-gap-2">
                <a class="uif-btn uif-btn-outline-neutral" href="<?php echo $backUrl; ?>">Back</a>
                <a class="uif-btn uif-btn-outline-neutral" href="<?php echo $previewUrl; ?>" target="_blank">
                    <span class="rad-me-2" data-uif-icon="eye" aria-hidden="true"></span>Preview
                </a>
                <a class="uif-btn rad-btn-primary uif-text-white" href="<?php echo $editUrl; ?>"><span class="rad-me-2" data-uif-icon="edit" aria-hidden="true"></span>Edit</a>
            </div>
        </div>
    </div>

    <div class="uif-card uif-mb-4">
        <div class="rad-card-header uif-flex uif-justify-between uif-items-center">
            <div class="rad-fw-semibold">Live Preview</div>
            <a class="uif-btn uif-btn-sm uif-btn-outline-neutral" href="<?php echo $previewUrl; ?>" target="_blank">Open in new tab</a>
        </div>
        <div class="uif-card-body uif-p-0">
            <iframe title="UI Template Preview" src="<?php echo $previewUrl; ?>" style="width:100%; height:420px; border:0;"></iframe>
        </div>
    </div>

    <div class="uif-card uif-mb-4">
        <div class="rad-card-header uif-flex uif-justify-between uif-items-center">
            <div class="rad-fw-semibold">Versions</div>
        </div>
        <div class="uif-card-body">
            <?php if (empty($versions)) { ?>
                <div class="uif-alert uif-alert-warning rad-mb-0">No versions captured yet. Save from the editor to create the first version.</div>
            <?php } else { ?>
                <div class="uif-table-scroll">
                    <table class="uif-table rad-table-sm rad-align-middle">
                        <thead>
                            <tr>
                                <th>Version</th>
                                <th>Timestamp</th>
                                <th>User</th>
                                <th class="uif-text-right">Size</th>
                                <th></th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($versions as $version) {
                                $verId = $version['id'] ?? '';
                                $diffUrl = $this->runData['route']['rad_admin_url'] . '/uitpl/diffversion/' . $encoded . '/' . urlencode($verId);
                                $downloadUrl = $this->runData['route']['rad_admin_url'] . '/uitpl/downloadversion/' . $encoded . '/' . urlencode($verId);
                                $restoreUrl = $this->runData['route']['rad_admin_url'] . '/uitpl/restoreversion/' . $encoded . '/' . urlencode($verId);
                            ?>
                            <tr>
                                <td><code><?php echo htmlspecialchars($verId); ?></code></td>
                                <td><?php echo !empty($version['timestamp']) ? \Core\Sys\TimeHelper::formatUtc($version['timestamp'], $timezone) : 'NA'; ?></td>
                                <td><?php echo htmlspecialchars($version['user'] ?? ''); ?></td>
                                <td class="uif-text-right"><?php echo htmlspecialchars($version['size_human'] ?? ''); ?></td>
                                <td class="uif-text-right">
                                    <a class="uif-btn uif-btn-sm uif-btn-outline-primary" href="<?php echo $diffUrl; ?>">Diff</a>
                                    <a class="uif-btn uif-btn-sm uif-btn-outline-neutral" href="<?php echo $downloadUrl; ?>">Download</a>
                                    <form action="<?php echo $restoreUrl; ?>" method="post" class="rad-d-inline">
                                        <button class="uif-btn uif-btn-sm uif-btn-outline-warning" type="submit">Restore</button>
                                    </form>
                                </td>
                            </tr>
                            <?php } ?>
                        </tbody>
                    </table>
                </div>
            <?php } ?>
        </div>
    </div>
</div>
