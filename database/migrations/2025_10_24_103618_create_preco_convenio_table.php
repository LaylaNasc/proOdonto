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
        Schema::create('preco_convenio', function (Blueprint $table) {
            $table->id();
            $table->foreignId('convenio_id')->constrained('convenios')->cascadeOnDelete();
            $table->foreignId('tuss_id')->constrained('tuss')->cascadeOnDelete();
            $table->decimal('valor', 12, 2);
            $table->date('vigencia_inicio')->default(now());
            $table->date('vigencia_fim')->nullable();
            $table->unique(['convenio_id','tuss_id','vigencia_inicio']);
            $table->index(['convenio_id','vigencia_fim']);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('preco_convenio');
        Schema::dropIfExists('tuss');
    }
};
