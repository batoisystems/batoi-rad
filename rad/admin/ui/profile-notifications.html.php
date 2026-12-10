<?php
$prefs = $this->runData['data']['notification_prefs'] ?? [];
$categories = $prefs['categories'] ?? [];
$channels = $prefs['channels'] ?? [];
$frequency = $prefs['frequency'] ?? 'instant';
$radAdminUrl = $this->runData['route']['rad_admin_url'] ?? '';
$active = 'notifications';
include $this->runData['config']['dir']['admin'] . '/ui/profile-nav.partial.php';
?>
<div class="uif-card uif-shadow-sm">
    <div class="uif-card-body">
        <div class="uif-flex uif-flex-wrap uif-justify-between uif-items-center uif-mb-3">
            <div>
                <h2 class="rad-h5 uif-mb-1">Notifications</h2>
                <div class="uif-text-muted uif-text-sm">Choose what should appear in your inbox.</div>
            </div>
            <a class="uif-btn uif-btn-outline-primary uif-btn-sm" href="<?php echo $radAdminUrl; ?>/profile/overview">Back to overview</a>
        </div>
        <form method="post" action="<?php echo $radAdminUrl; ?>/profile/notifications" class="uif-form-grid-12 rad-grid rad-g-3">
            <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($this->runData['request']->csrf_token); ?>">
            <div class="rad-col-md-6">
                <div class="uif-border uif-rounded uif-p-3 rad-h-full">
                    <div class="rad-fw-semibold uif-mb-2">Categories</div>
                    <div class="rad-form-check">
                        <input class="rad-form-check-input" type="checkbox" id="notifySecurity" name="security" value="1" <?php echo !empty($categories['security']) ? 'checked' : ''; ?>>
                        <label class="rad-form-check-label" for="notifySecurity">Security and account events</label>
                    </div>
                    <div class="rad-form-check">
                        <input class="rad-form-check-input" type="checkbox" id="notifyWorkspace" name="workspace" value="1" <?php echo !empty($categories['workspace']) ? 'checked' : ''; ?>>
                        <label class="rad-form-check-label" for="notifyWorkspace">Workspace and membership updates</label>
                    </div>
                    <div class="rad-form-check">
                        <input class="rad-form-check-input" type="checkbox" id="notifySystem" name="system" value="1" <?php echo !empty($categories['system']) ? 'checked' : ''; ?>>
                        <label class="rad-form-check-label" for="notifySystem">System announcements</label>
                    </div>
                    <div class="rad-form-check">
                        <input class="rad-form-check-input" type="checkbox" id="notifyProduct" name="product" value="1" <?php echo !empty($categories['product']) ? 'checked' : ''; ?>>
                        <label class="rad-form-check-label" for="notifyProduct">Product tips and release notes</label>
                    </div>
                </div>
            </div>
            <div class="rad-col-md-6">
                <div class="uif-border uif-rounded uif-p-3 rad-h-full">
                    <div class="rad-fw-semibold uif-mb-2">Delivery</div>
                    <div class="rad-form-check">
                        <input class="rad-form-check-input" type="checkbox" id="channelInapp" name="channel_inapp" value="1" <?php echo !empty($channels['inapp']) ? 'checked' : ''; ?>>
                        <label class="rad-form-check-label" for="channelInapp">In-app inbox</label>
                    </div>
                    <div class="rad-form-check">
                        <input class="rad-form-check-input" type="checkbox" id="channelEmail" name="channel_email" value="1" <?php echo !empty($channels['email']) ? 'checked' : ''; ?>>
                        <label class="rad-form-check-label" for="channelEmail">Email</label>
                    </div>
                    <div class="rad-form-check uif-mb-3">
                        <input class="rad-form-check-input" type="checkbox" id="channelSms" name="channel_sms" value="1" <?php echo !empty($channels['sms']) ? 'checked' : ''; ?>>
                        <label class="rad-form-check-label" for="channelSms">SMS</label>
                    </div>
                    <label for="profile-notifications-frequency" class="uif-label">Frequency</label>
                    <select id="profile-notifications-frequency" name="frequency" class="uif-input">
                        <option value="instant" <?php echo $frequency === 'instant' ? 'selected' : ''; ?>>Instant</option>
                        <option value="daily" <?php echo $frequency === 'daily' ? 'selected' : ''; ?>>Daily summary</option>
                        <option value="weekly" <?php echo $frequency === 'weekly' ? 'selected' : ''; ?>>Weekly summary</option>
                    </select>
                </div>
            </div>
            <div class="uif-col-12">
                <button type="submit" class="uif-btn rad-btn-primary">Save preferences</button>
            </div>
        </form>
    </div>
</div>
