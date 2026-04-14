<?php

namespace Database\Seeders;

use App\Models\Genre;
use Illuminate\Database\Seeder;

class GenreSeeder extends Seeder
{
    public function run(): void
    {
        $genres = [
            ['name' => 'Ficção',     'description' => 'Livros que contêm elementos imaginários e fantásticos, muitas vezes ambientados em mundos alternativos.'],
            ['name' => 'Fantasia',     'description' => 'Livros que envolvem magia, criaturas mitológicas e mundos imaginários.'],
            ['name' => 'Ficção Científica', 'description' => 'Livros que exploram tecnologia futurista e exploração espacial.'],
            ['name' => 'Mistério',     'description' => 'Livros que envolvem crime, suspense e histórias de detetive.'],
        ];

        foreach ($genres as $genre) {
            Genre::create($genre);
        }
    }
}