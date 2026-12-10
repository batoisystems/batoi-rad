<?php
$phrases = $this->runData['data']['phrases'] ?? [];
$spaces = $this->runData['data']['spaces'] ?? [];
$filters = $this->runData['data']['filters'] ?? [];
$canManage = !empty($this->runData['data']['can_manage']);
$radAdminUrl = $this->runData['route']['rad_admin_url'];
?>

<div class="uif-flex uif-justify-between uif-items-center uif-flex-wrap uif-gap-2 uif-mb-3">
    <div>
        <h2 class="rad-h4 uif-mb-1">Dot Phrases</h2>
        <p class="uif-text-muted rad-mb-0">Reusable snippets by scope; platform = non-SaaS, workspace = SaaS.</p>
    </div>
    <?php if ($canManage): ?>
    <div class="rad-btn-group">
        <a href="<?php echo $radAdminUrl; ?>/dotphrase/add" class="uif-btn rad-btn-primary uif-btn-sm">
            <span class="rad-me-1" data-uif-icon="plus-circle" aria-hidden="true"></span>Add Dot Phrase
        </a>
    </div>
    <?php endif; ?>
</div>

<div class="uif-card uif-mb-3">
    <div class="uif-card-body">
        <form class="uif-form-grid-12 rad-grid rad-g-2 uif-items-end" method="get">
            <div class="rad-col-md-3">
                <label for="dotphrase-view-scope" class="uif-label">Scope</label>
                <select id="dotphrase-view-scope" name="scope" class="uif-input rad-form-select-sm">
                    <option value="">All</option>
                    <?php foreach (['platform'=>'Platform','workspace'=>'Workspace'] as $k=>$label): ?>
                        <option value="<?php echo $k; ?>" <?php echo ($filters['scope'] ?? '') === $k ? 'selected' : ''; ?>><?php echo $label; ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="rad-col-md-3">
                <label for="dotphrase-view-space_id" class="uif-label">Workspace</label>
                <select id="dotphrase-view-space_id" name="space_id" class="uif-input rad-form-select-sm">
                    <option value="">All</option>
                    <?php foreach ($spaces as $space): ?>
                        <option value="<?php echo $space['id']; ?>" <?php echo ((string)($filters['space_id'] ?? '') === (string)$space['id']) ? 'selected' : ''; ?>>
                            <?php echo htmlspecialchars($space['s_name']); ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="rad-col-md-2">
                <label for="dotphrase-view-is_public" class="uif-label">Visibility</label>
                <select id="dotphrase-view-is_public" name="is_public" class="uif-input rad-form-select-sm">
                    <option value="">All</option>
                    <option value="Y" <?php echo ($filters['is_public'] ?? '') === 'Y' ? 'selected' : ''; ?>>Public</option>
                    <option value="N" <?php echo ($filters['is_public'] ?? '') === 'N' ? 'selected' : ''; ?>>Private</option>
                </select>
            </div>
            <div class="rad-col-md-3">
                <label for="dotphrase-view-search" class="uif-label">Search</label>
                <input id="dotphrase-view-search" type="text" name="search" class="uif-input rad-form-select-sm" value="<?php echo htmlspecialchars($filters['search'] ?? ''); ?>" placeholder="Phrase or content">
            </div>
            <div class="rad-col-md-2 rad-display-grid uif-gap-2">
                <button type="submit" class="uif-btn rad-btn-primary uif-btn-sm uif-w-full"><span class="rad-me-1" data-uif-icon="filter" aria-hidden="true"></span>Filter</button>
                <?php if (!empty($filters['scope']) || !empty($filters['space_id']) || !empty($filters['is_public']) || !empty($filters['search'])): ?>
                    <a href="<?php echo $radAdminUrl; ?>/dotphrase/view" class="uif-btn uif-btn-outline-neutral uif-btn-sm uif-w-full">Reset</a>
                <?php endif; ?>
            </div>
        </form>
    </div>
</div>

<div class="uif-card">
    <div class="uif-card-body">
        <?php if (empty($phrases)): ?>
            <p class="uif-text-muted rad-mb-0">No dot phrases found.</p>
        <?php else: ?>
            <div class="uif-table-scroll">
                <table class="uif-table rad-table-sm rad-align-middle">
                    <thead>
                        <tr>
                            <th>Phrase</th>
                            <th>Scope</th>
                            <th>Workspace</th>
                            <th>Visibility</th>
                            <th>Updated</th>
                            <?php if ($canManage): ?><th class="uif-text-right">Actions</th><?php endif; ?>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($phrases as $row): ?>
                        <tr>
                            <td>
                                <div class="rad-fw-semibold"><?php echo htmlspecialchars($row['s_phrase']); ?></div>
                                <div class="uif-text-muted uif-text-sm rad-text-truncate" style="max-width:280px;"><?php echo htmlspecialchars($row['s_content']); ?></div>
                            </td>
                            <td><span class="uif-badge uif-bg-surface rad-text-dark"><?php echo htmlspecialchars($row['s_scope']); ?></span></td>
                            <td><?php echo $row['space_name'] ? htmlspecialchars($row['space_name']) : '—'; ?></td>
                            <td>
                                <?php if (($row['s_is_public'] ?? 'N') === 'Y'): ?>
                                    <span class="uif-badge rad-bg-success-subtle uif-text-success">Public</span>
                                <?php else: ?>
                                    <span class="uif-badge rad-bg-secondary-subtle uif-text-muted">Private</span>
                                <?php endif; ?>
                            </td>
                            <td class="uif-text-muted uif-text-sm"><?php echo htmlspecialchars($row['updatestamp'] ?? $row['createstamp'] ?? ''); ?></td>
                            <?php if ($canManage): ?>
                            <td class="uif-text-right">
                                <div class="rad-btn-group rad-btn-group-sm">
                                    <a href="<?php echo $radAdminUrl; ?>/dotphrase/edit/<?php echo $row['uid']; ?>" class="uif-btn uif-btn-outline-neutral"><span data-uif-icon="pencil" aria-hidden="true"></span></a>
                                    <a href="<?php echo $radAdminUrl; ?>/dotphrase/archive/<?php echo $row['uid']; ?>" class="uif-btn uif-btn-outline-danger" onclick="return confirm('Archive this dot phrase?');"><span data-uif-icon="archive" aria-hidden="true"></span></a>
                                </div>
                            </td>
                            <?php endif; ?>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </div>
</div>
