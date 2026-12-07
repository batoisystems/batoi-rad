<?php
$route = $this->runData['data']['route'] ?? [];
$ms = $this->runData['data']['ms'] ?? [];
$branch = $this->runData['data']['branch'] ?? 'live';
$branchStatus = $this->runData['data']['branch_status'] ?? [];
$branchHasBeta = !empty($this->runData['data']['branch_has_beta']);
$branchMissing = !empty($this->runData['data']['branch_missing']);
$branchCanManage = !empty($this->runData['data']['branch_can_manage']);
$branchCanMerge = !empty($this->runData['data']['branch_can_merge']);
$branchHistory = $this->runData['data']['branch_history'] ?? [];
$helpContent = (string)($this->runData['data']['help_content'] ?? '');
$helpHtml = (string)($this->runData['data']['help_rendered_html'] ?? '');
$helpSaveUrl = (string)($this->runData['data']['help_save_url'] ?? '');
$helpPreviewUrl = (string)($this->runData['data']['help_preview_url'] ?? '');
$helpGenerateUrl = (string)($this->runData['data']['help_generate_url'] ?? '');
$helpVersions = $this->runData['data']['help_versions'] ?? [];
$helpPath = (string)($this->runData['data']['help_path'] ?? '');
$radAdminUrl = $this->runData['route']['rad_admin_url'];
$routeUid = $route['uid'] ?? '';
$msUid = $ms['uid'] ?? '';
$branchQuery = $this->runData['data']['help_branch_query'] ?? ('?branch=' . ($branch === 'beta' ? 'beta' : 'live'));
$timezone = $this->runData['entity']['timezone'] ?? ($this->runData['config']['sys']['timezone_default'] ?? 'UTC');
$viewUrl = $radAdminUrl . '/route/help/' . $routeUid . $branchQuery;
$detailUrl = $radAdminUrl . '/route/detail/' . $routeUid;
?>

<?php if ($branchMissing && $branchCanManage) { ?>
    <div class="uif-alert uif-alert-warning uif-flex uif-justify-between uif-items-center uif-flex-wrap uif-gap-2">
        <div>
            <strong>Beta branch not initialized.</strong>
            <div class="uif-text-sm uif-text-muted">Create a beta branch before saving beta Help content.</div>
        </div>
        <a href="<?php echo $radAdminUrl; ?>/route/branchcreate/<?php echo urlencode($routeUid); ?>?return=helpedit" class="uif-btn uif-btn-outline-primary uif-btn-sm">
            <span data-uif-icon="branch" aria-hidden="true"></span> Create Beta Branch
        </a>
    </div>
<?php } ?>

