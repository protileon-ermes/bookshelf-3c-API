<?php

namespace App\Http\Controllers;

use App\Models\Book;
use Illuminate\Http\Request;
use OpenApi\Attributes as OA;

class BookController extends Controller
{
    #[OA\Get(path: '/api/books', summary: 'Listar todos os livros', responses: [new OA\Response(response: 200, description: 'OK')])]
    public function index()
    {
        return response()->json(Book::with('genre')->get());
    }

    #[OA\Post(path: '/api/books', summary: 'Criar livro', requestBody: new OA\RequestBody(required: true, content: new OA\JsonContent(required: ['genre_id', 'title', 'author'], properties: [new OA\Property(property: 'genre_id', type: 'integer'), new OA\Property(property: 'title', type: 'string'), new OA\Property(property: 'author', type: 'string'), new OA\Property(property: 'pages', type: 'integer'), new OA\Property(property: 'status', type: 'string', enum: ['to_read', 'reading', 'finished']), new OA\Property(property: 'rating', type: 'integer')])), responses: [new OA\Response(response: 201, description: 'Criado')])]
    public function store(Request $request)
    {
        $data = $request->validate([
            'genre_id' => 'required|exists:genres,id',
            'title'    => 'required|string|max:255',
            'author'   => 'required|string|max:255',
            'pages'    => 'nullable|integer',
            'status'   => 'in:to_read,reading,finished',
            'rating'   => 'nullable|integer|min:1|max:5',
        ]);

        $book = Book::create($data);

        return response()->json($book, 201);
    }

    #[OA\Get(path: '/api/books/{id}', summary: 'Exibir livro', parameters: [new OA\Parameter(name: 'id', in: 'path', required: true, schema: new OA\Schema(type: 'integer'))], responses: [new OA\Response(response: 200, description: 'OK')])]
    public function show(Book $book)
    {
        return response()->json($book->load('genre'));
    }

    #[OA\Put(path: '/api/books/{id}', summary: 'Atualizar livro', parameters: [new OA\Parameter(name: 'id', in: 'path', required: true, schema: new OA\Schema(type: 'integer'))], requestBody: new OA\RequestBody(content: new OA\JsonContent(properties: [new OA\Property(property: 'title', type: 'string'), new OA\Property(property: 'author', type: 'string'), new OA\Property(property: 'pages', type: 'integer'), new OA\Property(property: 'status', type: 'string', enum: ['to_read', 'reading', 'finished']), new OA\Property(property: 'rating', type: 'integer')])), responses: [new OA\Response(response: 200, description: 'OK')])]
    public function update(Request $request, Book $book)
    {
        $data = $request->validate([
            'genre_id' => 'sometimes|exists:genres,id',
            'title'    => 'sometimes|string|max:255',
            'author'   => 'sometimes|string|max:255',
            'pages'    => 'nullable|integer',
            'status'   => 'in:to_read,reading,finished',
            'rating'   => 'nullable|integer|min:1|max:5',
        ]);

        $book->update($data);

        return response()->json($book);
    }

    #[OA\Delete(path: '/api/books/{id}', summary: 'Excluir livro', parameters: [new OA\Parameter(name: 'id', in: 'path', required: true, schema: new OA\Schema(type: 'integer'))], responses: [new OA\Response(response: 204, description: 'Excluído')])]
    public function destroy(Book $book)
    {
        $book->delete();

        return response()->json(null, 204);
    }
}