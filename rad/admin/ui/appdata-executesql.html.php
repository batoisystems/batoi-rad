<?php
// Define form submission URL
$formSubmissionUrl = $this->runData['route']['url'];
?>

<div class="rad-container rad-mt-5">
    
    <?php
$summary = $this->runData['route']['sql_summary'] ?? [];
$perPagePref = (int)($this->runData['data']['per_page_pref'] ?? 50);
    $hasResult = !empty($summary);
    $status = $summary['status'] ?? '';
    $hasTable = !empty($this->runData['route']['sql_table_html']);
    ?>
    <?php if ($hasResult) { ?>
        <div class="uif-card uif-shadow-sm uif-mb-4">
            <div class="rad-card-header uif-flex uif-justify-between uif-items-center uif-flex-wrap uif-gap-2">
                <div>
                    <h4 class="uif-mb-1">Execution Result</h4>
                    <span class="uif-badge rad-bg-<?php echo $status === 'success' ? 'success' : 'danger'; ?>">
                        <?php echo ucfirst($status); ?>
                    </span>
                </div>
                <div class="rad-btn-group rad-btn-group-sm" role="group">
                    <button type="button" class="uif-btn uif-btn-outline-neutral" id="sql-copy-query"
                            data-query="<?php echo htmlspecialchars($summary['query'] ?? '', ENT_QUOTES, 'UTF-8'); ?>">
                        <span data-uif-icon="clipboard" aria-hidden="true"></span> Copy Query
                    </button>
                    <?php if ($hasTable) { ?>
                        <button type="button" class="uif-btn uif-btn-outline-neutral" id="sql-download-csv">
                            <span data-uif-icon="download" aria-hidden="true"></span> Download CSV
                        </button>
                    <?php } ?>
                    <a href="<?php echo $formSubmissionUrl; ?>" class="uif-btn uif-btn-outline-primary">
                        <span data-uif-icon="repeat" aria-hidden="true"></span> Run Another
                    </a>
                </div>
            </div>
            <div class="uif-card-body">
                <div class="uif-form-grid-12 rad-grid rad-g-3 uif-text-muted uif-text-sm uif-mb-3">
                    <div class="uif-col-6 rad-col-md-3">
                        <div class="rad-fw-semibold rad-text-dark">Type</div>
                        <div><?php echo htmlspecialchars($summary['type'] ?? '—'); ?></div>
                    </div>
                    <div class="uif-col-6 rad-col-md-3">
                        <div class="rad-fw-semibold rad-text-dark">Rows returned</div>
                        <div><?php echo isset($summary['rows']) ? number_format((int)$summary['rows']) : '—'; ?></div>
                    </div>
                    <div class="uif-col-6 rad-col-md-3">
                        <div class="rad-fw-semibold rad-text-dark">Duration</div>
                        <div><?php echo isset($summary['duration_ms']) ? $summary['duration_ms'] . ' ms' : '—'; ?></div>
                    </div>
                    <div class="uif-col-6 rad-col-md-3">
                        <div class="rad-fw-semibold rad-text-dark">Executed</div>
                        <div><?php echo htmlspecialchars($summary['executed_at'] ?? '—'); ?></div>
                    </div>
                </div>
                <div class="uif-mb-3">
                    <label class="uif-text-muted rad-text-uppercase uif-text-sm rad-fw-semibold">Query</label>
                    <pre class="uif-bg-surface uif-rounded uif-p-3" id="sql-query-preview"><?php echo htmlspecialchars($summary['query'] ?? '', ENT_NOQUOTES, 'UTF-8'); ?></pre>
                </div>
                <?php if (!empty($this->runData['route']['sql_message'])) { ?>
                    <div class="uif-alert <?php echo $status === 'success' ? 'uif-alert-success' : 'uif-alert-danger'; ?>">
                        <?php echo htmlspecialchars($this->runData['route']['sql_message']); ?>
                        <?php if ($status === 'error' && !empty($summary['error'])) { ?>
                            <div class="uif-text-sm uif-mt-2 uif-text-muted"><?php echo htmlspecialchars($summary['error']); ?></div>
                        <?php } ?>
                    </div>
                <?php } ?>
                <?php if ($hasTable) { ?>
                    <div class="uif-table-scroll sql-result-table" id="sql-result-table">
                        <?php echo $this->runData['route']['sql_table_html']; ?>
                    </div>
                    <div class="uif-flex uif-justify-between uif-items-center uif-mt-2" id="sql-result-pager" data-page-size="<?php echo $perPagePref; ?>">
                        <small class="uif-text-muted" id="sql-result-count">
                            <?php echo number_format((int)($summary['rows'] ?? 0)); ?> total row(s)
                        </small>
                        <div class="rad-btn-group rad-btn-group-sm" role="group">
                            <button type="button" class="uif-btn uif-btn-outline-neutral" id="sql-page-prev">
                                <span data-uif-icon="chevron-left" aria-hidden="true"></span>
                            </button>
                            <button type="button" class="uif-btn uif-btn-outline-neutral disabled" id="sql-page-info">Page 1</button>
                            <button type="button" class="uif-btn uif-btn-outline-neutral" id="sql-page-next">
                                <span data-uif-icon="chevron-right" aria-hidden="true"></span>
                            </button>
                        </div>
                    </div>
                <?php } elseif ($status === 'success') { ?>
                    <p class="uif-text-muted rad-mb-0">No tabular results to display.</p>
                <?php } ?>
            </div>
        </div>
        <?php if (!empty($this->runData['route']['sql_debug'])) { ?>
            <div class="uif-card rad-border-warning uif-mb-4">
                <div class="rad-card-header rad-bg-warning-subtle">
                    <strong>SQL Console Debug (dev_debug_flag=Y)</strong>
                </div>
                <div class="uif-card-body">
                    <pre class="uif-text-sm rad-mb-0"><?php echo htmlspecialchars(json_encode($this->runData['route']['sql_debug'], JSON_PRETTY_PRINT)); ?></pre>
                </div>
            </div>
        <?php } ?>
    <?php } else { ?>
        <form action="<?php print $formSubmissionUrl; ?>" method="post" class="needs-validation" novalidate>
            <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($this->runData['request']->csrf_token ?? '', ENT_QUOTES, 'UTF-8'); ?>">
            <div class="uif-field">
                <label for="sql_query" class="font-weight-bold">SQL Query</label>
                <textarea class="uif-input" id="sql_query" name="sql_query" rows="10" required><?php echo isset($this->runData['request']->post['sql_query']) ? $this->runData['request']->post['sql_query'] : ''; ?></textarea>
                <div class="rad-invalid-feedback">
                    Please enter a valid SQL query.
                </div>
            </div>
            <input type="hidden" name="sql_query_b64" id="sql_query_b64" value="">

            <button type="submit" class="uif-btn rad-btn-primary">
                <span data-uif-icon="play-circle" aria-hidden="true"></span> Execute SQL
            </button>
            <button type="button" class="uif-btn uif-btn-outline-neutral rad-ms-2" id="sql-use-base64">
                <span data-uif-icon="shield-lock" aria-hidden="true"></span> Use Base64 Submit
            </button>
        </form>
        <div class="uif-card uif-shadow-sm rad-my-4">
            <div class="uif-card-body">
                <h5 class="uif-card-title rad-h6">Allowed operations &amp; safeguards</h5>
                <ul class="uif-text-sm rad-mb-0 rad-ps-3">
                    <li>Table names must start with 'a_'. Fields to be added/removed must start with 'a_'.</li>
                    <li>You can modify records in tables starting with 'a_', but schema changes are only allowed for tables and fields starting with 'a_'.</li>    
                    <li>Use SELECT or WITH queries against tables allowed by the read-only database account.</li>
                    <li>Schema changes are limited to <code>a_</code> tables/columns; core system/entity tables remain read-only.</li>
                    <li><strong>DROP TABLE</strong> and table listing commands (<code>SHOW TABLES</code>, <code>information_schema</code>, etc.) are disabled.</li>
                    <li>Renaming or editing protected system tables is not permitted.</li>
                    <li>Results are limited to 500 rows.</li>
                </ul>
            </div>
        </div>
        <?php if (!empty($this->runData['route']['sql_debug'])) { ?>
            <div class="uif-card rad-border-warning uif-mb-4">
                <div class="rad-card-header rad-bg-warning-subtle">
                    <strong>SQL Console Debug (dev_debug_flag=Y)</strong>
                </div>
                <div class="uif-card-body">
                    <pre class="uif-text-sm rad-mb-0"><?php echo htmlspecialchars(json_encode($this->runData['route']['sql_debug'], JSON_PRETTY_PRINT)); ?></pre>
                </div>
            </div>
        <?php } ?>
    <?php } ?>
