<?php
$table = $this->runData['data']['table'];
$escape = static fn ($value): string => htmlspecialchars((string)$value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
$url = $this->runData['route']['rad_admin_url'] . '/appdata/browse/' . rawurlencode($table['name']);
$query = static fn (array $values): string => http_build_query(array_filter($values));
$current = $query(['workspace' => $table['workspace'], 'after' => $table['after']]);
?>
<a href="<?php echo $escape($this->runData['route']['rad_admin_url']); ?>/appdata/tables">Application database</a>

<details class="rad-my-3">
    <summary>Table schema</summary>
    <div class="uif-table-scroll">
        <table class="uif-table rad-table-sm uif-mt-2">
            <thead><tr><th scope="col">Column</th><th scope="col">Type</th><th scope="col">Key</th></tr></thead>
            <tbody>
                <?php foreach ($table['columns'] as $column) { ?>
                    <tr><td><?php echo $escape($column['name']); ?></td><td><?php echo $escape($column['data_type']); ?></td><td><?php echo $escape($column['key_type']); ?></td></tr>
                <?php } ?>
            </tbody>
        </table>
    </div>
</details>

<?php if (!$table['has_id']) { ?>
    <p>Row browsing requires a single integer primary key named <code>id</code>.</p>
    <?php return; ?>
<?php } ?>

<?php if ($table['has_workspace']) { ?>
    <form class="uif-flex uif-flex-wrap uif-gap-2 uif-items-center rad-my-3" method="get" action="<?php echo $escape($url); ?>">
        <label for="database-workspace">Workspace ID</label>
        <input class="uif-input rad-w-auto" id="database-workspace" name="workspace" type="number" min="1" value="<?php echo $escape($table['workspace'] ?: ''); ?>">
        <button class="uif-btn uif-btn-outline-neutral" type="submit">Filter rows</button>
    </form>
<?php } ?>

<?php if ($table['rows'] === []) { ?><p class="uif-text-muted">No records match this page.</p><?php } ?>
<div data-uif-table-view aria-label="<?php echo $escape($table['name']); ?> records">
    <div class="uif-flex uif-justify-between uif-items-center uif-flex-wrap uif-gap-2">
        <h2 class="uif-text-lg rad-mb-0">Records</h2>
        <button type="button" class="uif-btn uif-btn-sm uif-btn-outline-neutral" data-uif-table-expand
                aria-label="Expand records table" disabled>
            <span data-uif-icon="maximize" aria-hidden="true"></span>
        </button>
    </div>
    <div class="uif-table-wrap uif-table-scroll rad-my-3">
        <table class="uif-table rad-table-sm rad-align-middle uif-table-sticky-head"
               data-uif="table" data-uif-responsive="scroll" data-uif-striped="true" data-uif-resizable="true">
            <caption class="uif-sr-only"><?php echo $escape($table['name']); ?> records</caption>
            <thead><tr>
                <?php foreach ($table['visible'] as $field) { ?><th scope="col"><?php echo $escape($field); ?></th><?php } ?>
                <?php if ($table['editable'] !== []) { ?><th scope="col">Edit</th><?php } ?>
            </tr></thead>
            <tbody>
                <?php foreach ($table['rows'] as $row) { ?>
                    <tr>
                        <?php foreach ($table['visible'] as $field) { ?><td><?php echo $escape($row[$field] ?? ''); ?></td><?php } ?>
                        <?php if ($table['editable'] !== []) { ?>
                            <td>
                                <form class="uif-flex uif-gap-2" method="post" action="<?php echo $escape($url . ($current !== '' ? '?' . $current : '')); ?>">
                                    <input type="hidden" name="csrf_token" value="<?php echo $escape($this->runData['request']->csrf_token); ?>">
                                    <input type="hidden" name="id" value="<?php echo $escape($row['id']); ?>">
                                    <select class="uif-input rad-form-select-sm" name="field" aria-label="Editable column">
                                        <?php foreach ($table['editable'] as $field) { ?>
                                            <option value="<?php echo $escape($field); ?>"><?php echo $escape($field); ?></option>
                                        <?php } ?>
                                    </select>
                                    <input class="uif-input rad-form-control-sm" name="value" maxlength="2048" aria-label="New cell value">
                                    <button class="uif-btn uif-btn-sm uif-btn-outline-primary" type="submit">Save</button>
                                </form>
                            </td>
                        <?php } ?>
                    </tr>
                <?php } ?>
            </tbody>
        </table>
    </div>
    <?php if ($table['after']) { ?>
        <a class="uif-btn uif-btn-sm uif-btn-outline-neutral" href="<?php echo $escape($url . '?' . $query(['workspace' => $table['workspace']])); ?>">First rows</a>
    <?php } ?>
    <?php if ($table['more']) { ?>
        <a class="uif-btn uif-btn-sm uif-btn-outline-neutral" href="<?php echo $escape($url . '?' . $query(['workspace' => $table['workspace'], 'after' => end($table['rows'])['id']])); ?>">Next rows</a>
    <?php } ?>
</div>
