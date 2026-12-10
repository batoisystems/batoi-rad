<?php
$radAdminUrl = $this->runData['route']['rad_admin_url'] ?? '';
$data = $this->runData['data']['sso_config_assistant'] ?? [];
$form = $data['form'] ?? [];
$mode = (string)($data['mode'] ?? 'disabled');
$runtimeRole = (string)($data['runtime_role'] ?? 'disabled');
$snippet = (string)($data['snippet'] ?? '');
$report = $data['test_report'] ?? null;
$keyGenerationReport = $data['key_generation_report'] ?? null;
$privateCandidates = $form['server_private_key_candidates'] ?? [];
$publicCandidates = $form['server_public_key_candidates'] ?? [];
$keyFolderHint = (string)($form['server_key_folder_hint'] ?? '');
?>

<div class="uif-flex uif-flex-col rad-flex-lg-row uif-justify-between rad-align-items-lg-center uif-mb-3 uif-gap-3">
    <div>
        <!-- <h2 class="rad-h4 rad-mb-0">SSO Config Assistant</h2> -->
        <div class="uif-text-muted uif-text-sm">Generate exact <code>sys.inc.php</code> code for server/client/disabled mode and validate current runtime SSO settings after you paste.</div>
    </div>
    <a href="<?php echo $radAdminUrl; ?>/sso/view" class="uif-btn uif-btn-outline-neutral">Back to SSO</a>
</div>

<div class="uif-alert uif-alert-info uif-text-sm">
    <strong>Runtime role now:</strong> <code><?php echo htmlspecialchars($runtimeRole); ?></code>
    <?php if ($runtimeRole !== $mode) { ?>
        <br><strong>Note:</strong> Selected snippet mode is <code><?php echo htmlspecialchars($mode); ?></code>. Test uses currently loaded runtime config.
    <?php } ?>
</div>

