<?php
$radAdminUrl = $this->runData['route']['rad_admin_url'] ?? '';
$filters = $this->runData['data']['filters'] ?? [];
$rows = $this->runData['data']['rows'] ?? [];
$summary = $this->runData['data']['summary'] ?? ['total' => 0, 'active' => 0, 'used' => 0, 'expired' => 0, 'archived' => 0];
$pagination = $this->runData['data']['pagination'] ?? ['page' => 1, 'per_page' => 25, 'total' => 0, 'total_pages' => 1];

if (!function_exists('forgotpassword_query')) {
    function forgotpassword_query(array $filters, int $page, int $perPage): string {
        $payload = [
            'status' => $filters['status'] ?? '',
            'date_from' => $filters['date_from'] ?? '',
            'date_to' => $filters['date_to'] ?? '',
            'q' => $filters['q'] ?? '',
            'ip' => $filters['ip'] ?? '',
            'page' => $page,
            'per_page' => $perPage,
        ];
        return http_build_query($payload);
    }
}
?>

<div class="uif-card rad-border-0 uif-shadow-sm uif-mb-4">
    <div class="uif-card-body">
        <div class="uif-flex uif-flex-wrap uif-items-center uif-justify-between uif-gap-3">
            <div>
                <h2 class="rad-h5 uif-mb-1">Password Reset Activity</h2>
                <p class="uif-text-muted rad-mb-0">Review password reset requests and recent access/error log context.</p>
            </div>
            <span class="uif-badge rad-rounded-pill rad-text-bg-light"><?php echo (int)$summary['total']; ?> total</span>
        </div>
    </div>
</div>

<div class="uif-form-grid-12 rad-grid rad-g-3 uif-mb-4">
    <div class="rad-col-md-3">
        <div class="uif-border uif-rounded uif-p-3 rad-h-full">
            <div class="uif-text-muted uif-text-sm">Active</div>
            <div class="rad-h4 rad-mb-0"><?php echo (int)$summary['active']; ?></div>
        </div>
    </div>
    <div class="rad-col-md-3">
        <div class="uif-border uif-rounded uif-p-3 rad-h-full">
            <div class="uif-text-muted uif-text-sm">Used</div>
            <div class="rad-h4 rad-mb-0"><?php echo (int)$summary['used']; ?></div>
        </div>
    </div>
    <div class="rad-col-md-3">
        <div class="uif-border uif-rounded uif-p-3 rad-h-full">
            <div class="uif-text-muted uif-text-sm">Expired</div>
            <div class="rad-h4 rad-mb-0"><?php echo (int)$summary['expired']; ?></div>
        </div>
    </div>
    <div class="rad-col-md-3">
        <div class="uif-border uif-rounded uif-p-3 rad-h-full">
            <div class="uif-text-muted uif-text-sm">Archived</div>
            <div class="rad-h4 rad-mb-0"><?php echo (int)$summary['archived']; ?></div>
        </div>
    </div>
</div>

