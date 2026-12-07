<?php
$sections = $this->runData['data']['cache_sections'] ?? [];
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

                    <?php if (!empty($section['bullets'])): ?>
                        <ul class="uif-text-muted uif-text-sm uif-mt-3 rad-mb-0">
                            <?php foreach ($section['bullets'] as $bullet): ?>
                                <li><?php echo htmlspecialchars($bullet); ?></li>
                            <?php endforeach; ?>
                        </ul>
                    <?php endif; ?>

                    <?php if (!empty($section['examples'])): ?>
                        <div class="uif-mt-3">
                            <?php foreach ($section['examples'] as $example): ?>
                                <div class="uif-border uif-rounded uif-p-3 uif-mb-3">
                                    <div class="uif-flex uif-items-center uif-justify-between uif-mb-2">
                                        <div class="rad-fw-semibold uif-text-sm"><?php echo htmlspecialchars($example['label']); ?></div>
                                        <button type="button" class="uif-btn uif-btn-outline-primary uif-btn-sm cache-copy" data-copy="<?php echo htmlspecialchars($example['code']); ?>">Copy</button>
                                    </div>
                                    <pre class="rad-mb-0"><code><?php echo htmlspecialchars($example['code']); ?></code></pre>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>

                    <?php if (!empty($section['rows'])): ?>
                        <div class="uif-table-scroll uif-mt-3">
                            <table class="uif-table rad-table-sm rad-align-middle rad-mb-0">
                                <thead>
                                    <tr>
                                        <th style="width: 22%;">Handle</th>
                                        <th>Description</th>
                                        <th style="width: 28%;">Example</th>
                                        <th style="width: 90px;">Copy</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($section['rows'] as $row): ?>
                                        <tr>
                                            <td><code><?php echo htmlspecialchars($row['handle']); ?></code></td>
                                            <td class="uif-text-muted uif-text-sm"><?php echo htmlspecialchars($row['desc']); ?></td>
                                            <td class="uif-text-sm"><code><?php echo htmlspecialchars($row['example']); ?></code></td>
                                            <td>
                                                <button type="button" class="uif-btn uif-btn-outline-primary uif-btn-sm cache-copy" data-copy="<?php echo htmlspecialchars($row['example']); ?>">Copy</button>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const buttons = document.querySelectorAll('.cache-copy');
    if (!buttons.length) return;
    buttons.forEach(btn => {
        btn.addEventListener('click', async () => {
            const payload = btn.getAttribute('data-copy') || '';
            try {
                await navigator.clipboard.writeText(payload);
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
