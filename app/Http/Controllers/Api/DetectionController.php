<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Detection;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class DetectionController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $detections = Detection::where('user_id', $request->user()->id)
            ->orderBy('detected_at', 'desc')
            ->paginate(20);

        return response()->json([
            'data' => $detections,
        ]);
    }

    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'detected_object' => ['required', 'string', 'max:255'],
            'confidence' => ['required', 'numeric', 'min:0', 'max:100'],
            'screenshot' => ['nullable', 'string'],
            'duration_seconds' => ['nullable', 'integer', 'min:0'],
            'detected_at' => ['required', 'date'],
        ]);

        $detection = Detection::create([
            'user_id' => $request->user()->id,
            'detected_object' => $validated['detected_object'],
            'confidence' => $validated['confidence'],
            'screenshot_path' => $validated['screenshot'] ?? null,
            'duration_seconds' => $validated['duration_seconds'] ?? null,
            'detected_at' => $validated['detected_at'],
        ]);

        return response()->json([
            'message' => 'Detection recorded successfully.',
            'data' => $detection,
        ], 201);
    }

    public function show(Request $request, $id): JsonResponse
    {
        $detection = Detection::where('user_id', $request->user()->id)
            ->findOrFail($id);

        return response()->json([
            'data' => $detection,
        ]);
    }

    public function getToday(Request $request): JsonResponse
    {
        $count = Detection::where('user_id', $request->user()->id)
            ->whereDate('detected_at', Carbon::today())
            ->count();

        return response()->json([
            'data' => [
                'count' => $count,
                'date' => Carbon::today()->toDateString(),
            ],
        ]);
    }

    public function getWeekly(Request $request): JsonResponse
    {
        $detections = Detection::where('user_id', $request->user()->id)
            ->whereBetween('detected_at', [Carbon::now()->startOfWeek(), Carbon::now()->endOfWeek()])
            ->selectRaw('DATE(detected_at) as date, COUNT(*) as count')
            ->groupBy('date')
            ->orderBy('date')
            ->get();

        return response()->json([
            'data' => $detections,
        ]);
    }

    public function getMonthly(Request $request): JsonResponse
    {
        $detections = Detection::where('user_id', $request->user()->id)
            ->whereBetween('detected_at', [Carbon::now()->startOfMonth(), Carbon::now()->endOfMonth()])
            ->selectRaw('YEARWEEK(detected_at) as week, COUNT(*) as count')
            ->groupBy('week')
            ->orderBy('week')
            ->get();

        return response()->json([
            'data' => $detections,
        ]);
    }
}
