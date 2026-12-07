<?php
$gatewayConfig = $this->runData['data']['api_gateway'] ?? ['default_api_types' => ['application'], 'system_tables' => [], 'system_services' => []];
$selectedApiTypes = $this->runData['data']['selected_api_types'] ?? $gatewayConfig['default_api_types'];
$selectedSystemTables = $this->runData['data']['selected_system_tables'] ?? [];
$selectedSystemServices = $this->runData['data']['selected_system_services'] ?? [];
?>

<div class="uif-card uif-mb-4">
    <div class="uif-card-body uif-flex uif-flex-wrap uif-gap-2">
        <a href="<?php echo $this->runData['route']['rad_admin_url']; ?>/apiendpoint/view" class="uif-btn uif-btn-outline-neutral uif-btn-sm">
            <span class="rad-me-1" data-uif-icon="plug-zap" aria-hidden="true"></span>Gateway Overview
        </a>
        <a href="<?php echo $this->runData['route']['rad_admin_url']; ?>/api/view" class="uif-btn uif-btn-outline-neutral uif-btn-sm">
            <span class="rad-me-1" data-uif-icon="key" aria-hidden="true"></span>Manage API Keys
        </a>
        <a href="<?php echo $this->runData['route']['rad_admin_url']; ?>/apiendpoint/docs" class="uif-btn uif-btn-outline-neutral uif-btn-sm">
            <span class="rad-me-1" data-uif-icon="book-open" aria-hidden="true"></span>API Docs
        </a>
        <a href="<?php echo $this->runData['route']['rad_admin_url']; ?>/apiendpoint/verify" class="uif-btn uif-btn-outline-neutral uif-btn-sm">
            <span class="rad-me-1" data-uif-icon="activity" aria-hidden="true"></span>Verify Payload
        </a>
    </div>
</div>

<div class="uif-form-grid-12 rad-grid rad-g-4">
    <div class="rad-col-lg-8">
        <div class="uif-card">
            <div class="uif-card-body">
                <form action="<?php print $this->runData['route']['url'];?>" method="post">
                    <!-- API Name -->
                    <div class="uif-mb-3">
                        <label for="name" class="uif-label">API Name <span class="required-asterisk">*</span></label>
                        <input type="text" class="uif-input" id="name" name="s_name" required autocomplete="new-password">
                    </div>

                    <!-- API Identity (Auto-generated) -->
                    <div class="uif-mb-3">
                        <label for="identity" class="uif-label">API Identity</label>
                        <input type="text" class="uif-input" id="identity" value="<?php echo 'api_' . bin2hex(random_bytes(8)); ?>" readonly>
                        <small class="uif-text-muted">Identity is generated automatically. You’ll see the final value after creation.</small>
                    </div>

                    <!-- API Secret -->
                    <div class="uif-mb-3">
                        <label for="secret" class="uif-label">API Secret <span class="required-asterisk">*</span></label>
                        <div class="uif-input-group">
                            <input type="password" class="uif-input" id="secret" name="s_secret" required autocomplete="new-password">
                            <button id="generateSecret" type="button" class="uif-btn uif-btn-secondary uif-border" title="Generate Random Secret"><span data-uif-icon="process-loop" aria-hidden="true"></span></button>
                            <button id="copySecret" type="button" class="uif-btn uif-btn-secondary uif-border" title="Copy Secret"><span data-uif-icon="clipboard" aria-hidden="true"></span></button>
                            <button id="toggleSecret" type="button" class="uif-btn uif-btn-secondary uif-border" title="Show/Hide Secret"><span data-uif-icon="eye" aria-hidden="true"></span></button>
                        </div>
                    </div>

                    <div class="uif-mb-3">
                        <label class="uif-label">Allowed API Types <span class="required-asterisk">*</span></label>
                        <div class="rad-form-check">
                            <input class="rad-form-check-input api-type-toggle" type="checkbox" id="typeApplication" name="api_types[]" value="application" <?php echo in_array('application', $selectedApiTypes, true) ? 'checked' : ''; ?>>
                            <label class="rad-form-check-label" for="typeApplication">Application API (microservice routes/controllers)</label>
                        </div>
                        <div class="rad-form-check">
                            <input class="rad-form-check-input api-type-toggle" type="checkbox" id="typeSystem" name="api_types[]" value="system" <?php echo in_array('system', $selectedApiTypes, true) ? 'checked' : ''; ?>>
                            <label class="rad-form-check-label" for="typeSystem">System API (s_ tables and whitelisted core services)</label>
                        </div>
                    </div>

                    <div class="uif-mb-3" id="systemOptions" style="<?php echo in_array('system', $selectedApiTypes, true) ? '' : 'display:none;'; ?>">
                        <label class="uif-label">System Tables</label>
                        <select class="uif-input" name="system_tables[]" id="systemTables" multiple>
                            <?php foreach ($gatewayConfig['system_tables'] as $table) { ?>
                                <option value="<?php echo htmlspecialchars($table); ?>" <?php echo in_array($table, $selectedSystemTables, true) ? 'selected' : ''; ?>>
                                    <?php echo htmlspecialchars($table); ?>
                                </option>
                            <?php } ?>
                        </select>
                        <small class="uif-text-muted">Leave empty to allow the default configured tables.</small>

                        <label class="uif-label uif-mt-3">System Services</label>
                        <select class="uif-input" name="system_services[]" id="systemServices" multiple>
                            <?php foreach ($gatewayConfig['system_services'] as $service) {
                                $key = $service['key'];
                                $label = $service['label'] ?? $key;
                                ?>
                                <option value="<?php echo htmlspecialchars($key); ?>" <?php echo in_array($key, $selectedSystemServices, true) ? 'selected' : ''; ?>>
                                    <?php echo htmlspecialchars($label); ?>
                                </option>
                            <?php } ?>
                        </select>
                        <small class="uif-text-muted">Restrict to one or more pre-approved service methods.</small>
                    </div>

                    <!-- Spaces (for SaaS role only) -->
                    <div class="uif-mb-3" id="spacesDiv">
                        <label for="spaces" class="uif-label">Spaces</label>
                        <select class="uif-input" id="spaces" name="spaces[]" multiple>
                            <?php
                            $spaces = $this->runData['db']->select('s_space', ['livestatus' => '1'], true);
                            foreach ($spaces as $space) {
                                echo '<option value="'.$space['id'].'">'.$space['s_name'].'</option>';
                            }
                            ?>
                        </select>
                        <small class="uif-text-muted">Select multiple spaces by holding Ctrl (Windows) or Cmd (Mac).</small>
                    </div>

                    <!-- IP Addresses -->
                    <div class="uif-mb-3">
                        <label for="accessIps" class="uif-label">Allowed IPs</label>
                        <textarea class="uif-input" id="accessIps" name="s_access_ips" rows="3" placeholder="192.168.1.10, 203.0.113.5"></textarea>
                        <small class="uif-text-muted">Optional. Comma-separated list. Leave blank to allow calls from any IP.</small>
                    </div>

                    <button type="submit" class="uif-btn rad-btn-primary"><span data-uif-icon="check-circle" aria-hidden="true"></span> Create API Key</button>
                </form>
            </div>
        </div>
    </div>
    <div class="rad-col-lg-4">
        <div class="uif-card rad-h-full">
            <div class="uif-card-body">
                <h6 class="uif-card-title">Usage Notes</h6>
                <ul class="uif-text-sm rad-ps-3 rad-mb-0">
                    <li>Secrets are hashed and cannot be retrieved later—store them in your vault before leaving the page.</li>
                    <li>SaaS keys can be scoped to Workspaces so each tenant gets its own permissions boundary.</li>
                    <li>Use non-SaaS keys for internal tooling or platform automation.</li>
                    <li>Restrict IPs whenever possible; this acts as an allow list in addition to the security key.</li>
                </ul>
            </div>
        </div>
    </div>
