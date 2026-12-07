<?php
$settings = $this->runData['data']['mfa_settings'] ?? [];
$summary = $this->runData['data']['mfa_summary'] ?? [];
$channels = $summary['channels'] ?? [];
$twilioReady = !empty($summary['twilio_ready']);
$radAdminUrl = $this->runData['route']['rad_admin_url'] ?? '';
$active = 'dashboard';
include __DIR__ . '/mfa-nav.partial.php';
?>

<div class="uif-form-grid-12 rad-grid rad-g-3">
    <div class="rad-col-lg-6">
        <div class="uif-card uif-shadow-sm rad-h-full">
            <div class="uif-card-body">
                <h2 class="rad-h5 uif-mb-3">Effective Policy</h2>
                <div class="uif-flex uif-flex-col uif-gap-2">
                    <div class="uif-flex uif-items-center uif-gap-2">
                        <span class="uif-badge rad-bg-<?php echo !empty($summary['enforce_admin']) ? 'success' : 'secondary'; ?>">
                            Admin MFA <?php echo !empty($summary['enforce_admin']) ? 'Required' : 'Optional'; ?>
                        </span>
                        <span class="uif-badge rad-bg-<?php echo !empty($summary['enforce_member']) ? 'success' : 'secondary'; ?>">
                            Member MFA <?php echo !empty($summary['enforce_member']) ? 'Required' : 'Optional'; ?>
                        </span>
                    </div>
                    <p class="uif-text-muted uif-text-sm rad-mb-0">Policy enforcement applies at login. Users still need valid contact methods or authenticator setup to pass MFA.</p>
                </div>
            </div>
        </div>
    </div>
    <div class="rad-col-lg-6">
        <div class="uif-card uif-shadow-sm rad-h-full">
            <div class="uif-card-body">
                <h2 class="rad-h5 uif-mb-3">Channel Readiness</h2>
                <div class="uif-flex uif-flex-wrap uif-gap-2">
                    <span class="uif-badge rad-bg-<?php echo !empty($channels['totp']) ? 'success' : 'secondary'; ?>">TOTP</span>
                    <span class="uif-badge rad-bg-<?php echo !empty($channels['sms']) ? 'success' : 'secondary'; ?>">SMS</span>
                    <span class="uif-badge rad-bg-<?php echo !empty($channels['whatsapp']) ? 'success' : 'secondary'; ?>">WhatsApp</span>
                    <span class="uif-badge rad-bg-<?php echo !empty($channels['email']) ? 'success' : 'secondary'; ?>">Email</span>
                </div>
                <div class="uif-mt-3 uif-text-sm uif-text-muted">
                    Twilio: <?php echo $twilioReady ? 'Configured' : 'Not configured'; ?>
                    <?php if (!$twilioReady): ?>
                        · SMS/WhatsApp will stay disabled until provider details are set.
                    <?php endif; ?>
                </div>
                <div class="uif-mt-3 uif-text-sm uif-text-muted">
                    Email fallback: <?php echo !empty($summary['email_fallback']) ? 'Enabled' : 'Disabled'; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="uif-card uif-shadow-sm uif-mt-3">
    <div class="uif-card-body">
        <h2 class="rad-h6 uif-mb-2">Quick Links</h2>
        <div class="uif-flex uif-flex-wrap uif-gap-2">
            <a class="uif-btn uif-btn-outline-primary uif-btn-sm" href="<?php echo $radAdminUrl; ?>/mfa/policy">Edit Policy</a>
            <a class="uif-btn uif-btn-outline-primary uif-btn-sm" href="<?php echo $radAdminUrl; ?>/mfa/channels">Manage Channels</a>
            <a class="uif-btn uif-btn-outline-primary uif-btn-sm" href="<?php echo $radAdminUrl; ?>/mfa/providers">Configure Providers</a>
            <a class="uif-btn uif-btn-outline-primary uif-btn-sm" href="<?php echo $radAdminUrl; ?>/mfa/security">Security Limits</a>
            <a class="uif-btn uif-btn-outline-primary uif-btn-sm" href="<?php echo $radAdminUrl; ?>/mfa/ux">UX Settings</a>
        </div>
    </div>
</div>
