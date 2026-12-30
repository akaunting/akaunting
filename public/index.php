<?php

/**
 * @package     Akaunting
 * @copyright   2017-2023 Akaunting. All rights reserved.
 * @license     BSL; see LICENSE.txt
 * @link        https://akaunting.com
 */

use Illuminate\Contracts\Http\Kernel;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use Livewire\Livewire;

define('LARAVEL_START', microtime(true));

$_ENV['LIVEWIRE_ASSET_URL'] = $_ENV['LIVEWIRE_ASSET_URL'] ?? './';

/*
|--------------------------------------------------------------------------
| Give The Static Files Out Of The Public Folder
|--------------------------------------------------------------------------
|
| The web server can't reach the files of the modules here, because they are
| not in the public folder. They are given before the framework starts, so
| the cached routes of the application have no effect on them.
|
*/

require __DIR__.'/../bootstrap/assets.php';

/*
|--------------------------------------------------------------------------
| Check If The Application Is Under Maintenance
|--------------------------------------------------------------------------
|
| If the application is in maintenance / demo mode via the "down" command
| we will load this file so that any pre-rendered content can be shown
| instead of starting the framework, which could cause an exception.
|
*/

if (file_exists($maintenance = __DIR__.'/../storage/framework/maintenance.php')) {
    require $maintenance;
}

/*
|--------------------------------------------------------------------------
| Register The Auto Loader
|--------------------------------------------------------------------------
|
| Composer provides a convenient, automatically generated class loader for
| this application. We just need to utilize it! We'll simply require it
| into the script here so we don't need to manually load our classes.
|
*/

require __DIR__.'/../vendor/autoload.php';

/*
|--------------------------------------------------------------------------
| Run The Application
|--------------------------------------------------------------------------
|
| Once we have the application, we can handle the incoming request using
| the application's HTTP kernel. Then, we will send the response back
| to this client's browser, allowing them to enjoy our application.
|
*/

$app = require_once __DIR__.'/../bootstrap/app.php';

// After the .env file is read, so that the address of the assets there is not lost
$app->afterLoadingEnvironment(function () {
    if (empty(env('ASSET_URL'))) {
        $_SERVER['ASSET_URL'] = $_ENV['ASSET_URL'] = './';
    }
});

$app->booted(function () {
    Livewire::setScriptRoute(function ($handle) {
        $base = request()->getBasePath();
        $base = str_replace('/public', '', $base);
        
        return Route::get($base . '/vendor/livewire/livewire/dist/livewire.min.js', $handle);
    });
});

$kernel = $app->make(Kernel::class);

$response = $kernel->handle(
    $request = Request::capture()
)->send();

$kernel->terminate($request, $response);
