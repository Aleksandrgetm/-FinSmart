<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\BlogPost;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Throwable;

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
        try {
            $validated = $this->validated($request);
            $validated['slug'] = $this->uniqueSlug($validated['title']);
            $validated['image'] = $this->storeImage($request);

            $post = BlogPost::create($validated);

            return response()->json($this->transform($post), 201);
        } catch (ValidationException $e) {
            throw $e;
        } catch (Throwable $e) {
            Log::error($e);

            return response()->json([
                'success' => false,
                'message' => 'Neizdevās saglabāt ierakstu.',
                'error' => config('app.debug') ? $e->getMessage() : null,
            ], 500);
        }
    }

    public function update(Request $request, BlogPost $blogPost): JsonResponse
    {
        try {
            $validated = $this->validated($request);
            $validated['slug'] = $this->uniqueSlug($validated['title'], $blogPost);
            if ($request->hasFile('image')) {
                if ($blogPost->image) {
                    Storage::disk('public')->delete($blogPost->image);
                }

                $validated['image'] = $this->storeImage($request);
            }

            $blogPost->update($validated);

            return response()->json($this->transform($blogPost->fresh()));
        } catch (ValidationException $e) {
            throw $e;
        } catch (Throwable $e) {
            Log::error($e);

            return response()->json([
                'success' => false,
                'message' => 'Neizdevās saglabāt ierakstu.',
                'error' => config('app.debug') ? $e->getMessage() : null,
            ], 500);
        }
    }

    public function destroy(BlogPost $blogPost): JsonResponse
    {
        if ($blogPost->image) {
            Storage::disk('public')->delete($blogPost->image);
        }

        $blogPost->delete();

        return response()->json(['status' => 'ok']);
    }

    protected function validated(Request $request): array
    {
        return $request->validate([
            'title' => 'required|string|max:255',
            'excerpt' => 'required|string|max:500',
            'content' => 'required|string',
            'published_at' => 'required|date',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:4096',
        ], [
            'title.required' => 'Lūdzu, ievadiet virsrakstu.',
            'title.max' => 'Virsraksts nedrīkst pārsniegt 255 rakstzīmes.',
            'excerpt.required' => 'Lūdzu, ievadiet ievadu.',
            'excerpt.max' => 'Ievads nedrīkst pārsniegt 500 rakstzīmes.',
            'content.required' => 'Lūdzu, ievadiet saturu.',
            'published_at.required' => 'Lūdzu, izvēlieties datumu.',
            'published_at.date' => 'Lūdzu, izvēlieties korektu datumu.',
            'image.image' => 'Attēla failam jābūt attēlam.',
            'image.mimes' => 'Attēlam jābūt JPG, JPEG, PNG vai WEBP formātā.',
            'image.max' => 'Attēls nedrīkst pārsniegt 4 MB.',
        ]);
    }

    protected function storeImage(Request $request): ?string
    {
        if (! $request->hasFile('image')) {
            return null;
        }

        return $request->file('image')->store('blogs', 'public');
    }

    protected function uniqueSlug(string $title, ?BlogPost $ignore = null): string
    {
        $baseSlug = Str::slug($title) ?: uniqid('post-');
        $slug = $baseSlug;
        $counter = 2;

        while (
            BlogPost::query()
                ->where('slug', $slug)
                ->when($ignore, fn ($query) => $query->whereKeyNot($ignore->id))
                ->exists()
        ) {
            $slug = "{$baseSlug}-{$counter}";
            $counter++;
        }

        return $slug;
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
            'image_url' => $post->image ? '/storage/'.$post->image : null,
            'published_at' => $post->published_at?->toAtomString(),
            'created_at' => $post->created_at?->toAtomString(),
            'updated_at' => $post->updated_at?->toAtomString(),
        ];
    }
}
