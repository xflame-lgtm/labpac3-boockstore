<?php

namespace App\Http\Controllers;

use App\Models\Book;
use Illuminate\Http\Request;

class BookController extends Controller
{
    // Display all books
    public function index()
    {
        $books = Book::latest()->get();

        return view('books.index', compact('books'));
    }

    // Show the add book form
    public function create()
    {
        return view('books.create');
    }

    // Save a new book
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'author' => 'required|string|max:255',
            'category' => 'required|in:Fiction,Nonfiction,Academic,Children\'s Books',
            'unit_price' => 'required|numeric|min:0',
            'description' => 'required|string',
            'availability_status' => 'required|in:Available,Unavailable',
        ]);

        // Associate the book with the logged-in administrator
        $request->user()->books()->create($validated);

        return redirect()->route('books.index')
            ->with('success', 'Book added successfully!');
    }

    // Display a specific book
    public function show(Book $book)
    {
        return view('books.show', compact('book'));
    }

    // Show the edit form
    public function edit(Book $book)
    {
        return view('books.edit', compact('book'));
    }

    // Update an existing book
    public function update(Request $request, Book $book)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'author' => 'required|string|max:255',
            'category' => 'required|in:Fiction,Nonfiction,Academic,Children\'s Books',
            'unit_price' => 'required|numeric|min:0',
            'description' => 'required|string',
            'availability_status' => 'required|in:Available,Unavailable',
        ]);

        $book->update($validated);

        return redirect()->route('books.index')
            ->with('success', 'Book updated successfully!');
    }

    // Delete a book
    public function destroy(Book $book)
    {
        $book->delete();

        return redirect()->route('books.index')
            ->with('success', 'Book deleted successfully!');
    }
}
