<?php
$roles = $this->runData['data']['privilege_roles'] ?? [];
$config = $this->runData['data']['privilege_config'] ?? [];
$entityNames = $this->runData['data']['privilege_entities'] ?? [];
$visibility = $this->runData['data']['visibility_config'] ?? ['restricted_ms_ids' => []];
$microservices = $this->runData['data']['microservices'] ?? [];
$entities = $this->runData['data']['all_entities'] ?? [];
$privKeys = $this->runData['data']['privilege_keys'] ?? [];
$filters = $this->runData['data']['filters'] ?? ['q' => ''];

function render_entity_badges(array $ids, array $nameMap): string {
    if (empty($ids)) {
        return '<span class="uif-badge rad-text-bg-secondary">None</span>';
    }
    $out = [];
    foreach ($ids as $id) {
        $label = $nameMap[(int)$id] ?? 'Unknown';
        $out[] = '<span class="uif-badge rad-text-bg-light uif-border rad-text-dark rad-me-1 uif-mb-1">' . htmlspecialchars($label) . ' <span class="uif-text-muted">#' . (int)$id . '</span></span>';
    }
    return implode('', $out);
}
?>
<div class="uif-card rad-border-0 uif-shadow-sm uif-mb-4">
    <div class="uif-card-body">
        <div class="uif-flex uif-flex-wrap uif-justify-between uif-items-center uif-gap-2">
            <div>
                <h2 class="rad-h5 uif-mb-2">RAD Admin Privileges</h2>
                <p class="uif-text-muted rad-mb-0">Only system admin (entity id = 1) sees this page. Configure privilege IDs and IP rules (stored in <code>rad/admin/rad-vals.config.php</code>).</p>
            </div>
            <form class="uif-flex uif-gap-2" method="get">
                <div class="uif-input-group rad-input-group-sm">
                    <span class="uif-input-group-addon"><span data-uif-icon="search" aria-hidden="true"></span></span>
                    <input aria-label="Search Privileges" type="text" name="q" class="uif-input" placeholder="Filter entities" value="<?php echo htmlspecialchars($filters['q']); ?>">
                </div>
                <?php if ($filters['q'] !== '') { ?>
                    <a href="<?php echo $this->runData['route']['rad_admin_url']; ?>/privilege/view" class="uif-btn uif-btn-outline-neutral uif-btn-sm">Reset</a>
                <?php } ?>
            </form>
        </div>
    </div>
</div>

<div class="uif-card rad-border-0 uif-shadow-sm uif-mb-3">
    <div class="rad-card-header uif-bg-elevated">
        <h3 class="rad-h6 rad-mb-0">Roles & Access</h3>
    </div>
    <div class="uif-card-body">
        <div class="uif-table-scroll">
        <table class="uif-table rad-table-sm rad-align-middle rad-mb-0">
            <thead class="uif-text-sm uif-text-muted">
                <tr>
                    <th>Role</th>
                    <th>Access</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td><strong>System Admin</strong></td>
                    <td>Full access (entity id = 1)</td>
                </tr>
                <tr>
                    <td><strong>Developer</strong></td>
                    <td>Everything except privilege/aiconfig and destructive actions (delete/destroy/archive).</td>
                </tr>
                <tr>
                    <td><strong>Analyst</strong></td>
                    <td>Read/limited edit (code/route); no destructive or admin operations.</td>
                </tr>
                <tr>
                    <td><strong>Access Admin</strong></td>
                    <td>Identity/governance bundle (teams/users/roles/API/assets).</td>
                </tr>
            </tbody>
        </table>
        </div>
    </div>
</div>

