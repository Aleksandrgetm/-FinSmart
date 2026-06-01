<?php

namespace Tests\Feature;

use App\Models\BlogPost;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AdminBlogPostControllerTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_publish_blog_post_without_image(): void
    {
        $user = User::factory()->create();

        $response = $this
            ->actingAs($user)
            ->postJson('/api/admin/blog-posts', [
                'title' => 'Virsgrāmatas pārskatīšanas ceļvedis',
                'excerpt' => 'Īss ievads par pārskatīšanu.',
                'content' => 'Pilns ieraksta saturs.',
                'published_at' => '2026-06-01',
            ]);

        $response
            ->assertCreated()
            ->assertJsonPath('title', 'Virsgrāmatas pārskatīšanas ceļvedis')
            ->assertJsonPath('slug', 'virsgramatas-parskatisanas-celvedis');

        $this->assertDatabaseHas('blog_posts', [
            'title' => 'Virsgrāmatas pārskatīšanas ceļvedis',
            'slug' => 'virsgramatas-parskatisanas-celvedis',
        ]);
    }

    public function test_admin_can_publish_blog_post_with_image(): void
    {
        Storage::fake('public');
        $user = User::factory()->create();

        $response = $this
            ->actingAs($user)
            ->post('/api/admin/blog-posts', [
                'title' => 'Jauns ieraksts',
                'excerpt' => 'Īss ievads.',
                'content' => 'Pilns saturs.',
                'published_at' => '2026-06-01',
                'image' => UploadedFile::fake()->image('blogs.jpg'),
            ], [
                'Accept' => 'application/json',
            ]);

        $response->assertCreated();

        $post = BlogPost::firstOrFail();
        Storage::disk('public')->assertExists($post->image);
    }

    public function test_admin_receives_validation_error_without_date(): void
    {
        $user = User::factory()->create();

        $response = $this
            ->actingAs($user)
            ->postJson('/api/admin/blog-posts', [
                'title' => 'Ieraksts bez datuma',
                'excerpt' => 'Īss ievads.',
                'content' => 'Pilns ieraksta saturs.',
            ]);

        $response
            ->assertUnprocessable()
            ->assertJsonValidationErrors(['published_at']);
    }

    public function test_admin_receives_latvian_validation_message(): void
    {
        $user = User::factory()->create();

        $response = $this
            ->actingAs($user)
            ->postJson('/api/admin/blog-posts', [
                'title' => '',
                'excerpt' => '',
                'content' => '',
            ]);

        $response
            ->assertUnprocessable()
            ->assertJsonValidationErrors(['title', 'excerpt', 'content'])
            ->assertJsonPath('errors.title.0', 'Lūdzu, ievadiet virsrakstu.');
    }

    public function test_admin_receives_latvian_image_size_message(): void
    {
        $user = User::factory()->create();

        $response = $this
            ->actingAs($user)
            ->post('/api/admin/blog-posts', [
                'title' => 'Ieraksts ar lielu attēlu',
                'excerpt' => 'Īss ievads.',
                'content' => 'Pilns saturs.',
                'published_at' => '2026-06-01',
                'image' => UploadedFile::fake()->image('large.jpg')->size(5000),
            ], [
                'Accept' => 'application/json',
            ]);

        $response
            ->assertUnprocessable()
            ->assertJsonPath('errors.image.0', 'Attēls nedrīkst pārsniegt 4 MB.');
    }
}
