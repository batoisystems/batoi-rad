<?php
$settings = $this->runData['data']['mfa_settings'] ?? [];
$rate = $settings['rate_limit'] ?? [];
$radAdminUrl = $this->runData['route']['rad_admin_url'] ?? '';
$active = 'security';
include __DIR__ . '/mfa-nav.partial.php';
?>

<div class="uif-card uif-shadow-sm">
    <div class="uif-card-body">
        <h2 class="rad-h5 uif-mb-3">Security Limits</h2>
        <p class="uif-text-muted uif-text-sm">Control OTP lifetimes and lockout behavior.</p>
        <form method="post" action="<?php echo $radAdminUrl; ?>/mfa/security">
            <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($this->runData['request']->csrf_token); ?>">
            <div class="uif-form-grid-12 rad-grid rad-g-3">
                <div class="rad-col-md-4">
                    <label for="mfa-security-trusted_device_ttl_days" class="uif-label">Trusted device TTL (days)</label>
                    <input id="mfa-security-trusted_device_ttl_days" type="number" class="uif-input" name="trusted_device_ttl_days" value="<?php echo (int)($settings['trusted_device_ttl_days'] ?? 30); ?>" min="1">
                </div>
                <div class="rad-col-md-4">
                    <label for="mfa-security-otp_ttl_seconds" class="uif-label">OTP TTL (seconds)</label>
                    <input id="mfa-security-otp_ttl_seconds" type="number" class="uif-input" name="otp_ttl_seconds" value="<?php echo (int)($settings['otp_ttl_seconds'] ?? 300); ?>" min="60">
                </div>
                <div class="rad-col-md-4">
                    <label for="mfa-security-rate_limit-max_attempts" class="uif-label">Max attempts</label>
                    <input id="mfa-security-rate_limit-max_attempts" type="number" class="uif-input" name="rate_limit[max_attempts]" value="<?php echo (int)($rate['max_attempts'] ?? 5); ?>" min="1">
                </div>
                <div class="rad-col-md-4">
                    <label for="mfa-security-rate_limit-lockout_minutes" class="uif-label">Lockout (minutes)</label>
                    <input id="mfa-security-rate_limit-lockout_minutes" type="number" class="uif-input" name="rate_limit[lockout_minutes]" value="<?php echo (int)($rate['lockout_minutes'] ?? 15); ?>" min="1">
                </div>
            </div>
            <div class="uif-mt-4">
                <button type="submit" class="uif-btn rad-btn-primary">Save Security</button>
            </div>
        </form>
    </div>
</div>
