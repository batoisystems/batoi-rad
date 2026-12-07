<?php
// print '<pre>';print_r($this->runData['data']);print '</pre>';die('In Page Part');
$codeEditorDir = $this->runData['config']['dir']['admin'].'/assets/monaco';
$codeEditorLibUrl = $this->runData['config']['sys']['base_url'].'/rad-assets/monaco';
$postThroughAjaxUrl = $this->runData['config']['sys']['base_url'].'/rad-admin/theme/savetpl/'.$this->runData['data']['theme'].'/'.$this->runData['data']['templateFileName'];
$aiAssistanceUrl = $this->runData['config']['sys']['base_url'].'/rad-admin/theme/aiassist/'.$this->runData['data']['theme'].'/'.$this->runData['data']['templateFileName'];
// print $postThroughAjaxUrl.'<br>'.$aiAssistanceUrl.'<br>';
$tplName = $this->runData['data']['templateFileName'].'.tpl.php';
$tplPath = $this->runData['config']['dir']['theme'] . '/' . $this->runData['data']['templateFileName'] . '.tpl.php';
?>

<?php if (!empty($this->runData['config']['sys']['ai_code_assist_enabled'])) { ?>
<div class="uif-alert rad-alert-light uif-border uif-flex uif-justify-between uif-items-center uif-flex-wrap uif-gap-2 uif-mb-3">
    <div class="uif-flex uif-items-center uif-gap-2">
        <span class="uif-text-primary"><span data-uif-icon="spark" aria-hidden="true"></span></span>
        <div>
            <strong>AI Assist</strong>
            <div class="uif-text-sm uif-text-muted">Place the cursor inside the editor and press <kbd>Shift</kbd> + <kbd>Space</kbd> for inline help.</div>
        </div>
    </div>
    <div class="uif-flex uif-items-center uif-gap-2">
        <button type="button" class="uif-btn uif-btn-outline-primary uif-btn-sm" id="theme-ai-btn">
            <span class="rad-me-1" data-uif-icon="spark" aria-hidden="true"></span>Ask AI
        </button>
        <small class="uif-text-muted" id="theme-ai-status">Ready.</small>
    </div>
</div>

<?php } ?>
<div class="uif-form-grid-12 rad-grid">
    <div class="rad-col-md-12">
        <!-- Load Tab Content -->
        <div class="uif-card">
            <div class="rad-card-header uif-flex uif-flex-wrap uif-justify-between uif-items-center uif-gap-2">
                <div><strong><span data-uif-icon='file-text' aria-hidden="true"></span> <?php echo $tplName; ?></strong></div>
                <div class="uif-flex uif-flex-wrap uif-items-center uif-gap-3">
                    <small class="uif-text-muted" id="theme-save-status">All changes saved.</small>
                    <button type="button" class="uif-btn uif-btn-sm uif-btn-warning" id="theme-version-btn">
                        <span data-uif-icon="save" aria-hidden="true"></span> Save & Version
                    </button>
                    <div id="toolbar" class="rad-btn-group rad-btn-group-sm" role="group" aria-label="Tooltip">
                        <button class="uif-btn uif-btn-outline-neutral" onclick="performUndo()" title="Undo"><span data-uif-icon="rotate-counter-clockwise" aria-hidden="true"></span></button>
                        <button class="uif-btn uif-btn-outline-neutral" onclick="performRedo()" title="Redo"><span data-uif-icon="refresh" aria-hidden="true"></span></button>
                        <button class="uif-btn uif-btn-outline-neutral" onclick="toggleComment()" title="Toggle Comment"><span data-uif-icon="minus" aria-hidden="true"></span></button>
                        <button class="uif-btn uif-btn-outline-neutral" onclick="formatCode()" title="Format Code"><span data-uif-icon="code-block" aria-hidden="true"></span></button>
                        <button class="uif-btn uif-btn-outline-neutral" onclick="goToLine()" title="Go to Line"><span data-uif-icon="upload" aria-hidden="true"></span></button>
                        <button class="uif-btn uif-btn-outline-neutral" onclick="toggleLineWrap()" title="Toggle Line Wrap"><span data-uif-icon="textarea" aria-hidden="true"></span></button>
                        <button class="uif-btn uif-btn-outline-neutral" onclick="findAndReplace();" title="Find and Replace" data-rad-open data-rad-target="#findReplaceModal"><span data-uif-icon="search" aria-hidden="true"></span><span data-uif-icon="rotate-counter-clockwise" aria-hidden="true"></span></button>
                    </div>
                </div>
            </div>
            <div class="uif-card-body rad-px-0 rad-py-0">
                <div id="code_tpl" style="height: 600px; width: 100%;"></div>
            </div>
        </div>
    </div>
</div>



<dialog class="rad-dialog compact-modal fade" id="findReplaceModal" style="z-index: 10000;" aria-labelledby="findReplaceModalTitle">
  <div class="rad-dialog-panel compact-dialog">
    <div class="rad-dialog-content compact-content">
      <div class="rad-dialog-header compact-header">
        <h5 class="rad-dialog-title compact-title" id="findReplaceModalTitle">Find and Replace</h5>
        <button type="button" class="rad-close compact-close" data-rad-close aria-label="Close"><span data-uif-icon="close" aria-hidden="true"></span></button>
      </div>
      <div class="uif-modal-body compact-body">
        <form id="findReplaceForm">
          <div class="uif-mb-2 compact-group">
            <label for="findTerm" class="uif-label compact-label">Find</label>
            <input type="text" class="uif-input compact-control" id="findTerm">
          </div>
          <div class="uif-mb-2 compact-group">
            <label for="replaceTerm" class="uif-label compact-label">Replace</label>
            <input type="text" class="uif-input compact-control" id="replaceTerm">
          </div>
        </form>
      </div>
      <div class="rad-dialog-footer compact-footer">
        <button type="button" class="uif-btn uif-btn-sm uif-btn-secondary compact-btn" data-rad-close>Close</button>
        <button type="button" class="uif-btn uif-btn-sm rad-btn-primary compact-btn" onclick="findAndReplace()">Find and Replace</button>
      </div>
    </div>
  </div>
</dialog>
