<?php
$requested = $_GET['path'] ?? 'index.php';
$requested = ltrim($requested, '/');
$requested = str_replace('\\', '/', $requested);

if ($requested === '' || $requested === 'index.php') {
    $requested = 'index.php';
}

$base = realpath(__DIR__ . '/..');
$target = realpath($base . '/' . $requested);

if (!$target || strpos($target, $base . DIRECTORY_SEPARATOR) !== 0 || !is_file($target)) {
    http_response_code(404);
    exit('Not Found');
}

if (strtolower(pathinfo($target, PATHINFO_EXTENSION)) !== 'php') {
    http_response_code(404);
    exit('Not Found');
}

chdir($base);
$_SERVER['SCRIPT_FILENAME'] = $target;
$_SERVER['SCRIPT_NAME'] = '/' . $requested;
$_SERVER['PHP_SELF'] = '/' . $requested;
require $target;
