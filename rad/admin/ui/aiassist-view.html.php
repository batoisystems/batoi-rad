<?php
$microservices = $this->runData['data']['microservices'] ?? [];
$routes = $this->runData['data']['routes'] ?? [];
$controllers = $this->runData['data']['controllers'] ?? [];
$upgrades = $this->runData['data']['upgrades'] ?? [];
$templates = $this->runData['data']['templates'] ?? [];
$initialPrompt = $this->runData['data']['initial_prompt'] ?? '';
$contextTitle = $this->runData['data']['context_title'] ?? '';
$contextUrlFromNav = $this->runData['data']['context_url'] ?? '';

$contextUrl = $this->runData['route']['rad_admin_url'] . '/aiassist/context';
$chatUrl = $this->runData['route']['rad_admin_url'] . '/aiassist/chat';

$summaryCards = [
    ['label' => 'Microservicelets', 'value' => count($microservices), 'icon' => 'org-chart', 'caption' => 'Active RAD modules'],
    ['label' => 'Routes', 'value' => count($routes), 'icon' => 'workflow-branch', 'caption' => 'Endpoints ready for context'],
    ['label' => 'Controllers', 'value' => count($controllers), 'icon' => 'cpu', 'caption' => 'Business logic units'],
    ['label' => 'Templates', 'value' => count($templates), 'icon' => 'file-code', 'caption' => 'Theme snippets'],
];

$promptPresets = [
    'Explain how this controller validates user input.',
    'Summarize what this route does and list dependencies.',
    'Draft PHPUnit tests for this controller based on attached code.',
    'Suggest performance improvements for the selected microservice.',
];

$recentControllers = array_slice($controllers, 0, 5);
?>

<div class="uif-form-grid-12 rad-grid rad-g-3 uif-mb-3">
    <?php foreach ($summaryCards as $card) { ?>
        <div class="rad-col-sm-6 rad-col-lg-3">
            <div class="uif-card uif-shadow-sm rad-border-0 rad-h-full">
                <div class="uif-card-body">
                    <div class="uif-flex uif-items-center uif-gap-3">
                        <span class="uif-text-primary rad-display-6"><span data-uif-icon="<?php echo htmlspecialchars($card['icon'], ENT_QUOTES, 'UTF-8'); ?>" aria-hidden="true"></span></span>
                        <div>
                            <div class="rad-fs-4 rad-fw-semibold"><?php echo number_format($card['value']); ?></div>
                            <div class="uif-text-sm uif-text-muted rad-text-uppercase"><?php echo htmlspecialchars($card['label']); ?></div>
                            <div class="uif-text-muted uif-text-sm"><?php echo htmlspecialchars($card['caption']); ?></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    <?php } ?>
</div>

<?php if ($contextTitle !== '' || $contextUrlFromNav !== '') { ?>
<div class="uif-alert uif-alert-info rad-border-0 uif-shadow-sm">
    <div class="rad-fw-semibold uif-mb-1">Opened from current RAD Admin context</div>
    <?php if ($contextTitle !== '') { ?>
        <div class="uif-text-sm uif-mb-1"><strong>Page:</strong> <?php echo htmlspecialchars($contextTitle); ?></div>
    <?php } ?>
    <?php if ($contextUrlFromNav !== '') { ?>
        <div class="uif-text-sm"><strong>URL:</strong> <a href="<?php echo htmlspecialchars($contextUrlFromNav); ?>"><?php echo htmlspecialchars($contextUrlFromNav); ?></a></div>
    <?php } ?>
</div>
<?php } ?>

