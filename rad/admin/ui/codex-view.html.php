<?php
$codex = $this->runData['data']['codex'] ?? [];
$defaultRoot = $codex['default_root'] ?? '';
$microservices = $codex['microservices'] ?? [];
$roots = $codex['roots'] ?? [];
$activeRoot = $codex['active_root'] ?? 'ms';
if (!defined('CODEX_MONACO_LOADER')) {
    define('CODEX_MONACO_LOADER', true);
    ?>
    <script src="<?php echo htmlspecialchars(\RadAdmin\RadAdminAssets::monacoBaseUrl($this->runData), ENT_QUOTES, 'UTF-8'); ?>/loader.js"></script>
    <script>
    require.config({ paths: { 'vs': '<?php echo htmlspecialchars(\RadAdmin\RadAdminAssets::monacoBaseUrl($this->runData), ENT_QUOTES, 'UTF-8'); ?>' }});
    </script>
    <script src="<?php echo htmlspecialchars(\RadAdmin\RadAdminAssets::monacoBaseUrl($this->runData), ENT_QUOTES, 'UTF-8'); ?>/editor/editor.main.nls.js"></script>
    <script src="<?php echo htmlspecialchars(\RadAdmin\RadAdminAssets::monacoBaseUrl($this->runData), ENT_QUOTES, 'UTF-8'); ?>/editor/editor.main.js"></script>
    <?php
}
?>
<div class="codex-shell" data-admin-url="<?php echo htmlspecialchars($this->runData['route']['rad_admin_url'] ?? '', ENT_QUOTES, 'UTF-8'); ?>">
    <div class="codex-panel codex-tree">
        <div class="codex-panel-header uif-flex uif-justify-between uif-items-center">
            <div>
                <h6 class="rad-mb-0">File Explorer</h6>
            </div>
            <div class="rad-btn-group rad-btn-group-sm">
                <button class="uif-btn uif-btn-outline-neutral" id="codex-refresh-tree" type="button">
                    <span data-uif-icon="repeat" aria-hidden="true"></span>
                </button>
                <button class="uif-btn uif-btn-outline-neutral" id="codex-toggle-tree" type="button" aria-label="Toggle explorer panel"
                        onclick="return window.codexTogglePanel ? window.codexTogglePanel('tree', event) : false;">
                    <span data-uif-icon="chevrons-left" aria-hidden="true"></span>
                </button>
            </div>
        </div>
        <?php if (!empty($roots)) { ?>
            <div class="codex-root-switcher rad-btn-group rad-btn-group-sm uif-w-full" id="codex-root-switcher" role="group" aria-label="Root selector">
                <?php foreach ($roots as $key => $info) { ?>
                    <button type="button"
                            class="uif-btn uif-btn-outline-primary <?php echo $key === $activeRoot ? 'active' : ''; ?>"
                            data-rootkey="<?php echo htmlspecialchars($key); ?>">
                        <?php echo htmlspecialchars($info['label']); ?>
                    </button>
                <?php } ?>
            </div>
        <?php } ?>
        <div class="codex-tree-search uif-mt-2">
            <label class="uif-sr-only" for="codex-tree-filter">Search files</label>
            <div class="uif-input-group rad-input-group-sm">
                <span class="uif-input-group-addon"><span data-uif-icon="search" aria-hidden="true"></span></span>
                <input type="text" id="codex-tree-filter" class="uif-input" placeholder="Filter files or folders">
                <button class="uif-btn uif-btn-outline-neutral" type="button" id="codex-tree-filter-clear"><span data-uif-icon="close" aria-hidden="true"></span></button>
            </div>
            <div class="codex-tree-meta uif-text-muted uif-text-sm uif-mt-1">
                <span id="codex-tree-count">0 files</span>
                <span class="rad-mx-1 uif-text-muted">•</span>
                <span id="codex-tree-folder-count">0 folders</span>
            </div>
        </div>
        <div class="codex-tree-root" data-root="<?php echo htmlspecialchars($defaultRoot); ?>" data-rootkey="<?php echo htmlspecialchars($activeRoot); ?>">
            <ul class="rad-list-unstyled rad-mb-0" id="codex-tree">
                <?php if (!empty($microservices)) { ?>
                    <?php foreach ($microservices as $ms) { ?>
                        <li class="codex-tree-item codex-tree-folder" data-type="ms" data-path="<?php echo htmlspecialchars($ms); ?>">
                            <span class="rad-me-1" data-uif-icon="folder-open" aria-hidden="true"></span><span><?php echo htmlspecialchars($ms); ?></span>
                            <ul class="rad-list-unstyled rad-ms-3 uif-mt-2 rad-collapse"></ul>
                        </li>
                    <?php } ?>
                <?php } else { ?>
                    <li class="uif-text-muted uif-text-sm">Select a root to load files.</li>
                <?php } ?>
            </ul>
        </div>
    </div>

    <div class="codex-panel codex-editor rad-position-relative">
        <div class="codex-panel-header codex-editor-header">
            <div class="codex-header-top uif-flex uif-justify-between uif-items-center">
                <div class="rad-me-3">
                    <h6 class="rad-mb-0" id="codex-active-file">No file selected</h6>
                    <small class="uif-text-muted" id="codex-active-path"></small>
                </div>
                <div class="uif-flex uif-items-center uif-gap-2 uif-flex-wrap codex-header-actions">
                    <button class="uif-btn uif-btn-sm uif-btn-warning" id="codex-save-version">
                        <span data-uif-icon="save" aria-hidden="true"></span> Save & Version
                    </button>
                    <div class="rad-btn-group rad-btn-group-sm rad-flex-nowrap" role="group">
                        <button class="uif-btn uif-btn-outline-neutral" id="codex-undo"><span data-uif-icon="rotate-counter-clockwise" aria-hidden="true"></span></button>
                        <button class="uif-btn uif-btn-outline-neutral" id="codex-redo"><span data-uif-icon="refresh" aria-hidden="true"></span></button>
                        <button class="uif-btn uif-btn-outline-neutral" id="codex-format"><span data-uif-icon="code-block" aria-hidden="true"></span></button>
                        <button class="uif-btn uif-btn-outline-neutral" id="codex-wrap"><span data-uif-icon="textarea" aria-hidden="true"></span></button>
                        <button class="uif-btn uif-btn-outline-danger" id="codex-fix"><span data-uif-icon="wand" aria-hidden="true"></span> Fix Selection</button>
                    </div>
                </div>
            </div>
            <div class="codex-header-status uif-text-muted uif-text-sm" id="codex-save-status">Idle</div>
        </div>
        <div id="codex-editor" class="codex-editor-canvas"></div>
        <div id="codex-diff-panel" class="codex-diff-panel uif-hidden">
            <div class="codex-diff-header uif-flex uif-justify-between uif-items-center">
                <div>
                    <h6 class="rad-mb-0" id="codex-diff-title">Patch Preview</h6>
                    <small class="uif-text-muted" id="codex-diff-subtitle">Review changes before applying</small>
                </div>
                <div class="rad-btn-group rad-btn-group-sm">
                    <button type="button" class="uif-btn uif-btn-outline-neutral" id="codex-diff-cancel">
                        <span data-uif-icon="close" aria-hidden="true"></span> Discard
                    </button>
                    <button type="button" class="uif-btn rad-btn-primary" id="codex-diff-apply">
                        <span data-uif-icon="check" aria-hidden="true"></span> Apply Patch
                    </button>
                </div>
            </div>
            <div id="codex-diff-editor" class="codex-diff-editor"></div>
        </div>
    </div>

        <div class="codex-panel codex-ai" id="codex-ai-panel">
            <div class="codex-panel-header uif-flex uif-justify-between uif-items-center">
                <div>
                    <h6 class="rad-mb-0">Chat &amp; Tools</h6>
            </div>
            <button class="uif-btn uif-btn-sm uif-btn-outline-neutral" id="codex-toggle-ai" type="button" aria-label="Toggle AI assistant panel"
                    onclick="return window.codexTogglePanel ? window.codexTogglePanel('ai', event) : false;">
                <span data-uif-icon="chevrons-right" aria-hidden="true"></span>
            </button>
        </div>
        <div class="codex-ai-body">
            <div class="codex-ai-card codex-ai-messages-card">
                <h6 class="rad-fw-semibold uif-text-sm uif-text-muted rad-text-uppercase uif-mb-2">Conversation</h6>
                <div class="codex-ai-messages" id="codex-ai-messages">
                </div>
            </div>
            <form id="codex-ai-form" class="codex-ai-input" onsubmit="return false;">
                <div class="codex-ai-composer">
                    <textarea class="uif-input uif-w-full" rows="3" placeholder="Ask the AI assistant to refactor or review..." id="codex-ai-text"></textarea>
                </div>
                <div class="codex-composer-bar uif-flex uif-items-center uif-mt-2">
                    <div class="rad-btn-group codex-quick-inline" role="group" aria-label="Quick actions">
                        <button type="button" class="uif-btn uif-btn-secondary codex-icon-btn codex-quick-btn" title="Suggest improvements" data-codex-prompt="Suggest improvements for readability, performance, and security.">
                            <span data-uif-icon="spark" aria-hidden="true"></span>
                        </button>
                        <button type="button" class="uif-btn uif-btn-secondary codex-icon-btn codex-quick-btn" title="Review file" data-codex-prompt="Review this file for bugs and best practices." id="codex-quick-review">
                            <span data-uif-icon="search" aria-hidden="true"></span>
                        </button>
                        <button type="button" class="uif-btn uif-btn-secondary codex-icon-btn codex-quick-btn" title="Summarize file" data-codex-prompt="Summarize what this file does.">
                            <span data-uif-icon="list" aria-hidden="true"></span>
                        </button>
                    </div>
                    <div class="rad-dropup rad-ms-2 rad-position-relative">
                        <button type="button" class="uif-btn uif-btn-secondary codex-icon-btn" id="codex-tool-trigger"
                                onclick="return window.codexToggleTools ? window.codexToggleTools(event) : false;" title="Tools">
                            <span data-uif-icon="sliders" aria-hidden="true"></span>
                        </button>
                        <div class="codex-tool-menu dropup-menu uif-shadow-sm uif-hidden" id="codex-tool-menu">
                            <div class="rad-list-group rad-list-group-flush codex-tool-options">
                                <button type="button" class="rad-list-group-item rad-list-group-item-action codex-tool-option" data-tool-text="read_file">read_file</button>
                                <button type="button" class="rad-list-group-item rad-list-group-item-action codex-tool-option" data-tool-text="write_file">write_file</button>
                                <button type="button" class="rad-list-group-item rad-list-group-item-action codex-tool-option" data-tool-text="apply_patch">apply_patch</button>
                                <button type="button" class="rad-list-group-item rad-list-group-item-action codex-tool-option" data-tool-text="search_files">search_files</button>
                                <button type="button" class="rad-list-group-item rad-list-group-item-action codex-tool-option" data-tool-text="run_sql">run_sql</button>
                            </div>
                        </div>
                    </div>
                    <button type="button" class="uif-btn rad-btn-primary codex-send-btn rad-ms-auto" aria-label="Send message"
                            onclick="return window.codexSendMessage ? window.codexSendMessage(event) : false;">
                        <span data-uif-icon="send" aria-hidden="true"></span>
                    </button>
                </div>
                <small class="uif-text-muted rad-d-block uif-mt-2 helper-text">The AI assistant remembers the last few replies.</small>
            </form>
            <div class="codex-ai-card codex-ai-tools">
                <h6 class="rad-fw-semibold uif-text-sm uif-text-muted rad-text-uppercase uif-mb-2">Tool Activity</h6>
                <div class="codex-tool-log uif-text-sm uif-text-muted" id="codex-tool-log">
                    <em>No tool activity yet.</em>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
