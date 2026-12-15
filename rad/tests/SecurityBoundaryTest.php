<?php
declare(strict_types=1);

require_once dirname(__DIR__) . '/core/sys/ApiCredential.cls.php';
require_once dirname(__DIR__) . '/core/sys/SafePath.cls.php';
require_once dirname(__DIR__) . '/core/sys/SafeZipExtractor.cls.php';
require_once dirname(__DIR__) . '/core/sys/ReadOnlySqlPolicy.cls.php';
require_once dirname(__DIR__) . '/core/app/FileStore.cls.php';
require_once dirname(__DIR__) . '/core/sys/PrivilegeService.cls.php';
require_once dirname(__DIR__) . '/core/sys/DeveloperToolPolicy.cls.php';
require_once dirname(__DIR__) . '/core/sys/Logger.cls.php';
require_once dirname(__DIR__) . '/admin/classes/RadAdminCommunity.cls.php';

use Core\Sys\ApiCredential;
use Core\Sys\ReadOnlySqlPolicy;
use Core\Sys\SafePath;
use Core\Sys\SafeZipExtractor;
use Core\Sys\DeveloperToolPolicy;

$root = sys_get_temp_dir() . '/rad-safe-path-' . bin2hex(random_bytes(6));
$outside = sys_get_temp_dir() . '/rad-safe-path-outside-' . bin2hex(random_bytes(6));
mkdir($root . '/core', 0700, true);
mkdir($outside, 0700, true);
file_put_contents($root . '/core/example.php', '<?php');
file_put_contents($outside . '/secret.txt', 'secret');

