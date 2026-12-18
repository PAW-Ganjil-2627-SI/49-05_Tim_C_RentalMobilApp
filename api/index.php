<?php

// Ensure writable /tmp directories exist on Vercel's read-only serverless filesystem
foreach ([
    '/tmp/storage/framework/views',
    '/tmp/storage/framework/cache',
    '/tmp/storage/framework/sessions',
    '/tmp/storage/logs',
    '/tmp/bootstrap/cache',
] as $dir) {
    if (! is_dir($dir)) {
        mkdir($dir, 0755, true);
    }
}

// Forward Vercel requests to Laravel's public entry point
require __DIR__.'/../public/index.php';
