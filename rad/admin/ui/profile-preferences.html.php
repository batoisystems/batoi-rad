<?php
$prefs = $this->runData['data']['profile_prefs'] ?? [];
$radAdminUrl = $this->runData['route']['rad_admin_url'] ?? '';
$active = 'preferences';
include $this->runData['config']['dir']['admin'] . '/ui/profile-nav.partial.php';
?>
<div class="uif-card uif-shadow-sm">
    <div class="uif-card-body">
        <div class="uif-flex uif-flex-wrap uif-justify-between uif-items-center uif-mb-3">
            <div>
                <h2 class="rad-h5 uif-mb-1">Preferences</h2>
                <div class="uif-text-muted uif-text-sm">Control your admin defaults and layout density.</div>
            </div>
            <a class="uif-btn uif-btn-outline-primary uif-btn-sm" href="<?php echo $radAdminUrl; ?>/profile/overview">Back to overview</a>
        </div>
        <form method="post" action="<?php echo $radAdminUrl; ?>/profile/preferences" class="uif-form-grid-12 rad-grid rad-g-3">
            <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($this->runData['request']->csrf_token); ?>">
            <div class="rad-col-md-4">
                <label for="profile-preferences-per_page" class="uif-label">Rows per page</label>
                <select id="profile-preferences-per_page" name="per_page" class="uif-input">
                    <?php foreach ([10, 25, 50, 100, 200] as $value) { ?>
                        <option value="<?php echo $value; ?>" <?php echo ((int)($prefs['per_page'] ?? 25) === $value) ? 'selected' : ''; ?>>
                            <?php echo $value; ?>
                        </option>
                    <?php } ?>
                </select>
            </div>
            <div class="rad-col-md-4">
                <label for="profile-preferences-density" class="uif-label">Density</label>
                <select id="profile-preferences-density" name="density" class="uif-input">
                    <option value="comfortable" <?php echo ($prefs['density'] ?? 'comfortable') === 'comfortable' ? 'selected' : ''; ?>>Comfortable</option>
                    <option value="compact" <?php echo ($prefs['density'] ?? 'comfortable') === 'compact' ? 'selected' : ''; ?>>Compact</option>
                </select>
            </div>
            <div class="rad-col-md-4">
                <label for="profile-preferences-timezone" class="uif-label">Timezone (optional)</label>
                <input id="profile-preferences-timezone" type="text" name="timezone" class="uif-input" value="<?php echo htmlspecialchars($prefs['timezone'] ?? ''); ?>" placeholder="e.g. Asia/Kolkata">
            </div>
            <div class="uif-col-12">
                <div class="rad-form-check">
                    <input class="rad-form-check-input" type="checkbox" id="showShortcuts" name="show_shortcuts" value="1" <?php echo !empty($prefs['show_shortcuts']) ? 'checked' : ''; ?>>
                    <label class="rad-form-check-label" for="showShortcuts">Show quick shortcuts where available</label>
                </div>
            </div>
            <div class="uif-col-12">
                <button type="submit" class="uif-btn rad-btn-primary">Save preferences</button>
            </div>
        </form>
    </div>
</div>
