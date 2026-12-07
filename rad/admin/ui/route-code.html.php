<?php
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
$postThroughAjaxUrl = $this->runData['config']['sys']['base_url'].'/rad-admin/route/codesave/'.$this->runData['data']['route']['ms_name'].'/'.$this->runData['data']['route']['id'] . $branchQuery;
$aiAssistanceUrl = $this->runData['config']['sys']['base_url'].'/rad-admin/route/aiassist/'.$this->runData['data']['route']['ms_name'].'/'.$this->runData['data']['route']['id'] . $branchQuery;
$versions = $this->runData['data']['versions'] ?? [];
$radAdminUrl = $this->runData['route']['rad_admin_url'];
$msName = $this->runData['data']['route']['ms_name'];
$routeId = $this->runData['data']['route']['id'];
$routeUid = $this->runData['data']['route']['uid'] ?? ($this->runData['route']['pathparts'][3] ?? '');
$msUid = $this->runData['route']['pathparts'][4] ?? '';
$timezone = $this->runData['entity']['timezone'] ?? ($this->runData['config']['sys']['timezone_default'] ?? 'UTC');
?>
<?php if ($branchMissing && $branchCanManage) { ?>
    <div class="uif-alert uif-alert-warning uif-flex uif-justify-between uif-items-center uif-flex-wrap uif-gap-2">
        <div>
            <strong>Beta branch not initialized.</strong>
            <div class="uif-text-sm uif-text-muted">Create a beta branch to start editing without affecting live traffic.</div>
        </div>
        <a href="<?php echo $radAdminUrl; ?>/route/branchcreate/<?php echo urlencode($routeUid); ?>" class="uif-btn uif-btn-outline-primary uif-btn-sm">
            <span data-uif-icon="branch" aria-hidden="true"></span> Create Beta Branch
        </a>
    </div>
<?php } ?>
<div class="uif-card rad-border-0 uif-shadow-sm uif-mb-3">
    <div class="uif-card-body uif-flex uif-justify-between uif-items-center uif-flex-wrap uif-gap-3">
        <div>
            <div class="uif-text-muted uif-text-sm">Editing branch</div>
            <div class="uif-flex uif-items-center uif-gap-2">
                <span class="uif-badge <?php echo $branch === 'beta' ? 'rad-bg-warning rad-text-dark' : 'rad-bg-success'; ?>">
                    <?php echo strtoupper($branch); ?>
                </span>
                <?php if (!empty($branchStatus['s_status'])) { ?>
                    <span class="uif-badge uif-bg-surface rad-text-dark uif-border">Status: <?php echo htmlspecialchars($branchStatus['s_status']); ?></span>
                <?php } ?>
                <?php if ($previewActive) { ?>
                    <span class="uif-badge rad-bg-info rad-text-dark">Runtime Preview Active</span>
                <?php } ?>
            </div>
            <?php if ($previewActive && !empty($previewContext['expires_at'])) { ?>
                <div class="uif-text-sm uif-text-muted uif-mt-2">
                    Beta runtime preview is active for this route until <?php echo htmlspecialchars($previewContext['expires_at']); ?>.
                </div>
            <?php } ?>
        </div>
        <?php if ($branchCanManage) { ?>
            <div class="uif-flex uif-flex-wrap uif-gap-2">
                <?php if ($branch === 'beta') { ?>
                    <a href="<?php echo $radAdminUrl; ?>/route/code/<?php echo urlencode($routeUid); ?>/<?php echo urlencode($msUid); ?>?branch=live" class="uif-btn uif-btn-outline-neutral uif-btn-sm">
                        Open Live
                    </a>
                    <?php if ($branchCanMerge) { ?>
                        <a href="<?php echo $radAdminUrl; ?>/route/branchmerge/<?php echo urlencode($routeUid); ?>" class="uif-btn uif-btn-success uif-btn-sm" onclick="return confirm('Merge beta into live?');">
                            Merge to Live
                        </a>
                    <?php } ?>
                    <a href="<?php echo $radAdminUrl; ?>/route/branchdiscard/<?php echo urlencode($routeUid); ?>" class="uif-btn uif-btn-outline-danger uif-btn-sm" onclick="return confirm('Discard beta branch?');">
                        Discard Beta
                    </a>
                    <?php if ($previewCanManage) { ?>
                        <?php if ($previewActive) { ?>
                            <a href="<?php echo $radAdminUrl; ?>/route/previewstop/<?php echo urlencode($routeUid); ?>" class="uif-btn uif-btn-info uif-btn-sm">
                                Stop Preview
                            </a>
                        <?php } else { ?>
                            <a href="<?php echo $radAdminUrl; ?>/route/previewstart/<?php echo urlencode($routeUid); ?>" class="uif-btn uif-btn-outline-info uif-btn-sm">
                                Start Preview
                            </a>
                        <?php } ?>
                    <?php } ?>
                <?php } else { ?>
                    <?php if ($branchHasBeta) { ?>
                        <a href="<?php echo $radAdminUrl; ?>/route/code/<?php echo urlencode($routeUid); ?>/<?php echo urlencode($msUid); ?>?branch=beta" class="uif-btn uif-btn-warning uif-btn-sm">
                            Open Beta
                        </a>
                    <?php } else { ?>
                        <a href="<?php echo $radAdminUrl; ?>/route/branchcreate/<?php echo urlencode($routeUid); ?>" class="uif-btn uif-btn-outline-primary uif-btn-sm">
                            Create Beta Branch
                        </a>
                    <?php } ?>
                <?php } ?>
            </div>
        <?php } ?>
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
<div class="uif-alert rad-alert-light uif-border uif-flex uif-justify-between uif-items-center uif-flex-wrap uif-gap-2 uif-mb-3">
<?php if (!empty($this->runData['config']['sys']['ai_code_assist_enabled'])) { ?>
    <div class="uif-flex uif-items-center uif-gap-2">
        <span class="uif-text-primary"><span data-uif-icon="spark" aria-hidden="true"></span></span>
        <div>
            <strong>AI Assist</strong>
            <div class="uif-text-sm uif-text-muted">Press <kbd>Shift</kbd> + <kbd>Space</kbd> in any editor for inline help.</div>
        </div>
    </div>
<?php } ?>
    <div class="uif-flex uif-flex-col uif-items-end uif-gap-1 uif-text-right">
