<?php
$templates = $this->runData['data']['templates'] ?? [];
$filters = $this->runData['data']['filters'] ?? ['q' => ''];
$total = count($templates);
$latest = $templates[0]['modified'] ?? null;
$timezone = $this->runData['entity']['timezone'] ?? ($this->runData['config']['sys']['timezone_default'] ?? 'UTC');
?>
<div class="apex-menucards">
<div class="rad-container">
    <div class="uif-form-grid-12 rad-grid">
        <div class="uif-col-12">
            <div class="uif-card uif-mb-4">
                <div class="uif-card-body">
                    <div class="rad-btn-toolbar rad-stacked-toolbar" role="toolbar">
                        <div class="rad-btn-group" role="group" aria-label="UI Template actions">
                            <a href="<?php echo $this->runData['route']['rad_admin_url']; ?>/uitpl/add" class="uif-btn rad-btn-primary uif-text-white">
                                <span class="rad-me-2" data-uif-icon="plus-circle" aria-hidden="true"></span>Add UI Template
                            </a>
                        </div>
                    </div>
                    <div class="uif-text-muted uif-text-sm uif-mt-2">Root: <code>rad/data/uitpl</code></div>
                </div>
            </div>
        </div>

        <div class="uif-col-12">
            <div class="uif-form-grid-12 rad-grid rad-g-3 uif-mb-4">
                <div class="rad-col-md-6">
                    <div class="uif-card rad-h-full rad-border-0 rad-bg-primary-subtle">
                        <div class="uif-card-body">
                            <div class="uif-text-muted uif-text-sm">Templates</div>
                            <div class="rad-fs-3 rad-fw-bold"><?php echo $total; ?></div>
                        </div>
                    </div>
                </div>
                <div class="rad-col-md-6">
                    <div class="uif-card rad-h-full rad-border-0 rad-bg-info-subtle">
                        <div class="uif-card-body">
                            <div class="uif-text-muted uif-text-sm">Most Recent</div>
                            <div class="rad-fw-semibold"><?php echo $latest ? \Core\Sys\TimeHelper::formatUtc($latest, $timezone) : 'NA'; ?></div>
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
                            <div class="uif-text-muted uif-text-sm">Embedded screen templates for microservice routes.</div>
                        </div>
                    </div>
                    <form class="uif-form-grid-12 rad-grid rad-g-2 uif-items-end uif-mb-3" method="get">
                        <div class="rad-col-md-6 rad-col-lg-4">
                            <label class="uif-label uif-text-sm uif-text-muted uif-mb-1">Search by path</label>
                            <div class="uif-input-group rad-input-group-sm">
                                <span class="uif-input-group-addon"><span data-uif-icon="search" aria-hidden="true"></span></span>
                                <input aria-label="Search UI templates" type="text" class="uif-input" name="q" placeholder="Filter templates" value="<?php echo htmlspecialchars($filters['q']); ?>">
                            </div>
                        </div>
                        <div class="rad-col-md-6 rad-col-lg-3 uif-flex uif-gap-2">
                            <button type="submit" class="uif-btn rad-btn-primary uif-btn-sm rad-flex-grow-1"><span data-uif-icon="filter" aria-hidden="true"></span> Apply</button>
                            <?php if ($filters['q'] !== '') { ?>
                                <a class="uif-btn uif-btn-outline-neutral uif-btn-sm rad-flex-grow-1" href="<?php echo $this->runData['route']['rad_admin_url']; ?>/uitpl/view">Reset</a>
                            <?php } ?>
                        </div>
                    </form>
                    <?php if ($total === 0) { ?>
                        <div class="uif-alert uif-alert-warning rad-mb-0">No templates found. Use “Add UI Template” to create one.</div>
                    <?php } else { ?>
                        <div class="uif-table-scroll">
                            <table class="uif-table rad-table-hover rad-align-middle">
                                <thead>
                                    <tr>
                                        <th>Template</th>
                                        <th class="uif-text-right">Size</th>
                                        <th class="uif-text-right">Modified</th>
                                        <th></th>
                                    </tr>
                                </thead>
                                <tbody>
                                <?php foreach ($templates as $tpl) {
                                    $relative = $tpl['relative'];
                                    $encoded = rtrim(strtr(base64_encode($relative), '+/', '-_'), '=');
                                    $viewUrl = $this->runData['route']['rad_admin_url'] . '/uitpl/viewone/' . $encoded;
                                ?>
                                    <tr>
                                        <td>
                                            <div class="rad-fw-semibold"><?php echo htmlspecialchars($relative); ?></div>
                                            <div class="uif-text-muted uif-text-sm">rad/data/uitpl/<?php echo htmlspecialchars($relative); ?></div>
                                        </td>
                                        <td class="uif-text-right"><?php echo number_format($tpl['size'] / 1024, 1); ?> KB</td>
                                        <td class="uif-text-right"><?php echo \Core\Sys\TimeHelper::formatUtc($tpl['modified'], $timezone); ?></td>
                                        <td class="uif-text-right">
                                            <a class="uif-btn uif-btn-sm uif-btn-outline-primary" href="<?php echo $viewUrl; ?>">View</a>
                                        </td>
                                    </tr>
                                <?php } ?>
                                </tbody>
                            </table>
                        </div>
                    <?php } ?>
                </div>
            </div>
        </div>
    </div>
</div>
</div>
