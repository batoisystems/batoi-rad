<?php
$formSubmissionUrl = $this->runData['route']['url'];
$ms = $this->runData['data']['ms'];
$detailUrl = $this->runData['route']['rad_admin_url'] . '/microservice/detail/' . $ms['uid'];
$routeListUrl = $this->runData['route']['rad_admin_url'] . '/route/view/' . $ms['uid'];
$controllerListUrl = $this->runData['route']['rad_admin_url'] . '/controller/view/' . $ms['uid'];

$reservedTemplates = [
    'api.tpl.php',
    'home.tpl.php',
    'login.tpl.php',
    'maintenance.tpl.php',
    'register.tpl.php',
    'reset-password.tpl.php',
    'error-page.tpl.php'
];
$themeDirectoryPath = $this->runData['config']['dir']['theme'];
$allTemplates = array_filter(scandir($themeDirectoryPath), function($filename) use ($reservedTemplates) {
    return strpos($filename, '.tpl.php') !== false && !in_array($filename, $reservedTemplates, true);
});
$templateDropdown = '';
foreach ($allTemplates as $template) {
    $templateName = str_replace('.tpl.php', '', $template);
    $templateDropdown .= '<option value="' . htmlspecialchars($templateName, ENT_QUOTES) . '" ' . (($ms['s_tpl_name'] ?? '') === $templateName ? 'selected' : '') . '>' . htmlspecialchars($templateName) . '</option>';
}

$routes = $this->runData['db']->select('s_msroute', ['s_ms_id' => $ms['id']], true);
$routesDropdown = '';
foreach ($routes as $route) {
    $routesDropdown .= '<option value="' . (int)$route['id'] . '" ' . (($ms['s_default_route_id'] ?? null) == $route['id'] ? 'selected' : '') . '>' . htmlspecialchars($route['s_name']) . '</option>';
}
?>

<div class="uif-flex uif-justify-between uif-items-center uif-mb-3 uif-flex-wrap uif-gap-2">
    <a href="<?php echo htmlspecialchars($detailUrl); ?>" class="uif-btn uif-btn-outline-neutral">
        <span data-uif-icon="arrow-left" aria-hidden="true"></span> Back to Detail
    </a>
    <div class="rad-btn-group" role="group" aria-label="Microservicelet quick actions">
        <a href="<?php echo htmlspecialchars($routeListUrl); ?>" class="uif-btn uif-btn-outline-neutral">
            <span data-uif-icon="org-chart" aria-hidden="true"></span> Routes
        </a>
        <a href="<?php echo htmlspecialchars($controllerListUrl); ?>" class="uif-btn uif-btn-outline-neutral">
            <span data-uif-icon="columns" aria-hidden="true"></span> Controllers
        </a>
    </div>
</div>

<div class="uif-card uif-shadow-sm rad-border-0 uif-mb-4">
    <div class="uif-card-body">
        <div class="uif-flex uif-justify-between uif-items-start uif-flex-wrap uif-gap-3">
            <div>
                <div class="uif-text-muted uif-text-sm rad-text-uppercase uif-mb-1">Editing Microservicelet</div>
                <h2 class="rad-h4 uif-mb-1"><?php echo htmlspecialchars($ms['s_name']); ?></h2>
                <p class="uif-text-muted uif-mb-2"><?php echo $ms['s_description'] ? htmlspecialchars($ms['s_description']) : 'No description provided yet.'; ?></p>
                <div class="uif-flex uif-flex-wrap uif-gap-2">
                    <span class="uif-badge uif-bg-surface rad-text-dark"><?php echo htmlspecialchars($ms['s_type'] ?? ''); ?></span>
                    <span class="uif-badge uif-bg-surface rad-text-dark"><?php echo htmlspecialchars($ms['s_scope'] ?? 'platform'); ?></span>
                    <span class="uif-badge uif-bg-surface rad-text-dark"><?php echo htmlspecialchars($ms['s_tpl_name'] ?? ''); ?></span>
                </div>
            </div>
            <div class="uif-text-right">
                <div class="uif-text-sm uif-text-muted">UID</div>
                <code><?php echo htmlspecialchars($ms['uid']); ?></code>
                <div class="uif-text-sm uif-text-muted uif-mt-2">ID</div>
                <span class="rad-fw-semibold"><?php echo (int)$ms['id']; ?></span>
            </div>
        </div>
    </div>
</div>

