<?php
$radAdminUrl = $this->runData['route']['rad_admin_url'] ?? '';
$preset = $this->runData['data']['wizard_preset'] ?? [];
$form = $this->runData['data']['wizard_form'] ?? [];
$providerKey = $this->runData['data']['wizard_provider_key'] ?? 'custom';
$callbackUrl = $this->runData['data']['wizard_callback_url'] ?? '';
$providerLabel = $preset['label'] ?? 'Provider';
$tenantLabel = $preset['tenant_label'] ?? '';
$tenantPlaceholder = $preset['tenant_placeholder'] ?? '';
$friendlyHelp = $preset['friendly_help'] ?? [];
$beforeYouStart = $friendlyHelp['before_you_start'] ?? [];
$fieldHelp = $friendlyHelp['field_help'] ?? [];
$resources = $preset['resources'] ?? [];
$docsUrl = (string)($resources['docs_url'] ?? '');
$videoUrl = (string)($resources['video_url'] ?? '');
?>

<div class="uif-flex uif-flex-col rad-flex-lg-row uif-justify-between rad-align-items-lg-center uif-mb-3 uif-gap-2">
    <div>
        <!-- <h2 class="rad-h4 rad-mb-0">SSO Wizard · <?php echo htmlspecialchars((string)$providerLabel); ?></h2> -->
        <div class="uif-text-muted uif-text-sm">Guided setup for common providers with discovery and validation.</div>
    </div>
    <div class="rad-btn-group">
        <a href="<?php echo $radAdminUrl; ?>/sso/setup" class="uif-btn uif-btn-outline-neutral">Change Provider</a>
        <a href="<?php echo $radAdminUrl; ?>/sso/view" class="uif-btn uif-btn-outline-neutral">Providers</a>
    </div>
</div>

<div class="uif-card uif-shadow-sm uif-mb-3">
    <div class="uif-card-body">
        <div class="uif-flex uif-flex-wrap uif-gap-2 uif-text-sm">
            <span class="uif-badge rad-bg-primary">1. Provider</span>
            <span class="uif-badge rad-bg-primary">2. Credentials</span>
            <span class="uif-badge rad-bg-primary">3. Discovery</span>
            <span class="uif-badge rad-bg-primary">4. Save & Test</span>
        </div>
    </div>
</div>

<?php if (!empty($beforeYouStart)) { ?>
<div class="uif-card uif-shadow-sm uif-mb-3">
    <div class="uif-card-body">
        <h3 class="rad-h6 uif-mb-2">Before You Start</h3>
        <ul class="uif-text-sm rad-mb-0">
            <?php foreach ($beforeYouStart as $tip) { ?>
                <li><?php echo htmlspecialchars((string)$tip); ?></li>
            <?php } ?>
        </ul>
        <?php if ($docsUrl !== '' || $videoUrl !== '') { ?>
            <div class="uif-mt-3 uif-flex uif-flex-wrap uif-gap-2">
                <?php if ($docsUrl !== '') { ?>
                    <a class="uif-btn uif-btn-sm uif-btn-outline-primary" href="<?php echo htmlspecialchars($docsUrl); ?>" target="_blank" rel="noopener">Official Docs</a>
                <?php } ?>
                <?php if ($videoUrl !== '') { ?>
                    <a class="uif-btn uif-btn-sm uif-btn-outline-neutral" href="<?php echo htmlspecialchars($videoUrl); ?>" target="_blank" rel="noopener">Video Walkthrough</a>
                <?php } ?>
            </div>
        <?php } ?>
    </div>
</div>
<?php } ?>

