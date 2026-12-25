<?php

use Illuminate\Foundation\Application;
use Illuminate\Http\Request;

define('LARAVEL_START', microtime(true));

/*
|--------------------------------------------------------------------------
| Vercel Serverless Entrypoint
|--------------------------------------------------------------------------
|
| Filesystem Vercel bersifat read-only kecuali /tmp. Arahkan hasil kompilasi
| Blade ke /tmp agar Laravel tidak mencoba menulis ke storage/framework/views.
|
*/

$compiledViews = getenv('VIEW_COMPILED_PATH') ?: '/tmp/views';

if (! is_dir($compiledViews)) {
    mkdir($compiledViews, 0777, true);
}

putenv("VIEW_COMPILED_PATH={$compiledViews}");
$_ENV['VIEW_COMPILED_PATH'] = $compiledViews;
$_SERVER['VIEW_COMPILED_PATH'] = $compiledViews;

if (file_exists($maintenance = __DIR__.'/../storage/framework/maintenance.php')) {
    require $maintenance;
}

require __DIR__.'/../vendor/autoload.php';

/** @var Application $app */
$app = require __DIR__.'/../bootstrap/app.php';

$app->handleRequest(Request::capture());