.codex-shell {
    display: grid;
    grid-template-columns: 260px minmax(0, 1fr) 320px;
    gap: 1rem;
    height: calc(100vh - 160px);
    min-height: 520px;
    align-items: stretch;
}
.codex-shell.tree-panel-collapsed {
    grid-template-columns: 64px minmax(0, 1fr) 320px;
}
.codex-shell.ai-panel-collapsed {
    grid-template-columns: 260px minmax(0, 1fr) 64px;
}
.codex-panel {
    border: 1px solid #dee2e6;
    border-radius: 0.75rem;
    background: #fff;
    display: flex;
    flex-direction: column;
    overflow: hidden;
    min-height: 0;
}
.codex-panel-header {
    padding: 0.75rem 1rem;
    border-bottom: 1px solid #f1f3f5;
    background: #f8f9fa;
}
.codex-editor-header {
    display: flex;
    flex-direction: column;
    gap: 0.35rem;
}
.codex-header-top {
    min-height: 40px;
}
.codex-header-actions {
    flex-wrap: nowrap;
    gap: 0.4rem;
}
.codex-header-actions .rad-btn-group {
    flex-wrap: nowrap;
}
.codex-header-status {
    min-height: 20px;
    padding-top: 0.1rem;
}
.codex-tree {
    overflow-y: auto;
}
.codex-root-switcher {
    display: flex;
    padding: 0.5rem 1rem 0;
    gap: 0.35rem;
    flex-wrap: wrap;
}
.codex-root-switcher .uif-btn {
    flex: 1 1 auto;
}
.codex-tree-root {
    padding: 0.75rem 1rem;
}
.codex-tree-search .uif-input-group-addon,
.codex-tree-search .uif-btn {
    border-radius: 0.5rem;
}
.codex-tree-search input {
    border-radius: 0.5rem;
}
.codex-tree-meta {
    font-size: 0.78rem;
}
.codex-tree-item {
    cursor: pointer;
    padding: 0.25rem 0;
    color: #495057;
}
.codex-tree-item.filtered-out {
    display: none;
}
.codex-tree-item span {
    user-select: none;
}
.codex-tree-item:hover {
    color: #0d6efd;
}
.rad-collapse {
    display: none;
}
.rad-collapse.show {
    display: block;
}
.codex-editor {
    min-height: 520px;
    overflow: hidden;
}
.codex-editor-canvas {
    flex: 1;
    min-height: 480px;
}
.codex-ai {
    font-size: 0.95rem;
    overflow: hidden;
    display: flex;
    flex-direction: column;
    height: 100%;
    min-height: 0;
}

