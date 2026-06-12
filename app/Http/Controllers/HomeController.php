<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Stat;
use App\Models\Category;
use App\Models\Book;

class HomeController extends Controller
{
    public function index()
    {
        $stats = Stat::all()->map(function($stat) {
            return ['value' => $stat->value, 'label' => $stat->label, 'icon' => $stat->icon];
        })->toArray();

        $categories = Category::all()->map(function($cat) {
            return ['icon' => $cat->icon, 'name' => $cat->name];
        })->toArray();

        $featuredBooks = Book::whereNotNull('cover_type')->get()->map(function($book) {
            return [
                'type' => $book->cover_type,
                'title' => $book->title,
                'author' => $book->author_name,
                'description' => $book->description,
                'image' => $book->image_url,
                'tag' => $book->tags[0] ?? ''
            ];
        })->toArray();

        return view('home', compact('stats', 'categories', 'featuredBooks'));
    }
}
