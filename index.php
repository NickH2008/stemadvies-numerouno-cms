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
foreach (glob(__DIR__ . '/controllers_admin/*.php') as $file) {
    $className = pathinfo($file, PATHINFO_FILENAME);
    $fullClass = 'controllers_admin\\' . $className;
    new $fullClass($router);
}

$router->dispatch();