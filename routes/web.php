<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\AboutController;
use App\Http\Controllers\BlogController;
use App\Http\Controllers\BookController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\AdminAuthController;
use Illuminate\Http\Request;

Route::get('/', [HomeController::class, 'index']);

Route::get('/about', [AboutController::class, 'index']);

Route::get('/blog', [BlogController::class, 'index']);
Route::get('/blog/{post}', [BlogController::class, 'show'])->name('blog.show');

Route::get('/books', [BookController::class, 'index'])->name('books.index');

Route::get('/books/{id}', [BookController::class, 'show'])->name('books.show');

Route::get('/contact', [ContactController::class, 'index']);
Route::post('/contact', [ContactController::class, 'store'])->name('contact.store');
Route::get('/lang/{locale}', function (string $locale, Request $request) {
    if (! in_array($locale, ['en', 'km'], true)) {
        abort(404);
    }

    session(['locale' => $locale]);

    return back();
})->name('lang.switch');

Route::get('/admin/login', [AdminAuthController::class, 'showLogin'])->name('admin.login');
Route::post('/admin/login', [AdminAuthController::class, 'login'])->name('admin.login.submit');
Route::post('/admin/logout', [AdminAuthController::class, 'logout'])->name('admin.logout');
Route::put('/admin/profile', [AdminAuthController::class, 'updateProfile'])->name('admin.profile.update');
Route::get('/admin', [AdminController::class, 'index'])->name('admin.index');
Route::get('/admin/profile', [AdminController::class, 'profile'])->name('admin.profile');
Route::get('/admin/books/create', [AdminController::class, 'createBook'])->name('admin.books.create');
Route::post('/admin/books', [AdminController::class, 'storeBook'])->name('admin.books.store');
Route::get('/admin/books/{book}/edit', [AdminController::class, 'editBook'])->name('admin.books.edit');
Route::put('/admin/books/{book}', [AdminController::class, 'updateBook'])->name('admin.books.update');
Route::delete('/admin/books/{book}', [AdminController::class, 'destroyBook'])->name('admin.books.destroy');
Route::get('/admin/posts/create', [AdminController::class, 'createPost'])->name('admin.posts.create');
Route::post('/admin/posts', [AdminController::class, 'storePost'])->name('admin.posts.store');
Route::get('/admin/posts/{post}/edit', [AdminController::class, 'editPost'])->name('admin.posts.edit');
Route::put('/admin/posts/{post}', [AdminController::class, 'updatePost'])->name('admin.posts.update');
Route::delete('/admin/posts/{post}', [AdminController::class, 'destroyPost'])->name('admin.posts.destroy');
Route::get('/admin/categories/create', [AdminController::class, 'createCategory'])->name('admin.categories.create');
Route::post('/admin/categories', [AdminController::class, 'storeCategory'])->name('admin.categories.store');
Route::get('/admin/categories/{category}/edit', [AdminController::class, 'editCategory'])->name('admin.categories.edit');
Route::put('/admin/categories/{category}', [AdminController::class, 'updateCategory'])->name('admin.categories.update');
Route::delete('/admin/categories/{category}', [AdminController::class, 'destroyCategory'])->name('admin.categories.destroy');
Route::get('/admin/messages/create', [AdminController::class, 'createMessage'])->name('admin.messages.create');
Route::post('/admin/messages', [AdminController::class, 'storeMessage'])->name('admin.messages.store');
Route::get('/admin/messages/{message}/edit', [AdminController::class, 'editMessage'])->name('admin.messages.edit');
Route::put('/admin/messages/{message}', [AdminController::class, 'updateMessage'])->name('admin.messages.update');
Route::delete('/admin/messages/{message}', [AdminController::class, 'destroyMessage'])->name('admin.messages.destroy');
Route::get('/admin/team-members/create', [AdminController::class, 'createTeamMember'])->name('admin.team-members.create');
Route::post('/admin/team-members', [AdminController::class, 'storeTeamMember'])->name('admin.team-members.store');
Route::get('/admin/team-members/{teamMember}/edit', [AdminController::class, 'editTeamMember'])->name('admin.team-members.edit');
Route::put('/admin/team-members/{teamMember}', [AdminController::class, 'updateTeamMember'])->name('admin.team-members.update');
Route::delete('/admin/team-members/{teamMember}', [AdminController::class, 'destroyTeamMember'])->name('admin.team-members.destroy');
