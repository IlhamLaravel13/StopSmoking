<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Image;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ImageController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $query = Image::where('is_active', true);

        if ($request->filled('category')) {
            $query->where('category', $request->category);
        }

        $images = $query->orderBy('created_at', 'desc')->paginate(20);

        return response()->json([
            'data' => $images,
        ]);
    }

    public function show($id): JsonResponse
    {
        $image = Image::where('is_active', true)->findOrFail($id);

        return response()->json([
            'data' => $image,
        ]);
    }

    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:1000'],
            'image_path' => ['required', 'string'],
            'category' => ['required', 'string', 'max:100'],
            'is_active' => ['boolean'],
        ]);

        $validated['is_active'] = $validated['is_active'] ?? true;

        $image = Image::create($validated);

        return response()->json([
            'message' => 'Image created successfully.',
            'data' => $image,
        ], 201);
    }

    public function update(Request $request, $id): JsonResponse
    {
        $image = Image::findOrFail($id);

        $validated = $request->validate([
            'title' => ['sometimes', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:1000'],
            'image_path' => ['sometimes', 'string'],
            'category' => ['sometimes', 'string', 'max:100'],
            'is_active' => ['boolean'],
        ]);

        $image->update($validated);

        return response()->json([
            'message' => 'Image updated successfully.',
            'data' => $image,
        ]);
    }

    public function destroy($id): JsonResponse
    {
        $image = Image::findOrFail($id);
        $image->delete();

        return response()->json([
            'message' => 'Image deleted successfully.',
        ]);
    }
}
