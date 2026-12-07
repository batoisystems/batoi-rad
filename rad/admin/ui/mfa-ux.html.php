<?php
$settings = $this->runData['data']['mfa_settings'] ?? [];
$ui = $settings['ui'] ?? [];
$radAdminUrl = $this->runData['route']['rad_admin_url'] ?? '';
$active = 'ux';
include __DIR__ . '/mfa-nav.partial.php';
?>

<div class="uif-card uif-shadow-sm">
    <div class="uif-card-body">
        <h2 class="rad-h5 uif-mb-3">UX Settings</h2>
        <p class="uif-text-muted uif-text-sm">Adjust MFA experience details for troubleshooting.</p>
        <form method="post" action="<?php echo $radAdminUrl; ?>/mfa/ux">
            <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($this->runData['request']->csrf_token); ?>">
            <div class="rad-form-check uif-mb-3">
                <input class="rad-form-check-input" type="checkbox" name="ui[show_hint]" id="ui_show_hint" <?php echo !empty($ui['show_hint']) ? 'checked' : ''; ?>>
                <label class="rad-form-check-label" for="ui_show_hint">Show test hint code on MFA screen</label>
                <div class="rad-field-help uif-text-danger">Use only in development. Exposes OTP hints on the login screen.</div>
            </div>
            <div class="uif-mt-4">
                <button type="submit" class="uif-btn rad-btn-primary">Save UX</button>
            </div>
        </form>
    </div>
</div>
