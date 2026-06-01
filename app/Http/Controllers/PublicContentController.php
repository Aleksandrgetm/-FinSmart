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
            ->whereNotNull('published_at')
            ->where('published_at', '<=', now())
            ->orderByDesc('published_at')
            ->get()
            ->map(fn (BlogPost $post) => $this->transformBlogPost($post, includeContent: false));

        return response()->json($posts);
    }

    public function blogPost(string $slug): JsonResponse
    {
        $post = BlogPost::query()
            ->where('slug', $slug)
            ->whereNotNull('published_at')
            ->where('published_at', '<=', now())
            ->firstOrFail();

        return response()->json($this->transformBlogPost($post));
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

    protected function transformBlogPost(BlogPost $post, bool $includeContent = true): array
    {
        return [
            'id' => $post->id,
            'title' => $post->title,
            'slug' => $post->slug,
            'excerpt' => $post->excerpt,
            'content' => $includeContent ? $post->content : null,
            'image' => $post->image,
            'image_url' => $post->image ? '/storage/'.$post->image : null,
            'published_at' => $post->published_at?->toDateString(),
        ];
    }
}
