<?php
$rule = $this->runData['data']['ip_access_rule'] ?? ['enabled' => false, 'ips' => [], 'invalid' => [], 'raw' => ''];
$configFile = $this->runData['data']['ip_access_config_file'] ?? '';
$clientIp = $this->runData['data']['current_client_ip'] ?? '';
$radAdminUrl = $this->runData['route']['rad_admin_url'];
?>

<div class="uif-form-grid-12 rad-grid rad-g-4">
    <div class="rad-col-lg-8">
        <div class="uif-card uif-shadow-sm rad-border-0">
            <div class="uif-card-body">
                <div class="uif-flex uif-justify-between uif-items-start uif-flex-wrap uif-gap-3 uif-mb-4">
                    <div>
                        <h2 class="rad-h4 uif-mb-1">RAD Admin Allowlist</h2>
                        <p class="uif-text-muted rad-mb-0">Control access to <code>/rad-admin/</code> from approved IP addresses. Entity <code>1</code> remains immutable and can always access RAD Admin after authentication.</p>
                    </div>
                    <span class="uif-badge <?php echo !empty($rule['enabled']) ? 'rad-bg-danger' : 'rad-bg-secondary'; ?>">
                        <?php echo !empty($rule['enabled']) ? 'Restriction Enabled' : 'Restriction Disabled'; ?>
                    </span>
                </div>

                <form method="post" action="<?php echo htmlspecialchars($radAdminUrl . '/ipaccess/view'); ?>">
                    <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($this->runData['request']->csrf_token ?? '', ENT_QUOTES); ?>">

                    <label class="uif-switch uif-mb-3">
                        <input type="checkbox" role="switch" id="enabled" name="enabled" value="1" <?php echo !empty($rule['enabled']) ? 'checked' : ''; ?>>
                        <span class="uif-switch-track" aria-hidden="true"></span>
                        <span class="uif-switch-label">Enable RAD Admin IP restriction</span>
                    </label>

                    <div class="uif-mb-3">
                        <label for="ip" class="uif-label">Allowed IP addresses</label>
                        <textarea class="uif-input" id="ip" name="ip" rows="8" placeholder="127.0.0.1&#10;::1&#10;203.0.113.10"><?php echo htmlspecialchars($rule['raw'] ?? ''); ?></textarea>
                        <div class="rad-field-help">Use commas or new lines. Only exact IPv4/IPv6 entries are supported.</div>
                    </div>

                    <div class="uif-flex uif-gap-2 uif-flex-wrap">
                        <button type="submit" class="uif-btn rad-btn-primary">Save IP Access Settings</button>
                        <a href="<?php echo htmlspecialchars($radAdminUrl . '/home/view'); ?>" class="uif-btn uif-btn-outline-neutral">Back to Dashboard</a>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <div class="rad-col-lg-4">
        <div class="uif-card uif-shadow-sm rad-border-0 uif-mb-4">
            <div class="uif-card-body">
                <h3 class="rad-h6 rad-text-uppercase uif-text-muted uif-mb-3">Current State</h3>
                <dl class="uif-form-grid-12 rad-grid rad-mb-0">
                    <dt class="rad-col-sm-5 uif-text-muted">Your IP</dt>
                    <dd class="rad-col-sm-7"><?php echo htmlspecialchars($clientIp !== '' ? $clientIp : 'Unavailable'); ?></dd>
                    <dt class="rad-col-sm-5 uif-text-muted">Valid IPs</dt>
                    <dd class="rad-col-sm-7"><?php echo (int)count($rule['ips'] ?? []); ?></dd>
                    <dt class="rad-col-sm-5 uif-text-muted">Config file</dt>
                    <dd class="rad-col-sm-7"><code><?php echo htmlspecialchars($configFile); ?></code></dd>
                </dl>
            </div>
        </div>

        <div class="uif-card uif-shadow-sm rad-border-0">
            <div class="uif-card-body">
                <h3 class="rad-h6 rad-text-uppercase uif-text-muted uif-mb-3">Coverage</h3>
                <ul class="rad-mb-0 rad-ps-3">
                    <li>This screen controls only RAD Admin access.</li>
                    <li>Platform DYN microservicelets are managed on each microservicelet edit screen.</li>
                    <li>Workspace DYN restriction is managed on each workspace edit screen.</li>
                    <li>API allowlists remain managed by the existing API stack and are unchanged here.</li>
                </ul>
            </div>
        </div>
    </div>
</div>
