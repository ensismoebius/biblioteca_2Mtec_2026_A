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
        //cria a tabela autoria
         Schema::create('AUTORIA', function (Blueprint $table) {
            //cria campos, guardando o c├│digo do livro e autor
            $table->unsignedBigInteger('ATRLIVRO');
            $table->unsignedBigInteger('ATRAUTOR');
            //cria um campo para saber se o autor ├® ou n├úo o autor principal do livro
            $table->boolean('ATRPRINCIPAL');

            //chave prim├íria composta, onde a mesma combina├º├úo de livro e autor n├úo pode aparecer duas vezes
            $table->primary(['ATRLIVRO', 'ATRAUTOR']);

            $table->foreign('ATRLIVRO')
                ->references('LVRCODIGO')
                ->on('LIVROS')
                ->onDelete('cascade');
                //caso um registro seja apagado da tabela livros,
                //o onDelete apaga todas as suas rela├º├Áes na tabela autoria
             
            $table->foreign('ATRAUTOR')
                ->references('AUTCODIGO')
                ->on('AUTORES')
                ->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        //desfaz a migra├º├úo
        Schema::dropIfExists('AUTORIA');
    }
};
