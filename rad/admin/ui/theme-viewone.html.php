<?php
$detail = $this->runData['data']['template_detail'] ?? [];
$stats = $detail['stats'] ?? [];
$usage = $detail['usage'] ?? [];
$history = $detail['history'] ?? [];
$versions = $detail['versions'] ?? [];
$templateName = $detail['name'] ?? '';
$templateFile = $detail['file'] ?? ($templateName . '.tpl.php');
$templatePath = $detail['path'] ?? '';
$templateCode = $detail['code'] ?? '';
$radAdminUrl = $this->runData['route']['rad_admin_url'];
$timezone = $this->runData['entity']['timezone'] ?? ($this->runData['config']['sys']['timezone_default'] ?? 'UTC');
$backUrl = $this->runData['route']['backlink'] ?? ($radAdminUrl . '/theme/view');
$duplicateUrl = $radAdminUrl . '/theme/duplicate/' . urlencode($templateName);
$saveUrl = $this->runData['config']['sys']['base_url'] . '/rad-admin/theme/savetpl/template/' . urlencode($templateName);
$aiUrl = $this->runData['config']['sys']['base_url'] . '/rad-admin/theme/aiassist/' . urlencode($templateName);
$agentContextUrl = $this->runData['config']['sys']['base_url'] . '/rad-admin/theme/agentcontext/' . urlencode($templateName);
$agentPlanUrl = $this->runData['config']['sys']['base_url'] . '/rad-admin/theme/agentplan/' . urlencode($templateName);
$agentPatchUrl = $this->runData['config']['sys']['base_url'] . '/rad-admin/theme/agentpatch/' . urlencode($templateName);
$availableTemplates = $detail['available_templates'] ?? [];
?>
<style>
    .theme-workspace-hero,
    .theme-workspace-card {
        border: 0;
        box-shadow: 0 0.125rem 0.5rem rgba(0, 0, 0, 0.06);
    }
    .theme-workspace-chip {
        display: inline-flex;
        align-items: center;
        gap: 0.35rem;
        padding: 0.3rem 0.55rem;
        border-radius: 999px;
        background: #f8f9fa;
        border: 1px solid #e9ecef;
        font-size: 0.78rem;
        color: #495057;
    }
    .theme-stepbar {
        display: grid;
        grid-template-columns: repeat(5, minmax(0, 1fr));
        gap: 0.6rem;
    }
    .theme-step {
        border: 1px solid #dee2e6;
        border-radius: 0.65rem;
        padding: 0.65rem 0.75rem;
        background: #fff;
    }
    .theme-step.is-active {
        border-color: #0d6efd;
        background: #eef5ff;
    }
    .theme-step.is-done {
        border-color: #198754;
        background: #eefaf2;
    }
    .theme-step-label {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 1.35rem;
        height: 1.35rem;
        border-radius: 50%;
        background: #e9ecef;
        color: #495057;
        font-weight: 700;
        font-size: 0.72rem;
    }
    .theme-step.is-active .theme-step-label,
    .theme-step.is-done .theme-step-label {
        color: #fff;
    }
    .theme-step.is-active .theme-step-label {
        background: #0d6efd;
    }
    .theme-step.is-done .theme-step-label {
        background: #198754;
    }
    .theme-step-title {
        font-size: 0.92rem;
        font-weight: 700;
        margin-top: 0.45rem;
    }
    .theme-step-copy {
        font-size: 0.78rem;
        line-height: 1.35;
        color: #6c757d;
        margin-top: 0.15rem;
    }
    .theme-tab-pane {
        display: none;
    }
    .theme-tab-pane.active {
        display: block;
    }
    .theme-workspace-sidebar {
        position: sticky;
        top: 1.5rem;
    }
    .theme-workspace-grid {
        display: grid;
        grid-template-columns: minmax(0, 1fr) 360px;
        gap: 1rem;
        align-items: start;
    }
    .theme-workspace-main,
    .theme-workspace-aside {
        min-width: 0;
    }
    .theme-workspace-aside {
        width: 100%;
    }
    .theme-workspace-sidebar .uif-card {
        border-radius: 0.6rem;
    }
    .theme-workspace-sidebar .rad-card-header {
        padding: 0.65rem 0.85rem;
    }
    .theme-workspace-sidebar .uif-card-body {
        padding: 0.85rem;
    }
    .theme-workspace-sidebar .uif-label {
        margin-bottom: 0.35rem;
        font-size: 0.84rem;
        font-weight: 600;
    }
    .theme-workspace-sidebar .uif-text-sm,
    .theme-workspace-sidebar .rad-field-help {
        font-size: 0.78rem;
    }
    .theme-workspace-sidebar .uif-btn {
        white-space: nowrap;
    }
    .theme-agent-action-row {
        display: flex;
        gap: 0.45rem;
        flex-wrap: nowrap;
    }
    .theme-agent-action-row .uif-btn {
        flex: 1 1 0;
        min-width: 0;
        padding-left: 0.55rem;
        padding-right: 0.55rem;
    }
    .theme-agent-progress.is-busy {
        border-color: #86b7fe;
        background: #eef5ff;
    }
    .theme-agent-scroll {
        max-height: 180px;
        overflow-y: auto;
    }
    .theme-context-pill {
        display: inline-block;
        padding: 0.2rem 0.55rem;
        border-radius: 999px;
        background: #f1f3f5;
        color: #495057;
        font-size: 0.8rem;
        margin: 0 0.35rem 0.35rem 0;
    }
    .theme-editor-toolbar {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 0.75rem;
        flex-wrap: nowrap;
        overflow-x: auto;
    }
    .theme-editor-toolbar-group {
        display: flex;
        align-items: center;
        gap: 0.6rem;
        flex: 0 0 auto;
        white-space: nowrap;
    }
    .theme-editor-toolbar-group--grow {
        flex: 1 1 auto;
        min-width: 0;
    }
    .theme-inline-status {
        min-width: 140px;
        font-size: 0.82rem;
    }
    .theme-inline-divider {
        width: 1px;
        align-self: stretch;
        background: #dee2e6;
    }
    .theme-toolbar-secondary {
        display: inline-flex;
        align-items: center;
        gap: 0.35rem;
        padding: 0.15rem 0.25rem;
        border: 1px solid #dee2e6;
        border-radius: 0.45rem;
        background: #fff;
    }
    .theme-toolbar-secondary .uif-btn {
        border: 0;
        box-shadow: none;
    }
    .theme-version-table {
        font-size: 0.84rem;
    }
    .theme-version-table th,
    .theme-version-table td {
        padding: 0.45rem 0.5rem;
        vertical-align: middle;
    }
    .theme-version-table th,
    .theme-version-nowrap {
        white-space: nowrap;
    }
    .theme-version-actions {
        display: inline-flex;
        gap: 0.3rem;
        flex-wrap: nowrap;
    }
    .theme-version-actions .uif-btn {
        padding: 0.2rem 0.45rem;
        line-height: 1.1;
    }
    #theme-code-fullscreen:fullscreen,
    #theme-code-fullscreen:-webkit-full-screen {
        background: #111827;
        padding: 0.75rem;
        overflow: auto;
    }
    #theme-code-fullscreen:fullscreen .uif-card,
    #theme-code-fullscreen:-webkit-full-screen .uif-card {
        height: calc(100vh - 1.5rem);
        margin: 0;
    }
    #theme-code-fullscreen:fullscreen .uif-card-body,
    #theme-code-fullscreen:-webkit-full-screen .uif-card-body {
        height: calc(100% - 56px);
    }
    #theme-code-fullscreen:fullscreen #theme_code_editor,
    #theme-code-fullscreen:-webkit-full-screen #theme_code_editor {
        height: 100% !important;
    }
    @media (max-width: 1199.98px) {
        .theme-workspace-sidebar {
            position: static;
        }
        .theme-workspace-grid {
            grid-template-columns: 1fr;
        }
        .theme-stepbar {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }
    }
    @media (max-width: 767.98px) {
        .theme-stepbar {
            grid-template-columns: 1fr;
        }
        .theme-editor-toolbar {
            display: block;
            overflow-x: visible;
        }
        .theme-editor-toolbar-group {
            flex-wrap: wrap;
            white-space: normal;
            margin-bottom: 0.75rem;
        }
        .theme-inline-divider {
            display: none;
        }
        .theme-agent-action-row {
            flex-wrap: wrap;
        }
        .theme-agent-action-row .uif-btn {
            flex: 1 1 calc(50% - 0.45rem);
        }
    }
