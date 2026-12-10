<?php
$endpoints = $this->runData['data']['endpoints'] ?? [];
$editing = $this->runData['data']['editing_endpoint'] ?? null;
$gatewayConfig = $this->runData['data']['api_gateway'] ?? [];
$targetLists = $this->runData['data']['target_lists'] ?? [];
$systemCatalog = $this->runData['data']['system_catalog'] ?? ['tables' => [], 'services' => []];
$types = ['system_table' => 'System Table', 'system_service' => 'System Service', 'utility' => 'Utility', 'vendor' => 'Vendor', 'ai' => 'AI'];
$apiNavActive = 'endpoints';
include __DIR__ . '/apiendpoint-nav.partial.php';
?>

<div class="uif-card uif-mb-4 rad-border-0 uif-shadow-sm">
    <div class="uif-card-body uif-flex uif-flex-col rad-flex-lg-row uif-justify-between uif-gap-3">
        <div>
            <h4 class="uif-mb-1">Named Endpoint Builder</h4>
            <p class="rad-mb-0 uif-text-muted">Create reusable slugs that wrap system tables, services, utilities, vendors, and AI presets. Reference them via the <code>endpoint</code> field in gateway payloads.</p>
        </div>
        <div class="uif-flex uif-flex-wrap uif-gap-2">
            <a href="<?php echo $this->runData['route']['rad_admin_url']; ?>/apiendpoint/verify" class="uif-btn uif-btn-outline-neutral uif-btn-sm">
                <span class="rad-me-1" data-uif-icon="play" aria-hidden="true"></span>Test Endpoint
            </a>
        </div>
    </div>
</div>

<div class="uif-card uif-mb-4">
    <div class="uif-card-body uif-flex uif-flex-wrap uif-justify-between uif-gap-3">
        <div>
            <h5 class="uif-card-title uif-mb-2">What are named endpoints?</h5>
            <p class="rad-mb-0 uif-text-muted">
                Each row in <code>s_api_endpoint</code> bundles a system-table action, service preset, utility, vendor profile, or AI preset behind a slug.
                Include <code>endpoint</code> in the gateway payload to reuse these definitions instead of hand-crafting JSON every time.
            </p>
        </div>
    </div>
</div>

