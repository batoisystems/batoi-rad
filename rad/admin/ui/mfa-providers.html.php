<?php
$settings = $this->runData['data']['mfa_settings'] ?? [];
$twilio = $settings['twilio'] ?? [];
$twilioReady = !empty($this->runData['data']['twilio_ready']);
$radAdminUrl = $this->runData['route']['rad_admin_url'] ?? '';
$active = 'providers';
include __DIR__ . '/mfa-nav.partial.php';
?>

<div class="uif-card uif-shadow-sm">
    <div class="uif-card-body">
        <h2 class="rad-h5 uif-mb-3">Providers</h2>
        <p class="uif-text-muted uif-text-sm">Configure SMS/WhatsApp delivery. Auth tokens are stored as-is in system config.</p>
        <div class="uif-alert rad-alert-<?php echo $twilioReady ? 'success' : 'warning'; ?> uif-text-sm">
            Twilio status: <?php echo $twilioReady ? 'Configured' : 'Not configured'; ?>
        </div>
        <form method="post" action="<?php echo $radAdminUrl; ?>/mfa/providers">
            <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($this->runData['request']->csrf_token); ?>">
            <div class="uif-form-grid-12 rad-grid rad-g-3">
                <div class="rad-col-md-4">
                    <label for="mfa-providers-twilio-account_sid" class="uif-label">Account SID</label>
                    <input id="mfa-providers-twilio-account_sid" type="text" class="uif-input" name="twilio[account_sid]" value="<?php echo htmlspecialchars($twilio['account_sid'] ?? ''); ?>">
                </div>
                <div class="rad-col-md-4">
                    <label for="twilio_auth_token" class="uif-label">Auth Token</label>
                    <div class="uif-input-group">
                        <input type="password" class="uif-input" name="twilio[auth_token]" id="twilio_auth_token" placeholder="<?php echo !empty($twilio['auth_token']) ? '••••••••' : ''; ?>">
                        <button class="uif-btn uif-btn-outline-neutral" type="button" data-toggle="token" data-target="twilio_auth_token">Show</button>
                    </div>
                    <div class="rad-field-help">Leave blank to keep the current token.</div>
                </div>
                <div class="rad-col-md-4">
                    <label for="mfa-providers-twilio-from" class="uif-label">From</label>
                    <input id="mfa-providers-twilio-from" type="text" class="uif-input" name="twilio[from]" value="<?php echo htmlspecialchars($twilio['from'] ?? ''); ?>" placeholder="+1234567890">
                </div>
            </div>
            <div class="uif-mt-4">
                <button type="submit" class="uif-btn rad-btn-primary">Save Providers</button>
            </div>
        </form>
    </div>
</div>

<script>
    document.querySelectorAll('[data-toggle="token"]').forEach(function (btn) {
        btn.addEventListener('click', function () {
            const target = document.getElementById(btn.getAttribute('data-target'));
            if (!target) { return; }
            const isPassword = target.getAttribute('type') === 'password';
            target.setAttribute('type', isPassword ? 'text' : 'password');
            btn.textContent = isPassword ? 'Hide' : 'Show';
        });
    });
</script>