.codex-ai-body {
    display: flex;
    flex-direction: column;
    flex: 1;
    height: 100%;
    min-height: 0;
    padding: 0.35rem 0.65rem 0.45rem;
    gap: 0.4rem;
    overflow-y: auto;
}
.codex-ai-messages {
    flex: 1 1 auto;
    overflow-y: auto;
    border: 1px solid #f1f3f5;
    border-radius: 0.5rem;
    padding: 0.5rem 0.75rem;
    background: #fcfcfd;
    font-size: 0.85rem;
    line-height: 1.35;
    min-height: 140px;
}
.codex-ai-tools code {
    font-size: 0.85rem;
}
.codex-ai-input textarea {
    resize: none;
    min-height: 110px;
    max-height: 140px;
    font-size: 0.9rem;
    padding: 0.55rem 0.65rem;
}
.codex-ai-input {
    flex: 0 0 auto;
    margin: 0;
}
.codex-ai-composer {
    align-items: stretch;
    gap: 0.5rem;
}
.codex-composer-bar {
    background: #f8f9fb;
    border: 1px solid #e5e7eb;
    border-radius: 0.5rem;
    padding: 0.35rem 0.5rem;
    gap: 0.35rem;
}

.codex-ai-card {
    border: 0;
    border-radius: 0;
    padding: 0;
    background: transparent;
    box-shadow: none;
    margin: 0;
}
.codex-ai-context {
    background: #f5f7ff;
}
.codex-ai-quick .uif-btn {
    min-width: 110px;
}

