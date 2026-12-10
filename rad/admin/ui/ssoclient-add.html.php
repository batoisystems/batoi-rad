<?php
$radAdminUrl = $this->runData['route']['rad_admin_url'] ?? '';
$form = $this->runData['data']['form'] ?? [];
$generated = (string)($this->runData['data']['generated_client_secret'] ?? '');
?>
<div class="uif-flex uif-flex-col rad-flex-lg-row uif-justify-between rad-align-items-lg-center uif-gap-3 uif-mb-3">
    <div>
        <h2 class="rad-h4 rad-mb-0">Add SSO Server Client</h2>
        <div class="uif-text-muted uif-text-sm">This creates a trusted client application that can use this installation as an SSO server.</div>
    </div>
    <a href="<?php echo $radAdminUrl; ?>/ssoclient/view" class="uif-btn uif-btn-outline-neutral">Back to Clients</a>
</div>

<?php if ($generated !== '') { ?>
    <div class="uif-alert uif-alert-warning">
        <div class="rad-fw-semibold uif-mb-2">Copy this client secret now</div>
        <code class="rad-d-block uif-p-2 uif-bg-surface uif-border uif-rounded"><?php echo htmlspecialchars($generated); ?></code>
        <div class="uif-text-sm uif-mt-2">For security reasons this value is not shown again after you leave this page.</div>
    </div>
<?php } ?>

<div class="uif-card uif-shadow-sm uif-mb-3">
    <div class="uif-card-body">
        <h3 class="rad-h6">Simple setup steps</h3>
        <ol class="uif-text-sm rad-mb-0">
            <li>Create a unique <strong>Client ID</strong> (example: <code>batoi-subdomain-app</code>).</li>
            <li>Paste the client app callback URL(s), one per line.</li>
            <li>Choose access level:
                <span class="uif-text-muted">Verify Only for login verification, Full Integration if the client should receive all user profile claims.</span>
            </li>
            <li>Save and securely share the generated secret with that client application.</li>
        </ol>
    </div>
</div>

<div class="uif-card uif-shadow-sm">
    <div class="uif-card-body">
        <form data-rad-validation method="post" action="<?php echo $radAdminUrl; ?>/ssoclient/add">
            <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($this->runData['request']->csrf_token); ?>">

            <div class="uif-form-grid-12 rad-grid rad-g-3">
                <div class="rad-col-md-6">
                    <label for="ssoclient-add-client_name" class="uif-label">Client Name</label>
                    <input id="ssoclient-add-client_name" type="text" class="uif-input" name="client_name" value="<?php echo htmlspecialchars((string)($form['client_name'] ?? '')); ?>" required>
                    <div class="rad-field-help">Human-friendly label for admins, for example: <em>Batoi Subdomain Login</em>.</div>
                </div>
                <div class="rad-col-md-6">
                    <label for="ssoclient-add-client_id" class="uif-label">Client ID</label>
                    <input id="ssoclient-add-client_id" type="text" class="uif-input" name="client_id" value="<?php echo htmlspecialchars((string)($form['client_id'] ?? '')); ?>" required>
                    <div class="rad-field-help">Stable technical identifier. Allowed characters: letters, numbers, dot, dash, underscore.</div>
                </div>

                <div class="rad-col-md-6">
                    <label for="ssoclient-add-allowed_level" class="uif-label">Access Level</label>
                    <select id="ssoclient-add-allowed_level" class="uif-input" name="allowed_level">
                        <option value="verify_only" <?php echo (($form['allowed_level'] ?? 'verify_only') === 'verify_only') ? 'selected' : ''; ?>>Verify Only (credential validation)</option>
                        <option value="full_integration" <?php echo (($form['allowed_level'] ?? '') === 'full_integration') ? 'selected' : ''; ?>>Full Integration (all user claims)</option>
                    </select>
                    <div class="rad-field-help">Use <strong>Verify Only</strong> for external domains. Use <strong>Full Integration</strong> for trusted internal apps.</div>
                </div>
                <div class="rad-col-md-6">
                    <label for="ssoclient-add-status" class="uif-label">Initial Status</label>
                    <select id="ssoclient-add-status" class="uif-input" name="status">
                        <option value="active" <?php echo (($form['status'] ?? 'active') === 'active') ? 'selected' : ''; ?>>Active</option>
                        <option value="inactive" <?php echo (($form['status'] ?? '') === 'inactive') ? 'selected' : ''; ?>>Inactive</option>
                    </select>
                    <div class="rad-field-help">Inactive clients cannot authenticate until enabled.</div>
                </div>

                <div class="uif-col-12">
                    <label for="ssoclient-add-redirect_uris_text" class="uif-label">Redirect URI(s)</label>
                    <textarea id="ssoclient-add-redirect_uris_text" class="uif-input" name="redirect_uris_text" rows="4" required><?php echo htmlspecialchars((string)($form['redirect_uris_text'] ?? '')); ?></textarea>
                    <div class="rad-field-help">Enter one exact HTTPS callback URL per line. The server rejects redirects not listed here.</div>
                </div>

                <div class="rad-col-md-6">
                    <label for="ssoclient-add-client_secret" class="uif-label">Client Secret (optional)</label>
                    <input id="ssoclient-add-client_secret" type="text" class="uif-input" name="client_secret" value="">
                    <div class="rad-field-help">Leave blank to auto-generate a strong secret.</div>
                </div>
                <div class="rad-col-md-6">
                    <label for="ssoclient-add-notes" class="uif-label">Notes</label>
                    <input id="ssoclient-add-notes" type="text" class="uif-input" name="notes" value="<?php echo htmlspecialchars((string)($form['notes'] ?? '')); ?>">
                    <div class="rad-field-help">Optional context such as owner/team or environment.</div>
                </div>
            </div>

            <div class="uif-mt-4 uif-flex uif-gap-2">
                <button type="submit" class="uif-btn rad-btn-primary">Register Client</button>
                <a href="<?php echo $radAdminUrl; ?>/ssoclient/view" class="uif-btn uif-btn-outline-neutral">Cancel</a>
            </div>
        </form>
    </div>
</div>
