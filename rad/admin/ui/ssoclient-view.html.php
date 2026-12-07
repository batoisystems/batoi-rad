<?php
$radAdminUrl = $this->runData['route']['rad_admin_url'] ?? '';
$clients = $this->runData['data']['sso_server_clients'] ?? [];
$summary = $this->runData['data']['sso_server_client_summary'] ?? [];
?>
<div class="uif-flex uif-flex-col rad-flex-lg-row uif-justify-between rad-align-items-lg-center uif-gap-3 uif-mb-3">
    <div>
        <h2 class="rad-h4 rad-mb-0">SSO Server Clients</h2>
        <div class="uif-text-muted uif-text-sm">Register client applications that can authenticate against this installation when <code>auth.sso_role</code> is set to <code>server</code>.</div>
    </div>
    <div class="rad-btn-group">
        <a href="<?php echo $radAdminUrl; ?>/ssoclient/add" class="uif-btn rad-btn-primary"><span class="rad-me-1" data-uif-icon="plus-circle" aria-hidden="true"></span>Add Client</a>
        <a href="<?php echo $radAdminUrl; ?>/sso/view" class="uif-btn uif-btn-outline-neutral">Back to SSO Providers</a>
    </div>
</div>

<div class="uif-form-grid-12 rad-grid rad-g-3 uif-mb-3">
    <div class="uif-col-6 rad-col-lg-3">
        <div class="uif-card uif-shadow-sm rad-h-full"><div class="uif-card-body"><div class="uif-text-muted uif-text-sm">Total Clients</div><div class="rad-h3 rad-mb-0"><?php echo (int)($summary['total'] ?? 0); ?></div></div></div>
    </div>
    <div class="uif-col-6 rad-col-lg-3">
        <div class="uif-card uif-shadow-sm rad-h-full"><div class="uif-card-body"><div class="uif-text-muted uif-text-sm">Active</div><div class="rad-h3 rad-mb-0 uif-text-success"><?php echo (int)($summary['active'] ?? 0); ?></div></div></div>
    </div>
    <div class="uif-col-6 rad-col-lg-3">
        <div class="uif-card uif-shadow-sm rad-h-full"><div class="uif-card-body"><div class="uif-text-muted uif-text-sm">Verify Only</div><div class="rad-h3 rad-mb-0 uif-text-muted"><?php echo (int)($summary['verify_only'] ?? 0); ?></div></div></div>
    </div>
    <div class="uif-col-6 rad-col-lg-3">
        <div class="uif-card uif-shadow-sm rad-h-full"><div class="uif-card-body"><div class="uif-text-muted uif-text-sm">Full Integration</div><div class="rad-h3 rad-mb-0 uif-text-primary"><?php echo (int)($summary['full_integration'] ?? 0); ?></div></div></div>
    </div>
</div>

<div class="uif-alert uif-alert-info uif-text-sm">
    <strong>How to use this:</strong> Create one client per consuming application. Share its <code>client_id</code> and <code>client_secret</code> with that application. Restrict every client to exact redirect URLs only.
</div>

<div class="uif-card uif-shadow-sm">
    <div class="uif-card-body uif-p-0">
        <div class="uif-table-scroll">
            <table class="uif-table rad-table-hover rad-mb-0 rad-align-middle">
                <thead class="rad-table-head">
                <tr>
                    <th>Client</th>
                    <th>Access Level</th>
                    <th>Redirect URIs</th>
                    <th>Status</th>
                    <th class="uif-text-right">Actions</th>
                </tr>
                </thead>
                <tbody>
                <?php if (empty($clients)) { ?>
                    <tr><td colspan="5" class="uif-text-center uif-text-muted uif-py-4">No SSO clients registered yet.</td></tr>
                <?php } ?>
                <?php foreach ($clients as $client) {
                    $clientId = (string)($client['client_id'] ?? '');
                    $redirectUris = $client['redirect_uris'] ?? [];
                    ?>
                    <tr>
                        <td>
                            <div class="rad-fw-semibold"><?php echo htmlspecialchars((string)($client['client_name'] ?? $clientId)); ?></div>
                            <div class="uif-text-sm uif-text-muted"><code><?php echo htmlspecialchars($clientId); ?></code></div>
                        </td>
                        <td>
                            <?php if (($client['allowed_level'] ?? 'verify_only') === 'full_integration') { ?>
                                <span class="uif-badge rad-bg-primary">Full Integration</span>
                                <div class="uif-text-sm uif-text-muted uif-mt-1">User profile and claims are available to client.</div>
                            <?php } else { ?>
                                <span class="uif-badge rad-bg-secondary">Verify Only</span>
                                <div class="uif-text-sm uif-text-muted uif-mt-1">Credential validation with limited identity data.</div>
                            <?php } ?>
                        </td>
                        <td class="uif-text-sm">
                            <?php if (empty($redirectUris)) { ?>
                                <span class="uif-text-danger">No redirect URI configured</span>
                            <?php } else { ?>
                                <?php foreach ($redirectUris as $uri) { ?>
                                    <div class="rad-text-break"><?php echo htmlspecialchars((string)$uri); ?></div>
                                <?php } ?>
                            <?php } ?>
                        </td>
                        <td>
                            <span class="uif-badge rad-bg-<?php echo ($client['status'] ?? 'active') === 'active' ? 'success' : 'secondary'; ?>">
                                <?php echo ($client['status'] ?? 'active') === 'active' ? 'Active' : 'Inactive'; ?>
                            </span>
                        </td>
                        <td class="uif-text-right">
                            <a class="uif-btn uif-btn-sm uif-btn-outline-primary" href="<?php echo $radAdminUrl; ?>/ssoclient/edit/<?php echo rawurlencode($clientId); ?>">Edit</a>
                            <form method="post" action="<?php echo $radAdminUrl; ?>/ssoclient/view" class="rad-d-inline">
                                <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($this->runData['request']->csrf_token); ?>">
                                <input type="hidden" name="action" value="toggle">
                                <input type="hidden" name="client_id" value="<?php echo htmlspecialchars($clientId); ?>">
                                <button class="uif-btn uif-btn-sm uif-btn-outline-neutral rad-ms-1" type="submit">
                                    <?php echo ($client['status'] ?? 'active') === 'active' ? 'Disable' : 'Enable'; ?>
                                </button>
                            </form>
                            <form method="post" action="<?php echo $radAdminUrl; ?>/ssoclient/view" class="rad-d-inline" onsubmit="return confirm('Remove this client registration?');">
                                <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($this->runData['request']->csrf_token); ?>">
                                <input type="hidden" name="action" value="delete">
                                <input type="hidden" name="client_id" value="<?php echo htmlspecialchars($clientId); ?>">
                                <button class="uif-btn uif-btn-sm uif-btn-outline-danger rad-ms-1" type="submit">Delete</button>
                            </form>
                        </td>
                    </tr>
                <?php } ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
