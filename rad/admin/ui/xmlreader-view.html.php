<div class="rad-container rad-my-5">
  <div class="uif-form-grid-12 rad-grid">
    <div class="uif-col-6">
      <h2 class="uif-mb-4"><span data-uif-icon="file-xml" aria-hidden="true"></span> XML Input</h2>
      <form id="xmlForm" enctype="multipart/form-data" method="post" action="<?php echo htmlspecialchars($this->runData['route']['rad_admin_url'] . '/xmlreader/process', ENT_QUOTES, 'UTF-8'); ?>">
        <div class="uif-mb-3">
          <label for="xmlFile" class="uif-label"><span data-uif-icon="upload" aria-hidden="true"></span> Upload XML File</label>
          <input type="file" class="uif-input" id="xmlFile" name="xmlFile">
        </div>
        <div class="uif-mb-3">
          <label for="xmlText" class="uif-label"><span data-uif-icon="file-text" aria-hidden="true"></span> Or paste XML here</label>
          <textarea class="uif-input" id="xmlText" name="xmlText" rows="5"></textarea>
        </div>
        <div class="uif-mb-3">
          <label for="xmlUrl" class="uif-label"><span data-uif-icon="globe" aria-hidden="true"></span> Or enter XML URL</label>
          <input type="url" class="uif-input" id="xmlUrl" name="xmlUrl" placeholder="http://example.com/file.xml">
        </div>
        <button type="submit" class="uif-btn rad-btn-primary"><span data-uif-icon="check-circle" aria-hidden="true"></span> Submit</button>
      </form>
    </div>
    <div class="uif-col-6">
      <h2 class="uif-mb-4"><span data-uif-icon="file-check" aria-hidden="true"></span> Formatted XML</h2>
      <div id="loading" hidden>
        <div class="uif-spinner" role="status">
          <span class="uif-sr-only">Loading...</span>
        </div>
      </div>
      <div id="formattedXml" aria-live="polite"></div>
    </div>
  </div>
</div>
