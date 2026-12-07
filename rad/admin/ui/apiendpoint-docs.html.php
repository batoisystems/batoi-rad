<?php
$gatewayUrl = $this->runData['data']['gateway_url'];
$docs = $this->runData['data']['docs'];
$apiAccounts = $this->runData['data']['apis'];
$samplePayloads = $this->runData['data']['sample_payloads'] ?? [];
$systemCatalog = $this->runData['data']['system_catalog'] ?? ['tables' => [], 'services' => []];
$namedEndpoints = $this->runData['data']['named_endpoints'] ?? [];
$apiNavActive = 'docs';
include __DIR__ . '/apiendpoint-nav.partial.php';
?>

<div class="uif-card uif-mb-4 rad-border-0 uif-shadow-sm">
    <div class="uif-card-body uif-flex uif-flex-col rad-flex-lg-row uif-justify-between uif-gap-3">
        <div>
            <h4 class="uif-mb-1">API Reference</h4>
            <p class="rad-mb-0 uif-text-muted">Browse every routable microservicelet with example payloads and cURL commands. Use this as the contract for integrators.</p>
        </div>
        <div class="uif-flex uif-flex-wrap uif-gap-2">
            <a href="<?php echo $this->runData['route']['rad_admin_url']; ?>/apiendpoint/services" class="uif-btn uif-btn-outline-neutral uif-btn-sm">
                <span class="rad-me-1" data-uif-icon="collection" aria-hidden="true"></span>System Catalog
            </a>
            <a href="<?php echo $this->runData['route']['rad_admin_url']; ?>/apiendpoint/verify" class="uif-btn uif-btn-outline-neutral uif-btn-sm">
                <span class="rad-me-1" data-uif-icon="activity" aria-hidden="true"></span>Verify Payload
            </a>
        </div>
    </div>
</div>

<div class="uif-card uif-mb-4">
    <div class="uif-card-body">
        <div class="uif-flex uif-justify-between uif-items-center uif-flex-wrap uif-gap-3">
            <div>
                <h5 class="uif-card-title uif-mb-2">Gateway Endpoint</h5>
                <p class="rad-mb-0">All payloads must be posted to the gateway URL below in JSON format.</p>
            </div>
            <div class="uif-flex uif-flex-wrap uif-gap-2">
                <button type="button"
                    class="uif-btn uif-btn-outline-neutral uif-btn-sm copy-btn"
                    data-copy="<?php echo htmlspecialchars($gatewayUrl, ENT_QUOTES); ?>">
                    <span data-uif-icon="clipboard" aria-hidden="true"></span> Copy URL
                </button>
                <button type="button" class="uif-btn uif-btn-outline-neutral uif-btn-sm" id="expand-all">
                    <span data-uif-icon="maximize" aria-hidden="true"></span> Expand All
                </button>
                <button type="button" class="uif-btn uif-btn-outline-neutral uif-btn-sm" id="collapse-all">
                    <span data-uif-icon="minimize" aria-hidden="true"></span> Collapse All
                </button>
            </div>
        </div>
        <pre class="rad-mb-0 uif-mt-3"><code><?php echo htmlspecialchars($gatewayUrl); ?></code></pre>
    </div>
</div>

