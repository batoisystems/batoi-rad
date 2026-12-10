<?php
$settings = $this->runData['data']['settings'] ?? [];
$definitions = $this->runData['data']['setting_definitions'] ?? [];
$radAdminUrl = $this->runData['route']['rad_admin_url'] ?? '';

$enabled = $settings['notifications_enabled'] ?? 'Y';
$mode = $settings['notifications_mode'] ?? 'both';
$severity = $settings['notifications_min_severity'] ?? 'info';
?>

<div class="uif-form-grid-12 rad-grid rad-g-4">
    <div class="uif-col-12 rad-col-xl-8">
        <div class="uif-card uif-shadow-sm">
            <div class="uif-card-body">
                <h2 class="rad-h5 uif-mb-3">Notification Controls</h2>
                <form method="post" action="<?php echo $radAdminUrl; ?>/notifications/settings">
                    <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($this->runData['request']->csrf_token); ?>">

                    <div class="uif-mb-4">
                        <label class="uif-label rad-fw-semibold">Notifications enabled</label>
                        <label class="uif-switch">
                            <input type="checkbox" role="switch" id="notifications_enabled" name="notifications_enabled" <?php echo ($enabled === 'Y') ? 'checked' : ''; ?>>
                            <span class="uif-switch-track" aria-hidden="true"></span>
                            <span class="uif-switch-label"><?php echo htmlspecialchars($definitions['notifications_enabled']['description'] ?? ''); ?></span>
                        </label>
                    </div>

                    <div class="uif-mb-4">
                        <label for="notifications-settings-notifications_mode" class="uif-label rad-fw-semibold">Delivery mode</label>
                        <select id="notifications-settings-notifications_mode" class="uif-input" name="notifications_mode">
                            <?php foreach (($definitions['notifications_mode']['options'] ?? []) as $value => $label) { ?>
                                <option value="<?php echo htmlspecialchars($value); ?>" <?php echo ($mode === $value) ? 'selected' : ''; ?>>
                                    <?php echo htmlspecialchars($label); ?>
                                </option>
                            <?php } ?>
                        </select>
                    </div>

                    <div class="uif-mb-4">
                        <label for="notifications-settings-notifications_min_severity" class="uif-label rad-fw-semibold">Minimum severity</label>
                        <select id="notifications-settings-notifications_min_severity" class="uif-input" name="notifications_min_severity">
                            <?php foreach (($definitions['notifications_min_severity']['options'] ?? []) as $value => $label) { ?>
                                <option value="<?php echo htmlspecialchars($value); ?>" <?php echo ($severity === $value) ? 'selected' : ''; ?>>
                                    <?php echo htmlspecialchars($label); ?>
                                </option>
                            <?php } ?>
                        </select>
                    </div>

                    <div class="uif-flex uif-flex-wrap uif-gap-2">
                        <button type="submit" class="uif-btn rad-btn-primary">Save Settings</button>
                        <a href="<?php echo $radAdminUrl; ?>/notifications/view" class="uif-btn uif-btn-outline-neutral">Back to Notifications</a>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <div class="uif-col-12 rad-col-xl-4">
        <div class="uif-card rad-border-0 uif-shadow-sm">
            <div class="uif-card-body">
                <h3 class="rad-h6 rad-text-uppercase uif-text-muted">How Notifications Work</h3>
                <ul class="uif-text-sm uif-text-muted uif-mb-3">
                    <li>Notifications are generated from activity metadata (via <code>$this-&gt;runData['activity']</code>).</li>
                    <li><strong>Realtime</strong> creates notifications during live requests; <strong>Ingest</strong> creates them when logs are processed.</li>
                    <li>When mode is <strong>Both</strong>, ingest skips items already marked as notified.</li>
                </ul>
                <h3 class="rad-h6 rad-text-uppercase uif-text-muted">Audience Rules</h3>
                <ul class="uif-text-sm uif-text-muted uif-mb-3">
                    <li>Platform activity targets the entity only (global scope).</li>
                    <li>Workspace activity targets both the entity and the workspace feed.</li>
                </ul>
                <h3 class="rad-h6 rad-text-uppercase uif-text-muted">Severity Threshold</h3>
                <ul class="uif-text-sm uif-text-muted rad-mb-0">
                    <li><strong>Info</strong> includes info, warn, critical.</li>
                    <li><strong>Warn</strong> includes warn, critical.</li>
                    <li><strong>Critical</strong> includes critical only.</li>
                </ul>
            </div>
        </div>

        <div class="uif-card rad-border-0 uif-shadow-sm uif-mt-4">
            <div class="uif-card-body">
                <h3 class="rad-h6 rad-text-uppercase uif-text-muted">Send Test Notification</h3>
                <form method="post" action="<?php echo $radAdminUrl; ?>/notifications/settings">
                    <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($this->runData['request']->csrf_token); ?>">
                    <input type="hidden" name="action" value="send_test">
                    <div class="uif-mb-2">
                        <label for="notifications-settings-test_message" class="uif-label uif-text-sm uif-text-muted">Message</label>
                        <input id="notifications-settings-test_message" type="text" name="test_message" class="uif-input rad-form-control-sm" value="Test notification">
                    </div>
                    <button type="submit" class="uif-btn uif-btn-outline-primary uif-btn-sm">Send Test</button>
                </form>
                <div class="uif-text-sm uif-text-muted uif-mt-2">Sends a direct notification to the current user.</div>
            </div>
        </div>
    </div>
</div>
