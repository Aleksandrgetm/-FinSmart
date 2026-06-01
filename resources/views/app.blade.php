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
@endphp
<!DOCTYPE html>
<html lang="lv">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FinSmart | Grāmatvedības pakalpojumi</title>
    <meta name="description" content="SIA E&I FinSmart grāmatvedības pakalpojumi ar uzticamu, profesionālu un mūsdienīgu pieeju.">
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
