#!/usr/bin/env php
<?php
declare(strict_types=1);

if (PHP_SAPI !== 'cli') {
    http_response_code(404);
    exit;
}

define('RAD_QUEUE_MASTER_ENTRY', true);
require __DIR__ . '/queue.php';
