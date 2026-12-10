<?php
$runData = $runData ?? [];
$radAdminAssetsClass = ($runData['config']['dir']['admin'] ?? dirname(__DIR__)) . '/classes/RadAdminAssets.cls.php';
if (!class_exists('\\RadAdmin\\RadAdminAssets', false) && is_file($radAdminAssetsClass)) {
    require_once $radAdminAssetsClass;
}
$baseUrl = $runData['config']['sys']['base_url'] ?? '';
$radAssets = $runData['route']['rad_assets_url'] ?? ($baseUrl . '/rad-admin/assets');
$redirect = $baseUrl . '/rad-admin/home/view';
$ssoRole = strtolower(trim((string)($runData['config']['auth']['sso_role'] ?? 'disabled')));
$ssoClientEnabled = $ssoRole === 'client';
$ssoClientLoginUrl = $baseUrl . '/login/sso-client-init?redirect=' . urlencode($redirect);
$ssoClientLabel = trim((string)($runData['config']['auth']['sso_client']['label'] ?? 'Sign in with Organization SSO'));
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>RAD Admin Login</title>
    <?php echo \RadAdmin\RadAdminAssets::renderUifHead($runData); ?>
</head>
<body class="uif-bg-surface">
<main class="rad-container rad-py-5">
    <div class="uif-form-grid-12 rad-grid uif-justify-center">
        <div class="rad-col-md-6 rad-col-lg-5">
            <div class="uif-card uif-shadow-sm">
                <div class="uif-card-body uif-p-4">
                    <div class="uif-text-center uif-mb-3">
                        <img src="<?php echo $radAssets; ?>/img/batoi-rad-framework-logo.svg" alt="RAD Admin" height="48">
                        <h1 class="rad-h4 uif-mt-3 rad-mb-0">Sign in to RAD Admin</h1>
                    </div>
                    <?php if (!empty($runData['route']['alert'])) { ?>
                        <div class="uif-alert rad-alert-<?php echo htmlspecialchars($runData['route']['alert']); ?>" role="<?php echo $runData['route']['alert'] === 'danger' ? 'alert' : 'status'; ?>">
                            <?php echo htmlspecialchars($runData['route']['alert_message'] ?? ''); ?>
                        </div>
                    <?php } ?>
                    <?php if (!empty($runData['route']['debug_enabled'])) { ?>
                        <div class="uif-alert uif-alert-warning uif-text-sm">
                            <div class="rad-fw-semibold uif-mb-2">Login debug (dev_debug_flag = Y)</div>
                            <?php if (!empty($runData['route']['login_debug'])) { ?>
                                <pre class="rad-mb-0"><code><?php
                                    echo htmlspecialchars(json_encode($runData['route']['login_debug'], JSON_PRETTY_PRINT));
                                ?></code></pre>
                            <?php } else { ?>
                                <div>No login debug payload available.</div>
                            <?php } ?>
                        </div>
                    <?php } ?>
                    <form action="<?php echo $baseUrl; ?>/login/localsession" method="post" class="needs-validation">
                        <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($runData['request']->csrf_token ?? '', ENT_QUOTES, 'UTF-8'); ?>">
                        <input type="hidden" name="redirect_url_post_login" value="<?php echo htmlspecialchars($redirect); ?>">
                        <div class="uif-mb-3">
                            <label class="uif-label" for="rad-admin-username">Username</label>
                            <input type="text" id="rad-admin-username" name="s_username" class="uif-input" required autocomplete="username">
                        </div>
                        <div class="uif-mb-3">
                            <label class="uif-label" for="rad-admin-password">Password</label>
                            <input type="password" id="rad-admin-password" name="s_password" class="uif-input" required autocomplete="current-password">
                        </div>
                        <button type="submit" class="uif-btn rad-btn-primary uif-w-full">Sign in</button>
                        <?php if ($ssoClientEnabled) { ?>
                            <div class="uif-text-center uif-text-muted uif-text-sm rad-my-2">or</div>
                            <a class="uif-btn uif-btn-outline-primary uif-w-full" href="<?php echo htmlspecialchars($ssoClientLoginUrl); ?>">
                                <?php echo htmlspecialchars($ssoClientLabel); ?>
                            </a>
                        <?php } ?>
                    </form>
                    <div class="uif-mt-3 uif-text-center">
                        <a href="<?php echo $baseUrl; ?>/login">Use standard login</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</main>
</body>
</html>