<form data-rad-validation method="post" action="<?php echo $radAdminUrl; ?>/sso/wizard">
    <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($this->runData['request']->csrf_token); ?>">
    <input type="hidden" name="provider" value="<?php echo htmlspecialchars((string)$providerKey); ?>">

    <div class="uif-card uif-shadow-sm uif-mb-3">
        <div class="uif-card-body">
            <h3 class="rad-h6 uif-mb-3">Provider Context</h3>
            <div class="uif-form-grid-12 rad-grid rad-g-3">
                <div class="rad-col-md-6">
                    <label for="sso-wizard-s_provider_name" class="uif-label">Provider Name</label>
                    <input id="sso-wizard-s_provider_name" class="uif-input" type="text" name="s_provider_name" value="<?php echo htmlspecialchars((string)($form['s_provider_name'] ?? '')); ?>" required>
                </div>
                <div class="rad-col-md-6">
                    <label for="sso-wizard-s_status" class="uif-label">Status after save</label>
                    <select id="sso-wizard-s_status" class="uif-input" name="s_status">
                        <?php $st = (string)($form['s_status'] ?? 'inactive'); ?>
                        <option value="inactive" <?php echo $st === 'inactive' ? 'selected' : ''; ?>>Inactive (recommended until test)</option>
                        <option value="active" <?php echo $st === 'active' ? 'selected' : ''; ?>>Active</option>
                    </select>
                </div>
                <?php if ($tenantLabel !== '') { ?>
                    <div class="rad-col-md-6">
                        <label for="sso-wizard-wizard_tenant_value" class="uif-label"><?php echo htmlspecialchars((string)$tenantLabel); ?></label>
                        <input id="sso-wizard-wizard_tenant_value" class="uif-input" type="text" name="wizard_tenant_value" value="<?php echo htmlspecialchars((string)($form['wizard_tenant_value'] ?? '')); ?>" placeholder="<?php echo htmlspecialchars((string)$tenantPlaceholder); ?>">
                        <?php if (!empty($fieldHelp['wizard_tenant_value'])) { ?><div class="rad-field-help"><?php echo htmlspecialchars((string)$fieldHelp['wizard_tenant_value']); ?></div><?php } ?>
                    </div>
                <?php } ?>
                <div class="rad-col-md-6">
                    <label for="sso_issuer" class="uif-label">Issuer URL</label>
                    <div class="uif-input-group">
                        <input id="sso_issuer" class="uif-input" type="url" name="s_issuer" value="<?php echo htmlspecialchars((string)($form['s_issuer'] ?? '')); ?>" placeholder="https://issuer.example.com">
                        <button class="uif-btn uif-btn-outline-neutral" type="button" data-copy-target="sso_issuer">Copy</button>
                    </div>
                    <div class="rad-field-help">Used for OpenID discovery and token validation.</div>
                    <?php if (!empty($fieldHelp['s_issuer'])) { ?><div class="rad-field-help"><?php echo htmlspecialchars((string)$fieldHelp['s_issuer']); ?></div><?php } ?>
                </div>
            </div>
        </div>
    </div>

    <div class="uif-card uif-shadow-sm uif-mb-3">
        <div class="uif-card-body">
            <h3 class="rad-h6 uif-mb-3">App Credentials</h3>
            <div class="uif-form-grid-12 rad-grid rad-g-3">
                <div class="rad-col-md-6">
                    <label for="sso-wizard-s_client_id" class="uif-label">Client ID</label>
                    <input id="sso-wizard-s_client_id" class="uif-input" type="text" name="s_client_id" value="<?php echo htmlspecialchars((string)($form['s_client_id'] ?? '')); ?>">
                    <?php if (!empty($fieldHelp['s_client_id'])) { ?><div class="rad-field-help"><?php echo htmlspecialchars((string)$fieldHelp['s_client_id']); ?></div><?php } ?>
                </div>
                <div class="rad-col-md-6">
                    <label for="sso-wizard-s_client_secret" class="uif-label">Client Secret</label>
                    <input id="sso-wizard-s_client_secret" class="uif-input" type="password" name="s_client_secret" value="<?php echo htmlspecialchars((string)($form['s_client_secret'] ?? '')); ?>" autocomplete="new-password">
                    <?php if (!empty($fieldHelp['s_client_secret'])) { ?><div class="rad-field-help"><?php echo htmlspecialchars((string)$fieldHelp['s_client_secret']); ?></div><?php } ?>
                </div>
                <div class="rad-col-md-6">
                    <label for="sso-wizard-s_scopes" class="uif-label">Scopes</label>
                    <input id="sso-wizard-s_scopes" class="uif-input" type="text" name="s_scopes" value="<?php echo htmlspecialchars((string)($form['s_scopes'] ?? 'openid profile email')); ?>">
                    <div class="rad-field-help">Default is usually enough. Change only if your identity team asked for extra scopes.</div>
                </div>
                <div class="rad-col-md-6">
                    <label for="sso-wizard-s_redirect_path" class="uif-label">Redirect Path</label>
                    <input id="sso-wizard-s_redirect_path" class="uif-input" type="text" name="s_redirect_path" value="<?php echo htmlspecialchars((string)($form['s_redirect_path'] ?? '/login/sso-callback')); ?>">
                    <div class="rad-field-help">
                        Callback URL:
                        <code id="sso_callback_text"><?php echo htmlspecialchars((string)$callbackUrl); ?></code>
                        <button class="uif-btn rad-btn-link uif-btn-sm uif-p-0 rad-align-baseline" type="button" data-copy-value="<?php echo htmlspecialchars((string)$callbackUrl); ?>">Copy</button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="uif-card uif-shadow-sm uif-mb-3">
        <div class="uif-card-body">
            <div class="uif-flex uif-justify-between uif-items-center uif-mb-3">
                <h3 class="rad-h6 rad-mb-0">Provider Endpoints</h3>
                <button class="uif-btn uif-btn-outline-primary uif-btn-sm" type="submit" name="action" value="discover">Run Discovery</button>
            </div>
            <div class="uif-form-grid-12 rad-grid rad-g-3">
                <div class="rad-col-md-6">
                    <label for="sso-wizard-s_auth_url" class="uif-label">Auth URL</label>
                    <input id="sso-wizard-s_auth_url" class="uif-input" type="url" name="s_auth_url" value="<?php echo htmlspecialchars((string)($form['s_auth_url'] ?? '')); ?>">
                    <?php if (!empty($fieldHelp['s_auth_url'])) { ?><div class="rad-field-help"><?php echo htmlspecialchars((string)$fieldHelp['s_auth_url']); ?></div><?php } ?>
                </div>
                <div class="rad-col-md-6">
                    <label for="sso-wizard-s_token_url" class="uif-label">Token URL</label>
                    <input id="sso-wizard-s_token_url" class="uif-input" type="url" name="s_token_url" value="<?php echo htmlspecialchars((string)($form['s_token_url'] ?? '')); ?>">
                    <?php if (!empty($fieldHelp['s_token_url'])) { ?><div class="rad-field-help"><?php echo htmlspecialchars((string)$fieldHelp['s_token_url']); ?></div><?php } ?>
                </div>
                <div class="rad-col-md-6">
                    <label for="sso-wizard-s_userinfo_url" class="uif-label">Userinfo URL</label>
                    <input id="sso-wizard-s_userinfo_url" class="uif-input" type="url" name="s_userinfo_url" value="<?php echo htmlspecialchars((string)($form['s_userinfo_url'] ?? '')); ?>">
                </div>
                <div class="rad-col-md-6">
                    <label for="sso-wizard-s_jwks_url" class="uif-label">JWKS URL</label>
                    <input id="sso-wizard-s_jwks_url" class="uif-input" type="url" name="s_jwks_url" value="<?php echo htmlspecialchars((string)($form['s_jwks_url'] ?? '')); ?>">
                    <?php if (!empty($fieldHelp['s_jwks_url'])) { ?><div class="rad-field-help"><?php echo htmlspecialchars((string)$fieldHelp['s_jwks_url']); ?></div><?php } ?>
                </div>
            </div>
        </div>
    </div>

    <div class="uif-card uif-shadow-sm uif-mb-3">
        <div class="uif-card-body">
            <h3 class="rad-h6 uif-mb-3">Claims</h3>
            <div class="uif-form-grid-12 rad-grid rad-g-3">
                <div class="rad-col-md-6">
                    <label for="sso-wizard-s_claim_map" class="uif-label">Claim Map (JSON)</label>
                    <textarea id="sso-wizard-s_claim_map" class="uif-input rad-font-monospace" rows="5" name="s_claim_map"><?php echo htmlspecialchars((string)($form['s_claim_map'] ?? '')); ?></textarea>
                </div>
                <div class="rad-col-md-6">
                    <label for="sso-wizard-s_notes" class="uif-label">Notes</label>
                    <input id="sso-wizard-s_notes" class="uif-input" type="text" name="s_notes" value="<?php echo htmlspecialchars((string)($form['s_notes'] ?? '')); ?>">
                    <label for="sso-wizard-s_sso_configuration" class="uif-label uif-mt-3">Raw Configuration (JSON)</label>
                    <textarea id="sso-wizard-s_sso_configuration" class="uif-input rad-font-monospace" rows="3" name="s_sso_configuration"><?php echo htmlspecialchars((string)($form['s_sso_configuration'] ?? '')); ?></textarea>
                </div>
            </div>
        </div>
    </div>

    <input type="hidden" name="s_provider_type" value="<?php echo htmlspecialchars((string)($form['s_provider_type'] ?? ($preset['provider_type'] ?? 'oidc'))); ?>">

    <div class="uif-flex uif-gap-2">
        <button class="uif-btn rad-btn-primary" type="submit" name="action" value="save">Save Provider</button>
        <a class="uif-btn uif-btn-outline-neutral" href="<?php echo $radAdminUrl; ?>/sso/setup">Cancel</a>
    </div>
