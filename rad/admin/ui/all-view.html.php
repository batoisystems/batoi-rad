<?php
$sections = $this->runData['data']['admin_navigation'] ?? [];
unset($sections['Dashboard']);
$radAdminUrl = $this->runData['route']['rad_admin_url'];
$query = $this->runData['data']['directory_query'] ?? '';
$escape = static fn (string $value): string => htmlspecialchars($value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
$terms = preg_split('/\s+/u', mb_strtolower($query), -1, PREG_SPLIT_NO_EMPTY) ?: [];
$matches = 0;
foreach ($sections as $label => &$cards) {
    foreach ($cards as &$card) {
        $card['matches'] = true;
        $index = mb_strtolower($card['search']);
        foreach ($terms as $term) {
            if (!str_contains($index, $term)) {
                $card['matches'] = false;
                break;
            }
        }
        $matches += (int)$card['matches'];
    }
    unset($card);
}
unset($cards);
$categoryId = static fn (string $label): string => 'rad-directory-' . trim((string)preg_replace('/[^a-z0-9]+/', '-', strtolower($label)), '-');
$visible = static fn (array $cards): bool => in_array(true, array_column($cards, 'matches'), true);
?>

<div class="rad-admin-directory" data-rad-filter>
    <div class="uif-card rad-directory-search">
        <form action="<?php echo $escape($radAdminUrl . '/all/view'); ?>" method="get" role="search" aria-label="Admin directory">
            <label class="uif-label" for="all-admin-search">Search Admin pages</label>
            <div class="rad-directory-actions">
                <input type="search" class="uif-input" id="all-admin-search" name="q" maxlength="120"
                       placeholder="Try API keys, Monaco, or cron" value="<?php echo $escape($query); ?>" data-rad-filter-input>
                <button class="uif-btn rad-btn-primary" type="submit">Search</button>
                <a class="uif-btn uif-btn-outline-neutral" href="<?php echo $escape($radAdminUrl . '/all/view'); ?>"
                   data-rad-filter-clear<?php if ($query === '') { ?> hidden<?php } ?>>Clear search</a>
            </div>
            <p class="rad-directory-count uif-text-muted uif-text-sm" data-rad-filter-status role="status">
                <?php echo $matches ? number_format($matches) . ($matches === 1 ? ' result' : ' results') : 'No matching pages.'; ?>
            </p>
        </form>
        <nav class="rad-directory-index" aria-label="Directory categories" data-rad-filter-index<?php if (!$matches) { ?> hidden<?php } ?>>
            <?php foreach ($sections as $label => $cards) { ?>
                <a href="#<?php echo $escape($categoryId($label)); ?>" data-rad-filter-jump<?php if (!$visible($cards)) { ?> hidden<?php } ?>><?php echo $escape($label); ?></a>
            <?php } ?>
        </nav>
    </div>

    <div class="uif-card rad-directory-empty" data-rad-filter-empty<?php if ($matches) { ?> hidden<?php } ?>>
        <p>Try searching for a page name or task.</p>
    </div>

    <?php foreach ($sections as $label => $cards) { ?>
        <section class="uif-card rad-directory-section" id="<?php echo $escape($categoryId($label)); ?>"
                 data-rad-filter-group<?php if (!$visible($cards)) { ?> hidden<?php } ?>>
            <h2><?php echo $escape($label); ?></h2>
            <ul class="rad-list-unstyled rad-directory-links" role="list">
                <?php foreach ($cards as $card) {
                    $id = $categoryId($card['path']);
                ?>
                    <li class="rad-directory-card" data-rad-filter-item="<?php echo $escape($card['search']); ?>"<?php if (!$card['matches']) { ?> hidden<?php } ?>>
                        <span class="rad-directory-icon" data-uif-icon="<?php echo $escape($card['icon']); ?>" aria-hidden="true"></span>
                        <div>
                            <a class="rad-directory-link" href="<?php echo $escape($radAdminUrl . $card['path']); ?>"
                               aria-describedby="<?php echo $escape($id . '-description'); ?>"><?php echo $escape($card['label']); ?></a>
                            <p class="rad-directory-description" id="<?php echo $escape($id . '-description'); ?>"><?php echo $escape($card['description']); ?></p>
                        </div>
                        <span class="rad-directory-arrow" data-uif-icon="arrow-right" aria-hidden="true"></span>
                    </li>
                <?php } ?>
            </ul>
        </section>
    <?php } ?>
</div>
