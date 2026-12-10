<?php
$provider = $this->runData['data']['provider'] ?? [];
$radAdminUrl = $this->runData['route']['rad_admin_url'] ?? '';
$baseUrl = rtrim((string)($this->runData['config']['sys']['base_url'] ?? ''), '/');
$isEdit = !empty($provider['id']);
$pref = function ($key, $default = '') use ($provider) {
    return htmlspecialchars((string)($provider[$key] ?? $default));
};
$claimMap = isset($provider['s_claim_map']) && $provider['s_claim_map'] !== null
    ? (is_string($provider['s_claim_map']) ? $provider['s_claim_map'] : json_encode($provider['s_claim_map'], JSON_PRETTY_PRINT))
    : '';
$action = $isEdit ? $radAdminUrl . '/sso/edit/' . (int)$provider['id'] : $radAdminUrl . '/sso/add';
$currentRedirectPath = trim((string)($provider['s_redirect_path'] ?? '/login/sso-callback'));
if ($currentRedirectPath === '/login/sso/callback') {
    $currentRedirectPath = '/login/sso-callback';
}
if ($currentRedirectPath === '') {
    $currentRedirectPath = '/login/sso-callback';
}
if ($currentRedirectPath[0] !== '/') {
    $currentRedirectPath = '/' . $currentRedirectPath;
}
$callbackUrl = $baseUrl . $currentRedirectPath;
?>
<div class="uif-card uif-shadow-sm uif-mb-3">
    <div class="uif-card-body">
        <h2 class="rad-h5 uif-mb-2"><?php echo $isEdit ? 'Edit' : 'Add'; ?> SSO Provider</h2>
        <p class="uif-text-muted uif-text-sm rad-mb-0">Set provider details for OIDC/OAuth login. Fields are grouped to reduce setup errors.</p>
    </div>
</div>

