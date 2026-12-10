<?php
// form submission url is the self url
$formSubmissionUrl = $this->runData['route']['url'];

// Reserved templates list
$reservedTemplates = [
    'api.tpl.php',
    'home.tpl.php',
    'login.tpl.php',
    'maintenance.tpl.php',
    'register.tpl.php', 
    'reset-password.tpl.php', 
    'error-page.tpl.php'
];

// Get all the template files from the directory
$themeDirectoryPath = $this->runData['config']['dir']['theme'];
$allTemplates = array_filter(scandir($themeDirectoryPath), function($filename) use ($reservedTemplates) {
    return strpos($filename, '.tpl.php') !== false && !in_array($filename, $reservedTemplates);
});

// Generate the dropdown list for templates
$templateDropdown = '';
foreach($allTemplates as $template) {
    $templateName = str_replace('.tpl.php', '', $template);
    $templateDropdown .= '<option value="' . $templateName . '">' . ucfirst($templateName) . '</option>';
}
?>

<form action="<?php print $formSubmissionUrl;?>" method="post" class="needs-validation">
    <!-- Microservicelet Name -->
    <div class="uif-field">
        <label for="s_name">Name <span class="uif-text-danger">*</span></label>
        <input type="text" class="uif-input" name="s_name" id="s_name" aria-required="true" required autocomplete="nope">
        <div class="rad-invalid-feedback">
            Please provide a Microservicelet Name - must not use space or special characters.
        </div>
        <small id="nameHelp" class="rad-field-help uif-text-muted">The Microservicelet name should be alphanumeric with/without dash (-) and without any blank space. If you enter any, they will be removed.</small>
    </div>
    
    <!-- Microservicelet Description -->
    <div class="uif-field">
        <label for="s_description">Description</label>
        <textarea class="uif-input" name="s_description" id="s_description" aria-describedby="descriptionHelp"></textarea>
        <div class="rad-invalid-feedback">
            Please provide a route description.
        </div>
        <small id="descriptionHelp" class="rad-field-help uif-text-muted">Provide a brief description of the Microservicelet.</small>
    </div>

<!-- Scope -->
<div class="uif-field">
    <label for="s_scope">Scope <span class="uif-text-danger">*</span></label>
    <select class="uif-input" name="s_scope" id="s_scope">
        <option value="platform" selected>Platform (Non-SaaS)</option>
        <option value="workspace">Workspace (SaaS)</option>
        <!-- App/Member Org scopes removed -->
        <option value="global">Global (Public)</option>
    </select>
    <div class="rad-invalid-feedback">
        Please select a scope.
    </div>
    <small class="rad-field-help uif-text-muted">Platform = non-SaaS; Workspace/App/Member Org = SaaS; Global = public exposure.</small>
</div>

    <input type="hidden" name="s_type" value="DYN">
    <div class="uif-field">
        <label class="uif-label">Microservicelet Type</label>
        <div class="rad-form-control-plaintext rad-fw-semibold">Dynamic Route (DYN)</div>
        <small id="routeTypeHelp" class="rad-field-help uif-text-muted">New microservicelets created from this page always use dynamic routing.</small>
    </div>

    <!-- Definition - JSON -->
    <div class="uif-field">
        <label for="s_definition">Definition</label>
        <textarea class="uif-input" name="s_definition" id="s_definition" aria-describedby="definitionHelp"></textarea>
        <div class="rad-invalid-feedback">
            Please provide the definition of the Microservicelet.
        </div>
        <small id="definitionHelp" class="rad-field-help uif-text-muted">Provide a JSON definition of the Microservicelet.</small>
    </div>

    <!-- Template dropdown -->
    <div class="uif-field">
        <label for="s_template">Template <span class="uif-text-danger">*</span></label>
        <select class="uif-input" name="s_template" id="s_template">
            <?php print $templateDropdown; ?>
        </select>
        <div class="rad-invalid-feedback">
            Please choose a template.
        </div>
        <small id="templateHelp" class="rad-field-help uif-text-muted">Choose a template for your Microservicelet.</small>
    </div>

    <hr class="rad-my-4">

    <div class="uif-card uif-mb-4">
        <div class="rad-card-header uif-bg-elevated">
            <button class="uif-btn rad-btn-link rad-text-decoration-none rad-px-0 uif-flex uif-items-center uif-gap-2" type="button" data-rad-toggle="disclosure" data-rad-target="#optionalSetupCard" aria-expanded="false" aria-controls="optionalSetupCard">
                <span data-uif-icon="chevron-down" aria-hidden="true"></span>
                <span class="rad-fw-semibold">Optional Setup</span>
            </button>
            <div class="uif-text-sm uif-text-muted uif-mt-1">Start with routes, business classes, and data models only if you need them now.</div>
        </div>
        <div id="optionalSetupCard" class="rad-collapse" hidden>
            <div class="uif-card-body">
                <div class="uif-mb-3">
                    <h5 class="uif-mb-1">Routes</h5>
                    <p class="uif-text-muted uif-text-sm uif-mb-2">Create initial routes with the microservicelet.</p>
                    <div id="route-list" class="uif-flex uif-flex-col uif-gap-2"></div>
                    <button type="button" class="uif-btn uif-btn-outline-neutral uif-btn-sm" id="add-route">
                        <span class="rad-me-1" data-uif-icon="plus" aria-hidden="true"></span>Add Route
                    </button>
                </div>

                <div class="uif-mb-3">
                    <h5 class="uif-mb-1">Business Classes</h5>
                    <p class="uif-text-muted uif-text-sm uif-mb-2">Add business logic classes (BL) now; code stubs are generated.</p>
                    <div id="bl-list" class="uif-flex uif-flex-col uif-gap-2"></div>
                    <button type="button" class="uif-btn uif-btn-outline-neutral uif-btn-sm" id="add-bl">
                        <span class="rad-me-1" data-uif-icon="plus" aria-hidden="true"></span>Add Business Class
                    </button>
                </div>

                <div class="rad-mb-0">
                    <h5 class="uif-mb-1">Data Models</h5>
                    <p class="uif-text-muted uif-text-sm uif-mb-2">Add data models (DM); tables are created in the database.</p>
                    <div id="dm-list" class="uif-flex uif-flex-col uif-gap-2"></div>
                    <button type="button" class="uif-btn uif-btn-outline-neutral uif-btn-sm" id="add-dm">
                        <span class="rad-me-1" data-uif-icon="plus" aria-hidden="true"></span>Add Data Model
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Submit button with an icon -->
    <button type="submit" class="uif-btn rad-btn-primary">
        <span data-uif-icon="check-circle" aria-hidden="true"></span> Save
    </button>
