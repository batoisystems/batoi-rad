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

<div class="uif-card rad-border-0 uif-shadow-sm uif-mb-4">
    <div class="uif-card-body">
        <div class="uif-flex uif-flex-wrap uif-items-center uif-justify-between uif-gap-3">
            <div>
                <p class="uif-text-muted rad-mb-0">Browse every RAD Admin Module in one place.</p>
            </div>
            <div class="uif-input-group rad-input-group-sm" style="max-width:320px;">
                <span class="uif-input-group-addon"><span data-uif-icon="search" aria-hidden="true"></span></span>
                <input type="text" class="uif-input" placeholder="Search Modules" id="all-admin-search" autocomplete="off">
            </div>
        </div>
    </div>
</div>

<div id="all-admin-sections">
    <?php foreach ($sections as $sectionLabel => $cardsList) { ?>
        <?php $sectionCount = count($cardsList); ?>
        <div class="uif-mb-4" data-section>
            <div class="uif-flex uif-items-center uif-justify-between uif-flex-wrap uif-gap-2 uif-mb-3 all-admin-category">
                <div class="rad-fw-semibold rad-text-uppercase uif-text-sm uif-text-muted"><?php echo htmlspecialchars($sectionLabel); ?></div>
                <!-- <span class="uif-badge rad-rounded-pill rad-text-bg-light"><?php echo (int)$sectionCount; ?> Modules</span> -->
            </div>
            <div class="uif-form-grid-12 rad-grid rad-g-3">
                <?php foreach ($cardsList as [$label, $icon, $path]) { ?>
                    <?php
                    $plainLabel = strip_tags($label);
                    $searchKey = strtolower($plainLabel . ' ' . $path . ' ' . $sectionLabel);
                    $pathLabel = ltrim($path, '/');
                    ?>
                    <div class="uif-col-12 rad-col-sm-6 rad-col-xl-4" data-search="<?php echo htmlspecialchars($searchKey); ?>">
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

<script>
(() => {
    const input = document.getElementById('all-admin-search');
    const items = document.querySelectorAll('#all-admin-sections [data-search]');
    const sections = document.querySelectorAll('#all-admin-sections [data-section]');
    if (!input) return;

    const applyFilter = () => {
        const term = input.value.trim().toLowerCase();
        items.forEach(item => {
            const match = term === '' || (item.dataset.search || '').includes(term);
            item.classList.toggle('uif-hidden', !match);
        });
        sections.forEach(section => {
            const visible = section.querySelectorAll('[data-search]:not(.uif-hidden)').length > 0;
            section.classList.toggle('uif-hidden', !visible);
        });
    };

    input.addEventListener('input', applyFilter);
})();
</script>
