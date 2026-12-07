<?php
$presets = $this->runData['data']['presets'] ?? [];
$radAdminUrl = $this->runData['route']['rad_admin_url'] ?? '';
?>

<div class="uif-flex uif-justify-between uif-items-center uif-mb-3">
    <div>
        <!-- <h2 class="rad-h4 rad-mb-0">SSO Setup Wizard</h2> -->
        <div class="uif-text-muted uif-text-sm">Choose a provider to launch a guided configuration flow.</div>
    </div>
    <a href="<?php echo $radAdminUrl; ?>/sso/view" class="uif-btn uif-btn-outline-neutral">Back to Providers</a>
</div>

<div class="uif-form-grid-12 rad-grid rad-g-3 uif-mb-3">
    <?php foreach ($presets as $key => $preset) { ?>
        <div class="rad-col-md-6 rad-col-lg-4">
            <div class="uif-card uif-shadow-sm rad-h-full">
                <div class="uif-card-body uif-flex uif-flex-col">
                    <h3 class="rad-h6 uif-mb-1"><?php echo htmlspecialchars((string)($preset['label'] ?? ucfirst($key))); ?></h3>
                    <p class="uif-text-sm uif-text-muted uif-mb-3"><?php echo htmlspecialchars((string)($preset['description'] ?? '')); ?></p>
                    <div class="uif-alert rad-alert-light uif-border uif-text-sm uif-py-2">
                        This guided setup is designed for non-technical admins. Follow each step in order and copy values exactly.
                    </div>
                    <ul class="uif-text-sm uif-mb-3">
                        <?php foreach (($preset['instructions'] ?? []) as $instruction) { ?>
                            <li><?php echo htmlspecialchars((string)$instruction); ?></li>
                        <?php } ?>
                    </ul>
                    <?php
                    $resources = $preset['resources'] ?? [];
                    $docsUrl = (string)($resources['docs_url'] ?? '');
                    $videoUrl = (string)($resources['video_url'] ?? '');
                    ?>
                    <?php if ($docsUrl !== '' || $videoUrl !== '') { ?>
                        <div class="uif-flex uif-flex-wrap uif-gap-2 uif-mb-3">
                            <?php if ($docsUrl !== '') { ?>
                                <a href="<?php echo htmlspecialchars($docsUrl); ?>" class="uif-btn uif-btn-sm uif-btn-outline-primary" target="_blank" rel="noopener">Docs</a>
                            <?php } ?>
                            <?php if ($videoUrl !== '') { ?>
                                <a href="<?php echo htmlspecialchars($videoUrl); ?>" class="uif-btn uif-btn-sm uif-btn-outline-neutral" target="_blank" rel="noopener">Video</a>
                            <?php } ?>
                        </div>
                    <?php } ?>
                    <div class="rad-mt-auto">
                        <a href="<?php echo $radAdminUrl; ?>/sso/wizard?provider=<?php echo urlencode((string)$key); ?>" class="uif-btn rad-btn-primary uif-btn-sm">Start Wizard</a>
                    </div>
                </div>
            </div>
        </div>
    <?php } ?>
</div>

<div class="uif-card uif-shadow-sm">
    <div class="uif-card-body">
        <h3 class="rad-h6 uif-mb-2">Need full control?</h3>
        <p class="uif-text-sm uif-text-muted uif-mb-3">Use the advanced form when your provider requires non-standard parameters.</p>
        <a href="<?php echo $radAdminUrl; ?>/sso/add" class="uif-btn uif-btn-outline-primary uif-btn-sm">Open Advanced Setup</a>
    </div>
</div>
