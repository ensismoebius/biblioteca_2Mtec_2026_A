<?php

namespace Database\Seeders;

use App\Models\Autor;
use App\Models\Genero;
use App\Models\Livro;
use Illuminate\Database\Seeder;

/**
 * Cria livros e seus relacionamentos com autores e gêneros.
 */
class LivroSeeder extends Seeder
{
    /**
     * Cadastra 100 livros e define seus autores e gêneros principais.
     */
    public function run(): void
    {
        // Cria 100 livros usando os dados da LivroFactory
        $livros = Livro::factory(100)->create();

        // Percorre todos os livros que foram criados
        foreach ($livros as $livro) {

            // Seleciona aleatoriamente de 1 a 3 autores
            $autores = Autor::inRandomOrder()
                ->take(rand(1, 3))
                ->get();

            // Percorre os autores selecionados
            foreach ($autores as $indice => $autor) {

                // Relaciona o autor ao livro
                // O primeiro autor recebe o valor true e é o principal
                $livro->autores()->attach($autor->AUTCODIGO, [
                    'ATRPRINCIPAL' => $indice === 0,
                ]);
            }

            // Seleciona aleatoriamente de 1 a 2 gêneros
            $generos = Genero::inRandomOrder()
                ->take(rand(1, 2))
                ->get();

            // Percorre os gêneros selecionados
            foreach ($generos as $indice => $genero) {

                // Relaciona o gênero ao livro
                // O primeiro gênero recebe o valor true e é o principal
                $livro->generos()->attach($genero->GNRCODIGO, [
                    'CLSPRINCIPAL' => $indice === 0,
                ]);
            }
        }
    }
}
