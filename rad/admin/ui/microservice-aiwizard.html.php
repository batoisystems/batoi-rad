<?php
$planJson = $this->runData['data']['plan_json'] ?? '';
$applied = $this->runData['data']['applied'] ?? null;
$navsets = $this->runData['data']['navsets'] ?? [];
?>

<div class="uif-card rad-border-0 uif-shadow-sm uif-mb-3">
    <div class="uif-card-body">
        <h2 class="rad-h5 uif-mb-2">AI Microservicelet Wizard</h2>
        <p class="uif-text-muted rad-mb-0">Describe what you need in plain language. The wizard will draft a microservicelet with routes, controllers, data models, and optional navigation. Review, refine the JSON plan, and apply to create everything in one go.</p>
    </div>
</div>

<div class="uif-card rad-border-0 uif-shadow-sm uif-mb-3">
    <div class="uif-card-body">
        <form method="post" action="<?php echo $this->runData['route']['rad_admin_url']; ?>/microservice/aiwizard" id="aiwizard-generate-form">
            <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($this->runData['request']->csrf_token); ?>">
            <input type="hidden" name="action" value="generate">
            <div class="uif-mb-3">
                <label for="microservice-aiwizard-spec" class="uif-label rad-fw-semibold">Natural language spec</label>
                <textarea id="microservice-aiwizard-spec" class="uif-input" name="spec" rows="5" placeholder="Example: A Tasks microservicelet with CRUD routes, task list page, assign users, due dates, statuses. Needs data model (title, description, due_date, status, assignee). Nav entry under Project."></textarea>
                <div class="rad-field-help">Mention routes, data, and nav placement if relevant. AI returns JSON you can edit.</div>
            </div>
            <div class="uif-flex uif-flex-wrap uif-gap-2 uif-items-end">
                <div>
                    <label for="microservice-aiwizard-response_size" class="uif-label rad-fw-semibold uif-mb-1">Response size</label>
                    <select id="microservice-aiwizard-response_size" class="uif-input" name="response_size">
                        <option value="small">Small</option>
                        <option value="medium" selected>Medium</option>
                        <option value="large">Large</option>
                    </select>
                </div>
                <button type="submit" class="uif-btn rad-btn-primary" id="aiwizard-generate-btn">
                    <span class="uif-spinner rad-spinner-sm rad-me-2 uif-hidden" role="status" aria-hidden="true"></span>
                    <span class="rad-me-1" data-uif-icon="spark" aria-hidden="true"></span>
                    <span class="btn-label">Generate Proposal</span>
                </button>
            </div>
        </form>
    </div>
</div>

<div class="uif-card rad-border-0 uif-shadow-sm uif-mb-3">
    <div class="rad-card-header uif-bg-elevated uif-flex uif-justify-between uif-items-center">
        <h3 class="rad-h6 rad-mb-0">Plan JSON (editable)</h3>
        <span class="uif-text-muted uif-text-sm">Keys: microservice, routes[], controllers[], nav[]</span>
    </div>
    <div class="uif-card-body">
        <form method="post" action="<?php echo $this->runData['route']['rad_admin_url']; ?>/microservice/aiwizard">
            <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($this->runData['request']->csrf_token); ?>">
            <input type="hidden" name="action" value="apply">
            <textarea class="uif-input rad-font-monospace" name="plan_json" rows="16" spellcheck="false" placeholder="Generated plan will appear here."><?php echo htmlspecialchars($planJson); ?></textarea>
            <div class="rad-field-help">Nav items can include an optional <code>navset_id</code> (existing) or set will be created and linked to this microservicelet. Trim unused routes/controllers/nav entries before applying.</div>
            <div class="uif-mt-3 uif-flex rad-justify-content-end">
                <button type="submit" class="uif-btn uif-btn-success" <?php echo $planJson ? '' : 'disabled'; ?>>
                    <span class="rad-me-1" data-uif-icon="play" aria-hidden="true"></span>Apply Plan
                </button>
            </div>
        </form>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', () => {
    const form = document.getElementById('aiwizard-generate-form');
    const btn = document.getElementById('aiwizard-generate-btn');
    if (!form || !btn) return;
    const spinner = btn.querySelector('.uif-spinner');
    const label = btn.querySelector('.btn-label');

    form.addEventListener('submit', () => {
        if (spinner) spinner.classList.remove('uif-hidden');
        if (label) label.textContent = 'Generating...';
        btn.setAttribute('disabled', 'disabled');
    }, { once: true });
});
</script>
<?php if ($applied) { ?>
<div class="uif-card rad-border-0 uif-shadow-sm">
    <div class="rad-card-header uif-bg-elevated">
        <h3 class="rad-h6 rad-mb-0">Result</h3>
    </div>
    <div class="uif-card-body">
        <p class="uif-mb-2">Microservicelet ID: <code><?php echo (int)($applied['ms_id'] ?? 0); ?></code></p>
        <p class="uif-mb-1 uif-text-muted uif-text-sm">Routes: <?php echo htmlspecialchars(json_encode($applied['routes_created'] ?? [])); ?></p>
        <p class="uif-mb-1 uif-text-muted uif-text-sm">Controllers: <?php echo htmlspecialchars(json_encode($applied['controllers_created'] ?? [])); ?></p>
        <p class="uif-mb-1 uif-text-muted uif-text-sm">Navset: <?php echo htmlspecialchars(json_encode($applied['navset'] ?? [])); ?></p>
        <p class="rad-mb-0 uif-text-muted uif-text-sm">Nav items: <?php echo htmlspecialchars(json_encode($applied['nav_items'] ?? [])); ?></p>
        <div class="uif-mt-2">
            <a class="uif-btn uif-btn-outline-primary uif-btn-sm" href="<?php echo $this->runData['route']['rad_admin_url']; ?>/microservice/view">Go to Microservicelets</a>
        </div>
    </div>
</div>
<?php } ?>
