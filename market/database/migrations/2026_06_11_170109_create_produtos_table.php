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
        Schema::create('produtos', function (Blueprint $table) {
            $table->id();

            $table->string('nome');
            $table->string('codigo')->unique();
            $table->string('fabricante');
            $table->string('marca');

            $table->decimal('preco', 10, 2);

            $table->enum('unidade_medida', [
                'Kg',
                'Litro',
                'Unidade'
            ]);

            $table->string('codigo_barras_ean')->unique();

            $table->integer('estoque_minimo');

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('produtos');
    }
};