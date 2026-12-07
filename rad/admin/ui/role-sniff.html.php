<?php
$payload = $this->runData['data']['sniff_payload'] ?? [];
$mode = $this->runData['data']['sniff_mode'] ?? 'single';
$jsonPayload = json_encode($payload, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES);

if ($mode === 'collection') {
    $roles = $payload['roles'] ?? [];
    $platformPayload = [
        'object' => $payload['object'] ?? ['kind' => 'role_collection'],
        'filters' => $payload['filters'] ?? [],
        'roles' => $payload['roles_by_scope']['platform'] ?? [],
        'stats' => [
            'total' => count($payload['roles_by_scope']['platform'] ?? []),
            'scope' => 'platform',
        ],
    ];
    $workspacePayload = [
        'object' => $payload['object'] ?? ['kind' => 'role_collection'],
        'filters' => $payload['filters'] ?? [],
        'roles' => $payload['roles_by_scope']['workspace'] ?? [],
        'stats' => [
            'total' => count($payload['roles_by_scope']['workspace'] ?? []),
            'scope' => 'workspace',
        ],
    ];
    $platformJson = json_encode($platformPayload, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES);
    $workspaceJson = json_encode($workspacePayload, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES);
?>
<div class="uif-flex uif-justify-between uif-items-center uif-mb-3 uif-flex-wrap uif-gap-2">
    <a href="<?php echo htmlspecialchars($this->runData['route']['backlink']); ?>" class="uif-btn uif-btn-outline-neutral">
        <span data-uif-icon="arrow-left" aria-hidden="true"></span> Back to Roles
    </a>
    <div class="uif-flex uif-flex-wrap uif-gap-2">
        <button type="button" class="uif-btn rad-btn-primary sniff-copy-btn" data-copy-target="sniffPayloadBlock">
            <span data-uif-icon="clipboard" aria-hidden="true"></span> Copy All JSON
        </button>
        <button type="button" class="uif-btn uif-btn-outline-neutral sniff-copy-btn" data-copy-target="platformPayloadBlock">
            <span data-uif-icon="clipboard" aria-hidden="true"></span> Copy Platform Roles
        </button>
        <button type="button" class="uif-btn uif-btn-outline-primary sniff-copy-btn" data-copy-target="workspacePayloadBlock">
            <span data-uif-icon="clipboard" aria-hidden="true"></span> Copy Workspace Roles
        </button>
    </div>
</div>

<div class="uif-card uif-mb-3">
    <div class="uif-card-body uif-flex uif-justify-between uif-items-center uif-flex-wrap uif-gap-3">
        <div>
            <h2 class="rad-h5 uif-mb-1">Meta Sniff: Role Catalog</h2>
            <div class="uif-text-muted uif-text-sm">Includes the role list for the current filter state.</div>
        </div>
        <div class="uif-flex uif-flex-wrap uif-gap-2">
            <span class="uif-badge rad-bg-secondary"><?php echo (int)($payload['stats']['total'] ?? count($roles)); ?> total</span>
            <span class="uif-badge rad-bg-dark"><?php echo (int)($payload['stats']['platform'] ?? 0); ?> platform</span>
            <span class="uif-badge rad-bg-primary"><?php echo (int)($payload['stats']['workspace'] ?? 0); ?> workspace</span>
        </div>
    </div>
</div>

<div class="uif-card uif-mb-3">
    <div class="rad-card-header uif-bg-elevated">
        <strong>JSON Payload</strong>
        <div class="uif-text-sm uif-text-muted">Full role list payload for the current catalog filter.</div>
    </div>
    <div class="uif-card-body">
        <pre class="rad-bg-dark rad-text-light uif-rounded uif-p-3 rad-mb-0" style="white-space: pre-wrap;" id="sniffPayloadBlock"><?php echo htmlspecialchars($jsonPayload ?? '', ENT_QUOTES, 'UTF-8'); ?></pre>
    </div>
</div>

<div class="uif-form-grid-12 rad-grid rad-g-3 uif-mb-3">
    <div class="rad-col-lg-6">
        <div class="uif-card rad-h-full">
            <div class="rad-card-header uif-bg-elevated uif-flex uif-justify-between uif-items-center">
                <strong>Platform Roles JSON</strong>
                <span class="uif-text-muted uif-text-sm"><?php echo count($platformPayload['roles']); ?> roles</span>
            </div>
            <div class="uif-card-body">
                <pre class="uif-bg-surface uif-rounded uif-p-3 rad-mb-0" style="white-space: pre-wrap;" id="platformPayloadBlock"><?php echo htmlspecialchars($platformJson ?? '', ENT_QUOTES, 'UTF-8'); ?></pre>
            </div>
        </div>
    </div>
    <div class="rad-col-lg-6">
        <div class="uif-card rad-h-full">
            <div class="rad-card-header uif-bg-elevated uif-flex uif-justify-between uif-items-center">
                <strong>Workspace Roles JSON</strong>
                <span class="uif-text-muted uif-text-sm"><?php echo count($workspacePayload['roles']); ?> roles</span>
            </div>
            <div class="uif-card-body">
                <pre class="uif-bg-surface uif-rounded uif-p-3 rad-mb-0" style="white-space: pre-wrap;" id="workspacePayloadBlock"><?php echo htmlspecialchars($workspaceJson ?? '', ENT_QUOTES, 'UTF-8'); ?></pre>
            </div>
        </div>
    </div>
</div>

<?php if (!empty($roles)) { ?>
<div class="uif-card uif-mb-3">
    <div class="rad-card-header uif-bg-elevated uif-flex uif-justify-between uif-items-center">
        <strong>Roles</strong>
        <span class="uif-text-muted uif-text-sm"><?php echo count($roles); ?> total</span>
    </div>
    <div class="uif-card-body">
        <div class="uif-table-scroll">
            <table class="uif-table rad-table-sm rad-align-middle rad-mb-0">
                <thead>
                    <tr>
                        <th>Role</th>
                        <th>Type/Scope</th>
                        <th>ID</th>
                        <th>UID</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($roles as $role) { ?>
                    <tr>
                        <td class="rad-fw-semibold"><?php echo htmlspecialchars($role['role'] ?? ''); ?></td>
                        <td><?php echo htmlspecialchars($role['type'] ?? ''); ?></td>
                        <td><?php echo (int)($role['id'] ?? 0); ?></td>
                        <td><code><?php echo htmlspecialchars($role['uid'] ?? ''); ?></code></td>
                    </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
<?php } ?>
<?php } else { ?>
<?php
$role = $this->runData['data']['role'] ?? [];
$assignments = $payload['assignments'] ?? [];
$defaultRoute = $payload['default_route'] ?? null;
?>
<div class="uif-flex uif-justify-between uif-items-center uif-mb-3 uif-flex-wrap uif-gap-2">
    <a href="<?php echo htmlspecialchars($this->runData['route']['backlink']); ?>" class="uif-btn uif-btn-outline-neutral">
        <span data-uif-icon="arrow-left" aria-hidden="true"></span> Back to Role
    </a>
    <button type="button" class="uif-btn rad-btn-primary sniff-copy-btn" data-copy-target="sniffPayloadBlock">
        <span data-uif-icon="clipboard" aria-hidden="true"></span> Copy JSON
    </button>
</div>

<div class="uif-card uif-mb-3">
    <div class="uif-card-body uif-flex uif-justify-between uif-items-center uif-flex-wrap uif-gap-3">
        <div>
            <h2 class="rad-h5 uif-mb-1">Meta Sniff: <?php echo htmlspecialchars($role['s_role_name'] ?? ''); ?></h2>
            <div class="uif-text-muted uif-text-sm">ID: <?php echo (int)($role['id'] ?? 0); ?> · UID: <code><?php echo htmlspecialchars($role['uid'] ?? ''); ?></code></div>
        </div>
        <div class="uif-flex uif-flex-wrap uif-gap-2">
            <span class="uif-badge uif-bg-surface rad-text-dark">Type/Scope: <?php echo htmlspecialchars($role['s_scope'] ?? ''); ?></span>
            <?php if (!empty($role['s_code'])) { ?>
                <span class="uif-badge uif-bg-surface rad-text-dark">Code: <?php echo htmlspecialchars($role['s_code']); ?></span>
            <?php } ?>
            <span class="uif-badge rad-bg-info rad-text-dark"><?php echo count($assignments); ?> assignments</span>
        </div>
    </div>
</div>

<div class="uif-card uif-mb-3">
    <div class="rad-card-header uif-bg-elevated">
        <strong>JSON Payload</strong>
        <div class="uif-text-sm uif-text-muted">Includes role metadata, default route, and assignment records.</div>
    </div>
    <div class="uif-card-body">
        <pre class="rad-bg-dark rad-text-light uif-rounded uif-p-3 rad-mb-0" style="white-space: pre-wrap;" id="sniffPayloadBlock"><?php echo htmlspecialchars($jsonPayload ?? '', ENT_QUOTES, 'UTF-8'); ?></pre>
    </div>
</div>

<?php if ($defaultRoute) { ?>
<div class="uif-card uif-mb-3">
    <div class="rad-card-header uif-bg-elevated">
        <strong>Default Route</strong>
    </div>
    <div class="uif-card-body">
        <div class="uif-text-muted uif-text-sm">Name</div>
        <div class="rad-fw-semibold"><?php echo htmlspecialchars($defaultRoute['name'] ?? ''); ?></div>
        <div class="uif-text-muted uif-text-sm uif-mt-2">ID: <?php echo (int)($defaultRoute['id'] ?? 0); ?> · UID: <code><?php echo htmlspecialchars($defaultRoute['uid'] ?? ''); ?></code></div>
    </div>
</div>
<?php } ?>
<?php } ?>

<script>
document.addEventListener('DOMContentLoaded', function () {
    document.querySelectorAll('.sniff-copy-btn').forEach(function (button) {
        button.addEventListener('click', function () {
            var targetId = button.getAttribute('data-copy-target');
            var payloadBlock = document.getElementById(targetId);
            if (!payloadBlock) {
                return;
            }
            var text = payloadBlock.textContent || '';
            navigator.clipboard.writeText(text).then(function () {
                var originalHtml = button.innerHTML;
                var originalClasses = button.className;
                button.classList.remove('rad-btn-primary', 'uif-btn-outline-primary', 'uif-btn-outline-neutral');
                button.classList.add('uif-btn-success');
                button.innerHTML = '<span data-uif-icon="check-check" aria-hidden="true"></span> Copied';
                setTimeout(function () {
                    button.className = originalClasses;
                    button.innerHTML = originalHtml;
                }, 1200);
            });
        });
    });
});
</script>