<div class="uif-card rad-border-0 uif-shadow-sm">
    <div class="rad-card-header uif-bg-elevated">
        <h3 class="rad-h6 rad-mb-0">Manage Entity IDs</h3>
    </div>
    <div class="uif-card-body">
        <form method="post" action="<?php echo $this->runData['route']['rad_admin_url']; ?>/privilege/view" class="uif-form-grid-12 rad-grid rad-g-3">
            <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($this->runData['request']->csrf_token); ?>">
            <div class="rad-col-md-6">
                <label class="uif-label uif-flex uif-justify-between uif-items-center">
                    <span>Developers (comma-separated IDs)</span>
                    <button type="button" class="uif-btn uif-btn-sm uif-btn-outline-primary manage-entities" data-role="developers">Edit list</button>
                </label>
                <input type="text" name="developers" aria-label="Developers (comma-separated IDs)" class="uif-input entity-input" value="<?php echo htmlspecialchars(implode(',', $config['developers'] ?? [])); ?>" data-role="developers">
                <div class="uif-mt-1 uif-flex uif-flex-wrap uif-gap-1 uif-items-center entity-chips" data-role-display="developers"><?php echo render_entity_badges($config['developers'] ?? [], $entityNames); ?></div>
            </div>
            <div class="rad-col-md-6">
                <label class="uif-label uif-flex uif-justify-between uif-items-center">
                    <span>Analysts (comma-separated IDs)</span>
                    <button type="button" class="uif-btn uif-btn-sm uif-btn-outline-primary manage-entities" data-role="analysts">Edit list</button>
                </label>
                <input type="text" name="analysts" aria-label="Analysts (comma-separated IDs)" class="uif-input entity-input" value="<?php echo htmlspecialchars(implode(',', $config['analysts'] ?? [])); ?>" data-role="analysts">
                <div class="uif-mt-1 uif-flex uif-flex-wrap uif-gap-1 uif-items-center entity-chips" data-role-display="analysts"><?php echo render_entity_badges($config['analysts'] ?? [], $entityNames); ?></div>
            </div>
            <div class="rad-col-md-6">
                <label class="uif-label uif-flex uif-justify-between uif-items-center">
                    <span>Access Admin (comma-separated IDs)</span>
                    <button type="button" class="uif-btn uif-btn-sm uif-btn-outline-primary manage-entities" data-role="access_admin">Edit list</button>
                </label>
                <input type="text" name="access_admin" aria-label="Access administrators (comma-separated IDs)" class="uif-input entity-input" value="<?php echo htmlspecialchars(implode(',', $config['access_admins'] ?? [])); ?>" data-role="access_admin">
                <div class="rad-field-help">Access Admins manage identity/governance but cannot see restricted microservicelets in RAD Admin.</div>
                <div class="uif-mt-1 uif-flex uif-flex-wrap uif-gap-1 uif-items-center entity-chips" data-role-display="access_admin"><?php echo render_entity_badges($config['access_admins'] ?? [], $entityNames); ?></div>
            </div>
            <div class="uif-col-12">
                <hr>
                <h6 class="rad-h6">Microservicelet Visibility (RAD Admin only)</h6>
                <p class="uif-text-muted uif-text-sm">Restricted microservicelets are hidden/blocked for access_admin/developer/analyst inside RAD Admin. Runtime access is unaffected. System admin always sees them.</p>
                <div class="uif-form-grid-12 rad-grid rad-row-cols-1 rad-row-cols-md-2 rad-row-cols-lg-3 rad-g-2">
                    <?php foreach ($microservices as $ms) {
                        $checked = in_array((int)$ms['id'], $visibility['restricted_ms_ids'] ?? [], true) ? 'checked' : '';
                    ?>
                    <div class="rad-col">
                        <div class="rad-form-check uif-border uif-rounded uif-p-2 rad-h-full">
                            <input class="rad-form-check-input" type="checkbox" id="ms-<?php echo (int)$ms['id']; ?>" name="restricted_ms[]" value="<?php echo (int)$ms['id']; ?>" <?php echo $checked; ?>>
                            <label class="rad-form-check-label rad-fw-semibold" for="ms-<?php echo (int)$ms['id']; ?>">
                                <?php echo htmlspecialchars($ms['s_name'] ?? 'Microservice'); ?>
                            </label>
                            <div class="uif-text-muted uif-text-sm">UID: <?php echo htmlspecialchars($ms['uid'] ?? ''); ?></div>
                        </div>
                    </div>
                    <?php } ?>
                </div>
                <div class="rad-field-help uif-mt-2">Check to restrict from non-system-admin RAD Admin users.</div>
            </div>
            <div class="uif-col-12">
                <hr>
                <h6 class="rad-h6">Privilege Flags</h6>
                <p class="uif-text-muted uif-text-sm uif-mb-2">Toggle which roles can perform these actions inside RAD Admin. System Admin always has all privileges.</p>
                <div class="uif-table-scroll">
                    <table class="uif-table rad-table-sm rad-align-middle">
                        <thead class="uif-text-sm uif-text-muted">
                            <tr>
                                <th>Privilege</th>
                                <th class="uif-text-center">System Admin</th>
                                <th class="uif-text-center">Developer</th>
                                <th class="uif-text-center">Analyst</th>
                                <th class="uif-text-center">Access Admin</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $roleKeys = ['system_admin', 'developer', 'analyst', 'access_admin'];
                            $labels = [
                                'delete' => 'Delete (destructive)',
                                'destroy' => 'Destroy/Hard-delete',
                                'rename' => 'Rename',
                                'upgrade' => 'Upgrade',
                                'manage_tokens' => 'Manage Tokens',
                                'manage_privileges' => 'Manage Privileges',
                                'privilege_view' => 'Privilege UI',
                                'idm_manage' => 'Identity/Governance',
                                'idm_view' => 'Identity View',
                                'user_manage' => 'Users',
                                'role_manage' => 'Roles',
                                'api_manage' => 'API Management',
                                'asset_upload' => 'Asset Upload',
                                'aiconfig_manage' => 'AI Config',
                                'microservice_add' => 'MS Add',
                                'microservice_edit' => 'MS Edit',
                                'controller_add' => 'Controller Add',
                                'controller_edit' => 'Controller Edit',
                                'settings' => 'Settings',
                                'code_edit' => 'Code Edit',
                                'route_add' => 'Route Add',
                                'route_edit' => 'Route Edit',
                                'view' => 'General View',
                            ];
                            foreach ($labels as $key => $label) {
                                $row = $privKeys[$key] ?? [];
                            ?>
                            <tr>
                                <td class="uif-text-sm"><?php echo htmlspecialchars($label); ?></td>
                                <?php foreach ($roleKeys as $roleKey) { 
                                    $checked = in_array($roleKey, $row ?? [], true);
                                    $disabled = ($roleKey === 'system_admin'); // implicit
                                ?>
                                    <td class="uif-text-center">
                                        <?php if ($disabled) { ?>
                                            <span class="uif-badge rad-bg-success">Yes</span>
                                        <?php } else { ?>
                                        <div class="rad-form-check rad-d-inline-block">
                                            <input class="rad-form-check-input" type="checkbox" aria-label="<?php echo htmlspecialchars($label . ' for ' . ucwords(str_replace('_', ' ', $roleKey)), ENT_QUOTES, 'UTF-8'); ?>" name="privilege_map[<?php echo htmlspecialchars($key); ?>][]" value="<?php echo $roleKey; ?>" <?php echo $checked ? 'checked' : ''; ?>>
                                        </div>
                                        <?php } ?>
                                    </td>
                                <?php } ?>
                            </tr>
                            <?php } ?>
                        </tbody>
                    </table>
                </div>
            </div>
            <div class="uif-col-12 uif-text-right">
                <button class="uif-btn rad-btn-primary" type="submit">Save Settings</button>
            </div>
        </form>
    </div>
