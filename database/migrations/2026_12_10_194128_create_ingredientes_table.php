<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('ingredientes', function (Blueprint $table) {
            $table->id();
            $table->string('nombre', 150)->unique();
            $table->string('unidad_medida', 50);
            $table->decimal('cantidad_disponible', 10, 3)->default(0);
            $table->decimal('existencia_minima', 10, 3)->default(0);
            $table->timestamps();

            $table->index('unidad_medida');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('ingredientes');
    }
};
