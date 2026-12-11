<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('movimientos_inventario', function (Blueprint $table) {
            $table->id();
            $table->foreignId('ingrediente_id')
                  ->constrained('ingredientes')
                  ->restrictOnDelete();
            $table->string('tipo', 10)->comment('entrada, salida');
            $table->decimal('cantidad', 10, 3);
            $table->string('motivo', 255)->nullable();
            $table->foreignId('pedido_id')
                  ->nullable()
                  ->constrained('pedidos')
                  ->nullOnDelete();
            $table->foreignId('user_id')
                  ->constrained('users')
                  ->restrictOnDelete();
            $table->timestamps();

            $table->index(['ingrediente_id', 'tipo']);
            $table->index('created_at');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('movimientos_inventario');
    }
};
