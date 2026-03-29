<?php

namespace Modules\Library\Http\Controllers;

use Modules\Library\Http\Requests\StoreBookRequest;
use Modules\Library\Http\Requests\UpdateBookRequest;
use App\Http\Controllers\Controller;
use Modules\Library\Models\Book;
use Illuminate\Support\Facades\Gate;
use Modules\Library\Enums\Category;

class BookController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        Gate::authorize('viewAny', Book::class);

        $books = Book::query()->latest()->paginate(15);

        return view('library::books.index', compact('books'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        Gate::authorize('create', Book::class);

        $categories = array_map(fn($cases) => $cases->value, Category::cases());

        return view('library::books.create', compact('categories'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreBookRequest $request)
    {
        Gate::authorize('create', Book::class);

        $validated = $request->validated();

        $book = Book::create($validated);

        return redirect()->route('library.books.show', compact('book'))->with('success', 'Book created successfully.');
    }

    /**
     * Show the specified resource.
     */
    public function show(Book $book)
    {
        Gate::authorize('view', $book);

        return view('library::books.show', compact('book'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Book $book)
    {
        Gate::authorize('update', $book);

        $categories = array_map(fn($cases) => $cases->value, Category::cases());

        return view('library::books.edit', compact('book', 'categories'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateBookRequest $request, Book $book)
    {
        Gate::authorize('update', $book);

        $validated = $request->validated();

        $book->update($validated);

        return redirect()->route('library.books.show', compact('book'))->with('success', 'Book updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Book $book)
    {
        Gate::authorize('delete', $book);

        $book->delete();

        return redirect()->route('library.books.index')->with('success', 'Book deleted successfully.');
    }
}
