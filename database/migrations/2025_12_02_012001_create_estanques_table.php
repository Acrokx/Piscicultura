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
        Schema::create('estanques', function (Blueprint $table) {
    $table->id();
    $table->string('nombre');
    $table->float('area');
    $table->string('tipo'); // tierra, cemento, geomembrana
    $table->integer('capacidad_peces');
    $table->timestamps();
});

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('estanques');
    }
};