</div>

<script>
    // Toggle secret visibility
    document.getElementById('toggleSecret').addEventListener('click', function() {
        const secretField = document.getElementById('secret');
        if (secretField.type === 'password') {
            secretField.type = 'text';
            this.innerHTML = '<span data-uif-icon="eye-off" aria-hidden="true"></span>';
        } else {
            secretField.type = 'password';
            this.innerHTML = '<span data-uif-icon="eye" aria-hidden="true"></span>';
        }
    });

    // Generate random secret
    document.getElementById('generateSecret').addEventListener('click', function() {
        const charset = "abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789!@#$%^&*()_-+=<>?";
        let secret = "";
        for (let i = 0; i < 24; i++) {
            const randomIndex = Math.floor(Math.random() * charset.length);
            secret += charset[randomIndex];
        }
        document.getElementById('secret').value = secret;
    });

    // Copy secret to clipboard
    document.getElementById('copySecret').addEventListener('click', function() {
        const secretField = document.getElementById('secret');
        secretField.select();
        document.execCommand('copy');
        alert('Secret copied to clipboard');
    });

    // Show or hide the spaces selection based on role type
    document.getElementById('roleType').addEventListener('change', function() {
        const spacesDiv = document.getElementById('spacesDiv');
        if (this.value === 'saas') {
            spacesDiv.style.display = 'block';
        } else {
            spacesDiv.style.display = 'none';
        }
    });

    // Initially hide the spaces selection if the default is not SaaS
    if (document.getElementById('roleType').value !== 'saas') {
        document.getElementById('spacesDiv').style.display = 'none';
    }

    function refreshSystemOptions() {
        const systemChecked = document.getElementById('typeSystem').checked;
        const container = document.getElementById('systemOptions');
        if (!container) {
            return;
        }
        container.style.display = systemChecked ? 'block' : 'none';
    }
    document.querySelectorAll('.api-type-toggle').forEach(function (checkbox) {
        checkbox.addEventListener('change', refreshSystemOptions);
    });
    refreshSystemOptions();
</script>
