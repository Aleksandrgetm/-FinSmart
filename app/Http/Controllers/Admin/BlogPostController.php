<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\BlogPost;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class BlogPostController extends Controller
{
    public function index(): JsonResponse
    {
        $posts = BlogPost::query()
            ->latest('published_at')
            ->latest('id')
            ->get()
            ->map(fn (BlogPost $post) => $this->transform($post));

        return response()->json($posts);
    }

    public function store(Request $request): JsonResponse
    {
        $data = $this->validated($request);
        $post = BlogPost::create($data);

        return response()->json($this->transform($post), 201);
    }

    public function update(Request $request, BlogPost $blogPost): JsonResponse
    {
        $blogPost->update($this->validated($request, $blogPost));

        return response()->json($this->transform($blogPost->fresh()));
    }

    public function destroy(BlogPost $blogPost): JsonResponse
    {
        if ($blogPost->image) {
            Storage::disk('public')->delete($blogPost->image);
        }

        $blogPost->delete();

        return response()->json(['status' => 'ok']);
    }

    protected function validated(Request $request, ?BlogPost $blogPost = null): array
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'slug' => [
                'nullable',
                'string',
                'max:255',
                Rule::unique('blog_posts', 'slug')->ignore($blogPost?->id),
            ],
            'excerpt' => ['required', 'string', 'max:500'],
            'content' => ['nullable', 'string'],
            'image' => ['nullable', 'string', 'max:255'],
            'published_at' => ['nullable', 'date'],
            'is_published' => ['required', 'boolean'],
        ]);

        $data['slug'] = Str::slug($data['slug'] ?: $data['title']);

        return $data;
    }

    protected function transform(BlogPost $post): array
    {
        return [
            'id' => $post->id,
            'title' => $post->title,
            'slug' => $post->slug,
            'excerpt' => $post->excerpt,
            'content' => $post->content,
            'image' => $post->image,
            'image_url' => $post->image ? Storage::disk('public')->url($post->image) : null,
            'published_at' => $post->published_at?->toAtomString(),
            'is_published' => $post->is_published,
            'created_at' => $post->created_at?->toAtomString(),
            'updated_at' => $post->updated_at?->toAtomString(),
        ];
    }
}
