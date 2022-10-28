<?php

$dbHost = getenv('DB_HOST');
$dbUser = getenv('DB_USER');
$dbPassword = getenv('DB_PASSWORD');
$dbName = getenv('DB_NAME');

if (!$dbHost || !$dbUser || $dbPassword === false || !$dbName) {
    http_response_code(500);
    exit('Database configuration is missing.');
}

try {
    $mysqli = @new mysqli($dbHost, $dbUser, $dbPassword, $dbName);
} catch (mysqli_sql_exception $e) {
    http_response_code(500);
    exit('Database connection failed.');
}
unset($dbHost, $dbUser, $dbPassword, $dbName);

if ($mysqli->connect_errno) {
    http_response_code(500);
    exit('Database connection failed.');
}
