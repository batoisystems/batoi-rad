<?php
$logDir = $this->runData['data']['log_dir'] ?? '';
$latest = $this->runData['data']['latest_day'] ?? null;
$counts = $this->runData['data']['log_counts'] ?? ['access' => 0, 'error' => 0, 'sql' => 0];
$dates = $this->runData['data']['log_dates'] ?? [];
$lastIngest = $this->runData['data']['activity_ingest_last_run'] ?? null;
$lastRange = $this->runData['data']['activity_ingest_last_range'] ?? null;
$queueLastRun = $this->runData['data']['queue_last_run'] ?? null;
$workspaceAuditLastRun = $this->runData['data']['workspace_audit_last_run'] ?? null;
$workspaceAuditLastCount = $this->runData['data']['workspace_audit_last_count'] ?? null;
$cacheSummary = $this->runData['data']['cache_summary'] ?? [];
$cacheEnabled = !empty($cacheSummary['enabled']);
$cacheEntries = (int)($cacheSummary['total_entries'] ?? 0);
$cacheSize = $cacheSummary['total_size_label'] ?? '0 B';
$radAdminUrl = $this->runData['route']['rad_admin_url'];
$latestLabel = $latest ? sprintf('%s-%s-%s', $latest['year'], $latest['month'], $latest['day']) : 'No logs found';
$timezone = $this->runData['entity']['timezone'] ?? ($this->runData['config']['sys']['timezone_default'] ?? 'UTC');
$today = (new DateTime('now', new DateTimeZone($timezone)))->format('Y-m-d');
$lastIngestDisplay = $lastIngest ? \Core\Sys\TimeHelper::formatUtc($lastIngest, $timezone) : null;
$queueLastRunDisplay = !empty($queueLastRun['timestamp']) ? \Core\Sys\TimeHelper::formatUtc($queueLastRun['timestamp'], $timezone) : null;
$workspaceAuditLastRunDisplay = $workspaceAuditLastRun ? \Core\Sys\TimeHelper::formatUtc($workspaceAuditLastRun, $timezone) : null;
?>

<div class="uif-card rad-border-0 uif-shadow-sm uif-mb-4">
    <div class="uif-card-body">
        <div class="uif-flex uif-flex-wrap uif-items-center uif-justify-between uif-gap-3">
            <div>
                <h2 class="rad-h5 uif-mb-1">Log Health</h2>
                <p class="uif-text-muted rad-mb-0">Filesystem logs + activity ingestion utilities.</p>
            </div>
            <span class="uif-badge rad-rounded-pill rad-text-bg-light">Latest: <?php echo htmlspecialchars($latestLabel); ?></span>
        </div>
    </div>
</div>

