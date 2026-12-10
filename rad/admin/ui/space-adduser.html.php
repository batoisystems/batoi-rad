<?php
$space = $this->runData['data']['space'] ?? [];
$roles = $this->runData['data']['roles'] ?? [];
$assignedIds = $this->runData['data']['assigned_user_ids'] ?? [];
$availableRoles = array_values(array_filter($roles, function ($role) {
    return ($role['s_scope'] ?? 'platform') === 'workspace';
}));
$radAdminUrl = $this->runData['route']['rad_admin_url'];
?>

<div class="uif-card rad-border-0 uif-shadow-sm uif-mb-4 uif-bg-muted">
    <div class="uif-card-body uif-p-4">
        <div class="uif-form-grid-12 rad-grid rad-g-3 uif-items-start">
            <div class="rad-col-lg-8">
                <div class="rad-text-uppercase uif-text-muted uif-text-sm rad-fw-semibold uif-mb-2">Membership Assignment</div>
                <h2 class="rad-h3 uif-mb-2">Add a member to <?php echo htmlspecialchars((string)($space['s_name'] ?? 'this workspace')); ?></h2>
                <p class="uif-text-muted rad-mb-0">Search for an active user, choose a workspace role, and add the membership without leaving the workspace context.</p>
            </div>
            <div class="rad-col-lg-4">
                <div class="uif-card rad-border-0 shadow-sm-sm rad-h-full">
                    <div class="uif-card-body">
                        <div class="uif-text-sm uif-text-muted">Workspace UID</div>
                        <div class="rad-fw-semibold"><?php echo htmlspecialchars((string)($space['uid'] ?? '')); ?></div>
                        <div class="uif-text-sm uif-text-muted uif-mt-3">Already assigned users</div>
                        <div class="rad-fw-semibold"><?php echo number_format(count($assignedIds)); ?></div>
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
                <form action="<?php echo htmlspecialchars($radAdminUrl . '/space/adduser/' . ($space['uid'] ?? '')); ?>" method="post" data-rad-validation>
                    <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($this->runData['request']->csrf_token ?? '', ENT_QUOTES); ?>">
                    <div class="uif-mb-3">
                        <label for="space_user_search" class="uif-label">Search User</label>
                        <input type="text" id="space_user_search" class="uif-input" placeholder="Type name, username, or email">
                        <div class="rad-field-help">Only active users who are not already assigned to this workspace will appear.</div>
                    </div>

                    <div class="uif-mb-3">
                        <label for="s_entity_id" class="uif-label">Select User</label>
                        <select id="s_entity_id" name="s_entity_id" class="uif-input" required>
                            <option value="">Start typing to load matching users</option>
                        </select>
                    </div>

                    <div class="uif-mb-4">
                        <label for="s_role_id" class="uif-label">Workspace Role</label>
                        <select id="s_role_id" name="s_role_id" class="uif-input" required>
                            <option value="">Select a workspace role</option>
                            <?php if (empty($availableRoles)) { ?>
                                <option disabled>No workspace roles available</option>
                            <?php } else { ?>
                                <?php foreach ($availableRoles as $role) { ?>
                                    <option value="<?php echo (int)$role['id']; ?>"><?php echo htmlspecialchars((string)$role['s_role_name']); ?></option>
                                <?php } ?>
                            <?php } ?>
                        </select>
                    </div>

                    <div class="uif-flex uif-flex-wrap uif-gap-2">
                        <button type="submit" class="uif-btn rad-btn-primary" <?php echo empty($availableRoles) ? 'disabled' : ''; ?>>
                            <span class="rad-me-1" data-uif-icon="user-plus" aria-hidden="true"></span>Add Member
                        </button>
                        <a href="<?php echo htmlspecialchars($radAdminUrl . '/space/viewone/' . ($space['uid'] ?? '')); ?>" class="uif-btn uif-btn-outline-neutral">
                            <span class="rad-me-1" data-uif-icon="arrow-left" aria-hidden="true"></span>Back to Workspace
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <div class="rad-col-lg-4">
        <div class="uif-card rad-border-0 uif-shadow-sm rad-h-full">
            <div class="uif-card-body">
                <h3 class="rad-h5 uif-mb-3">Guidance</h3>
                <ul class="uif-text-sm uif-text-muted rad-mb-0 rad-ps-3">
                    <li>Use workspace roles only. Platform roles are intentionally excluded.</li>
                    <li>If no users appear, the workspace may already contain all active users.</li>
                    <li>If no roles appear, create a workspace-scoped role first.</li>
                </ul>
            </div>
        </div>
    </div>
</div>

<script>
(function() {
    const userSelect = document.getElementById('s_entity_id');
    const searchInput = document.getElementById('space_user_search');
    if (!userSelect || !searchInput) {
        return;
    }

    const fetchUsers = async (query) => {
        const url = new URL('<?php echo $radAdminUrl; ?>/space/searchusers/<?php echo htmlspecialchars((string)($space['uid'] ?? ''), ENT_QUOTES); ?>', window.location.origin);
        if (query) {
            url.searchParams.set('q', query);
        }
        try {
            const resp = await fetch(url.toString(), { credentials: 'same-origin' });
            if (!resp.ok) {
                return [];
            }
            const json = await resp.json();
            return json.data || [];
        } catch (e) {
            return [];
        }
    };

    const renderOptions = (users) => {
        userSelect.innerHTML = '';
        const placeholder = document.createElement('option');
        placeholder.value = '';
        placeholder.textContent = users.length ? 'Select a user' : 'No matching users found';
        userSelect.appendChild(placeholder);
        users.forEach((user) => {
            const option = document.createElement('option');
            option.value = user.id;
            option.textContent = `${user.s_name} (${user.s_identity})${user.email ? ' · ' + user.email : ''}`;
            userSelect.appendChild(option);
        });
    };

    let debounceTimer = null;
    const runSearch = async () => {
        const users = await fetchUsers(searchInput.value.trim());
        renderOptions(users);
    };

    searchInput.addEventListener('input', () => {
        clearTimeout(debounceTimer);
        debounceTimer = setTimeout(runSearch, 250);
    });

    runSearch();
})();
</script>
