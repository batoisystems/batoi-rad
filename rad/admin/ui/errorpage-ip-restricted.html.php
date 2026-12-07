<?php
$clientIp = $this->runData['route']['client_ip'] ?? '';
$radAdminUrl = $this->runData['route']['rad_admin_url'] ?? '/rad-admin';
?>
<style>
    body { background: #f8fafc; }
    .ip-card { max-width: 720px; }
</style>

<div class="rad-container rad-py-5">
    <div class="uif-form-grid-12 rad-grid uif-justify-center">
        <div class="rad-col-lg-7 ip-card">
            <div class="uif-card uif-shadow-sm rad-border-0">
                <div class="uif-card-body uif-p-4">
                    <div class="uif-flex uif-items-center uif-mb-3">
                        <div class="rad-me-3 uif-text-danger" style="font-size:1.5rem;"><span data-uif-icon="shield-lock" aria-hidden="true"></span></div>
                        <div>
                            <h1 class="rad-h4 rad-mb-0">Access Restricted</h1>
                            <div class="uif-text-muted">You are accessing from outside the trusted network.</div>
                        </div>
                    </div>
                    <div class="uif-alert uif-alert-warning">
                        <div class="rad-fw-semibold uif-mb-1">Why am I seeing this?</div>
                        <div class="uif-text-sm uif-text-muted">This RAD Admin instance only allows traffic from approved networks or VPN. Your request has been blocked for security.</div>
                    </div>
                    <dl class="uif-form-grid-12 rad-grid uif-text-sm uif-mb-4">
                        <dt class="rad-col-sm-4 uif-text-muted">Your IP</dt>
                        <dd class="rad-col-sm-8"><?php echo $clientIp ? htmlspecialchars($clientIp) : 'Unavailable'; ?></dd>
                        <dt class="rad-col-sm-4 uif-text-muted">Status</dt>
                        <dd class="rad-col-sm-8">403 Forbidden</dd>
                    </dl>
                    <div class="uif-flex uif-gap-2 uif-flex-wrap">
                        <a href="<?php echo htmlspecialchars($radAdminUrl); ?>/home/view" class="uif-btn uif-btn-outline-neutral">
                            <span class="rad-me-1" data-uif-icon="home" aria-hidden="true"></span>Home
                        </a>
                        <button class="uif-btn rad-btn-primary" onclick="location.reload();">
                            <span class="rad-me-1" data-uif-icon="repeat" aria-hidden="true"></span>Try again
                        </button>
                        <a href="mailto:office.corp@batoi.com" class="uif-btn rad-btn-link rad-text-decoration-none">
                            <span class="rad-me-1" data-uif-icon="mail" aria-hidden="true"></span>Contact administrator
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
