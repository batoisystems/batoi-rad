<?php
$controller = $this->runData['data']['controller'];
$microservice = $this->runData['data']['microservice'];
$history = $this->runData['data']['history'] ?? [];
$fieldCount = $this->runData['data']['field_count'] ?? 0;
$workflow = $this->runData['data']['workflow_binding'] ?? null;
$createdBy = $this->runData['data']['controller_created_by'] ?? 'System';
$updatedBy = $this->runData['data']['controller_updated_by'] ?? 'System';
$runtime = $this->runData['data']['controller_runtime'] ?? [];

$statusMeta = [
    '0' => ['label' => 'Inactive', 'badge' => 'info'],
    '1' => ['label' => 'Active', 'badge' => 'success'],
    '2' => ['label' => 'Archived', 'badge' => 'danger'],
    '3' => ['label' => 'Suspended', 'badge' => 'warning'],
];
$status = $statusMeta[$controller['livestatus']] ?? $statusMeta['0'];

$codeUrl = $this->runData['route']['rad_admin_url'] . '/controller/code/' . $microservice['uid'] . '/' . $controller['s_name'];
$editUrl = $this->runData['route']['rad_admin_url'] . '/controller/edit/' . $controller['uid'] . '/' . $microservice['uid'];
$schemaUrl = $this->runData['route']['rad_admin_url'] . '/controller/viewschema/' . $controller['uid'] . '/' . $microservice['uid'];
$recordsUrl = $this->runData['route']['rad_admin_url'] . '/controller/viewrecords/' . $controller['uid'] . '/' . $microservice['uid'];
$isBusinessLogic = strtolower($controller['s_type'] ?? 'bl') === 'bl';
$isDataModel = !$isBusinessLogic;
$dmMeta = $isDataModel ? ($this->runData['data']['dm'] ?? []) : [];
$dmFieldTypeMap = [];
if ($isDataModel && !empty($dmMeta['field_types'])) {
    foreach ($dmMeta['field_types'] as $typeRow) {
        $label = $typeRow['s_description'] ?? $typeRow['s_name'] ?? ('Type #' . $typeRow['id']);
        $dmFieldTypeMap[$typeRow['id']] = $label;
    }
}
$dmRecordColumns = [];
if ($isDataModel && !empty($dmMeta['columns'])) {
    foreach ($dmMeta['columns'] as $col) {
        if (!empty($col['Field'])) {
            $dmRecordColumns[] = $col['Field'];
        }
    }
}
?>

<div class="uif-flex uif-justify-between uif-items-center uif-mb-3 uif-flex-wrap uif-gap-2">
    <a href="<?php echo htmlspecialchars($this->runData['route']['backlink']); ?>" class="uif-btn uif-btn-outline-neutral">
        <span data-uif-icon="arrow-left" aria-hidden="true"></span> Back to Microservicelet
    </a>
    <div class="rad-btn-group" role="group" aria-label="Business Class / Data Model actions">
        <?php if ($isBusinessLogic): ?>
        <a href="<?php echo htmlspecialchars($codeUrl); ?>" class="uif-btn uif-btn-outline-neutral"><span data-uif-icon="code" aria-hidden="true"></span> Code</a>
        <?php endif; ?>
        <a href="<?php echo htmlspecialchars($editUrl); ?>" class="uif-btn uif-btn-outline-primary"><span data-uif-icon="edit" aria-hidden="true"></span> Edit</a>
        <?php if (!$isBusinessLogic): ?>
        <a href="<?php echo htmlspecialchars($schemaUrl); ?>" class="uif-btn uif-btn-outline-info"><span data-uif-icon="org-chart" aria-hidden="true"></span> Schema</a>
        <a href="<?php echo htmlspecialchars($recordsUrl); ?>" class="uif-btn uif-btn-outline-success"><span data-uif-icon="table" aria-hidden="true"></span> Records</a>
        <?php endif; ?>
    </div>
</div>

