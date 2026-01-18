<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Models\Book;
use Illuminate\Http\Request;

class BookController extends Controller
{
    public function index()
    {
        $books = Book::with('category')->latest()->paginate(10);
        return response()->json($books);
    }

   public function store(Request $request)
    {
        $validated = $request->validate([
            'category_id' => 'required|exists:categories,id',
            'title' => 'required|string|max:255',
            'author' => 'required|string|max:255',
            'isbn' => 'required|string|unique:books,isbn',
            'description' => 'nullable|string',
            'price' => 'required|numeric|min:0',
            'stock' => 'required|integer|min:0',
            'cover_image' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            'pages' => 'nullable|integer',
            'publisher' => 'nullable|string',
            'published_date' => 'nullable|date',
            'language' => 'nullable|string',
            'is_active' => 'boolean',
        ]);

        // ✅ Step 1: create the book first
        $book = Book::create($validated);

        // ✅ Step 2: handle image AFTER book exists
        if ($request->hasFile('cover_image')) {
            $path = $request->file('cover_image')->store('books', 'public');
            $book->cover_image = $path;
            $book->save();
        }

        return response()->json($book->load('category'), 201);
    }


    public function show(Book $book)
    {
        return response()->json($book->load('category', 'reviews.user'));
    }

    public function update(Request $request, Book $book)
    {
    $validated = $request->validate([
        'category_id' => 'sometimes|exists:categories,id',
        'title' => 'sometimes|string|max:255',
        'author' => 'sometimes|string|max:255',
        'isbn' => 'sometimes|string|unique:books,isbn,' . $book->id,
        'description' => 'nullable|string',
        'price' => 'sometimes|numeric|min:0',
        'stock' => 'sometimes|integer|min:0',
        'cover_image' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        'pages' => 'nullable|integer',
        'publisher' => 'nullable|string',
        'published_date' => 'nullable|date',
        'language' => 'nullable|string',
        'is_active' => 'boolean',
    ]);

    // If a new image is uploaded, store it and include in validated
    if ($request->hasFile('cover_image')) {
        $path = $request->file('cover_image')->store('books', 'public');
        $validated['cover_image'] = $path; // ✅ add to validated array
    }

    $book->update($validated); // update all fields including cover_image

    return response()->json($book->load('category'), 200);
    }


    public function destroy(Book $book)
    {
        $book->delete();
        return response()->json(['message' => 'Book deleted successfully']);
    }
}