</style>

<div class="uif-card theme-workspace-hero uif-mb-3">
    <div class="uif-card-body uif-flex uif-justify-between uif-items-center uif-flex-wrap uif-gap-3">
        <div>
            <div class="uif-flex uif-flex-wrap uif-gap-2 uif-mb-2">
                <span class="theme-workspace-chip"><span data-uif-icon="file-code" aria-hidden="true"></span><?php echo htmlspecialchars($templateFile); ?></span>
                <span class="theme-workspace-chip"><span data-uif-icon="columns" aria-hidden="true"></span><?php echo htmlspecialchars($stats['lines'] ?? '—'); ?> lines</span>
                <span class="theme-workspace-chip"><span data-uif-icon="hard-drive" aria-hidden="true"></span><?php echo htmlspecialchars($stats['size_human'] ?? '—'); ?></span>
                <span class="theme-workspace-chip"><span data-uif-icon="org-chart" aria-hidden="true"></span><?php echo count($usage); ?> usages</span>
            </div>
            <h5 class="uif-mb-1">Theme Template Workspace</h5>
            <div class="uif-text-sm uif-text-muted">Edit the template, review the patch, and version the result from one workspace.</div>
            <div class="uif-text-sm uif-text-muted uif-mt-2"><strong>Path:</strong> <?php echo htmlspecialchars($templatePath); ?></div>
        </div>
        <div class="uif-flex uif-gap-2 uif-flex-wrap">
            <button type="button" class="uif-btn uif-btn-outline-neutral uif-btn-sm" id="theme-open-versions-top">
                <span class="rad-me-1" data-uif-icon="history" aria-hidden="true"></span>Versions
            </button>
            <a href="<?php echo $duplicateUrl; ?>" class="uif-btn uif-btn-outline-neutral uif-btn-sm">
                <span class="rad-me-1" data-uif-icon="copy" aria-hidden="true"></span>Duplicate
            </a>
        </div>
    </div>
