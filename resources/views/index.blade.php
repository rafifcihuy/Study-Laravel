<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Warta Kini — Portal Berita Modern</title>
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link href="https://fonts.googleapis.com/css2?family=Merriweather:wght@700;900&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet" />
    @vite(['resources/css/news.css', 'resources/js/news.js'])
</head>
<body>
    <div id="news-app"></div>

    @php
        $newsData = [
            'articles' => $articles ?? [],
            'categories' => $categories ?? [],
            'activeSlug' => $activeSlug ?? null,
            'user' => Auth::check() ? [
                'name' => Auth::user()->name,
                'email' => Auth::user()->email ?? null,
            ] : null,
            'urls' => [
                'home' => url('/'),
                'login' => route('login'),
                'blog' => url('/blog'),
                'about' => url('/about'),
                'contact' => url('/contact'),
            ],
        ];
    @endphp

    <script>
        window.__NEWS_DATA__ = @json($newsData);
    </script>
</body>
</html>
