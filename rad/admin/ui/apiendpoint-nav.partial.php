<?php
$apiNavActive = $apiNavActive ?? 'overview';
$baseUrl = $this->runData['route']['rad_admin_url'] ?? '';
$tabs = [
    'overview' => [
        'label' => 'Overview',
        'icon' => 'home',
        'url' => $baseUrl . '/apiendpoint/view',
    ],
    'docs' => [
        'label' => 'Docs',
        'icon' => 'book-open',
        'url' => $baseUrl . '/apiendpoint/docs',
    ],
    'verify' => [
        'label' => 'Verify',
        'icon' => 'activity',
        'url' => $baseUrl . '/apiendpoint/verify',
    ],
    'endpoints' => [
        'label' => 'Named Endpoints',
        'icon' => 'server',
        'url' => $baseUrl . '/apiendpoint/endpoints',
    ],
    'catalog' => [
        'label' => 'System Catalog',
        'icon' => 'collection',
        'url' => $baseUrl . '/apiendpoint/services',
    ],
];
?>
<div class="uif-mb-4">
    <ul class="rad-navigation rad-tab-list uif-gap-2 uif-flex-wrap">
        <?php foreach ($tabs as $key => $tab) { ?>
            <li class="rad-nav-item">
                <a class="rad-nav-link <?php echo $apiNavActive === $key ? 'active' : ''; ?>" href="<?php echo htmlspecialchars($tab['url']); ?>">
                    <span data-uif-icon="<?php echo htmlspecialchars($tab['icon'], ENT_QUOTES, 'UTF-8'); ?>" class="rad-me-1" aria-hidden="true"></span><?php echo htmlspecialchars($tab['label']); ?>
                </a>
            </li>
        <?php } ?>
    </ul>
</div>
