<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateTenantsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up(): void
    {
        Schema::create('tenants', function (Blueprint $table) {
            $table->string('id')->primary();

            // Un tenant = un negocio (un RUC)
            $table->string('ruc', 11)->nullable()->unique();
            $table->string('razon_social')->nullable();
            $table->string('plantilla')->default('polleria'); // rubro: polleria, restaurante, bodega...
            $table->string('estado')->default('activo');     // activo, suspendido (TEN-07)

            $table->timestamps();
            $table->json('data')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down(): void
    {
        Schema::dropIfExists('tenants');
    }
}
