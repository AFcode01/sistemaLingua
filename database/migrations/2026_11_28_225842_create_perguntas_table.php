<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('perguntas', function (Blueprint $table) {
            $table->id();

            $table->foreignId('exercicio_id')
                ->constrained('exercicios')
                ->cascadeOnDelete();

            $table->foreignId('conteudo_id')
                ->nullable()
                ->constrained('conteudos')
                ->nullOnDelete();

            $table->foreignId('audio_id')
                ->nullable()
                ->constrained('audios')
                ->nullOnDelete();

            $table->text('enunciado');
            $table->string('imagem')->nullable();
            $table->text('resposta_explicacao')->nullable();
            $table->integer('ordem')->default(1);

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('perguntas');
    }
};