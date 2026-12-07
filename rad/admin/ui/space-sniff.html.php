<?php
$space = $this->runData['data']['space'] ?? [];
$payload = $this->runData['data']['sniff_payload'] ?? [];
$roles = $payload['roles'] ?? [];
$assignments = $payload['assignments'] ?? [];
$jsonPayload = json_encode($payload, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES);
?>

<div class="uif-flex uif-justify-between uif-items-center uif-mb-3 uif-flex-wrap uif-gap-2">
    <a href="<?php echo htmlspecialchars($this->runData['route']['backlink']); ?>" class="uif-btn uif-btn-outline-neutral">
        <span data-uif-icon="arrow-left" aria-hidden="true"></span> Back to Workspace
    </a>
    <button type="button" class="uif-btn rad-btn-primary" id="copySniffPayload">
        <span data-uif-icon="clipboard" aria-hidden="true"></span> Copy JSON
    </button>
</div>

<div class="uif-card uif-mb-3">
    <div class="uif-card-body uif-flex uif-justify-between uif-items-center uif-flex-wrap uif-gap-3">
        <div>
            <h2 class="rad-h5 uif-mb-1">Meta Sniff: <?php echo htmlspecialchars($space['s_name'] ?? ''); ?></h2>
            <div class="uif-text-muted uif-text-sm">ID: <?php echo (int)($space['id'] ?? 0); ?> · UID: <code><?php echo htmlspecialchars($space['uid'] ?? ''); ?></code></div>
        </div>
        <div class="uif-flex uif-flex-wrap uif-gap-2">
            <span class="uif-badge uif-bg-surface rad-text-dark">Slug: <?php echo htmlspecialchars($space['s_slug'] ?? ''); ?></span>
            <span class="uif-badge rad-bg-info rad-text-dark"><?php echo count($roles); ?> roles</span>
            <span class="uif-badge rad-bg-secondary"><?php echo count($assignments); ?> assignments</span>
        </div>
    </div>
</div>

<div class="uif-card uif-mb-3">
    <div class="rad-card-header uif-bg-elevated">
        <strong>JSON Payload</strong>
        <div class="uif-text-sm uif-text-muted">Includes workspace metadata, distinct roles, and current workspace assignments.</div>
    </div>
    <div class="uif-card-body">
        <pre class="rad-bg-dark rad-text-light uif-rounded uif-p-3 rad-mb-0" style="white-space: pre-wrap;" id="sniffPayloadBlock"><?php echo htmlspecialchars($jsonPayload ?? '', ENT_QUOTES, 'UTF-8'); ?></pre>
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

<script>
document.addEventListener('DOMContentLoaded', function () {
    var copyBtn = document.getElementById('copySniffPayload');
    var payloadBlock = document.getElementById('sniffPayloadBlock');
    if (!copyBtn || !payloadBlock) {
        return;
    }
    copyBtn.addEventListener('click', function () {
        var text = payloadBlock.textContent || '';
        navigator.clipboard.writeText(text).then(function () {
            copyBtn.classList.remove('rad-btn-primary');
            copyBtn.classList.add('uif-btn-success');
            copyBtn.innerHTML = '<span data-uif-icon="check-check" aria-hidden="true"></span> Copied';
            setTimeout(function () {
                copyBtn.classList.remove('uif-btn-success');
                copyBtn.classList.add('rad-btn-primary');
                copyBtn.innerHTML = '<span data-uif-icon="clipboard" aria-hidden="true"></span> Copy JSON';
            }, 1200);
        });
    });
});
</script>
