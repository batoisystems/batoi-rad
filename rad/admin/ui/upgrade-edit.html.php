<?php
$form = $this->runData['data']['form'];
$aiAssistanceUrl = $this->runData['config']['sys']['base_url'] . '/rad-admin/upgrade/aiassist';
$timezone = $this->runData['entity']['timezone'] ?? ($this->runData['config']['sys']['timezone_default'] ?? 'UTC');
?>
<link rel="stylesheet" href="<?php echo htmlspecialchars(\RadAdmin\RadAdminAssets::monacoBaseUrl($this->runData), ENT_QUOTES, 'UTF-8'); ?>/editor/editor.main.css">

<div class="uif-card uif-mb-4">
    <div class="uif-card-body">
        <h5 class="uif-card-title uif-mb-3">Edit Upgrade Script</h5>
        <form method="post">
            <input type="hidden" name="update_upgrade" value="1">
            <div class="uif-mb-3">
                <label class="uif-label">Upgrade ID</label>
                <input type="text" class="uif-input" value="<?php echo htmlspecialchars($form['id']); ?>" readonly>
                <input type="hidden" id="upgrade_id" name="upgrade_id" value="<?php echo htmlspecialchars($form['id']); ?>">
            </div>
            <div class="uif-mb-3">
                <label for="description" class="uif-label">Description</label>
                <input type="text" class="uif-input" id="description" name="description" value="<?php echo htmlspecialchars($form['description']); ?>" placeholder="Optional summary">
            </div>
            <div class="uif-mb-3">
                <div class="uif-flex uif-flex-wrap uif-justify-between uif-items-center uif-mb-2 uif-gap-2">
                    <label class="uif-label rad-mb-0">Upgrade Code</label>
<?php if (!empty($this->runData['config']['sys']['ai_code_assist_enabled'])) { ?>
                    <div class="uif-flex uif-items-center uif-gap-2">
                        <button type="button" class="uif-btn uif-btn-sm uif-btn-outline-primary" id="upgrade-ai-btn">
                            <span class="rad-me-1" data-uif-icon="spark" aria-hidden="true"></span>Ask AI
                        </button>
                        <small class="uif-text-muted" id="upgrade-ai-status">Shift+Space inside the editor for inline suggestions.</small>
                    </div>
<?php } ?>
                </div>
                <div id="upgrade-editor" style="height: 420px; border: 1px solid #dee2e6;"></div>
                <textarea name="code" id="upgrade_code" class="uif-input uif-hidden"><?php echo htmlspecialchars($form['code']); ?></textarea>
                <?php
                $versions = $this->runData['data']['versions'] ?? [];
                if (!empty($versions)) {
                ?>
                <div class="uif-table-scroll uif-mt-3">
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
                                    <a href="<?php echo $this->runData['route']['rad_admin_url']; ?>/upgrade/downloadversion/<?php echo urlencode($form['id']); ?>/<?php echo urlencode($entry['id']); ?>" class="uif-btn uif-btn-outline-primary uif-btn-sm">
                                        <span data-uif-icon="download" aria-hidden="true"></span>
                                    </a>
                                    <a href="<?php echo $this->runData['route']['rad_admin_url']; ?>/upgrade/diffversion/<?php echo urlencode($form['id']); ?>/<?php echo urlencode($entry['id']); ?>" class="uif-btn uif-btn-outline-info uif-btn-sm">
                                        <span data-uif-icon="arrow-left-right" aria-hidden="true"></span>
                                    </a>
                                    <form action="<?php echo $this->runData['route']['rad_admin_url']; ?>/upgrade/restoreversion/<?php echo urlencode($form['id']); ?>/<?php echo urlencode($entry['id']); ?>" method="post" class="rad-d-inline">
                                        <button type="submit" class="uif-btn uif-btn-outline-danger uif-btn-sm" onclick="return confirm('Restore this version?');">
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
            <button type="submit" class="uif-btn rad-btn-primary"><span class="rad-me-1" data-uif-icon="save" aria-hidden="true"></span>Update Upgrade</button>
        </form>
    </div>
</div>

<script src="<?php echo htmlspecialchars(\RadAdmin\RadAdminAssets::monacoBaseUrl($this->runData), ENT_QUOTES, 'UTF-8'); ?>/loader.js"></script>
<script>
require.config({ paths: { 'vs': '<?php echo htmlspecialchars(\RadAdmin\RadAdminAssets::monacoBaseUrl($this->runData), ENT_QUOTES, 'UTF-8'); ?>' }});

const upgradeAiEndpoint = '<?php echo $aiAssistanceUrl; ?>';
let upgradeEditor;
let upgradeAiBusy = false;

function setUpgradeAiStatus(message, tone = 'muted') {
    const statusEl = document.getElementById('upgrade-ai-status');
    if (!statusEl) {
        return;
    }
    const toneMap = {
        success: 'uif-text-success',
        danger: 'uif-text-danger',
        info: 'uif-text-primary',
        warning: 'uif-text-warning'
    };
    statusEl.className = 'uif-text-sm ' + (toneMap[tone] || 'uif-text-muted');
    statusEl.textContent = message;
}

function triggerUpgradeAiSuggestion() {
    if (!upgradeEditor) {
        return;
    }

    const snippet = upgradeEditor.getValue();
    if (!snippet.trim()) {
        setUpgradeAiStatus('Add some upgrade code before requesting AI.', 'danger');
        return;
    }

    if (upgradeAiBusy) {
        setUpgradeAiStatus('AI request already in progress…', 'warning');
        return;
    }

    upgradeAiBusy = true;
    setUpgradeAiStatus('Fetching suggestion…', 'info');

    const payload = {
        content: snippet,
        upgrade_id: document.getElementById('upgrade_id')?.value || '',
        description: document.getElementById('description')?.value || ''
    };

    fetch(upgradeAiEndpoint, {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify(payload)
    })
    .then(res => res.json())
    .then(data => {
        if (data.suggestion) {
            const cursor = upgradeEditor.getPosition();
            upgradeEditor.executeEdits('aiassist', [{
                range: new monaco.Range(cursor.lineNumber, cursor.column, cursor.lineNumber, cursor.column),
                text: data.suggestion
            }]);
            upgradeEditor.focus();
            setUpgradeAiStatus('Suggestion inserted. Press Ctrl+Z to undo.', 'success');
        } else {
            setUpgradeAiStatus(data.error || 'AI did not return a suggestion.', 'danger');
        }
    })
    .catch(() => {
        setUpgradeAiStatus('Unable to reach AI service.', 'danger');
    })
    .finally(() => {
        upgradeAiBusy = false;
    });
}

window.addEventListener('load', function() {
    const aiButton = document.getElementById('upgrade-ai-btn');
    if (aiButton) {
        aiButton.addEventListener('click', function(e) {
            e.preventDefault();
            triggerUpgradeAiSuggestion();
        });
    }

    require(['vs/editor/editor.main'], function () {
        const hiddenField = document.getElementById('upgrade_code');
        upgradeEditor = monaco.editor.create(document.getElementById('upgrade-editor'), {
            value: hiddenField.value,
            language: 'php',
            theme: 'vs-dark',
            automaticLayout: true,
            minimap: { enabled: false }
        });

        upgradeEditor.onDidChangeModelContent(function () {
            hiddenField.value = upgradeEditor.getValue();
        });

        upgradeEditor.onKeyUp(function(e) {
            if (aiButton && e.shiftKey && e.code === 'Space') {
                e.preventDefault();
                e.stopPropagation();
                triggerUpgradeAiSuggestion();
            }
        });
    });
});
</script>