<div class="uif-card uif-mb-4">
    <div class="uif-card-body">
        <h5 class="uif-card-title uif-mb-3">API Types</h5>
        <p class="uif-mb-3 uif-text-muted">The gateway supports two flows. Pass <code>api_type</code> to choose the pipeline that should handle the payload.</p>
        <div class="uif-form-grid-12 rad-grid rad-g-3">
            <div class="rad-col-lg-6">
                <h6 class="rad-text-uppercase uif-text-sm uif-text-muted">Application API</h6>
                <p class="uif-text-sm uif-text-muted">Targets microservice routes/controllers. Requires <code>ms</code>, <code>route</code>, and optional <code>params</code>. For DYN microservicelets, <code>route</code> should be the route name (URL pattern: <code>/{ms_name}/{route_name}/...</code>, workspace: <code>/{workspace_slug_prefix}/{space_name}/{ms_name}/{route_name}/...</code>).</p>
                <pre class="rad-mb-0"><code><?php echo htmlspecialchars($samplePayloads['application'] ?? '{}'); ?></code></pre>
            </div>
            <div class="rad-col-lg-6">
                <h6 class="rad-text-uppercase uif-text-sm uif-text-muted">System API</h6>
                <p class="uif-text-sm uif-text-muted">Operates on whitelisted <code>s_</code> tables or configured service methods. Provide a <code>system</code> block describing the target.</p>
                <pre class="rad-mb-0"><code><?php echo htmlspecialchars($samplePayloads['system'] ?? '{}'); ?></code></pre>
            </div>
        </div>
    </div>
</div>

<div class="uif-card uif-mb-4">
    <div class="uif-card-body">
        <h5 class="uif-card-title uif-mb-3">System Target Catalog</h5>
        <p class="uif-text-muted">The System API pipeline only accepts the tables/services listed below. Use this list when composing payloads or registering named endpoints.</p>
        <div class="uif-form-grid-12 rad-grid rad-g-4">
            <div class="rad-col-lg-4">
                <h6 class="rad-text-uppercase uif-text-sm uif-text-muted">Whitelisted Tables</h6>
                <?php if (!empty($systemCatalog['tables'])) { ?>
                    <div class="uif-flex uif-flex-wrap uif-gap-2">
                        <?php foreach ($systemCatalog['tables'] as $table) { ?>
                            <span class="uif-badge rad-text-bg-light"><?php echo htmlspecialchars($table); ?></span>
                        <?php } ?>
                    </div>
                <?php } else { ?>
                    <p class="uif-text-muted rad-mb-0">No tables are currently whitelisted.</p>
                <?php } ?>
            </div>
            <div class="rad-col-lg-8">
                <h6 class="rad-text-uppercase uif-text-sm uif-text-muted">Service Presets</h6>
                <?php if (!empty($systemCatalog['services'])) { ?>
                    <div class="uif-table-scroll">
                        <table class="uif-table rad-table-sm rad-align-middle rad-mb-0">
                            <thead>
                                <tr>
                                    <th>Label</th>
                                    <th>Key</th>
                                    <th>Callable</th>
                                    <th>Args</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($systemCatalog['services'] as $service) { ?>
                                    <tr>
                                        <td><?php echo htmlspecialchars($service['label']); ?></td>
                                        <td><code><?php echo htmlspecialchars($service['key']); ?></code></td>
                                        <td><small><?php echo htmlspecialchars($service['callable']); ?></small></td>
                                        <td>
                                            <?php if (!empty($service['args_hint'])) { ?>
                                                <code><?php echo htmlspecialchars(implode(', ', $service['args_hint'])); ?></code>
                                            <?php } else { ?>
                                                <span class="uif-text-muted">—</span>
                                            <?php } ?>
                                        </td>
                                    </tr>
                                <?php } ?>
                            </tbody>
                        </table>
                    </div>
                <?php } else { ?>
                    <p class="uif-text-muted rad-mb-0">No service presets are available.</p>
                <?php } ?>
            </div>
        </div>
    </div>
</div>

