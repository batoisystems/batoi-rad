<?php
$provider = $this->runData['data']['provider'] ?? [];
$radAdminUrl = $this->runData['route']['rad_admin_url'] ?? '';
$diag = $provider['_diagnostics'] ?? ['missing' => [], 'warnings' => [], 'is_ready' => false];
$urls = $provider['_urls'] ?? ['init_url' => '', 'callback_url' => ''];
$latestTest = $provider['_latest_test'] ?? null;
$status = (string)($provider['s_status'] ?? 'active');
?>

<div class="uif-flex uif-flex-col rad-flex-lg-row uif-justify-between rad-align-items-lg-center uif-gap-3 uif-mb-3">
    <div>
        <h2 class="rad-h4 rad-mb-0"><?php echo htmlspecialchars((string)($provider['s_provider_name'] ?? 'SSO Provider')); ?></h2>
        <div class="uif-text-muted uif-text-sm">
            <?php echo htmlspecialchars((string)($provider['type_label'] ?? 'Custom')); ?>
            ·
            <span class="uif-badge rad-bg-<?php echo $status === 'inactive' ? 'secondary' : 'success'; ?>"><?php echo htmlspecialchars((string)($provider['status_label'] ?? '')); ?></span>
        </div>
    </div>
    <div class="rad-btn-group">
        <a class="uif-btn uif-btn-outline-primary" href="<?php echo $radAdminUrl; ?>/sso/edit/<?php echo (int)($provider['id'] ?? 0); ?>">Edit Provider</a>
        <a class="uif-btn uif-btn-outline-success" href="<?php echo htmlspecialchars((string)($urls['init_url'] ?? '')); ?>" target="_blank" rel="noopener">Test Login</a>
        <a class="uif-btn uif-btn-outline-info" href="<?php echo $radAdminUrl; ?>/sso/test/<?php echo (int)($provider['id'] ?? 0); ?>">Post-Save Test</a>
        <a class="uif-btn uif-btn-outline-neutral" href="<?php echo $radAdminUrl; ?>/sso/view">Back</a>
    </div>
</div>

<div class="uif-form-grid-12 rad-grid rad-g-3 uif-mb-3">
    <div class="rad-col-lg-8">
        <div class="uif-card uif-shadow-sm rad-h-full">
            <div class="uif-card-body">
                <h3 class="rad-h6 uif-mb-3">Provider Endpoints</h3>
                <dl class="uif-form-grid-12 rad-grid uif-text-sm rad-mb-0">
                    <dt class="rad-col-sm-4">Callback URL</dt>
                    <dd class="rad-col-sm-8 rad-text-break"><code><?php echo htmlspecialchars((string)($urls['callback_url'] ?? '')); ?></code></dd>

                    <dt class="rad-col-sm-4">SSO Init URL</dt>
                    <dd class="rad-col-sm-8 rad-text-break"><code><?php echo htmlspecialchars((string)($urls['init_url'] ?? '')); ?></code></dd>

                    <dt class="rad-col-sm-4">Auth URL</dt>
                    <dd class="rad-col-sm-8 rad-text-break"><?php echo htmlspecialchars((string)($provider['s_auth_url'] ?? '')); ?></dd>

                    <dt class="rad-col-sm-4">Token URL</dt>
                    <dd class="rad-col-sm-8 rad-text-break"><?php echo htmlspecialchars((string)($provider['s_token_url'] ?? '')); ?></dd>

                    <dt class="rad-col-sm-4">Userinfo URL</dt>
                    <dd class="rad-col-sm-8 rad-text-break"><?php echo htmlspecialchars((string)($provider['s_userinfo_url'] ?? '')); ?></dd>

                    <dt class="rad-col-sm-4">Scopes</dt>
                    <dd class="rad-col-sm-8 rad-text-break"><?php echo htmlspecialchars((string)($provider['s_scopes'] ?? '')); ?></dd>
                </dl>
            </div>
        </div>
    </div>
    <div class="rad-col-lg-4">
        <div class="uif-card uif-shadow-sm rad-h-full">
            <div class="uif-card-body">
                <h3 class="rad-h6 uif-mb-3">Readiness</h3>
                <?php if (is_array($latestTest)) { ?>
                    <div class="uif-alert rad-alert-<?php echo !empty($latestTest['passed']) ? 'success' : 'danger'; ?> uif-text-sm">
                        Last test: <?php echo !empty($latestTest['passed']) ? 'Passed' : 'Failed'; ?>
                        <?php if (!empty($latestTest['at'])) { ?> · <?php echo htmlspecialchars((string)$latestTest['at']); ?><?php } ?>
                        <?php if (!empty($latestTest['reason'])) { ?><br><?php echo htmlspecialchars((string)$latestTest['reason']); ?><?php } ?>
                    </div>
                <?php } ?>
                <?php if (!empty($diag['is_ready']) && empty($diag['warnings'])) { ?>
                    <div class="uif-alert uif-alert-success uif-text-sm uif-mb-3">Provider is ready for SSO login.</div>
                <?php } else { ?>
                    <div class="uif-alert uif-alert-warning uif-text-sm uif-mb-3">Provider has configuration issues to resolve.</div>
                <?php } ?>

                <?php if (!empty($diag['missing'])) { ?>
                    <div class="uif-mb-3">
                        <div class="rad-fw-semibold uif-text-sm uif-text-danger">Missing Fields</div>
                        <ul class="uif-text-sm rad-mb-0">
                            <?php foreach ($diag['missing'] as $missing) { ?>
                                <li><?php echo htmlspecialchars((string)$missing); ?></li>
                            <?php } ?>
                        </ul>
                    </div>
                <?php } ?>

                <?php if (!empty($diag['warnings'])) { ?>
                    <div class="uif-mb-3">
                        <div class="rad-fw-semibold uif-text-sm">Warnings</div>
                        <ul class="uif-text-sm rad-mb-0">
                            <?php foreach ($diag['warnings'] as $warning) { ?>
                                <li><?php echo htmlspecialchars((string)$warning); ?></li>
                            <?php } ?>
                        </ul>
                    </div>
                <?php } ?>

                <form method="post" action="<?php echo $radAdminUrl; ?>/sso/manage/<?php echo (int)($provider['id'] ?? 0); ?>">
                    <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($this->runData['request']->csrf_token); ?>">
                    <?php if ($status === 'inactive') { ?>
                        <button class="uif-btn uif-btn-success uif-btn-sm" type="submit" name="action" value="activate">Set Active</button>
                    <?php } else { ?>
                        <button class="uif-btn uif-btn-outline-neutral uif-btn-sm" type="submit" name="action" value="deactivate">Set Inactive</button>
                    <?php } ?>
                </form>
            </div>
        </div>
    </div>
</div>

<div class="uif-card uif-shadow-sm">
    <div class="uif-card-body">
        <h3 class="rad-h6 uif-mb-2">Notes</h3>
        <div class="uif-text-sm uif-text-muted"><?php echo nl2br(htmlspecialchars((string)($provider['s_notes'] ?? 'No notes added.'))); ?></div>
    </div>
</div>
