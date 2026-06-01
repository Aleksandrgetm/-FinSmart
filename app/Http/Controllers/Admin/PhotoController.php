<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class PhotoController extends Controller
{
    public function index(): JsonResponse
    {
        $files = collect(Storage::disk('public')->files('uploads'))
            ->sort()
            ->values()
            ->map(fn (string $path) => $this->transform($path));

        return response()->json($files);
    }

    public function store(Request $request): JsonResponse
    {
        $data = $request->validate([
            'photo' => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
        ]);

        $path = $data['photo']->storeAs(
            'uploads',
            Str::uuid().'.'.$data['photo']->getClientOriginalExtension(),
            'public',
        );

        return response()->json($this->transform($path), 201);
    }

    public function destroy(Request $request): JsonResponse
    {
        $data = $request->validate([
            'path' => ['required', 'string'],
        ]);

        Storage::disk('public')->delete($data['path']);

        return response()->json(['status' => 'ok']);
    }

    protected function transform(string $path): array
    {
        return [
            'path' => $path,
            'url' => Storage::disk('public')->url($path),
            'name' => basename($path),
        ];
    }
}
