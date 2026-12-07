<?php
declare(strict_types=1);

use Core\Sys\RadAdminController;

require_once dirname(__DIR__) . '/core/sys/RadAdminController.cls.php';

$path = $argv[1] ?? '';
$zip = new ZipArchive();
if ($path === '' || $zip->open($path, ZipArchive::RDONLY) !== true) {
    throw new RuntimeException('Supply the standard RAD archive to verify its versioned Admin assets.');
}
if ($zip->locateName('.git') !== false) {
    throw new RuntimeException('The standard archive contains Git worktree metadata.');
}
$revision = trim((string)$zip->getFromName(RadAdminController::ASSET_REVISION_FILE));
if (!preg_match('/\A[a-f0-9]{64}\z/', $revision)) {
    throw new RuntimeException('The standard archive must declare an Admin asset revision.');
}
$root = 'public_html' . RadAdminController::STATIC_ASSET_PREFIX;
$prefix = $root . $revision . '/';
$manifest = json_decode((string)$zip->getFromName('RELEASE-MANIFEST.json'), true, flags: JSON_THROW_ON_ERROR);
$shipped = [];
for ($index = 0; $index < $zip->numFiles; $index++) {
    $path = $zip->getNameIndex($index);
    if (is_string($path) && preg_match('#\A(?:rad/admin/assets/|public_html/assets/rad-admin/[a-f0-9]{64}/)(?:bootstrap|jquery)/#i', $path)) {
        throw new RuntimeException('The standard archive contains a retired Admin dependency: ' . $path);
    }
    if ($path === false || !str_starts_with($path, $root) || $path === $root . '.htaccess') {
        continue;
    }
    $asset = substr($path, strlen($prefix));
    if (!str_starts_with($path, $prefix) || !RadAdminController::isPublicAsset($asset) || str_starts_with($asset, 'uif/')) {
        throw new RuntimeException('Unexpected file in the public Admin asset tree: ' . $path);
    }
    $contents = $zip->getFromIndex($index);
    if ($contents === false || hash('sha256', $contents) !== ($manifest['files'][$path] ?? null)) {
        throw new RuntimeException('The release manifest does not match the Admin asset: ' . $path);
    }
    if ($zip->locateName('rad/admin/assets/' . $asset) !== false) {
        throw new RuntimeException('The standard ZIP contains two copies of an Admin asset: ' . $asset);
    }
    $shipped[$asset] = $manifest['files'][$path];
}

ksort($shipped, SORT_STRING);
$digest = hash_init('sha256');
foreach ($shipped as $name => $sha) {
    hash_update($digest, $name . "\0" . $sha . "\n");
}
if (hash_final($digest) !== $revision || $zip->locateName($root . '.htaccess') === false) {
    throw new RuntimeException('The published Admin asset tree or web server rules are incomplete.');
}
foreach (['rad-admin.css', 'rad-admin.js', 'monaco/min/vs/loader.js'] as $asset) {
    if (!isset($shipped[$asset])) {
        throw new RuntimeException('Missing required versioned Admin asset: ' . $asset);
    }
}
foreach (['uif.css', 'uif.iife.js'] as $file) {
    $path = 'public_html/assets/uif/' . $file;
    $contents = $zip->getFromName($path);
    if ($contents === false || hash('sha256', $contents) !== ($manifest['files'][$path] ?? null)
        || $zip->locateName('rad/admin/assets/uif/' . $file) !== false) {
        throw new RuntimeException('The shared UIF asset is incomplete or duplicated: ' . $file);
    }
}

echo 'Verified ' . count($shipped) . " versioned Admin assets in the standard ZIP.\n";