<?php if (!empty($this->runData['config']['sys']['ai_code_assist_enabled'])) { ?>
        <div class="uif-flex uif-items-center uif-gap-2">
            <button type="button" class="uif-btn uif-btn-outline-primary uif-btn-sm" id="route-ai-btn">
                <span class="rad-me-1" data-uif-icon="spark" aria-hidden="true"></span>Ask AI
            </button>
            <small class="uif-text-muted" id="route-ai-status">Ready.</small>
        </div>
<?php } ?>
        <small class="uif-text-muted" id="route-save-status">All changes saved.</small>
        <button type="button" class="uif-btn uif-btn-warning uif-btn-sm uif-mt-1" id="route-version-btn">
            <span data-uif-icon="save" aria-hidden="true"></span> Save & Version
        </button>
    </div>
</div>

<div class="uif-form-grid-12 rad-grid" id="editor-container">
    <div class="rad-col-md-6" id="left-panel">
        <div class="uif-card">
            <div class="rad-card-header uif-flex uif-justify-between uif-items-center">
                Route Load Code
                <div>
                    <button class="uif-btn uif-btn-outline-neutral uif-btn-sm" onclick="toggleExpand('left')"><span data-uif-icon="maximize" aria-hidden="true"></span></button>
                </div>
                <div id="toolbar-load" class="rad-btn-group rad-btn-group-sm" role="group" aria-label="Tooltip">
                    <button class="uif-btn uif-btn-outline-neutral" onclick="performUndo(editorLoad)" title="Undo"><span data-uif-icon="rotate-counter-clockwise" aria-hidden="true"></span></button>
                    <button class="uif-btn uif-btn-outline-neutral" onclick="performRedo(editorLoad)" title="Redo"><span data-uif-icon="refresh" aria-hidden="true"></span></button>
                    <button class="uif-btn uif-btn-outline-neutral" onclick="toggleComment(editorLoad)" title="Toggle Comment"><span data-uif-icon="minus" aria-hidden="true"></span></button>
                    <button class="uif-btn uif-btn-outline-neutral" onclick="formatCode(editorLoad)" title="Format Code"><span data-uif-icon="code-block" aria-hidden="true"></span></button>
                    <button class="uif-btn uif-btn-outline-neutral" onclick="goToLine(editorLoad)" title="Go to Line"><span data-uif-icon="upload" aria-hidden="true"></span></button>
                    <button class="uif-btn uif-btn-outline-neutral" onclick="toggleLineWrap(editorLoad)" title="Toggle Line Wrap"><span data-uif-icon="textarea" aria-hidden="true"></span></button>
                    <button class="uif-btn uif-btn-outline-neutral" onclick="findAndReplace();" title="Find and Replace" data-rad-open data-rad-target="#findReplaceModal"><span data-uif-icon="search" aria-hidden="true"></span><span data-uif-icon="rotate-counter-clockwise" aria-hidden="true"></span></button>
                </div>
                <div>
                    <a href="path_to_error_page.php" target="_blank" class="uif-btn uif-btn-sm uif-btn-outline-danger rad-me-2">
                        <span data-uif-icon="warning" title="Error Display" aria-hidden="true"></span>
                    </a>
                    <a href="path_to_preview_page.php" target="_blank" class="uif-btn uif-btn-sm uif-btn-outline-success">
                        <span data-uif-icon="eye" title="Preview" aria-hidden="true"></span>
                    </a>
                </div>
            </div>
            <div class="uif-card-body rad-px-0 rad-py-0">
                <div id="code_load" style="height: 600px; width: 100%;"></div>
            </div>
        </div>
    </div>

    <div class="rad-col-md-6" id="right-panel">
        <div class="uif-card">
            <div class="rad-card-header uif-flex uif-justify-between uif-items-center">
                <div>
                    <button class="uif-btn uif-btn-outline-neutral uif-btn-sm" onclick="toggleExpand('right')"><span data-uif-icon="maximize" aria-hidden="true"></span></button>
                </div>
                <ul class="rad-navigation rad-tab-list" id="codeTab" role="tablist" data-rad-tabs>
                    <li class="rad-nav-item" role="presentation">
                        <a class="rad-nav-link active" id="pagepart-tab" role="tab" href="#pagepartContent" aria-controls="pagepart" aria-selected="true">Pagepart Code</a>
                    </li>
                    <li class="rad-nav-item" role="presentation">
                        <a class="rad-nav-link" id="prepart-tab" role="tab" href="#prepartContent" aria-controls="prepart" aria-selected="false">Prepart Code</a>
                    </li>
                    <li class="rad-nav-item" role="presentation">
                        <a class="rad-nav-link" id="postpart-tab" role="tab" href="#postpartContent" aria-controls="postpart" aria-selected="false">Postpart Code</a>
                    </li>
                </ul>
            </div>
            <div class="rad-tab-panels uif-card-body rad-px-0 rad-py-0" id="codeTabContent">
                <div class="rad-tab-panel fade show active" id="pagepartContent" role="tabpanel" aria-labelledby="pagepart-tab">
                    <div id="toolbar-pagepart" class="rad-btn-group rad-btn-group-sm" role="group" aria-label="Tooltip">
                        <button class="uif-btn uif-btn-outline-neutral" onclick="performUndo(editorPagepart)" title="Undo"><span data-uif-icon="rotate-counter-clockwise" aria-hidden="true"></span></button>
                        <button class="uif-btn uif-btn-outline-neutral" onclick="performRedo(editorPagepart)" title="Redo"><span data-uif-icon="refresh" aria-hidden="true"></span></button>
                        <button class="uif-btn uif-btn-outline-neutral" onclick="toggleComment(editorPagepart)" title="Toggle Comment"><span data-uif-icon="minus" aria-hidden="true"></span></button>
                        <button class="uif-btn uif-btn-outline-neutral" onclick="formatCode(editorPagepart)" title="Format Code"><span data-uif-icon="code-block" aria-hidden="true"></span></button>
                        <button class="uif-btn uif-btn-outline-neutral" onclick="goToLine(editorPagepart)" title="Go to Line"><span data-uif-icon="upload" aria-hidden="true"></span></button>
                        <button class="uif-btn uif-btn-outline-neutral" onclick="toggleLineWrap(editorPagepart)" title="Toggle Line Wrap"><span data-uif-icon="textarea" aria-hidden="true"></span></button>
                        <button class="uif-btn uif-btn-outline-neutral" onclick="findAndReplace();" title="Find and Replace" data-rad-open data-rad-target="#findReplaceModal"><span data-uif-icon="search" aria-hidden="true"></span><span data-uif-icon="rotate-counter-clockwise" aria-hidden="true"></span></button>
                    </div>
                    <div id="code_pagepart" style="height: 600px; width: 100%;"></div>
                </div>
                <div class="rad-tab-panel fade" id="prepartContent" role="tabpanel" aria-labelledby="prepart-tab">
                    <div id="toolbar-prepart" class="rad-btn-group rad-btn-group-sm" role="group" aria-label="Tooltip">
                        <button class="uif-btn uif-btn-outline-neutral" onclick="performUndo(editorPrepart)" title="Undo"><span data-uif-icon="rotate-counter-clockwise" aria-hidden="true"></span></button>
                        <button class="uif-btn uif-btn-outline-neutral" onclick="performRedo(editorPrepart)" title="Redo"><span data-uif-icon="refresh" aria-hidden="true"></span></button>
                        <button class="uif-btn uif-btn-outline-neutral" onclick="toggleComment(editorPrepart)" title="Toggle Comment"><span data-uif-icon="minus" aria-hidden="true"></span></button>
                        <button class="uif-btn uif-btn-outline-neutral" onclick="formatCode(editorPrepart)" title="Format Code"><span data-uif-icon="code-block" aria-hidden="true"></span></button>
                        <button class="uif-btn uif-btn-outline-neutral" onclick="goToLine(editorPrepart)" title="Go to Line"><span data-uif-icon="upload" aria-hidden="true"></span></button>
                        <button class="uif-btn uif-btn-outline-neutral" onclick="toggleLineWrap(editorPrepart)" title="Toggle Line Wrap"><span data-uif-icon="textarea" aria-hidden="true"></span></button>
                        <button class="uif-btn uif-btn-outline-neutral" onclick="findAndReplace();" title="Find and Replace" data-rad-open data-rad-target="#findReplaceModal"><span data-uif-icon="search" aria-hidden="true"></span><span data-uif-icon="rotate-counter-clockwise" aria-hidden="true"></span></button>
                    </div>
                    <div id="code_prepart" style="height: 600px; width: 100%;"></div>
                </div>
                <div class="rad-tab-panel fade" id="postpartContent" role="tabpanel" aria-labelledby="postpart-tab">
                    <div id="toolbar-postpart" class="rad-btn-group rad-btn-group-sm" role="group" aria-label="Tooltip">
                        <button class="uif-btn uif-btn-outline-neutral" onclick="performUndo(editorPostpart)" title="Undo"><span data-uif-icon="rotate-counter-clockwise" aria-hidden="true"></span></button>
                        <button class="uif-btn uif-btn-outline-neutral" onclick="performRedo(editorPostpart)" title="Redo"><span data-uif-icon="refresh" aria-hidden="true"></span></button>
                        <button class="uif-btn uif-btn-outline-neutral" onclick="toggleComment(editorPostpart)" title="Toggle Comment"><span data-uif-icon="minus" aria-hidden="true"></span></button>
                        <button class="uif-btn uif-btn-outline-neutral" onclick="formatCode(editorPostpart)" title="Format Code"><span data-uif-icon="code-block" aria-hidden="true"></span></button>
                        <button class="uif-btn uif-btn-outline-neutral" onclick="goToLine(editorPostpart)" title="Go to Line"><span data-uif-icon="upload" aria-hidden="true"></span></button>
                        <button class="uif-btn uif-btn-outline-neutral" onclick="toggleLineWrap(editorPostpart)" title="Toggle Line Wrap"><span data-uif-icon="textarea" aria-hidden="true"></span></button>
                        <button class="uif-btn uif-btn-outline-neutral" onclick="findAndReplace();" title="Find and Replace" data-rad-open data-rad-target="#findReplaceModal"><span data-uif-icon="search" aria-hidden="true"></span><span data-uif-icon="rotate-counter-clockwise" aria-hidden="true"></span></button>
                    </div>
                    <div id="code_postpart" style="height: 600px; width: 100%;"></div>
                </div>
            </div>
        </div>
    </div>
