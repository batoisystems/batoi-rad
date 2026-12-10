<?php
if (empty($this->runData['data']['tenant_available'])) { ?>
    <div class="uif-card">
        <div class="uif-card-body">
            <h2 class="uif-text-lg">Tenant management is unavailable</h2>
            <p>This installation uses Workspaces to organize application access.</p>
            <a class="uif-btn uif-btn-outline-primary" href="<?php echo htmlspecialchars($this->runData['route']['rad_admin_url'] . '/space/view', ENT_QUOTES, 'UTF-8'); ?>">Open Workspaces</a>
        </div>
    </div>
    <?php return;
}
    $numOfRecords = count($this->runData['data']['tenant']);
    // print '<pre>';print_r($this->runData['data']['tenant']);print '</pre>';die('here');
    // $numOfRecords = 0;
    if($numOfRecords > 0) {
?>
    <div class="uif-flex uif-justify-between uif-items-center rad-pb-1 rad-border-bottom">
        <p class="rad-pt-3">
            <?php echo 'Total Number of Tenants' .': '.$numOfRecords; ?>
        </p>
        <div class="rad-btn-group">
            <a href="<?php print $this->runData['route']['rad_admin_url'] . '/tenant/add';?>" class="uif-btn uif-btn-outline-primary">
                <span class="rad-me-2" data-uif-icon="user-plus" aria-hidden="true"></span>Add Tenant</a>
        </div>
    </div>

    <div class="rad-table-tools uif-input-group rad-input-group-sm uif-mt-3 uif-mb-2 rad-ms-auto">
        <span class="uif-input-group-addon"><span data-uif-icon="search" aria-hidden="true"></span></span>
        <input type="search" class="uif-input" aria-label="Search tenants" data-uif-table-filter="#dataTable">
    </div>

    <!-- Tenant table -->
    <table 
        class="uif-table rad-table-hover rad-table-bordered rad-table-sm uif-mt-2"
        id="dataTable"
        data-uif="table"
    >
        <thead>
            <tr>
                <th data-uif-sort="asc">ID</th>
                <th data-uif-sort="asc">UID</th>
                <th data-uif-sort="asc">Name</th>
                <th>&nbsp;</th>
            </tr>
        </thead>
        <tbody>
            <?php
            foreach($this->runData['data']['tenant'] as $tenant) { ?>
                <tr>
                    <td><?php echo (int)$tenant['id']; ?></td>
                    <td><?php echo htmlspecialchars($tenant['uid'], ENT_QUOTES, 'UTF-8'); ?></td>
                    <td><?php echo htmlspecialchars($tenant['s_name'], ENT_QUOTES, 'UTF-8'); ?></td>
                    <td>
                        <div class="rad-btn-group">
                            <a href="<?php print $this->runData['route']['rad_admin_url'] . '/tenant/edit/'.rawurlencode($tenant['uid']);?>" class="uif-btn uif-btn-outline-primary" aria-label="Edit tenant <?php echo htmlspecialchars($tenant['s_name'], ENT_QUOTES, 'UTF-8'); ?>"><span data-uif-icon="edit" aria-hidden="true"></span></a>
                            <a href="<?php print $this->runData['route']['rad_admin_url'] . '/tenant/archive/'.rawurlencode($tenant['uid']);?>" class="uif-btn uif-btn-outline-danger" aria-label="Archive tenant <?php echo htmlspecialchars($tenant['s_name'], ENT_QUOTES, 'UTF-8'); ?>"><span data-uif-icon="archive" aria-hidden="true"></span></a>
                        </div>
                    </td>
                </tr>
            <?php } ?>
        </tbody>
    </table>
<?php
    } else {
?>
    <div class="uif-text-center rad-mb-5">
        <span class="uif-text-warning" data-uif-icon="warning" style="font-size: 12rem;" aria-hidden="true"></span>
        <p class="rad-lead">No tenant available. Please add tenant using the <strong>Add Tenant</strong> function.</p>
        <a href="<?php print $this->runData['route']['rad_admin_url'].'/tenant/add';?>" class="uif-btn uif-btn-outline-primary">
            <span class="rad-me-2" data-uif-icon="user-plus" aria-hidden="true"></span>Add Tenant</a>
    </div>
<?php
    }
?>

