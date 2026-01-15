<?php

use Illuminate\Support\Facades\Route;

foreach (config('tenancy.central_domains') as $domain) {
    Route::domain($domain)->group(function () {
        Route::get('/', function () {
            return view('welcome');
        });
        Route::resource('tenants', App\Http\Controllers\TenantController::class)->only(['create', 'store']);
    });
}