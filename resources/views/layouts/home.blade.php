<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'KabarKode')</title>
    <link href="{{ asset('css/home.css') }}" rel="stylesheet">
</head>

<body>
    <header class="site-header">
        <div class="wrap">
            <div class="topbar">
                <p class="eyebrow">{{ now()->format('d M Y') }}</p>
                <a class="brand" href="{{ url('/home') }}">
                    <span class="brand-mark">K</span>
                    Kabar<span>Kode</span>
                </a>
                <div class="header-actions">
                    <button id="mode" class="theme-button" type="button">Tema</button>
                </div>
            </div>
            <nav class="nav-row" aria-label="Navigasi utama">
                <a href="{{ url('/home') }}">Beranda</a>
                <a href="{{ url('/blog') }}">Blog</a>
                <a href="{{ url('/about') }}">About</a>
                <a href="{{ url('/contact') }}">Kontak</a>
            </nav>
        </div>
    </header>

    <main class="page-main">
        <div class="wrap">
            @yield('content')
        </div>
    </main>

    <footer class="site-footer">
        <div class="wrap">© 2026 KabarKode. Proyek latihan.</div>
    </footer>

    <script>
        document.getElementById("mode").onclick = () => document.body.classList.toggle("light");
    </script>
</body>

</html>