<div class="uif-form-grid-12 rad-grid rad-g-4">
    <div class="rad-col-lg-7">
        <div class="uif-card rad-h-full">
            <div class="uif-card-body">
                <div class="uif-flex uif-justify-between uif-items-center uif-mb-3">
                    <h5 class="uif-card-title rad-mb-0">Registered Endpoints</h5>
                    <a href="<?php echo $this->runData['route']['rad_admin_url']; ?>/apiendpoint/endpoints" class="uif-btn uif-btn-sm uif-btn-outline-neutral">Reset Form</a>
                </div>
                <div class="uif-table-scroll">
                    <table class="uif-table rad-table-sm rad-table-hover rad-align-middle rad-mb-0">
                        <thead>
                            <tr>
                                <th>Name</th>
                                <th>Slug</th>
                                <th>Type</th>
                                <th>Target</th>
                                <th>Description</th>
                                <th class="uif-text-right">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($endpoints as $endpoint) { ?>
                                <tr>
                                    <td><?php echo htmlspecialchars($endpoint['s_name']); ?></td>
                                    <td><code><?php echo htmlspecialchars($endpoint['s_slug']); ?></code></td>
                                    <td><span class="uif-badge rad-text-bg-light"><?php echo htmlspecialchars($endpoint['s_type']); ?></span></td>
                                    <td><?php echo htmlspecialchars($endpoint['s_target']); ?></td>
                                    <td><small class="uif-text-muted"><?php echo htmlspecialchars($endpoint['s_description'] ?? ''); ?></small></td>
                                    <td class="uif-text-right">
                                        <a class="uif-btn uif-btn-sm uif-btn-outline-primary rad-me-1" href="<?php echo $this->runData['route']['rad_admin_url']; ?>/apiendpoint/endpoints/<?php echo $endpoint['uid']; ?>">
                                            <span data-uif-icon="pencil" aria-hidden="true"></span>
                                        </a>
                                        <form method="post" class="rad-d-inline" onsubmit="return confirm('Delete this endpoint definition?');">
                                            <input type="hidden" name="_action" value="delete">
                                            <input type="hidden" name="uid" value="<?php echo htmlspecialchars($endpoint['uid']); ?>">
                                            <button type="submit" class="uif-btn uif-btn-sm uif-btn-outline-danger">
                                                <span data-uif-icon="trash" aria-hidden="true"></span>
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            <?php } ?>
                            <?php if (empty($endpoints)) { ?>
                                <tr><td colspan="6" class="uif-text-center uif-text-muted">No endpoints defined yet.</td></tr>
                            <?php } ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
    <div class="rad-col-lg-5">
        <div class="uif-card rad-h-full">
            <div class="uif-card-body">
                <h5 class="uif-card-title uif-mb-3"><?php echo $editing ? 'Edit Endpoint' : 'Add Endpoint'; ?></h5>
                <form method="post">
                    <?php if ($editing) { ?>
                        <input type="hidden" name="uid" value="<?php echo htmlspecialchars($editing['uid']); ?>">
                    <?php } ?>
                    <div class="uif-mb-3">
                        <label for="apiendpoint-endpoints-s_name" class="uif-label">Name</label>
                        <input id="apiendpoint-endpoints-s_name" type="text" class="uif-input" name="s_name" value="<?php echo htmlspecialchars($editing['s_name'] ?? ''); ?>" required>
                    </div>
                    <div class="uif-mb-3">
                        <label for="apiendpoint-endpoints-s_slug" class="uif-label">Slug</label>
                        <input id="apiendpoint-endpoints-s_slug" type="text" class="uif-input" name="s_slug" value="<?php echo htmlspecialchars($editing['s_slug'] ?? ''); ?>" required>
                        <small class="uif-text-muted">Used in payload as <code>endpoint</code>.</small>
                    </div>
                    <div class="uif-mb-3">
                        <label for="apiendpoint-endpoints-s_type" class="uif-label">Type</label>
                        <select id="apiendpoint-endpoints-s_type" class="uif-input" name="s_type" required>
                            <?php foreach ($types as $value => $label) { ?>
                                <option value="<?php echo $value; ?>" <?php echo (($editing['s_type'] ?? '') === $value) ? 'selected' : ''; ?>><?php echo $label; ?></option>
                            <?php } ?>
                        </select>
                    </div>
                    <div class="uif-mb-3">
                        <label for="target_preset" class="uif-label">Target</label>
                        <div class="uif-input-group">
                            <select class="uif-input" id="target_preset">
                                <option value="">Select preset</option>
                                <?php foreach ($targetLists as $key => $values) {
                                    foreach ($values as $value) { ?>
                                        <option value="<?php echo htmlspecialchars($value); ?>" data-type="<?php echo htmlspecialchars($key); ?>">
                                            <?php echo htmlspecialchars($value); ?>
                                        </option>
                                <?php }
                                } ?>
                                <option value="_custom">Custom…</option>
                            </select>
                            <input type="text" class="uif-input" id="target_input" aria-label="Custom endpoint target" name="s_target" value="<?php echo htmlspecialchars($editing['s_target'] ?? ''); ?>" required>
                        </div>
                        <small class="uif-text-muted">Table name, service key, callable alias, vendor profile, or AI preset.</small>
                    </div>
                    <div class="uif-mb-3">
                        <label for="apiendpoint-endpoints-s_description" class="uif-label">Description</label>
                        <textarea id="apiendpoint-endpoints-s_description" class="uif-input" name="s_description" rows="2"><?php echo htmlspecialchars($editing['s_description'] ?? ''); ?></textarea>
                    </div>
                    <div class="uif-mb-3">
                        <label for="apiendpoint-endpoints-s_definition" class="uif-label">Definition (JSON)</label>
                        <textarea id="apiendpoint-endpoints-s_definition" class="uif-input" name="s_definition" rows="4" placeholder='{"method":"POST"}'><?php echo htmlspecialchars($editing['s_definition'] ?? ''); ?></textarea>
                    </div>
                    <div class="uif-mb-3">
                        <label for="apiendpoint-endpoints-s_rate_limit" class="uif-label">Rate Limit (JSON)</label>
                        <textarea id="apiendpoint-endpoints-s_rate_limit" class="uif-input" name="s_rate_limit" rows="2" placeholder='{"per_minute":60}'><?php echo htmlspecialchars($editing['s_rate_limit'] ?? ''); ?></textarea>
                    </div>
                <div class="uif-mb-3">
                    <label for="apiendpoint-endpoints-s_access_role_ids" class="uif-label">Access Role IDs (comma-separated)</label>
                    <input id="apiendpoint-endpoints-s_access_role_ids" type="text" class="uif-input" name="s_access_role_ids" value="<?php echo htmlspecialchars($editing['s_access_role_ids'] ?? ''); ?>" disabled>
                    <small class="rad-field-help uif-text-muted">Deprecated. Govern access via roles/permission bindings.</small>
                </div>
                <button type="submit" class="uif-btn rad-btn-primary uif-w-full"><?php echo $editing ? 'Update Endpoint' : 'Create Endpoint'; ?></button>
                </form>
                <hr class="rad-my-4">
                <h6 class="uif-card-title uif-mb-2">Tests for this endpoint</h6>
                <?php
                    $this->runData['data']['test_hook_scope'] = $this->runData['data']['test_hook_scope'] ?? 'api';
                    $this->runData['data']['test_hook_ref'] = $this->runData['data']['test_hook_ref'] ?? ($editing['id'] ?? null);
                    if ($editing) {
                        $this->runData['data']['test_hooks'] = $this->runData['data']['test_hooks'] ?? [];
                        include $this->runData['config']['dir']['admin'].'/ui/partials/test-hooks.html.php';
                    } else {
                        echo '<div class="uif-text-muted uif-text-sm">Select an endpoint to view or generate related test plans.</div>';
                    }
                ?>
            </div>
        </div>
    </div>
</div>

<script>
(function() {
    const typeSelect = document.querySelector('select[name="s_type"]');
    const targetPreset = document.getElementById('target_preset');
    const targetInput = document.getElementById('target_input');
    const currentValue = targetInput.value;

    function refreshPresetOptions() {
        const type = typeSelect.value;
        Array.from(targetPreset.options).forEach(option => {
            if (!option.dataset.type || option.value === '' || option.value === '_custom') {
                option.hidden = false;
                return;
            }
            option.hidden = option.dataset.type !== type;
        });
        // try selecting current input
        const match = Array.from(targetPreset.options).find(opt => opt.value === targetInput.value);
        if (match && !match.hidden) {
            match.selected = true;
        } else {
            targetPreset.value = '';
        }
    }

    targetPreset.addEventListener('change', () => {
        if (targetPreset.value === '_custom') {
            targetInput.value = '';
            targetInput.focus();
        } else if (targetPreset.value !== '') {
            targetInput.value = targetPreset.value;
        }
    });

    typeSelect.addEventListener('change', refreshPresetOptions);
    refreshPresetOptions();
})();
</script>
