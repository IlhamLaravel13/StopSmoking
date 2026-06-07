<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ProfileController extends Controller
{
    public function show(Request $request): JsonResponse
    {
        $profile = $request->user()->profile;

        if (!$profile) {
            return response()->json([
                'message' => 'Profile not found.',
            ], 404);
        }

        return response()->json([
            'data' => $profile,
        ]);
    }

    public function update(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'bio' => ['nullable', 'string', 'max:1000'],
            'age' => ['nullable', 'integer', 'min:1', 'max:150'],
            'gender' => ['nullable', 'string', 'in:male,female,other'],
            'smoking_start_year' => ['nullable', 'integer', 'min:1900', 'max:' . date('Y')],
            'cigarettes_per_day' => ['nullable', 'integer', 'min:0'],
            'health_goal' => ['nullable', 'string', 'max:1000'],
            'cigarette_price_per_pack' => ['nullable', 'numeric', 'min:0'],
            'cigarettes_per_pack' => ['nullable', 'integer', 'min:1', 'max:100'],
            'monthly_budget' => ['nullable', 'numeric', 'min:0'],
        ]);

        $profile = $request->user()->profile()->updateOrCreate(
            ['user_id' => $request->user()->id],
            $validated
        );

        return response()->json([
            'message' => 'Profile updated successfully.',
            'data' => $profile,
        ]);
    }

    public function uploadAvatar(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'avatar' => ['required', 'image', 'mimes:jpeg,png,jpg,gif,webp', 'max:2048'],
        ]);

        $path = $request->file('avatar')->store('avatars', 'public');

        $profile = $request->user()->profile()->updateOrCreate(
            ['user_id' => $request->user()->id],
            ['avatar' => $path]
        );

        return response()->json([
            'message' => 'Avatar uploaded successfully.',
            'data' => [
                'avatar_url' => asset('storage/' . $path),
            ],
        ]);
    }
}
