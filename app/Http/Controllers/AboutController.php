<?php

namespace App\Http\Controllers;

use App\Models\Blog;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class AboutController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $user = Auth::user();
        $blogs = $user->blogs()->with(['author', 'category'])->latest()->get();

        return view('about', [
            'user' => $user,
            'blogs' => $blogs,
            'categories' => Category::all(),
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255|unique:blogs,title',
            'category_id' => 'required|exists:categories,id',
            'body' => 'required|string|min:20',
        ]);

        $baseSlug = Str::slug($validated['title']) ?: 'blog';
        $slug = $baseSlug;
        $suffix = 2;

        while (Blog::where('slug', $slug)->exists()) {
            $slug = $baseSlug . '-' . $suffix++;
        }

        $validated['slug'] = $slug;
        Auth::user()->blogs()->create($validated);

        return redirect('/about')->with('success', 'Blog berhasil ditambahkan!');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Blog $blog)
    {
        abort_if($blog->author_id !== Auth::id(), 403);

        $validated = $request->validate([
            'title' => 'required|max:255|unique:blogs,title,' . $blog->id,
            'category_id' => 'required|exists:categories,id',
            'body' => 'required|min:20',
        ]);

        $baseSlug = Str::slug($validated['title']) ?: 'blog';
        $slug = $baseSlug;
        $suffix = 2;

        while (Blog::where('slug', $slug)->where('id', '!=', $blog->id)->exists()) {
            $slug = $baseSlug . '-' . $suffix++;
        }

        $validated['slug'] = $slug;
        $blog->update($validated);

        return redirect('/about')->with('success', 'Blog berhasil diupdate!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Blog $about)
    {
        abort_if($about->author_id !== Auth::id(), 403, 'Anda tidak berhak menghapus blog ini.');
        $about->delete();
        
        return back()->with('success', 'Blog berhasil dihapus!');
    }
}
