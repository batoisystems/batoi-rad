<?php
$sections = $this->runData['data']['sections'] ?? [];
$radAdminUrl = $this->runData['route']['rad_admin_url'];
?>

<style>
    .all-admin-card {
        transition: transform 0.15s ease, box-shadow 0.15s ease, border-color 0.15s ease;
    }
    .all-admin-card:hover {
        transform: translateY(-2px);
        box-shadow: 0 0.75rem 1.5rem rgba(15, 23, 42, 0.08);
        border-color: rgba(13, 110, 253, 0.35) !important;
    }
    .all-admin-category {
        border-left: 4px solid rgba(13, 110, 253, 0.35);
        padding-left: 0.75rem;
    }
</style>

<div data-rad-filter>
    <div class="uif-mb-4 rad-module-filter">
        <label class="uif-label" for="all-admin-search">Search modules</label>
        <input type="search" class="uif-input" id="all-admin-search" data-rad-filter-input>
        <p class="uif-text-sm uif-text-muted uif-mt-2" data-rad-filter-status role="status"></p>
    </div>
    <?php foreach ($sections as $sectionLabel => $cardsList) { ?>
        <div class="uif-mb-4" data-rad-filter-group>
            <div class="uif-flex uif-items-center uif-justify-between uif-flex-wrap uif-gap-2 uif-mb-3 all-admin-category">
                <h2 class="uif-label rad-mb-0"><?php echo htmlspecialchars($sectionLabel); ?></h2>
            </div>
            <div class="uif-form-grid-12 rad-grid rad-g-3">
                <?php foreach ($cardsList as [$label, $icon, $path]) { ?>
                    <?php
                    $plainLabel = strip_tags($label);
                    $searchKey = strtolower($plainLabel . ' ' . $path . ' ' . $sectionLabel);
                    $pathLabel = ltrim($path, '/');
                    ?>
                    <div class="uif-col-12 rad-col-sm-6 rad-col-xl-4" data-rad-filter-item="<?php echo htmlspecialchars($searchKey); ?>">
                        <a href="<?php echo $radAdminUrl . $path; ?>" class="uif-card rad-border-0 uif-shadow-sm rad-h-full rad-text-decoration-none all-admin-card">
                            <div class="uif-card-body uif-flex uif-gap-3 uif-items-start">
                                <div class="rad-rounded-circle uif-bg-surface uif-text-primary rad-d-inline-flex uif-items-center uif-justify-center" style="width:44px;height:44px;">
                                    <span data-uif-icon="<?php echo htmlspecialchars($icon, ENT_QUOTES, 'UTF-8'); ?>" class="rad-fs-4" aria-hidden="true"></span>
                                </div>
                                <div class="rad-flex-grow-1">
                                    <div class="rad-fw-semibold rad-text-dark"><?php echo htmlspecialchars($plainLabel); ?></div>
                                    <div class="uif-text-sm uif-text-muted">RAD Admin → <?php echo htmlspecialchars($pathLabel); ?></div>
                                </div>
                            </div>
                        </a>
                    </div>
                <?php } ?>
            </div>
        </div>
    <?php } ?>
</div>
