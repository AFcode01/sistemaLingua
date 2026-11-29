<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('licoes', function (Blueprint $table) {
            $table->id();

            $table->foreignId('modulo_id')
                ->constrained('modulos')
                ->cascadeOnDelete();

            $table->string('titulo', 150);
            $table->text('descricao')->nullable();
            $table->integer('ordem')->default(1);
            $table->integer('xp_recompensa')->default(0);
            $table->integer('pontuacao_minima')->default(0);
            $table->boolean('ativo')->default(true);

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('licoes');
    }
};