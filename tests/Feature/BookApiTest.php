<?php

namespace Tests\Feature;

use App\Models\Book;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class BookApiTest extends TestCase
{
    use RefreshDatabase;

    private function book(array $changes = []): array
    {
        return array_replace([
            'title' => 'Harry Potter y la piedra filosofal',
            'author' => 'J.K. Rowling',
            'description' => 'Un alumno descubre un mundo de magia.',
            'price' => 19.95,
            'stock' => 5,
            'genre' => 'Fantasía',
        ], $changes);
    }

    public function test_crud_completo(): void
    {
        $this->getJson('/api/books')->assertOk()->assertExactJson([]);
        $book = $this->book();
        $id = $this->postJson('/api/books', $book)
            ->assertCreated()->assertJsonPath('title', $book['title'])->json('id');
        $this->getJson('/api/books')->assertOk()->assertJsonCount(1);
        $this->getJson("/api/books/$id")->assertOk()->assertJsonPath('id', $id);
        $this->putJson("/api/books/$id", array_replace($book, ['price' => 15.50, 'stock' => 8]))
            ->assertOk()->assertJsonPath('price', '15.50')->assertJsonPath('stock', 8);
        $this->patchJson("/api/books/$id", ['description' => 'Descripción nueva'])
            ->assertOk()->assertJsonPath('description', 'Descripción nueva')
            ->assertJsonPath('title', $book['title']);
        $this->deleteJson("/api/books/$id")->assertOk()->assertJsonPath('message', 'Libro eliminado correctamente.');
        $this->assertDatabaseMissing('books', ['id' => $id]);
        $this->get("/api/books/$id")->assertNotFound()->assertJsonStructure(['message']);
    }

    public function test_validaciones_y_datos_opcionales(): void
    {
        $this->postJson('/api/books', [
            'title' => '', 'price' => -5, 'stock' => -2, 'genre' => 'Novela',
        ])->assertUnprocessable()->assertJsonValidationErrors(['title', 'author', 'price', 'stock']);
        $book = $this->book();
        unset($book['description']);
        $id = $this->postJson('/api/books', $book)->assertCreated()->assertJsonPath('description', null)->json('id');
        $this->patchJson("/api/books/$id", ['stock' => 2.5])->assertUnprocessable()->assertJsonValidationErrors('stock');
        $this->patchJson("/api/books/$id", ['title' => ''])->assertUnprocessable()->assertJsonValidationErrors('title');
        $this->putJson("/api/books/$id", ['price' => 20])->assertUnprocessable()->assertJsonValidationErrors(['title', 'author', 'stock', 'genre']);
        $this->assertDatabaseCount('books', 1);
    }

    public function test_busqueda_filtrado_y_disponibilidad(): void
    {
        Book::create($this->book());
        Book::create($this->book(['title' => 'El principito', 'author' => 'Antoine de Saint-Exupéry', 'genre' => 'Novela', 'stock' => 0]));
        Book::create($this->book(['title' => '1984', 'author' => 'George Orwell', 'genre' => 'Novela', 'stock' => 2]));
        $this->getJson('/api/books/search?author=Rowling')->assertOk()->assertJsonCount(1)->assertJsonPath('0.author', 'J.K. Rowling');
        $this->getJson('/api/books/genre?name=Novela')->assertOk()->assertJsonCount(2);
        $this->getJson('/api/books/available')->assertOk()->assertJsonCount(2)->assertJsonMissing(['stock' => 0]);
        $this->get('/api/books/search')->assertUnprocessable()->assertJsonValidationErrors('author');
        $this->get('/api/books/genre')->assertUnprocessable()->assertJsonValidationErrors('name');
    }
}