<div class="uif-form-grid-12 rad-grid rad-g-4">
    <div class="rad-col-lg-8">
        <div class="uif-card uif-shadow-sm rad-border-0">
            <div class="rad-card-header uif-bg-elevated">
                <strong>Edit Microservicelet</strong>
            </div>
            <div class="uif-card-body">
                <form action="<?php print $formSubmissionUrl; ?>" method="post" class="needs-validation" novalidate>
                    <input type="hidden" name="ms_id" value="<?php echo (int)$ms['id']; ?>">

                    <div class="uif-mb-3">
                        <label for="s_name" class="uif-label">Microservicelet Name</label>
                        <input type="text" class="uif-input" name="s_name" id="s_name" value="<?php echo htmlspecialchars($ms['s_name']); ?>" aria-required="true" required autocomplete="nope">
                        <div class="rad-invalid-feedback">The microservicelet name must not use spaces or unsupported characters.</div>
                        <div class="rad-field-help">Use lowercase alphanumeric characters and dashes. Renaming changes the filesystem folder when permitted.</div>
                    </div>

                    <div class="uif-mb-3">
                        <label for="s_description" class="uif-label">Description</label>
                        <textarea class="uif-input" name="s_description" id="s_description" rows="4"><?php echo htmlspecialchars($ms['s_description']); ?></textarea>
                        <div class="rad-field-help">Summarize the purpose of this microservicelet for other admins.</div>
                    </div>

                    <input type="hidden" name="s_type" value="DYN">
                    <div class="uif-mb-3">
                        <label class="uif-label">Type</label>
                        <div class="rad-form-control-plaintext rad-fw-semibold">Dynamic Route (DYN)</div>
                        <div class="rad-field-help">DYN is the only supported microservicelet routing model.</div>
                    </div>

                    <div class="uif-mb-3">
                        <label for="s_scope" class="uif-label">Scope</label>
                        <select class="uif-input" name="s_scope" id="s_scope">
                            <option value="platform" <?php echo ($ms['s_scope'] ?? 'platform') === 'platform' ? 'selected' : ''; ?>>Platform</option>
                            <option value="workspace" <?php echo ($ms['s_scope'] ?? '') === 'workspace' ? 'selected' : ''; ?>>Workspace</option>
                            <option value="global" <?php echo ($ms['s_scope'] ?? '') === 'global' ? 'selected' : ''; ?>>Global</option>
                        </select>
                        <div class="rad-field-help">Platform = private non-SaaS, Workspace = SaaS, Global = public.</div>
                    </div>

                    <div class="uif-mb-3">
                        <label for="default_route" class="uif-label">Default Route</label>
                        <select class="uif-input" name="default_route" id="default_route" required>
                            <?php print $routesDropdown; ?>
                        </select>
                        <div class="rad-field-help">Used when the microservicelet URL is opened without an explicit route.</div>
                    </div>

                    <div class="uif-mb-3">
                        <label for="s_tpl_name" class="uif-label">Template</label>
                        <select class="uif-input" name="s_tpl_name" id="s_tpl_name">
                            <?php print $templateDropdown; ?>
                        </select>
                        <div class="rad-field-help">Select the theme template used for route rendering.</div>
                    </div>

                    <div class="uif-mb-3">
                        <label for="s_definition" class="uif-label">Definition (JSON)</label>
                        <textarea class="uif-input" name="s_definition" id="s_definition" rows="6"><?php echo htmlspecialchars($ms['s_definition']); ?></textarea>
                        <div class="rad-field-help">Advanced configuration only. Keep the JSON valid before saving.</div>
                    </div>

                    <div class="uif-flex uif-gap-2 uif-flex-wrap">
                        <button type="submit" class="uif-btn rad-btn-primary">
                            <span data-uif-icon="check-circle" aria-hidden="true"></span> Save Changes
                        </button>
                        <a href="<?php echo htmlspecialchars($detailUrl); ?>" class="uif-btn uif-btn-outline-neutral">Cancel</a>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <div class="rad-col-lg-4">
        <div class="uif-card uif-shadow-sm rad-border-0 uif-mb-4">
            <div class="rad-card-header uif-bg-elevated">
                <strong>Runtime Notes</strong>
            </div>
            <div class="uif-card-body">
                <dl class="uif-form-grid-12 rad-grid rad-mb-0">
                    <dt class="rad-col-sm-5 uif-text-muted">Type</dt>
                    <dd class="rad-col-sm-7"><?php echo htmlspecialchars($ms['s_type'] ?? ''); ?></dd>
                    <dt class="rad-col-sm-5 uif-text-muted">Scope</dt>
                    <dd class="rad-col-sm-7"><?php echo htmlspecialchars($ms['s_scope'] ?? 'platform'); ?></dd>
                    <dt class="rad-col-sm-5 uif-text-muted">Template</dt>
                    <dd class="rad-col-sm-7"><?php echo htmlspecialchars($ms['s_tpl_name'] ?? ''); ?></dd>
                    <dt class="rad-col-sm-5 uif-text-muted">Default Route</dt>
                    <dd class="rad-col-sm-7"><?php echo (int)($ms['s_default_route_id'] ?? 0); ?></dd>
                </dl>
            </div>
        </div>

        <div class="uif-card uif-shadow-sm rad-border-0">
            <div class="rad-card-header uif-bg-elevated">
                <strong>Tips</strong>
            </div>
            <div class="uif-card-body">
                <ul class="rad-mb-0 rad-ps-3">
                    <li>Rename only when needed. A rename affects the microservicelet folder and can impact linked code paths.</li>
                    <li>Keep scope aligned with your RAD App permission model: platform, workspace, or global.</li>
                    <li>Change type only when you understand the routing consequences for route keys and file naming.</li>
                </ul>
            </div>
        </div>
    </div>
</div>
