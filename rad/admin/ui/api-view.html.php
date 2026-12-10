<?php $canManage = !empty($this->runData['data']['can_idm_manage']); ?>

<div class="uif-card uif-mb-4">
    <div class="uif-card-body uif-flex uif-flex-wrap uif-gap-2">
        <a href="<?php echo $this->runData['route']['rad_admin_url']; ?>/apiendpoint/view" class="uif-btn uif-btn-outline-neutral uif-btn-sm">
            <span class="rad-me-1" data-uif-icon="plug-zap" aria-hidden="true"></span>Gateway Overview
        </a>
        <a href="<?php echo $this->runData['route']['rad_admin_url']; ?>/apiendpoint/docs" class="uif-btn uif-btn-outline-neutral uif-btn-sm">
            <span class="rad-me-1" data-uif-icon="book-open" aria-hidden="true"></span>API Docs
        </a>
        <a href="<?php echo $this->runData['route']['rad_admin_url']; ?>/apiendpoint/verify" class="uif-btn uif-btn-outline-neutral uif-btn-sm">
            <span class="rad-me-1" data-uif-icon="activity" aria-hidden="true"></span>Verify Payload
        </a>
        <?php if ($canManage) { ?>
            <a href="<?php echo $this->runData['route']['rad_admin_url']; ?>/api/add" class="uif-btn rad-btn-primary uif-btn-sm">
                <span class="rad-me-1" data-uif-icon="plus-circle" aria-hidden="true"></span>Add API Key
            </a>
        <?php } ?>
    </div>
</div>

<div class="uif-form-grid-12 rad-grid rad-g-3 uif-mb-4">
    <?php
    $stats = $this->runData['data']['stats'] ?? ['total' => 0, 'saas' => 0, 'non_saas' => 0];
    $statCards = [
        ['label' => 'Active API Keys', 'value' => $stats['total'], 'icon' => 'key', 'class' => 'rad-bg-primary-subtle'],
        ['label' => 'SaaS Accounts', 'value' => $stats['saas'], 'icon' => 'cloud-check', 'class' => 'rad-bg-info-subtle'],
        ['label' => 'Non-SaaS Accounts', 'value' => $stats['non_saas'], 'icon' => 'shield-lock', 'class' => 'rad-bg-success-subtle'],
    ];
    foreach ($statCards as $card) { ?>
        <div class="rad-col-md-4">
            <div class="uif-card rad-h-full rad-border-0 <?php echo $card['class']; ?>">
                <div class="uif-card-body">
                    <div class="uif-flex uif-items-center">
                        <div class="rad-me-3">
                            <span data-uif-icon="<?php echo htmlspecialchars($card['icon'], ENT_QUOTES, 'UTF-8'); ?>" class="rad-fs-3 uif-text-muted" aria-hidden="true"></span>
                        </div>
                        <div>
                            <div class="uif-text-muted uif-text-sm"><?php echo $card['label']; ?></div>
                            <div class="rad-fs-4 rad-fw-bold rad-mb-0"><?php echo $card['value']; ?></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    <?php } ?>
</div>

<div class="uif-card uif-mb-4">
    <div class="uif-card-body">
        <h6 class="uif-card-title uif-mb-2">Managing Keys</h6>
        <ul class="uif-text-sm rad-ps-3 rad-mb-0">
            <li>Each API key maps to an entity of type <code>A</code>. Protect the security key—only share it via secure channels.</li>
            <li>SaaS keys can be restricted to specific Workspaces (spaces). Non-SaaS keys always act globally.</li>
            <li>Define comma-separated <strong>Allowed IPs</strong> to reduce attack surface. Leave blank to allow any origin.</li>
            <li>Rotate secrets regularly. Editing a key and providing a new secret revokes the previous one instantly.</li>
        </ul>
    </div>
</div>

