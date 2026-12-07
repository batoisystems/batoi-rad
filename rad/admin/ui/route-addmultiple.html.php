<?php
$formSubmissionUrl = $this->runData['route']['url'];
$routeNamesInput = (string)($this->runData['data']['route_names_input'] ?? '');
?>
<form action="<?php print $formSubmissionUrl; ?>" method="post" class="needs-validation" novalidate>
    <div class="uif-field">
        <label for="route_names">Route Names</label>
        <textarea
            class="uif-input"
            name="route_names"
            id="route_names"
            rows="12"
            aria-required="true"
            required
            autocomplete="off"
            placeholder="dashboard&#10;reports&#10;account/settings"><?php echo htmlspecialchars($routeNamesInput, ENT_QUOTES, 'UTF-8'); ?></textarea>
        <div class="rad-invalid-feedback">
            Please provide at least one route name.
        </div>
        <small class="rad-field-help uif-text-muted">Enter one route name per line. Each name must be a single segment using letters, numbers, and dashes only.</small>
    </div>

    <div class="uif-alert rad-alert-light uif-border uif-text-sm uif-text-muted">
        All routes created from this form are saved with entity scope <strong>Both User and API</strong>.
    </div>

    <button type="submit" class="uif-btn rad-btn-primary">
        <span class="rad-me-1" data-uif-icon="list-check" aria-hidden="true"></span> Add Multiple Routes
    </button>
    <a href="<?php echo $this->runData['route']['rad_admin_url']; ?>/route/view/<?php echo htmlspecialchars($this->runData['data']['ms']['uid'] ?? '', ENT_QUOTES, 'UTF-8'); ?>" class="uif-btn uif-btn-outline-neutral">
        Cancel
    </a>
</form>
