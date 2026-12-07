<?php
$formSubmissionUrl = $this->runData['route']['url'];
$route = $this->runData['data']['route'];
$ms = $this->runData['data']['ms'];
$detailUrl = $this->runData['route']['rad_admin_url'] . '/route/detail/' . $route['uid'];
$microserviceUrl = $this->runData['route']['rad_admin_url'] . '/microservice/detail/' . $ms['uid'];
$routeListUrl = $this->runData['route']['rad_admin_url'] . '/route/view/' . $ms['uid'];
?>

<div class="uif-flex uif-justify-between uif-items-center uif-mb-3 uif-flex-wrap uif-gap-2">
    <a href="<?php echo htmlspecialchars($detailUrl); ?>" class="uif-btn uif-btn-outline-neutral">
        <span data-uif-icon="arrow-left" aria-hidden="true"></span> Back to Detail
    </a>
    <div class="rad-btn-group" role="group" aria-label="Route quick actions">
        <a href="<?php echo htmlspecialchars($routeListUrl); ?>" class="uif-btn uif-btn-outline-neutral">
            <span data-uif-icon="org-chart" aria-hidden="true"></span> All Routes
        </a>
        <a href="<?php echo htmlspecialchars($microserviceUrl); ?>" class="uif-btn uif-btn-outline-neutral">
            <span data-uif-icon="box" aria-hidden="true"></span> Microservicelet
        </a>
    </div>
</div>

<div class="uif-card uif-shadow-sm rad-border-0 uif-mb-4">
    <div class="uif-card-body">
        <div class="uif-flex uif-justify-between uif-items-start uif-flex-wrap uif-gap-3">
            <div>
                <div class="uif-text-muted uif-text-sm rad-text-uppercase uif-mb-1">Editing Route</div>
                <h2 class="rad-h4 uif-mb-1"><?php echo htmlspecialchars($route['s_name']); ?></h2>
                <p class="uif-text-muted uif-mb-2"><?php echo $route['s_description'] ? htmlspecialchars($route['s_description']) : 'No description provided yet.'; ?></p>
                <div class="uif-flex uif-flex-wrap uif-gap-2">
                    <span class="uif-badge uif-bg-surface rad-text-dark"><?php echo htmlspecialchars($ms['s_name']); ?></span>
                    <span class="uif-badge uif-bg-surface rad-text-dark"><?php echo htmlspecialchars($route['s_entity_scope'] ?? 'U'); ?></span>
                    <span class="uif-badge rad-bg-info-subtle uif-text-info">DYN</span>
                </div>
            </div>
            <div class="uif-text-right">
                <div class="uif-text-sm uif-text-muted">Route UID</div>
                <code><?php echo htmlspecialchars($route['uid']); ?></code>
                <div class="uif-text-sm uif-text-muted uif-mt-2">Microservicelet UID</div>
                <code><?php echo htmlspecialchars($ms['uid']); ?></code>
            </div>
        </div>
    </div>
</div>

<div class="uif-form-grid-12 rad-grid rad-g-4">
    <div class="rad-col-lg-8">
        <div class="uif-card uif-shadow-sm rad-border-0">
            <div class="rad-card-header uif-bg-elevated">
                <strong>Edit Route</strong>
            </div>
            <div class="uif-card-body">
                <form action="<?php print $formSubmissionUrl; ?>" method="post" class="needs-validation" novalidate>
                    <input type="hidden" name="ms_id" value="<?php echo htmlspecialchars($this->runData['route']['pathparts'][4]); ?>">
                    <input type="hidden" name="route_id" value="<?php echo htmlspecialchars($this->runData['route']['pathparts'][3]); ?>">

                    <div class="uif-mb-3">
                        <label for="s_name" class="uif-label">Route Name</label>
                        <input type="text" class="uif-input" name="s_name" id="s_name" value="<?php echo htmlspecialchars($route['s_name']); ?>" aria-required="true" required autocomplete="nope">
                        <div class="rad-invalid-feedback">The route name must be a single segment with letters, numbers, and dashes only.</div>
                        <div class="rad-field-help">Use a single URL segment. Spaces and slashes are removed automatically.</div>
                    </div>

                    <div class="uif-mb-3">
                        <label for="s_description" class="uif-label">Description</label>
                        <textarea class="uif-input" name="s_description" id="s_description" rows="4"><?php echo htmlspecialchars($route['s_description']); ?></textarea>
                        <div class="rad-field-help">Describe the user-facing or service purpose of this route.</div>
                    </div>

                    <div class="uif-mb-3">
                        <label for="s_entity_scope" class="uif-label">Entity Scope</label>
                        <select class="uif-input" name="s_entity_scope" id="s_entity_scope" aria-describedby="entityScopeHelp">
                            <option value="UA" <?php echo ($route['s_entity_scope'] == 'UA') ? 'selected': ''; ?>>Both User and API</option>
                            <option value="U" <?php echo ($route['s_entity_scope'] == 'U') ? 'selected': ''; ?>>User Only</option>
                            <option value="A" <?php echo ($route['s_entity_scope'] == 'A') ? 'selected': ''; ?>>API Only</option>
                        </select>
                        <div class="rad-field-help">Choose whether this route is available to users, APIs, or both.</div>
                    </div>

                    <div class="uif-mb-3">
                        <label for="s_service_definition" class="uif-label">Service Definition</label>
                        <textarea class="uif-input" name="s_service_definition" id="s_service_definition" rows="6"><?php echo htmlspecialchars($route['s_service_definition']); ?></textarea>
                        <div class="rad-field-help">For DYN routes, keep this minimal. Example: <code>{"method":"index"}</code>.</div>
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
                <strong>Route Notes</strong>
            </div>
            <div class="uif-card-body">
                <dl class="uif-form-grid-12 rad-grid rad-mb-0">
                    <dt class="rad-col-sm-5 uif-text-muted">Microservicelet</dt>
                    <dd class="rad-col-sm-7"><?php echo htmlspecialchars($ms['s_name']); ?></dd>
                    <dt class="rad-col-sm-5 uif-text-muted">Type</dt>
                    <dd class="rad-col-sm-7"><?php echo htmlspecialchars($ms['s_type'] ?? ''); ?></dd>
                    <dt class="rad-col-sm-5 uif-text-muted">Current Scope</dt>
                    <dd class="rad-col-sm-7"><?php echo htmlspecialchars($route['s_entity_scope'] ?? ''); ?></dd>
                </dl>
            </div>
        </div>

        <div class="uif-card uif-shadow-sm rad-border-0">
            <div class="rad-card-header uif-bg-elevated">
                <strong>Tips</strong>
            </div>
            <div class="uif-card-body">
                <ul class="rad-mb-0 rad-ps-3">
                    <li>Renaming a route will rename the related route files automatically using the active route key convention.</li>
                    <li>Keep service-definition JSON concise and valid. Broken JSON will block save.</li>
                    <li>Use route detail and permission bindings to review effective access after changing route behavior.</li>
                </ul>
            </div>
        </div>
    </div>
</div>
