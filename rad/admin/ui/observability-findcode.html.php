<?php
$query = $this->runData['data']['query'] ?? '';
$caseSensitive = !empty($this->runData['data']['case_sensitive']);
$scopes = $this->runData['data']['scopes'] ?? ['ms' => true, 'theme' => true, 'assets' => true];
$results = $this->runData['data']['results'] ?? [];
$stats = $this->runData['data']['stats'] ?? [];
$radAdminUrl = $this->runData['route']['rad_admin_url'] ?? '';

$highlightMatch = static function ($text, $query, $caseSensitive) {
    if ($query === '') {
        return htmlspecialchars($text, ENT_QUOTES, 'UTF-8');
    }
    $escaped = htmlspecialchars($text, ENT_QUOTES, 'UTF-8');
    $pattern = '/' . preg_quote($query, '/') . '/' . ($caseSensitive ? '' : 'i');
    return preg_replace($pattern, '<mark>$0</mark>', $escaped);
};

$formatDuration = static function ($ms) {
    if ($ms >= 1000) {
        return number_format($ms / 1000, 2) . 's';
    }
    return number_format($ms) . 'ms';
};
?>

<div class="uif-card rad-border-0 uif-shadow-sm uif-mb-4">
    <div class="uif-card-body uif-flex uif-flex-col rad-flex-lg-row uif-justify-between uif-gap-3">
        <div>
            <h4 class="uif-mb-1">Find Code</h4>
            <p class="rad-mb-0 uif-text-muted">Search across microservicelets, theme templates, and asset files. Results include direct edit links when available.</p>
        </div>
        <div class="uif-flex uif-flex-wrap uif-gap-2 uif-items-start">
            <a href="<?php echo $radAdminUrl; ?>/observability/findcode" class="uif-btn uif-btn-outline-neutral uif-btn-sm">Reset</a>
        </div>
    </div>
</div>

<div class="uif-card uif-mb-4">
    <div class="uif-card-body">
        <form method="get" class="uif-form-grid-12 rad-grid rad-g-3 uif-items-end">
            <div class="uif-col-12 rad-col-lg-6">
                <label for="observability-findcode-q" class="uif-label uif-text-sm uif-text-muted">Search query</label>
                <input id="observability-findcode-q" type="text" name="q" class="uif-input" placeholder="e.g. workspace_slug_prefix, data-binding, .uif-alert" value="<?php echo htmlspecialchars($query, ENT_QUOTES, 'UTF-8'); ?>">
            </div>
            <div class="uif-col-12 rad-col-lg-6">
                <label class="uif-label uif-text-sm uif-text-muted">Scope</label>
                <div class="uif-flex uif-flex-wrap uif-gap-3">
                    <div class="rad-form-check">
                        <input class="rad-form-check-input" type="checkbox" name="scope_ms" id="scope_ms" value="1" <?php echo !empty($scopes['ms']) ? 'checked' : ''; ?>>
                        <label class="rad-form-check-label" for="scope_ms">Microservicelets</label>
                    </div>
                    <div class="rad-form-check">
                        <input class="rad-form-check-input" type="checkbox" name="scope_theme" id="scope_theme" value="1" <?php echo !empty($scopes['theme']) ? 'checked' : ''; ?>>
                        <label class="rad-form-check-label" for="scope_theme">Theme templates</label>
                    </div>
                    <div class="rad-form-check">
                        <input class="rad-form-check-input" type="checkbox" name="scope_assets" id="scope_assets" value="1" <?php echo !empty($scopes['assets']) ? 'checked' : ''; ?>>
                        <label class="rad-form-check-label" for="scope_assets">Assets (.css/.js)</label>
                    </div>
                    <div class="rad-form-check">
                        <input class="rad-form-check-input" type="checkbox" name="cs" id="case_sensitive" value="1" <?php echo $caseSensitive ? 'checked' : ''; ?>>
                        <label class="rad-form-check-label" for="case_sensitive">Case sensitive</label>
                    </div>
                </div>
            </div>
            <div class="uif-col-12 uif-flex uif-gap-2">
                <button type="submit" class="uif-btn rad-btn-primary"><span class="rad-me-1" data-uif-icon="search" aria-hidden="true"></span>Search</button>
                <?php if ($query !== '') { ?>
                    <a href="<?php echo $radAdminUrl; ?>/observability/findcode" class="uif-btn uif-btn-outline-neutral">Clear</a>
                <?php } ?>
            </div>
        </form>
    </div>