<div class="uif-card uif-shadow-sm uif-mb-3">
    <div class="uif-card-body">
        <form method="post" action="<?php echo $radAdminUrl; ?>/sso/configassistant">
            <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($this->runData['request']->csrf_token); ?>">

            <div class="uif-form-grid-12 rad-grid rad-g-3">
                <div class="rad-col-md-4">
                    <label for="sso-configassistant-mode" class="uif-label">Mode</label>
                    <select id="sso-configassistant-mode" class="uif-input" name="mode">
                        <option value="disabled" <?php echo $mode === 'disabled' ? 'selected' : ''; ?>>Disabled</option>
                        <option value="server" <?php echo $mode === 'server' ? 'selected' : ''; ?>>SSO Server</option>
                        <option value="client" <?php echo $mode === 'client' ? 'selected' : ''; ?>>SSO Client</option>
                    </select>
                    <div class="rad-field-help">Choose what code you want to generate for this installation.</div>
                </div>
            </div>

            <?php if ($mode === 'server') { ?>
                <hr>
                <h3 class="rad-h6">Server settings</h3>
                <div class="uif-alert rad-alert-secondary uif-text-sm">
                    <strong>About keys:</strong> The <code>private key</code> signs ID tokens on this server. The <code>public key</code> is shared via JWKS so clients can verify signatures.
                    Never share the private key with client applications.
                </div>
                <div class="uif-form-grid-12 rad-grid rad-g-3">
                    <div class="rad-col-md-6">
                        <label for="sso-configassistant-server_issuer" class="uif-label">Issuer URL</label>
                        <input id="sso-configassistant-server_issuer" type="url" class="uif-input" name="server_issuer" value="<?php echo htmlspecialchars((string)($form['server_issuer'] ?? '')); ?>">
                        <div class="rad-field-help">Usually your main domain, e.g. <code>https://batoi.com</code>.</div>
                    </div>
                    <div class="rad-col-md-6">
                        <label for="sso-configassistant-server_default_client_level" class="uif-label">Default client level</label>
                        <select id="sso-configassistant-server_default_client_level" class="uif-input" name="server_default_client_level">
                            <option value="verify_only" <?php echo (($form['server_default_client_level'] ?? 'verify_only') === 'verify_only') ? 'selected' : ''; ?>>verify_only</option>
                            <option value="full_integration" <?php echo (($form['server_default_client_level'] ?? '') === 'full_integration') ? 'selected' : ''; ?>>full_integration</option>
                        </select>
                    </div>
                    <div class="rad-col-md-6">
                        <label for="sso-configassistant-server_private_key_path" class="uif-label">Private key path</label>
                        <input id="sso-configassistant-server_private_key_path" type="text" class="uif-input" name="server_private_key_path" value="<?php echo htmlspecialchars((string)($form['server_private_key_path'] ?? '')); ?>">
                        <div class="rad-field-help">
                            Suggested path:
                            <?php if (!empty($privateCandidates)) { ?>
                                <code><?php echo htmlspecialchars((string)$privateCandidates[0]); ?></code>
                            <?php } else { ?>
                                Keep key file outside web-accessible directories.
                            <?php } ?>
                        </div>
                        <?php if (count($privateCandidates) > 1) { ?>
                            <div class="rad-field-help uif-text-muted">Other candidates: <code><?php echo htmlspecialchars((string)$privateCandidates[1]); ?></code><?php if (!empty($privateCandidates[2])) { ?>, <code><?php echo htmlspecialchars((string)$privateCandidates[2]); ?></code><?php } ?></div>
                        <?php } ?>
                    </div>
                    <div class="rad-col-md-6">
                        <label for="sso-configassistant-server_public_key_path" class="uif-label">Public key path</label>
                        <input id="sso-configassistant-server_public_key_path" type="text" class="uif-input" name="server_public_key_path" value="<?php echo htmlspecialchars((string)($form['server_public_key_path'] ?? '')); ?>">
                        <div class="rad-field-help">
                            Suggested path:
                            <?php if (!empty($publicCandidates)) { ?>
                                <code><?php echo htmlspecialchars((string)$publicCandidates[0]); ?></code>
                            <?php } else { ?>
                                Store with the private key in a secure folder.
                            <?php } ?>
                        </div>
                        <?php if (count($publicCandidates) > 1) { ?>
                            <div class="rad-field-help uif-text-muted">Other candidates: <code><?php echo htmlspecialchars((string)$publicCandidates[1]); ?></code><?php if (!empty($publicCandidates[2])) { ?>, <code><?php echo htmlspecialchars((string)$publicCandidates[2]); ?></code><?php } ?></div>
                        <?php } ?>
                    </div>
                    <div class="rad-col-md-6">
                        <label for="sso-configassistant-server_access_token_ttl" class="uif-label">Access token TTL (seconds)</label>
                        <input id="sso-configassistant-server_access_token_ttl" type="number" min="60" class="uif-input" name="server_access_token_ttl" value="<?php echo htmlspecialchars((string)($form['server_access_token_ttl'] ?? '900')); ?>">
                    </div>
                    <div class="rad-col-md-6">
                        <label for="sso-configassistant-server_id_token_ttl" class="uif-label">ID token TTL (seconds)</label>
                        <input id="sso-configassistant-server_id_token_ttl" type="number" min="60" class="uif-input" name="server_id_token_ttl" value="<?php echo htmlspecialchars((string)($form['server_id_token_ttl'] ?? '900')); ?>">
                    </div>
                    <div class="uif-col-12">
                        <div class="rad-form-check">
                            <input class="rad-form-check-input" type="checkbox" value="1" id="server_include_sample_clients" name="server_include_sample_clients" <?php echo !empty($form['server_include_sample_clients']) ? 'checked' : ''; ?>>
                            <label class="rad-form-check-label" for="server_include_sample_clients">Include sample <code>sso_server.clients</code> block in snippet (legacy/manual fallback)</label>
                        </div>
                        <div class="rad-form-check uif-mt-2">
                            <input class="rad-form-check-input" type="checkbox" value="1" id="server_overwrite_keys" name="server_overwrite_keys" <?php echo !empty($form['server_overwrite_keys']) ? 'checked' : ''; ?>>
                            <label class="rad-form-check-label" for="server_overwrite_keys">Overwrite existing key files (rotation)</label>
                        </div>
                        <?php if ($keyFolderHint !== '') { ?>
                            <div class="rad-field-help uif-mt-2">If keys are not created yet, generate them in <code><?php echo htmlspecialchars($keyFolderHint); ?></code> with OpenSSL and keep file permissions restricted.</div>
                        <?php } ?>
                    </div>
                </div>
            <?php } ?>

            <?php if ($mode === 'client') { ?>
                <hr>
                <h3 class="rad-h6">Client settings</h3>
                <div class="uif-form-grid-12 rad-grid rad-g-3">
                    <div class="rad-col-md-6">
                        <label for="sso-configassistant-client_label" class="uif-label">Login button label</label>
                        <input id="sso-configassistant-client_label" type="text" class="uif-input" name="client_label" value="<?php echo htmlspecialchars((string)($form['client_label'] ?? '')); ?>">
                    </div>
                    <div class="rad-col-md-6">
                        <label for="sso-configassistant-client_integration_level" class="uif-label">Integration level</label>
                        <select id="sso-configassistant-client_integration_level" class="uif-input" name="client_integration_level">
                            <option value="verify_only" <?php echo (($form['client_integration_level'] ?? 'verify_only') === 'verify_only') ? 'selected' : ''; ?>>verify_only</option>
                            <option value="full_integration" <?php echo (($form['client_integration_level'] ?? '') === 'full_integration') ? 'selected' : ''; ?>>full_integration</option>
                        </select>
                    </div>
                    <div class="rad-col-md-6">
                        <label for="sso-configassistant-client_server_base_url" class="uif-label">Server base URL</label>
                        <input id="sso-configassistant-client_server_base_url" type="url" class="uif-input" name="client_server_base_url" value="<?php echo htmlspecialchars((string)($form['client_server_base_url'] ?? '')); ?>">
                    </div>
                    <div class="rad-col-md-6">
                        <label for="sso-configassistant-client_server_issuer" class="uif-label">Server issuer</label>
                        <input id="sso-configassistant-client_server_issuer" type="url" class="uif-input" name="client_server_issuer" value="<?php echo htmlspecialchars((string)($form['client_server_issuer'] ?? '')); ?>">
                    </div>
                    <div class="rad-col-md-6">
                        <label for="sso-configassistant-client_client_id" class="uif-label">Client ID</label>
                        <input id="sso-configassistant-client_client_id" type="text" class="uif-input" name="client_client_id" value="<?php echo htmlspecialchars((string)($form['client_client_id'] ?? '')); ?>">
                    </div>
                    <div class="rad-col-md-6">
                        <label for="sso-configassistant-client_client_secret" class="uif-label">Client secret</label>
                        <input id="sso-configassistant-client_client_secret" type="text" class="uif-input" name="client_client_secret" value="<?php echo htmlspecialchars((string)($form['client_client_secret'] ?? '')); ?>">
                    </div>
                    <div class="uif-col-12">
                        <label for="sso-configassistant-client_scope" class="uif-label">Scope</label>
                        <input id="sso-configassistant-client_scope" type="text" class="uif-input" name="client_scope" value="<?php echo htmlspecialchars((string)($form['client_scope'] ?? '')); ?>">
                        <div class="rad-field-help">Use <code>openid profile email</code> minimum. Add additional claims scope for full integration.</div>
                    </div>
                    <div class="rad-col-md-6">
                        <label for="sso-configassistant-client_authorize_path" class="uif-label">Authorize path</label>
                        <input id="sso-configassistant-client_authorize_path" type="text" class="uif-input" name="client_authorize_path" value="<?php echo htmlspecialchars((string)($form['client_authorize_path'] ?? '/login/sso-server-authorize')); ?>">
                    </div>
                    <div class="rad-col-md-6">
                        <label for="sso-configassistant-client_token_path" class="uif-label">Token path</label>
                        <input id="sso-configassistant-client_token_path" type="text" class="uif-input" name="client_token_path" value="<?php echo htmlspecialchars((string)($form['client_token_path'] ?? '/login/sso-server-token')); ?>">
                    </div>
                    <div class="rad-col-md-6">
                        <label for="sso-configassistant-client_userinfo_path" class="uif-label">Userinfo path</label>
                        <input id="sso-configassistant-client_userinfo_path" type="text" class="uif-input" name="client_userinfo_path" value="<?php echo htmlspecialchars((string)($form['client_userinfo_path'] ?? '/login/sso-server-userinfo')); ?>">
                    </div>
                    <div class="rad-col-md-6">
                        <label for="sso-configassistant-client_jwks_path" class="uif-label">JWKS path</label>
                        <input id="sso-configassistant-client_jwks_path" type="text" class="uif-input" name="client_jwks_path" value="<?php echo htmlspecialchars((string)($form['client_jwks_path'] ?? '/login/sso-server-jwks')); ?>">
                    </div>
                </div>
            <?php } ?>

            <div class="uif-mt-4 uif-flex uif-gap-2 uif-flex-wrap">
                <button type="submit" name="action" value="generate" class="uif-btn rad-btn-primary">Generate sys.inc.php Snippet</button>
                <?php if ($mode === 'server') { ?>
                    <button type="submit" name="action" value="generate_keys" class="uif-btn uif-btn-outline-neutral" onclick="return confirm('Generate SSO server key pair at the configured paths?');">Generate Keys Now</button>
                <?php } ?>
                <button type="submit" name="action" value="test" class="uif-btn uif-btn-outline-success">Test Current Runtime Settings</button>
            </div>
        </form>
    </div>
