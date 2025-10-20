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
        Schema::create('companies', function (Blueprint $table) {
            $table->id();

            $table->string('razon_social');
            $table->string('ruc')->unique();
            $table->string('direccion');

            // Para emitir comprobantes de pago (boletas, facturas) electrónicos
            // se necesita crear un usuario SOL secundario en SUNAT
            $table->string('sol_user')->nullable();
            $table->string('sol_pass')->nullable();
            // Ruta del certificado digital que se adquiere de SUNAT
            $table->string('certificate_path')->nullable();

            // Para emitir notas de crédito se debe hacer via API
            // para eso se necesita un client_id y client_secret 
            // proporcionados por SUNAT
            $table->string('api_client_id')->nullable();
            $table->string('api_client_secret')->nullable();

            // no olvidar ejecutar
            // php artisan db:seed

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('companies');
    }
};