<div class="uif-form-grid-12 rad-grid rad-g-4">
    <div class="rad-col-lg-6">
        <div class="uif-card uif-shadow-sm rad-h-full">
            <div class="rad-card-header uif-bg-elevated">
                <h3 class="rad-h6 rad-mb-0">Log Overview</h3>
            </div>
            <div class="uif-card-body">
                <div class="uif-mb-3">
                    <div class="uif-text-muted uif-text-sm">Log directory</div>
                    <div class="rad-fw-semibold rad-text-break"><?php echo htmlspecialchars($logDir ?: 'Not configured'); ?></div>
                </div>
                <div class="uif-form-grid-12 rad-grid rad-g-3">
                    <div class="uif-col-4">
                        <div class="uif-border uif-rounded uif-p-3 rad-h-full">
                            <div class="uif-text-muted uif-text-sm">Access</div>
                            <div class="rad-h4 rad-mb-0"><?php echo (int)$counts['access']; ?></div>
                        </div>
                    </div>
                    <div class="uif-col-4">
                        <div class="uif-border uif-rounded uif-p-3 rad-h-full">
                            <div class="uif-text-muted uif-text-sm">Errors</div>
                            <div class="rad-h4 rad-mb-0"><?php echo (int)$counts['error']; ?></div>
                        </div>
                    </div>
                    <div class="uif-col-4">
                        <div class="uif-border uif-rounded uif-p-3 rad-h-full">
                            <div class="uif-text-muted uif-text-sm">SQL</div>
                            <div class="rad-h4 rad-mb-0"><?php echo (int)$counts['sql']; ?></div>
                        </div>
                    </div>
                </div>
                <div class="uif-mt-3 uif-text-muted uif-text-sm">Counts are for the latest log day only.</div>
                <div class="uif-mt-3">
                    <div class="uif-text-muted uif-text-sm">Last activity ingestion</div>
                    <div class="rad-fw-semibold"><?php echo htmlspecialchars($lastIngestDisplay ?: 'Not run yet'); ?></div>
                    <?php if (!empty($lastRange['start'])): ?>
                        <div class="uif-text-muted uif-text-sm">Range: <?php echo htmlspecialchars($lastRange['start']); ?> → <?php echo htmlspecialchars($lastRange['end'] ?? $lastRange['start']); ?></div>
                        <div class="uif-text-muted uif-text-sm">Processed: <?php echo (int)($lastRange['processed'] ?? 0); ?> · Inserted: <?php echo (int)($lastRange['inserted'] ?? 0); ?> · Skipped: <?php echo (int)($lastRange['skipped'] ?? 0); ?></div>
                    <?php endif; ?>
                    <div class="uif-text-muted uif-text-sm uif-mt-2">Last scheduled queue run</div>
                    <div class="rad-fw-semibold"><?php echo htmlspecialchars($queueLastRunDisplay ?: 'Not run yet'); ?></div>
                    <?php if (!empty($queueLastRun['context'])): ?>
                        <div class="uif-text-muted uif-text-sm">
                            Job: <?php echo htmlspecialchars($queueLastRun['context']['job'] ?? ''); ?>
                            <?php if (!empty($queueLastRun['context']['status'])): ?>
                                · Status: <?php echo htmlspecialchars($queueLastRun['context']['status']); ?>
                            <?php endif; ?>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
    <div class="rad-col-lg-6">
        <div class="uif-card uif-shadow-sm rad-h-full">
            <div class="rad-card-header uif-bg-elevated">
                <h3 class="rad-h6 rad-mb-0">Activity Ingestion</h3>
            </div>
            <div class="uif-card-body">
                <p class="uif-text-muted uif-text-sm">Build user activity from access logs into <code>s_activity</code>.</p>
                <form method="post" action="<?php echo $radAdminUrl; ?>/governance/health" class="uif-mb-3">
                    <input type="hidden" name="action" value="ingest_activity_auto">
                    <button type="submit" class="uif-btn uif-btn-outline-neutral">
                        <span class="rad-me-1" data-uif-icon="plug-zap" aria-hidden="true"></span>Sync since last run
                    </button>
                </form>
                <form method="post" action="<?php echo $radAdminUrl; ?>/governance/health" class="uif-form-grid-12 rad-grid rad-g-3 uif-items-end">
                    <input type="hidden" name="action" value="ingest_activity">
                    <div class="uif-col-12 rad-col-md-6">
                        <label class="uif-label" for="health-date-from">From</label>
                        <input type="date" id="health-date-from" name="date_from" class="uif-input" value="<?php echo htmlspecialchars($dates[0] ?? $today); ?>">
                    </div>
                    <div class="uif-col-12 rad-col-md-6">
                        <label class="uif-label" for="health-date-to">To</label>
                        <input type="date" id="health-date-to" name="date_to" class="uif-input" value="<?php echo htmlspecialchars($dates[0] ?? $today); ?>">
                    </div>
                    <div class="uif-col-12">
                        <button type="submit" class="uif-btn rad-btn-primary"><span class="rad-me-1" data-uif-icon="repeat" aria-hidden="true"></span>Build Activity Index</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<div class="uif-card uif-shadow-sm uif-mt-4">
    <div class="rad-card-header uif-bg-elevated uif-flex uif-items-center uif-justify-between">
        <div>
            <h3 class="rad-h6 rad-mb-0">Cache Management</h3>
            <div class="uif-text-muted uif-text-sm">Route/content cache footprint and purge controls.</div>
        </div>
        <a class="uif-btn uif-btn-outline-neutral uif-btn-sm" href="<?php echo $radAdminUrl; ?>/governance/cache">
            <span class="rad-me-1" data-uif-icon="plug-zap" aria-hidden="true"></span>Open Cache
        </a>
    </div>
    <div class="uif-card-body">
        <div class="uif-flex uif-flex-wrap uif-gap-4">
            <div>
                <div class="uif-text-muted uif-text-sm">Status</div>
                <div class="rad-fw-semibold"><?php echo $cacheEnabled ? 'Enabled' : 'Disabled'; ?></div>
            </div>
            <div>
                <div class="uif-text-muted uif-text-sm">Entries</div>
                <div class="rad-fw-semibold"><?php echo $cacheEntries; ?></div>
            </div>
            <div>
                <div class="uif-text-muted uif-text-sm">Total size</div>
                <div class="rad-fw-semibold"><?php echo htmlspecialchars($cacheSize); ?></div>
            </div>
        </div>
    </div>
</div>