</div>

<script>
    // JavaScript for disabling form submissions if there are invalid fields
    (function() {
        'use strict';
        window.addEventListener('load', function() {
            var forms = document.getElementsByClassName('needs-validation');
            Array.prototype.filter.call(forms, function(form) {
                form.addEventListener('submit', function(event) {
                    if (form.checkValidity() === false) {
                        event.preventDefault();
                        event.stopPropagation();
                    }
                    form.classList.add('rad-was-validated');
                }, false);
            });
        }, false);
    })();
</script>
<script>
(function () {
    var btn = document.getElementById('sql-use-base64');
    if (!btn) return;
    btn.addEventListener('click', function () {
        var txt = document.getElementById('sql_query');
        var b64 = document.getElementById('sql_query_b64');
        if (!txt || !b64) return;
        b64.value = btoa(unescape(encodeURIComponent(txt.value || '')));
        var form = btn.closest('form');
        if (form) form.submit();
    });
})();
</script>
<?php if (!empty($summary)) { ?>
<script>
document.addEventListener('DOMContentLoaded', function() {
    const copyBtn = document.getElementById('sql-copy-query');
    if (copyBtn) {
        copyBtn.addEventListener('click', function() {
            const sql = this.getAttribute('data-query') || '';
            if (!sql) return;
            navigator.clipboard.writeText(sql).then(() => {
                this.classList.remove('uif-btn-outline-neutral');
                this.classList.add('uif-btn-success');
                this.innerHTML = '<span data-uif-icon="check-check" aria-hidden="true"></span> Copied';
                setTimeout(() => {
                    this.classList.remove('uif-btn-success');
                    this.classList.add('uif-btn-outline-neutral');
                    this.innerHTML = '<span data-uif-icon="clipboard" aria-hidden="true"></span> Copy Query';
                }, 1200);
            }).catch(() => alert('Unable to copy query.'));
        });
    }

    const downloadBtn = document.getElementById('sql-download-csv');
    if (downloadBtn) {
        downloadBtn.addEventListener('click', function() {
            const table = document.querySelector('#sql-result-table table');
            if (!table) {
                alert('No table data found.');
                return;
            }
            const csv = tableToCsv(table);
            const blob = new Blob([csv], { type: 'text/csv;charset=utf-8;' });
            const url = URL.createObjectURL(blob);
            const link = document.createElement('a');
            link.href = url;
            link.download = 'query-results.csv';
            document.body.appendChild(link);
            link.click();
            document.body.removeChild(link);
            URL.revokeObjectURL(url);
        });
    }

    function tableToCsv(table) {
        const rows = Array.from(table.querySelectorAll('tr'));
        return rows.map(row => {
            return Array.from(row.querySelectorAll('th,td')).map(cell => {
                let text = cell.textContent.trim().replace(/\s+/g, ' ');
                text = text.replace(/"/g, '""');
                if (/[",\n]/.test(text)) {
                    text = `"${text}"`;
                }
                return text;
            }).join(',');
        }).join('\n');
    }

    // Pagination handling
    const table = document.getElementById('sql-result-data-table');
    const pager = document.getElementById('sql-result-pager');
    if (table && pager) {
        const rows = Array.from(table.querySelectorAll('tbody tr'));
        const pageSize = parseInt(pager.getAttribute('data-page-size'), 10) || 50;
        const totalPages = Math.max(1, Math.ceil(rows.length / pageSize));
        const infoBtn = document.getElementById('sql-page-info');
        const prevBtn = document.getElementById('sql-page-prev');
        const nextBtn = document.getElementById('sql-page-next');
        let currentPage = 1;

        function renderPage(page) {
            currentPage = Math.min(Math.max(page, 1), totalPages);
            rows.forEach((row, idx) => {
                const shouldShow = Math.floor(idx / pageSize) + 1 === currentPage;
                row.style.display = shouldShow ? '' : 'none';
            });
            if (infoBtn) {
                infoBtn.textContent = `Page ${currentPage} of ${totalPages}`;
            }
            if (prevBtn) prevBtn.disabled = currentPage === 1;
            if (nextBtn) nextBtn.disabled = currentPage === totalPages;
            if (totalPages === 1 && pager) {
                pager.classList.add('uif-hidden');
            } else {
                pager.classList.remove('uif-hidden');
            }
        }

        if (prevBtn) {
            prevBtn.addEventListener('click', () => renderPage(currentPage - 1));
        }
        if (nextBtn) {
            nextBtn.addEventListener('click', () => renderPage(currentPage + 1));
        }
        renderPage(1);
    }
});
</script>
<?php } ?>
