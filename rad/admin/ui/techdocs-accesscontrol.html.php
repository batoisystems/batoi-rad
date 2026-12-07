<?php
$radAdminUrl = $this->runData['route']['rad_admin_url'] ?? '';
?>
<div class="uif-card rad-border-0 uif-shadow-sm uif-mb-4">
    <div class="uif-card-body uif-flex uif-flex-col rad-flex-lg-row rad-align-items-lg-center uif-gap-3">
        <div>
            <p class="uif-text-muted rad-mb-0">Reference for how access control is enforced across users, APIs, workspaces, microservicelets, routes, and navigation.</p>
        </div>
        <div class="rad-ms-lg-auto uif-flex uif-gap-2 uif-flex-wrap">
            <a href="<?php echo $radAdminUrl; ?>/techdocs/view" class="uif-btn uif-btn-outline-neutral uif-btn-sm"><span class="rad-me-1" data-uif-icon="arrow-left" aria-hidden="true"></span>Back to Tech Docs</a>
            <a href="<?php echo $radAdminUrl; ?>/devguide/appclasses" class="uif-btn uif-btn-outline-neutral uif-btn-sm"><span class="rad-me-1" data-uif-icon="book-open" aria-hidden="true"></span>Application Classes</a>
            <a href="<?php echo $radAdminUrl; ?>/techdocs/aclreport" class="uif-btn uif-btn-outline-primary uif-btn-sm"><span class="rad-me-1" data-uif-icon="clipboard-check" aria-hidden="true"></span>Access Control Report</a>
        </div>
    </div>
</div>

<div class="uif-card rad-border-0 uif-shadow-sm uif-mb-4">
    <div class="rad-card-header uif-bg-elevated">
        <h3 class="rad-h6 rad-mb-0">Quick Reference</h3>
    </div>
    <div class="uif-card-body">
        <div class="uif-table-scroll uif-mb-4">
            <table class="uif-table rad-table-sm rad-table-bordered rad-align-middle">
                <thead class="rad-table-head">
                    <tr>
                        <th style="width:20%">Category</th>
                        <th>Definition / Notes</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <th scope="row">Role scope</th>
                        <td>
                            <div class="uif-form-grid-12 rad-grid">
                                <div class="rad-col-md-6">
                                    <strong>Non-SaaS roles</strong> (scope = <code>platform</code>): primary roles for users; used for non-SaaS access. One required per user.<br>
                                    <strong>SaaS roles</strong> (scope = <code>workspace</code>): assigned via workspace memberships.
                                </div>
                                <div class="rad-col-md-6">
                                    <strong>Portal role</strong>: deprecated; use <code>s_nonsaas_role_id</code> on <code>s_entity</code>.
                                </div>
                            </div>
                        </td>
                    </tr>
                    <tr>
                        <th scope="row">Microservicelet scope</th>
                        <td>
                            <div class="uif-form-grid-12 rad-grid">
                                <div class="rad-col-md-6">
                                    <strong>platform</strong>: non-SaaS; no workspace slug required.<br>
                                    <strong>workspace</strong>: SaaS; the workspace slug segment is mandatory in routes (regardless of user, including superuser).
                                </div>
                                <div class="rad-col-md-6">
                                    <strong>global</strong>: treated as public (maps to access_scope = public). All other scopes imply private + binding checks.
                                </div>
                            </div>
                        </td>
                    </tr>
                    <tr>
                        <th scope="row">Principal types</th>
                        <td>
                            <div class="uif-form-grid-12 rad-grid">
                                <div class="rad-col-md-6">
                                    <strong>User</strong> (<code>s_entity</code>, <code>s_type='U'</code>): has primary role_id + memberships.<br>
                                    <strong>API Key</strong> (<code>s_type='A'</code>): auth info stores IP limits and allowed types/services (no role_type).
                                </div>
                                <div class="rad-col-md-6">
                                    <strong>Roles</strong>: primary role on user plus workspace memberships for SaaS scope.
                                </div>
                            </div>
                        </td>
                    </tr>
                    <tr>
                        <th scope="row">Memberships</th>
                        <td>
                            <strong>s_space_membership</strong>: links a principal (user/team) to a workspace.<br>
                            <strong>s_space_membership</strong> (role fields): assigns a role/scope to the membership (one SaaS role per workspace).
                        </td>
                    </tr>
                    <tr>
                        <th scope="row">Bindings (authoritative)</th>
                        <td>
                            <strong>s_permission_binding</strong>: <code>s_object_type</code> = <code>ms</code> or <code>route</code>; access level is stored as <code>use</code> (legacy view/use/admin collapsed).<br>
                            Bindings are authoritative; legacy CSV access fields have been removed.
                        </td>
                    </tr>
                    <tr>
                        <th scope="row">Superuser</th>
                        <td><strong>entity_id = 1</strong>: bypasses permission checks but still requires a workspace slug on SaaS routes.</td>
                    </tr>
                    <tr>
                        <th scope="row">SaaS routing</th>
                        <td>Workspace scope routes require the space slug before the DYN microservicelet (/{workspace_prefix}/{space_slug}/{ms_name}/{route_name}/...). Missing identifiers render a workspace-required error (superuser included).</td>
                    </tr>
                </tbody>
            </table>
        </div>

        <h5 class="rad-fw-semibold">Request-time enforcement</h5>
        <ul class="uif-mb-4">
            <li><strong>GenericController</strong>: Uses <code>PermissionService::canAccess</code> against <code>s_permission_binding</code>; legacy CSV is ignored.</li>
            <li><strong>Space binding (SaaS)</strong>: Requires the space slug before the DYN microservicelet segment. Membership roles resolve via <code>PermissionService</code>; superuser still needs the identifier but bypasses membership.</li>
            <li><strong>Nav</strong>: Access evaluated via bindings (nav object type) when present.</li>
        </ul>

        <h5 class="rad-fw-semibold">Data flow & storage</h5>
        <ul class="uif-mb-4">
            <li><strong>User primary role</strong>: Stored as <code>s_nonsaas_role_id</code> in <code>s_entity</code>; workspace roles live in membership tables (user-level <code>role_type</code> is deprecated).</li>
            <li><strong>API keys</strong>: Stored in <code>s_entity</code> (<code>s_type='A'</code>); auth info carries IP limits and allowed types/services.</li>
            <li><strong>Bindings</strong>: Keep bindings on all private ms/routes/nav items; CSV fields may remain in data but are ignored at runtime.</li>
        </ul>

        <h5 class="rad-fw-semibold">How to grant access (RAD Admin)</h5>
        <ol class="uif-mb-4">
            <li>Create roles with correct <code>s_scope</code> (platform = non-SaaS; workspace = SaaS) and default route if needed.</li>
            <li>Assign users a primary non-SaaS role; for SaaS access, add memberships with SaaS roles (one per workspace).</li>
            <li>Add permission bindings on microservicelets (<code>ms</code>) and routes (<code>route</code>) with the desired roles and access level (use/admin). For navigation gating, add bindings on <code>nav</code> objects.</li>
            <li>For SaaS routes, ensure URLs carry the workspace slug segment; a missing slug renders a workspace-required error.</li>
        </ol>

        <h5 class="rad-fw-semibold">Troubleshooting tips</h5>
        <ul class="rad-mb-0">
            <li>If access is denied, inspect <code>s_permission_binding</code> (authoritative).</li>
            <li>Ensure memberships exist for the space and include the intended SaaS role; superuser is only <code>entity_id=1</code>.</li>
            <li>Verify <code>s_role.s_scope</code> is set; latest upgrade normalizes invalid values to platform.</li>
            <li>For SaaS routes, confirm the workspace slug segment is present.</li>
        </ul>
    </div>
