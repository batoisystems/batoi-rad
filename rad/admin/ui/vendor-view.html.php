<?php
$vendors = $this->runData['data']['vendors'] ?? [];
$stats = $this->runData['data']['vendor_stats'] ?? ['total' => 0, 'installed' => 0, 'missing' => 0, 'uncataloged' => 0];
$radAdminUrl = $this->runData['route']['rad_admin_url'];
$filters = $this->runData['data']['filters'] ?? ['q' => ''];
?>
<div class="uif-card rad-border-0 uif-shadow-sm uif-mb-4">
    <div class="uif-card-body uif-flex uif-flex-col rad-flex-lg-row rad-align-items-lg-center uif-gap-3">
        <div>
            <p class="uif-text-muted rad-mb-0">Browse, document, and install PHP SDKs and utilities placed under <code>rad/vendor</code>.</p>
        </div>
        <div class="rad-ms-lg-auto uif-flex uif-gap-2 uif-flex-wrap">
            <a href="<?php echo $radAdminUrl; ?>/vendor/add" class="uif-btn rad-btn-primary"><span class="rad-me-1" data-uif-icon="plus-circle" aria-hidden="true"></span>Add Library</a>
            <a href="<?php echo $radAdminUrl; ?>/vendor/filesystem" class="uif-btn uif-btn-outline-neutral"><span class="rad-me-1" data-uif-icon="storage" aria-hidden="true"></span>Filesystem view</a>
        </div>
    </div>
</div>
<div class="uif-form-grid-12 rad-grid rad-g-3 uif-mb-4">
    <div class="uif-col-6 rad-col-lg-4">
        <div class="uif-card rad-border-0 uif-shadow-sm rad-h-full">
            <div class="uif-card-body">
                <div class="uif-text-muted rad-text-uppercase uif-text-sm">Catalogued</div>
                <div class="rad-display-6 rad-fw-semibold"><?php echo (int)$stats['total']; ?></div>
                <p class="uif-text-muted uif-text-sm rad-mb-0">Entries stored in <code>s_vendor</code></p>
            </div>
        </div>
    </div>
    <div class="uif-col-6 rad-col-lg-4">
        <div class="uif-card rad-border-0 uif-shadow-sm rad-h-full">
            <div class="uif-card-body">
                <div class="uif-text-muted rad-text-uppercase uif-text-sm">Installed</div>
                <div class="rad-display-6 rad-fw-semibold uif-text-success"><?php echo (int)$stats['installed']; ?></div>
                <p class="uif-text-muted uif-text-sm rad-mb-0">Filesystem folders detected</p>
            </div>
        </div>
    </div>
    <div class="uif-col-6 rad-col-lg-4">
        <div class="uif-card rad-border-0 uif-shadow-sm rad-h-full">
            <div class="uif-card-body">
                <div class="uif-text-muted rad-text-uppercase uif-text-sm">Not cataloged</div>
                <div class="rad-display-6 rad-fw-semibold uif-text-warning"><?php echo (int)$stats['uncataloged']; ?></div>
                <p class="uif-text-muted uif-text-sm rad-mb-0">Filesystem folders not cataloged</p>
            </div>
        </div>
    </div>
