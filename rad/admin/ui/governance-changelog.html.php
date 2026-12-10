<?php
$radAdminUrl = $this->runData['route']['rad_admin_url'] ?? '';
$entries = $this->runData['data']['changelog'] ?? [];
$tables = $this->runData['data']['tables'] ?? [];
$actors = $this->runData['data']['actors'] ?? [];
$filters = $this->runData['data']['filters'] ?? [];
$pagination = $this->runData['data']['pagination'] ?? ['page' => 1, 'per_page' => 25, 'total' => count($entries), 'total_pages' => 1];
$timezone = $this->runData['entity']['timezone'] ?? ($this->runData['config']['sys']['timezone_default'] ?? 'UTC');
$now = new DateTimeImmutable('now', new DateTimeZone($timezone));

function changelogQuery(array $filters, int $page, int $perPage): string {
    $params = [
        'table' => $filters['table'] ?? '',
        'actor' => $filters['actor'] ?? '',
        'date_from' => $filters['date_from'] ?? '',
        'date_to' => $filters['date_to'] ?? '',
        'search' => $filters['search'] ?? '',
        'change_type' => $filters['change_type'] ?? '',
        'code_source' => $filters['code_source'] ?? '',
        'code_only' => !empty($filters['code_only']) ? '1' : '',
        'page' => $page,
        'per_page' => $perPage,
    ];
    return http_build_query(array_filter($params, fn($v) => $v !== '' && $v !== null));
}
?>

<div class="uif-flex uif-justify-between uif-items-center uif-flex-wrap uif-gap-2 uif-mb-3">
    <div>
        <h2 class="rad-h4 rad-mb-0">Changelog</h2>
        <p class="uif-text-muted rad-mb-0">Recent changes captured via version history, including code-related objects.</p>
    </div>
    <div class="uif-flex uif-items-center uif-gap-2">
        <a class="uif-btn uif-btn-outline-primary uif-btn-sm" href="<?php echo $radAdminUrl; ?>/governance/insights">
            <span data-uif-icon="trend-up" aria-hidden="true"></span> Code Insights
        </a>
        <?php if (!empty(array_filter($filters))) { ?>
            <a href="<?php echo $radAdminUrl; ?>/governance/changelog" class="uif-btn uif-btn-outline-neutral uif-btn-sm">
                <span data-uif-icon="rotate-counter-clockwise" aria-hidden="true"></span> Reset
            </a>
        <?php } ?>
    </div>
</div>

<div class="uif-form-grid-12 rad-grid rad-g-3 uif-mb-3">
    <div class="rad-col-md-4">
        <div class="uif-card uif-shadow-sm rad-h-full">
            <div class="uif-card-body">
                <div class="uif-text-muted uif-text-sm">Total entries</div>
                <div class="rad-h4 rad-mb-0"><?php echo (int)($pagination['total'] ?? 0); ?></div>
            </div>
        </div>
    </div>
    <div class="rad-col-md-4">
        <div class="uif-card uif-shadow-sm rad-h-full">
            <div class="uif-card-body">
                <div class="uif-text-muted uif-text-sm">Tables tracked</div>
                <div class="rad-h4 rad-mb-0"><?php echo count($tables); ?></div>
            </div>
        </div>
    </div>
    <div class="rad-col-md-4">
        <div class="uif-card uif-shadow-sm rad-h-full">
            <div class="uif-card-body">
                <div class="uif-text-muted uif-text-sm">Actors</div>
                <div class="rad-h4 rad-mb-0"><?php echo count(array_filter($actors)); ?></div>
            </div>
        </div>
    </div>
</div>