<div class="uif-card rad-border-0 uif-shadow-sm uif-mb-3">
    <div class="uif-card-body uif-flex uif-justify-between uif-items-center uif-flex-wrap uif-gap-3">
        <div>
            <div class="uif-text-muted uif-text-sm">Editing Help branch</div>
            <div class="uif-flex uif-items-center uif-gap-2">
                <span class="uif-badge <?php echo $branch === 'beta' ? 'rad-bg-warning rad-text-dark' : 'rad-bg-success'; ?>">
                    <?php echo strtoupper($branch); ?>
                </span>
                <?php if (!empty($branchStatus['s_status'])) { ?>
                    <span class="uif-badge uif-bg-surface rad-text-dark uif-border">Status: <?php echo htmlspecialchars($branchStatus['s_status']); ?></span>
                <?php } ?>
            </div>
        </div>
        <div class="uif-flex uif-flex-wrap uif-gap-2">
            <a href="<?php echo htmlspecialchars($detailUrl); ?>" class="uif-btn uif-btn-outline-neutral uif-btn-sm">
                <span class="rad-me-1" data-uif-icon="arrow-left" aria-hidden="true"></span>Route Detail
            </a>
            <a href="<?php echo htmlspecialchars($viewUrl); ?>" class="uif-btn uif-btn-outline-neutral uif-btn-sm">
                <span class="rad-me-1" data-uif-icon="eye" aria-hidden="true"></span>View Help
            </a>
            <?php if ($branchCanManage) { ?>
                <?php if ($branch === 'beta') { ?>
                    <a href="<?php echo $radAdminUrl; ?>/route/helpedit/<?php echo urlencode($routeUid); ?>?branch=live" class="uif-btn uif-btn-outline-neutral uif-btn-sm">
                        <span class="rad-me-1" data-uif-icon="external-link" aria-hidden="true"></span>Open Live
                    </a>
                    <?php if ($branchCanMerge) { ?>
                        <a href="<?php echo $radAdminUrl; ?>/route/branchmerge/<?php echo urlencode($routeUid); ?>?return=helpedit" class="uif-btn uif-btn-success uif-btn-sm" onclick="return confirm('Merge beta into live?');">
                            <span class="rad-me-1" data-uif-icon="arrow-left-right" aria-hidden="true"></span>Merge to Live
                        </a>
                    <?php } ?>
                    <a href="<?php echo $radAdminUrl; ?>/route/branchdiscard/<?php echo urlencode($routeUid); ?>?return=helpedit" class="uif-btn uif-btn-outline-danger uif-btn-sm" onclick="return confirm('Discard beta branch?');">
                        <span class="rad-me-1" data-uif-icon="trash" aria-hidden="true"></span>Discard Beta
                    </a>
                <?php } elseif ($branchHasBeta) { ?>
                    <a href="<?php echo $radAdminUrl; ?>/route/helpedit/<?php echo urlencode($routeUid); ?>?branch=beta" class="uif-btn uif-btn-warning uif-btn-sm">
                        <span class="rad-me-1" data-uif-icon="external-link" aria-hidden="true"></span>Open Beta
                    </a>
                <?php } else { ?>
                    <a href="<?php echo $radAdminUrl; ?>/route/branchcreate/<?php echo urlencode($routeUid); ?>?return=helpedit" class="uif-btn uif-btn-outline-primary uif-btn-sm">
                        <span class="rad-me-1" data-uif-icon="branch" aria-hidden="true"></span>Create Beta Branch
                    </a>
                <?php } ?>
            <?php } ?>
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

<div class="uif-card rad-border-0 uif-shadow-sm uif-mb-3">
    <div class="uif-card-body uif-flex uif-justify-between uif-items-center uif-flex-wrap uif-gap-3">
        <div>
            <div class="uif-text-muted uif-text-sm rad-text-uppercase uif-mb-1">Help File</div>
            <code><?php echo htmlspecialchars($helpPath); ?></code>
        </div>
        <div class="uif-flex uif-flex-col uif-items-end uif-gap-1">
            <small class="uif-text-muted" id="route-help-save-status">Ready.</small>
            <div class="uif-flex uif-gap-2">
                <button type="button" class="uif-btn uif-btn-outline-neutral uif-btn-sm" id="route-help-generate-btn">
                    <span class="rad-me-1" data-uif-icon="spark" aria-hidden="true"></span>Generate Draft
                </button>
                <button type="button" class="uif-btn uif-btn-outline-neutral uif-btn-sm" id="route-help-preview-btn">
                    <span class="rad-me-1" data-uif-icon="refresh" aria-hidden="true"></span>Refresh Preview
                </button>
                <button type="button" class="uif-btn rad-btn-primary uif-btn-sm" id="route-help-save-btn">
                    <span class="rad-me-1" data-uif-icon="save" aria-hidden="true"></span>Save Help
                </button>
                <button type="button" class="uif-btn uif-btn-warning uif-btn-sm" id="route-help-save-version-btn">
                    <span class="rad-me-1" data-uif-icon="save" aria-hidden="true"></span>Save &amp; Version
                </button>
            </div>
        </div>
    </div>
</div>

