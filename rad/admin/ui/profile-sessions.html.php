<?php
$sessions = $this->runData['data']['sessions'] ?? [];
$limit = (int)($this->runData['data']['session_limit'] ?? 25);
$total = (int)($this->runData['data']['session_total'] ?? 0);
$page = (int)($this->runData['data']['session_page'] ?? 1);
$pages = (int)($this->runData['data']['session_pages'] ?? 1);
$search = (string)($this->runData['data']['session_search'] ?? '');
$start = (string)($this->runData['data']['session_start'] ?? '');
$end = (string)($this->runData['data']['session_end'] ?? '');
$radAdminUrl = $this->runData['route']['rad_admin_url'] ?? '';
$active = 'sessions';
include $this->runData['config']['dir']['admin'] . '/ui/profile-nav.partial.php';
?>
<div class="uif-card uif-shadow-sm">
    <div class="uif-card-body">
        <div class="uif-flex uif-flex-wrap uif-justify-between uif-items-center uif-mb-3">
            <div>
                <h2 class="rad-h5 uif-mb-1">Recent Sessions</h2>
                <div class="uif-text-muted uif-text-sm">Showing <?php echo $limit; ?> per page, <?php echo $total; ?> total.</div>
            </div>
            <a class="uif-btn uif-btn-outline-primary uif-btn-sm" href="<?php echo $radAdminUrl; ?>/profile/overview">Back to overview</a>
        </div>
        <form method="get" action="<?php echo $radAdminUrl; ?>/profile/sessions" class="uif-form-grid-12 rad-grid rad-g-2 uif-items-end uif-mb-3">
            <div class="rad-col-md-6">
                <label for="profile-sessions-q" class="uif-label">Search</label>
                <input id="profile-sessions-q" type="text" name="q" class="uif-input" value="<?php echo htmlspecialchars($search); ?>" placeholder="Browser, OS, device, IP">
            </div>
            <div class="rad-col-md-3">
                <label for="profile-sessions-start" class="uif-label">From</label>
                <input id="profile-sessions-start" type="date" name="start" class="uif-input" value="<?php echo htmlspecialchars($start); ?>">
            </div>
            <div class="rad-col-md-3">
                <label for="profile-sessions-end" class="uif-label">To</label>
                <input id="profile-sessions-end" type="date" name="end" class="uif-input" value="<?php echo htmlspecialchars($end); ?>">
            </div>
            <div class="rad-col-md-3">
                <label for="profile-sessions-per_page" class="uif-label">Per page</label>
                <select id="profile-sessions-per_page" name="per_page" class="uif-input">
                    <?php foreach ([10, 25, 50, 100, 200] as $value) { ?>
                        <option value="<?php echo $value; ?>" <?php echo $limit === $value ? 'selected' : ''; ?>>
                            <?php echo $value; ?>
                        </option>
                    <?php } ?>
                </select>
            </div>
            <div class="rad-col-md-3">
                <button type="submit" class="uif-btn rad-btn-primary">Apply</button>
                <a class="uif-btn uif-btn-outline-neutral" href="<?php echo $radAdminUrl; ?>/profile/sessions">Reset</a>
            </div>
        </form>
        <?php if (!empty($sessions)) { ?>
            <div class="uif-table-scroll">
                <table class="uif-table rad-table-hover rad-align-middle">
                    <thead>
                        <tr>
                            <th>When</th>
                            <th>Browser</th>
                            <th>OS</th>
                            <th>Device</th>
                            <th>IP</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($sessions as $row) { ?>
                            <tr>
                                <td><?php echo htmlspecialchars($row['createstamp_display'] ?? $row['createstamp'] ?? ''); ?></td>
                                <td><?php echo htmlspecialchars($row['s_browser'] ?? ''); ?></td>
                                <td><?php echo htmlspecialchars($row['s_operating_system'] ?? ''); ?></td>
                                <td><?php echo htmlspecialchars($row['s_device_type'] ?? ''); ?></td>
                                <td><?php echo htmlspecialchars($row['s_ip'] ?? ''); ?></td>
                            </tr>
                        <?php } ?>
                    </tbody>
                </table>
            </div>
            <?php if ($pages > 1) { ?>
                <nav aria-label="Sessions pagination">
                    <ul class="uif-pagination">
                        <?php
                        $queryBase = '';
                        if ($search !== '') {
                            $queryBase .= '&q=' . urlencode($search);
                        }
                        if ($start !== '') {
                            $queryBase .= '&start=' . urlencode($start);
                        }
                        if ($end !== '') {
                            $queryBase .= '&end=' . urlencode($end);
                        }
                        $queryBase .= '&per_page=' . $limit;
                        $prev = max(1, $page - 1);
                        $next = min($pages, $page + 1);
                        ?>
                        <li class="rad-page-item <?php echo $page <= 1 ? 'disabled' : ''; ?>">
                            <a class="rad-page-link" href="<?php echo $radAdminUrl; ?>/profile/sessions?page=<?php echo $prev . $queryBase; ?>">Previous</a>
                        </li>
                        <li class="rad-page-item disabled">
                            <span class="rad-page-link">Page <?php echo $page; ?> of <?php echo $pages; ?></span>
                        </li>
                        <li class="rad-page-item <?php echo $page >= $pages ? 'disabled' : ''; ?>">
                            <a class="rad-page-link" href="<?php echo $radAdminUrl; ?>/profile/sessions?page=<?php echo $next . $queryBase; ?>">Next</a>
                        </li>
                    </ul>
                </nav>
            <?php } ?>
        <?php } else { ?>
            <div class="uif-text-muted uif-text-sm">No session history found.</div>
        <?php } ?>
    </div>
</div>
