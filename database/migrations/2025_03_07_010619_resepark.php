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
        Schema::create('Parking', function (Blueprint $table) {
            $table->id('id_parking');
            $table->dateTime('ingreso')->nullable();
            $table->dateTime('salida')->nullable();
            $table->dateTime('reserva')->nullable();
            $table->unsignedBigInteger('id_est');
            $table->unsignedBigInteger('id_vehi');
            $table->decimal('total_pagar', 8, 2)->nullable();
            $table->unsignedBigInteger('id_pago')->nullable();
            $table->timestamps();

            $table->foreign('id_est')->references('id_est')->on('Estacionamiento');
            $table->foreign('id_vehi')->references('id_vehi')->on('Vehiculo');
            $table->foreign('id_pago')->references('id_pago')->on('Tipo_pago');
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
