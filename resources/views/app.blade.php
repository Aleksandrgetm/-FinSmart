@php
    $appProps = [
        'page' => $page ?? 'site',
        'blogSlug' => $slug ?? null,
        'auth' => [
            'user' => auth()->user()
                ? [
                    'id' => auth()->id(),
                    'name' => auth()->user()->name,
                    'email' => auth()->user()->email,
                ]
                : null,
            'isAuthenticated' => auth()->check(),
        ],
        'routes' => [
            'home' => route('home'),
            'privacy' => route('privacy'),
            'cookies' => route('cookies'),
            'contact' => route('contact'),
            'login' => route('login'),
            'dashboard' => auth()->check() ? route('dashboard') : '/dashboard',
            'logout' => auth()->check() ? route('logout') : null,
            'adminBlogPosts' => '/api/admin/blog-posts',
            'adminCarouselImages' => '/api/admin/carousel-images',
            'adminPhotos' => '/api/admin/photos',
            'publicBlogPosts' => '/api/blog-posts',
            'publicCarouselImages' => '/api/carousel-images',
            'contactMessage' => '/api/contact-message',
        ],
    ];
    $seo = $seo ?? \App\Support\Seo::forPage($appProps['page'], request(), $blogPost ?? null);
@endphp
<!DOCTYPE html>
<html lang="lv">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $seo['title'] }}</title>
    <meta name="description" content="{{ $seo['description'] }}">
    <meta name="keywords" content="{{ $seo['keywords'] }}">
    <meta name="robots" content="{{ $seo['robots'] }}">
    <link rel="canonical" href="{{ $seo['canonical'] }}">
    <link rel="icon" type="image/x-icon" href="/favicon.ico">
    <link rel="icon" type="image/png" sizes="32x32" href="/favicon-32x32.png">
    <link rel="icon" type="image/png" sizes="16x16" href="/favicon-16x16.png">
    <link rel="apple-touch-icon" sizes="180x180" href="/apple-touch-icon.png">
    <meta property="og:locale" content="{{ $seo['locale'] }}">
    <meta property="og:site_name" content="{{ $seo['site_name'] }}">
    <meta property="og:title" content="{{ $seo['title'] }}">
    <meta property="og:description" content="{{ $seo['description'] }}">
    <meta property="og:image" content="{{ $seo['image'] }}">
    <meta property="og:type" content="{{ $seo['type'] }}">
    <meta property="og:url" content="{{ $seo['url'] }}">
    <meta name="twitter:card" content="{{ $seo['twitter_card'] }}">
    <meta name="twitter:title" content="{{ $seo['title'] }}">
    <meta name="twitter:description" content="{{ $seo['description'] }}">
    <meta name="twitter:image" content="{{ $seo['image'] }}">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <script>
        window.__APP_PAGE__ = @json($appProps['page']);
        window.__APP_PROPS__ = @json($appProps);
    </script>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
    <div
        id="app"
        data-page="{{ $appProps['page'] }}"
    ></div>
</body>
</html>
