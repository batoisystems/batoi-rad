<?php
$vendor = $this->runData['data']['vendor'] ?? [];
$fs = $vendor['filesystem'] ?? [];
$packagesDir = $this->runData['data']['packages_dir'] ?? '';
$installed = !empty($fs['installed']);
$radAdminUrl = $this->runData['route']['rad_admin_url'];
?>
<div class="uif-form-grid-12 rad-grid rad-g-3">
    <div class="rad-col-lg-8">
        <div class="uif-card rad-border-0 uif-shadow-sm uif-mb-3">
            <div class="uif-card-body">
                <div class="uif-flex uif-justify-between uif-items-start uif-gap-3">
                    <div>
                        <h2 class="rad-h4 uif-mb-1"><?php //echo htmlspecialchars($vendor['s_title'] ?? $vendor['s_handle']); ?></h2>
                        <p class="uif-text-muted uif-mb-2"><?php echo htmlspecialchars($vendor['s_summary'] ?? 'No summary provided.'); ?></p>
                        <div class="uif-flex uif-flex-wrap uif-gap-2">
                            <span class="uif-badge rad-bg-<?php echo $installed ? 'success' : 'warning'; ?>"><?php echo $installed ? 'Installed' : 'Missing'; ?></span>
                            <?php if (!empty($vendor['s_category'])) { ?><span class="uif-badge uif-bg-surface rad-text-dark"><?php echo htmlspecialchars($vendor['s_category']); ?></span><?php } ?>
                        </div>
                    </div>
                    <div class="uif-text-right">
                        <?php if (!empty($vendor['s_doc_url'])) { ?>
                            <a href="<?php echo htmlspecialchars($vendor['s_doc_url']); ?>" target="_blank" class="uif-btn uif-btn-outline-neutral uif-btn-sm"><span class="rad-me-1" data-uif-icon="book-open" aria-hidden="true"></span>Docs</a>
                        <?php } ?>
                        <a href="<?php echo $radAdminUrl; ?>/vendor/edit/<?php echo $vendor['uid']; ?>" class="uif-btn uif-btn-outline-primary uif-btn-sm"><span class="rad-me-1" data-uif-icon="edit" aria-hidden="true"></span>Edit</a>
                        <a href="<?php echo $radAdminUrl; ?>/vendor/refresh/<?php echo $vendor['uid']; ?>" class="uif-btn uif-btn-outline-neutral uif-btn-sm"><span class="rad-me-1" data-uif-icon="refresh" aria-hidden="true"></span>Refresh</a>
                    </div>
                </div>
                <dl class="uif-form-grid-12 rad-grid uif-mt-3 rad-mb-0">
                    <dt class="rad-col-sm-3 uif-text-muted">Handle</dt>
                    <dd class="rad-col-sm-9"><code><?php echo htmlspecialchars($vendor['s_handle']); ?></code></dd>
                    <dt class="rad-col-sm-3 uif-text-muted">Filesystem path</dt>
                    <dd class="rad-col-sm-9"><code><?php echo htmlspecialchars($fs['path'] ?? $vendor['s_install_path'] ?? ''); ?></code></dd>
                    <dt class="rad-col-sm-3 uif-text-muted">Version</dt>
                    <dd class="rad-col-sm-9 text-monospace"><?php echo htmlspecialchars($fs['version'] ?? $vendor['s_version_installed'] ?? 'Unknown'); ?></dd>
                    <dt class="rad-col-sm-3 uif-text-muted">Package size</dt>
                    <dd class="rad-col-sm-9"><?php echo htmlspecialchars($fs['size_human'] ?? '—'); ?></dd>
                    <dt class="rad-col-sm-3 uif-text-muted">Last scan</dt>
                    <dd class="rad-col-sm-9"><?php echo htmlspecialchars($vendor['s_last_scan'] ?? 'Not scanned'); ?></dd>
                </dl>
            </div>
        </div>
        <div class="uif-card rad-border-0 uif-shadow-sm">
            <div class="rad-card-header uif-bg-elevated">
                <div class="uif-flex uif-justify-between uif-items-center">
                    <h3 class="rad-h6 rad-mb-0">Usage Notes</h3>
                    <button type="button" class="uif-btn uif-btn-outline-neutral uif-btn-sm" id="copyUsage"><span data-uif-icon="clipboard" aria-hidden="true"></span> Copy</button>
                </div>
            </div>
            <div class="uif-card-body">
                <?php
                // Usage notes are admin-supplied. Preserve code formatting with a styled container.
                $usageNotes = $vendor['s_usage_notes'] ?? '';
                if ($usageNotes !== '') {
                    $usageNotes = html_entity_decode($usageNotes, ENT_QUOTES | ENT_HTML5, 'UTF-8');
                }
                if ($usageNotes !== '') {
                    echo '<div class="vendor-usage" id="usageNotes">' . $usageNotes . '</div>';
                } else {
                    echo '<p class="uif-text-muted rad-mb-0">Add usage instructions (use <pre><code>…</code></pre> for code).</p>';
                }
                ?>
            </div>
        </div>
    </div>
    <div class="rad-col-lg-4">
        <div class="uif-card rad-border-0 uif-shadow-sm uif-mb-3" id="install-library">
            <div class="rad-card-header uif-bg-elevated">
                <h3 class="rad-h6 rad-mb-0"><?php echo $installed ? 'Upgrade or Reinstall' : 'Install Library'; ?></h3>
            </div>
            <div class="uif-card-body">
                <form action="<?php echo $radAdminUrl; ?>/vendor/install/<?php echo $vendor['uid']; ?>" method="post" enctype="multipart/form-data">
                    <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($this->runData['request']->csrf_token); ?>">
                    <div class="uif-mb-3">
                        <label for="vendor-detail-package_archive" class="uif-label">Upload ZIP package</label>
                        <input id="vendor-detail-package_archive" type="file" name="package_archive" class="uif-input" accept=".zip">
                        <small class="uif-text-muted">Optional. Leave blank to link an existing folder under <code>rad/vendor/<?php echo htmlspecialchars($vendor['s_handle']); ?></code>.</small>
                    </div>
                    <button class="uif-btn rad-btn-primary uif-w-full" type="submit"><span class="rad-me-1" data-uif-icon="cloud-download" aria-hidden="true"></span><?php echo $installed ? 'Apply Upgrade' : 'Install'; ?></button>
                </form>
                <p class="uif-text-muted uif-text-sm uif-mt-3 rad-mb-0">Packages are stored in <code><?php echo htmlspecialchars($packagesDir); ?></code>.</p>
            </div>
        </div>
    </div>
