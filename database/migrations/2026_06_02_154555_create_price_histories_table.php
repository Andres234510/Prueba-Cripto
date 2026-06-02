<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
    {
        Schema::create('price_histories', function (Blueprint $table) {
            $table->id();
            // Relación con la tabla de arriba
            $table->foreignId('cryptocurrency_id')->constrained()->onDelete('cascade');
            $table->decimal('price', 18, 8); // Precios precisos
            $table->decimal('percent_change_24h', 8, 2)->nullable();
            $table->decimal('volume_24h', 20, 2)->nullable();
            $table->timestamps(); // Esto nos dará la fecha y hora exacta del registro
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('price_histories');
    }
};