<?php if (!empty($namedEndpoints)) { ?>
<div class="uif-card uif-mb-4">
    <div class="uif-card-body">
        <h5 class="uif-card-title uif-mb-3">Named Endpoints</h5>
        <p class="uif-text-muted">Include the slug as <code>endpoint</code> in your payload (optionally with <code>api_type</code>) to execute these curated routines.</p>
        <div class="uif-table-scroll">
            <table class="uif-table rad-table-sm rad-table-striped rad-mb-0 rad-align-middle">
                <thead>
                    <tr>
                        <th>Name</th>
                        <th>Slug</th>
                        <th>Type</th>
                        <th>Target</th>
                        <th>Description</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($namedEndpoints as $endpoint) { ?>
                        <tr>
                            <td><?php echo htmlspecialchars($endpoint['s_name']); ?></td>
                            <td><code><?php echo htmlspecialchars($endpoint['s_slug']); ?></code></td>
                            <td><?php echo htmlspecialchars($endpoint['s_type']); ?></td>
                            <td><?php echo htmlspecialchars($endpoint['s_target']); ?></td>
                            <td><small class="uif-text-muted"><?php echo htmlspecialchars($endpoint['s_description'] ?? ''); ?></small></td>
                        </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>
        <div class="uif-mt-3">
            <a href="<?php echo $this->runData['route']['rad_admin_url']; ?>/apiendpoint/endpoints" class="uif-btn uif-btn-outline-primary uif-btn-sm">
                <span class="rad-me-1" data-uif-icon="server" aria-hidden="true"></span>Manage Named Endpoints
            </a>
        </div>
    </div>
</div>
<?php } ?>

<?php if (!empty($apiAccounts)) { ?>
    <div class="uif-card uif-mb-4">
        <div class="uif-card-body">
            <div class="uif-flex uif-justify-between uif-items-center uif-mb-3">
                <h5 class="uif-card-title rad-mb-0">API Accounts</h5>
                <a href="<?php echo $this->runData['route']['rad_admin_url']; ?>/api/add" class="uif-btn uif-btn-outline-primary uif-btn-sm">
                    <span class="rad-me-1" data-uif-icon="plus-square" aria-hidden="true"></span>Add API
                </a>
            </div>
            <div class="uif-table-scroll">
                <table class="uif-table rad-table-striped rad-table-hover rad-table-sm rad-mb-0">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Name</th>
                            <th>API Key</th>
                            <th>Role Type</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($apiAccounts as $api) {
                            $roleType = 'NA';
                            ?>
                            <tr>
                                <td><?php echo $api['id']; ?></td>
                                <td><?php echo htmlspecialchars($api['s_name']); ?></td>
                                <td>
                                    <code><?php echo htmlspecialchars($api['s_identity']); ?></code>
                                    <button type="button"
                                        class="uif-btn uif-btn-outline-neutral uif-btn-sm copy-btn rad-ms-2"
                                        data-copy="<?php echo htmlspecialchars($api['s_identity'], ENT_QUOTES); ?>">
                                        <span data-uif-icon="clipboard" aria-hidden="true"></span>
                                    </button>
                                </td>
                                <td><?php echo htmlspecialchars($roleType); ?></td>
                            </tr>
                        <?php } ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
<?php } else { ?>
    <div class="uif-alert uif-alert-info">No API accounts available. Create one to obtain API keys and secrets.</div>
<?php } ?>

<?php if (empty($docs)) { ?>
    <div class="uif-alert uif-alert-warning">No microservicelets or routes available for documentation.</div>
<?php } ?>

<?php foreach ($docs as $doc) {
    $ms = $doc['microservice'];
    $routes = $doc['routes'];
    $msBodyId = 'ms-body-' . $ms['id'];
    ?>
    <div class="uif-card uif-mb-4">
        <div class="rad-card-header uif-flex uif-justify-between uif-items-start uif-flex-wrap uif-gap-2">
            <div>
                <h5 class="uif-mb-1"><?php echo htmlspecialchars($ms['s_name']); ?></h5>
                <div class="uif-text-muted uif-text-sm">
                    <?php echo strtoupper(htmlspecialchars($ms['s_type'])); ?> microservicelet
                    <?php if (!empty($ms['s_description'])) { ?>
                        · <?php echo htmlspecialchars($ms['s_description']); ?>
                    <?php } ?>
                </div>
            </div>
            <div class="uif-text-right">
                <?php $accessScope = (strtolower($ms['s_scope'] ?? '') === 'global') ? 'public' : 'private'; ?>
                <span class="uif-badge <?php echo $accessScope === 'public' ? 'rad-bg-success' : 'rad-bg-secondary'; ?>">
                    <?php echo ucfirst($accessScope); ?>
                </span>
                <div class="uif-text-sm uif-text-muted">Routes: <?php echo count($routes); ?></div>
                <button type="button"
                    class="uif-btn rad-btn-link uif-btn-sm uif-p-0 rad-ms-2 toggle-ms"
                    data-target="<?php echo $msBodyId; ?>">
                    <span class="toggle-label">Collapse</span>
                </button>
            </div>
        </div>
        <div class="uif-card-body docs-ms-body" data-ms-body="<?php echo $msBodyId; ?>" data-collapsed="false">
            <?php if (empty($routes)) { ?>
                <p class="uif-text-muted rad-mb-0">No routes defined for this microservicelet.</p>
            <?php } else { ?>
                <?php foreach ($routes as $index => $route) {
                    $sampleId = 'sample-' . $ms['id'] . '-' . $route['id'] . '-' . $index;
                    $curlId = 'curl-' . $ms['id'] . '-' . $route['id'] . '-' . $index;
                    $routeBodyId = 'route-body-' . $ms['id'] . '-' . $route['id'] . '-' . $index;
                    ?>
                    <div class="uif-border uif-rounded-lg uif-p-3 uif-mb-3 docs-route">
                        <div class="uif-flex uif-justify-between uif-items-start uif-flex-wrap uif-gap-2">
                            <div>
                                <h6 class="uif-mb-1"><?php echo htmlspecialchars($route['name']); ?></h6>
                                <?php if (!empty($route['description'])) { ?>
                                    <p class="uif-text-muted uif-text-sm uif-mb-2"><?php echo htmlspecialchars($route['description']); ?></p>
                                <?php } ?>
                            </div>
                            <div class="uif-text-right">
                                <span class="uif-badge uif-bg-surface rad-text-dark">Route #<?php echo $route['id']; ?></span>
                                <div>
                                    <button type="button"
                                        class="uif-btn rad-btn-link uif-btn-sm uif-p-0 toggle-route"
                                        data-target="<?php echo $routeBodyId; ?>">
                                        <span class="toggle-label">Collapse</span>
                                    </button>
                                </div>
                            </div>
                        </div>

                        <div class="docs-route-body uif-mt-3" data-route-body="<?php echo $routeBodyId; ?>" data-collapsed="false">
                            <div class="uif-mb-3">
                                <div class="uif-text-sm rad-text-uppercase uif-text-muted rad-fw-semibold uif-mb-1">Route Path</div>
                                <div class="uif-flex uif-items-center uif-gap-2 uif-flex-wrap">
                                    <code class="rad-mb-0"><?php echo htmlspecialchars($route['route_path']); ?></code>
                                    <button type="button"
                                        class="uif-btn uif-btn-outline-neutral uif-btn-sm copy-btn"
                                        data-copy="<?php echo htmlspecialchars($route['route_path'], ENT_QUOTES); ?>">
                                        <span data-uif-icon="clipboard" aria-hidden="true"></span> Copy
                                    </button>
                                </div>
                                <?php if (strtoupper($ms['s_type'] ?? '') === 'DYN') { ?>
                                    <?php
                                        $scope = strtolower($ms['s_scope'] ?? 'platform');
                                        $prefix = trim((string)($this->runData['config']['sys']['workspace_slug_prefix'] ?? ''), "/ \t\n\r\0\x0B");
                                        $pattern = $scope === 'workspace'
                                            ? '/' . ($prefix !== '' ? $prefix . '/' : '') . '{space_name}/' . ($ms['s_name'] ?? '{ms_name}') . '/{route_name}/...'
                                            : '/' . ($ms['s_name'] ?? '{ms_name}') . '/{route_name}/...';
                                    ?>
                                    <div class="uif-text-sm uif-text-muted uif-mt-1">DYN URL pattern: <code><?php echo htmlspecialchars($pattern); ?></code></div>
                                <?php } ?>
                            </div>

                            <?php
                                $permissionBindings = $route['permission_bindings'] ?? ['route' => [], 'microservice' => []];
                                $hasRouteBindings = !empty($permissionBindings['route']);
                                $hasMsBindings = !empty($permissionBindings['microservice']);
                            ?>
                            <?php if ($hasRouteBindings || $hasMsBindings) { ?>
                                <div class="uif-mb-3">
                                    <div class="uif-text-sm rad-text-uppercase uif-text-muted rad-fw-semibold uif-mb-1">Permission Bindings</div>
                                    <?php if ($hasRouteBindings) { ?>
                                        <p class="uif-text-sm uif-text-muted uif-mb-1">Route specific</p>
                                        <ul class="uif-text-sm rad-ps-3 uif-mb-2">
                                            <?php foreach ($permissionBindings['route'] as $binding) { ?>
                                                <li>
                                                    <?php echo htmlspecialchars($binding['role_name']); ?>
                                                    <span class="uif-text-muted">(<?php echo htmlspecialchars($binding['access_level']); ?>)</span>
                                                </li>
                                            <?php } ?>
                                        </ul>
                                    <?php } ?>
                                    <?php if ($hasMsBindings) { ?>
                                        <p class="uif-text-sm uif-text-muted uif-mb-1">Microservicelet defaults</p>
                                        <ul class="uif-text-sm rad-ps-3 rad-mb-0">
                                            <?php foreach ($permissionBindings['microservice'] as $binding) { ?>
                                                <li>
                                                    <?php echo htmlspecialchars($binding['role_name']); ?>
                                                    <span class="uif-text-muted">(<?php echo htmlspecialchars($binding['access_level']); ?>)</span>
                                                </li>
                                            <?php } ?>
                                        </ul>
                                    <?php } ?>
                                </div>
                            <?php } ?>

                            <?php if (!empty($route['definition'])) { ?>
                                <div class="uif-mb-3">
                                    <details>
                                        <summary class="uif-text-sm rad-text-uppercase uif-text-muted rad-fw-semibold uif-mb-2">Service Definition</summary>
                                        <pre class="rad-mb-0"><code><?php echo htmlspecialchars(json_encode($route['definition'], JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES)); ?></code></pre>
                                    </details>
                                </div>
                            <?php } ?>

                            <div class="uif-mb-3">
                                <div class="uif-text-sm rad-text-uppercase uif-text-muted rad-fw-semibold uif-mb-1">Sample Payload</div>
                                <pre class="uif-mb-2"><code id="<?php echo $sampleId; ?>"><?php echo htmlspecialchars($route['sample_payload']); ?></code></pre>
                                <button type="button"
                                    class="uif-btn uif-btn-outline-neutral uif-btn-sm copy-btn"
                                    data-copy="<?php echo htmlspecialchars($route['sample_payload'], ENT_QUOTES); ?>">
                                    <span data-uif-icon="clipboard" aria-hidden="true"></span> Copy JSON
                                </button>
                            </div>

                            <div>
                                <div class="uif-text-sm rad-text-uppercase uif-text-muted rad-fw-semibold uif-mb-1">cURL Example</div>
                                <pre class="uif-mb-2"><code id="<?php echo $curlId; ?>"><?php echo htmlspecialchars($route['curl_example']); ?></code></pre>
                                <button type="button"
                                    class="uif-btn uif-btn-outline-neutral uif-btn-sm copy-btn"
                                    data-copy="<?php echo htmlspecialchars($route['curl_example'], ENT_QUOTES); ?>">
                                    <span data-uif-icon="clipboard" aria-hidden="true"></span> Copy cURL
                                </button>
                            </div>
                        </div>
                    </div>
                <?php } ?>
            <?php } ?>
        </div>
    </div>
<?php } ?>

<script>
(function() {
    const buttons = document.querySelectorAll('.copy-btn');
    const expandAllBtn = document.getElementById('expand-all');
    const collapseAllBtn = document.getElementById('collapse-all');

    const copyText = (text) => {
        if (navigator.clipboard && window.isSecureContext) {
            return navigator.clipboard.writeText(text);
        }

        return new Promise((resolve, reject) => {
            const textarea = document.createElement('textarea');
            textarea.value = text;
            textarea.style.position = 'fixed';
            textarea.style.left = '-1000px';
            textarea.style.top = '-1000px';
            document.body.appendChild(textarea);
            textarea.focus();
            textarea.select();

            try {
                const successful = document.execCommand('copy');
                document.body.removeChild(textarea);
                if (successful) {
                    resolve();
                } else {
                    reject();
                }
            } catch (err) {
                document.body.removeChild(textarea);
                reject(err);
            }
        });
    };

    const showCopied = (btn) => {
        if (!btn.dataset.copyOriginal) {
            btn.dataset.copyOriginal = btn.innerHTML;
        }
        btn.classList.remove('uif-btn-outline-neutral');
        btn.classList.add('uif-btn-success');
        btn.innerHTML = '<span data-uif-icon="clipboard-check" aria-hidden="true"></span> Copied';
        setTimeout(() => {
            btn.classList.add('uif-btn-outline-neutral');
            btn.classList.remove('uif-btn-success');
            btn.innerHTML = btn.dataset.copyOriginal;
        }, 2000);
    };

    buttons.forEach((btn) => {
        btn.addEventListener('click', () => {
            const text = btn.getAttribute('data-copy') || '';
            if (!text) {
                return;
            }
            copyText(text)
                .then(() => showCopied(btn))
                .catch(() => showCopied(btn));
        });
    });

    const toggleSection = (body, collapsed, labelEl) => {
        if (!body) {
            return;
        }
        body.style.display = collapsed ? 'none' : '';
        body.dataset.collapsed = collapsed ? 'true' : 'false';
        if (labelEl) {
            labelEl.textContent = collapsed ? 'Expand' : 'Collapse';
        }
    };

    document.querySelectorAll('.toggle-ms').forEach((btn) => {
        btn.addEventListener('click', () => {
            const target = btn.getAttribute('data-target');
            const body = document.querySelector(`[data-ms-body="${target}"]`);
            const collapsed = body.dataset.collapsed === 'true' ? false : true;
            toggleSection(body, collapsed, btn.querySelector('.toggle-label'));
        });
    });

    document.querySelectorAll('.toggle-route').forEach((btn) => {
        btn.addEventListener('click', () => {
            const target = btn.getAttribute('data-target');
            const body = document.querySelector(`[data-route-body="${target}"]`);
            const collapsed = body.dataset.collapsed === 'true' ? false : true;
            toggleSection(body, collapsed, btn.querySelector('.toggle-label'));
        });
    });

    if (expandAllBtn) {
        expandAllBtn.addEventListener('click', () => {
            document.querySelectorAll('.docs-ms-body').forEach((body) => {
                const btn = document.querySelector(`.toggle-ms[data-target="${body.dataset.msBody}"] .toggle-label`);
                toggleSection(body, false, btn);
            });
            document.querySelectorAll('.docs-route-body').forEach((body) => {
                const btn = document.querySelector(`.toggle-route[data-target="${body.dataset.routeBody}"] .toggle-label`);
                toggleSection(body, false, btn);
            });
        });
    }

    if (collapseAllBtn) {
        collapseAllBtn.addEventListener('click', () => {
            document.querySelectorAll('.docs-ms-body').forEach((body) => {
                const btn = document.querySelector(`.toggle-ms[data-target="${body.dataset.msBody}"] .toggle-label`);
                toggleSection(body, true, btn);
            });
            document.querySelectorAll('.docs-route-body').forEach((body) => {
                const btn = document.querySelector(`.toggle-route[data-target="${body.dataset.routeBody}"] .toggle-label`);
                toggleSection(body, true, btn);
            });
        });
    }
})();
</script>
