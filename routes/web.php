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
use Illuminate\Support\Str;

$formatBlogForNews = function (Blog $blog, int $idx = 0): array {
    $fallbackImages = [
        'https://images.unsplash.com/photo-1486406146926-c627a92ad1ab?auto=format&fit=crop&w=1000&q=80',
        'https://images.unsplash.com/photo-1522071820081-009f0129c71c?auto=format&fit=crop&w=900&q=80',
        'https://images.unsplash.com/photo-1494412574643-ff11b0a5c1c3?auto=format&fit=crop&w=900&q=80',
        'https://images.unsplash.com/photo-1461896836934-ffe607ba8211?auto=format&fit=crop&w=900&q=80',
        'https://images.unsplash.com/photo-1611974789855-9c2a0a7236a3?auto=format&fit=crop&w=900&q=80',
        'https://images.unsplash.com/photo-1517245386807-bb43f82c33c4?auto=format&fit=crop&w=900&q=80',
    ];
    $wordCount = str_word_count(strip_tags((string) $blog->body));
    $readMinutes = max(1, (int) ceil($wordCount / 200));

    return [
        'id' => $blog->id,
        'slug' => $blog->slug,
        'title' => $blog->title,
        'category' => optional($blog->category)->name ?? 'Berita',
        'author' => optional($blog->author)->name ?? 'Redaksi',
        'date' => optional($blog->created_at)?->diffForHumans() ?? 'Baru saja',
        'readTime' => $readMinutes . ' menit baca',
        'image' => $fallbackImages[$idx % count($fallbackImages)],
        'excerpt' => Str::limit(strip_tags((string) $blog->body), 140),
        'body' => (string) $blog->body,
        'isBreaking' => $idx === 0,
    ];
};

Route::get('/', function () use ($formatBlogForNews) {
    $articles = [];
    $categories = [];

    try {
        $blogs = Blog::with(['author', 'category'])->latest()->orderByDesc('id')->take(24)->get();
        $articles = $blogs->values()->map(fn ($b, $i) => $formatBlogForNews($b, $i))->all();
        $categories = Category::pluck('name')->all();
    } catch (\Throwable $e) {
        // Fallback otomatis ke contoh berita Vue jika DB belum aktif/kosong
    }

    return view('index', [
        'articles' => $articles,
        'categories' => $categories,
        'activeSlug' => null,
    ]);
});

Route::middleware('auth')->group(function () {
    Route::get('/about', [AboutController::class, 'index']);
    Route::post  ('/about', [AboutController::class, 'store']);
    Route::put('/about/{blog}', [AboutController::class, 'update']);
    Route::delete('/about/{about}', [AboutController::class, 'destroy']);
});

Route::get('/coba', function () {
    $posts = [
        ['judul' => 'Judul berita utama hari ini', 'kategori' => 'Teknologi', 'ringkasan' => 'Ringkasan singkat berita.', 'tanggal' => '7 Desember 2026'],
        ['judul' => 'Berita kedua tentang olahraga', 'kategori' => 'Olahraga', 'ringkasan' => 'Ringkasan singkat berita.', 'tanggal' => '7 Desember 2026'],
        ['judul' => 'Berita ketiga dari dunia hiburan', 'kategori' => 'Hiburan', 'ringkasan' => 'Ringkasan singkat berita.', 'tanggal' => '6 Desember 2026'],
        ['judul' => 'Berita keempat seputar kampus', 'kategori' => 'Pendidikan', 'ringkasan' => 'Ringkasan singkat berita.', 'tanggal' => '6 Desember 2026'],
    ];

    return view('coba', compact('posts'));
});

Route::get('/home', function () {
    $judul = 'Home';
    $user = Auth::user();
    return view('home', compact('judul', 'user'));
})->middleware('auth');
Route::get('/blog', function () {
    $blogs = Blog::with(['author', 'category'])->latest()->orderByDesc('id')->paginate(21);
    $users = User::get(); // <- INI Eager Loading
    return view('blog', compact('blogs', 'users'));
})->middleware('auth');
Route::get('/blog/{slug}', function ($slug) {
    $blogs = Blog::where('slug', $slug)->firstOrFail(); 
    // $blogs = Blog::with('author')->get(); 
    return view('blog-detail', compact('blogs'));
})->middleware('auth');  
Route::get('/author/{user}', function ($user) {
    $author = User::where('username', $user)->firstOrFail();
    $author->load('blogs.author');   // Lazy Eager Loading, sekalian ambil category tiap blog
    $blogs = $author->blogs;
    return view('blog-author', compact('author', 'blogs'));
})->middleware('auth');
Route::get('/category/{name}', function ($name) {
    $category = Category::where('name', $name)->firstOrFail();
    $category->load('blogs.author');   // Lazy Eager Loading, sekalian ambil author tiap blog  (Kenapa ini kok pake blog.author buka blog.category? karena kita mau ambil author tiap blog, bukan category tiap blog)
    $blogs = $category->blogs;                                                              // (terus bedanya sama yg atas itu kan pake blog.author, nah ini pake blog.category, jadi beda, karena kita mau ambil author tiap blog bukan category tiap blog)
    // $category = Category::all();
    return view('blog-category', compact('category', 'blogs'));
})->middleware('auth');
Route::get('/contact', function () { 
    $user = Auth::user();
    return view('contact', compact('user'));
})->middleware('auth');