<div class="uif-card uif-mb-4">
    <div class="uif-card-body">
        <div class="uif-flex uif-justify-between uif-flex-wrap uif-gap-3">
            <div>
                <h2 class="rad-h4 uif-mb-1"><?php echo htmlspecialchars($controller['s_name']); ?></h2>
                <p class="uif-text-muted uif-mb-2"><?php echo $controller['s_description'] ? htmlspecialchars($controller['s_description']) : 'No description provided.'; ?></p>
                <div class="uif-flex uif-flex-wrap uif-gap-2">
                    <span class="uif-badge rad-bg-<?php echo $status['badge']; ?>"><?php echo $status['label']; ?></span>
                    <span class="uif-badge uif-bg-surface rad-text-dark"><span class="rad-me-1" data-uif-icon="box" aria-hidden="true"></span><?php echo htmlspecialchars($microservice['s_name']); ?> (ID: <?php echo (int)$microservice['id']; ?>, UID: <?php echo htmlspecialchars($microservice['uid']); ?>)</span>
                    <span class="uif-badge uif-bg-surface rad-text-dark">Type: <?php echo $isBusinessLogic ? 'Business Class' : 'Data Model'; ?></span>
                    <?php if ($workflow) { ?>
                        <span class="uif-badge rad-bg-primary uif-text-white">Workflow Bound</span>
                    <?php } ?>
                </div>
            </div>
            <div class="uif-text-right">
                <div class="uif-text-sm uif-text-muted"><?php echo $isBusinessLogic ? 'Business Class' : 'Data Model'; ?> UID</div>
                <code><?php echo htmlspecialchars($controller['uid']); ?></code>
                <div class="uif-mt-2 uif-text-sm uif-text-muted"><?php echo $isBusinessLogic ? 'Business Class' : 'Data Model'; ?> ID</div>
                <span class="rad-fw-semibold"><?php echo $controller['id']; ?></span>
            </div>
        </div>
    </div>
</div>

<div class="uif-form-grid-12 rad-grid rad-g-3 uif-mb-4">
    <div class="rad-col-md-3">
        <div class="uif-card rad-h-full">
            <div class="uif-card-body">
                <?php if ($isBusinessLogic): ?>
                    <div class="uif-text-muted rad-text-uppercase uif-text-sm uif-mb-1">Source File</div>
                    <div class="rad-fw-semibold rad-text-break"><?php echo htmlspecialchars($runtime['source_file'] ?? 'n/a'); ?></div>
                    <div class="uif-text-sm uif-text-muted">
                        <?php echo !empty($runtime['file_exists']) ? 'Present on disk' : 'Missing on disk'; ?>
                    </div>
                <?php else: ?>
                    <div class="uif-text-muted rad-text-uppercase uif-text-sm uif-mb-1">Fields</div>
                    <div class="rad-display-6"><?php echo $fieldCount; ?></div>
                    <div class="uif-text-sm uif-text-muted">Defined in this controller</div>
                <?php endif; ?>
            </div>
        </div>
    </div>
    <div class="rad-col-md-3">
        <div class="uif-card rad-h-full">
            <div class="uif-card-body">
                <div class="uif-text-muted rad-text-uppercase uif-text-sm uif-mb-1">Created</div>
                <div class="rad-fw-semibold"><?php echo htmlspecialchars($createdBy); ?></div>
                <div class="uif-text-sm uif-text-muted"><?php echo htmlspecialchars($controller['createstamp']); ?></div>
            </div>
        </div>
    </div>
    <div class="rad-col-md-3">
        <div class="uif-card rad-h-full">
            <div class="uif-card-body">
                <div class="uif-text-muted rad-text-uppercase uif-text-sm uif-mb-1">Last updated</div>
                <div class="rad-fw-semibold"><?php echo htmlspecialchars($updatedBy); ?></div>
                <div class="uif-text-sm uif-text-muted"><?php echo htmlspecialchars($controller['updatestamp']); ?></div>
            </div>
        </div>
    </div>
    <div class="rad-col-md-3">
        <div class="uif-card rad-h-full">
            <div class="uif-card-body">
                <div class="uif-text-muted rad-text-uppercase uif-text-sm uif-mb-1">Microservicelet</div>
                <a href="<?php echo $this->runData['route']['rad_admin_url']; ?>/microservice/detail/<?php echo $microservice['uid']; ?>" class="rad-fw-semibold">
                    <?php echo htmlspecialchars($microservice['s_name']); ?>
                </a>
                <div class="uif-text-sm uif-text-muted">ID: <?php echo (int)$microservice['id']; ?> · UID: <?php echo htmlspecialchars($microservice['uid']); ?></div>
                <div class="uif-text-sm uif-text-muted">Template: <?php echo htmlspecialchars($microservice['s_tpl_name']); ?></div>
            </div>
        </div>
    </div>
