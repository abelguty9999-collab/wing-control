<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('detalle_pedido_salsa', function (Blueprint $table) {
            $table->foreignId('detalle_pedido_id')
                  ->constrained('detalle_pedidos')
                  ->cascadeOnDelete();
            $table->foreignId('salsa_id')
                  ->constrained('salsas')
                  ->restrictOnDelete();
            $table->primary(['detalle_pedido_id', 'salsa_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('detalle_pedido_salsa');
    }
};
