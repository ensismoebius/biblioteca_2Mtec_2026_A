<?php

namespace Database\Seeders;

use App\Models\Genero;
use Illuminate\Database\Seeder;

/**
 * Cadastra os gêneros iniciais no banco de dados.
 */
class GeneroSeeder extends Seeder
{
    /**
     * Cria os gêneros padrão caso ainda não existam.
     */
    public function run(): void
    {
        $generos = [
            'Romance',
            'Ficção Científica',
            'Fantasia',
            'Terror',
            'Biografia',
            'História',
            'Didático',
            'Infantil',
            'Poesia',
            'Técnico',
            'Autoajuda',
            'Mangá',
        ];

        foreach ($generos as $genero) {
            Genero::firstOrCreate([
                'GNRNOME' => $genero,
            ]);
        }
    }
}
