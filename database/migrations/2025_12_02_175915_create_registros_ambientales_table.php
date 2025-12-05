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
        Schema::create('registros_ambientales', function (Blueprint $table) {
            $table->id();
            $table->foreignId('estanque_id')->constrained();
            $table->date('fecha');
            $table->float('ph');
            $table->float('oxigeno');
            $table->float('temperatura');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('registros_ambientales');
    }
};
