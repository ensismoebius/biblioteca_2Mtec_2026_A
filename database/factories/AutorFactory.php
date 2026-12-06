<?php

namespace Database\Factories;

use App\Models\Autor;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Autor>
 */
class AutorFactory extends Factory
{
    protected $model = Autor::class;

    /**
     * Define os dados fictícios utilizados na criação de autores.
     */
    public function definition(): array
    {
        $primeiroNome = fake()->firstName();
        $sobrenome = fake()->lastName();

        return [
            'AUTNOME' => $primeiroNome.' '.$sobrenome,

            'AUTPSEUDONIMO' => mb_substr($primeiroNome, 0, 1).'. '.$sobrenome,

            'AUTBIOGRAFIA' => fake()->randomElement([
                'Escritor dedicado à criação de histórias de aventura e fantasia.',
                'Autora conhecida por suas narrativas sobre amizade e superação.',
                'Desde jovem, demonstrou interesse pela literatura e pela escrita.',
                'Dedica sua carreira à produção de romances e contos.',
                'Suas obras exploram temas como família, mistério e descobertas.',
            ]),

            'AUTPAISNASC' => fake()->country(),
        ];
    }
}