</div>

<div class="uif-card uif-mb-4">
    <div class="rad-card-header">
        <strong>Controller Metadata</strong>
    </div>
    <div class="uif-card-body">
        <div class="uif-form-grid-12 rad-grid">
            <div class="rad-col-md-6">
                <dl class="uif-form-grid-12 rad-grid rad-mb-0">
                    <dt class="rad-col-sm-4 uif-text-muted">Internal Key</dt>
                    <dd class="rad-col-sm-8"><code><?php echo htmlspecialchars($controller['s_name']); ?></code></dd>
                    <dt class="rad-col-sm-4 uif-text-muted">Access Scope</dt>
                    <?php $accessScope = (strtolower($microservice['s_scope'] ?? '') === 'global') ? 'public' : 'private'; ?>
                    <dd class="rad-col-sm-8"><?php echo htmlspecialchars($accessScope); ?></dd>
                    <dt class="rad-col-sm-4 uif-text-muted">SaaS</dt>
                    <?php $msScope = $microservice['s_scope'] ?? 'platform'; $isSaas = ($msScope === 'workspace'); ?>
                    <dd class="rad-col-sm-8"><?php echo $isSaas ? 'SaaS (' . htmlspecialchars($msScope) . ')' : 'Non-SaaS (' . htmlspecialchars($msScope) . ')'; ?></dd>
                    <?php if ($isBusinessLogic): ?>
                    <dt class="rad-col-sm-4 uif-text-muted">Source File</dt>
                    <dd class="rad-col-sm-8"><code><?php echo htmlspecialchars($runtime['source_file'] ?? ''); ?></code></dd>
                    <dt class="rad-col-sm-4 uif-text-muted">Class Name</dt>
                    <dd class="rad-col-sm-8"><code><?php echo htmlspecialchars($runtime['class_name'] ?? ''); ?></code></dd>
                    <?php else: ?>
                    <dt class="rad-col-sm-4 uif-text-muted">Table</dt>
                    <dd class="rad-col-sm-8"><code><?php echo htmlspecialchars($runtime['table_name'] ?? ('a_' . ($controller['s_name'] ?? ''))); ?></code></dd>
                    <?php endif; ?>
                </dl>
            </div>
            <div class="rad-col-md-6">
                <dl class="uif-form-grid-12 rad-grid rad-mb-0">
                    <dt class="rad-col-sm-4 uif-text-muted">Livestatus</dt>
                    <dd class="rad-col-sm-8"><?php echo $status['label']; ?></dd>
                    <dt class="rad-col-sm-4 uif-text-muted">Version</dt>
                    <dd class="rad-col-sm-8"><?php echo (int)$controller['versioncode']; ?></dd>
                    <?php if ($isBusinessLogic): ?>
                    <dt class="rad-col-sm-4 uif-text-muted">Source Status</dt>
                    <dd class="rad-col-sm-8">
                        <?php if (!empty($runtime['file_exists'])): ?>
                            <span class="uif-badge rad-bg-success-subtle uif-text-success">Available</span>
                        <?php else: ?>
                            <span class="uif-badge rad-bg-danger-subtle uif-text-danger">Missing</span>
                        <?php endif; ?>
                    </dd>
                    <dt class="rad-col-sm-4 uif-text-muted">Resolved Path</dt>
                    <dd class="rad-col-sm-8"><code class="rad-text-break"><?php echo htmlspecialchars($runtime['file_path'] ?? ''); ?></code></dd>
                    <?php endif; ?>
                </dl>
            </div>
        </div>
    </div>
