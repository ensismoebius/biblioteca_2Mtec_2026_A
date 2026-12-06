<?php

namespace Database\Seeders;

use App\Models\Autor;
use Illuminate\Database\Seeder;

/**
 * Executa a criação dos autores iniciais do banco de dados.
 */
class AutorSeeder extends Seeder
{
    /**
     * Cria 30 autores utilizando a factory.
     */
    public function run(): void
    {
        Autor::factory(30)->create();
    }
}
