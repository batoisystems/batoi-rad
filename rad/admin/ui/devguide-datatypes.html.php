<?php
$types = $this->runData['data']['field_types'] ?? [];
?>

<?php if (empty($types)) { ?>
    <div class="uif-alert uif-alert-warning rad-mb-0">No data field types found in <code>s_data_field_type</code>. Add definitions to view them here.</div>
<?php } else { ?>
    <div class="uif-flex uif-justify-between uif-items-center uif-mb-2">
        <div class="uif-text-muted uif-text-sm"><?php echo count($types); ?> field types</div>
        <input aria-label="Search Developer guide" type="search" id="typesFilter" class="uif-input rad-form-control-sm" placeholder="Filter by name or description" style="max-width:280px;">
    </div>
    <div class="uif-table-scroll">
        <table class="uif-table rad-table-sm rad-align-middle" id="typesTable">
            <thead>
                <tr>
                    <th>Name</th>
                    <th>Description</th>
                    <th>Definition</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($types as $row): ?>
                    <tr data-name="<?php echo htmlspecialchars(strtolower(($row['s_name'] ?? '') . ' ' . ($row['s_description'] ?? ''))); ?>">
                        <td class="rad-fw-semibold"><?php echo htmlspecialchars($row['s_name'] ?? ''); ?></td>
                        <td class="uif-text-muted uif-text-sm"><?php echo htmlspecialchars($row['s_description'] ?? ''); ?></td>
                        <td class="uif-text-sm"><code><?php
                            $def = $row['s_definition'] ?? '';
                            $decoded = json_decode($def, true);
                            echo htmlspecialchars($decoded ? json_encode($decoded, JSON_PRETTY_PRINT) : (string)$def);
                        ?></code></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
<?php } ?>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const input = document.getElementById('typesFilter');
    const rows = document.querySelectorAll('#typesTable tbody tr');
    if (!input) return;
    input.addEventListener('input', function() {
        const q = (input.value || '').toLowerCase();
        rows.forEach(row => {
            const hay = row.getAttribute('data-name') || '';
            row.classList.toggle('uif-hidden', q && !hay.includes(q));
        });
    });
});
</script>