</div>

<div class="uif-card theme-workspace-card uif-mb-3">
    <div class="uif-card-body">
        <div class="theme-stepbar">
            <div class="theme-step is-active" id="theme-step-context">
                <div class="theme-step-label">1</div>
                <div class="theme-step-title">Capture Task</div>
                <div class="theme-step-copy">Describe the theme change and the expected UI outcome.</div>
            </div>
            <div class="theme-step" id="theme-step-plan">
                <div class="theme-step-label">2</div>
                <div class="theme-step-title">Review Plan</div>
                <div class="theme-step-copy">Check shared usage, risks, and file scope before patching.</div>
            </div>
            <div class="theme-step" id="theme-step-patch">
                <div class="theme-step-label">3</div>
                <div class="theme-step-title">Review Patch</div>
                <div class="theme-step-copy">Inspect the proposed markup diff without changing the editor yet.</div>
            </div>
            <div class="theme-step" id="theme-step-apply">
                <div class="theme-step-label">4</div>
                <div class="theme-step-title">Apply</div>
                <div class="theme-step-copy">Write the template only after explicit approval and checksum validation.</div>
            </div>
            <div class="theme-step" id="theme-step-version">
                <div class="theme-step-label">5</div>
                <div class="theme-step-title">Versioned</div>
                <div class="theme-step-copy">Capture the new template state as a restorable version snapshot.</div>
            </div>
        </div>
    </div>
</div>

<div class="theme-workspace-grid">
    <div class="theme-workspace-main">
        <ul class="rad-navigation rad-tab-list uif-mb-3" id="theme-workspace-tabs" role="tablist">
            <li class="rad-nav-item" role="presentation">
                <button class="rad-nav-link active" type="button" id="theme-tab-editor" data-theme-tab="editor" aria-selected="true">
                    <span class="rad-me-1" data-uif-icon="code-block" aria-hidden="true"></span>Code Editor
                </button>
            </li>
