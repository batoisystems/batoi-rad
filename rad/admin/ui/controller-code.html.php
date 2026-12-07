<?php
// print '<pre>';print_r($this->runData['data']);print '</pre>';die('In Page Part');
$codeEditorDir = $this->runData['config']['dir']['admin'].'/assets/monaco';
$codeEditorLibUrl = $this->runData['config']['sys']['base_url'].'/rad-assets/monaco';
$branch = $this->runData['data']['branch'] ?? 'live';
$branchStatus = $this->runData['data']['branch_status'] ?? [];
$branchHasBeta = !empty($this->runData['data']['branch_has_beta']);
$branchMissing = !empty($this->runData['data']['branch_missing']);
$branchCanManage = !empty($this->runData['data']['branch_can_manage']);
$branchCanMerge = !empty($this->runData['data']['branch_can_merge']);
$branchHistory = $this->runData['data']['branch_history'] ?? [];
$previewCanManage = !empty($this->runData['data']['preview_can_manage']);
$previewActive = !empty($this->runData['data']['preview_active']);
$previewContext = $this->runData['data']['preview_context'] ?? [];
$branchQuery = '?branch=' . ($branch === 'beta' ? 'beta' : 'live');
$postThroughAjaxUrl = $this->runData['config']['sys']['base_url'].'/rad-admin/controller/codesave/'.$this->runData['route']['ms_name'].'/'.$this->runData['data']['controller']['s_name'] . $branchQuery;
$aiAssistanceUrl = $this->runData['config']['sys']['base_url'].'/rad-admin/controller/aiassist/'.$this->runData['route']['ms_name'].'/'.$this->runData['data']['controller']['s_name'] . $branchQuery;
$agentContextUrl = $this->runData['config']['sys']['base_url'].'/rad-admin/controller/agentcontext/'.$this->runData['route']['ms_name'].'/'.$this->runData['data']['controller']['s_name'] . $branchQuery;
$agentPlanUrl = $this->runData['config']['sys']['base_url'].'/rad-admin/controller/agentplan/'.$this->runData['route']['ms_name'].'/'.$this->runData['data']['controller']['s_name'] . $branchQuery;
$agentPatchUrl = $this->runData['config']['sys']['base_url'].'/rad-admin/controller/agentpatch/'.$this->runData['route']['ms_name'].'/'.$this->runData['data']['controller']['s_name'] . $branchQuery;
$timezone = $this->runData['entity']['timezone'] ?? ($this->runData['config']['sys']['timezone_default'] ?? 'UTC');
$controllerType = strtoupper((string)($this->runData['data']['controller']['s_type'] ?? 'BL'));
$controllerTypeLabel = $controllerType === 'DM' ? 'Data Model' : 'Business Class';
$sourceFileLabel = $this->runData['data']['controller']['s_source_file'] ?? ($this->runData['data']['controller']['s_name'] . '.cls.php');
$resolvedPathLabel = $this->runData['data']['controller_runtime']['resolved_path'] ?? '';
$versions = $this->runData['data']['versions'] ?? [];
$radAdminUrl = $this->runData['route']['rad_admin_url'];
$msSlug = $this->runData['route']['pathparts'][3] ?? $this->runData['route']['ms_name'];
$controllerSlug = $this->runData['data']['controller']['s_name'];
// print $postThroughAjaxUrl.'<br>'.$aiAssistanceUrl.'<br>';
?>
<style>
    #code_class.controller-expanded {
        height: 80vh !important;
    }
    #controller-editor-shell:fullscreen,
    #controller-editor-shell:-webkit-full-screen {
        background: #111827;
        padding: 0.75rem;
        overflow: auto;
    }
    #controller-editor-shell:fullscreen .uif-card,
    #controller-editor-shell:-webkit-full-screen .uif-card {
        height: calc(100vh - 1.5rem);
        margin: 0;
    }
    #controller-editor-shell:fullscreen .uif-card-body,
    #controller-editor-shell:-webkit-full-screen .uif-card-body {
        height: calc(100% - 56px);
    }
    #controller-editor-shell:fullscreen #code_class,
    #controller-editor-shell:-webkit-full-screen #code_class {
        height: 100% !important;
    }
    .controller-agent-card .rad-list-group-item {
        padding: 0.5rem 0.75rem;
    }
    .controller-agent-scroll {
        max-height: 220px;
        overflow-y: auto;
    }
    .controller-agent-progress.is-busy {
        border-color: #86b7fe;
        background: #eef5ff;
    }
    .controller-agent-progress-spinner {
        width: 0.9rem;
        height: 0.9rem;
    }
    .controller-workspace-nav .rad-nav-link {
        font-weight: 600;
    }
    .controller-workspace-nav .rad-nav-link .uif-badge {
        font-size: 0.7rem;
    }
    .controller-tab-pane {
        display: none;
    }
    .controller-tab-pane.active {
        display: block;
    }
    .controller-workspace-left .controller-tab-pane.active {
        display: block;
    }
    .controller-workspace-sidebar {
        position: sticky;
        top: 1.5rem;
    }
    .controller-hero-card {
        border: 0;
        box-shadow: 0 0.125rem 0.5rem rgba(0, 0, 0, 0.06);
    }
    .controller-hero-card .uif-card-body {
        padding: 1rem 1.1rem;
    }
    .controller-meta-chip {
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
    .controller-stepbar {
        display: grid;
        grid-template-columns: repeat(5, minmax(0, 1fr));
        gap: 0.6rem;
    }
    .controller-step {
        border: 1px solid #dee2e6;
        border-radius: 0.65rem;
        padding: 0.65rem 0.75rem;
        background: #fff;
    }
    .controller-step.is-active {
        border-color: #0d6efd;
        background: #eef5ff;
    }
    .controller-step.is-done {
        border-color: #198754;
        background: #eefaf2;
    }
    .controller-step-label {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 1.35rem;
        height: 1.35rem;
        border-radius: 50%;
        background: #e9ecef;
        font-size: 0.72rem;
        font-weight: 700;
        color: #495057;
    }
    .controller-step.is-active .controller-step-label {
        background: #0d6efd;
        color: #fff;
    }
    .controller-step.is-done .controller-step-label {
        background: #198754;
        color: #fff;
    }
    .controller-step-title {
        font-weight: 700;
        margin-top: 0.45rem;
        font-size: 0.92rem;
    }
    .controller-step-copy {
        font-size: 0.78rem;
        color: #6c757d;
        margin-top: 0.15rem;
        line-height: 1.35;
    }
    .controller-inline-status {
        min-width: 140px;
        font-size: 0.82rem;
    }
    .controller-context-pill {
        display: inline-block;
        padding: 0.2rem 0.55rem;
        border-radius: 999px;
        background: #f1f3f5;
        color: #495057;
        font-size: 0.8rem;
        margin: 0 0.35rem 0.35rem 0;
    }
    .controller-action-strip {
        display: flex;
        align-items: center;
        gap: 0.5rem;
        flex-wrap: nowrap;
        overflow-x: auto;
        padding-bottom: 0.1rem;
    }
    .controller-action-strip::-webkit-scrollbar {
        height: 6px;
    }
    .controller-action-strip::-webkit-scrollbar-thumb {
        background: rgba(108, 117, 125, 0.35);
        border-radius: 999px;
    }
    .controller-action-strip .uif-btn,
    .controller-action-strip .rad-btn-group {
        flex: 0 0 auto;
        white-space: nowrap;
    }
    .controller-editor-toolbar {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 0.75rem;
        flex-wrap: nowrap;
        overflow-x: auto;
    }
    .controller-editor-toolbar::-webkit-scrollbar {
        height: 6px;
    }
    .controller-editor-toolbar::-webkit-scrollbar-thumb {
        background: rgba(108, 117, 125, 0.35);
        border-radius: 999px;
    }
    .controller-editor-toolbar-group {
        display: flex;
        align-items: center;
        gap: 0.6rem;
        flex: 0 0 auto;
        white-space: nowrap;
    }
    .controller-editor-toolbar-group--grow {
        flex: 1 1 auto;
        min-width: 0;
    }
    .controller-editor-toolbar .rad-btn-group,
    .controller-editor-toolbar .uif-btn {
        flex: 0 0 auto;
    }
    .controller-toolbar-secondary {
        display: inline-flex;
        align-items: center;
        gap: 0.35rem;
        padding: 0.15rem 0.25rem;
        border: 1px solid #dee2e6;
        border-radius: 0.45rem;
        background: #fff;
    }
    .controller-toolbar-secondary .uif-btn {
        border: 0;
        box-shadow: none;
    }
    .controller-inline-divider {
        width: 1px;
        align-self: stretch;
        background: #dee2e6;
    }
    .controller-workspace-sidebar .uif-card {
        border-radius: 0.6rem;
    }
    .controller-workspace-sidebar .rad-card-header {
        padding: 0.65rem 0.85rem;
    }
    .controller-workspace-sidebar .uif-card-body {
        padding: 0.85rem;
    }
    .controller-workspace-sidebar .uif-label {
        margin-bottom: 0.35rem;
        font-size: 0.84rem;
        font-weight: 600;
    }
    .controller-workspace-sidebar .rad-field-help,
    .controller-workspace-sidebar .uif-text-sm {
        font-size: 0.78rem;
    }
    .controller-workspace-sidebar .uif-btn {
        white-space: nowrap;
    }
    .controller-agent-action-row {
        display: flex;
        gap: 0.45rem;
        flex-wrap: nowrap;
    }
    .controller-agent-action-row .uif-btn {
        flex: 1 1 0;
        min-width: 0;
        padding-left: 0.55rem;
        padding-right: 0.55rem;
    }
    .controller-workspace-sidebar .controller-agent-scroll {
        max-height: 180px;
    }
    .controller-workspace-sidebar .rad-list-group-item {
        padding-left: 0;
        padding-right: 0;
    }
    .controller-code-card .rad-card-header {
        padding: 0.7rem 0.85rem;
    }
    .controller-code-card .rad-card-header > span {
        font-size: 0.95rem;
        font-weight: 600;
    }
    .controller-version-card .uif-card-body {
        padding: 0.9rem 1rem;
    }
    .controller-version-card .uif-card-title {
        font-size: 1rem;
    }
    .controller-version-table {
        font-size: 0.84rem;
    }
    .controller-version-table th,
    .controller-version-table td {
        padding: 0.45rem 0.5rem;
        vertical-align: middle;
    }
    .controller-version-table th {
        white-space: nowrap;
    }
    .controller-version-nowrap {
        white-space: nowrap;
    }
    .controller-version-actions {
        display: inline-flex;
        gap: 0.3rem;
        flex-wrap: nowrap;
    }
    .controller-version-actions .uif-btn {
        padding: 0.2rem 0.45rem;
        line-height: 1.1;
    }
    @media (max-width: 1199.98px) {
        .controller-workspace-sidebar {
            position: static;
        }
        .controller-stepbar {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }
    }
    @media (max-width: 767.98px) {
        .controller-stepbar {
            grid-template-columns: 1fr;
        }
        .controller-editor-toolbar {
            display: block;
            overflow-x: visible;
        }
        .controller-editor-toolbar-group {
            margin-bottom: 0.75rem;
            flex-wrap: wrap;
            white-space: normal;
        }
        .controller-editor-toolbar-group--grow {
            min-width: auto;
        }
        .controller-inline-divider {
            display: none;
        }
        .controller-agent-action-row {
            flex-wrap: wrap;
        }
        .controller-agent-action-row .uif-btn {
            flex: 1 1 calc(50% - 0.45rem);
        }
    }
</style>
<?php if ($branchMissing && $branchCanManage) { ?>
    <div class="uif-alert uif-alert-warning uif-flex uif-justify-between uif-items-center uif-flex-wrap uif-gap-2">
        <div>
            <strong>Beta branch not initialized.</strong>
            <div class="uif-text-sm uif-text-muted">Create a beta branch to start editing without affecting live traffic.</div>
        </div>
        <a href="<?php echo $this->runData['route']['rad_admin_url']; ?>/controller/branchcreate/<?php echo urlencode($this->runData['data']['controller']['uid'] ?? ''); ?>" class="uif-btn uif-btn-outline-primary uif-btn-sm">
            <span data-uif-icon="branch" aria-hidden="true"></span> Create Beta Branch
        </a>
    </div>
<?php } ?>
<div class="uif-card controller-hero-card uif-mb-3">
    <div class="uif-card-body uif-flex uif-justify-between uif-items-center uif-flex-wrap uif-gap-3">
        <div>
            <div class="uif-flex uif-flex-wrap uif-gap-2 uif-mb-2">
                <span class="controller-meta-chip">
                    <span data-uif-icon="box" aria-hidden="true"></span>
                    <?php echo htmlspecialchars($this->runData['route']['ms_name']); ?>
                </span>
                <span class="controller-meta-chip">
                    <span data-uif-icon="cpu" aria-hidden="true"></span>
                    <?php echo htmlspecialchars($controllerTypeLabel); ?>
                </span>
                <span class="controller-meta-chip">
                    <span data-uif-icon="git-branch" aria-hidden="true"></span>
                    <?php echo strtoupper($branch); ?>
                </span>
                <?php if ($previewActive) { ?>
                    <span class="controller-meta-chip">
                        <span data-uif-icon="eye" aria-hidden="true"></span>
                        Runtime Preview Active
                    </span>
                <?php } ?>
                <span class="controller-meta-chip">
                    <span data-uif-icon="file-code" aria-hidden="true"></span>
                    <?php echo htmlspecialchars($sourceFileLabel); ?>
                </span>
            </div>
            <h5 class="uif-mb-1">Controller Workspace</h5>
            <div class="uif-text-muted uif-text-sm">
                Work in a guided flow: capture the task, review the plan, inspect the patch, then apply and version without leaving the page.
            </div>
            <?php if ($resolvedPathLabel !== '') { ?>
                <div class="uif-text-sm uif-text-muted uif-mt-2">
                    <strong>Resolved path:</strong> <?php echo htmlspecialchars($resolvedPathLabel); ?>
                </div>
            <?php } ?>
            <?php if ($previewActive && !empty($previewContext['expires_at'])) { ?>
                <div class="uif-text-sm uif-text-muted uif-mt-1">
                    Beta runtime preview is active for this microservice until <?php echo htmlspecialchars($previewContext['expires_at']); ?>.
                </div>
            <?php } ?>
        </div>
        <div class="controller-action-strip">
            <button type="button" class="uif-btn uif-btn-outline-neutral uif-btn-sm" id="controller-open-versions-top">
                <span class="rad-me-1" data-uif-icon="history" aria-hidden="true"></span>Versions
            </button>
            <?php if ($branchCanManage) { ?>
                <div class="rad-btn-group rad-btn-group-sm" role="group" aria-label="Branch actions">
                    <?php if ($branch === 'beta') { ?>
                        <a href="<?php echo $this->runData['route']['rad_admin_url']; ?>/controller/code/<?php echo urlencode($this->runData['route']['pathparts'][3] ?? $this->runData['route']['ms_name']); ?>/<?php echo urlencode($this->runData['data']['controller']['s_name']); ?>?branch=live" class="uif-btn uif-btn-outline-neutral">
                            Open Live
                        </a>
                        <?php if ($branchCanMerge) { ?>
                            <a href="<?php echo $this->runData['route']['rad_admin_url']; ?>/controller/branchmerge/<?php echo urlencode($this->runData['data']['controller']['uid'] ?? ''); ?>" class="uif-btn uif-btn-success" onclick="return confirm('Merge beta into live?');">
                                Merge
                            </a>
                        <?php } ?>
                        <?php if ($previewCanManage) { ?>
                            <?php if ($previewActive) { ?>
                                <a href="<?php echo $this->runData['route']['rad_admin_url']; ?>/controller/previewstop/<?php echo urlencode($this->runData['data']['controller']['uid'] ?? ''); ?>" class="uif-btn uif-btn-info">
                                    Stop Preview
                                </a>
                            <?php } else { ?>
                                <a href="<?php echo $this->runData['route']['rad_admin_url']; ?>/controller/previewstart/<?php echo urlencode($this->runData['data']['controller']['uid'] ?? ''); ?>" class="uif-btn uif-btn-outline-info">
                                    Start Preview
                                </a>
                            <?php } ?>
                        <?php } ?>
                    <?php } elseif ($branchHasBeta) { ?>
                        <a href="<?php echo $this->runData['route']['rad_admin_url']; ?>/controller/code/<?php echo urlencode($this->runData['route']['pathparts'][3] ?? $this->runData['route']['ms_name']); ?>/<?php echo urlencode($this->runData['data']['controller']['s_name']); ?>?branch=beta" class="uif-btn uif-btn-warning">
                            Open Beta
                        </a>
                    <?php } else { ?>
                        <a href="<?php echo $this->runData['route']['rad_admin_url']; ?>/controller/branchcreate/<?php echo urlencode($this->runData['data']['controller']['uid'] ?? ''); ?>" class="uif-btn uif-btn-outline-primary">
                            Create Beta
                        </a>
                    <?php } ?>
                </div>
            <?php } ?>
        </div>
    </div>
</div>
<div class="uif-card rad-border-0 uif-shadow-sm uif-mb-3">
    <div class="uif-card-body">
        <div class="controller-stepbar">
            <div class="controller-step is-active" id="controller-step-context">
                <div class="controller-step-label">1</div>
                <div class="controller-step-title">Capture Task</div>
                <div class="controller-step-copy">Describe the change and choose the scope.</div>
            </div>
            <div class="controller-step" id="controller-step-plan">
                <div class="controller-step-label">2</div>
                <div class="controller-step-title">Review Plan</div>
                <div class="controller-step-copy">Check files, risks, and implementation steps first.</div>
            </div>
            <div class="controller-step" id="controller-step-patch">
                <div class="controller-step-label">3</div>
                <div class="controller-step-title">Review Patch</div>
                <div class="controller-step-copy">Inspect the proposed diff without changing the editor yet.</div>
            </div>
            <div class="controller-step" id="controller-step-apply">
                <div class="controller-step-label">4</div>
                <div class="controller-step-title">Apply Safely</div>
                <div class="controller-step-copy">Write the file only after explicit approval and checksum validation.</div>
            </div>
            <div class="controller-step" id="controller-step-version">
                <div class="controller-step-label">5</div>
                <div class="controller-step-title">Versioned</div>
                <div class="controller-step-copy">Capture the resulting code as the latest restorable snapshot.</div>
            </div>
        </div>
    </div>
</div>
<?php if (!empty($branchHistory)) { ?>
    <div class="uif-card rad-border-0 uif-shadow-sm uif-mb-3">
        <div class="uif-card-body">
            <h6 class="uif-mb-2">Branch Timeline</h6>
            <div class="uif-table-scroll">
                <table class="uif-table rad-table-sm rad-align-middle rad-mb-0">
                    <thead class="uif-text-sm uif-text-muted">
                        <tr>
                            <th>Status</th>
                            <th>Note</th>
                            <th>When</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($branchHistory as $entry) { ?>
                            <tr>
                                <td class="rad-fw-semibold"><?php echo htmlspecialchars($entry['s_status'] ?? ''); ?></td>
                                <td><?php echo htmlspecialchars($entry['s_note'] ?? ''); ?></td>
                                <td class="uif-text-muted uif-text-sm"><?php echo htmlspecialchars($entry['createstamp'] ?? ''); ?></td>
                            </tr>
                        <?php } ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
<?php } ?>
<div class="uif-form-grid-12 rad-grid">
    <div class="<?php echo !empty($this->runData['config']['sys']['ai_code_assist_enabled']) ? 'rad-col-xl-8' : 'uif-col-12'; ?> controller-workspace-left">
        <ul class="rad-navigation rad-tab-list controller-workspace-nav uif-mb-3" id="controller-workspace-tabs" role="tablist">
            <li class="rad-nav-item" role="presentation">
                <button class="rad-nav-link active" type="button" id="controller-tab-editor" data-controller-tab="editor" aria-selected="true">
                    <span class="rad-me-1" data-uif-icon="code-block" aria-hidden="true"></span>Code Editor
                </button>
            </li>
<?php if (!empty($this->runData['config']['sys']['ai_code_assist_enabled'])) { ?>
            <li class="rad-nav-item" role="presentation">
                <button class="rad-nav-link" type="button" id="controller-tab-patch" data-controller-tab="patch" aria-selected="false">
                    <span class="rad-me-1" data-uif-icon="file-diff" aria-hidden="true"></span>Patch Review
                    <span class="uif-badge rad-bg-secondary rad-ms-1 uif-hidden" id="controller-tab-patch-badge">Ready</span>
                </button>
            </li>
<?php } ?>
            <li class="rad-nav-item" role="presentation">
                <button class="rad-nav-link" type="button" id="controller-tab-versions" data-controller-tab="versions" aria-selected="false">
                    <span class="rad-me-1" data-uif-icon="history" aria-hidden="true"></span>Version History
                </button>
            </li>
        </ul>

        <div class="controller-tab-pane active" id="controller-pane-editor">
            <div id="controller-editor-shell">
            <div class="uif-card controller-code-card">
                <div class="rad-card-header uif-flex uif-flex-wrap uif-justify-between uif-items-center uif-gap-2">
                    <span>Microservicelet Controller Code</span>
                    <div class="controller-editor-toolbar">
                        <div class="controller-editor-toolbar-group controller-editor-toolbar-group--grow">
                            <div class="rad-btn-group rad-btn-group-sm" role="group" aria-label="Controller editor toolbar">
                                <button class="uif-btn uif-btn-outline-neutral" onclick="controllerPerformUndo()" title="Undo"><span data-uif-icon="rotate-counter-clockwise" aria-hidden="true"></span></button>
                                <button class="uif-btn uif-btn-outline-neutral" onclick="controllerPerformRedo()" title="Redo"><span data-uif-icon="refresh" aria-hidden="true"></span></button>
                                <button class="uif-btn uif-btn-outline-neutral" onclick="controllerToggleComment()" title="Toggle Comment"><span data-uif-icon="ban" aria-hidden="true"></span></button>
                                <button class="uif-btn uif-btn-outline-neutral" onclick="controllerFormatCode()" title="Format Code"><span data-uif-icon="code-block" aria-hidden="true"></span></button>
                                <button class="uif-btn uif-btn-outline-neutral" onclick="controllerGoToLine()" title="Go to Line"><span data-uif-icon="upload" aria-hidden="true"></span></button>
                                <button class="uif-btn uif-btn-outline-neutral" onclick="controllerToggleWrap()" title="Toggle Line Wrap"><span data-uif-icon="textarea" aria-hidden="true"></span></button>
                                <button class="uif-btn uif-btn-outline-neutral" onclick="controllerFindReplace()" title="Find & Replace"><span data-uif-icon="search" aria-hidden="true"></span></button>
                            </div>
                            <small class="uif-text-muted rad-text-nowrap controller-inline-status" id="controller-save-status">All changes saved.</small>
                        </div>
                        <div class="controller-inline-divider"></div>
                        <div class="controller-editor-toolbar-group">
                            <button type="button" class="uif-btn uif-btn-sm uif-btn-warning" id="controller-version-btn">
                                <span data-uif-icon="save" aria-hidden="true"></span> Save & Version
                            </button>
                            <div class="controller-toolbar-secondary">
                                <button type="button" class="uif-btn uif-btn-sm uif-btn-outline-neutral" id="controller-open-versions-editor" title="Version History">
                                    <span data-uif-icon="history" aria-hidden="true"></span>
                                </button>
                                <button type="button" class="uif-btn uif-btn-sm uif-btn-outline-neutral" id="controller-fullscreen-btn" onclick="controllerToggleExpand()" title="Full screen mode">
                                    <span data-uif-icon="maximize" id="controller-fullscreen-icon" aria-hidden="true"></span>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="uif-card-body rad-px-0 rad-py-0">
                    <div id="code_class" style="height: 760px; width: 100%;"></div>
                </div>
            </div>
            </div>
        </div>

<?php if (!empty($this->runData['config']['sys']['ai_code_assist_enabled'])) { ?>
        <div class="controller-tab-pane" id="controller-pane-patch">
            <div class="uif-card" id="controller-agent-diff-panel">
                <div class="rad-card-header uif-flex uif-justify-between uif-items-center uif-flex-wrap uif-gap-2">
                    <div>
                        <strong>Agent Patch Preview</strong>
                        <div class="uif-text-sm uif-text-muted" id="controller-agent-diff-summary">No patch generated yet.</div>
                    </div>
                    <div class="uif-flex uif-gap-2">
                        <button type="button" class="uif-btn uif-btn-outline-neutral" id="controller-agent-diff-discard">
                            <span data-uif-icon="close" aria-hidden="true"></span> Discard
                        </button>
                        <button type="button" class="uif-btn rad-btn-primary" id="controller-agent-apply">
                            <span data-uif-icon="check" aria-hidden="true"></span> <span id="controller-agent-apply-label">Apply + Lint + Version</span>
                        </button>
                    </div>
                </div>
                <div class="uif-card-body">
                    <div class="uif-text-sm uif-text-muted uif-mb-2" id="controller-agent-diff-meta">Generate a patch to review it here while keeping the code editor unchanged in the Code Editor tab.</div>
                    <div class="uif-text-sm uif-mb-3" id="controller-agent-diff-warnings">
                        <div class="uif-alert rad-alert-light uif-border rad-mb-0 uif-text-sm">Patch review opens in this tab. Nothing is written back into the editor until you explicitly apply.</div>
                    </div>
                    <div id="controller-agent-diff-editor" style="height: 480px; width: 100%; border: 1px solid #dee2e6; border-radius: 0.5rem;"></div>
                </div>
            </div>
        </div>

<?php } ?>
        <div class="controller-tab-pane" id="controller-pane-versions">
            <div class="uif-card controller-version-card" id="controller-version-history">
                <div class="uif-card-body">
                    <h5 class="uif-card-title uif-mb-3">Version History</h5>
                    <div id="controller-versions-empty" class="uif-alert rad-alert-secondary rad-mb-0<?php echo empty($versions) ? '' : ' uif-hidden'; ?>">No versions captured yet.</div>
                    <div id="controller-versions-table-wrap"<?php echo empty($versions) ? ' class="uif-hidden"' : ''; ?>>
                        <div class="uif-table-scroll">
                            <table class="uif-table rad-table-sm rad-align-middle rad-mb-0 controller-version-table">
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
                                <tbody id="controller-versions-body">
                                    <?php foreach ($versions as $entry) { ?>
                                        <tr data-version-id="<?php echo htmlspecialchars($entry['id']); ?>">
                                            <td class="rad-fw-semibold controller-version-nowrap"><?php echo htmlspecialchars($entry['id']); ?></td>
                                            <td class="controller-version-nowrap"><?php echo isset($entry['timestamp']) ? \Core\Sys\TimeHelper::formatUtc($entry['timestamp'], $timezone) : '—'; ?></td>
                                            <td class="controller-version-nowrap"><?php echo htmlspecialchars($entry['user'] ?? 'RAD Admin'); ?></td>
                                            <td class="controller-version-nowrap"><?php echo htmlspecialchars($entry['size_human'] ?? '—'); ?></td>
                                            <td><?php echo htmlspecialchars($entry['note'] ?? ''); ?></td>
                                            <td class="uif-text-right controller-version-nowrap">
                                                <span class="controller-version-actions">
                                                <a href="<?php echo $radAdminUrl; ?>/controller/downloadversion/<?php echo urlencode($msSlug); ?>/<?php echo urlencode($controllerSlug); ?>/<?php echo urlencode($entry['id']); ?><?php echo $branchQuery; ?>" class="uif-btn uif-btn-outline-primary uif-btn-sm" title="Download Version">
                                                    <span data-uif-icon="download" aria-hidden="true"></span>
                                                </a>
                                                <a href="<?php echo $radAdminUrl; ?>/controller/diffversion/<?php echo urlencode($msSlug); ?>/<?php echo urlencode($controllerSlug); ?>/<?php echo urlencode($entry['id']); ?><?php echo $branchQuery; ?>" class="uif-btn uif-btn-outline-info uif-btn-sm" title="Compare Version">
                                                    <span data-uif-icon="arrow-left-right" aria-hidden="true"></span>
                                                </a>
                                                <form action="<?php echo $radAdminUrl; ?>/controller/restoreversion/<?php echo urlencode($msSlug); ?>/<?php echo urlencode($controllerSlug); ?>/<?php echo urlencode($entry['id']); ?><?php echo $branchQuery; ?>" method="post" class="rad-d-inline">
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
<?php if (!empty($this->runData['config']['sys']['ai_code_assist_enabled'])) { ?>
    <div class="rad-col-xl-4 uif-mt-3 rad-mt-xl-0">
        <div class="controller-workspace-sidebar">
        <div class="uif-card controller-agent-card uif-mb-3">
            <div class="rad-card-header uif-flex uif-justify-between uif-items-center">
                <div>
                    <strong>Agent Workspace</strong>
                    <div class="uif-text-sm uif-text-muted">Prompt, plan, patch, apply</div>
                </div>
                <span class="uif-badge uif-bg-surface rad-text-dark uif-border"><?php echo strtoupper(htmlspecialchars($branch)); ?></span>
            </div>
            <div class="uif-card-body uif-flex uif-flex-col uif-gap-3">
                <div class="uif-text-sm uif-text-muted">
                    Use this panel as a guided workflow. Start with a task, review the plan, then generate a patch only when the proposed scope looks correct.
                </div>
                <div>
                    <label for="controller-agent-task" class="uif-label">Task</label>
                    <textarea class="uif-input" id="controller-agent-task" rows="4" placeholder="Describe what you want changed in this controller..."></textarea>
                    <div class="rad-field-help">Be specific about behavior, constraints, and whether related routes or models should be considered.</div>
                </div>
                <div>
                    <label for="controller-agent-scope" class="uif-label">Scope</label>
                    <select class="uif-input" id="controller-agent-scope">
                        <option value="controller_only">Current controller only</option>
                        <option value="controller_routes">Controller + related routes</option>
                        <option value="microservice">Whole microservicelet context</option>
                    </select>
                </div>
                <div class="controller-agent-action-row">
                    <button type="button" class="uif-btn uif-btn-outline-neutral" id="controller-agent-refresh">
                        <span data-uif-icon="repeat" aria-hidden="true"></span> Refresh
                    </button>
                    <button type="button" class="uif-btn rad-btn-primary" id="controller-agent-plan">
                        <span data-uif-icon="wand" aria-hidden="true"></span> Plan
                    </button>
                    <button type="button" class="uif-btn uif-btn-success" id="controller-agent-patch">
                        <span data-uif-icon="file-code" aria-hidden="true"></span> Patch
                    </button>
                </div>
                <div id="controller-agent-progress" class="controller-agent-progress uif-border uif-rounded uif-p-3 uif-bg-surface">
                    <div class="uif-flex uif-items-center uif-gap-2 uif-mb-1">
                        <div id="controller-agent-progress-spinner" class="uif-spinner rad-spinner-sm uif-text-primary controller-agent-progress-spinner uif-hidden" role="status" aria-hidden="true"></div>
                        <strong class="uif-text-sm rad-text-uppercase uif-text-muted">Processing</strong>
                    </div>
                    <div id="controller-agent-status" class="uif-text-sm uif-text-muted">Context not loaded yet.</div>
                    <div id="controller-agent-progress-detail" class="uif-text-sm uif-text-muted uif-mt-1">Idle.</div>
                </div>
            </div>
        </div>
        <div class="uif-card uif-mb-3">
            <div class="uif-card-body">
                <div class="uif-flex uif-justify-between uif-items-center uif-mb-2">
                    <strong class="uif-text-sm rad-text-uppercase uif-text-muted">Workspace Context</strong>
                    <span class="uif-text-sm uif-text-muted" id="controller-agent-context-meta">Loading…</span>
                </div>
                <div class="uif-text-sm uif-mb-2" id="controller-agent-context-summary">Preparing controller workspace context…</div>
                <div class="uif-mb-2" id="controller-agent-context-tags"></div>
                <div class="controller-agent-scroll">
                    <ul class="rad-list-group rad-list-group-flush uif-text-sm" id="controller-agent-context-list"></ul>
                </div>
            </div>
        </div>
        <div class="uif-card uif-mb-3">
            <div class="uif-card-body">
                <div class="uif-flex uif-justify-between uif-items-center uif-mb-2">
                    <strong class="uif-text-sm rad-text-uppercase uif-text-muted">Implementation Plan</strong>
                    <span class="uif-text-sm uif-text-muted" id="controller-agent-plan-meta">No plan yet</span>
                </div>
                <div class="uif-text-sm uif-mb-2" id="controller-agent-plan-summary">Generate a plan to review scope, risks, files, and checks before changing code.</div>
                <div class="controller-agent-scroll">
                    <ol class="uif-text-sm uif-mb-3 rad-ps-3" id="controller-agent-plan-steps">
                        <li>Agent planning is idle.</li>
                    </ol>
                    <div class="uif-text-sm uif-mb-2"><strong>Risks</strong></div>
                    <ul class="uif-text-sm rad-ps-3 uif-mb-3" id="controller-agent-plan-risks">
                        <li>No plan generated yet.</li>
                    </ul>
                    <div class="uif-text-sm uif-mb-2"><strong>Suggested Files</strong></div>
                    <ul class="uif-text-sm rad-ps-3 rad-mb-0" id="controller-agent-plan-files">
                        <li>No files proposed yet.</li>
                    </ul>
                </div>
            </div>
        </div>
        <div class="uif-card rad-border-0 uif-bg-surface">
            <div class="uif-card-body uif-text-sm uif-text-muted">
                <strong class="rad-d-block rad-text-dark uif-mb-2">Operating Rules</strong>
                <ul class="rad-mb-0 rad-ps-3">
                    <li>Patch generation is limited to the current controller file.</li>
                    <li>Apply runs checksum protection and captures a version snapshot.</li>
                    <li>Work on beta when you want review isolation before touching live code.</li>
                </ul>
            </div>
        </div>
        </div>
        </div>
    </div>
<?php } ?>
</div>
