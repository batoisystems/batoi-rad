<?php
$config = $this->runData['data']['ai_config'] ?? [];
$providers = $config['providers'] ?? [];
$default = $config['default_provider'] ?? 'openai';
$profiles = $config['profiles'] ?? [];
$defaultProfile = $config['default_profile'] ?? 'general';
$defaultQuality = $config['default_quality'] ?? 'mini';
$fallbackQuality = $config['fallback_quality'] ?? 'full';
$providerDefinitions = $this->runData['data']['ai_provider_definitions'] ?? [];
$profileDefinitions = $this->runData['data']['ai_profile_definitions'] ?? [];
$qualityDefinitions = $this->runData['data']['ai_quality_definitions'] ?? [];
$radAdminUrl = $this->runData['route']['rad_admin_url'] ?? '';
?>
<div class="uif-card rad-border-0 uif-shadow-sm uif-mb-4">
    <div class="uif-card-body uif-flex uif-flex-col rad-flex-lg-row rad-align-items-lg-center uif-gap-3">
        <div>
            <h2 class="rad-h4 uif-mb-1">AI Settings</h2>
            <p class="uif-text-muted rad-mb-0">Configure runtime providers and the profile/quality routing used by the AI layers in <code>/rad/core/</code> and RAD Admin.</p>
        </div>
        <div class="rad-ms-lg-auto">
            <a href="<?php echo $radAdminUrl; ?>/aiconfig/view" class="uif-btn uif-btn-outline-neutral uif-btn-sm">
                <span class="rad-me-1" data-uif-icon="rotate-counter-clockwise" aria-hidden="true"></span>Reload Current Config
            </a>
        </div>
    </div>
</div>

<div class="uif-card rad-border-0 uif-shadow-sm uif-mb-4">
    <div class="rad-card-header uif-bg-elevated">
        <h3 class="rad-h6 rad-mb-0">Notes</h3>
    </div>
    <div class="uif-card-body">
        <ul class="uif-text-sm uif-mb-3">
            <li>Primary config file: <code>rad/config/ai-config.php</code>. This page writes that file.</li>
            <li>Fallback source: legacy <code>rad.config.php</code> <code>ai</code> settings when no dedicated AI config file exists.</li>
            <li>Keys are masked after save. Leave the API key field blank to keep the stored key.</li>
            <li>Profiles decide how the framework routes generic vs coding work. Quality decides whether the request uses the mini or full model.</li>
            <li>Provider execution is owned by Batoi AIF; RAD does not contain provider-specific clients.</li>
        </ul>
        <div class="uif-alert rad-alert-light uif-border uif-text-sm rad-mb-0">
            Additional providers become available only after their Batoi AIF provider adapters are installed.
        </div>
    </div>
</div>

