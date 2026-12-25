@extends('layouts.home')

@section('title', 'KabarKode - ' . $judul)

@section('content')
    @if ($featuredBlog = $latestBlogs->first())
        <section class="hero-news">
            <article class="featured">
                <div class="featured-content">
                    <p class="eyebrow"><strong>Berita Utama</strong> · {{ $featuredBlog->category->name }}</p>
                    <h1>
                        <a href="{{ url('/blog/' . $featuredBlog->slug) }}">{{ $featuredBlog->title }}</a>
                    </h1>
                    <p>{{ Str::limit($featuredBlog->body, 180) }}</p>
                </div>
            </article>

            <aside class="latest-panel">
                <h2 class="panel-title">Terbaru</h2>
                <ul class="latest-list">
                    @forelse ($latestBlogs->skip(1)->take(4) as $blog)
                        <li>
                            <p class="meta">
                                <strong>{{ $blog->category->name }}</strong>
                                · {{ $blog->created_at->format('d M Y') }}
                            </p>
                            <a href="{{ url('/blog/' . $blog->slug) }}">{{ $blog->title }}</a>
                        </li>
                    @empty
                        <li>Belum ada artikel terbaru.</li>
                    @endforelse
                </ul>
            </aside>
        </section>
    @else
        <div class="empty">
            <h1>Belum ada artikel</h1>
            <p>Selamat datang, {{ $user->username }}. Artikel akan muncul setelah ditambahkan.</p>
        </div>
    @endif

    <section class="section">
        <div class="section-heading">
            <h2>Artikel Pilihan</h2>
            <a href="{{ url('/blog') }}">Lihat semua →</a>
        </div>
        <div class="article-grid">
            @forelse ($popularBlogs as $blog)
                <article class="article-card">
                    <div class="card-accent"></div>
                    <div class="card-body">
                        <p class="meta">
                            <strong>{{ $blog->category->name }}</strong>
                            · {{ $blog->created_at->format('d M Y') }}
                        </p>
                        <h3>
                            <a href="{{ url('/blog/' . $blog->slug) }}">{{ $blog->title }}</a>
                        </h3>
                        <p>{{ Str::limit($blog->body, 110) }}</p>
                    </div>
                </article>
            @empty
                <p class="empty">Belum ada artikel pilihan.</p>
            @endforelse
        </div>
    </section>

    <section class="section">
        <div class="section-heading">
            <h2>Kategori</h2>
        </div>
        <div class="category-chips">
            @forelse ($categories as $category)
                <a href="{{ url('/category/' . urlencode($category->name)) }}">{{ $category->name }}</a>
            @empty
                <span class="empty">Belum ada kategori.</span>
            @endforelse
        </div>
    </section>

    <div class="category-grid">
        @forelse ($categories as $category)
            <section class="section category-section">
                <div class="category-heading">
                    <h2>{{ $category->name }}</h2>
                    <a href="{{ url('/category/' . urlencode($category->name)) }}">Lihat kategori →</a>
                </div>
                <div class="category-articles">
                    @foreach ($category->blogs as $blog)
                        <article class="article-card">
                            <div class="card-accent"></div>
                            <div class="card-body">
                                <p class="meta">
                                    <strong>{{ $category->name }}</strong>
                                    · {{ $blog->created_at->format('d M Y') }}
                                </p>
                                <h3>
                                    <a href="{{ url('/blog/' . $blog->slug) }}">{{ $blog->title }}</a>
                                </h3>
                                <p>{{ Str::limit($blog->body, 110) }}</p>
                            </div>
                        </article>
                    @endforeach
                </div>
            </section>
        @empty
            <p class="empty">Belum ada artikel berdasarkan kategori.</p>
        @endforelse
    </div>
@endsection
