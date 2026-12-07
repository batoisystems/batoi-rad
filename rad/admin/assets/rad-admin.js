(() => {
    const uif = window.BatoiUIF;

    function getDialog(target) {
        const dialog = typeof target === 'string' ? document.querySelector(target) : target;
        return {
            show() {
                if (!(dialog instanceof HTMLDialogElement) || dialog.open) return;
                dialog.showModal();
            },
            hide() {
                if (dialog instanceof HTMLDialogElement && dialog.open) dialog.close();
            },
        };
    }

    function setIcon(element, name) {
        if (element) element.dataset.uifIcon = name;
    }

    function initTooltips(root = document) {
        root.querySelectorAll('[data-uif="tooltip"]').forEach(element => uif.initComponent(element));
    }

    window.RadAdminUI = {
        getModal: getDialog,
        setIcon,
        initTooltips,
        showToast(message, type = 'success') {
            uif.showToast(message || 'Done.', { type });
        },
    };

    function targetOf(trigger) {
        const linkTarget = trigger.getAttribute('href');
        const id = trigger.dataset.radTarget || trigger.getAttribute('aria-controls')
            || (linkTarget?.startsWith('#') ? linkTarget : null);
        return id ? document.getElementById(id.replace(/^#/, '')) : null;
    }

    // The permission matrix restores the selected tab from the URL.
    function selectTab(tab, focus = false) {
        const list = tab.closest('[data-rad-tabs]');
        list.querySelectorAll('[role="tab"]').forEach(item => {
            const selected = item === tab;
            const panel = targetOf(item);
            item.classList.toggle('active', selected);
            item.setAttribute('aria-selected', String(selected));
            item.tabIndex = selected ? 0 : -1;
            if (panel) {
                panel.hidden = !selected;
                if (item.id) panel.setAttribute('aria-labelledby', item.id);
            }
        });
        if (focus) {
            tab.focus();
            tab.dispatchEvent(new Event('rad:tab-activated'));
        }
    }

    function initialize() {
        uif.start();
        document.querySelectorAll('[data-uif="dropdown"]').forEach(menu => {
            const trigger = menu.querySelector('[data-uif-role="trigger"]');
            const panel = menu.querySelector('[data-uif-role="panel"]');
            if (!trigger || !panel) return;
            // UIF initially positions the panel before revealing it. Use its real width.
            new MutationObserver(() => {
                if (trigger.getAttribute('aria-expanded') === 'true') {
                    uif.positionOverlay(trigger, panel, { placement: 'bottom-end', offset: 4 });
                }
            }).observe(trigger, { attributes: true, attributeFilter: ['aria-expanded'] });
        });
        document.querySelectorAll('[data-rad-tabs]').forEach(list => {
            const tabs = Array.from(list.querySelectorAll('[role="tab"]'));
            tabs.forEach((tab, index) => {
                if (!tab.id) tab.id = targetOf(tab)?.id + '-tab';
                if (targetOf(tab)) tab.setAttribute('aria-controls', targetOf(tab).id);
                tab.addEventListener('click', event => {
                    event.preventDefault();
                    selectTab(tab, true);
                });
                tab.addEventListener('keydown', event => {
                    const next = {
                        ArrowRight: (index + 1) % tabs.length,
                        ArrowLeft: (index + tabs.length - 1) % tabs.length,
                        Home: 0,
                        End: tabs.length - 1,
                    }[event.key];
                    if (next === undefined) return;
                    event.preventDefault();
                    selectTab(tabs[next], true);
                });
            });
            const selected = tabs.find(tab => tab.classList.contains('active')) || tabs[0];
            if (selected) selectTab(selected);
        });

        document.querySelectorAll('[data-rad-toggle="disclosure"]').forEach(trigger => {
            const target = targetOf(trigger);
            if (!target) return;
            trigger.setAttribute('aria-controls', target.id);
            trigger.setAttribute('aria-expanded', String(!target.hidden));
        });

        document.addEventListener('click', event => {
            const trigger = event.target instanceof Element
                ? event.target.closest('[data-rad-open], [data-rad-close], [data-rad-toggle="disclosure"]')
                : null;
            if (!trigger) return;

            event.preventDefault();
            if (trigger.hasAttribute('data-rad-open')) {
                getDialog(targetOf(trigger)).show();
            } else if (trigger.hasAttribute('data-rad-close')) {
                const dialog = trigger.closest('dialog');
                if (dialog) getDialog(dialog).hide();
                else trigger.closest('.uif-alert')?.setAttribute('hidden', '');
            } else {
                const panel = targetOf(trigger);
                if (!panel) return;
                const open = panel.hidden;
                const parent = panel.dataset.radGroup && document.getElementById(panel.dataset.radGroup.replace(/^#/, ''));
                if (open && parent) {
                    parent.querySelectorAll('[data-rad-toggle="disclosure"]').forEach(other => {
                        const sibling = targetOf(other);
                        if (sibling && sibling !== panel && sibling.dataset.radGroup === panel.dataset.radGroup) {
                            sibling.hidden = true;
                            other.classList.add('rad-collapsed');
                            other.setAttribute('aria-expanded', 'false');
                        }
                    });
                }
                panel.hidden = !open;
                trigger.classList.toggle('rad-collapsed', !open);
                trigger.setAttribute('aria-expanded', String(open));
            }
        });

        // Fragment inserts and icon changes use the same UIF registry as first render.
        new MutationObserver(records => {
            for (const record of records) {
                if (record.type === 'attributes') {
                    delete record.target.dataset.uifIconMounted;
                    uif.mountIcons(record.target);
                } else {
                    for (const added of record.addedNodes) {
                        if (added instanceof HTMLElement) uif.mountIcons(added);
                    }
                }
            }
        }).observe(document.body, { subtree: true, childList: true, attributes: true, attributeFilter: ['data-uif-icon'] });
    }

    document.addEventListener('DOMContentLoaded', initialize, { once: true });
})();
