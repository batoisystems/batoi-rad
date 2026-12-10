<?php
$gatewayUrl = $this->runData['data']['gateway_url'];
$apiAccounts = $this->runData['data']['apis'];
$msList = $this->runData['data']['ms'];
$samplePayloads = $this->runData['data']['sample_payloads'] ?? [];
$systemCatalog = $this->runData['data']['system_catalog'] ?? ['tables' => [], 'services' => []];
$namedEndpoints = $this->runData['data']['named_endpoints'] ?? [];
$filters = $this->runData['data']['filters'] ?? ['q' => '', 'status' => ''];
$stats = [
    ['label' => 'Microservicelets', 'value' => count($msList ?? []), 'icon' => 'org-chart'],
    ['label' => 'Routes', 'value' => count($this->runData['data']['routes'] ?? []), 'icon' => 'workflow-branch'],
    ['label' => 'API Accounts', 'value' => count($apiAccounts ?? []), 'icon' => 'key'],
    ['label' => 'Named Endpoints', 'value' => count($namedEndpoints ?? []), 'icon' => 'server'],
];
$apiNavActive = 'overview';
include __DIR__ . '/apiendpoint-nav.partial.php';
?>

<div class="uif-card uif-mb-4 rad-border-0 uif-shadow-sm rad-bg-gradient">
    <div class="uif-card-body">
        <div class="uif-flex uif-flex-col rad-flex-lg-row rad-align-items-lg-center uif-justify-between uif-gap-3">
            <div>
                <h4 class="uif-mb-1">RAD API Gateway</h4>
                <p class="rad-mb-0 uif-text-muted">Inspect the single /api surface, review allowed targets, and deploy named endpoints for repeatable integrations.</p>
            </div>
            <div class="uif-flex uif-flex-wrap uif-gap-2">
                <a href="<?php echo $this->runData['route']['rad_admin_url']; ?>/api/add" class="uif-btn rad-btn-primary uif-btn-sm">
                    <span class="rad-me-1" data-uif-icon="plus-circle" aria-hidden="true"></span>New API Key
                </a>
                <a href="<?php echo $this->runData['route']['rad_admin_url']; ?>/apiendpoint/verify" class="uif-btn uif-btn-outline-neutral uif-btn-sm rad-text-dark">
                    <span class="rad-me-1" data-uif-icon="activity" aria-hidden="true"></span>Send Test
                </a>
            </div>
        </div>
        <div class="uif-form-grid-12 rad-grid rad-g-3 uif-mt-2">
            <?php foreach ($stats as $stat) { ?>
                <div class="uif-col-6 rad-col-lg-3">
                    <div class="uif-border uif-rounded-lg uif-px-3 uif-py-2 uif-bg-elevated rad-h-full">
                        <div class="uif-text-muted uif-text-sm uif-flex uif-items-center uif-gap-1">
                            <span data-uif-icon="<?php echo htmlspecialchars($stat['icon'], ENT_QUOTES, 'UTF-8'); ?>" aria-hidden="true"></span>
                            <?php echo htmlspecialchars($stat['label']); ?>
                        </div>
                        <div class="rad-fs-4 rad-fw-semibold"><?php echo number_format($stat['value']); ?></div>
                    </div>
                </div>
            <?php } ?>
        </div>
    </div>
</div>

