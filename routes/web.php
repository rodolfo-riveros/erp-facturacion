<?php

use Illuminate\Support\Facades\Route;

/*
| Rutas del dominio central: alta de negocios, planes y módulos.
| Las rutas de cada negocio están en routes/tenant.php.
*/
foreach (config('tenancy.central_domains') as $domain) {
    Route::domain($domain)->group(function () {
        Route::get('/', function () {
            return view('welcome');
        })->name('central.home');
    });
}
