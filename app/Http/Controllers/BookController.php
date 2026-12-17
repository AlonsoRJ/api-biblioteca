<?php

namespace App\Http\Controllers;

use App\Models\Book;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class BookController extends Controller
{
    public function index(): JsonResponse
    {
        return response()->json(Book::orderBy('id')->get());
    }

    public function show(Book $book): JsonResponse
    {
        return response()->json($book);
    }

    public function store(Request $request): JsonResponse
    {
        $data = $request->validate($this->rules());
        $book = Book::create($data);

        return response()->json($book->refresh(), 201);
    }

    public function update(Request $request, Book $book): JsonResponse
    {
        $data = $request->validate($this->rules($request->isMethod('patch')));
        $book->update($data);

        return response()->json($book->refresh());
    }

    public function destroy(Book $book): JsonResponse
    {
        $book->delete();

        return response()->json(['message' => 'Libro eliminado correctamente.']);
    }

    // Busca por una parte del nombre del autor.
    public function search(Request $request): JsonResponse
    {
        $data = $request->validate(['author' => 'required|string|max:255']);
        $books = Book::whereLike('author', '%' . $data['author'] . '%')
            ->orderBy('id')->get();

        return response()->json($books);
    }

    public function genre(Request $request): JsonResponse
    {
        $data = $request->validate(['name' => 'required|string|max:255']);
        $books = Book::where('genre', $data['name'])->orderBy('id')->get();

        return response()->json($books);
    }

    public function available(): JsonResponse
    {
        return response()->json(Book::where('stock', '>', 0)->orderBy('id')->get());
    }

    private function rules(bool $partial = false): array
    {
        // PATCH valida solo los campos enviados; POST y PUT requieren los datos.
        $required = $partial ? 'sometimes|required' : 'required';

        return [
            'title' => $required . '|string|max:255',
            'author' => $required . '|string|max:255',
            'description' => 'nullable|string|max:65535',
            'price' => $required . '|numeric|decimal:0,2|min:0|max:99999999.99',
            'stock' => $required . '|integer|min:0|max:4294967295',
            'genre' => $required . '|string|max:255',
        ];
    }
}
