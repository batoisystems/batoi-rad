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

    function initPageFilters() {
        document.querySelectorAll('[data-rad-filter]').forEach(root => {
            const input = root.querySelector('[data-rad-filter-input]');
            const status = root.querySelector('[data-rad-filter-status]');
            const items = Array.from(root.querySelectorAll('[data-rad-filter-item]'), element => ({
                element, text: element.dataset.radFilterItem.toLowerCase(),
            }));
            const groups = root.querySelectorAll('[data-rad-filter-group]');
            const index = root.querySelector('[data-rad-filter-index]');
            const sectionLinks = index ? [...index.querySelectorAll('[data-rad-filter-jump]')] : [];
            const empty = root.querySelector('[data-rad-filter-empty]');
            const clear = root.querySelector('[data-rad-filter-clear]');
            let timer;
            const apply = () => {
                const terms = input.value.toLowerCase().trim().split(/\s+/).filter(Boolean);
                let matches = 0;
                items.forEach(({ element, text }) => {
                    element.hidden = !terms.every(term => text.includes(term));
                    if (!element.hidden) matches++;
                });
                groups.forEach(group => {
                    group.hidden = !group.querySelector('[data-rad-filter-item]:not([hidden])');
                });
                sectionLinks.forEach(link => {
                    const target = document.getElementById(link.hash.slice(1));
                    link.hidden = !target || target.hidden;
                });
                if (index) index.hidden = matches === 0;
                if (empty) empty.hidden = matches > 0;
                if (clear) clear.hidden = terms.length === 0;
                window.clearTimeout(timer);
                timer = window.setTimeout(() => {
                    status.textContent = matches ? matches + (matches === 1 ? ' result' : ' results') : 'No matching pages.';
                }, 180);
            };
            input.addEventListener('input', apply);
            apply();
        });
    }

    function initFormValidation() {
        const forms = document.querySelectorAll('main form.needs-validation, main form[data-rad-validation]');
        forms.forEach(form => {
            // Native navigation, server validation, and CSRF handling still apply.
            form.noValidate = false;
            const isValidatable = field => field.form === form && field.willValidate && field.name;
            const controls = () => Array.from(form.elements).filter(isValidatable);
            controls().forEach(field => {
                if (!field.hasAttribute('aria-invalid')) field.setAttribute('aria-invalid', 'false');
            });
            let frame;
            form.addEventListener('invalid', event => {
                const field = event.target;
                if (!isValidatable(field)) return;
                field.setAttribute('aria-invalid', 'true');
                const feedback = field.parentElement.querySelector('.rad-invalid-feedback');
                if (feedback) {
                    feedback.id ||= field.id ? field.id + '-feedback' : '';
                    if (feedback.id) {
                        const descriptions = new Set((field.getAttribute('aria-describedby') || '').split(/\s+/).filter(Boolean));
                        descriptions.add(feedback.id);
                        field.setAttribute('aria-describedby', Array.from(descriptions).join(' '));
                    }
                }
                cancelAnimationFrame(frame);
                frame = requestAnimationFrame(() => {
                    form.querySelector('.uif-error-summary')?.remove();
                    const errors = Object.fromEntries(controls().filter(input => !input.validity.valid).map(input => {
                        const label = input.labels?.[0]?.textContent.trim().replace(/\s*\*$/, '') || input.getAttribute('aria-label');
                        return [input.name, [label ? label + ' — ' + input.validationMessage : input.validationMessage]];
                    }));
                    if (Object.keys(errors).length) uif.showErrorSummary(form, errors);
                });
            }, true);
            const clear = event => {
                const field = event.target;
                if (!isValidatable(field) || !field.validity.valid || field.getAttribute('aria-invalid') !== 'true') return;
                field.setAttribute('aria-invalid', 'false');
                const next = (field.getAttribute('aria-describedby') || '').split(/\s+/).filter(id => id && id !== field.id + '-feedback');
                if (next.length) field.setAttribute('aria-describedby', next.join(' '));
                else field.removeAttribute('aria-describedby');
                form.querySelector('.uif-error-summary')?.remove();
            };
            form.addEventListener('input', clear);
            form.addEventListener('change', clear);
        });
    }

    function initScopedLists() {
        document.querySelectorAll('[data-rad-table-scope]').forEach(scope => {
            const table = scope.querySelector('table');
            const status = scope.querySelector('[data-rad-table-status]');
            const search = scope.querySelector('[data-uif-table-filter]');
            if (!(table instanceof HTMLTableElement) || !status || !search || !table.tBodies.length) return;
            const rows = Array.from(table.tBodies[0].rows);
            let timer;
            const announce = () => {
                clearTimeout(timer);
                timer = setTimeout(() => {
                    const count = rows.filter(row => !row.hidden && row.style.display !== 'none').length;
                    status.textContent = count ? count + (count === 1 ? ' result' : ' results') : 'No matching records.';
                }, 180);
            };
            uif.initScopedTable(table, scope);
            search.addEventListener('input', announce);
        });
    }

    function initSidebar() {
        const toggle = document.getElementById('sidebarToggle');
        const mobileToggle = document.getElementById('rad-mobile-nav-toggle');
        const sidebar = document.getElementById('rad-sidebar');
        if (!toggle || !sidebar) return;
        const desktop = matchMedia('(min-width: 992px)');
        const sync = () => {
            const focusedInside = sidebar.contains(document.activeElement);
            const docked = desktop.matches;
            const collapsed = document.body.classList.contains('sidebar-collapsed');
            document.body.classList.toggle('rad-sidebar-docked', docked);
            if (docked) {
                sidebar.removeAttribute('popover');
            } else if (!sidebar.hasAttribute('popover')) {
                sidebar.setAttribute('popover', 'auto');
            }
            toggle.setAttribute('aria-expanded', String(!collapsed));
            sidebar.inert = docked && collapsed;
            if (focusedInside && (!docked || collapsed)) {
                if (docked) toggle.focus();
                else mobileToggle?.focus();
            }
        };
        toggle.addEventListener('click', () => {
            const collapsed = document.body.classList.toggle('sidebar-collapsed');
            sync();
            try {
                localStorage.setItem('rad_admin.sidebar_collapsed', collapsed ? '1' : '0');
            } catch (_) {
                // The sidebar works when storage is unavailable.
            }
        });
        desktop.addEventListener('change', sync);
        sync();
    }

    function initTableScrolling() {
        const containers = Array.from(document.querySelectorAll('main .uif-table-scroll'));
        if (!('ResizeObserver' in window)) return;
        const regions = new Map();
        const observer = new ResizeObserver(records => {
            for (const { target } of records) {
                const region = regions.get(target);
                const scrollable = region.wrapper.scrollWidth > region.wrapper.clientWidth + 1
                    || region.wrapper.scrollHeight > region.wrapper.clientHeight + 1;
                if (scrollable) {
                    region.wrapper.tabIndex = 0;
                    region.wrapper.setAttribute('role', 'region');
                    region.wrapper.setAttribute('aria-label', region.name);
                } else {
                    region.wrapper.removeAttribute('tabindex');
                    region.wrapper.removeAttribute('role');
                    region.wrapper.removeAttribute('aria-label');
                }
            }
        });
        containers.forEach((wrapper, index) => {
            if (wrapper.hasAttribute('aria-label') || wrapper.hasAttribute('aria-labelledby') || wrapper.hasAttribute('tabindex')) return;
            const table = wrapper.querySelector('table');
            if (!table) return;
            const heading = wrapper.closest('.uif-card')?.querySelector('h2,h3,h4,h5')?.textContent?.trim();
            const caption = table.caption?.textContent?.trim();
            const context = caption || heading || (containers.length > 1 ? 'Table ' + (index + 1) : 'Table');
            const region = { wrapper, name: context + ' (scrollable)' };
            regions.set(wrapper, region);
            regions.set(table, region);
            observer.observe(wrapper);
            observer.observe(table);
        });
    }

    function initialize() {
        uif.start();
        initSidebar();
        initFormValidation();
        initScopedLists();
        initPageFilters();
        initTableScrolling();
        const finder = document.getElementById('rad-page-finder');
        if (finder) {
            const search = finder.querySelector('[data-rad-filter-input]');
            finder.addEventListener('keydown', event => {
                if (event.key !== 'Escape' || event.isComposing) return;
                event.preventDefault();
                finder.close();
            }, { capture: true });
            finder.addEventListener('close', () => {
                search.value = '';
                search.dispatchEvent(new Event('input'));
            });
            document.addEventListener('keydown', event => {
                if (event.defaultPrevented || event.repeat || event.altKey || event.shiftKey
                    || !(event.metaKey || event.ctrlKey) || event.key.toLowerCase() !== 'k'
                    || event.target.closest?.('input, textarea, select, [contenteditable], .monaco-editor')) return;
                event.preventDefault();
                getDialog(finder).show();
            });
        }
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
