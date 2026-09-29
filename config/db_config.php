<?php
$env = parse_ini_file(__DIR__ . '/../.env');

return [
    'servername' => $env['DB_HOST'],
    'username'   => $env['DB_USER'],
    'password'   => $env['DB_PASS'],
    'dbname'     => $env['DB_NAME'],
];