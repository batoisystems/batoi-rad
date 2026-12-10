<?php
$radAdminAssetsClass = __DIR__ . '/classes/RadAdminAssets.cls.php';
if (!class_exists('\\RadAdmin\\RadAdminAssets', false) && is_file($radAdminAssetsClass)) {
    require_once $radAdminAssetsClass;
}
$radAdminCommunityClass = __DIR__ . '/classes/RadAdminCommunity.cls.php';
if (!class_exists('\\RadAdmin\\RadAdminCommunity', false) && is_file($radAdminCommunityClass)) {
    require_once $radAdminCommunityClass;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="<?php print $this->runData['route']['meta_description'];?>">
    <meta name="author" content="Batoi">
<?php
$requestObj = $this->runData['request'] ?? null;
$sessionToken = (session_status() === PHP_SESSION_ACTIVE && isset($_SESSION['csrf_token']))
    ? $_SESSION['csrf_token']
    : '';
$csrfToken = $requestObj ? ($requestObj->csrf_token ?? $sessionToken) : $sessionToken;
if ($csrfToken !== '') {
    $escapedToken = htmlspecialchars($csrfToken, ENT_QUOTES, 'UTF-8');
    echo '<meta name="rad-csrf" content="' . $escapedToken . '">';
    echo '<script>window.__RAD_CSRF = ' . json_encode($csrfToken) . ";</script>\n";
}
$radAdminUrl = $this->runData['route']['rad_admin_url'] ?? '';
if ($radAdminUrl === '' && !empty($this->runData['config']['sys']['base_url'])) {
    $radAdminUrl = rtrim($this->runData['config']['sys']['base_url'], '/') . '/rad-admin';
}
$radAdminUrl = rtrim($radAdminUrl, '/');
$this->runData['route']['rad_admin_url'] = $radAdminUrl;
if ($radAdminUrl !== '') {
    echo '<script>window.__RAD_ADMIN_URL = ' . json_encode($radAdminUrl) . ";</script>\n";
}
?>
    <?php
    $pageTitle = trim($this->runData['route']['meta_title'] ?? '');
    $pageHeading = trim($this->runData['route']['h1'] ?? '');
    if ($pageHeading === '') {
        $crumbs = $this->runData['route']['breadcrumb'] ?? [];
        if (!empty($crumbs)) {
            $crumbLabels = array_keys($crumbs);
            $pageHeading = (string)end($crumbLabels);
        }
        if ($pageHeading === '') {
            $section = $this->runData['route']['pathparts'][1] ?? '';
            if ($section !== '') {
                $pageHeading = ucwords(str_replace(['-', '_'], ' ', $section));
            }
        }
        if ($pageHeading === '') {
            $pageHeading = 'RAD Admin';
        }
        $this->runData['route']['h1'] = $pageHeading;
    }
    $hasErrorStatus = isset($this->runData['route']['error_status']) && $this->runData['route']['error_status'] === 'error';
    if ($pageTitle === '' || (!$hasErrorStatus && stripos($pageTitle, 'error ') === 0)) {
        $pageTitle = 'RAD Admin' . ($pageHeading !== '' ? ' | ' . $pageHeading : '');
    }
    ?>
    <title><?php print htmlspecialchars($pageTitle, ENT_QUOTES, 'UTF-8'); ?></title>
    <link rel="canonical" href="<?php print $this->runData['route']['url'];?>">
    <link rel="shortcut icon" type="image/x-icon" href="https://www.batoi.com/assets/img/favicon-16x16.png" />
    <?php
    $radAssetsUrl = $this->runData['route']['rad_assets_url'] ?? '';
    if ($radAssetsUrl === '' || $radAssetsUrl === '/') {
        $baseUrl = rtrim($this->runData['config']['sys']['base_url'] ?? '', '/');
        if ($baseUrl === '') {
            $scheme = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https' : 'http';
            $host = $_SERVER['HTTP_HOST'] ?? ($_SERVER['SERVER_NAME'] ?? 'localhost');
            $baseUrl = $scheme . '://' . $host;
        }
        $radAssetsUrl = $baseUrl . '/rad-admin/assets';
        $this->runData['route']['rad_assets_url'] = $radAssetsUrl;
    }
    echo \RadAdmin\RadAdminAssets::renderUifHead($this->runData);

    $cssFile = $this->runData['config']['dir']['admin'].'/ui/'.$this->runData['route']['pathparts'][1].'-'.$this->runData['route']['pathparts'][2].'.css.php';
    if (!$hasErrorStatus && file_exists($cssFile)) {
        include($cssFile);
    }
    ?>
    <style>
        .rad-layout{display:grid;grid-template-columns:240px minmax(0,1fr);gap:1rem;margin:0;width:100%;min-height:calc(100vh - 180px);align-items:start;}
        .rad-sidebar{width:240px;background:#f8f9fa;border-right:1px solid #dee2e6;padding:1.5rem 1rem;transition:width .2s ease,padding .2s ease;position:relative;z-index:800;pointer-events:auto;}
        .rad-sidebar h6{font-size:.75rem;text-transform:uppercase;letter-spacing:.04em;margin-top:1.25rem;color:#6c757d;}
        .rad-sidebar .rad-nav-link{color:#495057;border-radius:.375rem;font-size:.9rem;}
        .rad-sidebar .rad-nav-link.active{background:#0d6efd;color:#fff;}
        .rad-sidebar nav{max-height:calc(100vh - 180px);overflow-y:auto;padding-right:.25rem;}
        .rad-sidebar h6.active-section{color:#0d6efd;}
        .rad-layout main{min-width:0;position:relative;z-index:0;}
        body.sidebar-collapsed .rad-layout{grid-template-columns:0 minmax(0,1fr);}
        body.sidebar-collapsed .rad-sidebar{width:0;padding:0;border:none;overflow:hidden;}
        .top-icon{display:inline-flex;align-items:center;justify-content:center;width:44px;height:44px;border:1px solid #d8dfe7;border-radius:50%;color:#343a40;background:#fff;text-decoration:none;font-size:1.1rem;transition:all .15s ease;}
        .top-icon:hover,.top-icon:focus{background:#0d6efd;color:#fff;border-color:#0d6efd;}
        .top-brand{display:flex;align-items:center;gap:.5rem;border:1px solid #d8dfe7;border-radius:999px;padding:.2rem 1rem;background:#fff;}
        .top-brand img{height:28px;}
        .top-brand span{font-weight:600;color:#1f3c73;font-size=.9rem;}
        .top-avatar{display:inline-flex;align-items:center;justify-content:center;width:44px;height:44px;border:2px solid #00a3b7;border-radius:50%;font-weight:600;color:#2f2f2f;background:#fff;}
        .batoi-intel-dropdown{width:min(360px,calc(100vw - 2rem));padding:1rem;border:1px solid #e9ecef;border-radius:.85rem;}
        .batoi-intel-dropdown textarea{resize:vertical;min-height:92px;}
        .batoi-intel-dropdown .rad-field-help{font-size:.75rem;}
        .batoi-intel-dropdown .uif-btn{white-space:nowrap;}
        .rad-sidebar{z-index:800;}
        @media (max-width:991px){
            .rad-layout{display:block;}
            .rad-sidebar{display:none;}
        }
    </style>
</head>
<body>
<script>
    (function() {
        const storageKey = 'rad_admin.sidebar_collapsed';
        try {
            if (window.localStorage && window.localStorage.getItem(storageKey) === '1') {
                document.body.classList.add('sidebar-collapsed');
            }
        } catch (e) {
            // Ignore storage errors; sidebar still works without persistence.
        }
    })();
</script>
<?php
$navSections = [
    'Dashboard' => [
        ['label' => 'Home', 'icon' => 'home', 'path' => '/home/view'],
        ['label' => 'All RAD Admin', 'icon' => 'grid', 'path' => '/all/view'],
    ],
    'Build & Code' => [
        ['label' => 'Microservicelets', 'icon' => 'box', 'path' => '/microservice'],
        ['label' => 'Routes', 'icon' => 'workflow-branch', 'path' => '/route/viewall'],
        ['label' => 'Business Classes', 'icon' => 'cpu', 'path' => '/controller/viewall'],
        ['label' => 'Data Models', 'icon' => 'table', 'path' => '/appdata'],
        ['label' => 'Content Blocks', 'icon' => 'file-text', 'path' => '/content'],
        ['label' => 'API Endpoints', 'icon' => 'plug-zap', 'path' => '/apiendpoint'],
        ['label' => 'Navigation', 'icon' => 'org-chart', 'path' => '/nav'],
        ['label' => 'Data Explorer', 'icon' => 'folder-shared', 'path' => '/dataexplorer'],
        ['label' => 'Theme Templates', 'icon' => 'theme', 'path' => '/theme'],
        ['label' => 'Theme Assets', 'icon' => 'square-stack', 'path' => '/uiassets'],
        ['label' => 'UI Templates', 'icon' => 'copy', 'path' => '/uitpl/view'],
        ['label' => 'Libraries', 'icon' => 'puzzle', 'path' => '/vendor'],
        ['label' => 'AI Code Studio', 'icon' => 'terminal', 'path' => '/codex/view'],
        ['label' => 'Batoi Intelligence', 'icon' => 'spark', 'path' => '/aiassist'],
    ],
    'Workspace & SaaS' => [
        ['label' => 'Workspaces', 'icon' => 'building', 'path' => '/space'],
        ['label' => 'Memberships', 'icon' => 'users', 'path' => '/membership'],
        ['label' => 'Permission Bindings', 'icon' => 'key', 'path' => '/permissionbindings'],
    ],
    'IAM & Security' => [
        ['label' => 'Users', 'icon' => 'user', 'path' => '/user'],
        ['label' => 'Roles', 'icon' => 'shield-lock', 'path' => '/role'],
        ['label' => 'Privilege Matrix', 'icon' => 'grid', 'path' => '/iam/privilegematrix'],
        ['label' => 'System MFA', 'icon' => 'shield-lock', 'path' => '/mfa/dashboard'],
        ['label' => 'SSO Provider', 'icon' => 'link', 'path' => '/sso/view'],
        ['label' => 'SSO Server Clients', 'icon' => 'workflow', 'path' => '/ssoclient/view'],
    ],
    'Observability' => [
        ['label' => 'Telemetry', 'icon' => 'broadcast', 'path' => '/telemetry/view'],
        ['label' => 'Access Log', 'icon' => 'chart-column', 'path' => '/accesslog'],
        ['label' => 'Errors Analytics', 'icon' => 'search', 'path' => '/errorlog'],
        ['label' => 'SQL Analytics', 'icon' => 'database-zap', 'path' => '/sqllog'],
        ['label' => 'Notifications', 'icon' => 'bell', 'path' => '/notifications/view'],
        ['label' => 'Activity Feed', 'icon' => 'history', 'path' => '/activity/view'],
        ['label' => 'Forgot Password Log', 'icon' => 'unlock', 'path' => '/governance/forgotpasswordlog'],
        ['label' => 'Find code', 'icon' => 'search', 'path' => '/observability/findcode'],
    ],
    'Governance' => [
        ['label' => 'System Health', 'icon' => 'heart-pulse', 'path' => '/governance/health'],
        ['label' => 'Stray Routes', 'icon' => 'warning', 'path' => '/governance/strayroutes'],
        ['label' => 'Version Explorer', 'icon' => 'history', 'path' => '/version'],
        ['label' => 'DevSecOps Report', 'icon' => 'shield-check', 'path' => '/devsecops'],
        ['label' => 'Static Code Analysis', 'icon' => 'search', 'path' => '/sca'],
        ['label' => 'Changelog', 'icon' => 'document-import', 'path' => '/governance/changelog'],
        ['label' => 'Code Insights', 'icon' => 'trend-up', 'path' => '/governance/insights'],
    ],
    'Deployment & Upgrades' => [
        ['label' => 'Test Plans', 'icon' => 'clipboard-check', 'path' => '/testplan/view'],
        ['label' => 'Upgrades', 'icon' => 'repeat', 'path' => '/upgrade'],
        ['label' => 'Queue', 'icon' => 'history', 'path' => '/queue/overview'],
    ],
    'Docs & Guides' => [
        ['label' => 'Technical Docs', 'icon' => 'rich-text', 'path' => '/techdocs'],
        ['label' => 'RAD Dev Guide', 'icon' => 'book-open', 'path' => '/devguide/view'],
    ],
    'Settings' => [
        ['label' => 'IP Access Control', 'icon' => 'shield-lock', 'path' => '/ipaccess/view'],
        ['label' => 'Config Parameters', 'icon' => 'settings', 'path' => '/config'],
        ['label' => 'Notification Settings', 'icon' => 'sliders', 'path' => '/notifications/settings'],
        ['label' => 'Dot Phrases', 'icon' => 'more-horizontal', 'path' => '/dotphrase'],
        ['label' => 'AI Settings', 'icon' => 'settings', 'path' => '/aiconfig/view'],
        ['label' => 'RAD Admin Privileges', 'icon' => 'shield-check', 'path' => '/privilege/view'],
    ],
];
$currentEntityId = (int)($this->runData['entity']['id'] ?? ($this->runData['entity']['entity_id'] ?? 0));
$aiToolsEnabled = filter_var($this->runData['config']['sys']['ai_code_assist_enabled'] ?? false, FILTER_VALIDATE_BOOL);
if (!$aiToolsEnabled) {
    $navSections['Build & Code'] = array_values(array_filter(
        $navSections['Build & Code'],
        static fn (array $item): bool => !in_array($item['path'], ['/codex/view', '/aiassist'], true)
    ));
}
$privService = new \Core\Sys\PrivilegeService($this->runData['config'] ?? [], $this->runData['entity'] ?? []);
$role = $privService->role();
if ($role !== 'system_admin') {
    $navSections['Settings'] = array_values(array_filter($navSections['Settings'], function ($item) {
        return $item['path'] !== '/ipaccess/view';
    }));
    $navSections['Settings'] = array_values(array_filter($navSections['Settings'], function ($item) {
        return $item['path'] !== '/privilege/view';
    }));
    $navSections['Settings'] = array_values(array_filter($navSections['Settings'], function ($item) {
        return $item['path'] !== '/aiconfig/view';
    }));
    $navSections['Settings'] = array_values(array_filter($navSections['Settings'], function ($item) {
        return $item['path'] !== '/notifications/settings';
    }));
}
$navSections = \RadAdmin\RadAdminCommunity::filterNavSections($navSections, $this->runData['config'] ?? [], $this->runData['entity'] ?? []);
$currentPath = '/' . ($this->runData['route']['pathparts'][1] ?? 'home');
if (!empty($this->runData['route']['pathparts'][2])) {
    $currentPath .= '/' . $this->runData['route']['pathparts'][2];
}
$activeMatch = '';
foreach ($navSections as $items) {
    foreach ($items as $item) {
        $path = $item['path'];
        $match = ($currentPath === $path) || (strpos($currentPath, $path . '/') === 0);
        if ($match && strlen($path) > strlen($activeMatch)) {
            $activeMatch = $path;
        }
    }
}
$activeSections = [];
foreach ($navSections as $section => $items) {
    foreach ($items as $item) {
        $path = $item['path'];
        $match = ($currentPath === $path) || (strpos($currentPath, $path . '/') === 0);
        if ($match) {
            $activeSections[$section] = true;
            break;
        }
    }
}
$userName = $this->runData['entity']['fullname'] ?? ($this->runData['entity']['username'] ?? 'User');
$userInitial = strtoupper(substr($userName, 0, 1));
$notificationBadge = (int)($this->runData['nav']['notifications_unread'] ?? 0);
$recentNotifications = $this->runData['nav']['notifications_recent'] ?? [];
$batoiIntelUrl = $this->runData['route']['rad_admin_url'] . '/aiassist';
?>
    <a class="rad-skip-link" href="#rad-main-content">Skip to main content</a>
    <div class="uif-flex uif-flex-col rad-min-vh-100">
        <div class="rad-container-wide rad-px-0 rad-flex-grow-1">
            <header class="uif-py-2 rad-border-bottom uif-bg-elevated">
                <div class="rad-container-wide uif-flex uif-justify-between uif-items-center">
                    <div class="uif-flex uif-items-center uif-gap-3">
                        <button class="uif-btn uif-btn-outline-neutral uif-btn-sm uif-hidden rad-d-lg-inline-flex" id="sidebarToggle" type="button" aria-controls="rad-sidebar" aria-expanded="true" title="Toggle navigation" aria-label="Toggle navigation">
                            <span data-uif-icon="sidebar" aria-hidden="true"></span>
                        </button>
                        <img src="<?php print $this->runData['route']['rad_assets_url'];?>/img/batoi-rad-framework-logo.svg" alt="Batoi RAD Framework" height="32">
                        <strong>RAD Admin</strong>
                    </div>
                    <div class="uif-flex uif-items-center uif-gap-3">
                        <a class="uif-btn uif-btn-outline-neutral rad-page-finder-trigger"
                           href="<?php echo htmlspecialchars($radAdminUrl . '/all/view', ENT_QUOTES, 'UTF-8'); ?>"
                           data-rad-open data-rad-target="rad-page-finder" aria-haspopup="dialog" aria-keyshortcuts="Control+K Meta+K" aria-label="Find an Admin page">
                            <span data-uif-icon="search" aria-hidden="true"></span>
                            <span class="uif-hidden rad-d-lg-inline-flex" aria-hidden="true">Find an Admin page</span>
                        </a>
                        <div class="uif-hidden rad-d-lg-flex uif-items-center uif-gap-2">
                            <a href="<?php print $this->runData['config']['sys']['base_url'];?>/rad-admin/home/view" class="top-icon" title="Home Dashboard" aria-label="Home Dashboard">
                                <span data-uif-icon="home" aria-hidden="true"></span>
                            </a>
                            <a href="<?php print $this->runData['config']['sys']['base_url'];?>/rad-admin/all/view" class="top-icon" title="All RAD Admin" aria-label="All RAD Admin">
                                <span data-uif-icon="grid" aria-hidden="true"></span>
                            </a>
                            <?php if ($aiToolsEnabled) { ?><details class="rad-menu rad-prompt-menu">
                                <summary class="top-icon" id="batoiIntelDropdownToggle" aria-label="Batoi Intelligence">
                                    <span data-uif-icon="spark" aria-hidden="true"></span>
                                </summary>
                                <div class="uif-menu-surface rad-menu-end uif-shadow-sm batoi-intel-dropdown" aria-labelledby="batoiIntelDropdownToggle">
                                    <div class="rad-fw-semibold uif-mb-1">Batoi Intelligence</div>
                                    <div class="uif-text-sm uif-text-muted uif-mb-3">Open the dedicated assistant with the current page context and an optional prompt.</div>
                                    <div class="uif-mb-2">
                                        <label for="batoiIntelPromptNav" class="uif-label uif-text-sm rad-fw-semibold uif-mb-1">Prompt</label>
                                        <textarea class="uif-input rad-form-control-sm" id="batoiIntelPromptNav" placeholder="Ask Batoi Intelligence..."></textarea>
                                        <div class="rad-field-help">The current page title and URL will be passed into the dedicated workspace.</div>
                                    </div>
                                    <div class="uif-flex uif-gap-2">
                                        <button type="button" class="uif-btn rad-btn-primary uif-btn-sm rad-flex-grow-1" id="batoiIntelOpenBtn" data-open-url="<?php echo htmlspecialchars($batoiIntelUrl, ENT_QUOTES, 'UTF-8'); ?>">
                                            <span class="rad-me-1" data-uif-icon="external-link" aria-hidden="true"></span>Open Batoi Intelligence
                                        </button>
                                        <a href="<?php echo htmlspecialchars($batoiIntelUrl, ENT_QUOTES, 'UTF-8'); ?>" class="uif-btn uif-btn-outline-neutral uif-btn-sm" aria-label="Open Batoi Intelligence workspace">
                                            <span data-uif-icon="external-link" aria-hidden="true"></span>
                                        </a>
                                    </div>
                                </div>
                            </details><?php } ?>
                            <a href="https://www.batoi.com/support/docs/rad-framework" class="top-icon" title="Help" aria-label="Help (opens in a new tab)" target="_blank" rel="noopener noreferrer">
                                <span data-uif-icon="circle-help" aria-hidden="true"></span>
                            </a>
                            <a href="<?php print $this->runData['route']['rad_admin_url'];?>/notifications/view" class="top-icon rad-position-relative" title="Notifications" aria-label="Notifications<?php echo $notificationBadge > 0 ? ': ' . $notificationBadge . ' unread' : ''; ?>">
                                <span data-uif-icon="bell" aria-hidden="true"></span>
                                <?php if ($notificationBadge > 0) { ?>
                                    <span class="rad-position-absolute uif-top-0 rad-start-100 rad-translate-middle uif-badge rad-rounded-pill rad-bg-danger uif-text-white"><?php echo $notificationBadge > 99 ? '99+' : $notificationBadge; ?></span>
                                <?php } ?>
                            </a>
                        </div>
                        <div class="rad-menu uif-text-right rad-d-lg-none" data-uif="dropdown">
                            <button type="button" class="rad-d-block rad-link-body-emphasis rad-text-decoration-none rad-menu-trigger" data-uif-role="trigger" aria-expanded="false" aria-label="Open navigation menu">
                                <span data-uif-icon="list" style="font-size:1.5rem;" aria-hidden="true"></span>
                            </button>
                            <ul class="uif-menu-surface text-small rad-shadow" data-uif-role="panel" hidden>
                                <?php foreach ($navSections as $group => $items) { ?>
                                    <li><h6 class="uif-menu-label rad-text-uppercase uif-text-sm"><?php echo $group; ?></h6></li>
                                    <?php foreach ($items as $item) { ?>
                                <li><a class="uif-menu-item uif-text-sm" data-uif-role="item" href="<?php echo $this->runData['route']['rad_admin_url'] . $item['path']; ?>"><span class="menu-icon" data-uif-icon="<?php echo htmlspecialchars($item['icon'], ENT_QUOTES, 'UTF-8'); ?>" aria-hidden="true"></span><?php echo $item['label']; ?></a></li>
                                    <?php } ?>
                                    <li><hr class="uif-menu-separator"></li>
                                <?php } ?>
                                <?php if ($aiToolsEnabled) { ?><li><a class="uif-menu-item uif-text-sm" data-uif-role="item" href="<?php echo htmlspecialchars($batoiIntelUrl, ENT_QUOTES, 'UTF-8'); ?>"><span class="menu-icon" data-uif-icon="spark" aria-hidden="true"></span> Batoi Intelligence</a></li>
                                <li><hr class="uif-menu-separator"></li><?php } ?>
                                <li><a class="uif-menu-item uif-text-sm" data-uif-role="item" href="<?php print $this->runData['route']['rad_admin_url'].'/profile/overview';?>"><span class="menu-icon" data-uif-icon="user-round" aria-hidden="true"></span> My Account</a></li>
                                <li><a class="uif-menu-item uif-text-sm" data-uif-role="item" href="<?php print $this->runData['route']['rad_admin_url'].'/profile/sessions';?>"><span class="menu-icon" data-uif-icon="history" aria-hidden="true"></span> Sessions</a></li>
                                <li><a class="uif-menu-item uif-text-sm" data-uif-role="item" href="<?php print $this->runData['route']['rad_admin_url'].'/profile/preferences';?>"><span class="menu-icon" data-uif-icon="sliders" aria-hidden="true"></span> Preferences</a></li>
                                <li><a class="uif-menu-item uif-text-sm" data-uif-role="item" href="<?php print $this->runData['route']['rad_admin_url'].'/profile/notifications';?>"><span class="menu-icon" data-uif-icon="bell" aria-hidden="true"></span> Notification Preferences</a></li>
                                <li><a class="uif-menu-item uif-text-sm" data-uif-role="item" href="<?php print $this->runData['route']['rad_admin_url'].'/profile/changepwd';?>"><span class="menu-icon" data-uif-icon="key" aria-hidden="true"></span> Change Password</a></li>
                                <li><a class="uif-menu-item uif-text-sm" data-uif-role="item" href="<?php print $this->runData['route']['rad_admin_url'].'/profile/mfa';?>"><span class="menu-icon" data-uif-icon="shield-lock" aria-hidden="true"></span> MFA Settings</a></li>
                                <li><a class="uif-menu-item uif-text-sm" data-uif-role="item" href="<?php print $this->runData['config']['sys']['base_url'].'/login/logout';?>"><span class="menu-icon" data-uif-icon="log-out" aria-hidden="true"></span> Logout</a></li>
                            </ul>
                        </div>
                        <div class="rad-menu uif-text-right uif-hidden rad-d-lg-block" data-uif="dropdown">
                            <button type="button" class="uif-flex uif-items-center rad-text-decoration-none rad-menu-trigger" data-uif-role="trigger" aria-expanded="false" aria-label="Open account menu for <?php echo htmlspecialchars($userName, ENT_QUOTES, 'UTF-8'); ?>">
                                <span class="top-avatar"><?php echo $userInitial; ?></span>
                            </button>
                            <ul class="uif-menu-surface text-small rad-shadow" data-uif-role="panel" hidden>
                                <li class="uif-menu-item uif-text-sm uif-text-center rad-fw-semibold"><?php print $this->runData['entity']['fullname'] ?? 'User';?></li>
                                <li><hr class="uif-menu-separator"></li>
                                <li><a class="uif-menu-item uif-text-sm" data-uif-role="item" href="<?php print $this->runData['route']['rad_admin_url'].'/profile/overview';?>"><span class="menu-icon" data-uif-icon="user-round" aria-hidden="true"></span> My Account</a></li>
                                <li><a class="uif-menu-item uif-text-sm" data-uif-role="item" href="<?php print $this->runData['route']['rad_admin_url'].'/profile/sessions';?>"><span class="menu-icon" data-uif-icon="history" aria-hidden="true"></span> Sessions</a></li>
                                <li><a class="uif-menu-item uif-text-sm" data-uif-role="item" href="<?php print $this->runData['route']['rad_admin_url'].'/profile/preferences';?>"><span class="menu-icon" data-uif-icon="sliders" aria-hidden="true"></span> Preferences</a></li>
                                <li><a class="uif-menu-item uif-text-sm" data-uif-role="item" href="<?php print $this->runData['route']['rad_admin_url'].'/profile/notifications';?>"><span class="menu-icon" data-uif-icon="bell" aria-hidden="true"></span> Notification Preferences</a></li>
                                <li><a class="uif-menu-item uif-text-sm" data-uif-role="item" href="<?php print $this->runData['route']['rad_admin_url'].'/profile/changepwd';?>"><span class="menu-icon" data-uif-icon="key" aria-hidden="true"></span> Change Password</a></li>
                                <li><a class="uif-menu-item uif-text-sm" data-uif-role="item" href="<?php print $this->runData['route']['rad_admin_url'].'/profile/mfa';?>"><span class="menu-icon" data-uif-icon="shield-lock" aria-hidden="true"></span> MFA Settings</a></li>
                                <li><a class="uif-menu-item uif-text-sm" data-uif-role="item" href="<?php print $this->runData['config']['sys']['base_url'].'/login/logout';?>"><span class="menu-icon" data-uif-icon="log-out" aria-hidden="true"></span> Logout</a></li>
                            </ul>
                        </div>
                    </div>
                </div>
            </header>
            <div class="rad-container-wide rad-layout">
                <aside id="rad-sidebar" class="rad-sidebar uif-hidden rad-d-lg-block">
                    <?php foreach ($navSections as $group => $items) { ?>
                        <h6 class="<?php echo !empty($activeSections[$group]) ? 'active-section' : ''; ?>"><?php echo $group; ?></h6>
                        <nav class="rad-navigation uif-flex-col rad-flex-grow-1" aria-label="<?php echo htmlspecialchars($group, ENT_QUOTES, 'UTF-8'); ?>">
                            <?php foreach ($items as $item) {
                                $isActive = ($item['path'] === $activeMatch);
                            ?>
                                <a class="rad-nav-link <?php echo $isActive ? 'active' : ''; ?>" href="<?php echo $this->runData['route']['rad_admin_url'] . $item['path']; ?>"<?php echo $isActive ? ' aria-current="page"' : ''; ?>>
                                    <span data-uif-icon="<?php echo htmlspecialchars($item['icon'], ENT_QUOTES, 'UTF-8'); ?>" class="rad-me-2" aria-hidden="true"></span><?php echo $item['label']; ?>
                                </a>
                            <?php } ?>
                        </nav>
                    <?php } ?>
                </aside>
                <main class="rad-flex-grow-1 uif-px-3 uif-py-4" id="rad-main-content" tabindex="-1">
                    <div class="uif-flex uif-justify-between uif-items-center uif-mb-3 uif-flex-wrap uif-gap-2">
                        <div>
                            <nav aria-label="breadcrumb" class="uif-mb-1">
                                <ol class="rad-breadcrumb rad-mb-0 uif-text-sm">
                                    <li class="rad-breadcrumb-item"><a href="<?php echo $this->runData['route']['rad_admin_url']; ?>/home/view">Home</a></li>
                                    <?php
                                    $crumbs = $this->runData['route']['breadcrumb'] ?? [];
                                    if (!empty($crumbs)) {
                                        foreach ($crumbs as $label => $url) {
                                            if (strcasecmp($label, 'home') === 0) {
                                                continue;
                                            }
                                            if ($url) {
                                                echo '<li class="rad-breadcrumb-item"><a href="'.htmlspecialchars($url).'">'.htmlspecialchars($label).'</a></li>';
                                            } else {
                                                echo '<li class="rad-breadcrumb-item active" aria-current="page">'.htmlspecialchars($label).'</li>';
                                            }
                                        }
                                    } else {
                                        $h1 = $this->runData['route']['h1'] ?? '';
                                        if ($h1) {
                                            echo '<li class="rad-breadcrumb-item active" aria-current="page">'.htmlspecialchars($h1).'</li>';
                                        }
                                    }
                                    ?>
                                </ol>
                            </nav>
                            <h1 class="rad-h4 rad-mb-0"><?php echo htmlspecialchars($this->runData['route']['h1'] ?? ''); ?></h1>
                            <?php if (!empty($this->runData['route']['subheading'])) { ?>
                                <div class="uif-text-muted uif-text-sm"><?php echo htmlspecialchars($this->runData['route']['subheading']); ?></div>
                            <?php } ?>
                        </div>
                        <div class="uif-flex uif-gap-2">
                            <?php if (!empty($this->runData['route']['primary_action'])) { ?>
                                <a class="uif-btn rad-btn-primary uif-btn-sm" href="<?php echo htmlspecialchars($this->runData['route']['primary_action']['href']); ?>">
                                    <?php echo htmlspecialchars($this->runData['route']['primary_action']['label']); ?>
                                </a>
                            <?php } ?>
                        </div>
                    </div>

                    <?php if ( isset($this->runData['route']['alert']) && ($this->runData['route']['alert'] != '') ): ?>
                        <div class="uif-alert rad-alert-<?php echo $this->runData['route']['alert'];?> uif-flex uif-items-start uif-py-2 uif-px-3 uif-mb-3" role="<?php echo $this->runData['route']['alert'] === 'danger' ? 'alert' : 'status'; ?>">
                            <div class="icon rad-me-2 rad-pt-1">
                                <?php
                                switch ($this->runData['route']['alert']) {
                                    case 'success':
                                        echo '<span data-uif-icon="check-circle" aria-hidden="true"></span>';
                                        break;
                                    case 'warning':
                                        echo '<span data-uif-icon="warning" aria-hidden="true"></span>';
                                        break;
                                    case 'danger':
                                        echo '<span data-uif-icon="circle-alert" aria-hidden="true"></span>';
                                        break;
                                    default:
                                        echo '<span data-uif-icon="info" aria-hidden="true"></span>';
                                        break;
                                }
                                ?>
                            </div>
                            <div class="message rad-flex-grow-1">
                                <?php if (!empty($this->runData['route']['alert_title'])) { ?>
                                    <div class="rad-fw-semibold uif-mb-1"><?php echo htmlspecialchars($this->runData['route']['alert_title']); ?></div>
                                <?php } ?>
                                <div class="uif-text-sm rad-mb-0"><?php echo htmlspecialchars($this->runData['route']['alert_message'] ?? ''); ?></div>
                            </div>
                        </div>
                    <?php endif; ?>

                    <?php
                    $pagePart = $this->runData['route']['pagepart'] ?? '';
                    if ($pagePart !== '') {
                        $pagePartWithPath = $this->runData['config']['dir']['admin'].'/ui/'.$pagePart.'.html.php';
                        if(file_exists($pagePartWithPath)){
                            include($pagePartWithPath);
                        }
                    }
                    ?>
                    <?php if (!empty($this->runData['route']['debug_block'])): ?>
                        <?php
                        $debugBlock = $this->runData['route']['debug_block'];
                        $payload = $debugBlock['payload'] ?? [];
                        $stats = $payload['checkpoint_stats'] ?? [];
                        unset($payload['checkpoint_stats']);
                        $debugJson = json_encode($payload, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES | JSON_INVALID_UTF8_SUBSTITUTE);
                        ?>
                        <div class="uif-card rad-border-warning uif-mb-4">
                            <div class="rad-card-header rad-bg-warning-subtle uif-flex uif-justify-between uif-items-center">
                                <div>
                                    <span class="rad-fw-semibold">Debug (dev_debug_flag=Y)</span>
                                    <span class="uif-text-muted uif-text-sm rad-ms-2"><?php echo htmlspecialchars($debugBlock['generated_at'] ?? ''); ?></span>
                                </div>
                                <span class="uif-badge rad-bg-warning rad-text-dark">debug_block=1</span>
                            </div>
                            <div class="uif-card-body">
                                <div class="uif-text-muted uif-text-sm uif-mb-2">Request: <?php echo htmlspecialchars($debugBlock['request_uri'] ?? ''); ?></div>
                                <?php if (!empty($stats)): ?>
                                    <div class="uif-table-scroll uif-mb-3">
                                        <table class="uif-table rad-table-sm rad-table-striped">
                                            <thead>
                                                <tr>
                                                    <th>Checkpoint</th>
                                                    <th>Δ (ms)</th>
                                                    <th>Elapsed (ms)</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php foreach ($stats as $row): ?>
                                                    <tr>
                                                        <td><?php echo htmlspecialchars($row['label'] ?? ''); ?></td>
                                                        <td><?php echo htmlspecialchars($row['delta_ms'] ?? ''); ?></td>
                                                        <td><?php echo htmlspecialchars($row['elapsed_ms'] ?? ''); ?></td>
                                                    </tr>
                                                <?php endforeach; ?>
                                            </tbody>
                                        </table>
                                    </div>
                                <?php endif; ?>
                                <pre class="rad-mb-0 uif-text-sm uif-bg-surface uif-p-3 uif-border uif-rounded"><?php echo htmlspecialchars($debugJson ?? '', ENT_QUOTES, 'UTF-8'); ?></pre>
                            </div>
                        </div>
                    <?php endif; ?>
                </main>
            </div>
        </div>

        <footer class="uif-flex uif-flex-wrap uif-justify-between uif-items-center uif-py-3 uif-mb-4 uif-px-3 rad-border-top">
            <div class="rad-col-md-4 uif-flex uif-items-center">
                <a href="/" class="uif-mb-3 rad-me-2 rad-mb-md-0 uif-text-muted rad-text-decoration-none rad-lh-1" aria-label="Batoi RAD home">
                    <img src="<?php print $this->runData['route']['rad_assets_url'];?>/img/batoi-rad-framework-logo.svg" height="24" alt="">
                </a>
                <span class="uif-mb-3 rad-mb-md-0 uif-text-muted uif-text-sm">&copy; <?php echo date('Y');?> <a class="uif-text-primary rad-text-decoration-none" href="https://www.batoi.com/framework/" target="_blank">Batoi</a></span>
            </div>
            <div class="uif-text-muted uif-text-sm rad-ms-auto rad-me-3 rad-flex-grow-1 uif-text-right">
                <?php
                $clientIp = $this->runData['route']['client_ip'] ?? '';
                $clientLabel = $clientIp !== '' ? htmlspecialchars($clientIp, ENT_QUOTES, 'UTF-8') : 'Unavailable';
                ?>
                You are accessing from trusted IP <?php echo $clientLabel; ?>
            </div>
            <ul class="rad-navigation rad-col-md-4 rad-justify-content-end rad-list-unstyled uif-flex">
                <li class="rad-ms-3"><a class="uif-text-primary" href="https://linkedin.com/company/batoi" target="_blank" rel="noopener noreferrer" aria-label="Batoi on LinkedIn (opens in a new tab)"><span data-uif-icon="external-link" aria-hidden="true"></span> LinkedIn</a></li>
                <li class="rad-ms-3"><a class="rad-text-dark" href="https://twitter.com/batoisystems" target="_blank" rel="noopener noreferrer" aria-label="Batoi on X (opens in a new tab)"><span data-uif-icon="external-link" aria-hidden="true"></span> X</a></li>
                <li class="rad-ms-3"><a class="uif-text-danger" href="https://mastodon.social/@batoisystems" target="_blank" rel="noopener noreferrer" aria-label="Batoi on Mastodon (opens in a new tab)"><span data-uif-icon="external-link" aria-hidden="true"></span> Mastodon</a></li>
            </ul>
        </footer>
    </div>

    <dialog id="rad-page-finder" class="rad-dialog rad-page-finder" aria-labelledby="rad-page-finder-title">
        <div class="rad-dialog-header">
            <h2 class="rad-dialog-title" id="rad-page-finder-title">Find an Admin page</h2>
            <button class="rad-close" type="button" data-rad-close aria-label="Close">
                <span data-uif-icon="close" aria-hidden="true"></span>
            </button>
        </div>
        <div class="uif-modal-body" data-rad-filter>
            <label class="uif-label" for="rad-page-search">Search pages</label>
            <input type="search" class="uif-input" id="rad-page-search" data-rad-filter-input autofocus>
            <p class="uif-text-sm uif-text-muted uif-mt-2" data-rad-filter-status role="status"></p>
            <?php foreach ($navSections as $group => $items) { ?>
                <div class="uif-mb-3" data-rad-filter-group>
                    <h3 class="uif-label uif-mb-1"><?php echo htmlspecialchars($group, ENT_QUOTES, 'UTF-8'); ?></h3>
                    <ul class="rad-list-unstyled uif-m-0" role="list">
                        <?php foreach ($items as $item) { ?>
                            <li data-rad-filter-item="<?php echo htmlspecialchars($item['label'] . ' ' . $item['path'] . ' ' . $group, ENT_QUOTES, 'UTF-8'); ?>">
                                <a class="uif-menu-item" href="<?php echo htmlspecialchars($radAdminUrl . $item['path'], ENT_QUOTES, 'UTF-8'); ?>">
                                    <span data-uif-icon="<?php echo htmlspecialchars($item['icon'], ENT_QUOTES, 'UTF-8'); ?>" aria-hidden="true"></span>
                                    <?php echo htmlspecialchars($item['label'], ENT_QUOTES, 'UTF-8'); ?>
                                </a>
                            </li>
                        <?php } ?>
                    </ul>
                </div>
            <?php } ?>
        </div>
    </dialog>

    <script>
        (function () {
            const token = (window.__RAD_CSRF || '').trim();
            if (!token) { return; }

            document.addEventListener('submit', function (event) {
                const form = event.target;
                if (!(form instanceof HTMLFormElement) || (form.method || 'get').toLowerCase() !== 'post') { return; }
                if (!form.querySelector('input[name="csrf_token"]')) {
                    const input = document.createElement('input');
                    input.type = 'hidden';
                    input.name = 'csrf_token';
                    input.value = token;
                    form.appendChild(input);
                }
            }, true);

            const mutatingEvents = new Set([
                'activate', 'archive', 'branchcreate', 'branchdiscard', 'branchmerge',
                'cancelsync', 'deactivate', 'delete', 'deletefield', 'deletenavset',
                'deleterole', 'deletelog', 'emptytrash', 'markread', 'previewstart',
                'previewstop', 'purge', 'purgearchive', 'removeuser', 'resetpassword',
                'restore', 'restoreversion'
            ]);
            document.addEventListener('click', function (event) {
                if (event.defaultPrevented || event.button !== 0 || event.metaKey || event.ctrlKey || event.shiftKey || event.altKey) { return; }
                const anchor = event.target.closest('a[href]');
                if (!anchor) { return; }
                const url = new URL(anchor.href, window.location.href);
                if (url.origin !== window.location.origin) { return; }
                const parts = url.pathname.split('/').filter(Boolean);
                const adminIndex = parts.indexOf('rad-admin');
                const adminEvent = adminIndex >= 0 ? String(parts[adminIndex + 2] || '').toLowerCase() : '';
                const isLogout = parts.slice(-2).join('/') === 'login/logout';
                if (!isLogout && !mutatingEvents.has(adminEvent)) { return; }
                event.preventDefault();
                const form = document.createElement('form');
                form.method = 'post';
                form.action = url.toString();
                const csrf = document.createElement('input');
                csrf.type = 'hidden';
                csrf.name = 'csrf_token';
                csrf.value = token;
                form.appendChild(csrf);
                document.body.appendChild(form);
                form.submit();
            });

            const nativeFetch = window.fetch.bind(window);
            window.fetch = function (input, init) {
                const options = Object.assign({}, init || {});
                const method = String(options.method || (input instanceof Request ? input.method : 'GET')).toUpperCase();
                const url = new URL(input instanceof Request ? input.url : String(input), window.location.href);
                if (url.origin === window.location.origin && ['POST', 'PUT', 'PATCH', 'DELETE'].includes(method)) {
                    const headers = new Headers(options.headers || (input instanceof Request ? input.headers : undefined));
                    if (!headers.has('X-CSRF-Token')) {
                        headers.set('X-CSRF-Token', token);
                    }
                    options.headers = headers;
                }
                return nativeFetch(input, options);
            };
        })();
    </script>
    <?php
    $jsFile = $this->runData['config']['dir']['admin'].'/ui/'.$this->runData['route']['pathparts'][1].'-'.$this->runData['route']['pathparts'][2].'.js.php';
    if (!$hasErrorStatus && file_exists($jsFile)) {
        include($jsFile);
    }
    ?>
    <script>
        (function() {
            const openBtn = document.getElementById('batoiIntelOpenBtn');
            const promptEl = document.getElementById('batoiIntelPromptNav');
            if (!openBtn) { return; }
            openBtn.addEventListener('click', function () {
                const target = openBtn.getAttribute('data-open-url');
                if (!target) { return; }
                const url = new URL(target, window.location.origin);
                const prompt = promptEl ? promptEl.value.trim() : '';
                const heading = document.querySelector('main h1');
                if (prompt !== '') {
                    url.searchParams.set('prompt', prompt);
                }
                if (heading && heading.textContent.trim() !== '') {
                    url.searchParams.set('context_title', heading.textContent.trim());
                } else if (document.title) {
                    url.searchParams.set('context_title', document.title);
                }
                url.searchParams.set('context_url', window.location.href);
                window.location.href = url.toString();
            });
        })();
    </script>
</body>
</html>
