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
    Schema::create('polizas', function (Blueprint $table) {
        $table->id();
        $table->foreignId('cliente_id')->constrained('clientes')->onDelete('cascade');
        $table->foreignId('aseguradora_id')->constrained('aseguradoras');
        $table->foreignId('ramo_id')->constrained('ramos');
        $table->foreignId('estado_pago_id')->constrained('estados_pago');
        $table->string('numero_poliza')->unique();
        $table->date('fecha_inicio');
        $table->date('fecha_vencimiento');
        $table->decimal('prima', 10, 2);
        $table->text('observaciones')->nullable();
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('polizas');
    }
};
