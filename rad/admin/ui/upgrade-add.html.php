<?php
$form = $this->runData['data']['form'];
$aiAssistanceUrl = $this->runData['config']['sys']['base_url'] . '/rad-admin/upgrade/aiassist';
?>
<link rel="stylesheet" href="<?php echo htmlspecialchars(\RadAdmin\RadAdminAssets::monacoBaseUrl($this->runData), ENT_QUOTES, 'UTF-8'); ?>/editor/editor.main.css">

<div class="uif-card uif-mb-4">
    <div class="uif-card-body">
        <h5 class="uif-card-title uif-mb-3">Create Upgrade Script</h5>
        <p class="uif-text-muted">Provide a unique identifier and PHP code that returns an upgrade definition array. The file will be saved inside <code>rad/upgrades</code>.</p>
        <form method="post">
            <input type="hidden" name="save_upgrade" value="1">
            <div class="uif-mb-3">
                <label for="upgrade_id" class="uif-label">Upgrade ID</label>
                <input type="text" class="uif-input" id="upgrade_id" name="upgrade_id" value="<?php echo htmlspecialchars($form['id']); ?>" readonly>
                <div class="rad-field-help">System generated identifier. File will be saved as <code><?php echo htmlspecialchars($form['id']); ?>.php</code>.</div>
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
                <div id="upgrade-editor" style="height: 400px; border: 1px solid #dee2e6;"></div>
                <textarea name="code" id="upgrade_code" class="uif-input uif-hidden"><?php echo htmlspecialchars($form['code']); ?></textarea>
                <div class="rad-field-help">Code must return an array with keys <code>id</code>, <code>description</code> and a <code>run</code> callable.</div>
            </div>
            <button type="submit" class="uif-btn rad-btn-primary"><span class="rad-me-1" data-uif-icon="save" aria-hidden="true"></span>Save Upgrade</button>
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