<?php
$numOfApis = count($this->runData['data']['apis']);
if ($numOfApis > 0) {
?>
    <div class="uif-flex uif-justify-between uif-items-center rad-pb-1 rad-border-bottom">
        <p class="rad-pt-3">
            <?php echo 'Total Number of APIs: ' . $numOfApis; ?>
        </p>
        <?php if ($canManage) { ?>
            <div class="rad-btn-group">
                <a href="<?php print $this->runData['route']['rad_admin_url'] . '/api/add'; ?>" class="uif-btn uif-btn-outline-primary">
                    <span class="rad-me-2" data-uif-icon="plus-square" aria-hidden="true"></span>Add API</a>
            </div>
        <?php } ?>
    </div>


    <section data-rad-table-scope aria-label="API key list">
    <div class="rad-table-tools uif-input-group rad-input-group-sm uif-mt-3 uif-mb-2 rad-ms-auto">
        <span class="uif-input-group-addon"><span data-uif-icon="search" aria-hidden="true"></span></span>
        <input type="search" class="uif-input" placeholder="Search API keys" aria-label="Search API keys" data-uif-table-filter="#apiTable">
    </div>

    <p class="uif-text-muted uif-text-sm" data-rad-table-status role="status"></p>
    <div class="uif-table-scroll">
    <table 
        class="uif-table rad-table-hover rad-table-bordered rad-table-sm uif-mt-2"
        id="apiTable"
        data-uif-mode="local" data-uif-empty-text="No matching API keys."
    >
        <caption class="uif-sr-only">API keys</caption>
        <thead>
            <tr>
                <th data-uif-sort="asc">ID</th>
                <th data-uif-sort="asc">API Types</th>
                <th data-uif-sort="asc">UID</th>
                <th data-uif-sort="asc">Name</th>
                <th data-uif-sort="asc">Identity</th>
                <th data-uif-sort="asc">IPs</th>
                <th>&nbsp;</th>
            </tr>
        </thead>
        <tbody>
            <?php
            foreach ($this->runData['data']['apis'] as $api) {
                $authInfo = [
                    'access_ips' => $api['s_access_ips'] ?? '',
                    'api_types' => $api['api_types'] ?? null,
                ];
            ?>
                <tr>
                    <td><?php print $api['id']; ?></td>
                    <td>
                        <?php
                        $apiTypes = $api['api_types'] ?? ($authInfo['api_types'] ?? ['application']);
                        foreach ($apiTypes as $type) {
                            $label = $type === 'system' ? 'System' : 'Application';
                            $badgeClass = $type === 'system' ? 'rad-text-bg-dark' : 'rad-tone-primary';
                            echo '<span class="uif-badge '.$badgeClass.' rad-me-1 uif-mb-1">'. $label .'</span>';
                        }
                        ?>
                    </td>
                    <td>
                        <?php print $api['uid']; ?>
                        <a href="#" class="copy-uid" aria-label="Copy UID for <?php echo htmlspecialchars($api['s_name'], ENT_QUOTES, 'UTF-8'); ?>" data-uid="<?php print $api['uid']; ?>">
                            <span data-uif-icon="clipboard" aria-hidden="true"></span>
                        </a>
                    </td>
                    <td><?php print $api['s_name']; ?></td>
                    <td>
                        <code><?php print $api['s_identity']; ?></code>
                        <a href="#" class="copy-uid rad-ms-1" aria-label="Copy identity for <?php echo htmlspecialchars($api['s_name'], ENT_QUOTES, 'UTF-8'); ?>" data-uid="<?php print $api['s_identity']; ?>">
                            <span data-uif-icon="clipboard" aria-hidden="true"></span>
                        </a>
                    </td>
                    <td>
                        <?php if (!empty($authInfo['access_ips'])) {
                            $ips = explode(',', $authInfo['access_ips']);
                            foreach ($ips as $ip) {
                                echo '<span class="uif-badge rad-text-bg-light rad-me-1 uif-mb-1">'.htmlspecialchars(trim($ip)).'</span>';
                            }
                        } else {
                            echo 'Any';
                        } ?>
                    </td>
                    <td>
                        <div class="rad-btn-group">
                            <!-- <a href="<?php print $this->runData['route']['rad_admin_url'] . '/api/viewone/' . $api['uid']; ?>" class="uif-btn uif-btn-outline-primary"><span data-uif-icon="eye" aria-hidden="true"></span></a> -->
                            <a href="<?php print $this->runData['route']['rad_admin_url'] . '/api/edit/' . $api['uid']; ?>" aria-label="Edit API key <?php echo htmlspecialchars($api['s_name'], ENT_QUOTES, 'UTF-8'); ?>" class="uif-btn uif-btn-outline-primary"><span data-uif-icon="edit" aria-hidden="true"></span></a>
                            <a href="<?php print $this->runData['route']['rad_admin_url'] . '/api/archive/' . $api['uid']; ?>" aria-label="Archive API key <?php echo htmlspecialchars($api['s_name'], ENT_QUOTES, 'UTF-8'); ?>" class="uif-btn uif-btn-outline-danger"><span data-uif-icon="archive" aria-hidden="true"></span></a>
                        </div>
                    </td>
                </tr>
            <?php } ?>
        </tbody>
    </table>
    </div>
    </section>
<?php
} else {
?>
    <div class="uif-text-center rad-mb-5">
        <span class="uif-text-warning" data-uif-icon="warning" style="font-size: 12rem;" aria-hidden="true"></span>
        <p class="rad-lead">No API available. Please add an API using the <strong>Add API</strong> function.</p>
        <a href="<?php print $this->runData['route']['rad_admin_url'] . '/api/add'; ?>" class="uif-btn uif-btn-outline-primary">
            <span class="rad-me-2" data-uif-icon="plus-square" aria-hidden="true"></span>Add API</a>
    </div>
<?php
}
?>