</div>

<?php if ($mode === 'server' && is_array($keyGenerationReport)) {
    $keySummary = $keyGenerationReport['summary'] ?? ['ok' => 0, 'warning' => 0, 'error' => 0];
    $keyItems = $keyGenerationReport['items'] ?? [];
    ?>
    <div class="uif-card uif-shadow-sm uif-mb-3 border-<?php echo (int)($keySummary['error'] ?? 0) > 0 ? 'danger' : 'success'; ?>">
        <div class="uif-card-body">
            <h3 class="rad-h6 uif-mb-2">Key Readiness Check</h3>
            <div class="uif-text-sm uif-mb-2">
                <span class="uif-badge rad-bg-success">OK: <?php echo (int)($keySummary['ok'] ?? 0); ?></span>
                <span class="uif-badge rad-bg-danger rad-ms-2">Errors: <?php echo (int)($keySummary['error'] ?? 0); ?></span>
            </div>
            <ul class="uif-text-sm rad-mb-0">
                <?php foreach ($keyItems as $row) {
                    $status = (string)($row['status'] ?? 'ok');
                    $textClass = $status === 'error' ? 'uif-text-danger' : 'uif-text-success';
                    ?>
                    <li class="<?php echo $textClass; ?>">
                        <strong><?php echo htmlspecialchars((string)($row['label'] ?? '')); ?>:</strong>
                        <?php echo htmlspecialchars((string)($row['message'] ?? '')); ?>
                    </li>
                <?php } ?>
            </ul>
            <div class="uif-text-sm uif-text-muted uif-mt-2">If keys are ready, generate snippet, paste in <code>rad/config/sys.inc.php</code>, then run <strong>Test Current Runtime Settings</strong>.</div>
        </div>
    </div>
<?php } ?>