</div>


<dialog class="rad-dialog compact-modal fade" id="findReplaceModal" style="z-index: 10000;" aria-labelledby="findReplaceModalTitle">
    <div class="rad-dialog-panel compact-dialog">
        <div class="rad-dialog-content compact-content">
            <div class="rad-dialog-header compact-header">
                <h5 class="rad-dialog-title compact-title" id="findReplaceModalTitle">Find and Replace</h5>
                <button type="button" class="rad-close compact-close" data-rad-close aria-label="Close"><span data-uif-icon="close" aria-hidden="true"></span></button>
            </div>
            <div class="uif-modal-body compact-body">
                <form id="findReplaceForm">
                    <div class="uif-mb-2 compact-group">
                        <label for="findTerm" class="uif-label compact-label">Find</label>
                        <input type="text" class="uif-input compact-control" id="findTerm">
                    </div>
                    <div class="uif-mb-2 compact-group">
                        <label for="replaceTerm" class="uif-label compact-label">Replace</label>
                        <input type="text" class="uif-input compact-control" id="replaceTerm">
                    </div>
                </form>
            </div>
            <div class="rad-dialog-footer compact-footer">
                <button type="button" class="uif-btn uif-btn-sm uif-btn-secondary compact-btn" data-rad-close>Close</button>
                <button type="button" class="uif-btn uif-btn-sm rad-btn-primary compact-btn" onclick="findAndReplace()">Find and Replace</button>
            </div>
        </div>
    </div>
