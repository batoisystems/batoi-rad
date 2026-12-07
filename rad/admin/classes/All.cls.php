<?php
namespace RadAdmin;

class All {
    private $runData = [];

    public function __construct(array $runData) {
        $this->runData = $runData;
    }

    public function view() {
        $priv = new \Core\Sys\PrivilegeService($this->runData['config'] ?? [], $this->runData['entity'] ?? []);
        if (!$priv->can('idm_view')) {
            throw new \Exception('Access denied.', 403);
        }
        $this->runData['route']['h1'] = 'All RAD Admin';
        $this->runData['route']['meta_title'] = 'All RAD Admin';
        $this->runData['route']['breadcrumb'] = [
            'Home' => $this->runData['route']['rad_admin_url'] . '/home/view',
            'All RAD Admin' => '',
        ];
        $sections = [
            'Workspace' => [
                ['Workspaces', 'building', '/space/view'],
                ['Memberships', 'users', '/membership/view'],
                ['Permission Bindings', 'key', '/permissionbindings/view'],
            ],
            'Build & Content' => [
                ['Microservicelets', 'box', '/microservice/view'],
                ['Routes', 'workflow-branch', '/route/viewall'],
                ['Business Classes', 'cpu', '/controller/viewall'],
                ['API Endpoints', 'plug-zap', '/apiendpoint/view'],
                ['Navigation', 'org-chart', '/nav/view'],
                ['Theme Templates', 'theme', '/theme/view'],
                ['Theme Assets', 'square-stack', '/uiassets/view'],
                ['Libraries', 'puzzle', '/vendor/view'],
                ['Content Blocks', 'file-text', '/content/view'],
                ['Dot Phrases', 'more-horizontal', '/dotphrase/view'],
            ],
            'Identity & Access' => [
                ['Users', 'user', '/user/view'],
                ['Roles', 'shield-lock', '/role/view'],
                ['Privilege Matrix', 'grid', '/iam/privilegematrix'],
                ['RAD Admin Privileges', 'shield-check', '/privilege/view'],
            ],
            'Data & Config' => [
                ['Data Models', 'table', '/appdata/view'],
                ['Data Explorer', 'folder-shared', '/dataexplorer/view'],
                ['IP Access Control', 'shield-lock', '/ipaccess/view'],
                ['Config Parameters', 'settings', '/config/view'],
                ['System MFA', 'shield-lock', '/mfa/dashboard'],
                ['SSO Provider', 'link', '/sso/view'],
                ['SSO Server Clients', 'workflow', '/ssoclient/view'],
                ['System Tables', 'storage', '/config/systemtables'],
            ],
            'Observability' => [
                ['Access Log &amp; Analytics', 'chart-column', '/accesslog/view'],
                ['Error Analytics', 'search', '/errorlog/view'],
                ['SQL Analytics', 'database-zap', '/sqllog/view'],
                ['Telemetry', 'broadcast', '/telemetry/view'],
                ['Find code', 'search', '/observability/findcode'],
            ],
            'Engagement' => [
                ['Notifications', 'bell', '/notifications/view'],
                ['Notification Settings', 'sliders', '/notifications/settings'],
                ['Activity Feed', 'history', '/activity/view'],
            ],
            'AI & Automation' => [
                ['AI Wizard', 'spark', '/microservice/aiwizard'],
                ['Batoi Intelligence', 'spark', '/aiassist'],
                ['AI Code Studio', 'terminal', '/codex/view'],
                ['AI Settings', 'settings', '/aiconfig/view'],
            ],
            'Governance' => [
                ['Version Explorer', 'history', '/version'],
                ['Technical Docs', 'rich-text', '/techdocs/view'],
                ['DevSecOps Report', 'shield-check', '/devsecops/view'],
                ['Static Code Analysis', 'search', '/sca/view'],
                ['Changelog', 'document-import', '/governance/changelog'],
                ['Code Insights', 'trend-up', '/governance/insights'],
                ['System Health', 'heart-pulse', '/governance/health'],
                ['Stray Routes', 'warning', '/governance/strayroutes'],
                ['Queue Overview', 'history', '/queue/overview'],
                ['Queue Jobs', 'list-check', '/queue/jobs'],
                ['Queue History', 'activity', '/queue/history'],
                ['Cron Setup', 'terminal', '/queue/cron'],
                ['UI Templates', 'copy', '/uitpl/view'],
                ['RAD Dev Guide', 'book-open', '/devguide/view'],
                ['Test Plans', 'clipboard-check', '/testplan/view'],
                ['Upgrades', 'repeat', '/upgrade/view'],
            ],
        ];

        $role = $priv->role();
        if ($role !== 'system_admin') {
            if (!empty($sections['Data & Config'])) {
                $sections['Data & Config'] = array_values(array_filter($sections['Data & Config'], function ($item) {
                    return $item[2] !== '/ipaccess/view';
                }));
            }
            if (!empty($sections['Identity & Access'])) {
                $sections['Identity & Access'] = array_values(array_filter($sections['Identity & Access'], function ($item) {
                    return $item[2] !== '/privilege/view';
                }));
            }
            if (!empty($sections['AI & Automation'])) {
                $sections['AI & Automation'] = array_values(array_filter($sections['AI & Automation'], function ($item) {
                    return $item[2] !== '/aiconfig/view';
                }));
            }
            if (!empty($sections['Engagement'])) {
                $sections['Engagement'] = array_values(array_filter($sections['Engagement'], function ($item) {
                    return $item[2] !== '/notifications/settings';
                }));
            }
        }

        if (!class_exists('\\RadAdmin\\RadAdminCommunity', false)) {
            $communityClass = ($this->runData['config']['dir']['admin'] ?? dirname(__DIR__)) . '/classes/RadAdminCommunity.cls.php';
            if (is_file($communityClass)) {
                require_once $communityClass;
            }
        }
        $sections = \RadAdmin\RadAdminCommunity::filterNavSections($sections, $this->runData['config'] ?? [], $this->runData['entity'] ?? []);

        $this->runData['data']['sections'] = $sections;
        return $this->runData;
    }
}