<div class="uif-card uif-mb-3">
    <div class="uif-card-body">
        <form class="uif-form-grid-12 rad-grid rad-g-3 uif-items-end" method="get" action="<?php echo $radAdminUrl; ?>/governance/forgotpasswordlog">
            <div class="rad-col-md-2">
                <label for="governance-forgotpasswordlog-status" class="uif-label uif-text-sm uif-text-muted">Status</label>
                <select id="governance-forgotpasswordlog-status" name="status" class="uif-input rad-form-select-sm">
                    <option value="">All statuses</option>
                    <?php foreach (['active' => 'Active','used' => 'Used','expired' => 'Expired','archived' => 'Archived','inactive' => 'Inactive','suspended' => 'Suspended'] as $value => $label) { ?>
                        <option value="<?php echo $value; ?>" <?php echo (($filters['status'] ?? '') === $value) ? 'selected' : ''; ?>>
                            <?php echo htmlspecialchars($label); ?>
                        </option>
                    <?php } ?>
                </select>
            </div>
            <div class="rad-col-md-2">
                <label for="governance-forgotpasswordlog-date_from" class="uif-label uif-text-sm uif-text-muted">From</label>
                <input id="governance-forgotpasswordlog-date_from" type="date" name="date_from" class="uif-input rad-form-control-sm" value="<?php echo htmlspecialchars($filters['date_from'] ?? ''); ?>">
            </div>
            <div class="rad-col-md-2">
                <label for="governance-forgotpasswordlog-date_to" class="uif-label uif-text-sm uif-text-muted">To</label>
                <input id="governance-forgotpasswordlog-date_to" type="date" name="date_to" class="uif-input rad-form-control-sm" value="<?php echo htmlspecialchars($filters['date_to'] ?? ''); ?>">
            </div>
            <div class="rad-col-md-3">
                <label for="governance-forgotpasswordlog-q" class="uif-label uif-text-sm uif-text-muted">Search</label>
                <input id="governance-forgotpasswordlog-q" type="search" name="q" class="uif-input rad-form-control-sm" placeholder="Name, email, or token UID" value="<?php echo htmlspecialchars($filters['q'] ?? ''); ?>">
            </div>
            <div class="rad-col-md-2">
                <label for="governance-forgotpasswordlog-ip" class="uif-label uif-text-sm uif-text-muted">IP address</label>
                <input id="governance-forgotpasswordlog-ip" type="text" name="ip" class="uif-input rad-form-control-sm" placeholder="e.g. 127.0.0.1" value="<?php echo htmlspecialchars($filters['ip'] ?? ''); ?>">
            </div>
            <div class="rad-col-md-1">
                <label for="governance-forgotpasswordlog-per_page" class="uif-label uif-text-sm uif-text-muted">Per page</label>
                <select id="governance-forgotpasswordlog-per_page" name="per_page" class="uif-input rad-form-select-sm">
                    <?php foreach ([10, 25, 50, 100] as $value) { ?>
                        <option value="<?php echo $value; ?>" <?php echo ((int)($pagination['per_page'] ?? 25) === $value) ? 'selected' : ''; ?>>
                            <?php echo $value; ?>
                        </option>
                    <?php } ?>
                </select>
            </div>
            <div class="uif-col-12">
                <button type="submit" class="uif-btn rad-btn-primary uif-btn-sm">Apply</button>
                <?php if (!empty(array_filter($filters))) { ?>
                    <a href="<?php echo $radAdminUrl; ?>/governance/forgotpasswordlog" class="uif-btn uif-btn-outline-neutral uif-btn-sm">Reset</a>
                <?php } ?>
            </div>
        </form>
    </div>
</div>