</div>

<?php if ($isBusinessLogic && empty($runtime['file_exists'])) { ?>
<div class="uif-alert uif-alert-warning uif-mb-4">
    The registered Business Class source file is missing from disk. Open <strong>Code</strong> to recreate it, or fix the source file metadata.
</div>
<?php } ?>

<div class="uif-card uif-mb-4">
    <div class="rad-card-header uif-flex uif-justify-between uif-items-center">
        <strong>Update History</strong>
        <span class="uif-text-muted uif-text-sm"><?php echo count($history); ?> entries</span>
    </div>
    <div class="uif-card-body">
        <?php if (empty($history)) { ?>
            <p class="rad-mb-0 uif-text-muted">No version history recorded for this controller yet.</p>
        <?php } else { ?>
            <div class="uif-table-scroll">
                <table class="uif-table rad-table-sm rad-align-middle">
                    <thead>
                        <tr>
                            <th>Version</th>
                            <th>Modified By</th>
                            <th>Timestamp</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($history as $entry): ?>
                            <?php $collapseId = 'controller-history-' . $entry['id']; ?>
                            <tr>
                                <td>#<?php echo $entry['s_version_number'] ?? $entry['id']; ?></td>
                                <td><?php echo htmlspecialchars($entry['modifier_label']); ?></td>
                                <td><span class="uif-text-muted uif-text-sm"><?php echo htmlspecialchars($entry['s_modified_timestamp'] ?? ''); ?></span></td>
                                <td class="uif-text-right">
                                    <?php if (!empty($entry['snapshot'])): ?>
                                        <button class="uif-btn uif-btn-sm uif-btn-outline-neutral" type="button" data-rad-toggle="disclosure" data-rad-target="#<?php echo $collapseId; ?>">
                                            View snapshot
                                        </button>
                                    <?php else: ?>
                                        <span class="uif-text-muted uif-text-sm">No snapshot</span>
                                    <?php endif; ?>
                                </td>
                            </tr>
                            <?php if (!empty($entry['snapshot'])): ?>
                                <tr class="rad-collapse" id="<?php echo $collapseId; ?>" hidden>
                                    <td colspan="4">
                                        <pre class="rad-bg-dark rad-text-light uif-rounded uif-p-3 rad-mb-0"><?php echo htmlspecialchars($entry['snapshot']); ?></pre>
                                    </td>
                                </tr>
                            <?php endif; ?>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php } ?>
    </div>
</div>

