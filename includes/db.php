<?php
$host = getenv('DB_HOST') ?: '';
$user = getenv('DB_USER') ?: '';
$pass = getenv('DB_PASS') ?: '';
$name = getenv('DB_NAME') ?: '';

if ($host === '' || $user === '' || $name === '') {
    http_response_code(500);
    exit('Database is not configured. Add DB_HOST, DB_USER, DB_PASS and DB_NAME in Vercel Environment Variables.');
}

$connection = mysqli_init();
mysqli_options($connection, MYSQLI_OPT_CONNECT_TIMEOUT, 5);
if (!mysqli_real_connect($connection, $host, $user, $pass, $name)) {
    http_response_code(500);
    exit('Database connection failed. Check your Vercel database environment variables.');
}
mysqli_set_charset($connection, 'utf8mb4');
?>
