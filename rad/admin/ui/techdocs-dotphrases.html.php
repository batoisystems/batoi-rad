<?php
$radAdminUrl = $this->runData['route']['rad_admin_url'] ?? '';
?>
<div class="uif-card rad-border-0 uif-shadow-sm uif-mb-4">
    <div class="uif-card-body uif-flex uif-flex-col rad-flex-lg-row rad-align-items-lg-center uif-gap-3">
        <div>
            <p class="rad-mb-0 uif-text-muted">Dot phrases are reusable text snippets callable by a short trigger (e.g., <code>.addr</code>) across platform and SaaS scopes.</p>
        </div>
        <div class="rad-ms-lg-auto uif-flex uif-gap-2 uif-flex-wrap">
            <a href="<?php echo $radAdminUrl; ?>/techdocs/view" class="uif-btn uif-btn-outline-neutral uif-btn-sm"><span class="rad-me-1" data-uif-icon="arrow-left" aria-hidden="true"></span>Back to Tech Docs</a>
            <a href="<?php echo $radAdminUrl; ?>/dotphrase/view" class="uif-btn uif-btn-outline-primary uif-btn-sm"><span class="rad-me-1" data-uif-icon="more-horizontal" aria-hidden="true"></span>Manage Dot Phrases</a>
            <a href="<?php echo $radAdminUrl; ?>/devguide/appclasses" class="uif-btn uif-btn-outline-neutral uif-btn-sm"><span class="rad-me-1" data-uif-icon="book-open" aria-hidden="true"></span>Application Classes</a>
        </div>
    </div>
</div>

<div class="uif-card rad-border-0 uif-shadow-sm uif-mb-4">
    <div class="rad-card-header uif-bg-elevated">
        <h3 class="rad-h6 rad-mb-0">What is a dot phrase?</h3>
    </div>
    <div class="uif-card-body">
        <ul class="rad-mb-0">
            <li>A dot phrase is a short trigger (e.g., <code>.addr</code>) that expands to predefined content.</li>
            <li>Scope-aware: <code>platform</code> (non-SaaS) phrases are global; <code>workspace</code> phrases are tied to a workspace and still require a workspace slug on SaaS routes.</li>
            <li>Visibility: private (owner only) or public within the scope; superuser bypasses permissions but still needs a workspace slug on SaaS routes.</li>
            <li>Use cases: canned responses, templated notes, address blocks, onboarding steps.</li>
        </ul>
    </div>
</div>

<div class="uif-card rad-border-0 uif-shadow-sm uif-mb-4">
    <div class="rad-card-header uif-bg-elevated">
        <h3 class="rad-h6 rad-mb-0">Using in custom applications</h3>
    </div>
    <div class="uif-card-body">
        <ol class="uif-mb-3">
            <li>Call the app helper: <code>\Core\App\DotPhrase::resolve($phrase, $entityId, $spaceId, $scope)</code>. Provide <code>$spaceId</code> for SaaS scopes.</li>
            <li>Handle null results (phrase not found or not permitted).</li>
            <li>Optionally log usage: <code>recordUsage($dotphraseId, $entityId, $spaceId, $context)</code>.</li>
        </ol>
        <pre class="uif-bg-surface uif-p-3 uif-text-sm uif-rounded uif-mb-3"><code>// Example (platform scope)
$dp = new \Core\App\DotPhrase($runData['db'], $runData['errorHandler']);
$row = $dp->resolve('.addr', $runData['entity']['id'] ?? null, null, 'platform');
if ($row) {
    echo $row['s_content'];
}</code></pre>
        <pre class="uif-bg-surface uif-p-3 uif-text-sm uif-rounded"><code>// Example (SaaS scope with workspace slug resolved to id)
$spaceId = 48; // look up by UID in s_space
$row = $dp->resolve('.welcome', $runData['entity']['id'] ?? null, $spaceId, 'workspace');</code></pre>
    </div>
</div>

<div class="uif-card rad-border-0 uif-shadow-sm uif-mb-4">
    <div class="rad-card-header uif-bg-elevated">
        <h3 class="rad-h6 rad-mb-0">Managing via RAD Admin</h3>
    </div>
    <div class="uif-card-body">
        <ul class="rad-mb-0">
            <li>Go to <strong>Data &amp; Config → Dot Phrases</strong> to add/edit/archive.</li>
            <li>Set scope = platform for non-SaaS; for SaaS scopes, choose the workspace.</li>
            <li>Use Public = Yes to share within the scope; keep Private to owner-only.</li>
        </ul>
    </div>
</div>

<div class="uif-card rad-border-0 uif-shadow-sm">
    <div class="rad-card-header uif-bg-elevated">
        <h3 class="rad-h6 rad-mb-0">API usage</h3>
    </div>
    <div class="uif-card-body">
        <p class="uif-text-muted uif-text-sm uif-mb-2">Available through system API services (enable the keys on the API account):</p>
        <ul class="rad-mb-0">
            <li><code>app.dotphrase.resolve</code> (phrase, entityId, spaceId, scope)</li>
            <li><code>app.dotphrase.list|get|create|update|archive|record_usage</code></li>
        </ul>
    </div>
</div>