<div class="uif-card uif-mb-3">
    <div class="uif-card-body">
        <form class="uif-form-grid-12 rad-grid rad-g-2 uif-items-end" method="get">
            <div class="uif-col-12">
                <div class="rad-btn-group rad-btn-group-sm uif-mb-2" role="group" aria-label="Quick ranges">
                    <a class="uif-btn uif-btn-outline-neutral" href="<?php echo $radAdminUrl; ?>/governance/changelog?<?php echo changelogQuery(array_merge($filters, ['date_from' => $now->modify('-7 days')->format('Y-m-d'), 'date_to' => $now->format('Y-m-d')]), 1, (int)$pagination['per_page']); ?>">Last 7 days</a>
                    <a class="uif-btn uif-btn-outline-neutral" href="<?php echo $radAdminUrl; ?>/governance/changelog?<?php echo changelogQuery(array_merge($filters, ['date_from' => $now->modify('-30 days')->format('Y-m-d'), 'date_to' => $now->format('Y-m-d')]), 1, (int)$pagination['per_page']); ?>">Last 30 days</a>
                    <a class="uif-btn uif-btn-outline-neutral" href="<?php echo $radAdminUrl; ?>/governance/changelog?<?php echo changelogQuery(array_merge($filters, ['date_from' => $now->modify('-90 days')->format('Y-m-d'), 'date_to' => $now->format('Y-m-d')]), 1, (int)$pagination['per_page']); ?>">Last 90 days</a>
                </div>
            </div>
            <div class="rad-col-md-3">
                <label for="governance-changelog-table" class="uif-label">Table</label>
                <select id="governance-changelog-table" name="table" class="uif-input rad-form-select-sm">
                    <option value="">All</option>
                    <?php foreach ($tables as $tbl): ?>
                        <option value="<?php echo htmlspecialchars($tbl); ?>" <?php echo ($filters['table'] ?? '') === $tbl ? 'selected' : ''; ?>>
                            <?php echo htmlspecialchars($tbl); ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="rad-col-md-3">
                <label for="governance-changelog-actor" class="uif-label">Actor</label>
                <select id="governance-changelog-actor" name="actor" class="uif-input rad-form-select-sm">
                    <option value="">All</option>
                    <?php foreach ($actors as $actor): ?>
                        <?php if (!$actor) continue; ?>
                        <option value="<?php echo (int)$actor; ?>" <?php echo ((string)($filters['actor'] ?? '') === (string)$actor) ? 'selected' : ''; ?>>
                            <?php echo (int)$actor; ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="rad-col-md-2">
                <label for="governance-changelog-date_from" class="uif-label">From</label>
                <input id="governance-changelog-date_from" type="date" name="date_from" class="uif-input rad-form-control-sm" value="<?php echo htmlspecialchars($filters['date_from'] ?? ''); ?>">
            </div>
            <div class="rad-col-md-2">
                <label for="governance-changelog-date_to" class="uif-label">To</label>
                <input id="governance-changelog-date_to" type="date" name="date_to" class="uif-input rad-form-control-sm" value="<?php echo htmlspecialchars($filters['date_to'] ?? ''); ?>">
            </div>
            <div class="rad-col-md-2">
                <label for="governance-changelog-change_type" class="uif-label">Type</label>
                <select id="governance-changelog-change_type" name="change_type" class="uif-input rad-form-select-sm">
                    <option value="">All</option>
                    <option value="db" <?php echo ($filters['change_type'] ?? '') === 'db' ? 'selected' : ''; ?>>DB changes (s_*)</option>
                    <option value="code" <?php echo ($filters['change_type'] ?? '') === 'code' ? 'selected' : ''; ?>>Code changes</option>
                    <option value="fs" <?php echo ($filters['change_type'] ?? '') === 'fs' ? 'selected' : ''; ?>>Filesystem only</option>
                </select>
            </div>
            <div class="rad-col-md-2">
                <label for="governance-changelog-code_source" class="uif-label">Source</label>
                <select id="governance-changelog-code_source" name="code_source" class="uif-input rad-form-select-sm">
                    <option value="">All</option>
                    <option value="ms" <?php echo ($filters['code_source'] ?? '') === 'ms' ? 'selected' : ''; ?>>Microservicelets</option>
                    <option value="theme" <?php echo ($filters['code_source'] ?? '') === 'theme' ? 'selected' : ''; ?>>Themes</option>
                    <option value="vendor" <?php echo ($filters['code_source'] ?? '') === 'vendor' ? 'selected' : ''; ?>>Vendor</option>
                </select>
            </div>
            <div class="rad-col-md-2">
                <label for="governance-changelog-search" class="uif-label">Search</label>
                <input id="governance-changelog-search" type="text" name="search" class="uif-input rad-form-control-sm" placeholder="table/id" value="<?php echo htmlspecialchars($filters['search'] ?? ''); ?>">
            </div>
            <div class="rad-col-md-2">
                <button type="submit" class="uif-btn rad-btn-primary uif-btn-sm uif-w-full uif-mt-4"><span class="rad-me-1" data-uif-icon="filter" aria-hidden="true"></span>Filter</button>
            </div>
            <div class="rad-col-md-2">
                <label for="governance-changelog-per_page" class="uif-label">Per page</label>
                <select id="governance-changelog-per_page" name="per_page" class="uif-input rad-form-select-sm">
                    <?php foreach ([10, 25, 50, 100, 200] as $size) { ?>
                        <option value="<?php echo $size; ?>" <?php echo (int)$pagination['per_page'] === $size ? 'selected' : ''; ?>><?php echo $size; ?></option>
                    <?php } ?>
                </select>
            </div>
        </form>
    </div>
    <div class="rad-card-footer uif-bg-elevated">
        <div class="uif-text-muted uif-text-sm">Showing up to <?php echo (int)$pagination['per_page']; ?> changes per page.</div>
    </div>