</div>

<style>
/* Keep the picker above sticky headers/sidebars */
#entityPickerModal { z-index: 2005 !important; position: fixed; }
</style>
<!-- Entity picker modal -->
<dialog class="rad-dialog" id="entityPickerModal" aria-labelledby="entityPickerModalTitle">
  <div class="rad-dialog-panel rad-dialog-lg rad-dialog-scroll">
    <div class="rad-dialog-content">
      <div class="rad-dialog-header">
        <h5 class="rad-dialog-title" id="entityPickerModalTitle">Select entities</h5>
        <button type="button" class="rad-close" data-rad-close aria-label="Close"><span data-uif-icon="close" aria-hidden="true"></span></button>
      </div>
      <div class="uif-modal-body">
        <div class="uif-mb-3">
            <label for="entity-search" class="uif-label">Search</label>
            <input type="text" class="uif-input" id="entity-search" placeholder="Type to filter by name or ID">
        </div>
        <div class="uif-form-grid-12 rad-grid rad-row-cols-1 rad-row-cols-md-2 rad-g-2" id="entity-list" data-entities='<?php echo json_encode(array_map(function ($row) {
            return [
                'id' => (int)($row['id'] ?? 0),
                'name' => $row['s_name'] ?? '',
                'type' => $row['s_type'] ?? '',
            ];
        }, $entities)); ?>'>
        </div>
      </div>
      <div class="rad-dialog-footer">
        <div class="rad-me-auto uif-text-sm uif-text-muted"><span id="entity-selected-count">0</span> selected</div>
        <button type="button" class="uif-btn uif-btn-secondary" data-rad-close>Cancel</button>
        <button type="button" class="uif-btn rad-btn-primary" id="entity-apply">Apply</button>
      </div>
    </div>
  </div>