.codex-ai-context-path {
    font-size: 0.82rem;
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
}

.codex-ai-toolchips .uif-badge {
    font-weight: 500;
    margin: 0.15rem;
    padding: 0.35rem 0.6rem;
}
.codex-ai-composer textarea {
    resize: none;
}
.codex-icon-btn {
    border: 1px solid #e5e7eb;
    padding: 0.25rem 0.4rem;
    font-size: 0.95rem;
    color: #495057;
    border-radius: 0.4rem;
    width: 38px;
    height: 34px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
}
.codex-icon-btn:hover {
    color: #0d6efd;
    background: #eef2ff;
    border-color: #d0d7ff;
}
.codex-quick-inline .uif-btn {
    padding-left: 0.5rem;
    padding-right: 0.5rem;
}
.codex-quick-group {
    gap: 0.25rem !important;
}
.codex-tool-menu {
    position: absolute;
    bottom: calc(100% + 8px);
    right: 0;
    min-width: 180px;
    max-height: 220px;
    overflow-y: auto;
    background: #fff;
    border: 1px solid #dce0e5;
    border-radius: 0.6rem;
    box-shadow: 0 12px 30px rgba(15, 23, 42, 0.18);
    z-index: 20;
}
.codex-tool-options .rad-list-group-item {
    font-size: 0.9rem;
    padding: 0.45rem 0.65rem;
    border: 0;
}
.codex-tool-options .rad-list-group-item + .rad-list-group-item {
    border-top: 1px solid #eff1f4;
}
.codex-tool-options .rad-list-group-item:hover,
.codex-tool-options .rad-list-group-item:focus {
    background: #f3f6ff;
}
}