</form>

<script>
    (function () {
        function copyText(text, done) {
            if (!text) { done(false); return; }
            if (navigator.clipboard && navigator.clipboard.writeText) {
                navigator.clipboard.writeText(text).then(function () { done(true); }).catch(function () { done(false); });
                return;
            }
            var ta = document.createElement('textarea');
            ta.value = text;
            ta.style.position = 'fixed';
            ta.style.opacity = '0';
            document.body.appendChild(ta);
            ta.focus();
            ta.select();
            var ok = false;
            try { ok = document.execCommand('copy'); } catch (e) { ok = false; }
            document.body.removeChild(ta);
            done(ok);
        }

        function flash(btn, ok) {
            var original = btn.textContent;
            btn.textContent = ok ? 'Copied' : 'Copy failed';
            setTimeout(function () { btn.textContent = original; }, 1200);
        }

        document.querySelectorAll('[data-copy-target]').forEach(function (btn) {
            btn.addEventListener('click', function () {
                var id = btn.getAttribute('data-copy-target');
                var el = document.getElementById(id);
                var text = el ? (el.value || el.textContent || '') : '';
                copyText(text, function (ok) { flash(btn, ok); });
            });
        });

        document.querySelectorAll('[data-copy-value]').forEach(function (btn) {
            btn.addEventListener('click', function () {
                var text = btn.getAttribute('data-copy-value') || '';
                copyText(text, function (ok) { flash(btn, ok); });
            });
        });
    })();
</script>
