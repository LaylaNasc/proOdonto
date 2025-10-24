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
        Schema::create('odontograma_dentes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('odontograma_id')->constrained('odontogramas')->cascadeOnDelete();
            $table->foreignId('dente_id')->constrained('dentes_ref')->cascadeOnDelete();
            $table->string('status')->default('NORMAL');
            $table->json('superficies')->nullable();
            $table->string('material')->nullable();
            $table->timestamps();
            $table->unique(['odontograma_id','dente_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('odontograma_dentes');
        Schema::dropIfExists('odontogramas');
        Schema::dropIfExists('dentes_ref');
        Schema::dropIfExists('prontuarios');
    }
};