</div>

<div class="uif-card rad-border-0 uif-shadow-sm">
    <div class="rad-card-header uif-bg-elevated">
        <h3 class="rad-h6 rad-mb-0">RBAC Matrix</h3>
    </div>
    <div class="uif-card-body">
        <p class="uif-text-muted uif-text-sm">Scopes vs. objects. Superuser (entity_id=1) bypasses checks but still needs a workspace slug on SaaS routes.</p>
        <div class="uif-table-scroll">
            <table class="uif-table rad-table-sm rad-table-bordered rad-align-middle">
                <thead class="rad-table-head">
                    <tr>
                        <th>Scope</th>
                        <th>Microservicelet (ms)</th>
                        <th>Route</th>
                        <th>Navigation</th>
                        <th>Workspace</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <th class="rad-text-nowrap">Platform (Non-SaaS)</th>
                        <td>Private ms requires bindings with platform roles; public ms open.</td>
                        <td>Private routes require bindings with platform roles; default route redirects if no path.</td>
                        <td>Bindings on nav items enforce platform roles.</td>
                        <td>N/A (workspace is SaaS).</td>
                    </tr>
                    <tr>
                        <th class="rad-text-nowrap">Workspace / App / Member Org (SaaS)</th>
                        <td>SaaS ms requires a workspace slug and bindings; roles must be SaaS-scoped.</td>
                        <td>SaaS routes require a workspace slug; bindings are evaluated with the workspace role.</td>
                        <td>Nav bindings can include SaaS roles; space context may apply in app UX.</td>
                        <td>Workspace memberships hold SaaS roles (one per workspace).</td>
                    </tr>
                    <tr>
                        <th class="rad-text-nowrap">Superuser (entity_id=1)</th>
                        <td colspan="4">Bypasses permission checks but must include a workspace slug on SaaS routes.</td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</div>
