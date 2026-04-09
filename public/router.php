<?php

/**
 * Router script for PHP built-in development server.
 * Start with: php -S localhost:8080 -t public/ server.php
 *
 * This ensures:
 * - Static assets (CSS/JS/images) served directly from public/
 * - All other requests (including those matching physical dirs like /admin)
 *   go through CodeIgniter's front controller
 */

$uri = urldecode(parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH));

// If this is a real static file (not a directory), let PHP serve it directly
if ($uri !== '/' && file_exists(__DIR__ . $uri) && !is_dir(__DIR__ . $uri)) {
    return false;
}

// Everything else goes through CodeIgniter's index.php
require __DIR__ . '/index.php';