<?php if ($snippet !== '') { ?>
    <div class="uif-card uif-shadow-sm uif-mb-3">
        <div class="uif-card-body">
            <div class="uif-flex uif-justify-between uif-items-center uif-mb-2">
                <h3 class="rad-h6 rad-mb-0">Generated auth snippet</h3>
                <button type="button" class="uif-btn uif-btn-sm uif-btn-outline-primary" id="copy_sso_snippet_btn">Copy Snippet</button>
            </div>
            <div class="uif-alert uif-alert-warning uif-text-sm">Paste this under the top-level array in <code>rad/config/sys.inc.php</code>. Then reload app and run test.</div>
            <pre class="uif-bg-surface uif-border uif-rounded uif-p-3 uif-text-sm" style="white-space:pre-wrap;" id="sso_generated_snippet"><?php echo htmlspecialchars($snippet); ?></pre>
            <div class="uif-text-sm uif-text-success uif-mt-2 uif-hidden" id="copy_sso_snippet_feedback">Snippet copied to clipboard.</div>
        </div>
    </div>
<?php } ?>

<?php if (is_array($report)) {
    $items = $report['items'] ?? [];
    $summary = $report['summary'] ?? ['ok' => 0, 'warning' => 0, 'error' => 0];
    ?>
    <div class="uif-card uif-shadow-sm">
        <div class="uif-card-body">
            <h3 class="rad-h6 uif-mb-3">Runtime test results (<code><?php echo htmlspecialchars((string)($report['role'] ?? 'disabled')); ?></code>)</h3>
            <div class="uif-form-grid-12 rad-grid rad-g-2 uif-mb-3">
                <div class="rad-col-md-4"><span class="uif-badge rad-bg-success">OK: <?php echo (int)($summary['ok'] ?? 0); ?></span></div>
                <div class="rad-col-md-4"><span class="uif-badge rad-bg-warning rad-text-dark">Warnings: <?php echo (int)($summary['warning'] ?? 0); ?></span></div>
                <div class="rad-col-md-4"><span class="uif-badge rad-bg-danger">Errors: <?php echo (int)($summary['error'] ?? 0); ?></span></div>
            </div>
            <div class="uif-table-scroll">
                <table class="uif-table rad-table-sm rad-table-hover rad-align-middle">
                    <thead class="rad-table-head">
                    <tr>
                        <th>Status</th>
                        <th>Check</th>
                        <th>Details</th>
                    </tr>
                    </thead>
                    <tbody>
                    <?php foreach ($items as $row) {
                        $status = (string)($row['status'] ?? 'ok');
                        $badge = 'success';
                        if ($status === 'warning') {
                            $badge = 'warning text-dark';
                        } elseif ($status === 'error') {
                            $badge = 'danger';
                        }
                        ?>
                        <tr>
                            <td><span class="uif-badge rad-bg-<?php echo $badge; ?>"><?php echo strtoupper(htmlspecialchars($status)); ?></span></td>
                            <td><?php echo htmlspecialchars((string)($row['label'] ?? '')); ?></td>
                            <td><?php echo htmlspecialchars((string)($row['message'] ?? '')); ?></td>
                        </tr>
                    <?php } ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
<?php } ?>

<script>
    (function () {
        var btn = document.getElementById('copy_sso_snippet_btn');
        var snippet = document.getElementById('sso_generated_snippet');
        var feedback = document.getElementById('copy_sso_snippet_feedback');
        if (!btn || !snippet) {
            return;
        }
        btn.addEventListener('click', function () {
            var text = snippet.textContent || '';
            if (!text) {
                return;
            }
            navigator.clipboard.writeText(text).then(function () {
                if (!feedback) {
                    return;
                }
                feedback.classList.remove('uif-hidden');
                window.setTimeout(function () {
                    feedback.classList.add('uif-hidden');
                }, 1800);
            }).catch(function () {
                btn.textContent = 'Copy failed';
                window.setTimeout(function () {
                    btn.textContent = 'Copy Snippet';
                }, 1800);
            });
        });
    })();
</script>