</div>

<style>
.vendor-usage pre {
    background: #f8f9fa;
    border: 1px solid #e9ecef;
    border-radius: .375rem;
    padding: .75rem;
    white-space: pre;
    overflow-x: auto;
    font-family: Menlo, Monaco, Consolas, "Courier New", monospace;
    font-size: .9rem;
    margin-bottom: 0;
}
.vendor-usage code {
    font-family: Menlo, Monaco, Consolas, "Courier New", monospace;
}
</style>

<script>
document.addEventListener('DOMContentLoaded', () => {
    const btn = document.getElementById('copyUsage');
    const notes = document.getElementById('usageNotes');
    if (btn && notes) {
        btn.addEventListener('click', async () => {
            const text = notes.innerText || '';
            try {
                await navigator.clipboard.writeText(text);
                btn.innerHTML = '<span data-uif-icon="clipboard-check" aria-hidden="true"></span> Copied';
                setTimeout(() => { btn.innerHTML = '<span data-uif-icon="clipboard" aria-hidden="true"></span> Copy'; }, 2000);
            } catch (e) {
                btn.innerHTML = '<span data-uif-icon="clipboard-x" aria-hidden="true"></span> Failed';
                setTimeout(() => { btn.innerHTML = '<span data-uif-icon="clipboard" aria-hidden="true"></span> Copy'; }, 2000);
            }
        });
    }
});
</script>
