<?php

namespace App\Http\Controllers;

use App\Http\Requests\BookRequest;
use App\Models\Book;
use App\Models\Category;
use Illuminate\Http\Request;

class BookController extends Controller
{
    public function index(Request $request)
    {
        $books = Book::with('category')
            ->when($request->filled('q'), function ($query) use ($request) {
                $term = '%' . mb_strtolower($request->q) . '%';
                $query->where(fn ($w) => $w
                    ->whereRaw('LOWER(title) LIKE ?', [$term])
                    ->orWhereRaw('LOWER(author) LIKE ?', [$term]));
            })
            ->when($request->filled('category'), fn ($query) => $query->where('category_id', $request->category))
            ->orderBy('title')
            ->paginate(10)
            ->withQueryString();

        return view('books.index', [
            'books'      => $books,
            'categories' => Category::orderBy('name')->get(),
            'total'      => Book::count(),
        ]);
    }

    public function create()
    {
        return view('books.create', [
            'book'       => new Book(['copies' => 1]),
            'categories' => Category::orderBy('name')->get(),
        ]);
    }

    public function store(BookRequest $request)
    {
        $book = Book::create($request->validated());

        return redirect()->route('books.index')
            ->with('success', "Book \"{$book->title}\" added.");
    }

    public function show(Book $book)
    {
        $book->load('category')->loadCount('borrowings');

        return view('books.show', compact('book'));
    }

    public function edit(Book $book)
    {
        return view('books.edit', [
            'book'       => $book,
            'categories' => Category::orderBy('name')->get(),
        ]);
    }

    public function update(BookRequest $request, Book $book)
    {
        $book->update($request->validated());

        return redirect()->route('books.index')
            ->with('success', "Book \"{$book->title}\" updated.");
    }

    public function destroy(Book $book)
    {
        $title = $book->title;
        $book->delete(); // its borrowings are removed by the cascade in the migration

        return redirect()->route('books.index')
            ->with('success', "Book \"{$title}\" deleted.");
    }
}