</div>
<div class="uif-card rad-border-0 uif-shadow-sm">
    <div class="uif-card-body">
        <div class="uif-flex uif-flex-col rad-flex-lg-row rad-align-items-lg-center uif-gap-3 uif-mb-3">
            <div class="rad-btn-group rad-btn-group-sm" role="group" data-vendor-filter>
                <button type="button" class="uif-btn uif-btn-outline-neutral active" data-status="all">All</button>
                <button type="button" class="uif-btn uif-btn-outline-neutral" data-status="installed">Installed</button>
                <button type="button" class="uif-btn uif-btn-outline-neutral" data-status="missing">Missing</button>
            </div>
            <div class="rad-ms-lg-auto uif-w-full w-lg-auto">
                <div class="uif-input-group rad-input-group-sm">
                    <span class="uif-input-group-addon"><span data-uif-icon="search" aria-hidden="true"></span></span>
                    <input type="search" class="uif-input" placeholder="Search libraries" aria-label="Search libraries" data-vendor-search value="<?php echo htmlspecialchars($filters['q']); ?>">
                </div>
            </div>
        </div>
        <?php if (empty($vendors)) { ?>
            <div class="uif-text-center rad-py-5">
                <img src="<?php echo $this->runData['route']['rad_assets_url']; ?>/img/no-ms.svg" height="140" alt="No libraries">
                <h3 class="rad-h5 uif-mt-3">No libraries recorded yet</h3>
                <p class="uif-text-muted">Add a library to get started.</p>
            </div>
        <?php } else { ?>
            <div class="uif-table-scroll">
                <table class="uif-table rad-align-middle" data-vendor-table>
                    <thead class="uif-text-sm uif-text-muted rad-text-uppercase">
                        <tr>
                            <th scope="col">Library</th>
                            <th scope="col">Category</th>
                            <th scope="col">Version</th>
                            <th scope="col">Status</th>
                            <th scope="col" class="uif-text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($vendors as $vendor) {
                            $fs = $vendor['filesystem'] ?? [];
                            $installed = !empty($fs['installed']);
                            $status = $installed ? 'installed' : 'missing';
                            $statusClass = $installed ? 'success' : 'warning';
                            $detailUrl = $radAdminUrl . '/vendor/detail/' . $vendor['uid'];
                            $docUrl = $vendor['s_doc_url'] ?? '';
                            $version = $installed ? ($fs['version'] ?? $vendor['s_version_installed'] ?? '—') : ($vendor['s_version_available'] ?: '—');
                        ?>
                        <tr data-status="<?php echo $status; ?>" data-search="<?php echo htmlspecialchars(strtolower(($vendor['s_title'] ?? '') . ' ' . ($vendor['s_summary'] ?? '') . ' ' . ($vendor['s_category'] ?? '')), ENT_QUOTES); ?>">
                            <td>
                                <div class="rad-fw-semibold">
                                    <a href="<?php echo $detailUrl; ?>" class="rad-text-decoration-none"><?php echo htmlspecialchars($vendor['s_title'] ?? $vendor['s_handle']); ?></a>
                                </div>
                                <div class="uif-text-muted uif-text-sm rad-text-truncate" style="max-width:320px;">
                                    <?php echo htmlspecialchars($vendor['s_summary'] ?? ''); ?>
                                </div>
                            </td>
                            <td class="uif-text-muted uif-text-sm"><?php echo htmlspecialchars($vendor['s_category'] ?: '—'); ?></td>
                            <td class="uif-text-muted uif-text-sm text-monospace"><?php echo htmlspecialchars($version); ?></td>
                            <td>
                                <span class="uif-badge rad-bg-<?php echo $statusClass; ?>"><?php echo ucfirst($status); ?></span>
                                <?php if ($installed && !empty($fs['size_human'])) { ?>
                                    <div class="uif-text-muted uif-text-sm"><?php echo $fs['size_human']; ?></div>
                                <?php } ?>
                            </td>
                            <td class="uif-text-right">
                                <div class="rad-btn-group rad-btn-group-sm" role="group">
                                    <a class="uif-btn uif-btn-outline-primary" href="<?php echo $detailUrl; ?>" title="View details">
                                        <span data-uif-icon="eye" aria-hidden="true"></span>
                                    </a>
                                    <?php if ($docUrl) { ?>
                                        <a class="uif-btn uif-btn-outline-neutral" href="<?php echo htmlspecialchars($docUrl); ?>" title="Docs" target="_blank">
                                            <span data-uif-icon="book-open" aria-hidden="true"></span>
                                        </a>
                                    <?php } ?>
                                    <?php if (!$installed) { ?>
                                        <a class="uif-btn uif-btn-outline-success" href="<?php echo $detailUrl; ?>#install-library" title="Install">
                                            <span data-uif-icon="cloud-download" aria-hidden="true"></span>
                                        </a>
                                    <?php } ?>
                                </div>
                            </td>
                        </tr>
                        <?php } ?>
                    </tbody>
                </table>
            </div>
        <?php } ?>
    </div>
</div>
<script>
(function(){
    const table = document.querySelector('[data-vendor-table]');
    const searchInput = document.querySelector('[data-vendor-search]');
    const filterGroup = document.querySelector('[data-vendor-filter]');
    const rows = table ? Array.from(table.querySelectorAll('tbody tr')) : [];

    const applyFilters = () => {
        if (!table) { return; }
        const query = (searchInput?.value || '').trim().toLowerCase();
        const activeBtn = filterGroup?.querySelector('.active');
        const status = activeBtn ? activeBtn.getAttribute('data-status') : 'all';
        rows.forEach(row => {
            const haystack = row.getAttribute('data-search') || '';
            const rowStatus = row.getAttribute('data-status');
            const matchesQuery = !query || haystack.includes(query);
            const matchesStatus = status === 'all' || rowStatus === status;
            row.classList.toggle('uif-hidden', !(matchesQuery && matchesStatus));
        });
    };

    searchInput?.addEventListener('input', applyFilters);
    filterGroup?.addEventListener('click', (event) => {
        const target = event.target.closest('[data-status]');
        if (!target) { return; }
        event.preventDefault();
        filterGroup.querySelectorAll('[data-status]').forEach(btn => btn.classList.remove('active'));
        target.classList.add('active');
        applyFilters();
    });

    applyFilters();

})();
</script>
