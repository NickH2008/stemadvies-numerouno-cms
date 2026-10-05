<?php
spl_autoload_register(function ($class) {

    $className = basename(str_replace('\\', '/', $class));

    $paths = [
        __DIR__ . '/controllers_party/',
        __DIR__ . '/controllers_party/web/',
        __DIR__ . '/controllers_party/api/',
        __DIR__ . '/services/',
        __DIR__ . '/parties/',
        __DIR__ . '/component/',
        __DIR__ . '/repositories/',



//      ==========  ADMIN =============
        __DIR__ . '/controllers_admin/',
        __DIR__ . '/controllers_admin/web/',
        __DIR__ . '/controllers_admin/api/',
        __DIR__. '/services_admin/',
        __DIR__. '/repositories_admin/',


//      ==========  Parties =============
        __DIR__ . '/controllers_parties/',
        __DIR__ . '/controllers_parties/web/',
        __DIR__ . '/controllers_parties/api/',
        __DIR__. '/services_parties/',
        __DIR__. '/repositories_parties/',
    ];

    foreach ($paths as $path) {
        $file = $path . $className . '.php';
        if (file_exists($file)) {
            require_once $file;
            return;
        }
    }
});

$envFile = __DIR__ . '/.env';

if (file_exists($envFile)) {
    $lines = file($envFile, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
    foreach ($lines as $line) {
        if (strpos(trim($line), '#') === 0) continue; // Skip comments
        [$key, $value] = explode('=', $line, 2);
        $value = trim($value, "\"'"); // Remove quotes
        putenv(trim($key) . '=' . $value);
    }
}