<div class="uif-card uif-mb-4">
    <div class="uif-card-body">
        <form class="uif-form-grid-12 rad-grid rad-g-3" method="get">
            <div class="rad-col-md-6">
                <label for="apiendpoint-view-q" class="uif-label uif-text-sm uif-text-muted">Search</label>
                <input id="apiendpoint-view-q" type="text" name="q" class="uif-input rad-form-control-sm" placeholder="Endpoint slug or description" value="<?php echo htmlspecialchars($filters['q']); ?>">
            </div>
            <div class="rad-col-md-3">
                <label for="apiendpoint-view-status" class="uif-label uif-text-sm uif-text-muted">Status</label>
                <select id="apiendpoint-view-status" name="status" class="uif-input rad-form-select-sm">
                    <option value="">All</option>
                    <option value="1" <?php echo $filters['status'] === '1' ? 'selected' : ''; ?>>Active</option>
                    <option value="2" <?php echo $filters['status'] === '2' ? 'selected' : ''; ?>>Archived</option>
                    <option value="3" <?php echo $filters['status'] === '3' ? 'selected' : ''; ?>>Suspended</option>
                </select>
            </div>
            <div class="rad-col-md-3 uif-flex uif-items-end uif-gap-2">
                <button type="submit" class="uif-btn rad-btn-primary uif-btn-sm"><span class="rad-me-1" data-uif-icon="filter" aria-hidden="true"></span>Apply</button>
                <?php if ($filters['q'] !== '' || $filters['status'] !== '') { ?>
                    <a href="<?php echo $this->runData['route']['rad_admin_url']; ?>/apiendpoint/view" class="uif-btn uif-btn-outline-neutral uif-btn-sm">Reset</a>
                <?php } ?>
            </div>
        </form>
    </div>
</div>

<div class="uif-card uif-mb-4">
    <div class="uif-card-body">
        <h5 class="uif-card-title uif-mb-3">Gateway URL</h5>
        <p class="rad-card-text">
            All API requests must be POSTed to <code><?php echo htmlspecialchars($gatewayUrl); ?></code> with the payload shown below.
        </p>
        <ul class="rad-mb-0">
            <li>Content-Type must be <code>application/json</code></li>
            <li>Include the API Key (<code>s_identity</code>) and the Security Key (API secret) inside the payload</li>
            <li>Use the <code>ms</code> and <code>route</code> keys to define which service should respond</li>
        </ul>
    </div>
</div>

<div class="uif-card uif-mb-4">
    <div class="uif-card-body">
        <h5 class="uif-card-title uif-mb-2">Named Endpoints (s_api_endpoint)</h5>
        <p class="uif-mb-1 uif-text-muted">
            Wrap frequently used system/service routines into reusable slugs. Add the slug as <code>endpoint</code> in any payload and the gateway will hydrate its definition automatically.
        </p>
        <p class="rad-mb-0">
            <span class="uif-badge rad-tone-primary rad-me-2"><?php echo count($namedEndpoints); ?></span>
            active definition<?php echo count($namedEndpoints) === 1 ? '' : 's'; ?> ready to call.
        </p>
    </div>
</div>

<div class="uif-card uif-mb-4">
    <div class="uif-card-body">
        <h5 class="uif-card-title uif-mb-3">Sample Payloads</h5>
        <p class="uif-text-muted">Set <code>api_type</code> to switch between application (microservice) and system (core tables & services) flows.</p>
        <div class="uif-form-grid-12 rad-grid rad-g-3">
            <div class="rad-col-lg-6">
                <h6 class="rad-text-uppercase uif-text-sm uif-text-muted">Application API</h6>
                <pre class="uif-mb-2"><code><?php echo htmlspecialchars($samplePayloads['application'] ?? '{}'); ?></code></pre>
            </div>
            <div class="rad-col-lg-6">
                <h6 class="rad-text-uppercase uif-text-sm uif-text-muted">System API</h6>
                <pre class="uif-mb-2"><code><?php echo htmlspecialchars($samplePayloads['system'] ?? '{}'); ?></code></pre>
            </div>
        </div>
        <small class="uif-text-muted">Security Key is the secret defined while creating the API account. It cannot be retrieved once saved.</small>
    </div>
</div>


