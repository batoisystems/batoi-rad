<?php
$formSubmissionUrl = $this->runData['route']['url'];
$tenant = $this->runData['data']['tenant'];
$escape = static fn ($value): string => htmlspecialchars((string)$value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
?>
<form action="<?php echo $escape($formSubmissionUrl); ?>" method="post" class="needs-validation">
    <!-- Tenant Name -->
    <div class="uif-field">
        <label for="s_name">Tenant Name <span class="uif-text-danger">*</span></label>
        <input type="text" class="uif-input" name="s_name" id="s_name" value="<?php echo $escape($tenant['s_name'] ?? ''); ?>" aria-required="true" required autocomplete="nope">
        <div class="rad-invalid-feedback">
            Enter a tenant name.
        </div>
        <small id="nameHelp" class="rad-field-help uif-text-muted">The Tenant name can have any characters including blank spaces.</small>
    </div>

    <!-- Tenant Description -->
    <div class="uif-field">
        <label for="s_description">Description</label>
        <textarea class="uif-input" name="s_description" id="s_description" rows="3"><?php echo $escape($tenant['s_description'] ?? ''); ?></textarea>
        <small id="descriptionHelp" class="rad-field-help uif-text-muted">Provide a brief description of the tenant.</small>
    </div>

    <!-- Tenant Users in Roles -->
    <div class="uif-field">
        <h2 class="uif-text-lg">Assign users to roles</h2>
        <?php
        $roles = $this->runData['data']['tenant_roles'];
        $users = $this->runData['data']['tenant_users'];
        $assignedUsers = [];
        foreach (explode(';', (string)($tenant['s_users'] ?? '')) as $assignment) {
            if (str_contains($assignment, ':')) {
                [$roleId, $userIds] = explode(':', $assignment, 2);
                $assignedUsers[$roleId] = explode(',', $userIds);
            }
        }
        ?>
        <div class="uif-table-scroll">
        <table class="uif-table rad-table-bordered">
            <caption class="uif-sr-only">Tenant workspace assignments</caption>
            <thead>
                <tr>
                    <th scope="col">User</th>
                    <?php foreach ($roles as $role): ?>
                        <th scope="col"><?php echo $escape($role['s_role_name']); ?></th>
                    <?php endforeach; ?>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($users as $user): ?>
                    <tr>
                        <td><?php echo $escape($user['s_fullname'] ?? $user['s_name'] ?? ''); ?><br><small><?php echo $escape($user['s_email']); ?></small></td>
                        <?php foreach ($roles as $role): ?>
                            <td>
                                <input type="checkbox" name="s_users[<?php echo (int)$role['id']; ?>][]" value="<?php echo (int)$user['id']; ?>"
                                    aria-label="<?php echo $escape(($user['s_fullname'] ?? $user['s_name'] ?? '') . ' — ' . $role['s_role_name']); ?>"
                                    <?php echo (isset($assignedUsers[$role['id']]) && in_array($user['id'], $assignedUsers[$role['id']])) ? 'checked' : ''; ?>>
                            </td>
                        <?php endforeach; ?>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
        </div>
        <div class="rad-invalid-feedback">
            Please assign users to roles.
        </div>
        <small id="usersHelp" class="rad-field-help uif-text-muted">Select the users for each role in the tenant.</small>
    </div>

    <!-- Tenant Definition -->
    <div class="uif-field">
        <label for="s_definition">Definition <span class="uif-text-danger">*</span></label>
        <textarea class="uif-input" name="s_definition" id="s_definition" rows="3" required aria-describedby="definitionHelp"><?php echo $escape($tenant['s_definition'] ?? '{}'); ?></textarea>
        <div class="rad-invalid-feedback">
            Please provide the definition in JSON format.
        </div>
        <small id="definitionHelp" class="rad-field-help uif-text-muted">Provide the definition in JSON format.</small>
    </div>

    <!-- Submit button with an icon -->
    <button type="submit" class="uif-btn rad-btn-primary">
        <span data-uif-icon="check-circle" aria-hidden="true"></span> Save
    </button>
    <a href="<?php print $this->runData['route']['rad_admin_url'] . '/tenant/view';?>" class="uif-btn uif-btn-outline-neutral">
        <span data-uif-icon="arrow-left" aria-hidden="true"></span> Cancel and Go Back</a>
</form>