<?php if (!empty($this->runData['config']['sys']['ai_code_assist_enabled'])) { ?>
            <li class="rad-nav-item" role="presentation">
                <button class="rad-nav-link" type="button" id="theme-tab-patch" data-theme-tab="patch" aria-selected="false">
                    <span class="rad-me-1" data-uif-icon="file-diff" aria-hidden="true"></span>Patch Review
                    <span class="uif-badge rad-bg-secondary rad-ms-1 uif-hidden" id="theme-tab-patch-badge">Ready</span>
                </button>
            </li>
<?php } ?>
            <li class="rad-nav-item" role="presentation">
                <button class="rad-nav-link" type="button" id="theme-tab-versions" data-theme-tab="versions" aria-selected="false">
                    <span class="rad-me-1" data-uif-icon="history" aria-hidden="true"></span>Version History
                </button>
            </li>
        </ul>

        <div class="theme-tab-pane active" id="theme-pane-editor">
            <div id="theme-code-fullscreen">
                <div class="uif-card theme-workspace-card">
                    <div class="rad-card-header uif-flex uif-justify-between uif-items-center uif-gap-2">
                        <span class="rad-fw-semibold"><?php echo htmlspecialchars($templateFile); ?></span>
                        <div class="theme-editor-toolbar">
                            <div class="theme-editor-toolbar-group theme-editor-toolbar-group--grow">
                                <div class="rad-btn-group rad-btn-group-sm" role="group" aria-label="Theme editor toolbar">
                                    <button class="uif-btn uif-btn-outline-neutral" onclick="themePerformUndo()" title="Undo"><span data-uif-icon="rotate-counter-clockwise" aria-hidden="true"></span></button>
                                    <button class="uif-btn uif-btn-outline-neutral" onclick="themePerformRedo()" title="Redo"><span data-uif-icon="refresh" aria-hidden="true"></span></button>
                                    <button class="uif-btn uif-btn-outline-neutral" onclick="themeToggleComment()" title="Toggle Comment"><span data-uif-icon="ban" aria-hidden="true"></span></button>
                                    <button class="uif-btn uif-btn-outline-neutral" onclick="themeFormatCode()" title="Format Code"><span data-uif-icon="code-block" aria-hidden="true"></span></button>
                                    <button class="uif-btn uif-btn-outline-neutral" onclick="themeGoToLine()" title="Go to Line"><span data-uif-icon="upload" aria-hidden="true"></span></button>
                                    <button class="uif-btn uif-btn-outline-neutral" onclick="themeToggleWrap()" title="Toggle Line Wrap"><span data-uif-icon="textarea" aria-hidden="true"></span></button>
                                    <button class="uif-btn uif-btn-outline-neutral" onclick="themeFindReplace()" title="Find and Replace"><span data-uif-icon="search" aria-hidden="true"></span></button>
                                </div>
                                <small class="uif-text-muted rad-text-nowrap theme-inline-status" id="theme-save-status">All changes saved.</small>
                            </div>
                            <div class="theme-inline-divider"></div>
                            <div class="theme-editor-toolbar-group">
                                <button type="button" class="uif-btn uif-btn-sm uif-btn-warning" id="theme-version-btn">
                                    <span data-uif-icon="save" aria-hidden="true"></span> Save & Version
                                </button>
                                <div class="theme-toolbar-secondary">
                                    <button type="button" class="uif-btn uif-btn-sm uif-btn-outline-neutral" id="theme-open-versions-editor" title="Version History">
                                        <span data-uif-icon="history" aria-hidden="true"></span>
                                    </button>
                                    <button type="button" class="uif-btn uif-btn-sm uif-btn-outline-neutral" id="theme-fullscreen-btn" onclick="themeToggleFullscreen()" title="Full screen mode">
                                        <span data-uif-icon="maximize" id="theme-fullscreen-icon" aria-hidden="true"></span>
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="uif-card-body rad-px-0 rad-py-0">
                        <div id="theme_code_editor" style="height: 760px; width: 100%;"></div>
                    </div>
                </div>
            </div>
        </div>

