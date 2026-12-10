<?php
$radAdminUrl = $this->runData['route']['rad_admin_url'] ?? '';
$client = $this->runData['data']['client'] ?? [];
$generated = (string)($this->runData['data']['generated_client_secret'] ?? '');
$clientId = (string)($client['client_id'] ?? '');
$redirectUrisText = implode("\n", $client['redirect_uris'] ?? []);
?>
<div class="uif-flex uif-flex-col rad-flex-lg-row uif-justify-between rad-align-items-lg-center uif-gap-3 uif-mb-3">
    <div>
        <h2 class="rad-h4 rad-mb-0">Edit SSO Server Client</h2>
        <div class="uif-text-muted uif-text-sm">Update trusted redirect URLs, access level, and status for this client registration.</div>
    </div>
    <a href="<?php echo $radAdminUrl; ?>/ssoclient/view" class="uif-btn uif-btn-outline-neutral">Back to Clients</a>
</div>

<?php if ($generated !== '') { ?>
    <div class="uif-alert uif-alert-warning">
        <div class="rad-fw-semibold uif-mb-2">Copy this client secret now</div>
        <code class="rad-d-block uif-p-2 uif-bg-surface uif-border uif-rounded"><?php echo htmlspecialchars($generated); ?></code>
        <div class="uif-text-sm uif-mt-2">This value is shown only once. Update the consuming application immediately.</div>
    </div>
<?php } ?>

<div class="uif-form-grid-12 rad-grid rad-g-3 uif-mb-3">
    <div class="rad-col-lg-8">
        <div class="uif-card uif-shadow-sm">
            <div class="uif-card-body">
                <form data-rad-validation method="post" action="<?php echo $radAdminUrl; ?>/ssoclient/edit/<?php echo rawurlencode($clientId); ?>">
                    <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($this->runData['request']->csrf_token); ?>">
                    <input type="hidden" name="action" value="save">

                    <div class="uif-form-grid-12 rad-grid rad-g-3">
                        <div class="rad-col-md-6">
                            <label for="ssoclient-edit-client_name" class="uif-label">Client Name</label>
                            <input id="ssoclient-edit-client_name" type="text" class="uif-input" name="client_name" value="<?php echo htmlspecialchars((string)($client['client_name'] ?? '')); ?>" required>
                        </div>
                        <div class="rad-col-md-6">
                            <label class="uif-label">Client ID</label>
                            <input type="text" class="uif-input" value="<?php echo htmlspecialchars($clientId); ?>" disabled>
                            <div class="rad-field-help">Client ID is fixed after creation to avoid broken integrations.</div>
                        </div>

                        <div class="rad-col-md-6">
                            <label for="ssoclient-edit-allowed_level" class="uif-label">Access Level</label>
                            <select id="ssoclient-edit-allowed_level" class="uif-input" name="allowed_level">
                                <option value="verify_only" <?php echo (($client['allowed_level'] ?? 'verify_only') === 'verify_only') ? 'selected' : ''; ?>>Verify Only (credential validation)</option>
                                <option value="full_integration" <?php echo (($client['allowed_level'] ?? '') === 'full_integration') ? 'selected' : ''; ?>>Full Integration (all user claims)</option>
                            </select>
                        </div>
                        <div class="rad-col-md-6">
                            <label for="ssoclient-edit-status" class="uif-label">Status</label>
                            <select id="ssoclient-edit-status" class="uif-input" name="status">
                                <option value="active" <?php echo (($client['status'] ?? 'active') === 'active') ? 'selected' : ''; ?>>Active</option>
                                <option value="inactive" <?php echo (($client['status'] ?? '') === 'inactive') ? 'selected' : ''; ?>>Inactive</option>
                            </select>
                        </div>

                        <div class="uif-col-12">
                            <label for="ssoclient-edit-redirect_uris_text" class="uif-label">Redirect URI(s)</label>
                            <textarea id="ssoclient-edit-redirect_uris_text" class="uif-input" name="redirect_uris_text" rows="5" required><?php echo htmlspecialchars($redirectUrisText); ?></textarea>
                            <div class="rad-field-help">One exact URL per line. Any mismatch is blocked during authorize request.</div>
                        </div>

                        <div class="uif-col-12">
                            <label for="ssoclient-edit-client_secret" class="uif-label">Set New Secret (optional)</label>
                            <input id="ssoclient-edit-client_secret" type="text" class="uif-input" name="client_secret" value="">
                            <div class="rad-field-help">Leave blank to keep current secret. If set, this replaces the old secret immediately.</div>
                        </div>

                        <div class="uif-col-12">
                            <label for="ssoclient-edit-notes" class="uif-label">Notes</label>
                            <input id="ssoclient-edit-notes" type="text" class="uif-input" name="notes" value="<?php echo htmlspecialchars((string)($client['notes'] ?? '')); ?>">
                        </div>
                    </div>

                    <div class="uif-mt-4 uif-flex uif-gap-2">
                        <button type="submit" class="uif-btn rad-btn-primary">Save Changes</button>
                        <a href="<?php echo $radAdminUrl; ?>/ssoclient/view" class="uif-btn uif-btn-outline-neutral">Cancel</a>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <div class="rad-col-lg-4">
        <div class="uif-card uif-shadow-sm">
            <div class="uif-card-body">
                <h3 class="rad-h6">Security Actions</h3>
                <p class="uif-text-sm uif-text-muted">Rotate secret if a client credential is exposed or when applying periodic credential hygiene.</p>
                <form data-rad-validation method="post" action="<?php echo $radAdminUrl; ?>/ssoclient/edit/<?php echo rawurlencode($clientId); ?>">
                    <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($this->runData['request']->csrf_token); ?>">
                    <input type="hidden" name="action" value="rotate_secret">
                    <button type="submit" class="uif-btn uif-btn-outline-warning uif-w-full" onclick="return confirm('Rotate client secret now? Existing integrations must be updated immediately.');">Rotate Secret</button>
                </form>
            </div>
        </div>
    </div>
</div>