</form>

<script>
(function () {
    const routeList = document.getElementById('route-list');
    const blList = document.getElementById('bl-list');
    const dmList = document.getElementById('dm-list');
    const makeRow = (fields) => {
        const row = document.createElement('div');
        row.className = 'uif-border uif-rounded-lg uif-p-3 uif-flex uif-flex-wrap uif-gap-2 uif-items-end';
        row.innerHTML = fields + '<div class="rad-ms-auto"><button type="button" class="uif-btn uif-btn-outline-danger uif-btn-sm remove-row"><span data-uif-icon="close" aria-hidden="true"></span></button></div>';
        row.querySelector('.remove-row').addEventListener('click', () => row.remove());
        return row;
    };

    document.getElementById('add-route').addEventListener('click', () => {
        const fields = `
            <div class="rad-flex-grow-1">
                <label for="microservice-add-route_name" class="uif-label uif-text-sm uif-text-muted uif-mb-1">Route name</label>
                <input id="microservice-add-route_name" type="text" name="route_name[]" class="uif-input" placeholder="default">
            </div>
            <div class="rad-flex-grow-1">
                <label for="microservice-add-route_description" class="uif-label uif-text-sm uif-text-muted uif-mb-1">Description</label>
                <input id="microservice-add-route_description" type="text" name="route_description[]" class="uif-input" placeholder="Optional">
            </div>`;
        routeList.appendChild(makeRow(fields));
    });

    document.getElementById('add-bl').addEventListener('click', () => {
        const fields = `
            <div class="rad-flex-grow-1">
                <label for="microservice-add-bl_name" class="uif-label uif-text-sm uif-text-muted uif-mb-1">Business Class name</label>
                <input id="microservice-add-bl_name" type="text" name="bl_name[]" class="uif-input" placeholder="billing">
            </div>
            <div class="rad-flex-grow-1">
                <label for="microservice-add-bl_description" class="uif-label uif-text-sm uif-text-muted uif-mb-1">Description</label>
                <input id="microservice-add-bl_description" type="text" name="bl_description[]" class="uif-input" placeholder="Optional">
            </div>`;
        blList.appendChild(makeRow(fields));
    });

    document.getElementById('add-dm').addEventListener('click', () => {
        const fields = `
            <div class="rad-flex-grow-1">
                <label for="microservice-add-dm_name" class="uif-label uif-text-sm uif-text-muted uif-mb-1">Data Model name</label>
                <input id="microservice-add-dm_name" type="text" name="dm_name[]" class="uif-input" placeholder="invoice">
            </div>
            <div class="rad-flex-grow-1">
                <label for="microservice-add-dm_description" class="uif-label uif-text-sm uif-text-muted uif-mb-1">Description</label>
                <input id="microservice-add-dm_description" type="text" name="dm_description[]" class="uif-input" placeholder="Optional">
            </div>`;
        dmList.appendChild(makeRow(fields));
    });
})();
</script>
