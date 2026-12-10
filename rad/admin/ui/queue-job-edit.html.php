<?php
$form = $this->runData['data']['form'] ?? [];
$frequencies = $this->runData['data']['frequencies'] ?? [];
$versions = $this->runData['data']['versions'] ?? [];
$radAdminUrl = $this->runData['route']['rad_admin_url'];
$mode = $form['mode'] ?? 'edit';
$scriptName = $form['s_queue_script_name'] ?? '';
$jobRoot = $this->runData['data']['job_root'] ?? '';
$isBuiltin = !empty($form['is_builtin']);
$timezone = $this->runData['entity']['timezone'] ?? ($this->runData['config']['sys']['timezone_default'] ?? 'UTC');
?>

<link rel="stylesheet" href="<?php echo htmlspecialchars(\RadAdmin\RadAdminAssets::monacoBaseUrl($this->runData), ENT_QUOTES, 'UTF-8'); ?>/editor/editor.main.css">

<div class="uif-card uif-mb-4">
    <div class="uif-card-body">
        <div class="uif-flex uif-flex-wrap uif-justify-between uif-items-center uif-gap-2 uif-mb-3">
            <div>
                <div class="uif-text-muted uif-text-sm"><?php echo $mode === 'create' ? 'Create Queue Job' : 'Edit Queue Job'; ?></div>
                <div class="rad-fw-semibold rad-fs-5"><?php echo htmlspecialchars($form['s_queue_title'] ?? ($scriptName ?: 'New Job')); ?></div>
                <div class="uif-text-sm uif-text-muted">
                    Script path:
                    <code>
                        <?php
                        $base = $jobRoot ?: 'rad/data/queue/jobs';
                        echo htmlspecialchars($scriptName !== '' ? ($base . '/' . $scriptName . '.php') : ($base . '/{script_name}.php'));
                        ?>
                    </code>
                </div>
            </div>
            <div class="uif-flex uif-gap-2">
                <a href="<?php echo $radAdminUrl; ?>/queue/jobs" class="uif-btn uif-btn-outline-neutral uif-btn-sm">Back to Jobs</a>
                <?php if (!empty($scriptName)) { ?>
                    <form method="post" action="<?php echo $radAdminUrl; ?>/queue/run" class="rad-d-inline">
                        <input type="hidden" name="job" value="<?php echo htmlspecialchars($scriptName); ?>">
                        <button type="submit" class="uif-btn uif-btn-outline-primary uif-btn-sm">Run now</button>
                    </form>
                <?php } ?>
            </div>
        </div>
        <form method="post" action="<?php echo $radAdminUrl; ?>/queue/save" data-rad-validation>
            <?php if ($isBuiltin) { ?>
                <div class="uif-alert uif-alert-info">
                    This is a built-in system job. Code is managed in core files and is read-only here.
                </div>
            <?php } ?>
            <div class="uif-form-grid-12 rad-grid rad-g-3">
                <div class="rad-col-md-6">
                    <label for="queue-job-edit-s_queue_title" class="uif-label">Job title</label>
                    <input id="queue-job-edit-s_queue_title" type="text" class="uif-input" name="s_queue_title" required value="<?php echo htmlspecialchars($form['s_queue_title'] ?? ''); ?>" placeholder="Human-friendly job name" <?php echo $isBuiltin ? 'readonly' : ''; ?>>
                </div>
                <div class="rad-col-md-3">
                    <label for="queue-job-edit-s_execution_frequency" class="uif-label">Frequency</label>
                    <select id="queue-job-edit-s_execution_frequency" class="uif-input" name="s_execution_frequency" <?php echo $isBuiltin ? 'disabled' : ''; ?>>
                        <?php foreach ($frequencies as $freq): ?>
                            <option value="<?php echo htmlspecialchars($freq); ?>" <?php echo ($form['s_execution_frequency'] ?? '') === $freq ? 'selected' : ''; ?>><?php echo htmlspecialchars($freq); ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="rad-col-md-3">
                    <label for="queue-job-edit-livestatus" class="uif-label">Status</label>
                    <select id="queue-job-edit-livestatus" class="uif-input" name="livestatus" <?php echo $isBuiltin ? 'disabled' : ''; ?>>
                        <option value="1" <?php echo ($form['livestatus'] ?? '1') === '1' ? 'selected' : ''; ?>>Active</option>
                        <option value="0" <?php echo ($form['livestatus'] ?? '') === '0' ? 'selected' : ''; ?>>Inactive</option>
                    </select>
                </div>
                <div class="rad-col-md-6">
                    <label for="queue-job-edit-s_queue_script_name" class="uif-label">Script name</label>
                    <input id="queue-job-edit-s_queue_script_name" type="text" class="uif-input" name="s_queue_script_name" required value="<?php echo htmlspecialchars($scriptName); ?>" <?php echo $mode === 'edit' ? 'readonly' : ''; ?> placeholder="letters-numbers-dashes">
                    <div class="rad-field-help">Used for file name and queue runner.</div>
                </div>
                <div class="rad-col-md-6">
                    <label for="queue-job-edit-version_note" class="uif-label">Version note (optional)</label>
                    <input id="queue-job-edit-version_note" type="text" class="uif-input" name="version_note" placeholder="What changed in this update?" <?php echo $isBuiltin ? 'readonly' : ''; ?>>
                </div>
            </div>

            <div class="uif-mt-4">
                <label class="uif-label uif-mb-2">Job code</label>
                <div id="queue-job-editor" style="height: 460px; border: 1px solid #dee2e6;"></div>
                <textarea name="code" id="queue_job_code" class="uif-input uif-hidden"><?php echo htmlspecialchars($form['code'] ?? ''); ?></textarea>
            </div>

            <div class="uif-flex uif-flex-wrap uif-justify-between uif-items-center uif-gap-2 uif-mt-3">
                <div class="uif-text-sm uif-text-muted">Save to apply changes and create a version snapshot.</div>
                <?php if (!$isBuiltin) { ?>
                    <button type="submit" class="uif-btn rad-btn-primary">
                        <span class="rad-me-1" data-uif-icon="save" aria-hidden="true"></span><?php echo $mode === 'create' ? 'Create Job' : 'Save Changes'; ?>
                    </button>
                <?php } ?>
            </div>
        </form>
    </div>
