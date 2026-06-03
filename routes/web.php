<?php

use App\Http\Controllers\Admin\BlogPostController;
use App\Http\Controllers\Admin\CarouselImageController;
use App\Http\Controllers\Admin\PhotoController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\ContactMessageController;
use App\Http\Controllers\PublicContentController;
use App\Models\BlogPost;
use App\Support\Seo;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/', function (Request $request) {
    return view('app', [
        'page' => 'site',
        'seo' => Seo::forPage('site', $request),
    ]);
})->name('home');

Route::get('/privatuma-politika', function (Request $request) {
    return view('app', [
        'page' => 'privacy',
        'seo' => Seo::forPage('privacy', $request),
    ]);
})->name('privacy');

Route::get('/cookies', function (Request $request) {
    return view('app', [
        'page' => 'cookies',
        'seo' => Seo::forPage('cookies', $request),
    ]);
})->name('cookies');

Route::get('/sazinaties', function (Request $request) {
    return view('app', [
        'page' => 'contact',
        'seo' => Seo::forPage('contact', $request),
    ]);
})->name('contact');

Route::get('/aktualitates/{slug}', function (Request $request, string $slug) {
    $blogPost = BlogPost::query()
        ->where('slug', $slug)
        ->whereNotNull('published_at')
        ->where('published_at', '<=', now())
        ->firstOrFail();

    return view('app', [
        'page' => 'blog',
        'slug' => $slug,
        'blogPost' => $blogPost,
        'seo' => Seo::forPage('blog', $request, $blogPost),
    ]);
})->name('blog.show');

Route::get('/sitemap.xml', function () {
    $staticPages = [
        route('home'),
        route('privacy'),
        route('cookies'),
        route('contact'),
    ];

    $blogPages = BlogPost::query()
        ->whereNotNull('published_at')
        ->where('published_at', '<=', now())
        ->orderByDesc('published_at')
        ->get(['slug', 'published_at']);

    $urls = collect($staticPages)->map(fn (string $url) => [
        'loc' => $url,
        'lastmod' => now()->toDateString(),
    ])->merge(
        $blogPages->map(fn (BlogPost $post) => [
            'loc' => route('blog.show', ['slug' => $post->slug]),
            'lastmod' => $post->published_at?->toDateString() ?? now()->toDateString(),
        ])
    );

    return response()
        ->view('sitemap', ['urls' => $urls])
        ->header('Content-Type', 'application/xml; charset=UTF-8');
})->name('sitemap');

Route::middleware('guest')->group(function (): void {
    Route::get('/login', [LoginController::class, 'create'])->name('login');
    Route::post('/login', [LoginController::class, 'store'])->name('login.store');
});

Route::middleware('auth')->group(function (): void {
    Route::post('/logout', [LoginController::class, 'destroy'])->name('logout');

    Route::get('/dashboard', function (Request $request) {
        return view('app', [
            'page' => 'admin',
            'seo' => Seo::forPage('admin', $request),
        ]);
    })->name('dashboard');

    Route::prefix('api/admin')->group(function (): void {
        Route::get('/blog-posts', [BlogPostController::class, 'index']);
        Route::post('/blog-posts', [BlogPostController::class, 'store']);
        Route::put('/blog-posts/{blogPost}', [BlogPostController::class, 'update']);
        Route::delete('/blog-posts/{blogPost}', [BlogPostController::class, 'destroy']);

        Route::get('/carousel-images', [CarouselImageController::class, 'index']);
        Route::post('/carousel-images', [CarouselImageController::class, 'store']);
        Route::put('/carousel-images/{carouselImage}', [CarouselImageController::class, 'update']);
        Route::delete('/carousel-images/{carouselImage}', [CarouselImageController::class, 'destroy']);

        Route::get('/photos', [PhotoController::class, 'index']);
        Route::post('/photos', [PhotoController::class, 'store']);
        Route::delete('/photos', [PhotoController::class, 'destroy']);
    });
});

Route::prefix('api')->group(function (): void {
    Route::get('/blog-posts', [PublicContentController::class, 'blogPosts']);
    Route::get('/blog-posts/{slug}', [PublicContentController::class, 'blogPost']);
    Route::get('/carousel-images', [PublicContentController::class, 'carouselImages']);
    Route::post('/contact-message', [ContactMessageController::class, 'send']);
});
