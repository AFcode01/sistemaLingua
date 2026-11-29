<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('opcoes_resposta', function (Blueprint $table) {
            $table->id();

            $table->foreignId('pergunta_id')
                ->constrained('perguntas')
                ->cascadeOnDelete();

            $table->foreignId('conteudo_id')
                ->nullable()
                ->constrained('conteudos')
                ->nullOnDelete();

            $table->string('texto', 255);
            $table->boolean('correta')->default(false);
            $table->integer('ordem')->default(1);

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('opcoes_resposta');
    }
};