<form data-rad-validation method="post" action="<?php echo $action; ?>">
    <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($this->runData['request']->csrf_token); ?>">

    <div class="uif-card uif-shadow-sm uif-mb-3">
        <div class="uif-card-body">
            <h3 class="rad-h6 uif-mb-3">1) Basic Details</h3>
            <div class="uif-form-grid-12 rad-grid rad-g-3">
                <div class="rad-col-md-6">
                    <label for="sso-form-s_provider_name" class="uif-label">Provider Name</label>
                    <input id="sso-form-s_provider_name" type="text" class="uif-input" name="s_provider_name" required value="<?php echo $pref('s_provider_name'); ?>" placeholder="Acme Identity">
                </div>
                <div class="rad-col-md-6">
                    <label for="sso-form-s_provider_type" class="uif-label">Provider Type</label>
                    <select id="sso-form-s_provider_type" class="uif-input" name="s_provider_type">
                        <?php
                        $types = [
                            'google' => 'Google (OIDC)',
                            'microsoft' => 'Microsoft Entra',
                            'oidc' => 'Generic OIDC',
                            'oauth2' => 'Generic OAuth2',
                            'batoi_idp' => 'Batoi IDP',
                            '' => 'Custom'
                        ];
                        $currentType = $provider['s_provider_type'] ?? '';
                        foreach ($types as $val => $label) {
                            $sel = ($currentType === $val) ? 'selected' : '';
                            echo "<option value=\"" . htmlspecialchars($val) . "\" {$sel}>" . htmlspecialchars($label) . "</option>";
                        }
                        ?>
                    </select>
                </div>
                <div class="rad-col-md-6">
                    <label for="sso-form-s_status" class="uif-label">Status</label>
                    <select id="sso-form-s_status" class="uif-input" name="s_status">
                        <?php $st = $provider['s_status'] ?? 'active'; ?>
                        <option value="active" <?php echo $st === 'active' ? 'selected' : ''; ?>>Active</option>
                        <option value="inactive" <?php echo $st === 'inactive' ? 'selected' : ''; ?>>Inactive</option>
                    </select>
                    <div class="rad-field-help">Inactive providers cannot be used during login.</div>
                </div>
                <div class="rad-col-md-6">
                    <label for="sso-form-s_notes" class="uif-label">Notes</label>
                    <input id="sso-form-s_notes" type="text" class="uif-input" name="s_notes" value="<?php echo $pref('s_notes'); ?>" placeholder="Environment, tenant, restrictions">
                </div>
            </div>
        </div>
    </div>

    <div class="uif-card uif-shadow-sm uif-mb-3">
        <div class="uif-card-body">
            <h3 class="rad-h6 uif-mb-3">2) OAuth/OIDC App Credentials</h3>
            <div class="uif-form-grid-12 rad-grid rad-g-3">
                <div class="rad-col-md-6">
                    <label for="sso-form-s_client_id" class="uif-label">Client ID</label>
                    <input id="sso-form-s_client_id" type="text" class="uif-input" name="s_client_id" value="<?php echo $pref('s_client_id'); ?>">
                </div>
                <div class="rad-col-md-6">
                    <label for="sso-form-s_client_secret" class="uif-label">Client Secret</label>
                    <input id="sso-form-s_client_secret" type="password" class="uif-input" name="s_client_secret" value="<?php echo $pref('s_client_secret'); ?>" autocomplete="new-password">
                </div>
                <div class="rad-col-md-6">
                    <label for="sso-form-s_issuer" class="uif-label">Issuer URL</label>
                    <input id="sso-form-s_issuer" type="url" class="uif-input" name="s_issuer" value="<?php echo $pref('s_issuer'); ?>" placeholder="https://accounts.google.com">
                </div>
                <div class="rad-col-md-6">
                    <label for="sso-form-s_scopes" class="uif-label">Scopes</label>
                    <input id="sso-form-s_scopes" type="text" class="uif-input" name="s_scopes" value="<?php echo $pref('s_scopes', 'openid profile email'); ?>" placeholder="openid profile email">
                    <div class="rad-field-help">Use space-separated scopes. Comma-separated values are auto-normalized.</div>
                </div>
            </div>
        </div>
    </div>

    <div class="uif-card uif-shadow-sm uif-mb-3">
        <div class="uif-card-body">
            <h3 class="rad-h6 uif-mb-3">3) Provider Endpoints</h3>
            <div class="uif-form-grid-12 rad-grid rad-g-3">
                <div class="rad-col-md-6">
                    <label for="sso-form-s_auth_url" class="uif-label">Auth URL</label>
                    <input id="sso-form-s_auth_url" type="url" class="uif-input" name="s_auth_url" value="<?php echo $pref('s_auth_url'); ?>" placeholder="https://id.example.com/oauth2/authorize">
                </div>
                <div class="rad-col-md-6">
                    <label for="sso-form-s_token_url" class="uif-label">Token URL</label>
                    <input id="sso-form-s_token_url" type="url" class="uif-input" name="s_token_url" value="<?php echo $pref('s_token_url'); ?>" placeholder="https://id.example.com/oauth2/token">
                </div>
                <div class="rad-col-md-6">
                    <label for="sso-form-s_userinfo_url" class="uif-label">Userinfo URL</label>
                    <input id="sso-form-s_userinfo_url" type="url" class="uif-input" name="s_userinfo_url" value="<?php echo $pref('s_userinfo_url'); ?>" placeholder="https://id.example.com/oauth2/userinfo">
                </div>
                <div class="rad-col-md-6">
                    <label for="sso-form-s_jwks_url" class="uif-label">JWKS URL</label>
                    <input id="sso-form-s_jwks_url" type="url" class="uif-input" name="s_jwks_url" value="<?php echo $pref('s_jwks_url'); ?>" placeholder="https://id.example.com/.well-known/jwks.json">
                </div>
                <div class="rad-col-md-6">
                    <label for="sso-form-s_redirect_path" class="uif-label">Redirect Path</label>
                    <input id="sso-form-s_redirect_path" type="text" class="uif-input" name="s_redirect_path" value="<?php echo htmlspecialchars($currentRedirectPath); ?>" placeholder="/login/sso-callback">
                    <div class="rad-field-help">Path only. Full callback URL is computed from your system base URL.</div>
                </div>
                <div class="rad-col-md-6">
                    <label class="uif-label">Computed Callback URL</label>
                    <div class="uif-input uif-bg-surface rad-text-break"><?php echo htmlspecialchars($callbackUrl); ?></div>
                    <div class="rad-field-help">Register this URL in your identity provider application settings.</div>
                </div>
            </div>
        </div>
    </div>

    <div class="uif-card uif-shadow-sm uif-mb-3">
        <div class="uif-card-body">
            <h3 class="rad-h6 uif-mb-3">4) Claims & Advanced</h3>
            <div class="uif-form-grid-12 rad-grid rad-g-3">
                <div class="rad-col-md-6">
                    <label for="sso-form-s_claim_map" class="uif-label">Claim Map (JSON)</label>
                    <textarea id="sso-form-s_claim_map" class="uif-input rad-font-monospace" name="s_claim_map" rows="5" placeholder='{"email":"email","name":"name","sub":"sub"}'><?php echo htmlspecialchars($claimMap); ?></textarea>
                    <div class="rad-field-help">Maps app fields to ID token/userinfo claim keys.</div>
                </div>
                <div class="rad-col-md-6">
                    <label for="sso-form-s_sso_configuration" class="uif-label">Raw Configuration (JSON)</label>
                    <textarea id="sso-form-s_sso_configuration" class="uif-input rad-font-monospace" name="s_sso_configuration" rows="5" placeholder='{"tenant":"acme-prod"}'><?php echo $pref('s_sso_configuration'); ?></textarea>
                    <div class="rad-field-help">Optional metadata for your own usage.</div>
                </div>
            </div>
        </div>
    </div>

    <div class="uif-flex uif-gap-2">
        <button type="submit" class="uif-btn rad-btn-primary">Save Provider</button>
        <a href="<?php echo $radAdminUrl; ?>/sso/view" class="uif-btn uif-btn-outline-neutral">Cancel</a>
    </div>
</form>
