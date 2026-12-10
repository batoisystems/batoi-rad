<?php
$tplDir = $this->runData['config']['dir']['theme'];
$rawFiles = array_values(array_filter(scandir($tplDir), function ($item) {
    return substr($item, -8) === '.tpl.php';
}));
$templates = [];
$latestFile = null;
$latestTime = 0;
foreach ($rawFiles as $file) {
    $path = $tplDir . '/' . $file;
    $name = substr($file, 0, -8);
    $size = filesize($path);
    $modified = filemtime($path);
    $templates[] = [
        'file' => $file,
        'name' => $name,
        'size' => $size,
        'modified' => $modified,
    ];
    if ($modified > $latestTime) {
        $latestTime = $modified;
        $latestFile = $file;
    }
}
$filters = $this->runData['data']['filters'] ?? ['q' => ''];
if (!empty($filters['q'])) {
    $needle = strtolower($filters['q']);
    $templates = array_values(array_filter($templates, function ($tpl) use ($needle) {
        $blob = strtolower(($tpl['file'] ?? '') . ' ' . ($tpl['name'] ?? ''));
        return strpos($blob, $needle) !== false;
    }));
}
$totalTemplates = count($templates);
$timezone = $this->runData['entity']['timezone'] ?? ($this->runData['config']['sys']['timezone_default'] ?? 'UTC');
$humanLatest = $latestTime ? \Core\Sys\TimeHelper::formatUtc($latestTime, $timezone) : 'NA';
$filters = $this->runData['data']['filters'] ?? ['q' => ''];
?>
<div class="apex-menucards">
<div class="rad-container">
    <div class="uif-form-grid-12 rad-grid">
        <div class="uif-col-12">
            <div class="uif-card uif-mb-4">
                <div class="uif-card-body">
                    <div class="rad-btn-toolbar rad-stacked-toolbar" role="toolbar">
                        <div class="rad-btn-group" role="group" aria-label="Theme actions">
                            <a href="<?php echo $this->runData['route']['rad_admin_url']; ?>/theme/add" class="uif-btn rad-btn-primary uif-text-white">
                                <span class="rad-me-2" data-uif-icon="plus-circle" aria-hidden="true"></span>Add Template
                            </a>
                            <a href="<?php echo $this->runData['route']['rad_admin_url']; ?>/uiassets/view" class="uif-btn uif-btn-outline-primary">
                                <span class="rad-me-2" data-uif-icon="media-library" aria-hidden="true"></span>Theme Assets
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="uif-col-12">
            <div class="uif-form-grid-12 rad-grid rad-g-3 uif-mb-4">
                <div class="rad-col-md-6">
                    <div class="uif-card rad-h-full rad-border-0 rad-bg-primary-subtle">
                        <div class="uif-card-body">
                            <div class="uif-text-muted uif-text-sm">Templates</div>
                            <div class="rad-fs-3 rad-fw-bold"><?php echo $totalTemplates; ?></div>
                        </div>
                    </div>
                </div>
                <div class="rad-col-md-6">
                    <div class="uif-card rad-h-full rad-border-0 rad-bg-info-subtle">
                        <div class="uif-card-body">
                            <div class="uif-text-muted uif-text-sm">Most Recent</div>
                            <div class="rad-fw-semibold"><?php echo $latestFile ? htmlspecialchars($latestFile) : 'NA'; ?></div>
                            <div class="uif-text-sm uif-text-muted"><?php echo $humanLatest; ?></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="uif-col-12">
            <div class="uif-card uif-mb-4">
                <div class="uif-card-body">
                    <div class="uif-flex uif-justify-between uif-flex-wrap uif-gap-2 uif-mb-3">
                        <div>
                            <h5 class="uif-mb-1">Template Files</h5>
                            <div class="uif-text-muted uif-text-sm">Select a template to review insights and open the editor from its detail page.</div>
                        </div>
                    </div>
                    <form class="uif-form-grid-12 rad-grid rad-g-2 uif-items-end uif-mb-3" method="get">
                        <div class="rad-col-md-6 rad-col-lg-4">
                            <label for="template-filter" class="uif-label uif-text-sm uif-text-muted uif-mb-1">Search by name</label>
                            <div class="uif-input-group rad-input-group-sm">
                                <span class="uif-input-group-addon"><span data-uif-icon="search" aria-hidden="true"></span></span>
                                <input type="text" class="uif-input" id="template-filter" name="q" placeholder="Filter templates" value="<?php echo htmlspecialchars($filters['q']); ?>">
                            </div>
                        </div>
                        <div class="rad-col-md-6 rad-col-lg-3 uif-flex uif-gap-2">
                            <button type="submit" class="uif-btn rad-btn-primary uif-btn-sm rad-flex-grow-1"><span data-uif-icon="filter" aria-hidden="true"></span> Apply</button>
                            <?php if ($filters['q'] !== '') { ?>
                                <a class="uif-btn uif-btn-outline-neutral uif-btn-sm rad-flex-grow-1" href="<?php echo $this->runData['route']['rad_admin_url']; ?>/theme/view">Reset</a>
                            <?php } ?>
                        </div>
                    </form>
                    <?php if ($totalTemplates === 0) { ?>
                        <div class="uif-alert uif-alert-warning rad-mb-0">No template files found. Use “Add Template” to create the first one.</div>
                    <?php } else { ?>
                    <div class="uif-form-grid-12 rad-grid" id="template-grid">
                        <?php foreach ($templates as $tpl) {
                            $insightUrl = $this->runData['route']['rad_admin_url'] . '/theme/viewone/' . urlencode($tpl['name']);
                        ?>
                            <div class="rad-col-md-4 uif-mb-4 template-card" data-template="<?php echo htmlspecialchars($tpl['file']); ?>">
                                <div class="uif-card uif-text-center rad-h-full">
                                    <div class="uif-card-body rad-position-relative">
                                        <a href="<?php echo $insightUrl; ?>" class="rad-stretched-link"></a>
                                        <span class="rad-display-5 uif-text-primary uif-mb-3" data-uif-icon="file-text" aria-hidden="true"></span>
                                        <p class="uif-mb-1 rad-fw-semibold"><?php echo htmlspecialchars($tpl['file']); ?></p>
                                        <div class="uif-text-sm uif-text-muted">
                                            <?php echo round($tpl['size'] / 1024, 1); ?> KB ·
                                            <?php echo \Core\Sys\TimeHelper::formatUtc($tpl['modified'], $timezone); ?>
                                        </div>
                                        <div class="uif-text-primary uif-text-sm uif-mt-3">View details →</div>
                                    </div>
                                </div>
                            </div>
                        <?php } ?>
                    </div>
                    <?php } ?>
                </div>
            </div>
        </div>
    </div>
</div>
</div>
<script>
(function() {
    var filterInput = document.getElementById('template-filter');
    if (!filterInput) return;
    var cards = document.querySelectorAll('.template-card');
    filterInput.addEventListener('input', function() {
        var query = this.value.toLowerCase();
        cards.forEach(function(card) {
            var filename = card.getAttribute('data-template').toLowerCase();
            card.style.display = filename.indexOf(query) !== -1 ? '' : 'none';
        });
    });
})();
</script>
