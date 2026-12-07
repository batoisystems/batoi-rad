<?php
$space = $this->runData['data']['space'] ?? [];
$radAdminUrl = $this->runData['route']['rad_admin_url'];
$csrf = htmlspecialchars($this->runData['request']->csrf_token ?? '', ENT_QUOTES);
$searchEndpoint = $this->runData['data']['search_endpoint'] ?? ($radAdminUrl . '/membership/searchEntities');
?>

<div class="uif-card rad-border-0 uif-shadow-sm uif-mb-4 uif-bg-muted">
    <div class="uif-card-body uif-p-4">
        <div class="uif-form-grid-12 rad-grid rad-g-3 uif-items-start">
            <div class="rad-col-lg-8">
                <div class="rad-text-uppercase uif-text-muted uif-text-sm rad-fw-semibold uif-mb-2">Ownership</div>
                <h2 class="rad-h3 uif-mb-2">Assign a primary owner for <?php echo htmlspecialchars((string)($space['s_name'] ?? 'this workspace')); ?></h2>
                <p class="uif-text-muted rad-mb-0">Pick an active user to serve as the accountable owner for governance, maintenance, and operational follow-up.</p>
            </div>
            <div class="rad-col-lg-4">
                <div class="uif-card rad-border-0 shadow-sm-sm rad-h-full">
                    <div class="uif-card-body">
                        <div class="uif-text-sm uif-text-muted">Workspace UID</div>
                        <div class="rad-fw-semibold"><?php echo htmlspecialchars((string)($space['uid'] ?? '')); ?></div>
                        <div class="uif-text-sm uif-text-muted uif-mt-2">Current slug</div>
                        <div class="rad-fw-semibold"><?php echo htmlspecialchars((string)($space['s_slug'] ?? '—')); ?></div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="uif-form-grid-12 rad-grid rad-g-4">
    <div class="rad-col-lg-8">
        <div class="uif-card rad-border-0 uif-shadow-sm">
            <div class="uif-card-body">
                <form method="post">
                    <input type="hidden" name="csrf_token" value="<?php echo $csrf; ?>">
                    <div class="uif-form-grid-12 rad-grid rad-g-3">
                        <div class="uif-col-12 rad-position-relative" id="owner-picker" data-search-endpoint="<?php echo htmlspecialchars($searchEndpoint); ?>">
                            <label class="uif-label">Owner (active user)</label>
                            <input type="hidden" name="s_owner_entity_id" value="">
                            <input type="text" class="uif-input" placeholder="Search by name, email, username, or UID" autocomplete="off" data-owner-input required>
                            <div class="rad-list-group rad-position-absolute uif-w-full uif-shadow-sm uif-hidden uif-mt-1" data-owner-results style="max-height:220px; overflow:auto; z-index:1020;"></div>
                            <div class="rad-field-help">Search and choose a single active user. The selected result will populate the hidden owner ID.</div>
                        </div>
                        <div class="uif-col-12 uif-flex uif-flex-wrap uif-gap-2">
                            <button class="uif-btn rad-btn-primary" type="submit"><span class="rad-me-1" data-uif-icon="save" aria-hidden="true"></span>Save Owner</button>
                            <a class="uif-btn uif-btn-outline-neutral" href="<?php echo htmlspecialchars($radAdminUrl . '/space/viewone/' . ($space['uid'] ?? '')); ?>">
                                <span class="rad-me-1" data-uif-icon="arrow-left" aria-hidden="true"></span>Back to Workspace
                            </a>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <div class="rad-col-lg-4">
        <div class="uif-card rad-border-0 uif-shadow-sm rad-h-full">
            <div class="uif-card-body">
                <h3 class="rad-h5 uif-mb-3">What this affects</h3>
                <ul class="uif-text-sm uif-text-muted rad-mb-0 rad-ps-3">
                    <li>The owner becomes the default accountable user shown on workspace detail pages.</li>
                    <li>Missing-owner diagnostics on the workspace list disappear once assigned.</li>
                    <li>You can reassign ownership later without changing memberships.</li>
                </ul>
            </div>
        </div>
    </div>
</div>

<script>
(() => {
    const container = document.getElementById('owner-picker');
    if (!container) return;
    const input = container.querySelector('[data-owner-input]');
    const resultsEl = container.querySelector('[data-owner-results]');
    const hiddenId = container.querySelector('input[name="s_owner_entity_id"]');
    const endpoint = container.dataset.searchEndpoint || '';
    const csrf = document.querySelector('meta[name="rad-csrf"]')?.getAttribute('content') || '';
    let debounceTimer = null;

    const clearResults = () => {
        resultsEl.innerHTML = '';
        resultsEl.classList.add('uif-hidden');
    };

    const setSelection = (id, label) => {
        hiddenId.value = id;
        input.value = label;
        clearResults();
    };

    const renderResults = (items) => {
        resultsEl.innerHTML = '';
        if (!items.length) {
            clearResults();
            return;
        }
        items.forEach((item) => {
            const button = document.createElement('button');
            button.type = 'button';
            button.className = 'rad-list-group-item rad-list-group-item-action';
            const label = `${item.s_name || 'User'} (@${item.s_identity || ''}) — #${item.id}`;
            button.textContent = label;
            button.addEventListener('click', () => setSelection(item.id, label));
            resultsEl.appendChild(button);
        });
        resultsEl.classList.remove('uif-hidden');
    };

    const search = async (term) => {
        if (!endpoint || term.length < 2) {
            clearResults();
            return;
        }
        try {
            const res = await fetch(`${endpoint}?q=${encodeURIComponent(term)}`, {
                headers: csrf ? {'X-CSRF-Token': csrf} : {},
            });
            if (!res.ok) {
                clearResults();
                return;
            }
            const data = await res.json();
            renderResults(Array.isArray(data) ? data : []);
        } catch (e) {
            clearResults();
        }
    };

    input.addEventListener('input', () => {
        hiddenId.value = '';
        clearTimeout(debounceTimer);
        debounceTimer = setTimeout(() => search(input.value.trim()), 250);
    });

    document.addEventListener('click', (event) => {
        if (!container.contains(event.target)) {
            clearResults();
        }
    });
})();
</script>