try {
    $issued = ApiCredential::issue();
    $rotation = ApiCredential::issue();
    assertSecuritySame(1, preg_match('/\Arad_api_[a-f0-9]{64}\z/', $issued['secret']), 'generated API token format');
    assertSecuritySame(true, ApiCredential::verify($issued['secret'], $issued['verifier']), 'generated API token');
    assertSecuritySame(false, ApiCredential::verify($issued['verifier'], $issued['verifier']), 'API verifier replay rejection');
    assertSecuritySame(false, ApiCredential::verify($issued['secret'], $rotation['verifier']), 'old API token after rotation');
    assertSecuritySame(false, ApiCredential::verify($issued['secret'] . "\n", $issued['verifier']), 'malformed generated API token');
    $legacy = password_hash($issued['secret'], PASSWORD_BCRYPT, ['cost' => 4]);
    assertSecuritySame(true, ApiCredential::verify($issued['secret'], $legacy), 'legacy API token verification');
    assertSecuritySame(false, ApiCredential::verify($rotation['secret'], $legacy), 'incorrect legacy API token');

    $paths = new SafePath($root);
    assertSecuritySame(realpath($root . '/core/example.php'), $paths->existing('core/example.php'), 'existing path');
    assertSecuritySame(null, $paths->existing('../' . basename($outside) . '/secret.txt'), 'traversal rejection');
    assertSecuritySame(realpath($root) . '/core/new.php', $paths->forWrite('core/new.php'), 'write path');
    assertSecuritySame(null, $paths->forWrite('core/../../escape.php'), 'write traversal rejection');

    if (function_exists('symlink') && @symlink($outside, $root . '/core/outside-link')) {
        assertSecuritySame(null, $paths->existing('core/outside-link/secret.txt'), 'symlink rejection');
    }

    assertSecuritySame('SELECT id FROM s_entity LIMIT 1', ReadOnlySqlPolicy::assertSafe('SELECT id FROM s_entity LIMIT 1'), 'select policy');
    assertSecuritySame('WITH rows AS (SELECT 1 AS id) SELECT * FROM rows', ReadOnlySqlPolicy::assertSafe('WITH rows AS (SELECT 1 AS id) SELECT * FROM rows'), 'with policy');
    foreach ([
        'UPDATE s_entity SET livestatus = 0',
        'SELECT 1; DROP TABLE s_entity',
        'SELECT SLEEP(10)',
        'SELECT * FROM s_entity INTO OUTFILE "/tmp/entities"',
        'SELECT 1 -- comment',
    ] as $unsafeSql) {
        assertSecurityThrows(static fn () => ReadOnlySqlPolicy::assertSafe($unsafeSql), 'unsafe SQL rejection');
    }

    $zipPath = $root . '/unsafe.zip';
    $zip = new ZipArchive();
    $zip->open($zipPath, ZipArchive::CREATE | ZipArchive::OVERWRITE);
    $zip->addFromString('../escape.txt', 'unsafe');
    $zip->close();

    $store = new \Core\App\FileStore(['dir' => ['data' => $root . '/storage']]);
    assertSecurityThrows(
        static fn () => $store->storeWorkspace('../outside', 'unsafe.txt', 'unsafe'),
        'workspace upload traversal rejection',
        RuntimeException::class
    );

    $actor = ['id' => 1];
    $settings = ['sys' => ['developer_tools_enabled' => 'Y', 'ai_code_assist_enabled' => 'Y']];
    assertSecuritySame(200, \RadAdmin\RadAdminCommunity::accessStatus('config', 'view', 'GET', $settings, $actor), 'Admin settings access');
    assertSecuritySame(405, \RadAdmin\RadAdminCommunity::accessStatus('config', 'archive', 'GET', $settings, $actor), 'Admin settings method');
    assertSecuritySame(200, \RadAdmin\RadAdminCommunity::accessStatus('space', 'setowner', 'GET', $settings, $actor), 'Workspace owner form');
    assertSecuritySame(200, \RadAdmin\RadAdminCommunity::accessStatus('space', 'setowner', 'POST', $settings, $actor), 'Workspace owner submission');
    assertSecuritySame(200, \RadAdmin\RadAdminCommunity::accessStatus('sso', 'issue', 'POST', $settings, $actor), 'SSO issue submission');
    assertSecuritySame(200, \RadAdmin\RadAdminCommunity::accessStatus('sso', 'configassistant', 'POST', $settings, $actor), 'SSO assistant submission');
    assertSecuritySame(200, \RadAdmin\RadAdminCommunity::accessStatus('ssoclient', 'view', 'POST', $settings, $actor), 'SSO client submission');
    $member = ['id' => 999];
    assertSecuritySame(200, \RadAdmin\RadAdminCommunity::accessStatus('microservice', 'view', 'GET', $settings, $actor), 'Microservicelets available by default');
    assertSecuritySame(200, \RadAdmin\RadAdminCommunity::accessStatus('controller', 'code', 'GET', $settings, $actor), 'Monaco code route available by default');
    assertSecuritySame(403, \RadAdmin\RadAdminCommunity::accessStatus('controller', 'code', 'GET', $settings, $member), 'Monaco privilege required');
    assertSecuritySame(405, \RadAdmin\RadAdminCommunity::accessStatus('appdata', 'tables', 'POST', $settings, $actor), 'application table method');
    assertSecuritySame(403, \RadAdmin\RadAdminCommunity::accessStatus('appdata', 'tables', 'GET', $settings, $member), 'application table privilege required');
    assertSecuritySame(405, \RadAdmin\RadAdminCommunity::accessStatus('notifications', 'restore', 'GET', $settings, $actor), 'notification restore requires POST');
    assertSecuritySame(200, \RadAdmin\RadAdminCommunity::accessStatus('notifications', 'restore', 'POST', $settings, $actor), 'notification restore route');
    $disabledTools = new DeveloperToolPolicy(['sys' => ['developer_tools_enabled' => 'N']], $actor);
    assertSecuritySame(false, $disabledTools->allowsTool('source_write'), 'disabled developer tool policy');
    $enabledAdminTools = new DeveloperToolPolicy($settings, $actor);
    assertSecuritySame(true, $enabledAdminTools->allowsTool('source_write'), 'system administrator tool policy');
    $unprivilegedTools = new DeveloperToolPolicy(['sys' => ['developer_tools_enabled' => 'Y']], ['id' => 999]);
    assertSecuritySame(false, $unprivilegedTools->allowsTool('source_write'), 'unprivileged developer tool policy');
    assertSecuritySame(false, $enabledAdminTools->allowsAi('code_assist_chat'), 'Admin AI disabled');
    assertSecuritySame(200, \RadAdmin\RadAdminCommunity::accessStatus('controller', 'viewall', 'GET', $settings, $actor), 'Admin code-tools route policy');
    assertSecuritySame(404, \RadAdmin\RadAdminCommunity::accessStatus('route', 'help-generate', 'POST', $settings, $actor), 'developer AI route policy');
    assertSecuritySame(403, \RadAdmin\RadAdminCommunity::accessStatus('appdata', 'browse', 'GET', $settings, ['id' => 999]), 'database browser permission');
    assertSecuritySame('/login/forgotpassword', \Core\Sys\Logger::safeRequestPath('/login/forgotpassword/fixture'), 'reset log redaction');
    assertSecuritySame('/appdata/view', \Core\Sys\Logger::safeRequestPath('/appdata/view?page=2'), 'route log normalization');
    $zip->open($zipPath);
    assertSecurityThrows(static fn () => SafeZipExtractor::extract($zip, $root . '/core'), 'ZIP traversal rejection', RuntimeException::class);
    $zip->close();

    $loginSource = (string)file_get_contents(dirname(__DIR__) . '/core/sys/LoginController.cls.php');
    if (str_contains($loginSource, "code === '000000'") || !str_contains($loginSource, 'rotateId()')) {
        throw new RuntimeException('Authentication hardening boundary is missing.');
    }
    $sessionSource = (string)file_get_contents(dirname(__DIR__) . '/core/sys/SessionManager.cls.php');
    if (str_contains($sessionSource, "['idle_timeout'] * 60") || !str_contains($sessionSource, 'session_regenerate_id(true)')) {
        throw new RuntimeException('Session timeout or rotation hardening is missing.');
    }
    $adminControllerSource = (string)file_get_contents(dirname(__DIR__) . '/core/sys/RadAdminController.cls.php');
    if (!str_contains($adminControllerSource, 'enforceCsrfForMutation') || !str_contains($adminControllerSource, 'MUTATING_EVENTS')) {
        throw new RuntimeException('RAD Admin mutation protection is missing.');
    }
    $assistantSource = (string)file_get_contents(dirname(__DIR__) . '/admin/classes/Codeassistapi.cls.php');
    if (preg_match('/\bexec\s*\(/', $assistantSource) || str_contains($assistantSource, 'function run_php')) {
        throw new RuntimeException('Arbitrary PHP execution returned to Code Assist.');
    }
} finally {
    removeSecurityFixture($root);
    removeSecurityFixture($outside);
}

echo "Security boundary test passed.\n";

function assertSecuritySame(mixed $expected, mixed $actual, string $label): void
{
    if ($expected !== $actual) {
        throw new RuntimeException($label . ' mismatch.');
    }
}

function assertSecurityThrows(callable $callback, string $label, string $exceptionClass = InvalidArgumentException::class): void
{
    try {
        $callback();
    } catch (Throwable $exception) {
        if ($exception instanceof $exceptionClass) {
            return;
        }
        throw $exception;
    }
    throw new RuntimeException($label . ' did not throw.');
}

function removeSecurityFixture(string $path): void
{
    if (is_link($path) || is_file($path)) {
        @unlink($path);
        return;
    }
    if (!is_dir($path)) {
        return;
    }
    foreach (scandir($path) ?: [] as $entry) {
        if ($entry === '.' || $entry === '..') {
            continue;
        }
        removeSecurityFixture($path . '/' . $entry);
    }
    @rmdir($path);
}
