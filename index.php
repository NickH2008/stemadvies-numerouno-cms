<?php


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
    foreach ($groups as $group) {
        foreach (glob(__DIR__ . "/controllers_admin/{$group}/*.php") as $file) {
            $className = pathinfo($file, PATHINFO_FILENAME);
            if ($className === 'DatabaseController') continue;

            $fullClass = "controllers_admin\\{$group}\\{$className}";
            new $fullClass($router);
        }
    }
    foreach ($groups as $group) {
        foreach (glob(__DIR__ . "/controllers_parties/{$group}/*.php") as $file) {
            $className = pathinfo($file, PATHINFO_FILENAME);
            if ($className === 'DatabaseController') continue;

            $fullClass = "controllers_parties\\{$group}\\{$className}";
            new $fullClass($router);
        }
    }
}

$router->dispatch();