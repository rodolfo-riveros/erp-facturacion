<?php

declare(strict_types=1);

use Illuminate\Support\Facades\Broadcast;
use Illuminate\Support\Facades\Route;
use Stancl\Tenancy\Middleware\InitializeTenancyByDomain;
use Stancl\Tenancy\Middleware\PreventAccessFromCentralDomains;

/*
| Rutas de cada negocio (tenant). El negocio se identifica por su dominio,
| por ejemplo polleria-demo.localhost en desarrollo.
*/

$tenantMiddleware = [
    'web',
    InitializeTenancyByDomain::class,
    PreventAccessFromCentralDomains::class,
];

// Autorización de canales en vivo (Reverb) dentro del negocio (TEN-03).
Broadcast::routes(['middleware' => $tenantMiddleware]);
require base_path('routes/channels.php');

Route::middleware($tenantMiddleware)->group(function () {
    Route::livewire('/', 'pages::inicio')->name('tenant.home');
});
