<?php

return [
    'servername' => getenv('DB_HOST') ?: 'localhost',
    'username'   => getenv('DB_USER') ?: 'root',
    'password'   => getenv('DB_PASS') ?: '1234',
    'dbname'     => getenv('DB_NAME') ?: 'cleanstone',
];