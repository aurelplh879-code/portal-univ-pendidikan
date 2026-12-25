<?php

use Illuminate\Foundation\Application;
use Illuminate\Http\Request;

define('LARAVEL_START', microtime(true));

/*
|--------------------------------------------------------------------------
| Vercel Serverless Entrypoint
|--------------------------------------------------------------------------
|
| Filesystem Vercel bersifat read-only kecuali /tmp. Arahkan cache bootstrap,
| compiled Blade, dan storage sementara ke /tmp agar Laravel tidak gagal
| menulis ke bootstrap/cache atau storage/.
|
*/

$tmpRoot = is_writable('/tmp') ? '/tmp' : rtrim(sys_get_temp_dir(), '/\\');
$tmpCacheDir = "{$tmpRoot}/bootstrap/cache";
$tmpStorageDir = "{$tmpRoot}/storage";

$configuredViews = getenv('VIEW_COMPILED_PATH');
$compiledViews = (is_string($configuredViews)
    && str_starts_with($configuredViews, $tmpRoot.DIRECTORY_SEPARATOR)
    && ! str_contains($configuredViews, '..'))
    ? rtrim($configuredViews, '/\\')
    : "{$tmpStorageDir}/framework/views";

foreach ([
    $tmpCacheDir,
    $compiledViews,
    "{$tmpStorageDir}/framework/cache/data",
    "{$tmpStorageDir}/framework/sessions",
    "{$tmpStorageDir}/app/public",
    "{$tmpStorageDir}/app/private",
    "{$tmpStorageDir}/logs",
] as $dir) {
    if (! is_dir($dir) && ! @mkdir($dir, 0777, true) && ! is_dir($dir)) {
        throw new RuntimeException("Unable to create writable serverless directory: {$dir}");
    }
}

// Fallback aman Vercel jika env belum di-set di scope Preview/Production.
foreach ([
    'LOG_CHANNEL' => 'stderr',
    'QUEUE_CONNECTION' => 'sync',
] as $key => $default) {
    $current = $_ENV[$key] ?? $_SERVER[$key] ?? getenv($key);

    if ($current === false || $current === null || $current === '') {
        putenv("{$key}={$default}");
        $_ENV[$key] = $default;
        $_SERVER[$key] = $default;
    }
}

$serverlessEnv = [
    'APP_CONFIG_CACHE' => "{$tmpCacheDir}/config.php",
    'APP_EVENTS_CACHE' => "{$tmpCacheDir}/events.php",
    'APP_PACKAGES_CACHE' => "{$tmpCacheDir}/packages.php",
    'APP_ROUTES_CACHE' => "{$tmpCacheDir}/routes-v7.php",
    'APP_SERVICES_CACHE' => "{$tmpCacheDir}/services.php",
    'VIEW_COMPILED_PATH' => $compiledViews,
];

foreach ($serverlessEnv as $key => $value) {
    putenv("{$key}={$value}");
    $_ENV[$key] = $value;
    $_SERVER[$key] = $value;
}

if (file_exists($maintenance = __DIR__.'/../storage/framework/maintenance.php')) {
    require $maintenance;
}

require __DIR__.'/../vendor/autoload.php';

/** @var Application $app */
$app = require __DIR__.'/../bootstrap/app.php';
$app->useStoragePath($tmpStorageDir);

$app->handleRequest(Request::capture());
