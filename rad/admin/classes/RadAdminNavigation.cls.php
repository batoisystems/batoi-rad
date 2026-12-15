<?php
namespace RadAdmin;

use Core\Sys\PrivilegeService;

final class RadAdminNavigation
{
    private const SIDEBAR = [
        'Dashboard' => [
            ['Home', 'home', '/home/view', 'See recent activity and items needing attention.'],
            ['All RAD Admin', 'grid', '/all/view', 'Find an Admin page by name or task.'],
        ],
        'Build & Code' => [
            ['Microservicelets', 'box', '/microservice', 'Manage microservicelets and their source files.'],
            ['Routes', 'workflow-branch', '/route/viewall', 'Manage application routes and open their code editors.'],
            ['Business Classes', 'cpu', '/controller/viewall', 'Browse and edit application controllers.'],
            ['Data Models', 'table', '/appdata/view', 'Manage application schema models.'],
            ['Application database', 'database', '/appdata/tables', 'Browse application tables and records.'],
            ['Content Blocks', 'file-text', '/content', 'Manage reusable page content.'],
            ['API Endpoints', 'plug-zap', '/apiendpoint', 'Manage application API routes.'],
            ['Navigation', 'org-chart', '/nav', 'Manage application menus and links.'],
            ['Data Explorer', 'folder-shared', '/dataexplorer', 'Browse protected workspace uploads.'],
            ['Theme Templates', 'theme', '/theme', 'Browse theme layout files and open their editors.'],
            ['Theme Assets', 'square-stack', '/uiassets', 'Manage theme styles, scripts, and images.'],
            ['UI Templates', 'copy', '/uitpl/view', 'Manage reusable interface templates.'],
            ['Libraries', 'puzzle', '/vendor', 'View libraries installed for the application.'],
        ],
        'Workspace & SaaS' => [
            ['Workspaces', 'building', '/space', 'Manage workspaces and their owners.'],
            ['Memberships', 'users', '/membership', 'Manage users and roles within workspaces.'],
            ['Permission Bindings', 'key', '/permissionbindings/view', 'Review access to routes and other resources.'],
        ],
        'IAM & Security' => [
            ['Users', 'user', '/user', 'Manage user accounts and role assignments.'],
            ['Roles', 'shield-lock', '/role', 'Manage platform and workspace roles.'],
            ['Privilege Matrix', 'grid', '/iam/privilegematrix', 'Inspect capabilities by role.'],
            ['System MFA', 'shield-lock', '/mfa/dashboard', 'Manage platform multifactor authentication.'],
            ['SSO Provider', 'link', '/sso/view', 'Configure the single sign-on provider.'],
            ['SSO Server Clients', 'workflow', '/ssoclient/view', 'Manage applications registered with the SSO provider.'],
        ],
        'Observability' => [
            ['Telemetry', 'broadcast', '/telemetry/view', 'Review runtime measurements.'],
            ['Access Log', 'chart-column', '/accesslog', 'Review recorded web and API requests.'],
            ['Errors Analytics', 'search', '/errorlog', 'Review application errors and their frequency.'],
            ['SQL Analytics', 'database-zap', '/sqllog', 'Review database query logs.'],
            ['Notifications', 'bell', '/notifications/view', 'Read, filter, and archive notifications.'],
            ['Activity Feed', 'history', '/activity/view', 'Review recorded application and workspace activity.'],
            ['Forgot Password Log', 'unlock', '/governance/forgotpasswordlog', 'Review password reset activity.'],
            ['Find code', 'search', '/observability/findcode', 'Search application source files.'],
        ],
        'Governance' => [
            ['System Health', 'heart-pulse', '/governance/health', 'Check the application runtime and dependencies.'],
            ['Stray Routes', 'warning', '/governance/strayroutes', 'Review routes without a microservicelet.'],
            ['Version Explorer', 'history', '/version', 'Browse saved versions of application files.'],
            ['DevSecOps Report', 'shield-check', '/devsecops', 'Review development and security checks.'],
            ['Static Code Analysis', 'search', '/sca', 'Inspect source analysis findings.'],
            ['Changelog', 'document-import', '/governance/changelog', 'Review recorded application changes.'],
            ['Code Insights', 'trend-up', '/governance/insights', 'Inspect source and application statistics.'],
        ],
        'Deployment & Upgrades' => [
            ['Test Plans', 'clipboard-check', '/testplan/view', 'Manage test plans and review runs.'],
            ['Upgrades', 'repeat', '/upgrade', 'Review database migration status.'],
            ['Queue', 'history', '/queue/overview', 'Monitor scheduled jobs and recent runs.'],
        ],
        'Docs & Guides' => [
            ['Technical Docs', 'rich-text', '/techdocs', 'Browse technical documentation for this installation.'],
            ['RAD Dev Guide', 'book-open', '/devguide/view', 'Find guidance for building RAD applications.'],
        ],
        'Settings' => [
            ['IP Access Control', 'shield-lock', '/ipaccess/view', 'Manage network access rules.'],
            ['Config Parameters', 'settings', '/config', 'Manage application and platform settings.'],
            ['Notification Settings', 'sliders', '/notifications/settings', 'Configure notification delivery.'],
            ['Dot Phrases', 'more-horizontal', '/dotphrase', 'Manage reusable text shortcuts.'],
            ['RAD Admin Privileges', 'shield-check', '/privilege/view', 'Review RAD Admin privilege assignments.'],
        ],
    ];

