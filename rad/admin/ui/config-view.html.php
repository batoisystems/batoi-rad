<?php
$origin = $this->runData['data']['config_origin'] ?? 'A';
$configParams = $this->runData['data']['configParams'] ?? [];
$stats = $this->runData['data']['configStats'] ?? ['total' => 0, 'active' => 0, 'archived' => 0, 'inactive' => 0];
$radAdminUrl = $this->runData['route']['rad_admin_url'];
$historyBase = $radAdminUrl . '/config/history';
$navLinks = [
    'A' => [
        'label' => 'Application Parameters',
        'url' => $radAdminUrl . '/config/view'
    ],
    'S' => [
        'label' => 'System Parameters',
        'url' => $radAdminUrl . '/config/view/S'
    ],
    'D' => [
        'label' => 'Directory Parameters',
        'url' => $radAdminUrl . '/config/view/D'
    ]
];
$canManageSystem = (new \Core\Sys\PrivilegeService($this->runData['config'], $this->runData['entity']))->role() === 'system_admin';
if (!$canManageSystem) {
    $navLinks = array_intersect_key($navLinks, ['A' => true]);
}
$meta = [
    'A' => [
        'title' => 'Application Parameters',
        'subtitle' => 'Manage application settings and feature flags. Store credentials in deployment configuration.',
        'badge' => 'Application',
        'cta' => 'Add Application Parameter'
    ],
    'S' => [
        'title' => 'System Parameters',
        'subtitle' => 'Core runtime controls. Update with care so global behavior stays predictable.',
        'badge' => 'System',
        'cta' => null
    ],
    'D' => [
        'title' => 'Directory Parameters',
        'subtitle' => 'Resolved server paths that help templates locate uploads, sessions, and other directories.',
        'badge' => 'Directory',
        'cta' => null
    ]
];
$activeMeta = $meta[$origin] ?? $meta['A'];
$canAdd = ($origin === 'A');
$paramBucket = $origin === 'A' ? 'app' : ($origin === 'S' ? 'sys' : 'dir');
$statusMap = [
    '0' => ['label' => 'Inactive', 'class' => 'secondary'],
    '1' => ['label' => 'Active', 'class' => 'success'],
    '2' => ['label' => 'Archived', 'class' => 'warning'],
    '3' => ['label' => 'Suspended', 'class' => 'danger']
];
?>
<div class="uif-card rad-border-0 uif-shadow-sm uif-mb-4 config-hero">
    <div class="uif-card-body uif-p-4">
        <div class="uif-flex uif-flex-col rad-flex-md-row uif-items-start rad-align-items-md-center uif-justify-between uif-gap-3">
            <div>
                <div class="rad-text-uppercase uif-text-muted uif-text-sm rad-fw-semibold uif-mb-1"><?php echo htmlspecialchars($activeMeta['badge']); ?></div>
                <h2 class="rad-h4 uif-mb-2"><?php echo htmlspecialchars($activeMeta['title']); ?></h2>
                <p class="rad-mb-0 uif-text-muted"><?php echo htmlspecialchars($activeMeta['subtitle']); ?></p>
            </div>
            <div class="uif-flex uif-flex-wrap uif-gap-2">
                <?php if ($canAdd) { ?>
                    <a href="<?php echo $radAdminUrl; ?>/config/add" class="uif-btn rad-btn-primary"><span class="rad-me-1" data-uif-icon="plus-circle" aria-hidden="true"></span><?php echo htmlspecialchars($activeMeta['cta']); ?></a>
                <?php } ?>
            </div>
        </div>
    </div>
</div>
<div class="uif-flex uif-flex-wrap uif-gap-2 uif-mb-4">
    <?php foreach ($navLinks as $code => $link) { ?>
        <a class="uif-btn uif-btn-sm <?php echo $origin === $code ? 'rad-btn-primary' : 'uif-btn-outline-neutral'; ?>" href="<?php echo $link['url']; ?>"><?php echo htmlspecialchars($link['label']); ?></a>
    <?php } ?>
