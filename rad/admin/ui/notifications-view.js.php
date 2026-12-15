<script>
(() => {
    const form = document.getElementById('rad-notifications-actions');
    const selectPage = document.getElementById('rad-notif-select-page');
    if (!form || !selectPage) return;

    const inputs = [...form.querySelectorAll('input[name="selected[]"]')];
    const controls = [...form.querySelectorAll('[data-notif-bulk]')];
    const selection = document.getElementById('rad-notif-selection');
    document.getElementById('rad-notif-select-page-label').hidden = false;

    const updateSelection = () => {
        const checked = inputs.filter(input => input.checked);
        selectPage.checked = checked.length === inputs.length;
        selectPage.indeterminate = checked.length > 0 && !selectPage.checked;
        controls.forEach(button => {
            button.disabled = button.dataset.notifBulk === 'read'
                ? !checked.some(input => input.hasAttribute('data-unread'))
                : checked.length === 0;
        });
        selection.textContent = checked.length ? checked.length + ' selected' : '';
    };

    form.addEventListener('change', event => {
        if (event.target === selectPage) inputs.forEach(input => { input.checked = selectPage.checked; });
        updateSelection();
    });
    updateSelection();
})();
</script>
