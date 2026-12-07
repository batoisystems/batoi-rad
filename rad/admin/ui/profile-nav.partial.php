<?php
$radAdminUrl = $this->runData['route']['rad_admin_url'] ?? '';
$active = $active ?? '';
$links = [
    'overview' => ['label' => 'Overview', 'path' => '/profile/overview'],
    'mfa' => ['label' => 'MFA', 'path' => '/profile/mfa'],
    'changepwd' => ['label' => 'Change Password', 'path' => '/profile/changepwd'],
    'sessions' => ['label' => 'Sessions', 'path' => '/profile/sessions'],
    'preferences' => ['label' => 'Preferences', 'path' => '/profile/preferences'],
    'notifications' => ['label' => 'Notifications', 'path' => '/profile/notifications'],
];
?>
<div class="uif-card uif-shadow-sm uif-mb-3">
    <div class="uif-card-body uif-flex uif-flex-wrap uif-gap-2">
        <?php foreach ($links as $key => $link) { ?>
            <a class="uif-btn uif-btn-sm <?php echo $active === $key ? 'rad-btn-primary' : 'uif-btn-outline-primary'; ?>"
               href="<?php echo $radAdminUrl . $link['path']; ?>">
                <?php echo htmlspecialchars($link['label']); ?>
            </a>
        <?php } ?>
    </div>
</div>
