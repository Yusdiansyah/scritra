<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Book;
use App\Models\Chapter;

class BooksController extends Controller
{
    public function index()
    {
        $books = Book::all();
        return view('books.index',compact('books'));
    }

    public function show(Book $book)
    {
        $book->load(['chapters' => function ($query) {
            $query->orderBy('chapter_index');
        }]);

        return view('books.show', compact('book'));
    }

    public function chapter(Book $book, Chapter $chapter)
    {
        if ($chapter->book_id !== $book->id) {
            abort(404);
        }

        $chapter->load(['chunks' => function ($query) {
            $query->orderBy('chunk_index');
        }]);

        return view('books.chapter', compact('book', 'chapter'));
    }
}
