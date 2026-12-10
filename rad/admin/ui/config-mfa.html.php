<?php
$settings = $this->runData['data']['mfa_settings'] ?? [];
$channels = $settings['channels'] ?? [];
$rate = $settings['rate_limit'] ?? [];
$twilio = $settings['twilio'] ?? [];
$ui = $settings['ui'] ?? [];
$radAdminUrl = $this->runData['route']['rad_admin_url'] ?? '';
?>
<div class="uif-card uif-shadow-sm">
    <div class="uif-card-body">
        <h2 class="rad-h5 uif-mb-3">System MFA Settings</h2>
        <form method="post" action="<?php echo $radAdminUrl; ?>/config/mfa">
            <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($this->runData['request']->csrf_token); ?>">
            <div class="uif-form-grid-12 rad-grid rad-g-3">
                <div class="rad-col-md-4">
                    <div class="rad-form-check uif-mb-2">
                        <input class="rad-form-check-input" type="checkbox" name="enforce_admin_mfa" id="enforce_admin_mfa" <?php echo !empty($settings['enforce_admin_mfa']) ? 'checked' : ''; ?>>
                        <label class="rad-form-check-label" for="enforce_admin_mfa">Enforce for admin roles</label>
                    </div>
                    <div class="rad-form-check uif-mb-2">
                        <input class="rad-form-check-input" type="checkbox" name="enforce_member_mfa" id="enforce_member_mfa" <?php echo !empty($settings['enforce_member_mfa']) ? 'checked' : ''; ?>>
                        <label class="rad-form-check-label" for="enforce_member_mfa">Enforce for member/saas roles</label>
                    </div>
                </div>
                <div class="rad-col-md-4">
                    <label for="config-mfa-trusted_device_ttl_days" class="uif-label">Trusted device TTL (days)</label>
                    <input id="config-mfa-trusted_device_ttl_days" type="number" class="uif-input" name="trusted_device_ttl_days" value="<?php echo (int)($settings['trusted_device_ttl_days'] ?? 30); ?>" min="1">
                </div>
                <div class="rad-col-md-4">
                    <label for="config-mfa-otp_ttl_seconds" class="uif-label">OTP TTL (seconds)</label>
                    <input id="config-mfa-otp_ttl_seconds" type="number" class="uif-input" name="otp_ttl_seconds" value="<?php echo (int)($settings['otp_ttl_seconds'] ?? 300); ?>" min="60">
                </div>
            </div>

            <hr>
            <h6>Channels</h6>
            <div class="uif-form-grid-12 rad-grid rad-g-3">
                <?php foreach (['totp' => 'TOTP (app)', 'sms' => 'SMS', 'whatsapp' => 'WhatsApp', 'email' => 'Email fallback'] as $key => $label) { ?>
                    <div class="rad-col-md-3">
                        <div class="rad-form-check">
                            <input class="rad-form-check-input" type="checkbox" name="channels[<?php echo $key; ?>]" id="ch_<?php echo $key; ?>" <?php echo !empty($channels[$key]) ? 'checked' : ''; ?>>
                            <label class="rad-form-check-label" for="ch_<?php echo $key; ?>"><?php echo $label; ?></label>
                        </div>
                    </div>
                <?php } ?>
            </div>

            <hr>
            <h6>Rate limits</h6>
            <div class="uif-form-grid-12 rad-grid rad-g-3">
                <div class="rad-col-md-3">
                    <label for="config-mfa-rate_limit-max_attempts" class="uif-label">Max attempts</label>
                    <input id="config-mfa-rate_limit-max_attempts" type="number" class="uif-input" name="rate_limit[max_attempts]" value="<?php echo (int)($rate['max_attempts'] ?? 5); ?>" min="1">
                </div>
                <div class="rad-col-md-3">
                    <label for="config-mfa-rate_limit-lockout_minutes" class="uif-label">Lockout (minutes)</label>
                    <input id="config-mfa-rate_limit-lockout_minutes" type="number" class="uif-input" name="rate_limit[lockout_minutes]" value="<?php echo (int)($rate['lockout_minutes'] ?? 15); ?>" min="1">
                </div>
            </div>

            <hr>
            <h6>Twilio (SMS/WhatsApp)</h6>
            <div class="uif-form-grid-12 rad-grid rad-g-3">
                <div class="rad-col-md-4">
                    <label for="config-mfa-twilio-account_sid" class="uif-label">Account SID</label>
                    <input id="config-mfa-twilio-account_sid" type="text" class="uif-input" name="twilio[account_sid]" value="<?php echo htmlspecialchars($twilio['account_sid'] ?? ''); ?>">
                </div>
                <div class="rad-col-md-4">
                    <label for="config-mfa-twilio-auth_token" class="uif-label">Auth Token</label>
                    <input id="config-mfa-twilio-auth_token" type="text" class="uif-input" name="twilio[auth_token]" value="<?php echo htmlspecialchars($twilio['auth_token'] ?? ''); ?>">
                </div>
                <div class="rad-col-md-4">
                    <label for="config-mfa-twilio-from" class="uif-label">From</label>
                    <input id="config-mfa-twilio-from" type="text" class="uif-input" name="twilio[from]" value="<?php echo htmlspecialchars($twilio['from'] ?? ''); ?>" placeholder="+1234567890">
                </div>
            </div>

            <div class="rad-form-check uif-mt-3">
                <input class="rad-form-check-input" type="checkbox" name="email_fallback" id="email_fallback" <?php echo !empty($settings['email_fallback']) ? 'checked' : ''; ?>>
                <label class="rad-form-check-label" for="email_fallback">Send email code if SMS/WhatsApp unavailable</label>
            </div>

            <hr>
            <h6>UI</h6>
            <div class="rad-form-check">
                <input class="rad-form-check-input" type="checkbox" name="ui[show_hint]" id="ui_show_hint" <?php echo !empty($ui['show_hint']) ? 'checked' : ''; ?>>
                <label class="rad-form-check-label" for="ui_show_hint">Show test hint code on MFA screen (avoid in production)</label>
            </div>

            <div class="uif-mt-4">
                <button type="submit" class="uif-btn rad-btn-primary">Save</button>
                <a href="<?php echo $radAdminUrl; ?>/config/view/S" class="uif-btn uif-btn-outline-neutral rad-ms-2">Cancel</a>
            </div>
        </form>
    </div>
</div>
