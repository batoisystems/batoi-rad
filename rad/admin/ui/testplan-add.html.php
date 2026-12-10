<?php
$maps = $this->runData['data']['scope_maps'] ?? ['ms' => [], 'route' => [], 'api' => []];
$defaults = $this->runData['data']['add_defaults'] ?? [];
$scopeDefault = $defaults['s_scope'] ?? 'microservice';
?>
<div class="uif-card">
    <div class="uif-card-body">
        <h4 class="uif-mb-3">Add Test Plan</h4>
        <form method="post" class="uif-form-grid-12 rad-grid rad-g-3" id="tp-add-form">
            <div class="rad-col-md-6">
                <label for="tp-name" class="uif-label">Name</label>
                <input type="text" name="s_name" class="uif-input" id="tp-name" required>
            </div>
            <div class="rad-col-md-6">
                <label for="tp-scope" class="uif-label">Scope</label>
                <select name="s_scope" class="uif-input" id="tp-scope">
                    <option value="microservice" <?php echo $scopeDefault === 'microservice' ? 'selected' : ''; ?>>Microservicelet</option>
                    <option value="route" <?php echo $scopeDefault === 'route' ? 'selected' : ''; ?>>Route</option>
                    <option value="api" <?php echo $scopeDefault === 'api' ? 'selected' : ''; ?>>API</option>
                </select>
            </div>
            <div class="rad-col-md-12">
                <label for="testplan-add-s_description" class="uif-label">Description</label>
                <textarea id="testplan-add-s_description" name="s_description" class="uif-input" rows="2"></textarea>
            </div>
            <div class="rad-col-md-6 scope-ms">
                <label for="tp-ms" class="uif-label">Microservicelet</label>
                <select name="s_ms_id" class="uif-input" id="tp-ms">
                    <option value="">Select</option>
                    <?php foreach ($maps['ms'] as $id => $name) { ?>
                        <option value="<?php echo (int)$id; ?>" <?php echo (!empty($defaults['s_ms_id']) && (int)$defaults['s_ms_id'] === (int)$id) ? 'selected' : ''; ?>>
                            <?php echo htmlspecialchars($name ?? ''); ?>
                        </option>
                    <?php } ?>
                </select>
            </div>
            <div class="rad-col-md-6 scope-route uif-hidden">
                <label for="tp-route" class="uif-label">Route</label>
                <select name="s_route_id" class="uif-input" id="tp-route">
                    <option value="">Select</option>
                    <?php foreach ($maps['route'] as $id => $name) { ?>
                        <option value="<?php echo (int)$id; ?>" <?php echo (!empty($defaults['s_route_id']) && (int)$defaults['s_route_id'] === (int)$id) ? 'selected' : ''; ?>>
                            <?php echo htmlspecialchars($name ?? ''); ?>
                        </option>
                    <?php } ?>
                </select>
            </div>
            <div class="rad-col-md-6 scope-api uif-hidden">
                <label for="tp-api" class="uif-label">API Endpoint</label>
                <select name="s_apiendpoint_id" class="uif-input" id="tp-api">
                    <option value="">Select</option>
                    <?php foreach ($maps['api'] as $id => $name) { ?>
                        <option value="<?php echo (int)$id; ?>" <?php echo (!empty($defaults['s_apiendpoint_id']) && (int)$defaults['s_apiendpoint_id'] === (int)$id) ? 'selected' : ''; ?>>
                            <?php echo htmlspecialchars($name ?? ''); ?>
                        </option>
                    <?php } ?>
                </select>
            </div>
            <div class="rad-col-md-6">
                <label for="testplan-add-s_auto" class="uif-label">Auto?</label>
                <select id="testplan-add-s_auto" name="s_auto" class="uif-input">
                    <option value="N">Manual</option>
                    <option value="Y">Auto</option>
                </select>
            </div>
            <div class="uif-col-12">
                <button type="submit" class="uif-btn rad-btn-primary">Create</button>
                <a href="<?php echo $this->runData['route']['rad_admin_url']; ?>/testplan/view" class="uif-btn uif-btn-outline-neutral">Cancel</a>
            </div>
        </form>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const scopeSelect = document.getElementById('tp-scope');
    const msBlock = document.querySelector('.scope-ms');
    const routeBlock = document.querySelector('.scope-route');
    const apiBlock = document.querySelector('.scope-api');
    const nameInput = document.getElementById('tp-name');
    const msSelect = document.getElementById('tp-ms');
    const routeSelect = document.getElementById('tp-route');
    const apiSelect = document.getElementById('tp-api');
    const refresh = () => {
        const val = scopeSelect.value;
        msBlock.classList.toggle('uif-hidden', val !== 'microservice');
        routeBlock.classList.toggle('uif-hidden', val !== 'route');
        apiBlock.classList.toggle('uif-hidden', val !== 'api');
        autoFillName();
    };
    const autoFillName = () => {
        const val = scopeSelect.value;
        let selectedText = '';
        if (val === 'microservice') {
            selectedText = msSelect.options[msSelect.selectedIndex]?.text || '';
        } else if (val === 'route') {
            selectedText = routeSelect.options[routeSelect.selectedIndex]?.text || '';
        } else {
            selectedText = apiSelect.options[apiSelect.selectedIndex]?.text || '';
        }
        const isNameUntouched = nameInput.value.trim() === '' || nameInput.dataset.autofilled === '1';
        if (isNameUntouched && selectedText) {
            nameInput.value = `Auto: ${selectedText} tests`;
            nameInput.dataset.autofilled = '1';
        }
    };

    scopeSelect.addEventListener('change', refresh);
    msSelect.addEventListener('change', autoFillName);
    routeSelect.addEventListener('change', autoFillName);
    apiSelect.addEventListener('change', autoFillName);
    nameInput.addEventListener('input', () => { nameInput.dataset.autofilled = ''; });
    refresh();
    autoFillName();
});
</script>
