<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\CarouselImage;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class CarouselImageController extends Controller
{
    public function index(): JsonResponse
    {
        $images = CarouselImage::query()
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get()
            ->map(fn (CarouselImage $image) => $this->transform($image));

        return response()->json($images);
    }

    public function store(Request $request): JsonResponse
    {
        $data = $this->validated($request);
        $data['sort_order'] ??= (int) CarouselImage::max('sort_order') + 1;

        $image = CarouselImage::create($data);

        return response()->json($this->transform($image), 201);
    }

    public function update(Request $request, CarouselImage $carouselImage): JsonResponse
    {
        $data = $this->validated($request);
        $carouselImage->update($data);

        if ($request->filled('reorder')) {
            $this->reorder($request->input('reorder', []));
        }

        return response()->json($this->transform($carouselImage->fresh()));
    }

    public function destroy(CarouselImage $carouselImage): JsonResponse
    {
        if ($carouselImage->image) {
            Storage::disk('public')->delete($carouselImage->image);
        }

        $carouselImage->delete();

        return response()->json(['status' => 'ok']);
    }

    protected function validated(Request $request): array
    {
        return $request->validate([
            'title' => ['nullable', 'string', 'max:255'],
            'image' => ['required', 'string', 'max:255'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
            'is_active' => ['required', 'boolean'],
            'reorder' => ['sometimes', 'array'],
            'reorder.*.id' => ['required_with:reorder', 'integer', 'exists:carousel_images,id'],
            'reorder.*.sort_order' => ['required_with:reorder', 'integer', 'min:0'],
        ]);
    }

    protected function reorder(array $items): void
    {
        DB::transaction(function () use ($items): void {
            foreach ($items as $item) {
                CarouselImage::query()
                    ->whereKey($item['id'])
                    ->update(['sort_order' => $item['sort_order']]);
            }
        });
    }

    protected function transform(CarouselImage $image): array
    {
        return [
            'id' => $image->id,
            'title' => $image->title,
            'image' => $image->image,
            'image_url' => Storage::disk('public')->url($image->image),
            'sort_order' => $image->sort_order,
            'is_active' => $image->is_active,
            'created_at' => $image->created_at?->toAtomString(),
            'updated_at' => $image->updated_at?->toAtomString(),
        ];
    }
}
