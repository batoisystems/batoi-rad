<?php
$settings = $this->runData['data']['mfa_settings'] ?? [];
$radAdminUrl = $this->runData['route']['rad_admin_url'] ?? '';
$active = 'policy';
include __DIR__ . '/mfa-nav.partial.php';
?>

<div class="uif-card uif-shadow-sm">
    <div class="uif-card-body">
        <h2 class="rad-h5 uif-mb-3">Policy</h2>
        <p class="uif-text-muted uif-text-sm">Define who must complete MFA during login. Users still need a valid delivery channel (authenticator app, SMS, etc.).</p>
        <form method="post" action="<?php echo $radAdminUrl; ?>/mfa/policy">
            <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($this->runData['request']->csrf_token); ?>">
            <div class="rad-form-check uif-mb-3">
                <input class="rad-form-check-input" type="checkbox" name="enforce_admin_mfa" id="enforce_admin_mfa" <?php echo !empty($settings['enforce_admin_mfa']) ? 'checked' : ''; ?>>
                <label class="rad-form-check-label" for="enforce_admin_mfa">Require MFA for admin roles</label>
                <div class="rad-field-help">Recommended for all system administrators.</div>
            </div>
            <div class="rad-form-check uif-mb-3">
                <input class="rad-form-check-input" type="checkbox" name="enforce_member_mfa" id="enforce_member_mfa" <?php echo !empty($settings['enforce_member_mfa']) ? 'checked' : ''; ?>>
                <label class="rad-form-check-label" for="enforce_member_mfa">Require MFA for member/saas roles</label>
            </div>
            <div class="uif-mt-4">
                <button type="submit" class="uif-btn rad-btn-primary">Save Policy</button>
            </div>
        </form>
    </div>
</div>
