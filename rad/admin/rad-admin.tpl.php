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
        .rad-sidebar:not([popover]){width:240px;background:var(--uif-surface);border-right:1px solid var(--uif-border);padding:1.25rem 1rem;}
        .rad-sidebar h6{font-size:.75rem;text-transform:uppercase;letter-spacing:.04em;margin-top:1rem;color:var(--uif-text-muted);}
        .rad-sidebar .rad-nav-link{color:var(--uif-text);border-radius:var(--uif-radius-md);font-size:.9rem;text-decoration:none;}
        .rad-sidebar .rad-nav-link:hover{background:var(--uif-surface-muted);}
        .rad-sidebar .rad-nav-link.active{background:var(--uif-color-primary);color:white;}
        .rad-sidebar nav{max-height:calc(100vh - 180px);overflow-y:auto;padding-right:.25rem;}
        .rad-sidebar h6.active-section{color:var(--uif-color-primary);}
        .rad-layout main{min-width:0;position:relative;z-index:0;}
        body.sidebar-collapsed.rad-sidebar-docked .rad-layout{grid-template-columns:0 minmax(0,1fr);}
        body.sidebar-collapsed .rad-sidebar:not([popover]){width:0;padding:0;border:none;overflow:hidden;}
        @media (max-width:991px){
            .rad-layout{display:block;}
            .rad-sidebar:not([popover]){display:none;}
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
require_once __DIR__ . '/classes/RadAdminNavigation.cls.php';
$directorySections = $this->runData['data']['admin_navigation'] ?? \RadAdmin\RadAdminNavigation::sections(
    $this->runData['config'] ?? [],
    $this->runData['entity'] ?? []
);
$navSections = \RadAdmin\RadAdminNavigation::sidebarSections($directorySections);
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
$headerEscape = static fn (string $value): string => htmlspecialchars($value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
$userName = trim((string)($this->runData['entity']['fullname'] ?? ''))
    ?: (trim((string)($this->runData['entity']['username'] ?? '')) ?: 'User');
$userInitial = mb_strtoupper(mb_substr($userName, 0, 1, 'UTF-8'), 'UTF-8');
$notificationBadge = max(0, (int)($this->runData['nav']['notifications_unread'] ?? 0));
$notificationsLabel = $notificationBadge > 0 ? "Notifications, {$notificationBadge} unread" : 'Notifications';
$baseUrlForAccount = rtrim((string)($this->runData['config']['sys']['base_url'] ?? ''), '/');
$accountLinks = $directorySections['Account'] ?? [];
?>
    <a class="rad-skip-link" href="#rad-main-content">Skip to main content</a>
    <div class="uif-flex uif-flex-col rad-min-vh-100">
        <div class="rad-container-wide rad-px-0 rad-flex-grow-1">
            <header class="rad-topbar">
                <div class="rad-topbar-inner">
                    <div class="rad-topbar-leading">
                        <button class="rad-top-control rad-sidebar-toggle" id="sidebarToggle" type="button"
                                aria-controls="rad-sidebar" aria-expanded="true" aria-label="Toggle navigation" title="Toggle navigation">
                            <span data-uif-icon="sidebar" aria-hidden="true"></span>
                        </button>
                        <a class="rad-topbar-brand" href="<?php echo $headerEscape($radAdminUrl . '/home/view'); ?>" aria-label="RAD Admin home">
                            <img src="<?php echo $headerEscape($radAssetsUrl . '/img/batoi-rad-framework-logo.svg'); ?>" alt="" width="32" height="32">
                            <span>RAD Admin</span>
                        </a>
                    </div>

                    <div class="rad-topbar-actions">
                        <a class="rad-top-control rad-top-help" href="https://www.batoi.com/resources/docs/rad"
                           aria-label="RAD documentation (opens in a new tab)" title="RAD documentation" target="_blank" rel="noopener noreferrer">
                            <span data-uif-icon="circle-help" aria-hidden="true"></span>
                        </a>
                        <a class="rad-top-control rad-top-notifications" href="<?php echo $headerEscape($radAdminUrl . '/notifications/view'); ?>"
                           aria-label="<?php echo $headerEscape($notificationsLabel); ?>" title="<?php echo $headerEscape($notificationsLabel); ?>">
                            <span data-uif-icon="bell" aria-hidden="true"></span>
                            <?php if ($notificationBadge > 0) { ?>
                                <span class="uif-badge rad-top-count" aria-hidden="true"><?php echo $notificationBadge > 99 ? '99+' : $notificationBadge; ?></span>
                            <?php } ?>
                        </a>
                        <button class="rad-top-control rad-popover-trigger" type="button" popovertarget="rad-account-menu"
                                aria-controls="rad-account-menu" aria-label="<?php echo $headerEscape('Open account menu for ' . $userName); ?>" title="Account">
                            <span class="rad-top-avatar" aria-hidden="true"><?php echo $headerEscape($userInitial); ?></span>
                        </button>
                        <nav class="rad-top-popup rad-account-panel" id="rad-account-menu" popover="auto" aria-label="Account">
                            <div class="rad-account-identity">
                                <span class="rad-top-avatar" aria-hidden="true"><?php echo $headerEscape($userInitial); ?></span>
                                <strong><?php echo $headerEscape($userName); ?></strong>
                            </div>
                            <ul class="rad-list-unstyled rad-account-links" role="list">
                                <?php foreach ($accountLinks as $index => ['label' => $label, 'icon' => $icon, 'path' => $path]) { ?>
                                    <li><a class="uif-menu-item" href="<?php echo $headerEscape($radAdminUrl . $path); ?>"<?php if ($currentPath === $path) { ?> aria-current="page"<?php } ?><?php if ($index === 0) { ?> autofocus<?php } ?>>
                                        <span data-uif-icon="<?php echo $headerEscape($icon); ?>" aria-hidden="true"></span><?php echo $headerEscape($label); ?>
                                    </a></li>
                                <?php } ?>
                            </ul>
                            <div class="rad-account-footer">
                                <a class="uif-menu-item" href="<?php echo $headerEscape($baseUrlForAccount . '/login/logout'); ?>">
                                    <span data-uif-icon="log-out" aria-hidden="true"></span> Logout
                                </a>
                            </div>
                        </nav>
                        <a class="rad-top-control rad-popover-fallback" href="<?php echo $headerEscape($radAdminUrl . '/profile/overview'); ?>" aria-label="My Account" title="My Account">
                            <span class="rad-top-avatar" aria-hidden="true"><?php echo $headerEscape($userInitial); ?></span>
                        </a>
                        <button class="rad-top-control rad-popover-trigger rad-mobile-nav-toggle" id="rad-mobile-nav-toggle" type="button"
                                popovertarget="rad-sidebar" aria-controls="rad-sidebar" aria-label="Open navigation menu" title="Navigation">
                            <span data-uif-icon="list" aria-hidden="true"></span>
                        </button>
                        <a class="rad-top-control rad-popover-fallback rad-mobile-nav-toggle" href="<?php echo $headerEscape($radAdminUrl . '/all/view'); ?>"
                           aria-label="All RAD Admin" title="All RAD Admin">
                            <span data-uif-icon="list" aria-hidden="true"></span>
                        </a>
                    </div>
                </div>
            </header>
            <div class="rad-container-wide rad-layout">
                <aside id="rad-sidebar" class="rad-sidebar rad-top-popup" popover="auto" aria-label="RAD Admin navigation">
                    <div class="rad-sidebar-popover-title">
                        <strong>Navigation</strong>
                        <button class="rad-top-control" type="button" popovertarget="rad-sidebar" popovertargetaction="hide"
                                aria-label="Close navigation" autofocus>
                            <span data-uif-icon="close" aria-hidden="true"></span>
                        </button>
                    </div>
                    <div class="rad-sidebar-links">
                        <?php foreach ($navSections as $group => $items) { ?>
                            <h6 class="<?php echo !empty($activeSections[$group]) ? 'active-section' : ''; ?>"><?php echo $headerEscape($group); ?></h6>
                            <nav class="rad-navigation uif-flex-col rad-flex-grow-1" aria-label="<?php echo $headerEscape($group); ?>">
                                <?php foreach ($items as $item) {
                                    $isActive = ($item['path'] === $activeMatch);
                                ?>
                                    <a class="rad-nav-link<?php echo $isActive ? ' active' : ''; ?>"
                                       href="<?php echo $headerEscape($radAdminUrl . $item['path']); ?>"<?php echo $isActive ? ' aria-current="page"' : ''; ?>>
                                        <span data-uif-icon="<?php echo $headerEscape($item['icon']); ?>" class="rad-me-2" aria-hidden="true"></span><?php echo $headerEscape($item['label']); ?>
                                    </a>
                                <?php } ?>
                            </nav>
                        <?php } ?>
                    </div>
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
            <?php foreach ($directorySections as $group => $items) { ?>
                <div class="uif-mb-3" data-rad-filter-group>
                    <h3 class="uif-label uif-mb-1"><?php echo htmlspecialchars($group, ENT_QUOTES, 'UTF-8'); ?></h3>
                    <ul class="rad-list-unstyled uif-m-0" role="list">
                        <?php foreach ($items as $item) { ?>
                            <li data-rad-filter-item="<?php echo htmlspecialchars($item['search'], ENT_QUOTES, 'UTF-8'); ?>">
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
</body>
</html>
