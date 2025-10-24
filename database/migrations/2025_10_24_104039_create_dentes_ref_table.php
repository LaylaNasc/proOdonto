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
        Schema::create('dentes_ref', function (Blueprint $table) {
            $table->id();
            $table->unsignedTinyInteger('numero');
            $table->string('arcada');
            $table->string('quadrante');
            $table->string('tipo')->nullable();
            $table->unique(['numero']);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('dentes_ref');
    }
};