<?php if (!empty($this->runData['config']['sys']['ai_code_assist_enabled'])) { ?>
        <div class="theme-tab-pane" id="theme-pane-patch">
            <div class="uif-card theme-workspace-card">
                <div class="rad-card-header uif-flex uif-justify-between uif-items-center uif-gap-2">
                    <div>
                        <strong>Agent Patch Preview</strong>
                        <div class="uif-text-sm uif-text-muted" id="theme-agent-diff-summary">No patch generated yet.</div>
                    </div>
                    <div class="uif-flex uif-gap-2">
                        <button type="button" class="uif-btn uif-btn-outline-neutral" id="theme-agent-diff-discard">
                            <span data-uif-icon="close" aria-hidden="true"></span> Discard
                        </button>
                        <button type="button" class="uif-btn rad-btn-primary" id="theme-agent-apply">
                            <span data-uif-icon="check" aria-hidden="true"></span> <span id="theme-agent-apply-label">Apply + Version</span>
                        </button>
                    </div>
                </div>
                <div class="uif-card-body">
                    <div class="uif-text-sm uif-text-muted uif-mb-2" id="theme-agent-diff-meta">Generate a patch to review it here while keeping the template editor unchanged.</div>
                    <div class="uif-text-sm uif-mb-3" id="theme-agent-diff-warnings">
                        <div class="uif-alert rad-alert-light uif-border rad-mb-0 uif-text-sm">Patch review opens in this tab. Nothing is written back until you explicitly apply.</div>
                    </div>
                    <div id="theme-agent-diff-editor" style="height: 520px; width: 100%; border: 1px solid #dee2e6; border-radius: 0.5rem;"></div>
                </div>
            </div>
        </div>

<?php } ?>
        <div class="theme-tab-pane" id="theme-pane-versions">
            <div class="uif-card theme-workspace-card">
                <div class="uif-card-body">
                    <h5 class="uif-card-title uif-mb-3">Version History</h5>
                    <div id="theme-versions-empty" class="uif-alert rad-alert-secondary rad-mb-0<?php echo empty($versions) ? '' : ' uif-hidden'; ?>">No saved versions yet.</div>
                    <div id="theme-versions-table-wrap"<?php echo empty($versions) ? ' class="uif-hidden"' : ''; ?>>
                        <div class="uif-table-scroll">
                            <table class="uif-table rad-table-sm rad-align-middle rad-mb-0 theme-version-table">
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
                                <tbody id="theme-versions-body">
                                    <?php foreach ($versions as $version) { ?>
                                        <tr data-version-id="<?php echo htmlspecialchars($version['id']); ?>">
                                            <td class="rad-fw-semibold theme-version-nowrap"><?php echo htmlspecialchars($version['id']); ?></td>
                                            <td class="theme-version-nowrap"><?php echo isset($version['timestamp']) ? \Core\Sys\TimeHelper::formatUtc($version['timestamp'], $timezone) : '—'; ?></td>
                                            <td class="theme-version-nowrap"><?php echo htmlspecialchars($version['user'] ?? 'RAD Admin'); ?></td>
                                            <td class="theme-version-nowrap"><?php echo htmlspecialchars($version['size_human'] ?? '—'); ?></td>
                                            <td><?php echo htmlspecialchars($version['note'] ?? ''); ?></td>
                                            <td class="uif-text-right theme-version-nowrap">
                                                <span class="theme-version-actions">
                                                    <a href="<?php echo $radAdminUrl; ?>/theme/downloadversion/<?php echo urlencode($templateName); ?>/<?php echo urlencode($version['id']); ?>" class="uif-btn uif-btn-outline-primary uif-btn-sm" title="Download Version">
                                                        <span data-uif-icon="download" aria-hidden="true"></span>
                                                    </a>
                                                    <a href="<?php echo $radAdminUrl; ?>/theme/diffversion/<?php echo urlencode($templateName); ?>/<?php echo urlencode($version['id']); ?>" class="uif-btn uif-btn-outline-info uif-btn-sm" title="Compare Version">
                                                        <span data-uif-icon="arrow-left-right" aria-hidden="true"></span>
                                                    </a>
                                                    <form action="<?php echo $radAdminUrl; ?>/theme/restoreversion/<?php echo urlencode($templateName); ?>/<?php echo urlencode($version['id']); ?>" method="post" class="rad-d-inline">
                                                        <button type="submit" class="uif-btn uif-btn-outline-danger uif-btn-sm" title="Restore Version" onclick="return confirm('Restore this version?');">
                                                            <span data-uif-icon="rotate-counter-clockwise" aria-hidden="true"></span>
                                                        </button>
                                                    </form>
                                                </span>
                                            </td>
                                        </tr>
                                    <?php } ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="theme-workspace-aside">
        <div class="theme-workspace-sidebar">