</div>

<?php if ($query !== '') { ?>
    <div class="uif-card uif-mb-4">
        <div class="uif-card-body">
            <div class="uif-flex uif-flex-wrap uif-justify-between uif-gap-2 uif-items-center">
                <div>
                    <div class="rad-fw-semibold">Results summary</div>
                    <div class="uif-text-muted uif-text-sm">
                        <?php echo number_format($stats['matches'] ?? 0); ?> matches across
                        <?php echo number_format($stats['files_with_matches'] ?? 0); ?> files
                        (scanned <?php echo number_format($stats['files_scanned'] ?? 0); ?> files in <?php echo $formatDuration($stats['duration_ms'] ?? 0); ?>).
                    </div>
                </div>
                <?php if (!empty($stats['limit_reached'])) { ?>
                    <span class="uif-badge rad-bg-warning rad-text-dark">Limit reached</span>
                <?php } ?>
            </div>
        </div>
    </div>

    <?php if (empty($results)) { ?>
        <div class="uif-alert uif-alert-info">No matches found for this query.</div>
    <?php } else { ?>
        <?php foreach ($results as $file) { ?>
            <div class="uif-card uif-mb-3">
                <div class="uif-card-body">
                    <div class="uif-flex uif-flex-col rad-flex-lg-row uif-justify-between uif-gap-2">
                        <div>
                            <div class="rad-fw-semibold">
                                <?php echo htmlspecialchars($file['relative'] ?? '', ENT_QUOTES, 'UTF-8'); ?>
                            </div>
                            <div class="uif-text-muted uif-text-sm">
                                <?php echo htmlspecialchars($file['type'] ?? 'file', ENT_QUOTES, 'UTF-8'); ?> ·
                                <?php echo count($file['matches'] ?? []); ?> match<?php echo count($file['matches'] ?? []) === 1 ? '' : 'es'; ?>
                            </div>
                        </div>
                        <div class="uif-text-right">
                            <?php if (!empty($file['edit_url'])) { ?>
                                <a class="uif-btn uif-btn-outline-primary uif-btn-sm" href="<?php echo htmlspecialchars($file['edit_url'], ENT_QUOTES, 'UTF-8'); ?>" target="_blank" rel="noopener">
                                    <?php echo htmlspecialchars($file['edit_label'] ?? 'Edit', ENT_QUOTES, 'UTF-8'); ?>
                                </a>
                            <?php } else { ?>
                                <span class="uif-badge uif-bg-surface uif-text-muted uif-border">Edit link unavailable</span>
                            <?php } ?>
                        </div>
                    </div>

                    <div class="uif-table-scroll uif-mt-3">
                        <table class="uif-table rad-table-sm rad-table-striped rad-align-middle rad-mb-0">
                            <thead class="uif-text-muted uif-text-sm">
                                <tr>
                                    <th style="width: 90px;">Line</th>
                                    <th>Preview</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach (($file['matches'] ?? []) as $match) { ?>
                                    <tr>
                                        <td class="uif-text-muted">#<?php echo (int)($match['line'] ?? 0); ?></td>
                                        <td class="rad-font-monospace uif-text-sm"><?php echo $highlightMatch($match['text'] ?? '', $query, $caseSensitive); ?></td>
                                    </tr>
                                <?php } ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        <?php } ?>
    <?php } ?>
<?php } ?>
