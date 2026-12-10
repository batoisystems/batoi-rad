<?php
$data = $this->runData['data'] ?? [];
$filters = $data['filters'] ?? ['scope' => 'inbox', 'space_id' => 0, 'q' => '', 'severity' => '', 'event_type' => ''];
$scopeOptions = $data['scope_options'] ?? [];
$spaceOptions = $data['space_options'] ?? [];
$notifications = $data['notifications'] ?? [];
$metrics = $data['metrics'] ?? ['total' => 0, 'unread' => 0];
$isSuperAdmin = $data['is_super_admin'] ?? false;
$page = (int)($data['page'] ?? 1);
$pages = (int)($data['pages'] ?? 1);
$perPage = (int)($data['per_page'] ?? 25);
$total = (int)($data['total'] ?? 0);

if (!function_exists('rad_notifications_space_label')) {
    function rad_notifications_space_label(array $spaceOptions, array $row): string {
        $spaceId = (int)($row['space_id'] ?? 0);
        if ($spaceId === 0) {
            return 'Global';
        }
        return $spaceOptions[$spaceId] ?? ('Workspace #' . $spaceId);
    }
}
?>
<div class="uif-card uif-mb-3">
    <div class="uif-card-body">
        <div class="uif-flex uif-flex-wrap uif-gap-2 uif-items-center uif-justify-between">
            <div class="uif-flex uif-flex-wrap uif-gap-2 uif-items-center">
            <?php foreach ($scopeOptions as $value => $label) { ?>
                <?php
                $isActive = $filters['scope'] === $value;
                $url = $this->runData['route']['rad_admin_url'] . '/notifications/view?' . http_build_query([
                    'scope' => $value,
                    'space_id' => $filters['space_id'],
                    'q' => $filters['q'],
                    'severity' => $filters['severity'],
                    'event_type' => $filters['event_type'],
                ]);
                ?>
                <a href="<?php echo htmlspecialchars($url); ?>" class="uif-btn uif-btn-sm <?php echo $isActive ? 'rad-btn-primary' : 'uif-btn-outline-neutral'; ?>">
                    <?php echo htmlspecialchars($label); ?>
                </a>
            <?php } ?>
            </div>
            <?php if (!empty($isSuperAdmin)) { ?>
                <a class="uif-btn uif-btn-outline-primary uif-btn-sm" href="<?php echo $this->runData['route']['rad_admin_url']; ?>/notifications/settings">Settings</a>
            <?php } ?>
        </div>
        <form class="uif-form-grid-12 rad-grid rad-g-3 uif-mt-3" method="get">
            <input type="hidden" name="scope" value="<?php echo htmlspecialchars($filters['scope']); ?>">
            <div class="rad-col-md-4">
                <label for="notifications-view-q" class="uif-label uif-text-sm uif-text-muted">Search</label>
                <input id="notifications-view-q" type="search" name="q" class="uif-input rad-form-control-sm" placeholder="Search message or metadata" value="<?php echo htmlspecialchars($filters['q']); ?>">
            </div>
            <div class="rad-col-md-4">
                <label for="notifications-view-space_id" class="uif-label uif-text-sm uif-text-muted">Workspace</label>
                <select id="notifications-view-space_id" name="space_id" class="uif-input rad-form-select-sm">
                    <option value="0">All Workspaces</option>
                    <?php foreach ($spaceOptions as $spaceId => $name) { ?>
                        <option value="<?php echo $spaceId; ?>" <?php echo ($filters['space_id'] == $spaceId) ? 'selected' : ''; ?>>
                            <?php echo htmlspecialchars($name); ?>
                        </option>
                    <?php } ?>
                </select>
            </div>
            <div class="rad-col-md-4">
                <label for="notifications-view-event_type" class="uif-label uif-text-sm uif-text-muted">Event type</label>
                <input id="notifications-view-event_type" type="text" name="event_type" class="uif-input rad-form-control-sm" placeholder="e.g. membership_role_change" value="<?php echo htmlspecialchars($filters['event_type']); ?>">
            </div>
            <div class="rad-col-md-4">
                <label for="notifications-view-severity" class="uif-label uif-text-sm uif-text-muted">Severity</label>
                <select id="notifications-view-severity" name="severity" class="uif-input rad-form-select-sm">
                    <option value="">All severities</option>
                    <option value="info" <?php echo $filters['severity'] === 'info' ? 'selected' : ''; ?>>Info</option>
                    <option value="warn" <?php echo $filters['severity'] === 'warn' ? 'selected' : ''; ?>>Warn</option>
                    <option value="critical" <?php echo $filters['severity'] === 'critical' ? 'selected' : ''; ?>>Critical</option>
                </select>
            </div>
            <div class="rad-col-md-4 uif-flex uif-items-end">
                <button type="submit" class="uif-btn rad-btn-primary uif-btn-sm rad-me-2">Apply</button>
                <?php if ($filters['q'] !== '' || $filters['space_id'] !== 0 || $filters['severity'] !== '' || $filters['event_type'] !== '') { ?>
                    <a href="<?php echo $this->runData['route']['rad_admin_url']; ?>/notifications/view" class="uif-btn uif-btn-outline-neutral uif-btn-sm">Reset</a>
                <?php } ?>
            </div>
            <div class="rad-col-md-4">
                <label for="notifications-view-per_page" class="uif-label uif-text-sm uif-text-muted">Per page</label>
                <select id="notifications-view-per_page" name="per_page" class="uif-input rad-form-select-sm">
                    <?php foreach ([10, 25, 50, 100, 200] as $value) { ?>
                        <option value="<?php echo $value; ?>" <?php echo $perPage === $value ? 'selected' : ''; ?>>
                            <?php echo $value; ?>
                        </option>
                    <?php } ?>
                </select>
            </div>
        </form>
    </div>