<div class="uif-form-grid-12 rad-grid rad-g-3" id="ai-assist-app" data-context-url="<?php echo htmlspecialchars($contextUrl); ?>" data-chat-url="<?php echo htmlspecialchars($chatUrl); ?>">
    <div class="rad-col-lg-4">
        <div class="uif-card rad-h-full">
            <div class="rad-card-header uif-flex uif-justify-between uif-items-center">
                <div>
                    <h5 class="rad-mb-0">Batoi Intelligence Prompt</h5>
                    <small class="uif-text-muted">Describe what you need help with.</small>
                </div>
                <button class="uif-btn uif-btn-outline-primary uif-btn-sm" id="ai-run-btn">
                    <span class="rad-me-1" data-uif-icon="spark" aria-hidden="true"></span>Run Prompt
                </button>
            </div>
            <div class="uif-card-body">
                <div class="uif-mb-3">
                    <label class="uif-label">Prompt</label>
                    <textarea class="uif-input" id="ai-prompt" rows="10" placeholder="E.g., Explain how this route handles input validation..."><?php echo htmlspecialchars($initialPrompt); ?></textarea>
                </div>
                <div>
                    <label class="uif-label">Attached Context</label>
                    <div id="ai-attachments" class="uif-border uif-rounded uif-p-2" style="min-height: 120px;">
                        <div class="uif-text-muted uif-text-sm" id="ai-attachments-empty">No context attached yet. Use the selectors on the right to add code or metadata.</div>
                    </div>
                </div>
                <hr>
                <div>
                    <label class="uif-label">Prompt Templates</label>
                    <div class="uif-flex uif-flex-col uif-gap-2">
                        <?php foreach ($promptPresets as $prompt) { ?>
                            <button type="button" class="uif-btn uif-btn-outline-neutral uif-btn-sm uif-text-left" data-ai-prompt="<?php echo htmlspecialchars($prompt); ?>">
                                <span class="rad-me-1" data-uif-icon="spark" aria-hidden="true"></span><?php echo htmlspecialchars($prompt); ?>
                            </button>
                        <?php } ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="rad-col-lg-4">
        <div class="uif-card rad-h-full">
            <div class="rad-card-header">
                <h5 class="rad-mb-0">Context Library</h5>
            </div>
            <div class="uif-card-body">
                <div class="uif-mb-3">
                    <label class="uif-label">Microservicelet</label>
                    <div class="uif-input-group">
                        <select class="uif-input" data-context-select="microservice">
                            <option value="">Select microservice...</option>
                            <?php foreach ($microservices as $ms): ?>
                                <option value="<?php echo htmlspecialchars($ms['id']); ?>">
                                    <?php echo htmlspecialchars($ms['s_name'] ?? ''); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                        <button class="uif-btn uif-btn-outline-neutral" data-context-add="microservice">Attach</button>
                    </div>
                </div>
                <div class="uif-mb-3">
                    <label class="uif-label">Route</label>
                    <div class="uif-input-group">
                        <select class="uif-input" data-context-select="route">
                            <option value="">Select route...</option>
                            <?php foreach ($routes as $route): ?>
                                <?php
                                    $routeLabel = trim(($route['s_name'] ?? '') . ' — ' . ($route['ms_name'] ?? ''));
                                ?>
                                <option value="<?php echo htmlspecialchars($route['id']); ?>">
                                    <?php echo htmlspecialchars($routeLabel); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                        <button class="uif-btn uif-btn-outline-neutral" data-context-add="route">Attach</button>
                    </div>
                </div>
                <div class="uif-mb-3">
                    <label class="uif-label">Controller</label>
                    <div class="uif-input-group">
                        <select class="uif-input" data-context-select="controller">
                            <option value="">Select controller...</option>
                            <?php foreach ($controllers as $controller): ?>
                                <?php
                                    $controllerLabel = trim(($controller['s_name'] ?? '') . ' — ' . ($controller['ms_name'] ?? ''));
                                ?>
                                <option value="<?php echo htmlspecialchars($controller['id']); ?>">
                                    <?php echo htmlspecialchars($controllerLabel); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                        <button class="uif-btn uif-btn-outline-neutral" data-context-add="controller">Attach</button>
                    </div>
                </div>
                <div class="uif-mb-3">
                    <label class="uif-label">Upgrade Script</label>
                    <div class="uif-input-group">
                        <select class="uif-input" data-context-select="upgrade">
                            <option value="">Select upgrade...</option>
                            <?php foreach ($upgrades as $upgrade): ?>
                                <option value="<?php echo htmlspecialchars($upgrade); ?>"><?php echo htmlspecialchars($upgrade); ?></option>
                            <?php endforeach; ?>
                        </select>
                        <button class="uif-btn uif-btn-outline-neutral" data-context-add="upgrade">Attach</button>
                    </div>
                </div>
                <div class="uif-mb-3">
                    <label class="uif-label">Theme Template</label>
                    <div class="uif-input-group">
                        <select class="uif-input" data-context-select="theme">
                            <option value="">Select template...</option>
                            <?php foreach ($templates as $template): ?>
                                <option value="<?php echo htmlspecialchars($template); ?>"><?php echo htmlspecialchars($template); ?></option>
                            <?php endforeach; ?>
                        </select>
                        <button class="uif-btn uif-btn-outline-neutral" data-context-add="theme">Attach</button>
                    </div>
                </div>
                <?php if (!empty($recentControllers)) { ?>
                <div class="uif-mt-4">
                    <label class="uif-label">Recent Controllers</label>
                    <div class="rad-list-group rad-list-group-flush">
                        <?php foreach ($recentControllers as $controller) { ?>
                            <button type="button"
                                    class="rad-list-group-item rad-list-group-item-action uif-flex uif-justify-between uif-items-center"
                                    data-context-quick="controller"
                                    data-id="<?php echo htmlspecialchars($controller['id']); ?>">
                                <span><?php echo htmlspecialchars(($controller['s_name'] ?? '') . ' — ' . ($controller['ms_name'] ?? '')); ?></span>
                                <span class="uif-text-primary" data-uif-icon="plus-circle" aria-hidden="true"></span>
                            </button>
                        <?php } ?>
                    </div>
                </div>
                <?php } ?>
            </div>
        </div>
    </div>
    <div class="rad-col-lg-4">
        <div class="uif-card rad-h-full">
            <div class="rad-card-header uif-flex uif-justify-between uif-items-center">
                <div>
                    <h5 class="rad-mb-0">AI Response</h5>
                    <small class="uif-text-muted" id="ai-response-status">Idle</small>
                </div>
                <div class="rad-btn-group rad-btn-group-sm">
                    <button class="uif-btn uif-btn-outline-neutral" id="ai-copy-response"><span data-uif-icon="clipboard" aria-hidden="true"></span></button>
                    <button class="uif-btn uif-btn-outline-neutral" id="ai-clear-response"><span data-uif-icon="x-circle" aria-hidden="true"></span></button>
                </div>
            </div>
            <div class="uif-card-body">
                <pre class="rad-bg-dark rad-text-light uif-rounded uif-p-3 rad-h-full" id="ai-response" style="min-height: 320px; white-space: pre-wrap;"></pre>
            </div>
        </div>
    </div>
</div>

<div class="uif-card uif-mt-4">
            <div class="rad-card-header">
                <strong>How to use Batoi Intelligence</strong>
            </div>
            <div class="uif-card-body">
                <ol class="rad-mb-0 rad-ps-3">
                    <li class="uif-mb-2"><strong>Describe your goal</strong> in the Prompt Builder (left column). This can be a specific question (“Explain how this controller sanitizes input”) or an instruction (“Draft tests for this upgrade”).</li>
                    <li class="uif-mb-2"><strong>Attach relevant context</strong> using the selectors in the middle column. Pick microservices, routes, controllers, upgrades, or theme templates; each attachment includes code/metadata for the AI to reference.</li>
                    <li class="uif-mb-2"><strong>Run the request</strong> with “Run Prompt”. The response appears on the right; use the copy icon to reuse the snippet inside other editors.</li>
                    <li><strong>Iterate</strong>: adjust the prompt or add/remove attachments to refine the answer. Attachments are optional but help the AI stay accurate to your RAD assets.</li>
                </ol>
            </div>
        </div>
