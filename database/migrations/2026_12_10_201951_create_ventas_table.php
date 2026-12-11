<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('ventas', function (Blueprint $table) {
            $table->id();
            $table->foreignId('pedido_id')
                  ->unique()
                  ->constrained('pedidos')
                  ->restrictOnDelete();
            $table->foreignId('user_id')
                  ->constrained('users')
                  ->restrictOnDelete();
            $table->foreignId('metodo_pago_id')
                  ->constrained('metodos_pago')
                  ->restrictOnDelete();
            $table->decimal('total', 10, 2);
            $table->date('fecha_venta');
            $table->timestamps();

            $table->index(['fecha_venta']);
            $table->index(['user_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('ventas');
    }
};
