<?php
declare(strict_types=1);

use Core\Sys\RadAdminController;

require_once dirname(__DIR__) . '/core/sys/RadAdminController.cls.php';

$path = $argv[1] ?? '';
$zip = new ZipArchive();
if ($path === '' || $zip->open($path, ZipArchive::RDONLY) !== true) {
    throw new RuntimeException('Supply the standard RAD archive to verify its versioned Admin assets.');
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
    if ($path === false || !str_starts_with($path, $root) || $path === $root . '.htaccess') {
        continue;
    }
    $asset = substr($path, strlen($prefix));
    if (!str_starts_with($path, $prefix) || !RadAdminController::isPublicAsset($asset)) {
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
foreach (['rad-admin.css', 'monaco/min/vs/loader.js', 'uif/uif.css', 'uif/uif.iife.js'] as $asset) {
    if (!isset($shipped[$asset])) {
        throw new RuntimeException('Missing required versioned Admin asset: ' . $asset);
    }
}
if ($shipped['uif/uif.iife.js'] !== ($manifest['files']['public_html/assets/uif/uif.iife.js'] ?? null)) {
    throw new RuntimeException('The public and Admin UIF bundles differ.');
}

echo 'Verified ' . count($shipped) . " versioned Admin assets in the standard ZIP.\n";