</div>

<div class="uif-card">
    <div class="uif-card-body">
        <?php if (empty($entries)): ?>
            <p class="uif-text-muted rad-mb-0">No changes found for the selected filters.</p>
        <?php else: ?>
            <div class="uif-table-scroll">
                <table class="uif-table rad-table-sm rad-align-middle">
                    <thead>
                        <tr>
                            <th>When</th>
                            <th>Actor</th>
                            <th>Target</th>
                            <th>Record / File</th>
                            <th>Version</th>
                            <th class="uif-text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($entries as $row): ?>
                        <tr>
                            <td class="uif-text-muted uif-text-sm"><?php echo htmlspecialchars($row['s_modified_timestamp'] ?? ''); ?></td>
                            <td><?php echo htmlspecialchars($row['actor_name'] ?? $row['s_modified_by'] ?? '—'); ?></td>
                            <td>
                                <?php if (!empty($row['is_fs'])): ?>
                                    <div class="rad-fw-semibold"><?php echo htmlspecialchars($row['fs_source'] ?? 'filesystem'); ?></div>
                                    <div class="uif-text-muted uif-text-sm"><?php echo htmlspecialchars($row['s_db_table']); ?></div>
                                <?php else: ?>
                                    <?php echo htmlspecialchars($row['s_db_table']); ?>
                                    <?php if (!empty($row['is_code'])): ?>
                                        <span class="uif-badge rad-bg-info-subtle uif-text-info rad-ms-1">Code</span>
                                    <?php endif; ?>
                                <?php endif; ?>
                            </td>
                            <td>
                                <?php if (!empty($row['is_fs'])): ?>
                                    <div class="text-monospace uif-text-sm"><?php echo htmlspecialchars($row['fs_path'] ?? ''); ?></div>
                                    <div class="uif-text-muted uif-text-sm">SHA1: <?php echo htmlspecialchars($row['fs_hash'] ?? ''); ?></div>
                                <?php else: ?>
                                    <div>ID: <?php echo htmlspecialchars($row['s_data_record_id']); ?></div>
                                    <div class="uif-text-muted uif-text-sm">UID: <?php echo htmlspecialchars($row['s_record_uid'] ?? ''); ?></div>
                                <?php endif; ?>
                            </td>
                            <td><span class="uif-badge uif-bg-surface rad-text-dark"><?php echo htmlspecialchars($row['s_version_number'] ?? ''); ?></span></td>
                            <td class="uif-text-right">
                                <div class="rad-btn-group rad-btn-group-sm">
                                    <button type="button" class="uif-btn uif-btn-outline-neutral" data-changelog-action="snapshot" data-id="<?php echo (int)$row['id']; ?>">
                                        <span data-uif-icon="file-text" aria-hidden="true"></span> Snapshot
                                    </button>
                                    <button type="button" class="uif-btn uif-btn-outline-primary" data-changelog-action="diff" data-id="<?php echo (int)$row['id']; ?>">
                                        <span data-uif-icon="code-block" aria-hidden="true"></span> Diff
                                    </button>
                                </div>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
            <div class="uif-flex uif-justify-between uif-items-center uif-flex-wrap uif-gap-2 uif-mt-2">
                <div class="uif-text-muted uif-text-sm">
                    Showing page <?php echo (int)$pagination['page']; ?> of <?php echo (int)$pagination['total_pages']; ?> (<?php echo (int)$pagination['total']; ?> entries)
                </div>
                <nav aria-label="Changelog pagination">
                    <ul class="uif-pagination rad-pagination-sm rad-mb-0">
                        <?php $prevPage = max(1, (int)$pagination['page'] - 1); ?>
                        <?php $nextPage = min((int)$pagination['total_pages'], (int)$pagination['page'] + 1); ?>
                        <li class="rad-page-item <?php echo $pagination['page'] <= 1 ? 'disabled' : ''; ?>">
                            <a class="rad-page-link" href="?<?php echo changelogQuery($filters, $prevPage, (int)$pagination['per_page']); ?>" aria-label="Previous">Prev</a>
                        </li>
                        <li class="rad-page-item active"><span class="rad-page-link"><?php echo (int)$pagination['page']; ?></span></li>
                        <li class="rad-page-item <?php echo $pagination['page'] >= $pagination['total_pages'] ? 'disabled' : ''; ?>">
                            <a class="rad-page-link" href="?<?php echo changelogQuery($filters, $nextPage, (int)$pagination['per_page']); ?>" aria-label="Next">Next</a>
                        </li>
                    </ul>
                </nav>
            </div>
        <?php endif; ?>
    </div>