</div>

<?php if (!$isBuiltin) { ?>
    <div class="uif-card">
        <div class="uif-card-body">
            <div class="uif-flex uif-justify-between uif-items-center uif-mb-3">
                <h3 class="rad-h6 rad-mb-0">Version History</h3>
            </div>
            <?php if (empty($versions)) { ?>
                <div class="uif-alert rad-alert-secondary rad-mb-0">No versions captured yet.</div>
            <?php } else { ?>
                <div class="uif-table-scroll">
                    <table class="uif-table rad-table-sm rad-align-middle rad-mb-0">
                        <thead>
                            <tr>
                                <th>Version</th>
                                <th>Timestamp</th>
                                <th>User</th>
                                <th>Size</th>
                                <th>Note</th>
                                <th class="uif-text-right">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($versions as $entry) { ?>
                                <tr>
                                    <td class="rad-fw-semibold"><?php echo htmlspecialchars($entry['id']); ?></td>
                                    <td><?php echo isset($entry['timestamp']) ? \Core\Sys\TimeHelper::formatUtc($entry['timestamp'], $timezone) : '—'; ?></td>
                                    <td><?php echo htmlspecialchars($entry['user'] ?? 'RAD Admin'); ?></td>
                                    <td><?php echo htmlspecialchars($entry['size_human'] ?? '—'); ?></td>
                                    <td><?php echo htmlspecialchars($entry['note'] ?? ''); ?></td>
                                    <td class="uif-text-right">
                                        <a href="<?php echo $radAdminUrl; ?>/queue/downloadversion/<?php echo urlencode($scriptName); ?>/<?php echo urlencode($entry['id']); ?>" class="uif-btn uif-btn-outline-primary uif-btn-sm">
                                            <span data-uif-icon="download" aria-hidden="true"></span>
                                        </a>
                                        <a href="<?php echo $radAdminUrl; ?>/queue/diffversion/<?php echo urlencode($scriptName); ?>/<?php echo urlencode($entry['id']); ?>" class="uif-btn uif-btn-outline-info uif-btn-sm" aria-label="Compare version <?php echo htmlspecialchars($entry['id']); ?>">
                                            <span data-uif-icon="arrow-left-right" aria-hidden="true"></span>
                                        </a>
                                        <form action="<?php echo $radAdminUrl; ?>/queue/restoreversion/<?php echo urlencode($scriptName); ?>/<?php echo urlencode($entry['id']); ?>" method="post" class="rad-d-inline">
                                            <button type="submit" class="uif-btn uif-btn-outline-danger uif-btn-sm" aria-label="Restore version <?php echo htmlspecialchars($entry['id']); ?>" onclick="return confirm('Restore this version?');">
                                                <span data-uif-icon="rotate-counter-clockwise" aria-hidden="true"></span>
                                            </button>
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
<?php } ?>

<script src="<?php echo htmlspecialchars(\RadAdmin\RadAdminAssets::monacoBaseUrl($this->runData), ENT_QUOTES, 'UTF-8'); ?>/loader.js"></script>
<script>
require.config({ paths: { 'vs': '<?php echo htmlspecialchars(\RadAdmin\RadAdminAssets::monacoBaseUrl($this->runData), ENT_QUOTES, 'UTF-8'); ?>' }});
window.addEventListener('load', function() {
    require(['vs/editor/editor.main'], function () {
        const hiddenField = document.getElementById('queue_job_code');
        const editor = monaco.editor.create(document.getElementById('queue-job-editor'), {
            value: hiddenField.value,
            language: 'php',
            theme: 'vs-dark',
            automaticLayout: true,
            minimap: { enabled: false },
            readOnly: <?php echo $isBuiltin ? 'true' : 'false'; ?>
        });
        editor.onDidChangeModelContent(function () {
            hiddenField.value = editor.getValue();
        });
    });
});
</script>
