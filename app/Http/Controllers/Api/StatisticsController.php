<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Detection;
use App\Models\HealthScore;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class StatisticsController extends Controller
{
    public function dashboard(Request $request): JsonResponse
    {
        $userId = $request->user()->id;

        $totalDetections = Detection::where('user_id', $userId)->count();

        $weeklyDetections = Detection::where('user_id', $userId)
            ->whereBetween('detected_at', [Carbon::now()->startOfWeek(), Carbon::now()->endOfWeek()])
            ->count();

        $monthlyDetections = Detection::where('user_id', $userId)
            ->whereMonth('detected_at', Carbon::now()->month)
            ->whereYear('detected_at', Carbon::now()->year)
            ->count();

        $latestHealthScore = HealthScore::where('user_id', $userId)
            ->latest('date')
            ->first();

        $estimatedSpending = $totalDetections * 5000;

        return response()->json([
            'data' => [
                'total_detections' => $totalDetections,
                'weekly_detections' => $weeklyDetections,
                'monthly_detections' => $monthlyDetections,
                'health_score' => $latestHealthScore ? $latestHealthScore->score : null,
                'health_score_trend' => $latestHealthScore ? $latestHealthScore->trend : null,
                'estimated_spending' => $estimatedSpending,
            ],
        ]);
    }

    public function healthScore(Request $request): JsonResponse
    {
        $scores = HealthScore::where('user_id', $request->user()->id)
            ->orderBy('date', 'desc')
            ->paginate(30);

        return response()->json([
            'data' => $scores,
        ]);
    }

    public function weeklyStats(Request $request): JsonResponse
    {
        $detections = Detection::where('user_id', $request->user()->id)
            ->whereBetween('detected_at', [Carbon::now()->startOfWeek(), Carbon::now()->endOfWeek()])
            ->selectRaw('DATE(detected_at) as date, COUNT(*) as total, SUM(duration_seconds) as total_duration')
            ->groupBy('date')
            ->orderBy('date')
            ->get();

        return response()->json([
            'data' => $detections,
        ]);
    }

    public function monthlyStats(Request $request): JsonResponse
    {
        $detections = Detection::where('user_id', $request->user()->id)
            ->whereMonth('detected_at', Carbon::now()->month)
            ->whereYear('detected_at', Carbon::now()->year)
            ->selectRaw('DATE(detected_at) as date, COUNT(*) as total, SUM(duration_seconds) as total_duration')
            ->groupBy('date')
            ->orderBy('date')
            ->get();

        return response()->json([
            'data' => $detections,
        ]);
    }

    public function exportPDF(Request $request): JsonResponse
    {
        return response()->json([
            'message' => 'PDF export not implemented yet.',
        ], 501);
    }

    public function exportExcel(Request $request): JsonResponse
    {
        return response()->json([
            'message' => 'Excel export not implemented yet.',
        ], 501);
    }

    public function exportCSV(Request $request): JsonResponse
    {
        $detections = Detection::where('user_id', $request->user()->id)
            ->orderBy('detected_at', 'desc')
            ->get();

        $csv = "ID,Detected Object,Confidence,Duration (s),Detected At\n";
        foreach ($detections as $d) {
            $csv .= "{$d->id},{$d->detected_object},{$d->confidence},{$d->duration_seconds},{$d->detected_at}\n";
        }

        return response()->json([
            'data' => $csv,
            'filename' => 'detections-' . Carbon::now()->format('Y-m-d') . '.csv',
        ]);
    }
}