<div class="uif-card uif-shadow-sm uif-mt-4">
    <div class="rad-card-header uif-bg-elevated uif-flex uif-items-center uif-justify-between">
        <div>
            <h3 class="rad-h6 rad-mb-0">Workspace SQL Audit</h3>
            <div class="uif-text-muted uif-text-sm">Flags workspace-scoped routes that appear to query without space_id filters.</div>
        </div>
        <a class="uif-btn uif-btn-outline-neutral uif-btn-sm" href="<?php echo $radAdminUrl; ?>/governance/workspace-audit">
            <span class="rad-me-1" data-uif-icon="search" aria-hidden="true"></span>View Report
        </a>
    </div>
    <div class="uif-card-body">
        <div class="uif-flex uif-flex-wrap uif-gap-3 uif-items-center uif-justify-between">
            <div>
                <div class="uif-text-muted uif-text-sm">Last scan</div>
                <div class="rad-fw-semibold"><?php echo htmlspecialchars($workspaceAuditLastRunDisplay ?: 'Not run yet'); ?></div>
                <div class="uif-text-muted uif-text-sm">Issues found: <?php echo htmlspecialchars($workspaceAuditLastCount ?: '0'); ?></div>
            </div>
            <form method="post" action="<?php echo $radAdminUrl; ?>/governance/health">
                <input type="hidden" name="action" value="workspace_audit_scan">
                <button type="submit" class="uif-btn rad-btn-primary">
                    <span class="rad-me-1" data-uif-icon="plug-zap" aria-hidden="true"></span>Run Workspace Scan
                </button>
            </form>
        </div>
    </div>
</div>

<div class="uif-card uif-shadow-sm uif-mt-4">
    <div class="rad-card-header uif-bg-elevated uif-flex uif-items-center uif-justify-between">
        <div>
            <h3 class="rad-h6 rad-mb-0">Stray Routes &amp; Controllers</h3>
            <div class="uif-text-muted uif-text-sm">Detects filesystem route/controller files missing from system tables.</div>
        </div>
        <a class="uif-btn uif-btn-outline-neutral uif-btn-sm" href="<?php echo $radAdminUrl; ?>/governance/strayroutes">
            <span class="rad-me-1" data-uif-icon="search" aria-hidden="true"></span>View Report
        </a>
    </div>
    <div class="uif-card-body">
        <p class="uif-text-muted uif-text-sm rad-mb-0">Scan rad/ms/{ms_name} for route.* and *.cls.php without matching s_msroute or s_mscontroller rows.</p>
    </div>
</div>

<div class="uif-card uif-shadow-sm uif-mt-4">
    <div class="rad-card-header uif-bg-elevated uif-flex uif-items-center uif-justify-between">
        <div>
            <h3 class="rad-h6 rad-mb-0">Forgot Password Log</h3>
            <div class="uif-text-muted uif-text-sm">Monitor password reset requests with access/error context.</div>
        </div>
        <a class="uif-btn uif-btn-outline-neutral uif-btn-sm" href="<?php echo $radAdminUrl; ?>/governance/forgotpasswordlog">
            <span class="rad-me-1" data-uif-icon="unlock" aria-hidden="true"></span>View Log
        </a>
    </div>
    <div class="uif-card-body">
        <p class="uif-text-muted uif-text-sm rad-mb-0">Review reset requests, token usage, and cleanup options.</p>
    </div>
</div>

<div class="uif-card uif-shadow-sm uif-mt-4">
    <div class="rad-card-header uif-bg-elevated">
        <h3 class="rad-h6 rad-mb-0">Maintenance</h3>
    </div>
    <div class="uif-card-body">
        <form method="post" action="<?php echo $radAdminUrl; ?>/governance/health" class="uif-form-grid-12 rad-grid rad-g-3 uif-items-end">
            <input type="hidden" name="action" value="purge_logs">
            <div class="uif-col-12 rad-col-md-6">
                <label for="governance-health-purge_days" class="uif-label">Purge logs older than</label>
                <select id="governance-health-purge_days" name="purge_days" class="uif-input" required>
                    <option value="">Select retention window</option>
                    <option value="30">30 days</option>
                    <option value="60">60 days</option>
                    <option value="90">90 days</option>
                    <option value="180">6 months</option>
                    <option value="365">1 year</option>
                </select>
            </div>
            <div class="uif-col-12 rad-col-md-6">
                <button type="submit" class="uif-btn uif-btn-outline-danger"><span class="rad-me-1" data-uif-icon="trash" aria-hidden="true"></span>Run Cleanup</button>
            </div>
        </form>
    </div>
</div>
