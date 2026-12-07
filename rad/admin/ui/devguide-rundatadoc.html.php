<?php
$sections = $this->runData['data']['rundata_sections'] ?? [];
$radAdminUrl = $this->runData['route']['rad_admin_url'] ?? '';
?>

<div id="top"></div>
<div class="uif-form-grid-12 rad-grid rad-g-3">
    <div class="rad-col-lg-3">
        <div class="uif-card rad-h-full">
            <div class="uif-card-body">
                <div class="rad-fw-semibold uif-mb-2">On this page</div>
                <div class="rad-list-group rad-list-group-flush uif-text-sm">
                    <?php foreach ($sections as $section): ?>
                        <a class="rad-list-group-item rad-list-group-item-action rad-px-0" href="#<?php echo htmlspecialchars($section['id']); ?>">
                            <?php echo htmlspecialchars($section['title']); ?>
                        </a>
                    <?php endforeach; ?>
                </div>
                <div class="uif-text-muted uif-text-sm uif-mt-3">
                    All examples use <code>$this->runData</code> access syntax.
                </div>
                <div class="uif-mt-3 uif-text-sm uif-text-muted">
                    Link from Dev Guide: <a href="<?php echo htmlspecialchars($radAdminUrl); ?>/devguide/view">RAD Dev Guide</a>
                </div>
            </div>
        </div>
    </div>

    <div class="rad-col-lg-9">
        <?php foreach ($sections as $section): ?>
            <div class="uif-card uif-mb-3" id="<?php echo htmlspecialchars($section['id']); ?>">
                <div class="uif-card-body">
                    <div class="uif-flex uif-justify-between uif-items-start">
                        <div>
                            <h2 class="rad-h6 uif-mb-1"><?php echo htmlspecialchars($section['title']); ?></h2>
                            <?php if (!empty($section['note'])): ?>
                                <div class="uif-text-muted uif-text-sm"><?php echo htmlspecialchars($section['note']); ?></div>
                            <?php endif; ?>
                        </div>
                        <a class="uif-btn uif-btn-outline-neutral uif-btn-sm" href="#top">Top</a>
                    </div>
                    <div class="uif-table-scroll uif-mt-3">
                        <table class="uif-table rad-table-sm rad-align-middle rad-mb-0">
                            <thead>
                                <tr>
                                    <th style="width: 28%;">Key</th>
                                    <th style="width: 32%;">Usage</th>
                                    <th>Description</th>
                                    <th style="width: 90px;">Copy</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($section['items'] as $item): ?>
                                    <tr>
                                        <td><code><?php echo htmlspecialchars($item['key']); ?></code></td>
                                        <td class="uif-text-sm"><code><?php echo htmlspecialchars($item['code'] ?? ''); ?></code></td>
                                        <td class="uif-text-muted uif-text-sm"><?php echo htmlspecialchars($item['desc']); ?></td>
                                        <td>
                                            <button type="button" class="uif-btn uif-btn-outline-primary uif-btn-sm rundata-copy" data-key="<?php echo htmlspecialchars($item['code'] ?? $item['key']); ?>">Copy</button>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const buttons = document.querySelectorAll('.rundata-copy');
    if (!buttons.length) return;
    buttons.forEach(btn => {
        btn.addEventListener('click', async () => {
            const key = btn.getAttribute('data-key') || '';
            try {
                await navigator.clipboard.writeText(key);
                const prev = btn.textContent;
                btn.textContent = 'Copied';
                setTimeout(() => { btn.textContent = prev; }, 900);
            } catch (e) {
                btn.textContent = 'Failed';
                setTimeout(() => { btn.textContent = 'Copy'; }, 900);
            }
        });
    });
});
</script>