<div class="uif-card uif-mb-4">
    <div class="rad-card-header uif-bg-elevated uif-flex uif-flex-wrap uif-items-center uif-justify-between uif-gap-3">
        <div>
            <strong><?php echo (int)$pagination['total']; ?> reset request(s)</strong>
            <div class="uif-text-muted uif-text-sm">Page <?php echo (int)$pagination['page']; ?> of <?php echo (int)$pagination['total_pages']; ?></div>
        </div>
        <form method="post" action="<?php echo $radAdminUrl; ?>/governance/forgotpasswordlog" class="uif-flex uif-flex-wrap uif-gap-2 uif-items-center">
            <input type="hidden" name="action" value="purge_password_reset">
            <select name="purge_days" class="uif-input rad-form-select-sm" required>
                <option value="">Cleanup older than</option>
                <option value="30">30 days</option>
                <option value="90">90 days</option>
                <option value="180">180 days</option>
            </select>
            <button type="submit" class="uif-btn uif-btn-outline-danger uif-btn-sm">
                <span class="rad-me-1" data-uif-icon="trash" aria-hidden="true"></span>Cleanup
            </button>
        </form>
    </div>
    <div class="uif-table-scroll">
        <table class="uif-table rad-table-sm rad-align-middle rad-mb-0">
            <thead class="rad-table-head">
            <tr>
                <th class="rad-text-nowrap">Created</th>
                <th>User</th>
                <th>Email</th>
                <th class="rad-text-nowrap">IP</th>
                <th class="rad-text-nowrap">Status</th>
                <th class="rad-text-nowrap">Expires</th>
                <th class="rad-text-nowrap">Used at</th>
                <th>Access log</th>
                <th>Error log</th>
            </tr>
            </thead>
            <tbody>
            <?php if (empty($rows)) { ?>
                <tr>
                    <td colspan="9" class="uif-text-center uif-py-4 uif-text-muted">No password reset activity found for the selected filters.</td>
                </tr>
            <?php } ?>
            <?php foreach ($rows as $row) { ?>
                <?php
                $name = $row['s_name'] ?? '';
                $identity = $row['s_identity'] ?? '';
                $email = $row['s_email'] ?? '';
                $userLabel = $name !== '' ? $name : ($identity !== '' ? $identity : ('User #' . (int)$row['s_entity_id']));
                $status = $row['status'] ?? 'unknown';
                $statusBadge = [
                    'active' => 'rad-bg-success',
                    'used' => 'rad-bg-secondary',
                    'expired' => 'bg-warning text-dark',
                    'archived' => 'bg-light text-dark',
                    'inactive' => 'bg-light text-dark',
                    'suspended' => 'rad-bg-danger',
                ][$status] ?? 'bg-light text-dark';
                $accessLog = $row['access_log'] ?? null;
                $errorLog = $row['error_log'] ?? null;
                ?>
                <tr>
                    <td class="rad-text-nowrap"><?php echo htmlspecialchars($row['createstamp'] ?? ''); ?></td>
                    <td>
                        <div class="rad-fw-semibold"><?php echo htmlspecialchars($userLabel); ?></div>
                        <div class="uif-text-muted uif-text-sm">Entity #<?php echo (int)($row['s_entity_id'] ?? 0); ?></div>
                        <div class="uif-text-muted uif-text-sm">Token: <?php echo htmlspecialchars($row['uid'] ?? ''); ?></div>
                    </td>
                    <td><?php echo htmlspecialchars($email !== '' ? $email : $identity); ?></td>
                    <td class="rad-text-nowrap"><?php echo htmlspecialchars($row['s_ip'] ?? ''); ?></td>
                    <td><span class="uif-badge <?php echo $statusBadge; ?>"><?php echo htmlspecialchars(ucfirst($status)); ?></span></td>
                    <td class="rad-text-nowrap"><?php echo htmlspecialchars($row['s_expires_at'] ?? ''); ?></td>
                    <td class="rad-text-nowrap"><?php echo htmlspecialchars($row['s_used_at'] ?? ''); ?></td>
                    <td>
                        <?php if (!empty($accessLog)) { ?>
                            <div class="uif-text-sm">Hits: <?php echo (int)$accessLog['count']; ?></div>
                            <div class="uif-text-sm uif-text-muted">
                                <?php echo htmlspecialchars($accessLog['last_time']); ?>
                                <?php if (!empty($accessLog['last_method'])) { ?>
                                    · <?php echo htmlspecialchars($accessLog['last_method']); ?>
                                <?php } ?>
                            </div>
                            <div class="uif-text-sm uif-text-muted rad-text-truncate" style="max-width:220px;">
                                <?php echo htmlspecialchars($accessLog['last_uri'] ?? ''); ?>
                            </div>
                        <?php } else { ?>
                            <span class="uif-text-muted uif-text-sm">No access log match</span>
                        <?php } ?>
                    </td>
                    <td>
                        <?php if (!empty($errorLog)) { ?>
                            <div class="uif-text-sm">Errors: <?php echo (int)$errorLog['count']; ?></div>
                            <div class="uif-text-sm uif-text-muted"><?php echo htmlspecialchars($errorLog['last_time']); ?></div>
                            <div class="uif-text-sm uif-text-muted rad-text-truncate" style="max-width:220px;">
                                <?php echo htmlspecialchars($errorLog['last_message'] ?? ''); ?>
                            </div>
                        <?php } else { ?>
                            <span class="uif-text-muted uif-text-sm">No error log match</span>
                        <?php } ?>
                    </td>
                </tr>
            <?php } ?>
            </tbody>
        </table>
    </div>
</div>

<?php if (($pagination['total_pages'] ?? 1) > 1) { ?>
    <?php
    $baseQuery = forgotpassword_query($filters, 1, (int)$pagination['per_page']);
    $baseUrl = $radAdminUrl . '/governance/forgotpasswordlog?' . $baseQuery . '&page=';
    $page = (int)$pagination['page'];
    $totalPages = (int)$pagination['total_pages'];
    ?>
    <nav aria-label="Password reset pagination">
        <ul class="uif-pagination">
            <li class="rad-page-item <?php echo $page <= 1 ? 'disabled' : ''; ?>">
                <a class="rad-page-link" href="<?php echo $baseUrl . max(1, $page - 1); ?>">Previous</a>
            </li>
            <?php for ($p = 1; $p <= $totalPages; $p++) { ?>
                <?php if ($p === 1 || $p === $totalPages || abs($p - $page) <= 2) { ?>
                    <li class="rad-page-item <?php echo $p === $page ? 'active' : ''; ?>">
                        <a class="rad-page-link" href="<?php echo $baseUrl . $p; ?>"><?php echo $p; ?></a>
                    </li>
                <?php } elseif ($p === 2 || $p === $totalPages - 1) { ?>
                    <li class="rad-page-item disabled"><span class="rad-page-link">…</span></li>
                <?php } ?>
            <?php } ?>
            <li class="rad-page-item <?php echo $page >= $totalPages ? 'disabled' : ''; ?>">
                <a class="rad-page-link" href="<?php echo $baseUrl . min($totalPages, $page + 1); ?>">Next</a>
            </li>
        </ul>
    </nav>
<?php } ?>
