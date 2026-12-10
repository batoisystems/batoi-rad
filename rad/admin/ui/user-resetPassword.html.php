<?php
$user = $this->runData['data']['user'] ?? [];
$accessUrl = $this->runData['data']['access_url'] ?? '';
$resetResult = $this->runData['data']['reset_result'] ?? null;
$radAdminUrl = $this->runData['route']['rad_admin_url'] ?? '';
$uid = htmlspecialchars($user['uid'] ?? '');
$username = htmlspecialchars($user['username'] ?? '');
$userName = htmlspecialchars($user['name'] ?? 'User');
?>

<div class="uif-card uif-shadow-sm uif-mb-3">
    <div class="uif-card-body uif-flex uif-flex-col rad-flex-md-row uif-justify-between uif-gap-3">
        <div>
            <h2 class="rad-h5 uif-mb-1"><?php echo $userName; ?></h2>
            <div class="uif-text-muted uif-text-sm">@<?php echo $username; ?></div>
            <div class="uif-text-muted uif-text-sm">UID: <?php echo $uid; ?></div>
        </div>
        <div class="uif-flex uif-items-center uif-gap-2">
            <a class="uif-btn uif-btn-outline-neutral" href="<?php echo $radAdminUrl; ?>/user/viewone/<?php echo $uid; ?>">
                <span class="rad-me-1" data-uif-icon="arrow-left" aria-hidden="true"></span>Back to User
            </a>
        </div>
    </div>
</div>

<div class="uif-form-grid-12 rad-grid rad-g-3">
    <div class="rad-col-lg-6">
        <div class="uif-card uif-shadow-sm">
            <div class="rad-card-header uif-bg-elevated">
                <h3 class="rad-h6 rad-mb-0">Reset Password</h3>
            </div>
            <div class="uif-card-body">
                <form action="<?php echo $radAdminUrl; ?>/user/resetPassword/<?php echo $uid; ?>" method="post" autocomplete="off">
                    <div class="uif-mb-3">
                        <label for="reset-password-input" class="uif-label">New password</label>
                        <div class="uif-input-group">
                            <input type="password" class="uif-input" name="s_password" id="reset-password-input" placeholder="Leave blank to auto-generate">
                            <button class="uif-btn uif-btn-outline-neutral" type="button" data-toggle-password="reset-password-input">
                                <span data-uif-icon="eye" aria-hidden="true"></span>
                            </button>
                        </div>
                        <div class="rad-field-help">Minimum 8 characters. Leave blank to auto-generate on submit.</div>
                    </div>
                    <div class="uif-flex uif-flex-wrap uif-gap-2">
                        <button type="button" class="uif-btn uif-btn-outline-primary" id="generate-password">
                            <span class="rad-me-1" data-uif-icon="process-loop" aria-hidden="true"></span>Generate
                        </button>
                        <button type="submit" class="uif-btn rad-btn-primary">
                            <span class="rad-me-1" data-uif-icon="key" aria-hidden="true"></span>Reset Password
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <div class="rad-col-lg-6">
        <div class="uif-card uif-shadow-sm">
            <div class="rad-card-header uif-bg-elevated">
                <h3 class="rad-h6 rad-mb-0">Access Bundle</h3>
            </div>
            <div class="uif-card-body">
                <?php if ($resetResult): ?>
                    <?php $password = htmlspecialchars($resetResult['password'] ?? ''); ?>
                    <div class="uif-mb-3">
                        <label class="uif-label">Access URL</label>
                        <input type="text" class="uif-input" value="<?php echo htmlspecialchars($accessUrl); ?>" readonly>
                    </div>
                    <div class="uif-mb-3">
                        <label class="uif-label">Username</label>
                        <input type="text" class="uif-input" value="<?php echo $username; ?>" readonly>
                    </div>
                    <div class="uif-mb-3">
                        <label for="reset-password-result" class="uif-label">Password</label>
                        <div class="uif-input-group">
                            <input type="password" class="uif-input" id="reset-password-result" value="<?php echo $password; ?>" readonly>
                            <button class="uif-btn uif-btn-outline-neutral" type="button" data-toggle-password="reset-password-result">
                                <span data-uif-icon="eye" aria-hidden="true"></span>
                            </button>
                        </div>
                        <div class="rad-field-help">Store this password securely. It will not be shown again after leaving this page.</div>
                    </div>
                    <div class="uif-flex uif-flex-wrap uif-gap-2">
                        <button type="button" class="uif-btn uif-btn-outline-neutral" data-copy-target="reset-password-result">
                            <span class="rad-me-1" data-uif-icon="clipboard" aria-hidden="true"></span>Copy Password
                        </button>
                        <button type="button" class="uif-btn uif-btn-outline-primary" id="copy-access-bundle"
                                data-access-url="<?php echo htmlspecialchars($accessUrl); ?>"
                                data-username="<?php echo $username; ?>"
                                data-password="<?php echo $password; ?>">
                            <span class="rad-me-1" data-uif-icon="clipboard-check" aria-hidden="true"></span>Copy Access Bundle
                        </button>
                    </div>
                <?php else: ?>
                    <div class="uif-text-muted uif-text-sm">Reset a password to generate an access bundle for sharing.</div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>
