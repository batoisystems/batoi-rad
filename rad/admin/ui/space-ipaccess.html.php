<?php
$space = $this->runData['data']['space'] ?? [];
$ipRule = $this->runData['data']['ip_access_rule'] ?? ['enabled' => false, 'raw' => ''];
$posted = $this->runData['request']->post ?? [];
$ipEnabled = isset($posted['ip_access_enabled']) ? !empty($posted['ip_access_enabled']) : !empty($ipRule['enabled']);
$ipRaw = isset($posted['ip_access_ips']) ? (string)$posted['ip_access_ips'] : (string)($ipRule['raw'] ?? '');
$detailUrl = $this->runData['route']['rad_admin_url'] . '/space/viewone/' . ($space['uid'] ?? '');
?>

<div class="uif-flex uif-justify-between uif-items-center uif-mb-3 uif-flex-wrap uif-gap-2">
    <a href="<?php echo htmlspecialchars($detailUrl, ENT_QUOTES); ?>" class="uif-btn uif-btn-outline-neutral">
        <span data-uif-icon="arrow-left" aria-hidden="true"></span> Back to Workspace
    </a>
</div>

<div class="uif-form-grid-12 rad-grid rad-g-4">
    <div class="rad-col-lg-8">
        <div class="uif-card uif-shadow-sm rad-border-0">
            <div class="rad-card-header uif-bg-elevated">
                <strong>Workspace IP Restriction</strong>
            </div>
            <div class="uif-card-body">
                <div class="uif-mb-3">
                    <div class="uif-text-sm uif-text-muted">Workspace</div>
                    <div class="rad-fw-semibold"><?php echo htmlspecialchars($space['s_name'] ?? '', ENT_QUOTES); ?></div>
                    <div class="uif-text-sm uif-text-muted">Slug: <?php echo htmlspecialchars($space['s_slug'] ?? '', ENT_QUOTES); ?></div>
                </div>

                <form method="post" action="<?php echo htmlspecialchars($this->runData['route']['url'], ENT_QUOTES); ?>">
                    <label class="uif-switch uif-mb-3">
                        <input type="checkbox" role="switch" id="ip_access_enabled" name="ip_access_enabled" value="1" <?php echo $ipEnabled ? 'checked' : ''; ?>>
                        <span class="uif-switch-track" aria-hidden="true"></span>
                        <span class="uif-switch-label">Enable workspace allowlist</span>
                    </label>
                    <div class="uif-mb-3">
                        <label for="ip_access_ips" class="uif-label">Allowed IPs</label>
                        <textarea class="uif-input" id="ip_access_ips" name="ip_access_ips" rows="6" placeholder="127.0.0.1&#10;::1&#10;203.0.113.10"><?php echo htmlspecialchars($ipRaw, ENT_QUOTES); ?></textarea>
                        <div class="rad-field-help">Use commas or new lines. Exact IPv4/IPv6 matches only.</div>
                    </div>
                    <div class="uif-flex uif-gap-2 uif-flex-wrap">
                        <button type="submit" class="uif-btn rad-btn-primary">Save IP Restriction</button>
                        <a href="<?php echo htmlspecialchars($detailUrl, ENT_QUOTES); ?>" class="uif-btn uif-btn-outline-neutral">Cancel</a>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <div class="rad-col-lg-4">
        <div class="uif-card uif-shadow-sm rad-border-0">
            <div class="rad-card-header uif-bg-elevated">
                <strong>Applies To</strong>
            </div>
            <div class="uif-card-body">
                <p class="uif-text-muted uif-text-sm uif-mb-2">Workspace-scoped DYN requests for this workspace.</p>
                <code>/{workspace_prefix}/<?php echo htmlspecialchars($space['s_slug'] ?? '{workspace_slug}', ENT_QUOTES); ?>/{ms_name}/...</code>
            </div>
        </div>
    </div>
</div>
