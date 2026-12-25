<?php

use App\Http\Controllers\AboutController;
use App\Http\Controllers\BlogController;
use App\Http\Controllers\LoginController;
use App\Models\Blog;
use App\Models\Category;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

Route::get('/login',  [LoginController::class, 'index'])->name('login')->middleware('guest');
Route::post('/login', [LoginController::class, 'authenticate'])->middleware('guest');
Route::post('/logout', [LoginController::class, 'logout'])->middleware('auth');

Route::middleware('auth')->group(function () {
    Route::get('/about', [AboutController::class, 'index']);
    Route::post  ('/about', [AboutController::class, 'store']);
    Route::put('/about/{blog}', [AboutController::class, 'update']);
    Route::delete('/about/{about}', [AboutController::class, 'destroy']);
});

Route::get('/home', function () {
    $judul = 'Home';
    $user = Auth::user();
    $latestBlogs = Blog::with(['author', 'category'])->latest()->limit(4)->get();
    $popularBlogs = Blog::with(['author', 'category'])->latest()->limit(3)->get();
    $categories = Category::with([
        'blogs' => fn ($query) => $query->latest()->limit(3),
    ])
        ->whereHas('blogs')
        ->orderBy('name')
        ->get();

    return view('home', compact('judul', 'user', 'latestBlogs', 'popularBlogs', 'categories'));
})->middleware('auth');
Route::get('/blog', function () {
    $blogs = Blog::with(['author', 'category'])->latest()->orderByDesc('id')->paginate(21);
    $users = User::get(); 
    return view('blog', compact('blogs', 'users'));
})->middleware('auth');
Route::get('/blog/{slug}', function ($slug) {
    $blogs = Blog::where('slug', $slug)->firstOrFail(); 
    return view('blog-detail', compact('blogs'));
})->middleware('auth');  
Route::get('/author/{user}', function ($user) {
    $author = User::where('username', $user)->firstOrFail();
    $author->load('blogs.author');   
    $blogs = $author->blogs;
    return view('blog-author', compact('author', 'blogs'));
})->middleware('auth');
Route::get('/category/{name}', function ($name) {
    $category = Category::where('name', $name)->firstOrFail();
    $category->load('blogs.author');   
    return view('blog-category', compact('category', 'blogs'));
})->middleware('auth');
Route::get('/contact', function () { 
    $user = Auth::user();
    return view('contact', compact('user'));
})->middleware('auth');
