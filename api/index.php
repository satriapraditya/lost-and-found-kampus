<?php

$tmpDir = '/tmp';
$dirs = [
    $tmpDir . '/bootstrap/cache',
    $tmpDir . '/storage/framework/views',
    $tmpDir . '/storage/framework/cache/data',
    $tmpDir . '/storage/framework/sessions',
    $tmpDir . '/storage/logs',
];

foreach ($dirs as $dir) {
    if (!is_dir($dir)) {
        mkdir($dir, 0777, true);
    }
}

$envVars = [
    'APP_PACKAGES_CACHE' => $tmpDir . '/bootstrap/cache/packages.php',
    'APP_SERVICES_CACHE' => $tmpDir . '/bootstrap/cache/services.php',
    'APP_ROUTES_CACHE'   => $tmpDir . '/bootstrap/cache/routes.php',
    'APP_CONFIG_CACHE'   => $tmpDir . '/bootstrap/cache/config.php',
    'APP_EVENTS_CACHE'   => $tmpDir . '/bootstrap/cache/events.php',
    'VIEW_COMPILED_PATH' => $tmpDir . '/storage/framework/views',
];

foreach ($envVars as $key => $value) {
    putenv("$key=$value");
    $_ENV[$key] = $value;
    $_SERVER[$key] = $value;
}

require __DIR__ . '/../public/index.php';