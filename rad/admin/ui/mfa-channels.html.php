<?php
$settings = $this->runData['data']['mfa_settings'] ?? [];
$channels = $settings['channels'] ?? [];
$twilioReady = !empty($this->runData['data']['twilio_ready']);
$deliveryPriority = $settings['delivery_priority'] ?? ['sms', 'whatsapp', 'email'];
$deliveryPriority = array_values(array_unique(array_filter($deliveryPriority)));
$radAdminUrl = $this->runData['route']['rad_admin_url'] ?? '';
$active = 'channels';
include __DIR__ . '/mfa-nav.partial.php';
?>

<div class="uif-card uif-shadow-sm">
    <div class="uif-card-body">
        <h2 class="rad-h5 uif-mb-3">Channels</h2>
        <p class="uif-text-muted uif-text-sm">Enable the MFA delivery channels available to users.</p>
        <?php if (!$twilioReady): ?>
            <div class="uif-alert uif-alert-warning uif-text-sm">
                Twilio is not configured. SMS and WhatsApp channels stay disabled until provider details are saved.
            </div>
        <?php endif; ?>
        <form method="post" action="<?php echo $radAdminUrl; ?>/mfa/channels">
            <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($this->runData['request']->csrf_token); ?>">
            <div class="uif-form-grid-12 rad-grid rad-g-3">
                <div class="rad-col-md-3">
                    <div class="rad-form-check">
                        <input class="rad-form-check-input" type="checkbox" name="channels[totp]" id="ch_totp" <?php echo !empty($channels['totp']) ? 'checked' : ''; ?>>
                        <label class="rad-form-check-label" for="ch_totp">TOTP (Authenticator app)</label>
                    </div>
                </div>
                <div class="rad-col-md-3">
                    <div class="rad-form-check">
                        <input class="rad-form-check-input" type="checkbox" name="channels[sms]" id="ch_sms" <?php echo !empty($channels['sms']) ? 'checked' : ''; ?> <?php echo !$twilioReady ? 'disabled' : ''; ?>>
                        <label class="rad-form-check-label" for="ch_sms">SMS</label>
                    </div>
                </div>
                <div class="rad-col-md-3">
                    <div class="rad-form-check">
                        <input class="rad-form-check-input" type="checkbox" name="channels[whatsapp]" id="ch_whatsapp" <?php echo !empty($channels['whatsapp']) ? 'checked' : ''; ?> <?php echo !$twilioReady ? 'disabled' : ''; ?>>
                        <label class="rad-form-check-label" for="ch_whatsapp">WhatsApp</label>
                    </div>
                </div>
                <div class="rad-col-md-3">
                    <div class="rad-form-check">
                        <input class="rad-form-check-input" type="checkbox" name="channels[email]" id="ch_email" <?php echo !empty($channels['email']) ? 'checked' : ''; ?>>
                        <label class="rad-form-check-label" for="ch_email">Email</label>
                    </div>
                </div>
            </div>

            <div class="rad-form-check uif-mt-3">
                <input class="rad-form-check-input" type="checkbox" name="email_fallback" id="email_fallback" <?php echo !empty($settings['email_fallback']) ? 'checked' : ''; ?>>
                <label class="rad-form-check-label" for="email_fallback">Send email code if SMS/WhatsApp unavailable</label>
            </div>

            <hr class="rad-my-4">
            <h6>Delivery priority</h6>
            <p class="uif-text-muted uif-text-sm">Only one channel is used per login. Order defines fallback when the first channel fails.</p>
            <div class="uif-form-grid-12 rad-grid rad-g-3">
                <?php
                $options = ['sms' => 'SMS', 'whatsapp' => 'WhatsApp', 'email' => 'Email'];
                for ($i = 0; $i < 3; $i++) {
                    $current = $deliveryPriority[$i] ?? array_keys($options)[$i];
                ?>
                    <div class="rad-col-md-4">
                        <label for="mfa-channels-delivery_priority" class="uif-label">Priority <?php echo $i + 1; ?></label>
                        <select id="mfa-channels-delivery_priority" class="uif-input" name="delivery_priority[]">
                            <?php foreach ($options as $key => $label) { ?>
                                <option value="<?php echo $key; ?>" <?php echo $current === $key ? 'selected' : ''; ?>>
                                    <?php echo $label; ?>
                                </option>
                            <?php } ?>
                        </select>
                    </div>
                <?php } ?>
            </div>

            <hr class="rad-my-4">
            <h6>Authenticator apps</h6>
            <p class="uif-text-muted uif-text-sm uif-mb-2">Users can set up any standard TOTP app. Recommended: Google Authenticator, Microsoft Authenticator, Authy, 1Password, Bitwarden.</p>
            <p class="uif-text-muted uif-text-sm rad-mb-0">Setup: open Profile → MFA settings and scan the QR code.</p>
            <a class="uif-text-sm" href="<?php echo $radAdminUrl; ?>/profile/mfa">Go to Profile MFA setup</a>

            <div class="uif-mt-4">
                <button type="submit" class="uif-btn rad-btn-primary">Save Channels</button>
            </div>
        </form>
    </div>
</div>