</div>
<div class="uif-form-grid-12 rad-grid rad-g-3 uif-mb-4">
    <div class="uif-col-12 rad-col-md-3">
        <div class="uif-card rad-border-0 uif-shadow-sm rad-h-full">
            <div class="uif-card-body">
                <div class="uif-text-muted rad-text-uppercase uif-text-sm">Total</div>
                <div class="rad-fs-3 rad-fw-bold"><?php echo (int)($stats['total'] ?? 0); ?></div>
                <p class="rad-mb-0 uif-text-muted uif-text-sm">Parameters in this group</p>
            </div>
        </div>
    </div>
    <div class="uif-col-12 rad-col-md-3">
        <div class="uif-card rad-border-0 uif-shadow-sm rad-h-full">
            <div class="uif-card-body">
                <div class="uif-text-muted rad-text-uppercase uif-text-sm">Active</div>
                <div class="rad-fs-3 rad-fw-bold"><?php echo (int)($stats['active'] ?? 0); ?></div>
                <p class="rad-mb-0 uif-text-muted uif-text-sm">Available to the runtime</p>
            </div>
        </div>
    </div>
    <?php if ($origin !== 'D') { ?>
        <div class="uif-col-12 rad-col-md-3">
            <div class="uif-card rad-border-0 uif-shadow-sm rad-h-full">
                <div class="uif-card-body">
                    <div class="uif-text-muted rad-text-uppercase uif-text-sm">Archived</div>
                    <div class="rad-fs-3 rad-fw-bold"><?php echo (int)($stats['archived'] ?? 0); ?></div>
                    <p class="rad-mb-0 uif-text-muted uif-text-sm">Hidden but preserved</p>
                </div>
            </div>
        </div>
        <div class="uif-col-12 rad-col-md-3">
            <div class="uif-card rad-border-0 uif-shadow-sm rad-h-full">
                <div class="uif-card-body">
                    <div class="uif-text-muted rad-text-uppercase uif-text-sm">Updated</div>
                    <div class="rad-fs-6 rad-fw-bold"><?php echo htmlspecialchars($stats['last_updated'] ?? 'Not available'); ?></div>
                    <p class="rad-mb-0 uif-text-muted uif-text-sm">Most recent change</p>
                </div>
            </div>
        </div>
    <?php } else { ?>
        <div class="uif-col-12 rad-col-md-6">
            <div class="uif-card rad-border-0 uif-shadow-sm rad-h-full">
                <div class="uif-card-body">
                    <div class="uif-text-muted rad-text-uppercase uif-text-sm">Tracked Paths</div>
                    <div class="rad-fs-3 rad-fw-bold"><?php echo (int)($stats['total'] ?? 0); ?></div>
                    <p class="rad-mb-0 uif-text-muted uif-text-sm">Server directories referenced by RAD</p>
                </div>
            </div>
        </div>
    <?php } ?>