</dialog>
<div class="uif-card uif-mt-4">
    <div class="uif-card-body">
        <h5 class="uif-card-title uif-mb-3">Version History</h5>
        <?php
        $partLabels = [
            'load' => 'Route Load Code',
            'pagepart' => 'Pagepart Code',
            'prepart' => 'Prepart Code',
            'postpart' => 'Postpart Code',
        ];
        foreach ($partLabels as $partKey => $partLabel) {
            $list = $versions[$partKey] ?? [];
        ?>
            <div class="uif-mb-4">
                <div class="uif-flex uif-justify-between uif-items-center uif-mb-2">
                    <h6 class="rad-mb-0"><?php echo $partLabel; ?></h6>
                </div>
                <?php if (empty($list)) { ?>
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
                                <?php foreach ($list as $entry) { ?>
                                    <tr>
                                        <td class="rad-fw-semibold"><?php echo htmlspecialchars($entry['id']); ?></td>
                                        <td><?php echo isset($entry['timestamp']) ? \Core\Sys\TimeHelper::formatUtc($entry['timestamp'], $timezone) : '—'; ?></td>
                                        <td><?php echo htmlspecialchars($entry['user'] ?? 'RAD Admin'); ?></td>
                                        <td><?php echo htmlspecialchars($entry['size_human'] ?? '—'); ?></td>
                                        <td><?php echo htmlspecialchars($entry['note'] ?? ''); ?></td>
                                        <td class="uif-text-right">
                                            <a href="<?php echo $radAdminUrl; ?>/route/downloadversion/<?php echo urlencode($msName); ?>/<?php echo urlencode($routeId); ?>/<?php echo $partKey; ?>/<?php echo urlencode($entry['id']); ?><?php echo $branchQuery; ?>" class="uif-btn uif-btn-outline-primary uif-btn-sm">
                                                <span data-uif-icon="download" aria-hidden="true"></span>
                                            </a>
                                            <a href="<?php echo $radAdminUrl; ?>/route/diffversion/<?php echo urlencode($msName); ?>/<?php echo urlencode($routeId); ?>/<?php echo $partKey; ?>/<?php echo urlencode($entry['id']); ?><?php echo $branchQuery; ?>" class="uif-btn uif-btn-outline-info uif-btn-sm">
                                                <span data-uif-icon="arrow-left-right" aria-hidden="true"></span>
                                            </a>
                                            <form action="<?php echo $radAdminUrl; ?>/route/restoreversion/<?php echo urlencode($msName); ?>/<?php echo urlencode($routeId); ?>/<?php echo $partKey; ?>/<?php echo urlencode($entry['id']); ?><?php echo $branchQuery; ?>" method="post" class="rad-d-inline">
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
        <?php } ?>
    </div>
</div>
