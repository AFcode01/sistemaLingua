<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('cursos', function (Blueprint $table) {
            $table->id();

            $table->foreignId('idioma_id')
                ->constrained('idiomas')
                ->restrictOnDelete();

            $table->foreignId('idioma_base_id')
                ->constrained('idiomas')
                ->restrictOnDelete();

            $table->string('titulo', 150);
            $table->text('descricao')->nullable();
            $table->boolean('ativo')->default(true);

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('cursos');
    }
};