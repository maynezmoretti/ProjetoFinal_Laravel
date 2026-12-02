<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('contratantes', function (Blueprint $table) {
            $table->id();
            $table->string('nome');
            $table->string('cpf_cnpj', 18)->unique();
            $table->string('telefone', 20);
            $table->string('email')->unique();
            $table->unsignedInteger('numero_convidados');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('contratantes');
    }
};
