<div class="uif-card">
    <div class="uif-card-body">
        <h2 class="rad-h4 uif-mb-3">Import Microservicelet</h2>
        <p class="uif-text-muted">Upload a Microservicelet package ZIP exported from another RAD installation.</p>
        <form action="<?php echo htmlspecialchars($this->runData['route']['url']); ?>" method="post" enctype="multipart/form-data">
            <div class="uif-mb-3">
                <label for="microservice-import-package" class="uif-label">Package file (ZIP)</label>
                <input id="microservice-import-package" type="file" name="package" class="uif-input" accept=".zip" required>
            </div>
            <div class="uif-mb-3">
                <label for="microservice-import-collision_strategy" class="uif-label">On name collision</label>
                <select id="microservice-import-collision_strategy" name="collision_strategy" class="uif-input">
                    <option value="abort" selected>Abort import</option>
                    <option value="rename">Auto-rename microservicelet</option>
                </select>
                <div class="rad-field-help">If the microservicelet name exists, choose whether to abort or auto-rename.</div>
            </div>
            <button type="submit" class="uif-btn rad-btn-primary"><span data-uif-icon="download" aria-hidden="true"></span> Import</button>
        </form>
    </div>
</div>
