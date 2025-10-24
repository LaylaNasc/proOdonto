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
        Schema::create('paciente_convenios', function (Blueprint $table) {
            $table->id();
            $table->foreignId('paciente_id')->constrained()->cascadeOnDelete();
            $table->foreignId('convenio_id')->constrained()->cascadeOnDelete();
            $table->string('numero_carteira')->nullable();
            $table->date('validade')->nullable();
            $table->string('plano')->nullable(); // aqui é a categoria do convênio
            $table->string('status')->default('ATIVO');
            $table->timestamps();
            $table->unique(['paciente_id','convenio_id','numero_carteira'], 'ux_pac_conv_carteira');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('paciente_convenios');
        Schema::dropIfExists('convenios');
        Schema::dropIfExists('pacientes');
    }
};