<?php if (!empty($apiAccounts)) { ?>
    <div class="uif-card uif-mb-4">
        <div class="uif-card-body">
            <div class="uif-flex uif-justify-between uif-items-center uif-mb-2">
                <h5 class="uif-card-title rad-mb-0">API Accounts</h5>
                <div class="rad-btn-group">
                    <a href="<?php echo $this->runData['route']['rad_admin_url']; ?>/api/add" class="uif-btn rad-btn-primary uif-btn-sm">
                        <span class="rad-me-1" data-uif-icon="plus-circle" aria-hidden="true"></span>Add API Key
                    </a>
                    <a href="<?php print $this->runData['route']['rad_admin_url'];?>/api/view" class="uif-btn uif-btn-outline-neutral uif-btn-sm">
                        <span class="rad-me-1" data-uif-icon="key" aria-hidden="true"></span>Manage Keys
                    </a>
                    <a href="<?php echo $this->runData['route']['rad_admin_url']; ?>/apiendpoint/docs" class="uif-btn uif-btn-outline-neutral uif-btn-sm">
                        <span class="rad-me-1" data-uif-icon="book-open" aria-hidden="true"></span>API Docs
                    </a>
                    <a href="<?php echo $this->runData['route']['rad_admin_url']; ?>/apiendpoint/verify" class="uif-btn uif-btn-outline-neutral uif-btn-sm">
                        <span class="rad-me-1" data-uif-icon="activity" aria-hidden="true"></span>Verify Payload
                    </a>
                </div>
            </div>
            <div class="uif-table-scroll">
                <table class="uif-table rad-table-striped rad-table-hover rad-table-sm rad-mb-0">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Name</th>
                            <th>API Key</th>
                            <th>Role Type</th>
                            <th>Allowed IPs</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($apiAccounts as $api) { ?>
                            <tr>
                                <td><?php echo $api['id']; ?></td>
                                <td><?php echo htmlspecialchars($api['s_name']); ?></td>
                                <td><code><?php echo htmlspecialchars($api['s_identity']); ?></code></td>
                                <td>NA</td>
                                <td><?php echo !empty($api['s_access_ips']) ? htmlspecialchars($api['s_access_ips']) : 'NA'; ?></td>
                            </tr>
                        <?php } ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
<?php } else { ?>
    <div class="uif-alert uif-alert-warning">No API accounts exist yet. Create one to get API and security keys.</div>
<?php } ?>

<?php if (!empty($msList)) { ?>
    <div class="uif-card">
        <div class="uif-card-body">
            <h5 class="uif-card-title uif-mb-3">Available Microservicelet Targets</h5>
            <p class="uif-text-muted">
                Microservicelet names map to the <code>ms</code> property inside the payload and determine which services/routes are invoked.
            </p>
            <div class="uif-table-scroll">
                <table class="uif-table rad-table-bordered rad-table-hover rad-table-sm rad-mb-0">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Name</th>
                            <th>Type</th>
                            <th>Access Scope</th>
                            <th>Default Route ID</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($msList as $ms) { ?>
                            <tr>
                                <td><?php echo $ms['id']; ?></td>
                                <td><?php echo htmlspecialchars($ms['s_name']); ?></td>
                                <td>
                                    <?php echo htmlspecialchars($ms['s_type']); ?>
                                    <?php if (strtoupper($ms['s_type'] ?? '') === 'DYN') {
                                        $scope = strtolower($ms['s_scope'] ?? 'platform');
                                        $pattern = $scope === 'workspace'
                                            ? '/{space_slug}/' . ($ms['s_name'] ?? '{ms_name}') . '/{route_name}/...'
                                            : '/' . ($ms['s_name'] ?? '{ms_name}') . '/{route_name}/...';
                                    ?>
                                        <span class="rad-ms-1 uif-text-muted rad-d-inline-flex uif-items-center" title="DYN URL pattern: <?php echo htmlspecialchars($pattern, ENT_QUOTES); ?>">
                                            <span class="rad-align-middle" data-uif-icon="info" aria-hidden="true"></span>
                                        </span>
                                    <?php } ?>
                                </td>
                                <?php $accessScope = (strtolower($ms['s_scope'] ?? '') === 'global') ? 'public' : 'private'; ?>
                                <td><?php echo htmlspecialchars($accessScope); ?></td>
                                <td><?php echo $ms['s_default_route_id']; ?></td>
                            </tr>
                        <?php } ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
<?php } else { ?>
    <div class="uif-alert uif-alert-info uif-mt-3">No Microservicelets currently expose API-compatible routes.</div>
<?php } ?>
