<?php
$route = $this->runData['data']['route'] ?? [];
$ms = $this->runData['data']['ms'] ?? [];
$branch = $this->runData['data']['branch'] ?? 'live';
$branchStatus = $this->runData['data']['branch_status'] ?? [];
$branchHasBeta = !empty($this->runData['data']['branch_has_beta']);
$branchMissing = !empty($this->runData['data']['branch_missing']);
$branchCanManage = !empty($this->runData['data']['branch_can_manage']);
$branchCanMerge = !empty($this->runData['data']['branch_can_merge']);
$helpExists = !empty($this->runData['data']['help_exists']);
$helpContent = (string)($this->runData['data']['help_content'] ?? '');
$helpHtml = (string)($this->runData['data']['help_rendered_html'] ?? '');
$radAdminUrl = $this->runData['route']['rad_admin_url'];
$routeUid = $route['uid'] ?? '';
$msUid = $ms['uid'] ?? '';
$branchQuery = $this->runData['data']['help_branch_query'] ?? ('?branch=' . ($branch === 'beta' ? 'beta' : 'live'));
$detailUrl = $radAdminUrl . '/route/detail/' . $routeUid;
$editUrl = $radAdminUrl . '/route/helpedit/' . $routeUid . $branchQuery;
?>

<?php if ($branchMissing && $branchCanManage) { ?>
    <div class="uif-alert uif-alert-warning uif-flex uif-justify-between uif-items-center uif-flex-wrap uif-gap-2">
        <div>
            <strong>Beta branch not initialized.</strong>
            <div class="uif-text-sm uif-text-muted">Create a beta branch to draft Help content without changing live documentation.</div>
        </div>
        <a href="<?php echo $radAdminUrl; ?>/route/branchcreate/<?php echo urlencode($routeUid); ?>?return=helpedit" class="uif-btn uif-btn-outline-primary uif-btn-sm">
            <span data-uif-icon="branch" aria-hidden="true"></span> Create Beta Branch
        </a>
    </div>
<?php } ?>

<div class="uif-card rad-border-0 uif-shadow-sm uif-mb-3">
    <div class="uif-card-body uif-flex uif-justify-between uif-items-center uif-flex-wrap uif-gap-3">
        <div>
            <div class="uif-text-muted uif-text-sm">Help content branch</div>
            <div class="uif-flex uif-items-center uif-gap-2">
                <span class="uif-badge <?php echo $branch === 'beta' ? 'rad-bg-warning rad-text-dark' : 'rad-bg-success'; ?>">
                    <?php echo strtoupper($branch); ?>
                </span>
                <?php if (!empty($branchStatus['s_status'])) { ?>
                    <span class="uif-badge uif-bg-surface rad-text-dark uif-border">Status: <?php echo htmlspecialchars($branchStatus['s_status']); ?></span>
                <?php } ?>
                <span class="uif-badge uif-bg-surface rad-text-dark uif-border"><?php echo $helpExists ? 'Help file present' : 'Help file missing'; ?></span>
            </div>
        </div>
        <div class="uif-flex uif-flex-wrap uif-gap-2">
            <a href="<?php echo htmlspecialchars($detailUrl); ?>" class="uif-btn uif-btn-outline-neutral uif-btn-sm">
                <span class="rad-me-1" data-uif-icon="arrow-left" aria-hidden="true"></span>Route Detail
            </a>
            <a href="<?php echo htmlspecialchars($editUrl); ?>" class="uif-btn rad-btn-primary uif-btn-sm">
                <span class="rad-me-1" data-uif-icon="edit" aria-hidden="true"></span>Edit Help
            </a>
            <?php if ($branchCanManage) { ?>
                <?php if ($branch === 'beta') { ?>
                    <a href="<?php echo $radAdminUrl; ?>/route/help/<?php echo urlencode($routeUid); ?>?branch=live" class="uif-btn uif-btn-outline-neutral uif-btn-sm">
                        <span class="rad-me-1" data-uif-icon="external-link" aria-hidden="true"></span>Open Live
                    </a>
                    <?php if ($branchCanMerge) { ?>
                        <a href="<?php echo $radAdminUrl; ?>/route/branchmerge/<?php echo urlencode($routeUid); ?>?return=help" class="uif-btn uif-btn-success uif-btn-sm" onclick="return confirm('Merge beta into live?');">
                            <span class="rad-me-1" data-uif-icon="arrow-left-right" aria-hidden="true"></span>Merge to Live
                        </a>
                    <?php } ?>
                    <a href="<?php echo $radAdminUrl; ?>/route/branchdiscard/<?php echo urlencode($routeUid); ?>?return=help" class="uif-btn uif-btn-outline-danger uif-btn-sm" onclick="return confirm('Discard beta branch?');">
                        <span class="rad-me-1" data-uif-icon="trash" aria-hidden="true"></span>Discard Beta
                    </a>
                <?php } elseif ($branchHasBeta) { ?>
                    <a href="<?php echo $radAdminUrl; ?>/route/help/<?php echo urlencode($routeUid); ?>?branch=beta" class="uif-btn uif-btn-warning uif-btn-sm">
                        <span class="rad-me-1" data-uif-icon="external-link" aria-hidden="true"></span>Open Beta
                    </a>
                <?php } else { ?>
                    <a href="<?php echo $radAdminUrl; ?>/route/branchcreate/<?php echo urlencode($routeUid); ?>?return=help" class="uif-btn uif-btn-outline-primary uif-btn-sm">
                        <span class="rad-me-1" data-uif-icon="branch" aria-hidden="true"></span>Create Beta Branch
                    </a>
                <?php } ?>
            <?php } ?>
        </div>
    </div>
