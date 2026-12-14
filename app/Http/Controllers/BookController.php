<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Category;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class BookController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->string('search')->trim()->lower()->value();

        $books = Book::with('category')
            ->when($search !== '', fn ($query) => $query->where(fn ($q) => $q
                ->whereLike('title', "%{$search}%")
                ->orWhereLike('author', "%{$search}%")
                ->orWhereLike('isbn', "%{$search}%")))
            ->orderBy('title')
            ->paginate(10)
            ->withQueryString();

        return view('books.index', compact('books'));
    }

    public function create()
    {
        return view('books.create', [
            'book' => new Book,
            'categories' => Category::orderBy('category_name')->get(),
        ]);
    }

    public function store(Request $request)
    {
        Book::create($this->validated($request));

        return redirect()->route('books.index')->with('success', 'Book added.');
    }

    public function show(Book $book)
    {
        return view('books.show', compact('book'));
    }

    public function edit(Book $book)
    {
        return view('books.edit', [
            'book' => $book,
            'categories' => Category::orderBy('category_name')->get(),
        ]);
    }

    public function update(Request $request, Book $book)
    {
        $book->update($this->validated($request, $book));

        return redirect()->route('books.index')->with('success', 'Book updated.');
    }

    public function destroy(Request $request, Book $book)
    {
        // Only Admin can delete records
        abort_unless($request->user()->role === 'Admin', 403);

        try {
            $book->delete();
        } catch (QueryException) {
            return back()->with('error', 'This book has borrowing records. Set its status to Archived instead.');
        }

        return redirect()->route('books.index')->with('success', 'Book deleted.');
    }

    private function validated(Request $request, ?Book $book = null): array
    {
        $data = $request->validate([
            'book_category_id' => ['required', 'exists:categories,category_id'],
            'title' => ['required', 'string', 'max:255'],
            'author' => ['required', 'string', 'max:255'],
            'isbn' => ['required', 'string', 'max:20', Rule::unique('books', 'isbn')->ignore($book?->book_id, 'book_id')],
            'publisher' => ['nullable', 'string', 'max:255'],
            'publication_year' => ['nullable', 'integer', 'min:1000', 'max:'.date('Y')],
            'quantity' => ['required', 'integer', 'min:0', 'max:10000'],
            'available_copies' => ['required', 'integer', 'min:0', 'lte:quantity'],
            'shelf_location' => ['nullable', 'string', 'max:50'],
            'book_status' => ['required', Rule::in(Book::STATUSES)],
        ]);

        // Keep the status in step with the copies, unless the book is archived
        if ($data['book_status'] !== 'Archived') {
            $data['book_status'] = $data['available_copies'] > 0 ? 'Available' : 'Unavailable';
        }

        return $data;
    }
}
