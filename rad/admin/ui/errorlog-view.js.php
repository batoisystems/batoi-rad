<script>
document.addEventListener('DOMContentLoaded', function() {
    const purgeSelect = document.getElementById('purge-window');
    const warning = document.getElementById('purge-warning');
    const confirmBtn = document.getElementById('purge-confirm');

    if (!purgeSelect || !warning || !confirmBtn) {
        return;
    }

    purgeSelect.addEventListener('change', function() {
        const label = this.options[this.selectedIndex]?.text || '';
        if (label) {
            warning.textContent = 'This will delete logs ' + label.toLowerCase() + '. This action cannot be undone.';
            confirmBtn.disabled = false;
        } else {
            warning.textContent = 'Select a window to see what will be removed.';
            confirmBtn.disabled = true;
        }
    });
});
</script>
