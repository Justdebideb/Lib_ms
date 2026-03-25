<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Book;
use App\Models\Author;
use App\Models\Category;

class BooksController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $books = Book::with('author', 'category')->latest()->get();

        // Calculate statistics
        $totalBooks = $books->count();
        $availableBooks = $books->where('status', 'available')->sum('available_copies');
        $borrowedBooks = $books->sum('total_copies') - $books->sum('available_copies');
        $overdueBooks = Book::whereHas('borrowings', function($query) {
            $query->where('status', 'overdue');
        })->count();

        return view('books.index', compact('books', 'totalBooks', 'availableBooks', 'borrowedBooks', 'overdueBooks'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $categories = Category::orderBy('name')->get();

        return view('books.create', compact('categories'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'isbn' => 'nullable|string|unique:books,isbn|max:20',
            'author_name' => 'required|string|max:255',
            'category_id' => 'required|exists:categories,id',
            'description' => 'nullable|string',
            'total_copies' => 'required|integer|min:1',
            'available_copies' => 'required|integer|min:0|lte:total_copies',
            'status' => 'required|in:available,unavailable',
        ]);

        // Find or create the author
        $author = Author::firstOrCreate([
            'name' => $validated['author_name']
        ]);

        // Create the book with the author_id
        $bookData = $validated;
        $bookData['author_id'] = $author->id;
        unset($bookData['author_name']);

        Book::create($bookData);

        return redirect()->route('books.index')
            ->with('success', 'Book added successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Book $book)
    {
        $book->load('author', 'category', 'borrowings.member');
        return view('books.show', compact('book'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Book $book)
    {
        $categories = Category::orderBy('name')->get();
        $book->load('author', 'category');
        return view('books.edit', compact('book', 'categories'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Book $book)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'isbn' => 'nullable|string|unique:books,isbn,' . $book->id . '|max:20',
            'author_name' => 'required|string|max:255',
            'category_id' => 'required|exists:categories,id',
            'description' => 'nullable|string',
            'total_copies' => 'required|integer|min:1',
            'available_copies' => 'required|integer|min:0|lte:total_copies',
            'status' => 'required|in:available,unavailable',
        ]);

        // Find or create the author
        $author = Author::firstOrCreate([
            'name' => $validated['author_name']
        ]);

        // Update the book with the author_id
        $bookData = $validated;
        $bookData['author_id'] = $author->id;
        unset($bookData['author_name']);

        $book->update($bookData);

        return redirect()->route('books.index')
            ->with('success', 'Book updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Book $book)
    {
        $book->delete();

        return redirect()->route('books.index')
            ->with('success', 'Book deleted successfully.');
    }
}
