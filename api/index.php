<?php

// Siapkan direktori sementara yang dapat ditulis pada lingkungan serverless Vercel
$tmpDirs = [
    '/tmp/storage/framework/views',
    '/tmp/storage/framework/cache/data',
    '/tmp/storage/framework/sessions',
    '/tmp/storage/logs',
    '/tmp/bootstrap/cache',
];

foreach ($tmpDirs as $dir) {
    if (! is_dir($dir)) {
        mkdir($dir, 0755, true);
    }
}

// Teruskan request Vercel ke entry point publik Laravel
require __DIR__.'/../public/index.php';