</div>
<div class="uif-card rad-border-0 uif-shadow-sm">
    <div class="uif-card-body">
        <div class="uif-flex uif-flex-col rad-flex-lg-row rad-align-items-lg-center uif-gap-3 uif-mb-3">
            <?php if ($origin !== 'D') { ?>
                <div class="rad-btn-group" role="group" aria-label="Status filters" data-config-status-filter>
                    <button type="button" class="uif-btn uif-btn-outline-neutral uif-btn-sm active" data-status-filter="all">All</button>
                    <button type="button" class="uif-btn uif-btn-outline-neutral uif-btn-sm" data-status-filter="1">Active</button>
                    <button type="button" class="uif-btn uif-btn-outline-neutral uif-btn-sm" data-status-filter="0">Inactive</button>
                    <button type="button" class="uif-btn uif-btn-outline-neutral uif-btn-sm" data-status-filter="2">Archived</button>
                </div>
            <?php } ?>
            <div class="rad-ms-lg-auto uif-w-full w-lg-auto">
                <div class="uif-input-group rad-input-group-sm">
                    <span class="uif-input-group-addon"><span data-uif-icon="search" aria-hidden="true"></span></span>
                    <input type="search" class="uif-input" placeholder="Search parameters" aria-label="Search parameters" data-config-search>
                </div>
            </div>
        </div>
        <?php if (count($configParams) > 0) { ?>
            <div class="uif-table-scroll">
                <table class="uif-table rad-align-middle rad-mb-0 config-table" data-config-table>
                    <thead class="uif-text-muted uif-text-sm rad-text-uppercase">
                        <tr>
                            <th class="rad-text-nowrap">Parameter</th>
                            <th>Value</th>
                            <th class="rad-text-nowrap"><?php echo $origin === 'D' ? 'Directory' : 'Status'; ?></th>
                            <th><?php echo $origin === 'D' ? 'Description' : 'Details'; ?></th>
                            <?php if ($origin !== 'D') { ?><th class="uif-text-right">Actions</th><?php } ?>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($configParams as $configParam) {
                            $handle = $configParam['s_config_handle'] ?? '';
                            $value = $configParam['s_config_value'] ?? '';
                            $description = $configParam['s_description'] ?? '';
                            $status = (string)($configParam['livestatus'] ?? '1');
                            $statusLabel = $statusMap[$status]['label'] ?? 'Unknown';
                            $statusClass = $statusMap[$status]['class'] ?? 'secondary';
                            $updatedStamp = $configParam['updatestamp'] ?? $configParam['createstamp'] ?? '';
                            $updatedHuman = $updatedStamp ? (new \DateTime($updatedStamp))->format('M d, Y H:i') : 'Not available';
                            $searchTokens = strtolower($handle . ' ' . $value . ' ' . $description);
                            $copyReference = sprintf('$this->runData[\'config\'][\'%s\'][\'%s\']', $paramBucket, $handle);
                        ?>
                        <tr data-status="<?php echo htmlspecialchars($status); ?>" data-search="<?php echo htmlspecialchars($searchTokens, ENT_QUOTES); ?>">
                            <td>
                                <div class="rad-fw-semibold rad-text-nowrap"><?php echo htmlspecialchars($handle); ?></div>
                                <?php if ($origin !== 'D') { ?>
                                    <div class="uif-text-muted uif-text-sm">UID: <?php echo htmlspecialchars($configParam['uid'] ?? '—'); ?></div>
                                <?php } ?>
                            </td>
                            <td class="text-monospace uif-text-sm">
                                <span class="rad-d-inline-block rad-text-truncate" style="max-width: 320px;" title="<?php echo htmlspecialchars($value); ?>"><?php echo htmlspecialchars($value); ?></span>
                            </td>
                            <td>
                                <?php if ($origin === 'D') { ?>
                                    <span class="uif-badge rad-bg-info rad-text-dark">Path</span>
                                <?php } else { ?>
                                    <span class="uif-badge rad-bg-<?php echo $statusClass; ?>"><?php echo htmlspecialchars($statusLabel); ?></span>
                                <?php } ?>
                            </td>
                            <td class="uif-text-sm">
                                <?php if ($origin === 'D') { ?>
                                    <?php echo htmlspecialchars($description); ?>
                                <?php } else { ?>
                                    <div class="uif-text-muted">Last updated <?php echo htmlspecialchars($updatedHuman); ?></div>
                                    <?php if (!empty($description)) { ?><div class="uif-text-muted">Notes: <?php echo htmlspecialchars($description); ?></div><?php } ?>
                                <?php } ?>
                            </td>
                            <?php if ($origin !== 'D') { ?>
                                <td class="uif-text-right">
                                    <div class="rad-btn-group rad-btn-group-sm" role="group">
                                        <button type="button" class="uif-btn uif-btn-outline-neutral" title="Copy reference" data-copy="<?php echo htmlspecialchars($copyReference, ENT_QUOTES); ?>">
                                            <span data-uif-icon="clipboard" aria-hidden="true"></span>
                                        </button>
                                        <?php if (empty($configParam['secret'])) { ?>
                                        <a href="<?php echo $radAdminUrl; ?>/config/edit/<?php echo $configParam['uid']; ?>" class="uif-btn uif-btn-outline-primary" title="Edit parameter">
                                            <span data-uif-icon="edit" aria-hidden="true"></span>
                                        </a>
                                        <button type="button" class="uif-btn uif-btn-outline-neutral" title="View history" data-history-trigger data-history-url="<?php echo $historyBase . '/' . $configParam['uid']; ?>">
                                            <span data-uif-icon="history" aria-hidden="true"></span>
                                        </button>
                                        <?php if ($origin === 'A' && $canManageSystem) { ?>
                                            <?php if ($status === '2') { ?>
                                                <a href="<?php echo $radAdminUrl; ?>/config/activate/<?php echo $configParam['uid']; ?>" class="uif-btn uif-btn-outline-success" title="Activate">
                                                    <span data-uif-icon="rotate-counter-clockwise" aria-hidden="true"></span>
                                                </a>
                                            <?php } else { ?>
                                                <a href="<?php echo $radAdminUrl; ?>/config/archive/<?php echo $configParam['uid']; ?>" class="uif-btn uif-btn-outline-danger" title="Archive">
                                                    <span data-uif-icon="archive" aria-hidden="true"></span>
                                                </a>
                                            <?php } ?>
                                        <?php } ?>
                                        <?php } ?>
                                    </div>
                                </td>
                            <?php } ?>
                        </tr>
                        <?php } ?>
                    </tbody>
                </table>
            </div>
        <?php } ?>
        <?php $emptyClass = count($configParams) === 0 ? '' : 'd-none'; ?>
        <div class="uif-text-center rad-py-5 <?php echo $emptyClass; ?>" data-empty-state>
            <img src="<?php echo $this->runData['route']['rad_assets_url']; ?>/img/no-ms.svg" alt="No parameters" height="140" class="uif-mb-3">
            <h2 class="rad-h5 uif-mb-2">No parameters to display</h2>
            <p class="uif-text-muted uif-mb-3">Use the search and filters to narrow down results, or add a new parameter.</p>
            <?php if ($canAdd) { ?><a href="<?php echo $radAdminUrl; ?>/config/add" class="uif-btn rad-btn-primary"><span class="rad-me-1" data-uif-icon="plus-circle" aria-hidden="true"></span><?php echo htmlspecialchars($activeMeta['cta']); ?></a><?php } ?>
        </div>
    </div>
