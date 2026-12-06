<?php

namespace Database\Factories;

use App\Models\Livro;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Livro>
 */
class LivroFactory extends Factory
{
    protected $model = Livro::class;

    /**
     * Define os dados fictícios utilizados na criação de livros.
     */
    public function definition(): array
    {
        return [
            'LVRTITULO' => 'O '.fake()->randomElement([
                'Mistério',
                'Segredo',
                'Destino',
                'Enigma',
                'Caminho',
                'Último',
            ]).' '.fake()->randomElement([
                'da Floresta',
                'do Amanhã',
                'das Estrelas',
                'da Cidade',
                'do Tempo',
                'das Sombras',
            ]),

            'LVRISBN' => fake()->unique()->isbn13(),

            'LVREDICAO' => fake()->numberBetween(1, 20),

            'LVRDTPUBLIC' => fake()->date(),

            'LVRSINOPSE' => fake()->randomElement([
                'Uma jovem descobre segredos que podem mudar sua vida para sempre.',
                'Uma aventura inesperada leva os personagens a lugares desconhecidos.',
                'Em meio a desafios, uma família precisa encontrar forças para recomeçar.',
                'Uma história sobre amizade, coragem e descobertas surpreendentes.',
                'Um acontecimento misterioso transforma a rotina de uma pequena cidade.',
            ]),
            'LVRFAIXAETARIA' => fake()->randomElement([0, 6, 10, 12, 14, 16, 18]),
        ];
    }
}
