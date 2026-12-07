<?php
$radAdminUrl = $this->runData['route']['rad_admin_url'] ?? '';
$report = $this->runData['data']['ac_report'] ?? ['ms_no_bindings' => [], 'routes_no_bindings' => []];
$msList = $report['ms_no_bindings'] ?? [];
$routeList = $report['routes_no_bindings'] ?? [];
?>
<div class="uif-card rad-border-0 uif-shadow-sm uif-mb-4">
    <div class="uif-card-body uif-flex uif-flex-col rad-flex-lg-row rad-align-items-lg-center uif-gap-3">
        <div>
            <p class="uif-text-muted rad-mb-0">Audit of private microservicelets and routes with zero permission bindings.</p>
        </div>
        <div class="rad-ms-lg-auto uif-flex uif-gap-2 uif-flex-wrap">
            <a href="<?php echo $radAdminUrl; ?>/techdocs/view" class="uif-btn uif-btn-outline-neutral uif-btn-sm"><span class="rad-me-1" data-uif-icon="arrow-left" aria-hidden="true"></span>Back to Tech Docs</a>
            <a href="<?php echo $radAdminUrl; ?>/techdocs/accesscontrol" class="uif-btn uif-btn-outline-info uif-btn-sm"><span class="rad-me-1" data-uif-icon="shield-lock" aria-hidden="true"></span>Access Control</a>
        </div>
    </div>
</div>

<div class="uif-card rad-border-0 uif-shadow-sm uif-mb-4">
    <div class="rad-card-header uif-bg-elevated">
        <h3 class="rad-h6 rad-mb-0">Microservicelets without bindings</h3>
        <p class="uif-text-muted uif-text-sm rad-mb-0">Private microservicelets that have no permission bindings. Add ms-level bindings to grant access.</p>
    </div>
    <div class="uif-card-body">
        <?php if (empty($msList)) { ?>
            <p class="uif-text-success rad-mb-0"><span class="rad-me-2" data-uif-icon="check-circle" aria-hidden="true"></span>All private microservicelets have bindings.</p>
        <?php } else { ?>
            <div class="uif-table-scroll">
                <table class="uif-table rad-table-sm rad-table-bordered rad-align-middle rad-mb-0">
                    <thead>
                        <tr>
                            <th scope="col">ID</th>
                            <th scope="col">Name</th>
                            <th scope="col">Bindings</th>
                            <th scope="col">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($msList as $row) { ?>
                            <tr>
                                <td><?php echo (int)$row['id']; ?></td>
                                <td><?php echo htmlspecialchars($row['s_name'] ?? ''); ?></td>
                                <td>0</td>
                                <td><a class="uif-btn uif-btn-outline-primary uif-btn-sm" href="<?php echo $radAdminUrl; ?>/permissionbindings/view?object_type=ms&object_id=<?php echo (int)$row['id']; ?>">Add Binding</a></td>
                            </tr>
                        <?php } ?>
                    </tbody>
                </table>
            </div>
        <?php } ?>
    </div>
</div>

<div class="uif-card rad-border-0 uif-shadow-sm">
    <div class="rad-card-header uif-bg-elevated">
        <h3 class="rad-h6 rad-mb-0">Routes without bindings</h3>
        <p class="uif-text-muted uif-text-sm rad-mb-0">Routes of private microservicelets that have no permission bindings. Add route-level bindings to grant access.</p>
    </div>
    <div class="uif-card-body">
        <?php if (empty($routeList)) { ?>
            <p class="uif-text-success rad-mb-0"><span class="rad-me-2" data-uif-icon="check-circle" aria-hidden="true"></span>All routes of private microservicelets have bindings.</p>
        <?php } else { ?>
            <div class="uif-table-scroll">
                <table class="uif-table rad-table-sm rad-table-bordered rad-align-middle rad-mb-0">
                    <thead>
                        <tr>
                            <th scope="col">Route ID</th>
                            <th scope="col">Route Name</th>
                            <th scope="col">Microservicelet</th>
                            <th scope="col">Bindings</th>
                            <th scope="col">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($routeList as $row) { ?>
                            <tr>
                                <td><?php echo (int)$row['id']; ?></td>
                                <td><?php echo htmlspecialchars($row['s_name'] ?? ''); ?></td>
                                <td><?php echo htmlspecialchars($row['ms_name'] ?? ('MS #' . $row['s_ms_id'])); ?></td>
                                <td>0</td>
                                <td><a class="uif-btn uif-btn-outline-primary uif-btn-sm" href="<?php echo $radAdminUrl; ?>/permissionbindings/view?object_type=route&object_id=<?php echo (int)$row['id']; ?>">Add Binding</a></td>
                            </tr>
                        <?php } ?>
                    </tbody>
                </table>
            </div>
        <?php } ?>
    </div>
</div>
