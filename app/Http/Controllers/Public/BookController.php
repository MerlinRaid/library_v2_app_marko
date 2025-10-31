<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Book;
use Illuminate\Http\Request;

class BookController extends Controller {
public function index(Request $request) {
    $search = $request->get('search');

    $books = \App\Models\Book::with('author')
        ->when($search && strlen($search) >= 3, function ($query) use ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%")
                  ->orWhere('published_year', 'like', "%{$search}%")
                  ->orWhere('pages', 'like', "%{$search}%")
                  ->orWhere('created_at', 'like', "%{$search}%")
                  ->orWhere('updated_at', 'like', "%{$search}%")
                  ->orWhereHas('author', function ($q2) use ($search) {
                      $q2->where('name', 'like', "%{$search}%");
                  });
            });
        })
        ->orderBy('title')
        ->paginate(8);

    return view('public.books.index', compact('books'));
}


    public function show(Book $book) {
        $book->load('author'); // see on Eloquenti lazy eager loading. (Vajalik autori nime jaoks)
        return view('public.books.show', compact('book'));
    }

    public function table(Request $request)
{
    $sort = $request->get('sort', 'title');
    $direction = $request->get('direction', 'asc');

    if (!in_array($sort, ['title', 'author'])) {
        $sort = 'title';
    }

    $books = Book::with('author')
        ->when($sort === 'author', fn($query) =>
            $query->join('authors', 'books.author_id', '=', 'authors.id')
                  ->orderBy('authors.name', $direction)
                  ->select('books.*')
        )
        ->when($sort === 'title', fn($query) =>
            $query->orderBy('title', $direction)
        )
        ->paginate(10);

    return view('public.books.table', compact('books'));
}

}
