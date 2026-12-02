<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('servicos', function (Blueprint $table) {
            $table->id();
            $table->string('nome');
            $table->text('descricao');
            $table->string('tipo');
            $table->foreignId('categoria_id')->constrained()->cascadeOnDelete();
            $table->decimal('preco', 10, 2);
            $table->string('status')->default('disponivel');
            $table->unsignedInteger('duracao_minutos')->default(0);
            $table->timestamps();

            $table->index(['categoria_id', 'status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('servicos');
    }
};