</div>

<div class="uif-card rad-border-0 uif-shadow-sm uif-mb-4">
    <div class="uif-card-body uif-flex uif-justify-between uif-items-start uif-flex-wrap uif-gap-3">
        <div>
            <div class="uif-text-muted uif-text-sm rad-text-uppercase uif-mb-1">Route Help</div>
            <h2 class="rad-h4 uif-mb-1"><?php echo htmlspecialchars($route['s_name'] ?? ''); ?></h2>
            <div class="uif-text-muted uif-text-sm">
                Microservicelet: <?php echo htmlspecialchars($ms['s_name'] ?? ''); ?>
            </div>
        </div>
        <div class="uif-text-right">
            <div class="uif-text-sm uif-text-muted">Help file</div>
            <code><?php echo htmlspecialchars($this->runData['data']['help_path'] ?? ''); ?></code>
        </div>
    </div>
</div>

<?php if (!$helpExists && trim($helpContent) === '') { ?>
    <div class="uif-card rad-border-0 uif-shadow-sm">
        <div class="uif-card-body uif-text-center rad-py-5">
            <div class="rad-display-6 uif-mb-3 uif-text-muted"><span data-uif-icon="book-open" aria-hidden="true"></span></div>
            <h3 class="rad-h5">No Help Content Yet</h3>
            <p class="uif-text-muted uif-mb-3">Create the route help markdown file and document what this route does, how it is accessed, and what it renders.</p>
            <a href="<?php echo htmlspecialchars($editUrl); ?>" class="uif-btn rad-btn-primary">
                <span class="rad-me-1" data-uif-icon="plus-circle" aria-hidden="true"></span>Create Help Content
            </a>
        </div>
    </div>
<?php } else { ?>
    <div class="uif-card rad-border-0 uif-shadow-sm">
        <div class="rad-card-header uif-bg-elevated uif-flex uif-justify-between uif-items-center">
            <strong>Rendered Help</strong>
            <a href="<?php echo htmlspecialchars($editUrl); ?>" class="uif-btn uif-btn-outline-primary uif-btn-sm">
                <span class="rad-me-1" data-uif-icon="edit" aria-hidden="true"></span>Edit Help
            </a>
        </div>
        <div class="uif-card-body route-help-rendered">
            <?php echo $helpHtml; ?>
        </div>
    </div>
<?php } ?>

<style>
.route-help-rendered h1,
.route-help-rendered h2,
.route-help-rendered h3,
.route-help-rendered h4,
.route-help-rendered h5,
.route-help-rendered h6 {
    margin-top: 1.25rem;
    margin-bottom: 0.6rem;
}
.route-help-rendered h1:first-child,
.route-help-rendered h2:first-child,
.route-help-rendered h3:first-child {
    margin-top: 0;
}
.route-help-rendered p:last-child,
.route-help-rendered ul:last-child,
.route-help-rendered ol:last-child,
.route-help-rendered pre:last-child,
.route-help-rendered blockquote:last-child {
    margin-bottom: 0;
}
.route-help-rendered code {
    background: #f8f9fa;
    padding: 0.1rem 0.3rem;
    border-radius: 0.25rem;
}
</style>