</div>
<dialog class="rad-dialog" id="configHistoryModal" data-history-base="<?php echo $historyBase; ?>" aria-labelledby="configHistoryModalTitle">
    <div class="rad-dialog-panel rad-dialog-lg rad-dialog-scroll">
        <div class="rad-dialog-content">
            <div class="rad-dialog-header">
                <h5 class="rad-dialog-title" id="configHistoryModalTitle">Parameter History</h5>
                <button type="button" class="rad-close" data-rad-close aria-label="Close"><span data-uif-icon="close" aria-hidden="true"></span></button>
            </div>
            <div class="uif-modal-body">
                <div class="uif-text-center uif-text-muted rad-py-5" data-history-placeholder>Pick a parameter to load history.</div>
                <div class="uif-hidden" data-history-content>
                    <div class="rad-list-group" data-history-list></div>
                </div>
            </div>
        </div>
    </div>
</dialog>
<script>
(function(){
    const table = document.querySelector('[data-config-table]');
    const searchInput = document.querySelector('[data-config-search]');
    const statusGroup = document.querySelector('[data-config-status-filter]');
    const emptyState = document.querySelector('[data-empty-state]');

    const applyFilters = () => {
        if (!table) { return; }
        const rows = table.querySelectorAll('tbody tr');
        const query = searchInput ? searchInput.value.trim().toLowerCase() : '';
        const statusBtn = statusGroup ? statusGroup.querySelector('.active') : null;
        const status = statusBtn ? statusBtn.getAttribute('data-status-filter') : 'all';
        let visible = 0;
        rows.forEach(row => {
            const haystack = row.getAttribute('data-search') || '';
            const rowStatus = row.getAttribute('data-status');
            const matchesQuery = !query || haystack.includes(query);
            const matchesStatus = status === 'all' || rowStatus === status;
            const shouldShow = matchesQuery && matchesStatus;
            row.classList.toggle('uif-hidden', !shouldShow);
            if (shouldShow) { visible++; }
        });
        if (emptyState) {
            emptyState.classList.toggle('uif-hidden', visible > 0);
        }
    };

    if (searchInput) {
        searchInput.addEventListener('input', applyFilters);
    }
    if (statusGroup) {
        statusGroup.addEventListener('click', (event) => {
            const target = event.target.closest('[data-status-filter]');
            if (!target) { return; }
            event.preventDefault();
            statusGroup.querySelectorAll('[data-status-filter]').forEach(btn => btn.classList.remove('active'));
            target.classList.add('active');
            applyFilters();
        });
    }

    const copyButtons = document.querySelectorAll('[data-copy]');
    copyButtons.forEach(btn => {
        btn.addEventListener('click', async () => {
            const value = btn.getAttribute('data-copy');
            if (!value) { return; }
            try {
                await navigator.clipboard.writeText(value);
                btn.classList.add('uif-text-success');
                setTimeout(() => btn.classList.remove('uif-text-success'), 1200);
            } catch (error) {
                alert('Unable to copy to clipboard.');
            }
        });
    });

    const historyModalEl = document.getElementById('configHistoryModal');
    const historyModal = historyModalEl && window.RadAdminUI ? window.RadAdminUI.getModal(historyModalEl) : null;
    const historyList = historyModalEl ? historyModalEl.querySelector('[data-history-list]') : null;
    const historyPlaceholder = historyModalEl ? historyModalEl.querySelector('[data-history-placeholder]') : null;
    const historyContent = historyModalEl ? historyModalEl.querySelector('[data-history-content]') : null;

    const renderHistory = (entries) => {
        if (!historyList || !historyPlaceholder || !historyContent) { return; }
        historyList.innerHTML = '';
        if (!entries || entries.length === 0) {
            historyPlaceholder.textContent = 'No history captured yet for this parameter.';
            historyPlaceholder.classList.remove('uif-hidden');
            historyContent.classList.add('uif-hidden');
            return;
        }
        historyPlaceholder.classList.add('uif-hidden');
        historyContent.classList.remove('uif-hidden');
        entries.forEach(entry => {
            const item = document.createElement('div');
            item.className = 'rad-list-group-item';
            const meta = document.createElement('div');
            meta.className = 'uif-text-sm rad-fw-semibold uif-mb-1';
            meta.textContent = `${entry.s_modified_human || entry.s_modified_timestamp || ''} · ${entry.modifier_label || 'System'}`;
            const snapshot = document.createElement('pre');
            snapshot.className = 'uif-bg-muted uif-rounded uif-p-3 uif-text-sm rad-text-break';
            snapshot.textContent = entry.snapshot || 'No snapshot body available.';
            item.appendChild(meta);
            item.appendChild(snapshot);
            historyList.appendChild(item);
        });
    };

    document.querySelectorAll('[data-history-trigger]').forEach(button => {
        button.addEventListener('click', async () => {
            const url = button.getAttribute('data-history-url');
            if (!url || !historyModal) { return; }
            historyPlaceholder.textContent = 'Loading history…';
            historyPlaceholder.classList.remove('uif-hidden');
            historyContent.classList.add('uif-hidden');
            historyModal.show();
            try {
                const response = await fetch(url, { headers: { 'Accept': 'application/json' } });
                if (!response.ok) {
                    throw new Error('Unable to fetch history');
                }
                const payload = await response.json();
                renderHistory(payload.entries || []);
            } catch (error) {
                historyPlaceholder.textContent = 'Unable to load history. Please try again.';
                historyContent.classList.add('uif-hidden');
            }
        });
    });

    applyFilters();
})();
</script>
