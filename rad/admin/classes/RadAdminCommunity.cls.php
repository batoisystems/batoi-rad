<?php
namespace RadAdmin;

use Core\Sys\DeveloperToolPolicy;
use Core\Sys\PrivilegeService;

final class RadAdminCommunity
{
    // Capability, GET actions, POST actions. Missing entries require the developer profile.
    private const LITE_ROUTES = [
        'login' => [null, ['view'], []],
        'home' => [null, ['view'], []],
        'all' => [null, ['view'], []],
        'profile' => [null, ['overview', 'changepwd', 'mfa', 'sessions', 'preferences', 'notifications'], ['changepwd', 'mfa', 'sessions', 'preferences', 'notifications']],
        'config' => ['settings', ['view', 'add', 'edit', 'history', 'systemtables', 'mfa'], ['add', 'edit', 'archive', 'activate']],
        'appdata' => ['data_view', ['view', 'browse'], ['browse']],
        'user' => ['idm_view', ['view', 'viewone', 'add', 'edit', 'manageplatformrole', 'manageworkspacerole'], ['save', 'add', 'edit', 'manageplatformrole', 'manageworkspacerole', 'addrole', 'deleterole', 'resetpassword', 'archive', 'deactivate', 'suspend', 'activate']],
        'role' => ['role_manage', ['view', 'viewone', 'add', 'edit', 'getroutes'], ['add', 'edit', 'archive']],
        'iam' => ['idm_view', ['privilegematrix'], []],
        'membership' => ['idm_view', ['view', 'searchentities'], ['view']],
        'permissionbindings' => ['idm_view', ['view'], ['view']],
        'space' => ['idm_view', ['view', 'viewone', 'searchusers', 'add', 'edit', 'adduser', 'setowner', 'ipaccess'], ['add', 'edit', 'adduser', 'setowner', 'removeuser', 'ipaccess', 'archive', 'activate', 'suspend']],
        'mfa' => ['settings', ['dashboard', 'policy', 'channels', 'providers', 'security', 'ux'], ['policy', 'channels', 'providers', 'security', 'ux']],
        'ipaccess' => ['ops_view', ['view'], ['view']],
        'privilege' => ['ops_view', ['view'], ['view']],
        'api' => ['ops_view', ['view', 'viewone', 'add', 'edit'], ['add', 'edit', 'archive']],
        'sso' => ['ops_view', ['view', 'setup', 'manage', 'wizard', 'test', 'testresult', 'issue', 'configassistant', 'add', 'edit'], ['setup', 'manage', 'wizard', 'test', 'issue', 'configassistant', 'add', 'edit']],
        'ssoclient' => ['ops_view', ['view', 'add', 'edit'], ['view', 'add', 'edit']],
        'accesslog' => ['ops_view', ['view', 'exportcsv'], []],
        'errorlog' => ['ops_view', ['view', 'exportcsv'], []],
        'activity' => ['ops_view', ['view'], []],
        'governance' => ['ops_view', ['health', 'changelog'], []],
        'queue' => ['ops_view', ['view', 'overview', 'history', 'cron', 'jobs', 'viewone'], []],
        'upgrade' => ['ops_view', ['view'], []],
        'techdocs' => [null, ['view'], []],
        'notifications' => [null, ['view', 'settings'], ['settings', 'markread', 'archive']],
    ];

    private const AI_MODULES = ['aiconfig', 'aiassist', 'codex', 'codeassistapi'];
    private const AI_ACTIONS = ['aiassist', 'aiwizard', 'helpgenerate', 'agentcontext', 'agentplan', 'agentpatch', 'agentapply'];
    private const DEVELOPER_MODULES = [
        'apiendpoint', 'content', 'controller', 'dataexplorer', 'devguide', 'devsecops',
        'dotphrase', 'errorpage', 'filemanager', 'microservice', 'nav', 'observability',
        'route', 'sca', 'sqllog', 'telemetry', 'tenant', 'testplan', 'testrun', 'theme',
        'uiassets', 'uitpl', 'vendor', 'version', 'wf', 'wfaction', 'wfstate', 'xmlreader',
    ];

    public static function accessStatus(string $module, string $action, string $method, array $config, array $entity): int
    {
        $module = strtolower($module);
        $action = strtolower(str_replace(['-', '_'], '', $action));
        if (in_array($module, self::AI_MODULES, true) || in_array($action, self::AI_ACTIONS, true)
            || ($module === 'errorlog' && $action === 'analyze')) {
            return 404;
        }

        $route = self::LITE_ROUTES[$module] ?? [null, [], []];
        [$capability, $reads, $writes] = $route;
        if (in_array($action, $reads, true) || in_array($action, $writes, true)) {
            if ($capability !== null && !(new PrivilegeService($config, $entity))->can($capability)) {
                return 403;
            }
            $allowed = match ($method) {
                'GET', 'HEAD' => $reads,
                'POST' => $writes,
                default => [],
            };
            return in_array($action, $allowed, true) ? 200 : 405;
        }

        if (!DeveloperToolPolicy::isDeveloperProfile() || $module === 'login'
            || (!isset(self::LITE_ROUTES[$module]) && !in_array($module, self::DEVELOPER_MODULES, true))) {
            return 404;
        }
        $privileges = new PrivilegeService($config, $entity);
        return $privileges->can('source_read') && $privileges->can('code_edit') ? 200 : 403;
    }

    public static function pathAllowed(string $path, array $config, array $entity): bool
    {
        [$module, $action] = array_pad(explode('/', trim($path, '/'), 3), 2, 'view');
        return self::accessStatus($module, $action, 'GET', $config, $entity) === 200;
    }

    public static function filterNavSections(array $sections, array $config, array $entity): array
    {
        foreach ($sections as $section => $items) {
            $sections[$section] = array_values(array_filter($items, static function (array $item) use ($config, $entity): bool {
                return self::pathAllowed((string)($item['path'] ?? $item[2] ?? ''), $config, $entity);
            }));
            if ($sections[$section] === []) {
                unset($sections[$section]);
            }
        }
        return $sections;
    }
}
