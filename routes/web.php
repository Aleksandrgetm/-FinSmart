<?php

use App\Http\Controllers\Admin\BlogPostController;
use App\Http\Controllers\Admin\CarouselImageController;
use App\Http\Controllers\Admin\PhotoController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\ContactMessageController;
use App\Http\Controllers\PublicContentController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('app', ['page' => 'site']);
})->name('home');

Route::get('/privatuma-politika', function () {
    return view('app', ['page' => 'privacy']);
})->name('privacy');

Route::get('/sazinaties', function () {
    return view('app', ['page' => 'contact']);
})->name('contact');

Route::get('/aktualitates/{slug}', function (string $slug) {
    return view('app', ['page' => 'blog', 'slug' => $slug]);
})->name('blog.show');

Route::middleware('guest')->group(function (): void {
    Route::get('/login', [LoginController::class, 'create'])->name('login');
    Route::post('/login', [LoginController::class, 'store'])->name('login.store');
});

Route::middleware('auth')->group(function (): void {
    Route::post('/logout', [LoginController::class, 'destroy'])->name('logout');

    Route::get('/dashboard', function () {
        return view('app', ['page' => 'admin']);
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