</div>

<!-- Right sidebar panel -->
<div id="changelogPanel" class="changelog-panel">
    <div class="changelog-panel__header uif-flex uif-justify-between uif-items-center">
        <div>
            <div class="uif-text-sm uif-text-muted" id="changelogPanelType">Snapshot</div>
            <div class="rad-fw-semibold" id="changelogPanelTitle">Loading...</div>
            <div class="uif-text-muted uif-text-sm" id="changelogPanelFormat"></div>
        </div>
        <div class="uif-flex uif-items-center uif-gap-2">
            <button type="button" class="uif-btn uif-btn-sm uif-btn-outline-neutral uif-hidden" id="changelogPanelDownload">
                <span data-uif-icon="download" aria-hidden="true"></span> Raw
            </button>
            <button type="button" class="uif-btn uif-btn-sm uif-btn-outline-neutral" id="changelogPanelClose"><span data-uif-icon="close" aria-hidden="true"></span></button>
        </div>
    </div>
    <div class="changelog-panel__body">
        <div id="changelogPanelStatus" class="uif-text-center uif-text-muted uif-text-sm uif-py-3 uif-hidden">Loading...</div>
        <div id="changelogPanelContent" class="changelog-panel__content"></div>
    </div>
</div>

<style>
.changelog-panel {
    position: fixed;
    top: 0;
    right: -480px;
    width: 480px;
    height: 100vh;
    background: #fff;
    box-shadow: -2px 0 12px rgba(0,0,0,0.15);
    z-index: 1200;
    transition: right 0.3s ease;
    display: flex;
    flex-direction: column;
}
.changelog-panel.open {
    right: 0;
}
.changelog-panel__header {
    padding: 1rem;
    border-bottom: 1px solid #e9ecef;
    background: #f8f9fa;
}
.changelog-panel__body {
    padding: 1rem;
    overflow-y: auto;
    flex: 1;
}
.changelog-panel__content table {
    width: 100%;
}
.changelog-panel__content .diff-grid {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 1rem;
}
.changelog-panel__content .diff-grid .uif-card {
    border: 1px solid #dee2e6;
    border-radius: .5rem;
}
.changelog-panel__content .diff-grid .rad-card-header {
    background: #f8f9fa;
    border-bottom: 1px solid #dee2e6;
    padding: .5rem .75rem;
}
.changelog-panel__content dl {
    margin-bottom: 0;
}
.changelog-panel__content dt {
    font-weight: 600;
    font-size: .9rem;
}
.changelog-panel__content dd {
    margin-bottom: .75rem;
    font-size: .9rem;
}
.changelog-panel__content pre {
    white-space: pre-wrap;
    word-break: break-word;
    background: #f8f9fa;
    border: 1px solid #e9ecef;
    padding: .75rem;
    border-radius: .5rem;
}
@media (max-width: 992px) {
    .changelog-panel {
        width: 100%;
    }
}
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const panel = document.getElementById('changelogPanel');
    const panelClose = document.getElementById('changelogPanelClose');
    const panelType = document.getElementById('changelogPanelType');
    const panelTitle = document.getElementById('changelogPanelTitle');
    const panelStatus = document.getElementById('changelogPanelStatus');
    const panelContent = document.getElementById('changelogPanelContent');
    const panelFormat = document.getElementById('changelogPanelFormat');
    const panelDownload = document.getElementById('changelogPanelDownload');

    const fieldLabels = {
        's_ms': {
            's_name': 'Name',
            's_type': 'Type',
            's_scope': 'Scope',
            's_scope': 'Scope',
            's_tpl_name': 'Template',
            'uid': 'UID',
            'id': 'ID'
        },
        's_msroute': {
            's_name': 'Name',
            's_entity_scope': 'Entity Scope',
            's_degree': 'Degree',
            'uid': 'UID',
            'id': 'ID'
        },
        's_mscontroller': {
            's_name': 'Name',
            's_type': 'Type',
            'uid': 'UID',
            'id': 'ID'
        },
        's_role': {
            's_role_name': 'Name',
            's_scope': 'Scope',
            's_default_route_id': 'Default Route ID',
            'id': 'ID',
            'uid': 'UID'
        },
        's_space': {
            's_name': 'Name',
            's_description': 'Description',
            'uid': 'UID',
            'id': 'ID'
        },
        's_permission_binding': {
            's_object_type': 'Object Type',
            's_object_id': 'Object ID',
            's_role_id': 'Role ID',
            'id': 'ID'
        },
        's_nav': {
            's_name': 'Name',
            's_href': 'Href',
            's_location': 'Location',
            'id': 'ID'
        },
        's_navset': {
            's_name': 'Name',
            's_slug': 'Slug',
            'id': 'ID'
        },
        's_content': {
            's_title': 'Title',
            's_meta_title': 'Meta Title',
            's_meta_description': 'Meta Description',
            'uid': 'UID',
            'id': 'ID'
        },
        's_entity': {
            's_name': 'Name',
            's_identity': 'Username',
            's_type': 'Type',
            'id': 'ID',
            'uid': 'UID'
        }
    };

    function openPanel(typeLabel, title) {
        panelType.textContent = typeLabel;
        panelTitle.textContent = title;
        panelFormat.textContent = '';
        panelStatus.classList.add('uif-hidden');
        panelContent.innerHTML = '';
        panelDownload.classList.add('uif-hidden');
        panel.classList.add('open');
    }

    function closePanel() {
        panel.classList.remove('open');
    }

    panelClose.addEventListener('click', closePanel);

    document.querySelectorAll('[data-changelog-action]').forEach(btn => {
        btn.addEventListener('click', () => {
            const action = btn.getAttribute('data-changelog-action');
            const id = btn.getAttribute('data-id');
            openPanel(action === 'snapshot' ? 'Snapshot' : 'Diff', 'Loading...');
            panelStatus.textContent = 'Loading...';
            panelStatus.classList.remove('uif-hidden');

            const url = action === 'snapshot'
                ? `<?php echo $radAdminUrl; ?>/governance/snapshot/${id}`
                : `<?php echo $radAdminUrl; ?>/governance/diff/${id}`;
            fetch(url)
                .then(resp => {
                    if (!resp.ok) {
                        return resp.text().then(txt => { throw new Error(txt || resp.statusText); });
                    }
                    return resp.json().catch(() => { throw new Error('Invalid JSON'); });
                })
                .then(data => {
                    panelStatus.classList.add('uif-hidden');
                    renderContent(action, data);
                })
                .catch((err) => {
                    panelStatus.textContent = 'Unable to load data. ' + (err?.message || '');
                    panelStatus.classList.remove('uif-hidden');
                });
        });
    });

    function renderContent(kind, payload) {
        panelContent.innerHTML = '';
        const data = kind === 'snapshot' ? payload.snapshot : payload.diff;
        const format = payload.format || '';
        panelFormat.textContent = format
            ? `Format: ${typeof format === 'string' ? format : JSON.stringify(format)}`
            : '';
        wireDownload(kind, payload);
        const header = document.createElement('div');
        header.className = 'rad-fw-semibold uif-mb-2';
        header.textContent = kind === 'snapshot' ? 'Snapshot' : 'Diff (current vs previous)';
        panelContent.appendChild(header);

        if (!data) {
            panelContent.appendChild(textNode('No data.'));
            return;
        }

        if (kind === 'diff' && data && data.current !== undefined && data.previous !== undefined) {
            renderDiffColumns(data.previous, data.current);
            return;
        }

        if (kind === 'diff' && data.changed) {
            renderDiffBuckets(data);
            return;
        }

        renderSnapshot(data);
    }

    function textNode(str) {
        const p = document.createElement('p');
        p.textContent = str;
        return p;
    }

    function renderSnapshot(data) {
        if (data && typeof data === 'object' && data.encoding === 'base64') {
            const decoded = tryDecode(data);
            panelContent.appendChild(preBlock(decoded));
            return;
        }
        if (typeof data === 'string') {
            // attempt base64 decode then JSON parse
            const maybeDecoded = tryDecode(data);
            if (maybeDecoded) {
                if (typeof maybeDecoded === 'object') {
                    renderObject(maybeDecoded);
                } else {
                    panelContent.appendChild(preBlock(maybeDecoded));
                }
            } else {
                panelContent.appendChild(preBlock(data));
            }
        } else if (typeof data === 'object') {
            renderObject(data);
        } else {
            panelContent.appendChild(preBlock(String(data)));
        }
    }

    function preBlock(content) {
        const pre = document.createElement('pre');
        pre.textContent = typeof content === 'string' ? content : JSON.stringify(content, null, 2);
        return pre;
    }

    function renderObject(obj) {
        const table = inferTable(obj);
        const labels = fieldLabels[table] || {};
        const dl = document.createElement('dl');
        Object.keys(obj).forEach(key => {
            const dt = document.createElement('dt');
            dt.textContent = labels[key] || key;
            const dd = document.createElement('dd');
            const val = obj[key];
            if (typeof val === 'object' && val !== null) {
                dd.appendChild(preBlock(val));
            } else {
                dd.textContent = val === null || val === undefined ? '—' : String(val);
            }
            dl.appendChild(dt);
            dl.appendChild(dd);
        });
        panelContent.appendChild(dl);
    }

    function renderDiffColumns(prev, curr) {
        const grid = document.createElement('div');
        grid.className = 'diff-grid';

        const left = document.createElement('div');
        left.className = 'uif-card';
        left.innerHTML = '<div class="rad-card-header rad-fw-semibold">Previous</div>';
        const leftBody = document.createElement('div');
        leftBody.className = 'uif-card-body';
        leftBody.appendChild(renderDiffSide(prev, 'prev'));
        left.appendChild(leftBody);

        const right = document.createElement('div');
        right.className = 'uif-card';
        right.innerHTML = '<div class="rad-card-header rad-fw-semibold">Current</div>';
        const rightBody = document.createElement('div');
        rightBody.className = 'uif-card-body';
        rightBody.appendChild(renderDiffSide(curr, 'curr'));
        right.appendChild(rightBody);

        grid.appendChild(left);
        grid.appendChild(right);
        panelContent.appendChild(grid);
    }

    function renderDiffBuckets(diff) {
        const container = document.createElement('div');
        ['added','removed','changed'].forEach(section => {
            if (!diff[section] || Object.keys(diff[section]).length === 0) return;
            const card = document.createElement('div');
            card.className = 'uif-card uif-mb-3';
            const header = document.createElement('div');
            header.className = 'rad-card-header rad-fw-semibold text-capitalize';
            header.textContent = section;
            const body = document.createElement('div');
            body.className = 'uif-card-body';
            const ul = document.createElement('ul');
            ul.className = 'rad-mb-0';
            Object.keys(diff[section]).forEach(k => {
                const li = document.createElement('li');
                li.textContent = `${k}: ${JSON.stringify(diff[section][k])}`;
                ul.appendChild(li);
            });
            body.appendChild(ul);
            card.appendChild(header);
            card.appendChild(body);
            container.appendChild(card);
        });
        panelContent.appendChild(container);
    }

    function renderDiffSide(data, side) {
        if (data && typeof data === 'object' && data.encoding === 'base64') {
            return preBlock(tryDecode(data));
        }
        if (typeof data === 'string') {
            const decoded = tryDecode(data);
            if (decoded && typeof decoded === 'object') {
                return renderObjectFragment(decoded);
            }
            return preBlock(decoded || data);
        }
        if (typeof data === 'object') {
            return renderObjectFragment(data);
        }
        return preBlock(String(data));
    }

    function renderObjectFragment(obj) {
        const table = inferTable(obj);
        const labels = fieldLabels[table] || {};
        const dl = document.createElement('dl');
        Object.keys(obj).forEach(key => {
            const dt = document.createElement('dt');
            dt.textContent = labels[key] || key;
            const dd = document.createElement('dd');
            const val = obj[key];
            if (typeof val === 'object' && val !== null) {
                dd.appendChild(preBlock(val));
            } else {
                dd.textContent = val === null || val === undefined ? '—' : String(val);
            }
            dl.appendChild(dt);
            dl.appendChild(dd);
        });
        return dl;
    }

    function tryDecode(val) {
        if (val && typeof val === 'object' && val.encoding === 'base64') {
            val = val.value || '';
        }
        // base64 decode then JSON parse fallback
        try {
            const decoded = atob(val);
            try {
                return JSON.parse(decoded);
            } catch (e) {
                return decoded;
            }
        } catch (e) {
            try {
                return JSON.parse(val);
            } catch (err) {
                return null;
            }
        }
    }

    function wireDownload(kind, payload) {
        panelDownload.classList.add('uif-hidden');
        const raw = payload.raw_base64 || null;
        if (!raw) return;
        panelDownload.classList.remove('uif-hidden');
        panelDownload.onclick = () => {
            let content = '';
            if (kind === 'snapshot') {
                content = raw;
            } else {
                content = JSON.stringify(raw, null, 2);
            }
            const blob = new Blob([content], { type: 'text/plain' });
            const url = URL.createObjectURL(blob);
            const link = document.createElement('a');
            link.href = url;
            link.download = kind === 'snapshot' ? 'snapshot_raw.txt' : 'diff_raw.json';
            document.body.appendChild(link);
            link.click();
            link.remove();
            URL.revokeObjectURL(url);
        };
    }

    function inferTable(obj) {
        if (obj && typeof obj === 'object') {
            if (obj.hasOwnProperty('s_scope') && obj.hasOwnProperty('s_default_route_id')) return 's_role';
            if (obj.hasOwnProperty('s_entity_scope')) return 's_msroute';
            if (obj.hasOwnProperty('s_type') && obj.hasOwnProperty('s_tpl_name')) return 's_ms';
            if (obj.hasOwnProperty('s_object_type') && obj.hasOwnProperty('s_role_id')) return 's_permission_binding';
            if (obj.hasOwnProperty('s_location') && obj.hasOwnProperty('s_href')) return 's_nav';
            if (obj.hasOwnProperty('s_slug') && obj.hasOwnProperty('s_name')) return 's_navset';
            if (obj.hasOwnProperty('s_identity') && obj.hasOwnProperty('s_type')) return 's_entity';
        }
        return '';
    }
});
</script>