<?php if (!empty($this->runData['config']['sys']['ai_code_assist_enabled'])) { ?>
            <div class="uif-card uif-mb-3">
                <div class="rad-card-header uif-flex uif-justify-between uif-items-center">
                    <div>
                        <strong>Agent Workspace</strong>
                        <div class="uif-text-sm uif-text-muted">Prompt, plan, patch, apply</div>
                    </div>
                    <span class="uif-badge uif-bg-surface rad-text-dark uif-border">THEME</span>
                </div>
                <div class="uif-card-body uif-flex uif-flex-col uif-gap-3">
                    <div class="uif-text-sm uif-text-muted">Describe the UI/template change, review the plan, then generate a patch for this template only.</div>
                    <div>
                        <label for="theme-agent-task" class="uif-label">Task</label>
                        <textarea class="uif-input" id="theme-agent-task" rows="4" placeholder="Describe what you want changed in this template..."></textarea>
                        <div class="rad-field-help">Mention layout, responsiveness, sections, or shared usage concerns if relevant.</div>
                    </div>
                    <div>
                        <label for="theme-agent-scope" class="uif-label">Scope</label>
                        <select class="uif-input" id="theme-agent-scope">
                            <option value="template_only">Current template only</option>
                            <option value="template_related">Current template + related templates</option>
                            <option value="template_usage">Template + consuming microservicelets</option>
                        </select>
                    </div>
                    <div>
                        <label for="theme-agent-related-template-select" class="uif-label">Related Templates</label>
                        <div class="uif-input-group rad-input-group-sm">
                            <select class="uif-input" id="theme-agent-related-template-select">
                                <option value="">Attach another template for context…</option>
                                <?php foreach ($availableTemplates as $availableTemplate) { ?>
                                    <option value="<?php echo htmlspecialchars($availableTemplate); ?>"><?php echo htmlspecialchars($availableTemplate); ?></option>
                                <?php } ?>
                            </select>
                            <button type="button" class="uif-btn uif-btn-outline-neutral" id="theme-agent-related-template-add">Add</button>
                        </div>
                        <div class="rad-field-help">Attached templates are read for context only. Patch apply still updates the current template file only.</div>
                        <div class="uif-mt-2 uif-flex uif-flex-wrap uif-gap-2" id="theme-agent-related-templates"></div>
                    </div>
                    <div class="theme-agent-action-row">
                        <button type="button" class="uif-btn uif-btn-outline-neutral" id="theme-agent-refresh"><span data-uif-icon="repeat" aria-hidden="true"></span> Refresh</button>
                        <button type="button" class="uif-btn rad-btn-primary" id="theme-agent-plan"><span data-uif-icon="wand" aria-hidden="true"></span> Plan</button>
                        <button type="button" class="uif-btn uif-btn-success" id="theme-agent-patch"><span data-uif-icon="file-code" aria-hidden="true"></span> Patch</button>
                    </div>
                    <div id="theme-agent-progress" class="theme-agent-progress uif-border uif-rounded uif-p-3 uif-bg-surface">
                        <div class="uif-flex uif-items-center uif-gap-2 uif-mb-1">
                            <div id="theme-agent-progress-spinner" class="uif-spinner rad-spinner-sm uif-text-primary uif-hidden" role="status" aria-hidden="true"></div>
                            <strong class="uif-text-sm rad-text-uppercase uif-text-muted">Processing</strong>
                        </div>
                        <div id="theme-agent-status" class="uif-text-sm uif-text-muted">Context not loaded yet.</div>
                        <div id="theme-agent-progress-detail" class="uif-text-sm uif-text-muted uif-mt-1">Idle.</div>
                    </div>
                </div>
            </div>

            <div class="uif-card uif-mb-3">
                <div class="uif-card-body">
                    <div class="uif-flex uif-justify-between uif-items-center uif-mb-2">
                        <strong class="uif-text-sm rad-text-uppercase uif-text-muted">Workspace Context</strong>
                        <span class="uif-text-sm uif-text-muted" id="theme-agent-context-meta">Loading…</span>
                    </div>
                    <div class="uif-text-sm uif-mb-2" id="theme-agent-context-summary">Preparing theme workspace context…</div>
                    <div class="uif-mb-2" id="theme-agent-context-tags"></div>
                    <div class="theme-agent-scroll">
                        <ul class="rad-list-group rad-list-group-flush uif-text-sm" id="theme-agent-context-list"></ul>
                    </div>
                </div>
            </div>

            <div class="uif-card uif-mb-3">
                <div class="uif-card-body">
                    <div class="uif-flex uif-justify-between uif-items-center uif-mb-2">
                        <strong class="uif-text-sm rad-text-uppercase uif-text-muted">Implementation Plan</strong>
                        <span class="uif-text-sm uif-text-muted" id="theme-agent-plan-meta">No plan yet</span>
                    </div>
                    <div class="uif-text-sm uif-mb-2" id="theme-agent-plan-summary">Generate a plan to review the template scope, risks, and usage before changing markup.</div>
                    <div class="theme-agent-scroll">
                        <ol class="uif-text-sm uif-mb-3 rad-ps-3" id="theme-agent-plan-steps"><li>Agent planning is idle.</li></ol>
                        <div class="uif-text-sm uif-mb-2"><strong>Risks</strong></div>
                        <ul class="uif-text-sm rad-ps-3 rad-mb-0" id="theme-agent-plan-risks"><li>No plan generated yet.</li></ul>
                    </div>
                </div>
            </div>

<?php } ?>
            <div class="uif-card uif-mb-3">
                <div class="uif-card-body">
                    <div class="uif-flex uif-justify-between uif-items-center uif-mb-2">
                        <strong class="uif-text-sm rad-text-uppercase uif-text-muted">Recent History</strong>
                        <span class="uif-text-sm uif-text-muted"><?php echo count($history); ?> entries</span>
                    </div>
                    <?php if (empty($history)) { ?>
                        <div class="uif-text-sm uif-text-muted">No recent history entries.</div>
                    <?php } else { ?>
                        <div class="theme-agent-scroll">
                            <?php foreach (array_slice($history, 0, 5) as $event) { ?>
                                <div class="uif-text-sm uif-mb-2 rad-pb-2 rad-border-bottom">
                                    <div class="rad-fw-semibold"><?php echo htmlspecialchars($event['action'] ?? 'Update'); ?></div>
                                    <div class="uif-text-muted"><?php echo isset($event['timestamp']) ? \Core\Sys\TimeHelper::formatUtc($event['timestamp'], $timezone) : '—'; ?></div>
                                </div>
                            <?php } ?>
                        </div>
                    <?php } ?>
                </div>
            </div>
        </div>
    </div>
