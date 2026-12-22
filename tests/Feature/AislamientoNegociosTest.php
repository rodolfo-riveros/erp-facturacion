<?php

use App\Models\Tenant;
use App\Models\User;

// TEN-02: un negocio no ve los datos de otro.
it('crea una base por negocio y no mezcla sus usuarios', function () {
    $a = Tenant::create(['id' => 'prueba-a', 'ruc' => '20111111111', 'razon_social' => 'A']);
    $b = Tenant::create(['id' => 'prueba-b', 'ruc' => '20222222222', 'razon_social' => 'B']);

    try {
        $a->run(fn () => User::create(['name' => 'Mozo A', 'password' => 'x']));

        expect($a->run(fn () => User::pluck('name')->all()))->toBe(['Mozo A'])
            ->and($b->run(fn () => User::count()))->toBe(0)
            ->and($b->run(fn () => Spatie\Permission\Models\Role::where('name', 'mozo')->exists()))->toBeTrue();
    } finally {
        $a->delete(); // borra también su base de datos
        $b->delete();
    }
});

it('responde 404 en un subdominio sin negocio', function () {
    $this->get('http://no-existe.localhost/')->assertNotFound();
});
