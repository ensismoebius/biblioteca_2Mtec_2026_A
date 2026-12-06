<?php

namespace Database\Seeders;

use App\Models\Genero;
use Illuminate\Database\Seeder;

class GeneroSeeder extends Seeder
{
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
