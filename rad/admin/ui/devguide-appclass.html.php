<?php
$data = $this->runData['data']['class_source'] ?? null;
$meta = $data['meta'] ?? null;
$source = $data['source'] ?? '';
$radAdminUrl = $this->runData['route']['rad_admin_url'] ?? '';
?>

<?php if (!$meta) { ?>
    <div class="uif-alert uif-alert-warning">
        Class source is unavailable. Return to <a href="<?php echo htmlspecialchars($radAdminUrl); ?>/devguide/appclasses">Application Classes</a>.
    </div>
<?php } else { ?>
    <div class="uif-flex uif-justify-between uif-items-start uif-mb-3">
        <div>
            <h4 class="uif-mb-1"><?php echo htmlspecialchars($meta['short_name'] ?? ''); ?></h4>
            <div class="uif-text-muted uif-text-sm uif-mb-1"><?php echo htmlspecialchars($meta['name'] ?? ''); ?></div>
            <div class="uif-text-muted uif-text-sm">File: <code><?php echo htmlspecialchars($meta['file'] ?? ''); ?></code></div>
        </div>
        <a class="uif-btn uif-btn-outline-neutral uif-btn-sm" href="<?php echo htmlspecialchars($radAdminUrl); ?>/devguide/appclasses">
            <span class="rad-me-1" data-uif-icon="arrow-left" aria-hidden="true"></span>Back to classes
        </a>
    </div>

    <div class="uif-card uif-shadow-sm">
        <div class="rad-card-header uif-flex uif-justify-between uif-items-center">
            <span class="rad-fw-semibold">Source (read-only)</span>
            <button class="uif-btn uif-btn-outline-primary uif-btn-sm" type="button" id="copySource">
                <span class="rad-me-1" data-uif-icon="clipboard" aria-hidden="true"></span>Copy
            </button>
        </div>
        <div class="uif-card-body" style="background:#0b1221;">
            <pre id="codeBlock" class="rad-mb-0" style="color:#d1e3ff; white-space:pre; overflow:auto; max-height:75vh;"><?php echo htmlspecialchars($source); ?></pre>
        </div>
    </div>

    <script>
        (function() {
            const btn = document.getElementById('copySource');
            const block = document.getElementById('codeBlock');
            if (btn && block) {
                btn.addEventListener('click', async () => {
                    try {
                        await navigator.clipboard.writeText(block.textContent);
                        btn.textContent = 'Copied';
                        setTimeout(() => { btn.innerHTML = '<span class="rad-me-1" data-uif-icon="clipboard" aria-hidden="true"></span>Copy'; }, 2000);
                    } catch (e) {
                        btn.textContent = 'Copy failed';
                        setTimeout(() => { btn.innerHTML = '<span class="rad-me-1" data-uif-icon="clipboard" aria-hidden="true"></span>Copy'; }, 2000);
                    }
                });
            }
        })();
    </script>
<?php } ?>