    private const DIRECTORY_EXTRAS = [
        'Build & Code' => [
            ['Workflow Inventory', 'workflow', '/wf/inventory', 'Review workflow states and actions.'],
        ],
        'IAM & Security' => [
            ['API Keys', 'key', '/api/view', 'Manage credentials used to access the system API.'],
        ],
        'Deployment & Upgrades' => [
            ['Queue Jobs', 'list-check', '/queue/jobs', 'Review configured jobs and their schedules.'],
            ['Queue History', 'activity', '/queue/history', 'Review past runs, outcomes, and analytics.'],
            ['Cron Setup', 'terminal', '/queue/cron', 'Review scheduler configuration and cron commands.'],
        ],
        'Settings' => [
            ['System Tables', 'storage', '/config/systemtables', 'Inspect the framework table inventory.'],
        ],
        'Account' => [
            ['My Account', 'user-round', '/profile/overview', 'View your account information.'],
            ['Sessions', 'history', '/profile/sessions', 'Review your active sessions.'],
            ['Preferences', 'sliders', '/profile/preferences', 'Manage your personal display settings.'],
            ['Notification Preferences', 'bell', '/profile/notifications', 'Choose which notifications you receive.'],
            ['Change Password', 'key', '/profile/changepwd', 'Change your account password.'],
            ['MFA Settings', 'shield-lock', '/profile/mfa', 'Manage your second sign-in factor.'],
        ],
    ];

    private const ADMIN_ONLY = ['/ipaccess/view', '/privilege/view', '/notifications/settings', '/config/systemtables'];

    private const ALIASES = [
        '/controller/viewall' => 'classes php monaco logic',
        '/route/viewall' => 'routing URLs paths php monaco',
        '/theme' => 'templates layout monaco',
        '/uiassets' => 'CSS JavaScript editor monaco',
        '/appdata/tables' => 'database DB browse rows record list',
        '/appdata/view' => 'schema database design fields',
        '/api/view' => 'token credentials authentication rotation',
        '/config' => 'configuration parameters system application',
        '/mfa/dashboard' => '2FA TOTP authenticator',
        '/profile/mfa' => '2FA TOTP authenticator',
        '/queue/cron' => 'scheduler background tasks workers',
        '/queue/history' => 'failure failed runs',
    ];

    public static function sections(array $config, array $entity): array
    {
        $privileges = new PrivilegeService($config, $entity);
        $isSystemAdmin = $privileges->role() === 'system_admin';
        $groups = array_keys(self::SIDEBAR + self::DIRECTORY_EXTRAS);
        $sections = [];
        foreach ($groups as $group) {
            $sidebarLinks = self::SIDEBAR[$group] ?? [];
            $directoryLinks = self::DIRECTORY_EXTRAS[$group] ?? [];
            foreach (array_merge($sidebarLinks, $directoryLinks) as $index => [$label, $icon, $path, $description]) {
                if ((!$isSystemAdmin && in_array($path, self::ADMIN_ONLY, true))
                    || ($path === '/api/view' && !$privileges->can('api_manage'))
                    || ($path === '/wf/inventory' && !$privileges->can('settings'))
                    || ($path === '/appdata/view' && !$privileges->canAccessCodeTools())) {
                    continue;
                }
                $sections[$group][] = [
                    'label' => $label,
                    'icon' => $icon,
                    'path' => $path,
                    'description' => $description,
                    'sidebar' => $index < count($sidebarLinks),
                    'search' => implode(' ', [$label, $description, $path, $group, self::ALIASES[$path] ?? '']),
                ];
            }
        }
        return RadAdminCommunity::filterNavSections($sections, $config, $entity);
    }

    public static function sidebarSections(array $sections): array
    {
        return array_filter(array_map(
            static fn (array $items): array => array_values(array_filter($items, static fn (array $item): bool => $item['sidebar'])),
            $sections
        ));
    }
}
