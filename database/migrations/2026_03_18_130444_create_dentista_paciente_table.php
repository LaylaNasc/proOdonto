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
        Schema::create('dentista_paciente', function (Blueprint $table) {
            $table->id();
             $table->foreignId('paciente_id')->constrained('pacientes')->cascadeOnDelete();
            $table->foreignId('dentista_id')->constrained('users')->cascadeOnDelete();
            $table->timestamps();

            $table->unique(['paciente_id', 'dentista_id'], 'ux_dentista_paciente');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('dentista_paciente');
    }
};
