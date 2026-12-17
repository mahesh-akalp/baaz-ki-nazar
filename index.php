<?php

/**
 * Laravel - A PHP Framework For Web Artisans
 * Root directory router/proxy wrapper for shared hosting environments.
 */

$uri = urldecode(
    parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH) ?? ''
);

// If the requested static resource exists inside /public, let the web server serve it directly
if ($uri !== '/' && file_exists(__DIR__.'/public'.$uri)) {
    return false;
}

// Forward execution to the Laravel front controller
require_once __DIR__.'/public/index.php';