<div class="uif-form-grid-12 rad-grid rad-g-3">
    <div class="rad-col-lg-6">
        <div class="uif-card rad-border-0 uif-shadow-sm rad-h-full">
            <div class="rad-card-header uif-bg-elevated uif-flex uif-justify-between uif-items-center">
                <strong>Markdown</strong>
                <span class="uif-text-sm uif-text-muted"><?php echo htmlspecialchars($route['s_name'] ?? ''); ?></span>
            </div>
            <div class="uif-card-body">
                <textarea class="uif-input rad-font-monospace" id="route-help-editor" rows="28"><?php echo htmlspecialchars($helpContent); ?></textarea>
            </div>
        </div>
    </div>
    <div class="rad-col-lg-6">
        <div class="uif-card rad-border-0 uif-shadow-sm rad-h-full">
            <div class="rad-card-header uif-bg-elevated uif-flex uif-justify-between uif-items-center">
                <strong>Rendered Preview</strong>
                <a href="<?php echo htmlspecialchars($viewUrl); ?>" class="uif-btn uif-btn-outline-neutral uif-btn-sm">
                    <span class="rad-me-1" data-uif-icon="external-link" aria-hidden="true"></span>Open View Page
                </a>
            </div>
            <div class="uif-card-body route-help-rendered" id="route-help-preview">
                <?php echo $helpHtml; ?>
            </div>
        </div>
    </div>
</div>

<div class="uif-card rad-border-0 uif-shadow-sm uif-mt-4">
    <div class="rad-card-header uif-bg-elevated uif-flex uif-justify-between uif-items-center">
        <strong>Authoring Guide</strong>
        <span class="uif-text-sm uif-text-muted">Use role markers when a route is used differently by different roles.</span>
    </div>
    <div class="uif-card-body">
        <p class="uif-text-muted uif-mb-3">Write the shared user guide content first, then add role-specific sections only where needed.</p>
        <pre class="uif-bg-surface uif-border uif-rounded uif-p-3 rad-mb-0"><code>## Common Steps

...

&lt;!-- role:admin --&gt;
## Admin Only
...
&lt;!-- /role:admin --&gt;</code></pre>
    </div>
</div>

