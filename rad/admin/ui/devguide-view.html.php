<?php
$links = $this->runData['data']['devguide_links'] ?? [];
?>

<div class="uif-form-grid-12 rad-grid rad-g-3">
    <?php foreach ($links as $card): ?>
        <div class="rad-col-md-6">
            <div class="uif-card rad-h-full">
                <div class="uif-card-body uif-flex uif-flex-col">
                    <div class="uif-flex uif-items-center uif-mb-2">
                        <span class="uif-badge uif-bg-surface rad-text-dark rad-me-2"><span data-uif-icon="<?php echo htmlspecialchars($card['icon'], ENT_QUOTES, 'UTF-8'); ?>" aria-hidden="true"></span></span>
                        <h2 class="rad-h6 rad-mb-0"><?php echo htmlspecialchars($card['title']); ?></h2>
                    </div>
                    <p class="uif-text-muted uif-text-sm uif-mb-3"><?php echo htmlspecialchars($card['desc']); ?></p>
                    <div class="rad-mt-auto">
                        <a class="uif-btn uif-btn-outline-primary uif-btn-sm" href="<?php echo htmlspecialchars($card['href']); ?>">Open</a>
                    </div>
                </div>
            </div>
        </div>
    <?php endforeach; ?>
</div>