<form method="post" action="<?php echo $radAdminUrl; ?>/aiconfig/view">
    <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($this->runData['request']->csrf_token); ?>">

    <div class="uif-card rad-border-0 uif-shadow-sm uif-mb-4">
        <div class="uif-card-body">
            <div class="uif-form-grid-12 rad-grid rad-g-3 uif-items-end uif-mb-3">
                <div class="rad-col-lg-4">
                    <label class="uif-label">Default Provider</label>
                    <select name="default_provider" class="uif-input">
                        <?php foreach ($providerDefinitions as $key => $definition) { ?>
                            <option value="<?php echo htmlspecialchars($key); ?>" <?php echo $default === $key ? 'selected' : ''; ?>>
                                <?php echo htmlspecialchars($definition['label']); ?>
                            </option>
                        <?php } ?>
                    </select>
                </div>
                <div class="rad-col-lg-8">
                    <div class="rad-field-help rad-mt-0">
                        This is the provider fallback when a profile does not explicitly choose one.
                    </div>
                </div>
            </div>
            <div class="uif-form-grid-12 rad-grid rad-g-3 uif-items-end">
                <div class="rad-col-lg-4">
                    <label class="uif-label">Default Profile</label>
                    <select name="default_profile" class="uif-input">
                        <?php foreach ($profileDefinitions as $key => $definition) { ?>
                            <option value="<?php echo htmlspecialchars($key); ?>" <?php echo $defaultProfile === $key ? 'selected' : ''; ?>>
                                <?php echo htmlspecialchars($definition['label']); ?>
                            </option>
                        <?php } ?>
                    </select>
                </div>
                <div class="rad-col-lg-4">
                    <label class="uif-label">Default Quality</label>
                    <select name="default_quality" class="uif-input">
                        <?php foreach ($qualityDefinitions as $key => $definition) { ?>
                            <option value="<?php echo htmlspecialchars($key); ?>" <?php echo $defaultQuality === $key ? 'selected' : ''; ?>>
                                <?php echo htmlspecialchars($definition['label']); ?>
                            </option>
                        <?php } ?>
                    </select>
                </div>
                <div class="rad-col-lg-4">
                    <label class="uif-label">Fallback Quality</label>
                    <select name="fallback_quality" class="uif-input">
                        <?php foreach ($qualityDefinitions as $key => $definition) { ?>
                            <option value="<?php echo htmlspecialchars($key); ?>" <?php echo $fallbackQuality === $key ? 'selected' : ''; ?>>
                                <?php echo htmlspecialchars($definition['label']); ?>
                            </option>
                        <?php } ?>
                    </select>
                </div>
            </div>
        </div>
    </div>

    <?php foreach ($profileDefinitions as $key => $definition) {
        $profile = $profiles[$key] ?? [];
        $prefix = 'profile_' . $key . '_';
        $profileDefaultQuality = $profile['default_quality'] ?? $defaultQuality;
        $profileFallbackQuality = $profile['fallback_quality'] ?? $fallbackQuality;
        $qualityModels = $profile['quality_models'] ?? [];
        $miniModel = $qualityModels['mini']['model'] ?? ($profile['model'] ?? '');
        $fullModel = $qualityModels['full']['model'] ?? ($profile['fallback_model'] ?? '');
    ?>
    <div class="uif-card rad-border-0 uif-shadow-sm uif-mb-3">
        <div class="rad-card-header uif-bg-elevated">
            <h3 class="rad-h6 uif-mb-1"><?php echo htmlspecialchars($definition['label']); ?> Profile</h3>
            <div class="uif-text-muted uif-text-sm"><?php echo htmlspecialchars($definition['summary']); ?></div>
        </div>
        <div class="uif-card-body">
            <div class="uif-form-grid-12 rad-grid rad-g-3">
                <div class="rad-col-md-4">
                    <label class="uif-label">Provider</label>
                    <select name="<?php echo htmlspecialchars($prefix); ?>provider" class="uif-input">
                        <?php foreach ($providerDefinitions as $providerKey => $providerDefinition) { ?>
                            <option value="<?php echo htmlspecialchars($providerKey); ?>" <?php echo (($profile['provider'] ?? $default) === $providerKey) ? 'selected' : ''; ?>>
                                <?php echo htmlspecialchars($providerDefinition['label']); ?>
                            </option>
                        <?php } ?>
                    </select>
                </div>
                <div class="rad-col-md-4">
                    <label class="uif-label">Endpoint Type</label>
                    <select name="<?php echo htmlspecialchars($prefix); ?>endpoint_type" class="uif-input">
                        <option value="responses" <?php echo (($profile['endpoint_type'] ?? 'responses') === 'responses') ? 'selected' : ''; ?>>Responses</option>
                        <option value="chat" <?php echo (($profile['endpoint_type'] ?? 'responses') === 'chat') ? 'selected' : ''; ?>>Chat Completions</option>
                    </select>
                </div>
                <div class="rad-col-md-4">
                    <label class="uif-label">Timeout (s)</label>
                    <input
                        type="number"
                        class="uif-input"
                        name="<?php echo htmlspecialchars($prefix); ?>timeout"
                        value="<?php echo htmlspecialchars((string)($profile['timeout'] ?? 45)); ?>"
                        min="1"
                        max="240"
                    >
                </div>
                <div class="rad-col-md-8">
                    <label class="uif-label">Endpoint</label>
                    <input
                        type="text"
                        class="uif-input"
                        name="<?php echo htmlspecialchars($prefix); ?>endpoint"
                        value="<?php echo htmlspecialchars($profile['endpoint'] ?? ''); ?>"
                    >
                </div>
                <div class="rad-col-md-4">
                    <label class="uif-label">Max Tokens</label>
                    <input
                        type="number"
                        class="uif-input"
                        name="<?php echo htmlspecialchars($prefix); ?>max_tokens"
                        value="<?php echo htmlspecialchars((string)($profile['max_tokens'] ?? $definition['default_max_tokens'])); ?>"
                        min="1"
                        max="32000"
                    >
                </div>
                <div class="rad-col-md-3">
                    <label class="uif-label">Default Quality</label>
                    <select name="<?php echo htmlspecialchars($prefix); ?>default_quality" class="uif-input">
                        <?php foreach ($qualityDefinitions as $qualityKey => $qualityDefinition) { ?>
                            <option value="<?php echo htmlspecialchars($qualityKey); ?>" <?php echo $profileDefaultQuality === $qualityKey ? 'selected' : ''; ?>>
                                <?php echo htmlspecialchars($qualityDefinition['label']); ?>
                            </option>
                        <?php } ?>
                    </select>
                </div>
                <div class="rad-col-md-3">
                    <label class="uif-label">Fallback Quality</label>
                    <select name="<?php echo htmlspecialchars($prefix); ?>fallback_quality" class="uif-input">
                        <?php foreach ($qualityDefinitions as $qualityKey => $qualityDefinition) { ?>
                            <option value="<?php echo htmlspecialchars($qualityKey); ?>" <?php echo $profileFallbackQuality === $qualityKey ? 'selected' : ''; ?>>
                                <?php echo htmlspecialchars($qualityDefinition['label']); ?>
                            </option>
                        <?php } ?>
                    </select>
                </div>
                <div class="rad-col-md-3">
                    <label class="uif-label">Mini Model</label>
                    <input
                        type="text"
                        class="uif-input"
                        name="<?php echo htmlspecialchars($prefix); ?>mini_model"
                        value="<?php echo htmlspecialchars($miniModel); ?>"
                        placeholder="gpt-5.4-mini"
                    >
                </div>
                <div class="rad-col-md-3">
                    <label class="uif-label">Full Model</label>
                    <input
                        type="text"
                        class="uif-input"
                        name="<?php echo htmlspecialchars($prefix); ?>full_model"
                        value="<?php echo htmlspecialchars($fullModel); ?>"
                        placeholder="gpt-5.4"
                    >
                </div>
            </div>
        </div>
    </div>
    <?php } ?>

    <?php foreach ($providerDefinitions as $key => $definition) {
        $provider = $providers[$key] ?? [];
        $advancedFields = $definition['advanced_fields'] ?? [];
    ?>
    <div class="uif-card rad-border-0 uif-shadow-sm uif-mb-3">
        <div class="rad-card-header uif-bg-elevated uif-flex uif-flex-col rad-flex-lg-row uif-justify-between uif-gap-2">
            <div>
                <h3 class="rad-h6 uif-mb-1"><?php echo htmlspecialchars($definition['label']); ?></h3>
                <div class="uif-text-muted uif-text-sm"><?php echo htmlspecialchars($definition['summary'] ?? ''); ?></div>
            </div>
            <div class="uif-text-sm uif-text-muted">
                <?php foreach (($definition['capabilities'] ?? []) as $capability) { ?>
                    <span class="uif-badge rad-rounded-pill rad-text-bg-light uif-border"><?php echo htmlspecialchars($capability); ?></span>
                <?php } ?>
            </div>
        </div>
        <div class="uif-card-body">
            <?php if (!empty($definition['notes'])) { ?>
                <div class="uif-alert uif-alert-warning uif-py-2 uif-text-sm"><?php echo htmlspecialchars($definition['notes']); ?></div>
            <?php } ?>
            <div class="uif-form-grid-12 rad-grid rad-g-3">
                <div class="rad-col-md-4">
                    <label class="uif-label">API Key</label>
                    <input
                        type="password"
                        class="uif-input"
                        name="<?php echo htmlspecialchars($key); ?>_api_key"
                        value="<?php echo htmlspecialchars($provider['api_key'] ?? ''); ?>"
                        placeholder="Leave blank to keep current key"
                    >
                </div>
                <div class="rad-col-md-4">
                    <label class="uif-label">Model</label>
                    <input
                        type="text"
                        class="uif-input"
                        name="<?php echo htmlspecialchars($key); ?>_model"
                        value="<?php echo htmlspecialchars($provider['model'] ?? ''); ?>"
                    >
                </div>
                <div class="rad-col-md-4">
                    <label class="uif-label">Timeout (s)</label>
                    <input
                        type="number"
                        class="uif-input"
                        name="<?php echo htmlspecialchars($key); ?>_timeout"
                        value="<?php echo htmlspecialchars((string)($provider['timeout'] ?? 60)); ?>"
                        min="1"
                        max="240"
                    >
                </div>
                <div class="uif-col-12">
                    <label class="uif-label">Endpoint</label>
                    <input
                        type="text"
                        class="uif-input"
                        name="<?php echo htmlspecialchars($key); ?>_endpoint"
                        value="<?php echo htmlspecialchars($provider['endpoint'] ?? ''); ?>"
                    >
                    <div class="rad-field-help">Use the vendor default unless you are targeting a proxy or vendor-specific resource URL.</div>
                </div>

                <?php if (!empty($advancedFields)) { ?>
                <div class="uif-col-12">
                    <div class="rad-border-top rad-pt-3 uif-mt-2">
                        <div class="uif-text-sm uif-text-muted uif-mb-3">Advanced provider-specific settings</div>
                        <div class="uif-form-grid-12 rad-grid rad-g-3">
                            <?php foreach ($advancedFields as $field => $fieldMeta) { ?>
                                <div class="rad-col-md-6 rad-col-xl-3">
                                    <label class="uif-label"><?php echo htmlspecialchars($fieldMeta['label'] ?? $field); ?></label>
                                    <input
                                        type="text"
                                        class="uif-input"
                                        name="<?php echo htmlspecialchars($key . '_' . $field); ?>"
                                        value="<?php echo htmlspecialchars($provider[$field] ?? ''); ?>"
                                        placeholder="<?php echo htmlspecialchars($fieldMeta['placeholder'] ?? ''); ?>"
                                    >
                                </div>
                            <?php } ?>
                        </div>
                    </div>
                </div>
                <?php } ?>
            </div>
        </div>
    </div>
    <?php } ?>

    <div class="uif-text-right uif-mb-4">
        <button type="submit" class="uif-btn rad-btn-primary">Save AI Settings</button>
    </div>
</form>
