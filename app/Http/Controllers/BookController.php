<?php

namespace App\Http\Controllers;

use App\Models\Book;
use Illuminate\Http\Request;

class BookController extends Controller
{
    public function index(Request $request)
    {
        $books = Book::with('category')->orderBy('title')->paginate(10);

        return view('books.index', compact('books'));
    }
}
