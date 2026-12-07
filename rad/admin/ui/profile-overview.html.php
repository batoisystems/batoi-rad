<?php
$entity = $this->runData['data']['entity'] ?? [];
$prefs = $this->runData['data']['profile_prefs'] ?? [];
$mfaEnabled = !empty($this->runData['data']['mfa_enabled']);
$lastLogin = $this->runData['data']['last_login_display'] ?? ($this->runData['data']['last_login'] ?? null);
$recentSessions = $this->runData['data']['recent_sessions'] ?? [];
$radAdminUrl = $this->runData['route']['rad_admin_url'] ?? '';
$active = 'overview';
include $this->runData['config']['dir']['admin'] . '/ui/profile-nav.partial.php';
?>
<div class="uif-form-grid-12 rad-grid rad-g-3">
    <div class="rad-col-lg-7">
        <div class="uif-card uif-shadow-sm rad-h-full">
            <div class="uif-card-body">
                <h2 class="rad-h5">Account</h2>
                <p class="uif-text-muted uif-text-sm uif-mb-3">Your identity and sign-in status.</p>
                <div class="uif-flex uif-flex-wrap uif-gap-4">
                    <div>
                        <div class="uif-text-muted uif-text-sm">Name</div>
                        <div class="rad-fw-semibold"><?php echo htmlspecialchars($entity['s_name'] ?? ''); ?></div>
                    </div>
                    <div>
                        <div class="uif-text-muted uif-text-sm">Username</div>
                        <div class="rad-fw-semibold"><?php echo htmlspecialchars($entity['s_identity'] ?? ''); ?></div>
                    </div>
                    <div>
                        <div class="uif-text-muted uif-text-sm">Email</div>
                        <div class="rad-fw-semibold"><?php echo htmlspecialchars($entity['s_email'] ?? ''); ?></div>
                    </div>
                </div>
                <div class="uif-flex uif-flex-wrap uif-gap-3 uif-mt-3">
                    <span class="uif-badge <?php echo $mfaEnabled ? 'rad-bg-success' : 'rad-bg-secondary'; ?>">
                        MFA <?php echo $mfaEnabled ? 'Enabled' : 'Disabled'; ?>
                    </span>
                    <span class="uif-badge rad-bg-info rad-text-dark">
                        Last login: <?php echo $lastLogin ? htmlspecialchars($lastLogin) : 'No record'; ?>
                    </span>
                </div>
                <div class="uif-mt-4 uif-flex uif-flex-wrap uif-gap-2">
                    <a class="uif-btn uif-btn-outline-primary uif-btn-sm" href="<?php echo $radAdminUrl; ?>/profile/mfa">Manage MFA</a>
                    <a class="uif-btn uif-btn-outline-primary uif-btn-sm" href="<?php echo $radAdminUrl; ?>/profile/changepwd">Change Password</a>
                    <a class="uif-btn uif-btn-outline-primary uif-btn-sm" href="<?php echo $radAdminUrl; ?>/profile/sessions">View Sessions</a>
                </div>
            </div>
        </div>
    </div>
    <div class="rad-col-lg-5">
        <div class="uif-card uif-shadow-sm rad-h-full">
            <div class="uif-card-body">
                <h2 class="rad-h5">Preferences</h2>
                <p class="uif-text-muted uif-text-sm uif-mb-3">Personal defaults for admin views.</p>
                <div class="uif-flex uif-flex-col uif-gap-2">
                    <div class="uif-flex uif-justify-between">
                        <span class="uif-text-muted uif-text-sm">Rows per page</span>
                        <span class="rad-fw-semibold"><?php echo (int)($prefs['per_page'] ?? 25); ?></span>
                    </div>
                    <div class="uif-flex uif-justify-between">
                        <span class="uif-text-muted uif-text-sm">Density</span>
                        <span class="rad-fw-semibold"><?php echo htmlspecialchars($prefs['density'] ?? 'comfortable'); ?></span>
                    </div>
                    <div class="uif-flex uif-justify-between">
                        <span class="uif-text-muted uif-text-sm">Timezone</span>
                        <span class="rad-fw-semibold"><?php echo htmlspecialchars($prefs['timezone'] ?? ''); ?></span>
                    </div>
                    <div class="uif-flex uif-justify-between">
                        <span class="uif-text-muted uif-text-sm">Shortcuts</span>
                        <span class="rad-fw-semibold"><?php echo !empty($prefs['show_shortcuts']) ? 'On' : 'Off'; ?></span>
                    </div>
                </div>
                <a class="uif-btn uif-btn-outline-primary uif-btn-sm uif-mt-3" href="<?php echo $radAdminUrl; ?>/profile/preferences">Edit preferences</a>
            </div>
        </div>
    </div>
</div>

<div class="uif-card uif-shadow-sm uif-mt-3">
    <div class="uif-card-body">
        <h2 class="rad-h5">Recent Sessions</h2>
        <p class="uif-text-muted uif-text-sm uif-mb-3">Last sign-ins from browser sessions (API excluded).</p>
        <?php if (!empty($recentSessions)) { ?>
            <div class="uif-table-scroll">
                <table class="uif-table rad-table-sm rad-align-middle">
                    <thead>
                        <tr>
                            <th>When</th>
                            <th>Browser</th>
                            <th>OS</th>
                            <th>IP</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($recentSessions as $row) { ?>
                            <tr>
                                <td><?php echo htmlspecialchars($row['createstamp_display'] ?? $row['createstamp'] ?? ''); ?></td>
                                <td><?php echo htmlspecialchars($row['s_browser'] ?? ''); ?></td>
                                <td><?php echo htmlspecialchars($row['s_operating_system'] ?? ''); ?></td>
                                <td><?php echo htmlspecialchars($row['s_ip'] ?? ''); ?></td>
                            </tr>
                        <?php } ?>
                    </tbody>
                </table>
            </div>
            <a class="uif-btn rad-btn-link rad-px-0" href="<?php echo $radAdminUrl; ?>/profile/sessions">View all sessions</a>
        <?php } else { ?>
            <div class="uif-text-muted uif-text-sm">No session history found.</div>
        <?php } ?>
    </div>
</div>
