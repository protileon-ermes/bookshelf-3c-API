<?php

namespace Database\Seeders;

use App\Models\Book;
use Illuminate\Database\Seeder;

class BookSeeder extends Seeder
{
    public function run(): void
    {
        $books = [
            ['genre_id' => 1, 'title' => 'The Stranger',        'author' => 'Albert Camus',            'pages' => 120, 'status' => 'finished', 'rating' => 4],
            ['genre_id' => 1, 'title' => 'Fahrenheit 451',           'author' => 'Ray Bradbury',         'pages' => 212, 'status' => 'finished', 'rating' => 5],
            ['genre_id' => 1, 'title' => '1984',                     'author' => 'George Orwell',        'pages' => 328, 'status' => 'reading',  'rating' => null],
            ['genre_id' => 2, 'title' => 'The Hobbit',               'author' => 'J.R.R. Tolkien',       'pages' => 310, 'status' => 'finished', 'rating' => 5],
            ['genre_id' => 2, 'title' => 'The Name of the Wind',     'author' => 'Patrick Rothfuss',     'pages' => 662, 'status' => 'reading',  'rating' => null],
            ['genre_id' => 2, 'title' => 'A Game of Thrones',        'author' => 'George R.R. Martin',   'pages' => 694, 'status' => 'to_read',  'rating' => null],
            ['genre_id' => 3, 'title' => 'Dune',                     'author' => 'Frank Herbert',        'pages' => 412, 'status' => 'finished', 'rating' => 5],
            ['genre_id' => 3, 'title' => 'The Martian',              'author' => 'Andy Weir',            'pages' => 369, 'status' => 'finished', 'rating' => 4],
            ['genre_id' => 3, 'title' => 'Ender\'s Game',            'author' => 'Orson Scott Card',     'pages' => 226, 'status' => 'to_read',  'rating' => null],
            ['genre_id' => 4, 'title' => 'The Girl with the Dragon Tattoo', 'author' => 'Stieg Larsson', 'pages' => 465, 'status' => 'finished', 'rating' => 4],
            ['genre_id' => 4, 'title' => 'Gone Girl',                'author' => 'Gillian Flynn',        'pages' => 422, 'status' => 'reading',  'rating' => null],
            ['genre_id' => 4, 'title' => 'The Da Vinci Code',        'author' => 'Dan Brown',            'pages' => 454, 'status' => 'to_read',  'rating' => null],
        ];

        foreach ($books as $book) {
            Book::create($book);
        }
    }
}
