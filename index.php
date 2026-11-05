<?php

// Submap waarin de app draait (bijv. '/stemadvies-numerouno-cms'), leeg als hij in de webroot of via CLI server draait
$basePath = '';
if (php_sapi_name() !== 'cli-server') {
    $scriptDir = rtrim(str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'] ?? '/')), '/');
    if ($scriptDir !== '' && $scriptDir !== '.') {
        $basePath = $scriptDir;
    }
}
define('BASE_PATH', $basePath);

// Haal de submap van de URI af zodat de router met paden als '/login' blijft werken
if (BASE_PATH !== '' && str_starts_with($_SERVER['REQUEST_URI'] ?? '', BASE_PATH)) {
    $_SERVER['REQUEST_URI'] = substr($_SERVER['REQUEST_URI'], strlen(BASE_PATH)) ?: '/';
}

if (
    parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) === '/' &&
    ($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'GET'
) {
    header('Location: ' . BASE_PATH . '/login', true, 302);
    exit;
}

ini_set('display_errors', 1); ini_set('display_startup_errors', 1); error_reporting(E_ALL);

require_once __DIR__ . '/autoloader.php';
require_once __DIR__ . '/Router.php';

$composerAutoload = __DIR__ . '/vendor/autoload.php';
if (file_exists($composerAutoload)) {
    require_once $composerAutoload;
}

session_start();

$router = new Router();

$groups = ['web', 'api'];

foreach ($groups as $group) {
    foreach (glob(__DIR__ . "/controllers/{$group}/*.php") as $file) {
        $className = pathinfo($file, PATHINFO_FILENAME);
        if ($className === 'DatabaseController') continue;

        $fullClass = "controllers\\{$group}\\{$className}";
        new $fullClass($router);
    }
}

foreach (['controllers_admin', 'controllers_parties'] as $folder) {
    foreach (glob(__DIR__ . "/{$folder}/*.php") as $file) {
        $className = pathinfo($file, PATHINFO_FILENAME);
        if (str_ends_with($className, 'DatabaseController')) continue;

        $fullClass = "{$folder}\\{$className}";
        new $fullClass($router);
    }
}

foreach ($groups as $group) {
    foreach (glob(__DIR__ . "/controllers_admin/{$group}/*.php") as $file) {
        $className = pathinfo($file, PATHINFO_FILENAME);
        if ($className === 'AdminDatabaseController') continue;

        $fullClass = "controllers_admin\\{$group}\\{$className}";
        new $fullClass($router);
    }
}
foreach ($groups as $group) {
    foreach (glob(__DIR__ . "/controllers_parties/{$group}/*.php") as $file) {
        $className = pathinfo($file, PATHINFO_FILENAME);
        if ($className === 'PartiesDatabaseController') continue;

        $fullClass = "controllers_parties\\{$group}\\{$className}";
        new $fullClass($router);
    }
}

$router->dispatch();