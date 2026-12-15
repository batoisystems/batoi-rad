<?php
$data = $this->runData['data'];
$filters = $data['filters'];
$notifications = $data['rows'];
$archived = $filters['status'] === 'archived';
$total = $data['total'];
$page = $data['page'];
$pages = $data['pages'];
$perPage = $data['per_page'];
$base = $this->runData['route']['rad_admin_url'] . '/notifications/';
$escape = static fn (string $value): string => htmlspecialchars($value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
$url = static function (string $action = 'view', array $changes = []) use ($base, $filters, $perPage, $page, $escape): string {
    $params = array_replace($filters, ['per_page' => $perPage, 'page' => $page], $changes);
    $query = http_build_query(array_filter($params, static fn ($value): bool => $value !== '' && $value !== 0));
    return $escape($base . $action . ($query === '' ? '' : '?' . $query));
};
$statusOptions = ['active' => 'All active', 'unread' => 'Unread', 'read' => 'Read', 'archived' => 'Archived'];
$severities = [
    'info' => ['Info', ''],
    'warn' => ['Warning', 'uif-badge-warning'],
    'critical' => ['Critical', 'uif-badge-danger'],
];
$canFilterWorkspace = in_array($filters['scope'], ['inbox', 'workspace', 'all'], true) && $data['space_options'];
$hasAdvanced = $filters['event_type'] !== '' || $filters['space_id'] > 0 || $perPage !== 25;
$hasFilters = $filters['q'] !== '' || $filters['status'] !== 'active' || $filters['severity'] !== '' || $hasAdvanced;
$eligible = array_filter($notifications, static fn (array $row): bool => $row['can_update']);
$unread = $archived ? [] : array_filter($eligible, static fn (array $row): bool => !$row['is_read']);
?>
<div class="rad-notifications">
    <section class="uif-card rad-notif-panel" aria-labelledby="rad-notif-filter-title">
        <div class="rad-notif-heading">
            <h2 id="rad-notif-filter-title">Filter notifications</h2>
            <?php if ($data['is_super_admin']) { ?>
                <a class="uif-btn uif-btn-sm uif-btn-outline-neutral" href="<?php echo $escape($base . 'settings'); ?>">Notification settings</a>
            <?php } ?>
        </div>
        <nav class="rad-notif-scopes" aria-label="Notification audiences">
            <?php foreach ($data['scope_options'] as $value => $label) { ?>
                <a class="uif-btn uif-btn-sm uif-btn-outline-neutral"
                   href="<?php echo $url('view', ['scope' => $value, 'page' => 0, 'space_id' => 0]); ?>"
                   <?php if ($filters['scope'] === $value) { ?>aria-current="page"<?php } ?>><?php echo $escape($label); ?></a>
            <?php } ?>
        </nav>

        <form class="rad-notif-filters" method="get" action="<?php echo $escape($base . 'view'); ?>">
            <input type="hidden" name="scope" value="<?php echo $escape($filters['scope']); ?>">
            <div class="rad-notif-filter-grid">
                <div class="uif-field">
                    <label class="uif-label" for="rad-notif-query">Search notifications</label>
                    <input class="uif-input" id="rad-notif-query" type="search" name="q" maxlength="200" value="<?php echo $escape($filters['q']); ?>">
                </div>
                <div class="uif-field">
                    <label class="uif-label" for="rad-notif-status">Status</label>
                    <select class="uif-input" id="rad-notif-status" name="status">
                        <?php foreach ($statusOptions as $value => $label) { ?>
                            <option value="<?php echo $escape($value); ?>" <?php if ($filters['status'] === $value) { ?>selected<?php } ?>><?php echo $escape($label); ?></option>
                        <?php } ?>
                    </select>
                </div>
                <div class="uif-field">
                    <label class="uif-label" for="rad-notif-severity">Severity</label>
                    <select class="uif-input" id="rad-notif-severity" name="severity">
                        <option value="">All severities</option>
                        <?php foreach ($severities as $value => [$label]) { ?>
                            <option value="<?php echo $escape($value); ?>" <?php if ($filters['severity'] === $value) { ?>selected<?php } ?>><?php echo $escape($label); ?></option>
                        <?php } ?>
                    </select>
                </div>
            </div>
            <details class="rad-notif-advanced" <?php if ($hasAdvanced) { ?>open<?php } ?>>
                <summary>More filters</summary>
                <div class="rad-notif-filter-grid">
                    <?php if ($canFilterWorkspace) { ?>
                        <div class="uif-field">
                            <label class="uif-label" for="rad-notif-workspace">Workspace</label>
                            <select class="uif-input" id="rad-notif-workspace" name="space_id">
                                <option value="0">All workspaces</option>
                                <?php foreach ($data['space_options'] as $id => $name) { ?>
                                    <option value="<?php echo (int)$id; ?>" <?php if ((int)$id === $filters['space_id']) { ?>selected<?php } ?>><?php echo $escape($name); ?></option>
                                <?php } ?>
                            </select>
                        </div>
                    <?php } ?>
                    <div class="uif-field">
                        <label class="uif-label" for="rad-notif-event">Event type</label>
                        <input class="uif-input" id="rad-notif-event" name="event_type" maxlength="80" value="<?php echo $escape($filters['event_type']); ?>">
                    </div>
                    <div class="uif-field">
                        <label class="uif-label" for="rad-notif-size">Results per page</label>
                        <select class="uif-input" id="rad-notif-size" name="per_page">
                            <?php foreach ($data['page_sizes'] as $size) { ?>
                                <option value="<?php echo (int)$size; ?>" <?php if ($size === $perPage) { ?>selected<?php } ?>><?php echo (int)$size; ?></option>
                            <?php } ?>
                        </select>
                    </div>
                </div>
            </details>
            <div class="rad-notif-controls">
                <button class="uif-btn uif-btn-sm rad-btn-primary" type="submit">Apply filters</button>
                <?php if ($hasFilters) { ?>
                    <a class="uif-btn uif-btn-sm uif-btn-outline-neutral" href="<?php echo $escape($base . 'view?' . http_build_query(['scope' => $filters['scope']])); ?>">Clear filters</a>
                <?php } ?>
            </div>
        </form>
    </section>

    <section class="uif-card rad-notif-panel rad-notif-results" aria-labelledby="rad-notif-results-title">
        <div class="rad-notif-heading">
            <div>
                <h2 id="rad-notif-results-title"><?php echo $archived ? 'Archived notifications' : 'Results'; ?></h2>
                <p class="rad-notif-muted">
                    <?php if ($total > 0) { ?>
                        <?php echo number_format(($page - 1) * $perPage + 1); ?>–<?php echo number_format(min($page * $perPage, $total)); ?> of <?php echo number_format($total); ?>
                        <?php if (!$archived) { ?> · <?php echo number_format($data['unread']); ?> unread<?php } ?>
                    <?php } else { ?>
                        0 results
                    <?php } ?>
                </p>
            </div>
        </div>

        <?php if (!$notifications) { ?>
            <div class="rad-notif-empty">
                <span data-uif-icon="bell" aria-hidden="true"></span>
                <p><strong><?php echo $hasFilters ? 'No notifications match these filters.' : 'No notifications in this audience.'; ?></strong></p>
                <?php if ($hasFilters) { ?><a href="<?php echo $escape($base . 'view?' . http_build_query(['scope' => $filters['scope']])); ?>">Clear filters</a><?php } ?>
            </div>
        <?php } else { ?>
            <form id="rad-notifications-actions" method="post" action="<?php echo $url($archived ? 'restore' : 'markread'); ?>">
                <input type="hidden" name="csrf_token" value="<?php echo $escape($this->runData['request']->csrf_token); ?>">
                <?php foreach ($unread as $row) { ?>
                    <input type="hidden" name="page_unread[]" value="<?php echo (int)$row['id']; ?>">
                <?php } ?>
                <?php if ($eligible) { ?>
                    <div class="rad-notif-toolbar rad-notif-controls" role="group" aria-label="Notification actions">
                        <label class="rad-notif-choice" id="rad-notif-select-page-label" hidden>
                            <input class="uif-checkbox" id="rad-notif-select-page" type="checkbox"> Select page
                        </label>
                        <?php if ($archived) { ?>
                            <button class="uif-btn uif-btn-sm uif-btn-outline-neutral" type="submit" data-notif-bulk>Restore selected</button>
                        <?php } else { ?>
                            <?php if ($unread) { ?>
                                <button class="uif-btn uif-btn-sm uif-btn-outline-neutral" type="submit" data-notif-bulk="read">Mark selected as read</button>
                                <button class="uif-btn uif-btn-sm uif-btn-outline-neutral" type="submit" name="read_page" value="1">Mark page as read</button>
                            <?php } ?>
                            <button class="uif-btn uif-btn-sm uif-btn-outline-neutral" type="submit"
                                    formaction="<?php echo $url('archive'); ?>" data-notif-bulk>Archive selected</button>
                        <?php } ?>
                        <span class="rad-notif-muted" id="rad-notif-selection" role="status"></span>
                    </div>
                <?php } ?>
                <?php if (!$data['is_super_admin'] && count($eligible) !== count($notifications)) { ?>
                    <p class="rad-notif-muted rad-notif-shared">Only system administrators can update shared notifications.</p>
                <?php } ?>
                <ul class="rad-list-unstyled rad-notif-list" role="list">
                    <?php foreach ($notifications as $row) {
                        $id = (int)$row['id'];
                        [$severityLabel, $severityClass] = $severities[$row['severity']];
                        $spaceId = (int)$row['space_id'];
                    ?>
                        <li class="rad-notif-item" <?php if (!$archived && !$row['is_read']) { ?>data-unread<?php } ?>>
                            <div class="rad-notif-message">
                                <?php if ($row['can_update']) { ?>
                                    <input class="uif-checkbox" type="checkbox" name="selected[]" value="<?php echo $id; ?>"
                                           id="rad-notif-select-<?php echo $id; ?>" aria-labelledby="rad-notif-select-label-<?php echo $id; ?> rad-notif-message-<?php echo $id; ?>" <?php if (!$row['is_read']) { ?>data-unread<?php } ?>>
                                    <label class="uif-sr-only" id="rad-notif-select-label-<?php echo $id; ?>" for="rad-notif-select-<?php echo $id; ?>">Select</label>
                                <?php } else { ?>
                                    <span class="rad-notif-checkbox-space" aria-hidden="true"></span>
                                <?php } ?>
                                <div>
                                    <p class="rad-notif-text" id="rad-notif-message-<?php echo $id; ?>"><?php echo $escape((string)$row['s_message']); ?></p>
                                    <p class="rad-notif-meta rad-notif-muted">
                                        <span><?php echo $escape($row['scope_label']); ?></span>
                                        <?php if ($spaceId > 0) { ?><span><?php echo $escape($data['space_options'][$spaceId] ?? ('Workspace #' . $spaceId)); ?></span><?php } ?>
                                        <?php if ($row['event_type'] !== '') { ?><span><?php echo $escape(str_replace('_', ' ', $row['event_type'])); ?></span><?php } ?>
                                        <?php if ($row['time_label'] !== null) { ?><time datetime="<?php echo $escape($row['datetime']); ?>"><?php echo $escape($row['time_label']); ?></time><?php } ?>
                                    </p>
                                </div>
                            </div>
                            <div class="rad-notif-row-end">
                                <div class="rad-notif-badges">
                                    <?php if (!$archived && !$row['is_read']) { ?><span class="uif-badge uif-badge-primary">Unread</span><?php } ?>
                                    <span class="uif-badge <?php echo $escape($severityClass); ?>"><?php echo $escape($severityLabel); ?></span>
                                </div>
                                <?php if ($row['can_update'] || $row['link']) { ?>
                                    <div class="rad-notif-controls" role="group" aria-labelledby="rad-notif-message-<?php echo $id; ?>">
                                        <?php if ($row['can_update'] && $archived) { ?>
                                            <button class="uif-btn uif-btn-sm uif-btn-outline-neutral" type="submit" name="notification_id" value="<?php echo $id; ?>"
                                                    formaction="<?php echo $url('restore'); ?>">Restore</button>
                                        <?php } elseif ($row['can_update']) { ?>
                                            <?php if (!$row['is_read']) { ?>
                                                <button class="uif-btn uif-btn-sm uif-btn-outline-neutral" type="submit" name="notification_id" value="<?php echo $id; ?>">Mark as read</button>
                                            <?php } ?>
                                            <button class="uif-btn uif-btn-sm uif-btn-outline-neutral" type="submit" name="notification_id" value="<?php echo $id; ?>"
                                                    formaction="<?php echo $url('archive'); ?>">Archive</button>
                                        <?php } ?>
                                        <?php if ($row['link']) { ?>
                                            <a class="uif-btn uif-btn-sm uif-btn-outline-neutral" href="<?php echo $escape($row['link']); ?>"
                                               target="_blank" rel="noopener noreferrer" aria-label="Open link (opens in a new tab)">Open link</a>
                                        <?php } ?>
                                    </div>
                                <?php } ?>
                            </div>
                        </li>
                    <?php } ?>
                </ul>
            </form>
        <?php } ?>

        <?php if ($pages > 1) { ?>
            <nav class="rad-notif-pagination" aria-label="Notification pagination">
                <?php if ($page > 1) { ?><a class="uif-btn uif-btn-sm uif-btn-outline-neutral" href="<?php echo $url('view', ['page' => $page - 1]); ?>" rel="prev">Previous</a><?php } ?>
                <span class="rad-notif-muted">Page <?php echo $page; ?> of <?php echo $pages; ?></span>
                <?php if ($page < $pages) { ?><a class="uif-btn uif-btn-sm uif-btn-outline-neutral" href="<?php echo $url('view', ['page' => $page + 1]); ?>" rel="next">Next</a><?php } ?>
            </nav>
        <?php } ?>
    </section>
</div>