</div>

<dialog class="rad-dialog compact-modal fade" id="themeFindReplaceModal" style="z-index: 10000;" aria-labelledby="themeFindReplaceModalTitle">
  <div class="rad-dialog-panel compact-dialog">
    <div class="rad-dialog-content compact-content">
      <div class="rad-dialog-header compact-header">
        <h5 class="rad-dialog-title compact-title" id="themeFindReplaceModalTitle">Find and Replace</h5>
        <button type="button" class="rad-close compact-close" data-rad-close aria-label="Close"><span data-uif-icon="close" aria-hidden="true"></span></button>
      </div>
      <div class="uif-modal-body compact-body">
        <div class="uif-mb-2 compact-group">
            <label for="themeFindTerm" class="uif-label compact-label">Find</label>
            <input type="text" class="uif-input compact-control" id="themeFindTerm">
        </div>
        <div class="uif-mb-2 compact-group">
            <label for="themeReplaceTerm" class="uif-label compact-label">Replace</label>
            <input type="text" class="uif-input compact-control" id="themeReplaceTerm">
        </div>
      </div>
      <div class="rad-dialog-footer compact-footer">
        <button type="button" class="uif-btn uif-btn-sm uif-btn-secondary compact-btn" data-rad-close>Close</button>
        <button type="button" class="uif-btn uif-btn-sm rad-btn-primary compact-btn" onclick="themeFindReplaceApply()">Find and Replace</button>
      </div>
    </div>
  </div>
</dialog>
