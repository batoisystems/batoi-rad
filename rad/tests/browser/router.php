<?php
declare(strict_types=1);

$root = dirname(__DIR__, 3) . '/public_html';
$path = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH);
if (is_string($path) && str_starts_with($path, '/assets/')) {
    $asset = realpath($root . rawurldecode($path));
    if ($asset !== false && str_starts_with($asset, $root . '/assets/') && is_file($asset)
        && preg_match('/\.(?:css|js|svg|png|jpe?g|webp|woff2?)\z/i', $asset)
    ) {
        return false;
    }
}
require $root . '/index.php';
