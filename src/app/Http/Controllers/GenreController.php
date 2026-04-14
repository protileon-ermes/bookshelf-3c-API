<?php

namespace App\Http\Controllers;

use App\Models\Genre;
use Illuminate\Http\Request;
use OpenApi\Attributes as OA;

class GenreController extends Controller
{
    #[OA\Get(path: '/api/genres', summary: 'Listar todos os gêneros', responses: [new OA\Response(response: 200, description: 'OK')])]
    public function index()
    {
        return response()->json(Genre::all());
    }

    #[OA\Post(path: '/api/genres', summary: 'Criar gênero', requestBody: new OA\RequestBody(required: true, content: new OA\JsonContent(required: ['name'], properties: [new OA\Property(property: 'name', type: 'string'), new OA\Property(property: 'description', type: 'string')])), responses: [new OA\Response(response: 201, description: 'Criado')])]
    public function store(Request $request)
    {
        $data = $request->validate([
            'name'        => 'required|string|max:255',
            'description' => 'nullable|string',
        ]);

        $genre = Genre::create($data);

        return response()->json($genre, 201);
    }

    #[OA\Get(path: '/api/genres/{id}', summary: 'Exibir gênero', parameters: [new OA\Parameter(name: 'id', in: 'path', required: true, schema: new OA\Schema(type: 'integer'))], responses: [new OA\Response(response: 200, description: 'OK')])]
    public function show(Genre $genre)
    {
        return response()->json($genre);
    }

    #[OA\Put(path: '/api/genres/{id}', summary: 'Atualizar gênero', parameters: [new OA\Parameter(name: 'id', in: 'path', required: true, schema: new OA\Schema(type: 'integer'))], requestBody: new OA\RequestBody(content: new OA\JsonContent(properties: [new OA\Property(property: 'name', type: 'string')])), responses: [new OA\Response(response: 200, description: 'OK')])]
    public function update(Request $request, Genre $genre)
    {
        $data = $request->validate([
            'name'        => 'sometimes|string|max:255',
            'description' => 'nullable|string',
        ]);

        $genre->update($data);

        return response()->json($genre);
    }

    #[OA\Delete(path: '/api/genres/{id}', summary: 'Excluir gênero', parameters: [new OA\Parameter(name: 'id', in: 'path', required: true, schema: new OA\Schema(type: 'integer'))], responses: [new OA\Response(response: 204, description: 'Excluído')])]
    public function destroy(Genre $genre)
    {
        $genre->delete();

        return response()->json(null, 204);
    }

    #[OA\Get(path: '/api/genres/{id}/books', summary: 'Listar livros de um gênero', parameters: [new OA\Parameter(name: 'id', in: 'path', required: true, schema: new OA\Schema(type: 'integer'))], responses: [new OA\Response(response: 200, description: 'OK')])]
    public function booksByGenre(Genre $genre)
    {
        return response()->json($genre->books);
    }
}