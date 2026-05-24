<?php

declare(strict_types=1);

use Illuminate\Support\Facades\Route;
use Stancl\Tenancy\Middleware\InitializeTenancyByDomain;
use Stancl\Tenancy\Middleware\PreventAccessFromCentralDomains;

/*
|--------------------------------------------------------------------------
| Tenant Routes
|--------------------------------------------------------------------------
|
| Here you can register the tenant routes for your application.
| These routes are loaded by the TenantRouteServiceProvider.
|
| Feel free to customize them however you want. Good luck!
|
*/

Route::middleware([
    'web',
    InitializeTenancyByDomain::class,
    PreventAccessFromCentralDomains::class,
])->group(function () {
    Route::get('/', function () {
        $controller = app(\App\Http\Controllers\TenantDayController::class);

        return tenant('id') === 'bar'
            ? $controller->barIndex()
            : $controller->index();
    })->name('tenant.home');

    Route::get('/standard', function () {
        return app(\App\Http\Controllers\TenantDayController::class)->index();
    })->name('tenant.index');

    Route::get('/bar', function () {
        return app(\App\Http\Controllers\TenantDayController::class)->barIndex();
    })->name('tenant.bar.index');
});