</div>

<form class="uif-card" onsubmit="return false;">
    <div class="rad-card-header uif-flex uif-flex-wrap uif-justify-between uif-items-center uif-gap-2">
        <div>
            <strong><?php echo (int)$metrics['total']; ?> notifications</strong>
            <span class="uif-text-muted uif-text-sm">(<?php echo (int)$metrics['unread']; ?> unread)</span>
        </div>
        <div class="uif-flex uif-gap-2">
            <button type="button" class="uif-btn uif-btn-success uif-btn-sm" id="notif-bulk-read">Mark selected as read</button>
            <button type="button" class="uif-btn uif-btn-outline-danger uif-btn-sm" id="notif-bulk-archive">Archive selected</button>
            <?php if (!empty($notifications) && !empty($canMarkAll)) { ?>
                <button type="button" class="uif-btn uif-btn-outline-primary uif-btn-sm" id="notif-mark-all">Mark all read</button>
            <?php } ?>
        </div>
    </div>
    <div class="uif-table-scroll">
        <table class="uif-table rad-table-sm rad-align-middle rad-mb-0">
            <thead class="rad-table-head">
            <tr>
                <th style="width:32px;"><input type="checkbox" class="rad-form-check-input" aria-label="Select all displayed notifications" onclick="document.querySelectorAll('.notif-check').forEach(cb => cb.checked = this.checked);"></th>
                <th>Message</th>
                <th class="rad-text-nowrap">Scope</th>
                <th class="rad-text-nowrap">Workspace</th>
                <th class="rad-text-nowrap">Severity</th>
                <th class="rad-text-nowrap">Created</th>
                <th></th>
            </tr>
            </thead>
            <tbody>
            <?php if (empty($notifications)) { ?>
                <tr>
                    <td colspan="7" class="uif-text-center uif-py-4 uif-text-muted">
                        No notifications found for the selected filters.
                        <?php if (($filters['scope'] ?? '') !== 'all') { ?>
                            <div class="uif-mt-1">Try widening the scope to “All” or clearing the search.</div>
                        <?php } ?>
                    </td>
                </tr>
            <?php } ?>
            <?php foreach ($notifications as $row) { ?>
                <tr class="<?php echo $row['is_read'] ? '' : 'rad-fw-semibold'; ?>">
                    <td>
                        <input type="checkbox" class="rad-form-check-input notif-check" name="selected[]" aria-label="Select notification <?php echo (int)$row['id']; ?>" value="<?php echo (int)$row['id']; ?>">
                    </td>
                    <td>
                        <div><?php echo htmlspecialchars($row['s_message'] ?? ''); ?></div>
                        <div class="uif-text-sm uif-text-muted">
                            <?php if (!empty($row['metadata']['event_type'])) { ?>
                                <span class="uif-badge rad-bg-secondary-subtle uif-border rad-text-dark rad-me-1"><?php echo htmlspecialchars($row['metadata']['event_type']); ?></span>
                            <?php } ?>
                            <?php if (!empty($row['metadata']['ip'])) { ?>
                                IP: <?php echo htmlspecialchars($row['metadata']['ip']); ?>
                            <?php } ?>
                        </div>
                    </td>
                    <td>
                        <span class="uif-badge <?php echo $row['scope'] === 'user' ? 'rad-bg-info' : ($row['scope'] === 'workspace' ? 'rad-bg-primary' : 'rad-bg-secondary'); ?>">
                            <?php echo htmlspecialchars($row['scope_label']); ?>
                        </span>
                    </td>
                    <td class="rad-text-nowrap"><?php echo htmlspecialchars(rad_notifications_space_label($spaceOptions, $row)); ?></td>
                    <td class="rad-text-nowrap">
                        <?php
                        $severity = $row['severity'] ?? 'info';
                        $badgeClass = 'rad-text-bg-secondary';
                        if ($severity === 'warn') {
                            $badgeClass = 'rad-text-bg-warning';
                        } elseif ($severity === 'critical') {
                            $badgeClass = 'rad-text-bg-danger';
                        } elseif ($severity === 'info') {
                            $badgeClass = 'rad-text-bg-info';
                        }
                        ?>
                        <span class="uif-badge <?php echo $badgeClass; ?>"><?php echo htmlspecialchars(ucfirst($severity)); ?></span>
                    </td>
                    <td class="rad-text-nowrap">
                        <div><?php echo htmlspecialchars($row['relative_time']); ?></div>
                        <div class="uif-text-sm uif-text-muted"><?php echo htmlspecialchars($row['createstamp'] ?? ''); ?></div>
                    </td>
                    <td class="uif-text-right">
                        <div class="rad-btn-group rad-btn-group-sm" role="group">
                            <button type="button" class="uif-btn uif-btn-outline-neutral notif-action-read" data-id="<?php echo (int)$row['id']; ?>">Mark read</button>
                            <button type="button" class="uif-btn uif-btn-outline-danger notif-action-archive" data-id="<?php echo (int)$row['id']; ?>">Archive</button>
                            <?php if (!empty($row['link'])) { ?>
                                <a href="<?php echo htmlspecialchars($row['link']); ?>" target="_blank" class="uif-btn uif-btn-outline-primary">Open</a>
                            <?php } ?>
                        </div>
                    </td>
                </tr>
            <?php } ?>
            </tbody>
        </table>
    </div>