</dialog>

<script>
(function() {
    const modalEl = document.getElementById('entityPickerModal');
    if (!modalEl) return;
    // Move modal to body to escape local stacking contexts
    if (modalEl.parentElement !== document.body) {
        document.body.appendChild(modalEl);
    }
    const raw = document.getElementById('entity-list').dataset.entities || '[]';
    const entities = JSON.parse(raw || '[]');
    let activeRole = null;
    let selected = new Set();

    const searchInput = document.getElementById('entity-search');
    const listEl = document.getElementById('entity-list');
    const selectedCount = document.getElementById('entity-selected-count');

    function renderList(filter = '') {
        const term = filter.toLowerCase();
        const html = entities.filter(e => {
            return e.name.toLowerCase().includes(term) || String(e.id).includes(term);
        }).map(e => {
            const checked = selected.has(String(e.id)) ? 'checked' : '';
            return `
                <div class="rad-col">
                    <div class="rad-form-check uif-border uif-rounded uif-p-2 rad-h-full">
                        <input class="rad-form-check-input entity-option" type="checkbox" value="${e.id}" id="entity-${e.id}" ${checked}>
                        <label class="rad-form-check-label" for="entity-${e.id}">
                            <div class="rad-fw-semibold">${e.name || 'Unnamed'}</div>
                            <div class="uif-text-muted uif-text-sm">ID: ${e.id}${e.type ? ' · ' + e.type : ''}</div>
                        </label>
                    </div>
                </div>
            `;
        }).join('');
        listEl.innerHTML = html || '<div class="rad-col uif-text-muted">No matches.</div>';
        selectedCount.textContent = selected.size;
    }

    function loadFromInput(role) {
        const input = document.querySelector('.entity-input[data-role="' + role + '"]');
        selected.clear();
        if (input && input.value.trim() !== '') {
            input.value.split(',').map(s => s.trim()).filter(Boolean).forEach(id => selected.add(id));
        }
    }

    function updateDisplays(role) {
        const input = document.querySelector('.entity-input[data-role="' + role + '"]');
        const chipContainer = document.querySelector('[data-role-display="' + role + '"]');
        const ids = Array.from(selected).map(Number).filter(n => n > 0);
        ids.sort((a,b) => a - b);
        if (input) {
            input.value = ids.join(',');
        }
        if (chipContainer) {
            if (ids.length === 0) {
                chipContainer.innerHTML = '<span class="uif-badge rad-text-bg-secondary">None</span>';
                return;
            }
            chipContainer.innerHTML = ids.map(id => {
                const entity = entities.find(e => e.id === id);
                const name = entity ? entity.name : 'Unknown';
                return '<span class="uif-badge rad-text-bg-light uif-border rad-text-dark rad-me-1 uif-mb-1">' + name + ' <span class="uif-text-muted">#' + id + '</span></span>';
            }).join('');
        }
    }

    document.querySelectorAll('.manage-entities').forEach(btn => {
        btn.addEventListener('click', () => {
            activeRole = btn.dataset.role;
            loadFromInput(activeRole);
            renderList('');
            searchInput.value = '';
            const modal = window.RadAdminUI ? window.RadAdminUI.getModal(modalEl) : null;
            modal.show();
        });
    });

    searchInput.addEventListener('input', () => renderList(searchInput.value));

    listEl.addEventListener('change', (e) => {
        if (e.target && e.target.classList.contains('entity-option')) {
            if (e.target.checked) {
                selected.add(e.target.value);
            } else {
                selected.delete(e.target.value);
            }
            selectedCount.textContent = selected.size;
        }
    });

    document.getElementById('entity-apply').addEventListener('click', () => {
        if (!activeRole) return;
        updateDisplays(activeRole);
        const modal = window.RadAdminUI ? window.RadAdminUI.getModal(modalEl) : null;
        if (modal) {
            modal.hide();
        }
    });

})();
</script>