<div class="uif-card rad-border-0 uif-shadow-sm uif-mt-4">
    <div class="uif-card-body">
        <h5 class="uif-card-title uif-mb-3">Help Version History</h5>
        <?php if (empty($helpVersions)) { ?>
            <div class="uif-alert rad-alert-secondary rad-mb-0">No help versions captured yet.</div>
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
                        <?php foreach ($helpVersions as $entry) { ?>
                            <tr>
                                <td class="rad-fw-semibold"><?php echo htmlspecialchars($entry['id'] ?? ''); ?></td>
                                <td><?php echo isset($entry['timestamp']) ? \Core\Sys\TimeHelper::formatUtc($entry['timestamp'], $timezone) : '—'; ?></td>
                                <td><?php echo htmlspecialchars($entry['user'] ?? 'RAD Admin'); ?></td>
                                <td><?php echo htmlspecialchars($entry['size_human'] ?? '—'); ?></td>
                                <td><?php echo htmlspecialchars($entry['note'] ?? ''); ?></td>
                                <td class="uif-text-right">
                                    <a href="<?php echo $radAdminUrl; ?>/route/helpdownloadversion/<?php echo urlencode((string)($ms['s_name'] ?? '')); ?>/<?php echo urlencode((string)($route['s_name'] ?? '')); ?>/<?php echo urlencode((string)($entry['id'] ?? '')); ?><?php echo $branchQuery; ?>" class="uif-btn uif-btn-outline-primary uif-btn-sm">
                                        <span class="rad-me-1" data-uif-icon="download" aria-hidden="true"></span>Download
                                    </a>
                                    <a href="<?php echo $radAdminUrl; ?>/route/helpdiffversion/<?php echo urlencode((string)($ms['s_name'] ?? '')); ?>/<?php echo urlencode((string)($route['s_name'] ?? '')); ?>/<?php echo urlencode((string)($entry['id'] ?? '')); ?><?php echo $branchQuery; ?>" class="uif-btn uif-btn-outline-info uif-btn-sm">
                                        <span class="rad-me-1" data-uif-icon="arrow-left-right" aria-hidden="true"></span>Diff
                                    </a>
                                    <form action="<?php echo $radAdminUrl; ?>/route/helprestoreversion/<?php echo urlencode((string)($ms['s_name'] ?? '')); ?>/<?php echo urlencode((string)($route['s_name'] ?? '')); ?>/<?php echo urlencode((string)($entry['id'] ?? '')); ?><?php echo $branchQuery; ?>" method="post" class="rad-d-inline">
                                        <button type="submit" class="uif-btn uif-btn-outline-danger uif-btn-sm" onclick="return confirm('Restore this help version?');">
                                            <span class="rad-me-1" data-uif-icon="rotate-counter-clockwise" aria-hidden="true"></span>Restore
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

<style>
.route-help-rendered h1,
.route-help-rendered h2,
.route-help-rendered h3,
.route-help-rendered h4,
.route-help-rendered h5,
.route-help-rendered h6 {
    margin-top: 1.25rem;
    margin-bottom: 0.6rem;
}
.route-help-rendered h1:first-child,
.route-help-rendered h2:first-child,
.route-help-rendered h3:first-child {
    margin-top: 0;
}
.route-help-rendered code {
    background: #f8f9fa;
    padding: 0.1rem 0.3rem;
    border-radius: 0.25rem;
}
</style>

<script>
(function () {
    const editor = document.getElementById('route-help-editor');
    const preview = document.getElementById('route-help-preview');
    const saveBtn = document.getElementById('route-help-save-btn');
    const saveVersionBtn = document.getElementById('route-help-save-version-btn');
    const previewBtn = document.getElementById('route-help-preview-btn');
    const generateBtn = document.getElementById('route-help-generate-btn');
    const saveStatus = document.getElementById('route-help-save-status');
    const csrfToken = <?php echo json_encode($this->runData['request']->csrf_token ?? ''); ?>;

    async function postJson(url, payload) {
        const response = await fetch(url, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-Requested-With': 'XMLHttpRequest',
                'X-CSRF-Token': csrfToken
            },
            body: JSON.stringify(payload)
        });
        return response.json();
    }

    async function refreshPreview(silent) {
        if (!silent) {
            saveStatus.textContent = 'Refreshing preview...';
        }
        try {
            const result = await postJson('<?php echo htmlspecialchars($helpPreviewUrl, ENT_QUOTES, 'UTF-8'); ?>', {
                content: editor.value
            });
            if (result.html !== undefined) {
                preview.innerHTML = result.html;
            }
            if (!silent) {
                saveStatus.textContent = 'Preview updated.';
            }
        } catch (error) {
            saveStatus.textContent = 'Preview failed.';
        }
    }

    async function saveHelp(createVersion) {
        saveStatus.textContent = createVersion ? 'Saving and versioning...' : 'Saving...';
        try {
            const result = await postJson('<?php echo htmlspecialchars($helpSaveUrl, ENT_QUOTES, 'UTF-8'); ?>', {
                content: editor.value,
                create_version: createVersion ? 1 : 0
            });
            if (result.message) {
                saveStatus.textContent = result.message;
                return;
            }
            await refreshPreview(true);
            saveStatus.textContent = createVersion ? 'Saved and versioned.' : 'Saved.';
        } catch (error) {
            saveStatus.textContent = 'Save failed.';
        }
    }

    async function generateDraft() {
        if (!window.confirm('Generate a Help draft and replace the editor content? Unsaved changes in the editor will be overwritten.')) {
            return;
        }
        saveStatus.textContent = 'Generating draft...';
        try {
            const result = await postJson('<?php echo htmlspecialchars($helpGenerateUrl, ENT_QUOTES, 'UTF-8'); ?>', {});
            if (result.error) {
                saveStatus.textContent = result.error;
                return;
            }
            if (typeof result.suggestion === 'string' && result.suggestion.trim() !== '') {
                editor.value = result.suggestion;
            }
            if (result.html !== undefined) {
                preview.innerHTML = result.html;
            } else {
                await refreshPreview(true);
            }
            saveStatus.textContent = 'Draft generated. Review before saving.';
        } catch (error) {
            saveStatus.textContent = 'Draft generation failed.';
        }
    }

    previewBtn.addEventListener('click', refreshPreview);
    saveBtn.addEventListener('click', function () { saveHelp(false); });
    saveVersionBtn.addEventListener('click', function () { saveHelp(true); });
    generateBtn.addEventListener('click', generateDraft);
})();
</script>