<?php if ($isDataModel) { ?>
<div class="uif-card uif-mb-4">
    <div class="rad-card-header uif-flex uif-justify-between uif-items-center uif-flex-wrap uif-gap-2">
        <div>
            <h5 class="uif-mb-1">Data Model Overview</h5>
            <div class="uif-text-muted uif-text-sm">
                <?php echo htmlspecialchars($dmMeta['table'] ?? ''); ?> &middot;
                <?php echo (int)$fieldCount; ?> field(s)
            </div>
        </div>
        <div class="rad-btn-group rad-btn-group-sm" role="group">
            <a href="<?php echo htmlspecialchars($schemaUrl); ?>" class="uif-btn uif-btn-outline-primary">
                <span data-uif-icon="org-chart" aria-hidden="true"></span> Manage Schema
            </a>
            <a href="<?php echo htmlspecialchars($recordsUrl); ?>" class="uif-btn uif-btn-outline-success">
                <span data-uif-icon="table" aria-hidden="true"></span> Manage Records
            </a>
            <a href="<?php echo $this->runData['route']['rad_admin_url']; ?>/appdata/sync" class="uif-btn uif-btn-outline-neutral">
                <span data-uif-icon="repeat" aria-hidden="true"></span> Sync Utility
            </a>
        </div>
    </div>
    <div class="uif-card-body">
        <?php if (empty($dmMeta['table_exists'])) { ?>
            <div class="uif-alert uif-alert-warning uif-mb-4">
                The physical table for this data model is missing. Use the Application Data Sync utility before making schema or data changes.
            </div>
        <?php } ?>
        <div class="uif-form-grid-12 rad-grid rad-g-4">
            <div class="rad-col-lg-6">
                <h6 class="rad-text-uppercase uif-text-muted uif-text-sm uif-mb-2">Schema Preview</h6>
                <?php if (empty($dmMeta['fields'])) { ?>
                    <p class="uif-text-muted rad-mb-0">No custom fields defined yet. Use <strong>Manage Schema</strong> to start modelling data.</p>
                <?php } else { ?>
                <div class="uif-table-scroll">
                    <table class="uif-table rad-table-sm rad-align-middle rad-mb-0">
                        <thead class="rad-table-head">
                            <tr>
                                <th>Field</th>
                                <th>Label</th>
                                <th>Type</th>
                                <th>Nullable</th>
                                <th>Indexed</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($dmMeta['fields'] as $field) { ?>
                                <tr>
                                    <td><code><?php echo htmlspecialchars($field['s_field_name']); ?></code></td>
                                    <td><?php echo htmlspecialchars($field['s_field_label']); ?></td>
                                    <td><?php echo htmlspecialchars($dmFieldTypeMap[$field['s_field_type_id']] ?? 'Field Type #' . $field['s_field_type_id']); ?></td>
                                    <td><?php echo ((int)$field['s_is_nullable'] === 1) ? 'Yes' : 'No'; ?></td>
                                    <td>
                                        <?php if (!empty($field['is_indexed'])) { ?>
                                            <span class="uif-badge rad-bg-info-subtle uif-text-info">Indexed</span>
                                        <?php } else { ?>
                                            <span class="uif-text-muted">&mdash;</span>
                                        <?php } ?>
                                    </td>
                                </tr>
                            <?php } ?>
                        </tbody>
                    </table>
                </div>
                <?php } ?>
            </div>
            <div class="rad-col-lg-6">
                <div class="uif-flex uif-justify-between uif-items-center uif-mb-2">
                    <h6 class="rad-text-uppercase uif-text-muted uif-text-sm rad-mb-0">Recent Records</h6>
                    <span class="uif-badge uif-bg-surface rad-text-dark"><?php echo (int)($dmMeta['records_total'] ?? count($dmMeta['rows'] ?? [])); ?> total</span>
                </div>
                <?php if (empty($dmMeta['rows'])) { ?>
                    <p class="uif-text-muted rad-mb-0">No data captured yet. Use <strong>Manage Records</strong> to add entries.</p>
                <?php } else { ?>
                    <?php
                    $previewColumns = array_slice($dmRecordColumns, 0, 4);
                    if (empty($previewColumns) && !empty($dmMeta['rows'][0])) {
                        $previewColumns = array_slice(array_keys($dmMeta['rows'][0]), 0, 4);
                    }
                    ?>
                    <div class="uif-table-scroll">
                        <table class="uif-table rad-table-sm rad-table-striped rad-align-middle rad-mb-0">
                            <thead class="rad-table-head">
                                <tr>
                                    <?php foreach ($previewColumns as $col) { ?>
                                        <th><?php echo htmlspecialchars($col); ?></th>
                                    <?php } ?>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($dmMeta['rows'] as $row) { ?>
                                <tr>
                                    <?php foreach ($previewColumns as $col) { ?>
                                        <td><?php echo isset($row[$col]) ? htmlspecialchars((string)$row[$col]) : ''; ?></td>
                                    <?php } ?>
                                </tr>
                                <?php } ?>
                            </tbody>
                        </table>
                    </div>
                    <div class="uif-text-right uif-mt-2">
                        <a class="uif-btn rad-btn-link uif-btn-sm rad-px-0" href="<?php echo htmlspecialchars($recordsUrl); ?>">
                            Open record manager <span data-uif-icon="arrow-up-right" aria-hidden="true"></span>
                        </a>
                    </div>
                <?php } ?>
            </div>
        </div>
    </div>
</div>
<?php } ?>
