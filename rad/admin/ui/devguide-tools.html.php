<?php
$tools = $this->runData['data']['tools'] ?? [];
$radAdminUrl = $this->runData['route']['rad_admin_url'] ?? '';
?>

<?php if (empty($tools)) { ?>
    <div class="uif-alert uif-alert-warning rad-mb-0">No tools listed yet.</div>
<?php } else { ?>
    <div class="uif-flex uif-justify-between uif-items-center uif-mb-2">
        <div class="uif-text-muted uif-text-sm"><?php echo count($tools); ?> tools</div>
        <input aria-label="Search Developer guide" type="search" id="toolsFilter" class="uif-input rad-form-control-sm" placeholder="Filter tools by name or path" style="max-width:280px;">
    </div>
    <div class="rad-list-group" id="toolsList">
        <?php foreach ($tools as $tool): ?>
            <a class="rad-list-group-item rad-list-group-item-action uif-flex uif-justify-between uif-items-start tool-item" href="<?php echo htmlspecialchars($radAdminUrl . $tool['path']); ?>" data-name="<?php echo htmlspecialchars(strtolower($tool['name'] . ' ' . $tool['path'] . ' ' . $tool['desc'])); ?>">
                <div>
                    <div class="rad-fw-semibold"><?php echo htmlspecialchars($tool['name']); ?></div>
                    <div class="uif-text-muted uif-text-sm"><?php echo htmlspecialchars($tool['desc']); ?></div>
                    <div class="uif-text-muted uif-text-sm">Path: <code><?php echo htmlspecialchars($tool['path']); ?></code></div>
                </div>
                <span class="rad-fs-4 uif-text-muted" data-uif-icon="arrow-right" aria-hidden="true"></span>
            </a>
        <?php endforeach; ?>
    </div>
<?php } ?>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const input = document.getElementById('toolsFilter');
    const items = document.querySelectorAll('.tool-item');
    if (!input) return;
    input.addEventListener('input', function() {
        const q = (input.value || '').toLowerCase();
        items.forEach(el => {
            const hay = el.getAttribute('data-name') || '';
            el.classList.toggle('uif-hidden', q && !hay.includes(q));
        });
    });
});
</script>
