<?php
namespace Core\Sys;

class FileStorageController {
    public function __construct(private array $runData, View $view, ErrorHandler $errorHandler) {
    }

    public function handle(): void {
        $method = $this->runData['request']->method;
        if (!in_array($method, ['GET', 'HEAD'], true)) {
            header('Allow: GET, HEAD', true, 405);
            return;
        }

        // Legacy upload paths have no per-file access metadata. The platform
        // administrator is the only principal authorized to browse every bucket.
        $entity = $this->runData['entity'] ?? [];
        if (empty($entity['is_logged_in']) || (int)($entity['id'] ?? 0) !== 1) {
            http_response_code(404);
            return;
        }

        $base = $this->runData['config']['dir']['data_uploads'] ?? '';
        $segments = array_map('rawurldecode', array_slice($this->runData['route']['pathparts'], 1));
        $path = is_dir($base) ? (new SafePath($base))->existing(implode('/', $segments)) : null;
        if ($path === null || !is_file($path) || !is_readable($path)) {
            http_response_code(404);
            return;
        }

        header('Content-Type: application/octet-stream');
        header('Content-Disposition: attachment; filename*=UTF-8\'\'' . rawurlencode(basename($path)));
        header('X-Content-Type-Options: nosniff');
        header('Cache-Control: private, no-store');
        header('Content-Length: ' . filesize($path));
        if ($method === 'GET') {
            readfile($path);
        }
    }
}
