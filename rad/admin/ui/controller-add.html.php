<?php
// print '<pre>';print_r($this->runData);print '</pre>';
// form submission url is the self url
$formSubmissionUrl = $this->runData['route']['url'];
// print '<pre>';print_r($formSubmissionUrl);print '</pre>';
?>
<form action="<?php print $formSubmissionUrl;?>" method="post" class="needs-validation" novalidate>
        
        <!-- Business Class / Data Model Name -->
        <div class="uif-field">
            <label for="s_name">Business Class / Data Model Name</label>
            <input type="text"
                   class="uif-input"
                   name="s_name"
                   id="s_name"
                   aria-required="true"
                   required
                   maxlength="25"
                   autocomplete="nope"
                   value="<?php echo htmlspecialchars($this->runData['request']->post['s_name'] ?? ''); ?>">
            <div class="rad-invalid-feedback">
                Please provide a name.
            </div>
            <small id="controllerNameHelp" class="rad-field-help uif-text-muted">Use up to 25 alphanumeric characters or underscores. Business Class files may retain their original filename metadata.</small>
        </div>

        <!-- Description -->
        <div class="uif-field">
            <label for="s_description">Description</label>
            <textarea class="uif-input" name="s_description" id="s_description" aria-describedby="controllerDescriptionHelp"><?php echo htmlspecialchars($this->runData['request']->post['s_description'] ?? ''); ?></textarea>
            <div class="rad-invalid-feedback">
                Please provide a description.
            </div>
            <small id="controllerDescriptionHelp" class="rad-field-help uif-text-muted">Provide a brief description of the business class or data model.</small>
        </div>

        <!-- Type -->
        <div class="uif-field">
            <label for="s_type">Type</label>
            <select class="uif-input" name="s_type" id="s_type" aria-describedby="controllerTypeHelp">
                <?php $selectedType = $this->runData['request']->post['s_type'] ?? 'BL'; ?>
                <option value="BL" <?php echo $selectedType === 'BL' ? 'selected' : ''; ?>>Business Class</option>
                <option value="DM" <?php echo $selectedType === 'DM' ? 'selected' : ''; ?>>Data Model</option>
            </select>
            <div class="rad-invalid-feedback">
                Please choose a type.
            </div>
            <small id="controllerTypeHelp" class="rad-field-help uif-text-muted">Business Class creates a PHP class; Data Model creates an a_* table.</small>
        </div>

        <!-- Submit button with an icon -->
        <button type="submit" class="uif-btn rad-btn-primary">
            <span data-uif-icon="check-circle" aria-hidden="true"></span> Add
        </button>
        <a href="<?php print $this->runData['route']['rad_admin_url'] . '/controller/view/'.$this->runData['data']['ms']['uid'];?>" class="uif-btn uif-btn-outline-neutral">
            <span data-uif-icon="arrow-left" aria-hidden="true"></span> Cancel and Go Back</a>
</form>
