<?php

use Illuminate\Support\Facades\Broadcast;

/*
| Todos los negocios comparten el mismo servidor Reverb, así que cada canal
| lleva el id del negocio: "negocio.{tenant}.…". Sin ese prefijo, el usuario 1
| de un negocio escucharía los avisos del usuario 1 de otro (TEN-02, TEN-03).
*/

Broadcast::channel('negocio.{tenant}.App.Models.User.{id}', function ($user, $tenant, $id) {
    return $tenant === tenant('id') && (string) $user->id === (string) $id;
});

// Comandas por estación: cocina, horno, parrilla, bar.
Broadcast::channel('negocio.{tenant}.local.{local}.estacion.{estacion}', function ($user, $tenant) {
    return $tenant === tenant('id');
});

// Cuentas abiertas para caja.
Broadcast::channel('negocio.{tenant}.local.{local}.caja', function ($user, $tenant) {
    return $tenant === tenant('id');
});
