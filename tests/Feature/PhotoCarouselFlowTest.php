<?php

namespace Tests\Feature;

use App\Models\CarouselImage;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class PhotoCarouselFlowTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_list_photos_from_carousel_storage(): void
    {
        $user = User::factory()->create();

        CarouselImage::query()->create([
            'title' => 'First slide',
            'image' => 'carousel-images/first-slide.jpg',
            'sort_order' => 1,
            'is_active' => true,
        ]);

        $this
            ->actingAs($user)
            ->getJson('/api/admin/photos')
            ->assertOk()
            ->assertJsonCount(1)
            ->assertJsonPath('0.title', 'First slide')
            ->assertJsonPath('0.image', 'carousel-images/first-slide.jpg');
    }

    public function test_admin_upload_creates_carousel_image_record_and_file(): void
    {
        Storage::fake('public');
        $user = User::factory()->create();

        $response = $this
            ->actingAs($user)
            ->postJson('/api/admin/photos', [
                'photo_name' => 'carousel-photo.jpg',
                'photo_mime_type' => 'image/jpeg',
                'photo_data' => 'data:image/jpeg;base64,'.base64_encode('fake-jpeg-binary'),
            ], [
                'Accept' => 'application/json',
            ]);

        $response
            ->assertCreated()
            ->assertJsonPath('title', 'carousel-photo')
            ->assertJsonPath('is_active', true);

        $image = CarouselImage::query()->firstOrFail();

        $this->assertSame('carousel-photo', $image->title);
        Storage::disk('public')->assertExists($image->image);
    }

    public function test_public_carousel_endpoint_returns_uploaded_admin_photos(): void
    {
        Storage::fake('public');

        $activeImage = CarouselImage::query()->create([
            'title' => 'Visible slide',
            'image' => 'carousel-images/visible-slide.jpg',
            'sort_order' => 2,
            'is_active' => true,
        ]);

        CarouselImage::query()->create([
            'title' => 'Hidden slide',
            'image' => 'carousel-images/hidden-slide.jpg',
            'sort_order' => 1,
            'is_active' => false,
        ]);

        $response = $this->getJson('/api/carousel-images');

        $response
            ->assertOk()
            ->assertJsonCount(1)
            ->assertJsonPath('0.id', $activeImage->id)
            ->assertJsonPath('0.title', 'Visible slide')
            ->assertJsonPath('0.sort_order', 2);
    }

    public function test_admin_can_delete_uploaded_carousel_photo(): void
    {
        Storage::fake('public');
        $user = User::factory()->create();

        $image = CarouselImage::query()->create([
            'title' => 'Delete me',
            'image' => 'carousel-images/delete-me.jpg',
            'sort_order' => 1,
            'is_active' => true,
        ]);

        Storage::disk('public')->put($image->image, 'fake-image-content');

        $this
            ->actingAs($user)
            ->deleteJson('/api/admin/photos', ['id' => $image->id])
            ->assertOk()
            ->assertJsonPath('status', 'ok');

        $this->assertDatabaseMissing('carousel_images', ['id' => $image->id]);
        Storage::disk('public')->assertMissing($image->image);
    }
}