.codex-tool-log {
    max-height: 120px;
    min-height: 80px;
    overflow-y: auto;
    border: 1px dashed #e9ecef;
    border-radius: 0.5rem;
    padding: 0.5rem;
    background: #fcfcfd;
    font-size: 0.84rem;
    line-height: 1.35;
}

.codex-tool-entry {
    display: flex;
    align-items: flex-start;
    gap: 0.5rem;
    margin-bottom: 0.35rem;
}

.codex-tool-entry:last-child {
    margin-bottom: 0;
}

.codex-tool-pill {
    width: 10px;
    height: 10px;
    border-radius: 999px;
    margin-top: 0.4rem;
    background: #adb5bd;
}

.codex-tool-entry.running .codex-tool-pill {
    background: #f7b924;
    box-shadow: 0 0 0 0 rgba(247, 185, 36, 0.5);
    animation: codexPulse 1.5s infinite;
}

.codex-tool-entry.success .codex-tool-pill {
    background: #0cbc87;
    box-shadow: none;
}

.codex-tool-entry.error .codex-tool-pill {
    background: #f06548;
    box-shadow: none;
}

@keyframes codexPulse {
    0% {
        box-shadow: 0 0 0 0 rgba(247, 185, 36, 0.6);
    }
    70% {
        box-shadow: 0 0 0 0.65rem rgba(247, 185, 36, 0);
    }
    100% {
        box-shadow: 0 0 0 0 rgba(247, 185, 36, 0);
    }
}

.codex-diff-panel {
    position: absolute;
    inset: 3.5rem 1rem 1rem;
    background: #fff;
    border: 1px solid #ced4da;
    border-radius: 0.75rem;
    box-shadow: 0 1.5rem 3rem rgba(15, 23, 42, 0.25);
    display: flex;
    flex-direction: column;
    z-index: 10;
}

.codex-diff-panel.uif-hidden {
    display: none;
}

.codex-diff-header {
    padding: 0.75rem 1rem;
    border-bottom: 1px solid #f1f3f5;
    background: #f8f9fa;
    border-radius: 0.75rem 0.75rem 0 0;
}

.codex-diff-editor {
    flex: 1;
    min-height: 320px;
}

