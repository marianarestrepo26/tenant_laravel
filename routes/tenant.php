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
        return 'This is your multi-tenant application. The id of the current tenant is ' . tenant('id') . ' <a href="/login">Login</a>';
    });

    Route::get('/login', [App\Http\Controllers\TenantAuthController::class, 'login'])->name('tenant.login');
    Route::post('/login', [App\Http\Controllers\TenantAuthController::class, 'authenticate']);
    Route::post('/logout', [App\Http\Controllers\TenantAuthController::class, 'logout'])->name('tenant.logout');

    Route::get('/dashboard', function () {
        return view('tenant.dashboard');
    })->middleware('auth')->name('dashboard');
});


