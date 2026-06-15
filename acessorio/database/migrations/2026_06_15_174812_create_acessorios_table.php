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
        Schema::create('acessorios', function (Blueprint $table) {
            $table->id();
            $table->string('nome');
            $table->string('fabricante');
            $table->decimal('preco', 10,2)->default(0);
            $table->integer('quantidade')->default(0);
            $table->integer('estoque_minimo')->default(5);
            $table->string('compatibilidade');
            $table->string('material');
            $table->string('cor');
            $table->string('garantia');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('acessorios');
    }
};
