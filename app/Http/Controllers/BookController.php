<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Book;
use App\Models\Category;

class BookController extends Controller
{
    public function index(Request $request)
    {
        $search = trim((string) $request->query('q', ''));
        $category = $request->query('category', '');
        $year = $request->query('year', '');
        $sort = $request->query('sort', 'newest');

        $books = Book::with('category')
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($q) use ($search) {
                    $q->where('title', 'like', "%{$search}%")
                        ->orWhere('author_name', 'like', "%{$search}%")
                        ->orWhere('isbn', 'like', "%{$search}%")
                        ->orWhere('description', 'like', "%{$search}%")
                        ->orWhere('abstract', 'like', "%{$search}%");
                });
            })
            ->when($category !== '', function ($query) use ($category) {
                $query->where('category_id', $category);
            })
            ->when($year !== '', function ($query) use ($year) {
                if ($year === 'before-2020') {
                    $query->where('publication_year', '<', 2020);
                } elseif ($year === '2020-2022') {
                    $query->whereBetween('publication_year', [2020, 2022]);
                } else {
                    $query->where('publication_year', $year);
                }
            });

        // Apply sorting
        if ($sort === 'popularity') {
            $books->orderBy('rating', 'desc')->latest();
        } elseif ($sort === 'title-az') {
            $books->orderBy('title', 'asc');
        } else {
            $books->latest();
        }

        $books = $books->get();

        $categories = Category::all();
        return view('books', compact('books', 'categories', 'search', 'category', 'year', 'sort'));
    }

    public function show($id)
    {
        $book = Book::with('category')->findOrFail($id);
        $relatedBooks = Book::where('id', '!=', $book->id)->take(5)->get();
        return view('book_details', compact('book', 'relatedBooks'));
    }
}
