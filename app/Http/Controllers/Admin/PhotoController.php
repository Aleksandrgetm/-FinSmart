<?php

namespace App\Http\Controllers\Admin;

use App\Models\CarouselImage;
use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class PhotoController extends Controller
{
    public function index(): JsonResponse
    {
        $files = CarouselImage::query()
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get()
            ->map(fn (CarouselImage $image) => $this->transform($image));

        return response()->json($files);
    }

    public function store(Request $request): JsonResponse
    {
        $payload = $request->validate([
            'photo_name' => ['required', 'string', 'max:255'],
            'photo_mime_type' => ['required', 'string', 'in:image/jpeg,image/png,image/webp'],
            'photo_data' => ['required', 'string'],
        ]);

        $path = $this->storeFromBase64(
            $payload['photo_data'],
            $payload['photo_name'],
            $payload['photo_mime_type'],
        );

        $image = CarouselImage::create([
            'title' => pathinfo($payload['photo_name'], PATHINFO_FILENAME),
            'image' => $path,
            'sort_order' => ((int) CarouselImage::max('sort_order')) + 1,
            'is_active' => true,
        ]);

        return response()->json($this->transform($image), 201);
    }

    public function destroy(Request $request): JsonResponse
    {
        $data = $request->validate([
            'id' => ['required', 'integer', 'exists:carousel_images,id'],
        ]);

        $image = CarouselImage::query()->findOrFail($data['id']);

        Storage::disk('public')->delete($image->image);
        $image->delete();

        return response()->json(['status' => 'ok']);
    }

    protected function storeFromBase64(string $photoData, string $photoName, string $mimeType): string
    {
        if (!preg_match('/^data:(image\/(?:jpeg|png|webp));base64,/', $photoData, $matches)) {
            throw ValidationException::withMessages([
                'photo' => 'Attēlam jābūt JPG, JPEG, PNG vai WEBP formātā.',
            ]);
        }

        if ($matches[1] !== $mimeType) {
            throw ValidationException::withMessages([
                'photo' => 'Attēla MIME tips neatbilst izvēlētajam failam.',
            ]);
        }

        $decoded = base64_decode(substr($photoData, strpos($photoData, ',') + 1), true);

        if ($decoded === false) {
            throw ValidationException::withMessages([
                'photo' => 'Neizdevās nolasīt augšupielādēto attēlu.',
            ]);
        }

        if (strlen($decoded) > 4 * 1024 * 1024) {
            throw ValidationException::withMessages([
                'photo' => 'Attēls nedrīkst pārsniegt 4 MB.',
            ]);
        }

        $extension = match ($mimeType) {
            'image/jpeg' => 'jpg',
            'image/png' => 'png',
            'image/webp' => 'webp',
            default => null,
        };

        if ($extension === null) {
            throw ValidationException::withMessages([
                'photo' => 'Attēlam jābūt JPG, JPEG, PNG vai WEBP formātā.',
            ]);
        }

        $path = 'carousel-images/'.Str::uuid().'.'.$extension;
        Storage::disk('public')->put($path, $decoded);

        return $path;
    }

    protected function transform(CarouselImage $image): array
    {
        return [
            'id' => $image->id,
            'title' => $image->title,
            'image' => $image->image,
            'image_url' => '/storage/'.$image->image,
            'name' => basename($image->image),
            'sort_order' => $image->sort_order,
            'is_active' => $image->is_active,
            'created_at' => $image->created_at?->toAtomString(),
            'updated_at' => $image->updated_at?->toAtomString(),
        ];
    }
}
