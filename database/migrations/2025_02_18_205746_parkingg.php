<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('Administrador', function (Blueprint $table) {
            $table->id('id_admin');
            $table->string('nombre',length:80);
            $table->string('apellidos',length:80);
            $table->string('email',length:30)->unique();
            $table->string('contrasena',length:30);
            $table->timestamps();
        });

        Schema::create('Conductor', function (Blueprint $table) {
            $table->id('id_con');
            $table->string('email', 30)->unique();
            $table->string('contrasena', 80);
            $table->timestamps();
        });


        Schema::create('Vehiculo', function (Blueprint $table) {
            $table->id('id_vehi');
            $table->string('placa', 80);
            $table->enum('tipo_vehiculo', ['automovil', 'colectivo']);
            $table->unsignedBigInteger('id_con')->nullable();
            $table->timestamps();

            $table->foreign('id_con')->references('id_con')->on('Conductor');
        });
        
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        //
    }
};
