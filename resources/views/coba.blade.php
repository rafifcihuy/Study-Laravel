@extends('layouts.coba')

@section('title', 'Beranda')

@section('content')
<div class="row g-4">
    <div class="col-lg-8">
        <div class="card hero-card text-white border-0 mb-4">
            <img src="https://picsum.photos/900/400" class="card-img" alt="Berita utama">
            <div class="card-img-overlay d-flex flex-column justify-content-end hero-overlay">
                <span class="badge bg-danger align-self-start mb-2">Utama</span>
                <h2 class="card-title">{{ $posts[0]['judul'] }}</h2>
                <small>{{ $posts[0]['tanggal'] }}</small>
            </div>
        </div>

        <div class="row g-4">
            @foreach (array_slice($posts, 1) as $post)
            <div class="col-md-6">
                <div class="card h-100 border-0 shadow-sm">
                    <img src="https://picsum.photos/400/220?random={{ $loop->index }}" class="card-img-top" alt="">
                    <div class="card-body">
                        <span class="badge bg-primary mb-2">{{ $post['kategori'] }}</span>
                        <h5 class="card-title">{{ $post['judul'] }}</h5>
                        <p class="card-text text-muted">{{ $post['ringkasan'] }}</p>
                    </div>
                    <div class="card-footer bg-white border-0">
                        <small class="text-muted">{{ $post['tanggal'] }}</small>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>

    <aside class="col-lg-4">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white fw-bold">Berita Populer</div>
            <ul class="list-group list-group-flush">
                @foreach ($posts as $post)
                <li class="list-group-item">{{ $post['judul'] }}</li>
                @endforeach
            </ul>
        </div>
    </aside>
</div>
@endsection