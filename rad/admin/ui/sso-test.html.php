<?php
$provider = $this->runData['data']['provider'] ?? [];
$latestTest = $provider['_latest_test'] ?? null;
$launchUrl = $this->runData['data']['test_launch_url'] ?? '';
$returnUrl = $this->runData['data']['test_return_url'] ?? '';
$radAdminUrl = $this->runData['route']['rad_admin_url'] ?? '';
$providerId = (int)($provider['id'] ?? 0);
?>

<div class="uif-flex uif-flex-col rad-flex-lg-row uif-justify-between rad-align-items-lg-center uif-gap-2 uif-mb-3">
    <div>
        <!-- <h2 class="rad-h4 rad-mb-0">SSO Provider Test</h2> -->
        <div class="uif-text-muted uif-text-sm"><?php echo htmlspecialchars((string)($provider['s_provider_name'] ?? '')); ?> · <?php echo htmlspecialchars((string)($provider['type_label'] ?? '')); ?></div>
    </div>
    <div class="rad-btn-group">
        <a class="uif-btn uif-btn-outline-neutral" href="<?php echo $radAdminUrl; ?>/sso/manage/<?php echo $providerId; ?>">Back to Manage</a>
        <a class="uif-btn uif-btn-outline-neutral" href="<?php echo $radAdminUrl; ?>/sso/view">All Providers</a>
    </div>
</div>

<?php if (is_array($latestTest)) { ?>
<div class="uif-alert rad-alert-<?php echo !empty($latestTest['passed']) ? 'success' : 'danger'; ?> uif-text-sm">
    <strong>Latest Recorded Test:</strong>
    <?php echo !empty($latestTest['passed']) ? 'Passed' : 'Failed'; ?>
    <?php if (!empty($latestTest['at'])) { ?> on <?php echo htmlspecialchars((string)$latestTest['at']); ?><?php } ?>
    <?php if (!empty($latestTest['reason'])) { ?><br><?php echo htmlspecialchars((string)$latestTest['reason']); ?><?php } ?>
</div>
<?php } ?>

<div class="uif-card uif-shadow-sm uif-mb-3">
    <div class="uif-card-body">
        <h3 class="rad-h6 uif-mb-3">How this test works</h3>
        <ol class="uif-text-sm rad-mb-0">
            <li>Click <strong>Launch Test Login</strong>.</li>
            <li>Complete identity provider login and consent.</li>
            <li>You will return to RAD Admin and result is auto-recorded as pass/fail.</li>
        </ol>
    </div>
</div>

<div class="uif-card uif-shadow-sm uif-mb-3">
    <div class="uif-card-body">
        <h3 class="rad-h6 uif-mb-3">Test URLs</h3>
        <div class="uif-text-sm uif-mb-2"><strong>Launch URL</strong></div>
        <div class="uif-input uif-bg-surface rad-text-break uif-mb-3"><code><?php echo htmlspecialchars((string)$launchUrl); ?></code></div>

        <div class="uif-text-sm uif-mb-2"><strong>Return URL</strong></div>
        <div class="uif-input uif-bg-surface rad-text-break"><code><?php echo htmlspecialchars((string)$returnUrl); ?></code></div>
    </div>
</div>

<div class="uif-flex uif-gap-2">
    <a class="uif-btn rad-btn-primary" href="<?php echo htmlspecialchars((string)$launchUrl); ?>" target="_blank" rel="noopener">Launch Test Login</a>
    <a class="uif-btn uif-btn-outline-neutral" href="<?php echo $radAdminUrl; ?>/sso/test/<?php echo $providerId; ?>">Refresh Page</a>
</div>