.codex-panel.codex-ai.rad-collapsed {
    max-width: 48px;
    min-width: 48px;
}

.codex-panel.codex-ai.rad-collapsed .codex-ai-body,
.codex-panel.codex-ai.rad-collapsed .codex-panel-header h6,
.codex-panel.codex-ai.rad-collapsed .codex-panel-header small {
    display: none;
}
.codex-shell.ai-panel-collapsed .codex-panel.codex-ai {
    min-width: 64px;
    width: 64px;
}
.codex-panel.codex-tree.rad-collapsed .codex-tree-root,
.codex-panel.codex-tree.rad-collapsed .codex-root-switcher,
.codex-panel.codex-tree.rad-collapsed .codex-tree-search,
.codex-panel.codex-tree.rad-collapsed .codex-tree-meta {
    display: none !important;
}
.codex-panel.codex-tree.rad-collapsed .codex-panel-header h6,
.codex-panel.codex-tree.rad-collapsed .codex-panel-header small {
    display: none;
}
.codex-panel.codex-tree.rad-collapsed {
    width: 64px;
    min-width: 64px;
}
.codex-panel.codex-tree.rad-collapsed .codex-panel-header {
    justify-content: center;
}

@media (max-width: 1200px) {
    .codex-shell {
        grid-template-columns: 220px minmax(0, 1fr);
    }
    .codex-ai {
        grid-column: 1 / -1;
        order: 3;
    }
}
@media (max-width: 768px) {
    .codex-shell {
        grid-template-columns: 1fr;
    }
}

/* Chat message formatting */
.codex-chat-msg {
    border: 1px solid #e9ecef;
    border-radius: 0.65rem;
    padding: 0.6rem 0.75rem;
    margin-bottom: 0.55rem;
    background: #fff;
}
.codex-chat-meta .codex-chat-badge {
    display: inline-block;
    padding: 0.15rem 0.5rem;
    border-radius: 999px;
    font-size: 0.75rem;
    font-weight: 600;
}
.codex-chat-badge.role-you { background: #e7f1ff; color: #0b5ed7; }
.codex-chat-badge.role-user { background: #e7f1ff; color: #0b5ed7; }
.codex-chat-badge.role-codex,
.codex-chat-badge.role-assistant { background: #e8fff5; color: #0a8754; }
.codex-chat-badge.role-tool { background: #fff3cd; color: #947100; }
.codex-chat-badge.role-system { background: #f1f3f5; color: #495057; }

.codex-chat-body p {
    margin-bottom: 0.35rem;
}
.codex-chat-body code {
    background: #f8f9fa;
    padding: 0.05rem 0.35rem;
    border-radius: 0.35rem;
    font-size: 0.82rem;
}
.codex-chat-list {
    margin: 0 0 0.5rem 1.1rem;
    padding-left: 0.2rem;
}
.codex-chat-list li {
    margin-bottom: 0.25rem;
}
.codex-chat-code {
    background: #0f172a;
    color: #e2e8f0;
    border: 1px solid #0b1224;
}
.codex-chat-code pre {
    margin: 0;
    white-space: pre;
    overflow-x: auto;
    max-height: 260px;
    overflow-y: auto;
}
.codex-chat-code code {
    background: transparent;
    color: inherit;
    font-size: 0.82rem;
}
.codex-copy-code {
    font-size: 0.8rem;
}
.codex-chat-toggle {
    font-size: 0.85rem;
}
.codex-chat-msg.is-collapsible:not(.is-expanded) .codex-chat-body::after {
    content: '';
    display: block;
    height: 2rem;
    margin-top: -2rem;
    background: linear-gradient(180deg, rgba(255,255,255,0) 0%, #fff 100%);
}
.codex-send-btn {
    height: 42px;
    border-radius: 0.5rem;
}
.helper-text {
    font-size: 0.85rem;
}
</style>

<?php
$jsPath = $this->runData['config']['dir']['admin'] . '/ui/codex-view.js.php';
if (file_exists($jsPath)) {
    include $jsPath;
}
?>
