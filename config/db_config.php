<?php
$env = [];
$path = __DIR__ . '/../.env';

if (!is_readable($path)) {
    throw new RuntimeException('.env niet gevonden: ' . $path);
}

foreach (file($path, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES) as $line) {
    $line = trim($line);
    if ($line === '' || $line[0] === '#' || !str_contains($line, '=')) {
        continue;
    }
    [$key, $value] = explode('=', $line, 2);
    $env[trim($key)] = trim(trim($value), "\"'");
}

return [
    'servername' => $env['DB_HOST'],
    'username'   => $env['DB_USER'],
    'password'   => $env['DB_PASS'],
    'dbname'     => $env['DB_NAME'],
];