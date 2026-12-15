<?php
$tables = $this->runData['data']['application_tables'];
$admin = htmlspecialchars($this->runData['route']['rad_admin_url'], ENT_QUOTES, 'UTF-8');
?>
<div class="rad-list-group">
    <?php foreach ($tables as $table) { ?>
        <a class="rad-list-group-item rad-list-group-item-action" href="<?php echo $admin; ?>/appdata/browse/<?php echo rawurlencode($table); ?>">
            <?php echo htmlspecialchars($table, ENT_QUOTES, 'UTF-8'); ?>
        </a>
    <?php } ?>
    <?php if ($tables === []) { ?><p class="uif-text-muted">No application tables on this page.</p><?php } ?>
</div>
<?php if ($this->runData['data']['more_tables']) { ?>
    <a class="uif-btn uif-btn-outline-neutral uif-mt-3" href="<?php echo $admin; ?>/appdata/tables?after=<?php echo rawurlencode(end($tables)); ?>">Next tables</a>
<?php }
?>
