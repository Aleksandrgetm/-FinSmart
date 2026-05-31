<?php

namespace App\Http\Controllers;

use App\Models\BlogPost;
use App\Models\CarouselImage;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Storage;

class PublicContentController extends Controller
{
    public function blogPosts(): JsonResponse
    {
        $posts = BlogPost::query()
            ->where('is_published', true)
            ->whereNotNull('published_at')
            ->orderByDesc('published_at')
            ->get()
            ->map(fn (BlogPost $post) => [
                'id' => $post->id,
                'title' => $post->title,
                'slug' => $post->slug,
                'excerpt' => $post->excerpt,
                'content' => $post->content,
                'image_url' => $post->image ? Storage::disk('public')->url($post->image) : null,
                'published_at' => $post->published_at?->toDateString(),
            ]);

        return response()->json($posts);
    }

    public function carouselImages(): JsonResponse
    {
        $images = CarouselImage::query()
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get()
            ->map(fn (CarouselImage $image) => [
                'id' => $image->id,
                'title' => $image->title,
                'image_url' => Storage::disk('public')->url($image->image),
                'sort_order' => $image->sort_order,
            ]);

        return response()->json($images);
    }
}