</form>

<?php if ($pages > 1) { ?>
    <?php
    $query = [
        'scope' => $filters['scope'],
        'space_id' => $filters['space_id'],
        'q' => $filters['q'],
        'severity' => $filters['severity'],
        'event_type' => $filters['event_type'],
        'per_page' => $perPage,
    ];
    $baseUrl = $this->runData['route']['rad_admin_url'] . '/notifications/view?';
    $prev = max(1, $page - 1);
    $next = min($pages, $page + 1);
    ?>
    <nav class="uif-mt-3" aria-label="Notification pagination">
        <ul class="uif-pagination">
            <li class="rad-page-item <?php echo $page <= 1 ? 'disabled' : ''; ?>">
                <a class="rad-page-link" href="<?php echo $baseUrl . http_build_query(array_merge($query, ['page' => $prev])); ?>">Previous</a>
            </li>
            <li class="rad-page-item disabled">
                <span class="rad-page-link">Page <?php echo $page; ?> of <?php echo $pages; ?> · <?php echo $total; ?> total</span>
            </li>
            <li class="rad-page-item <?php echo $page >= $pages ? 'disabled' : ''; ?>">
                <a class="rad-page-link" href="<?php echo $baseUrl . http_build_query(array_merge($query, ['page' => $next])); ?>">Next</a>
            </li>
        </ul>
    </nav>
<?php } ?>

<script>
(function () {
    const markUrl = '<?php echo $this->runData['route']['rad_admin_url']; ?>/notifications/markread';
    const archiveUrl = '<?php echo $this->runData['route']['rad_admin_url']; ?>/notifications/archive';
    const markAllBtn = document.getElementById('notif-mark-all');

    function selectedIds() {
        return Array.from(document.querySelectorAll('.notif-check:checked')).map(cb => parseInt(cb.value, 10)).filter(Boolean);
    }

    function performAction(url, ids) {
        if (!ids.length) {
            alert('Select at least one notification.');
            return;
        }
        fetch(url, {
            method: 'POST',
            headers: {'Content-Type': 'application/json'},
            body: JSON.stringify({ids: ids})
        })
            .then(resp => resp.json().then(data => ({ok: resp.ok, data})))
            .then(result => {
                if (!result.ok) {
                    throw new Error(result.data.error || 'Unexpected error');
                }
                window.location.reload();
            })
            .catch(err => alert(err.message || 'Unable to update notifications.'));
    }

    document.getElementById('notif-bulk-read')?.addEventListener('click', () => performAction(markUrl, selectedIds()));
    document.getElementById('notif-bulk-archive')?.addEventListener('click', () => performAction(archiveUrl, selectedIds()));
    markAllBtn?.addEventListener('click', () => performAction(markUrl, 'ALL'));

    document.querySelectorAll('.notif-action-read').forEach(btn => {
        btn.addEventListener('click', () => performAction(markUrl, [parseInt(btn.dataset.id, 10)]));
    });
    document.querySelectorAll('.notif-action-archive').forEach(btn => {
        btn.addEventListener('click', () => performAction(archiveUrl, [parseInt(btn.dataset.id, 10)]));
    });
})();
</script>
