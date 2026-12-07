<?php
$providers = $this->runData['data']['providers'] ?? [];
$summary = $this->runData['data']['summary'] ?? [];
$radAdminUrl = $this->runData['route']['rad_admin_url'] ?? '';
?>
<div class="uif-flex uif-flex-col rad-flex-lg-row uif-justify-between rad-align-items-lg-center uif-mb-3 uif-gap-3">
    <div>
        <!-- <h2 class="rad-h4 rad-mb-0">SSO Providers</h2> -->
        <div class="uif-text-muted uif-text-sm">Configure OIDC/OAuth providers used by login, then test each provider before enabling for users.</div>
    </div>
    <div class="rad-btn-group">
        <a href="<?php echo $radAdminUrl; ?>/sso/setup" class="uif-btn uif-btn-outline-primary"><span class="rad-me-1" data-uif-icon="wand" aria-hidden="true"></span>Setup Wizard</a>
        <a href="<?php echo $radAdminUrl; ?>/sso/configassistant" class="uif-btn uif-btn-outline-neutral"><span class="rad-me-1" data-uif-icon="file-code" aria-hidden="true"></span>Config Assistant</a>
        <a href="<?php echo $radAdminUrl; ?>/sso/add" class="uif-btn rad-btn-primary"><span class="rad-me-1" data-uif-icon="plus-circle" aria-hidden="true"></span>Add Provider</a>
        <a href="<?php echo $radAdminUrl; ?>/ssoclient/view" class="uif-btn uif-btn-outline-info"><span class="rad-me-1" data-uif-icon="workflow" aria-hidden="true"></span>SSO Server Clients</a>
        <a href="<?php echo $radAdminUrl; ?>/sso/issue" class="uif-btn uif-btn-outline-neutral"><span class="rad-me-1" data-uif-icon="log-in" aria-hidden="true"></span>Issue Assertion</a>
    </div>
</div>

<div class="uif-form-grid-12 rad-grid rad-g-3 uif-mb-3">
    <div class="uif-col-6 rad-col-lg-3">
        <div class="uif-card uif-shadow-sm rad-h-full">
            <div class="uif-card-body">
                <div class="uif-text-muted uif-text-sm">Total Providers</div>
                <div class="rad-h3 rad-mb-0"><?php echo (int)($summary['total'] ?? 0); ?></div>
            </div>
        </div>
    </div>
    <div class="uif-col-6 rad-col-lg-3">
        <div class="uif-card uif-shadow-sm rad-h-full">
            <div class="uif-card-body">
                <div class="uif-text-muted uif-text-sm">Active</div>
                <div class="rad-h3 rad-mb-0 uif-text-success"><?php echo (int)($summary['active'] ?? 0); ?></div>
            </div>
        </div>
    </div>
    <div class="uif-col-6 rad-col-lg-3">
        <div class="uif-card uif-shadow-sm rad-h-full">
            <div class="uif-card-body">
                <div class="uif-text-muted uif-text-sm">Inactive</div>
                <div class="rad-h3 rad-mb-0 uif-text-muted"><?php echo (int)($summary['inactive'] ?? 0); ?></div>
            </div>
        </div>
    </div>
    <div class="uif-col-6 rad-col-lg-3">
        <div class="uif-card uif-shadow-sm rad-h-full">
            <div class="uif-card-body">
                <div class="uif-text-muted uif-text-sm">Needs Attention</div>
                <div class="rad-h3 rad-mb-0 uif-text-warning"><?php echo (int)($summary['needs_attention'] ?? 0); ?></div>
            </div>
        </div>
    </div>
</div>

<div class="uif-alert uif-alert-info uif-text-sm">
    <strong>Recommended setup:</strong> Add provider, confirm callback URL at the identity provider, test login from this page, then set status to <code>Active</code>.
</div>

<div class="uif-card uif-shadow-sm">
    <div class="uif-card-body uif-p-0">
        <div class="uif-table-scroll">
            <table class="uif-table rad-table-hover rad-mb-0 rad-align-middle">
                <thead class="rad-table-head">
                <tr>
                    <th>Name</th>
                    <th>Type</th>
                    <th>Callback</th>
                    <th>Readiness</th>
                    <th>Status</th>
                    <th class="uif-text-right">Actions</th>
                </tr>
                </thead>
                <tbody>
                <?php if (empty($providers)) { ?>
                    <tr><td colspan="6" class="uif-text-center uif-text-muted uif-py-4">No providers configured yet.</td></tr>
                <?php } ?>
                <?php foreach ($providers as $row) {
                    $diag = $row['_diagnostics'] ?? ['missing' => [], 'warnings' => []];
                    $urls = $row['_urls'] ?? ['callback_url' => '', 'init_url' => ''];
                    $hasIssues = !empty($diag['missing']) || !empty($diag['warnings']);
                    ?>
                    <tr>
                        <td>
                            <div class="rad-fw-semibold"><?php echo htmlspecialchars($row['s_provider_name'] ?? ''); ?></div>
                            <?php if (!empty($row['s_notes'])) { ?>
                                <div class="uif-text-sm uif-text-muted"><?php echo htmlspecialchars($row['s_notes']); ?></div>
                            <?php } ?>
                        </td>
                        <td><?php echo htmlspecialchars($row['type_label'] ?? ''); ?></td>
                        <td class="uif-text-sm uif-text-muted rad-text-break"><?php echo htmlspecialchars($urls['callback_url'] ?? ''); ?></td>
                        <td>
                            <?php if (!$hasIssues) { ?>
                                <span class="uif-badge rad-bg-success">Ready</span>
                            <?php } else { ?>
                                <span class="uif-badge rad-bg-warning rad-text-dark">Check</span>
                                <?php if (!empty($diag['missing'])) { ?>
                                    <div class="uif-text-sm uif-text-danger uif-mt-1">Missing: <?php echo htmlspecialchars(implode(', ', $diag['missing'])); ?></div>
                                <?php } ?>
                                <?php if (!empty($diag['warnings'])) { ?>
                                    <div class="uif-text-sm uif-text-muted uif-mt-1"><?php echo htmlspecialchars($diag['warnings'][0]); ?></div>
                                <?php } ?>
                            <?php } ?>
                        </td>
                        <td>
                            <span class="uif-badge rad-bg-<?php echo ($row['s_status'] ?? 'active') === 'inactive' ? 'secondary' : 'success'; ?>">
                                <?php echo htmlspecialchars($row['status_label'] ?? ''); ?>
                            </span>
                        </td>
                        <td class="uif-text-right">
                            <a class="uif-btn uif-btn-sm uif-btn-outline-primary" href="<?php echo $radAdminUrl; ?>/sso/manage/<?php echo (int)($row['id'] ?? 0); ?>">Manage</a>
                            <a class="uif-btn uif-btn-sm uif-btn-outline-neutral rad-ms-1" href="<?php echo $radAdminUrl; ?>/sso/edit/<?php echo (int)($row['id'] ?? 0); ?>">Edit</a>
                            <a class="uif-btn uif-btn-sm uif-btn-outline-success rad-ms-1" href="<?php echo htmlspecialchars($urls['init_url'] ?? ''); ?>" target="_blank" rel="noopener">Test</a>
                        </td>
                    </tr>
                <?php } ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
