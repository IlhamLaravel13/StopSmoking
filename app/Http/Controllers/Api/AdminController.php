<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Detection;
use App\Models\User;
use App\Models\WarningLog;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    public function dashboard(): JsonResponse
    {
        $totalUsers = User::count();
        $totalDetections = Detection::count();
        $totalWarnings = WarningLog::count();

        $monthlyDetections = Detection::whereYear('detected_at', Carbon::now()->year)
            ->selectRaw('MONTH(detected_at) as month, COUNT(*) as count')
            ->groupBy('month')
            ->orderBy('month')
            ->get();

        $recentUsers = User::latest()->take(10)->get();

        $recentDetections = Detection::with('user')
            ->latest('detected_at')
            ->take(10)
            ->get();

        return response()->json([
            'data' => [
                'total_users' => $totalUsers,
                'total_detections' => $totalDetections,
                'total_warnings' => $totalWarnings,
                'monthly_chart_data' => $monthlyDetections,
                'recent_users' => $recentUsers,
                'recent_detections' => $recentDetections,
            ],
        ]);
    }

    public function users(Request $request): JsonResponse
    {
        $users = User::with('profile')
            ->orderBy('created_at', 'desc')
            ->paginate(20);

        return response()->json([
            'data' => $users,
        ]);
    }

    public function userDetail($id): JsonResponse
    {
        $user = User::with(['profile', 'detections'])->findOrFail($id);

        $stats = [
            'total_detections' => $user->detections()->count(),
            'total_warnings' => WarningLog::where('user_id', $id)->count(),
            'detections_this_week' => $user->detections()
                ->whereBetween('detected_at', [Carbon::now()->startOfWeek(), Carbon::now()->endOfWeek()])
                ->count(),
            'detections_this_month' => $user->detections()
                ->whereMonth('detected_at', Carbon::now()->month)
                ->whereYear('detected_at', Carbon::now()->year)
                ->count(),
        ];

        return response()->json([
            'data' => [
                'user' => $user,
                'stats' => $stats,
            ],
        ]);
    }

    public function toggleUserStatus($id): JsonResponse
    {
        $user = User::findOrFail($id);
        $user->update(['is_active' => !$user->is_active]);

        return response()->json([
            'message' => 'User status updated successfully.',
            'data' => [
                'user_id' => $user->id,
                'is_active' => $user->is_active,
            ],
        ]);
    }

    public function statistics(): JsonResponse
    {
        $totalUsers = User::count();
        $totalDetections = Detection::count();
        $totalWarnings = WarningLog::count();

        $usersByMonth = User::selectRaw('MONTH(created_at) as month, YEAR(created_at) as year, COUNT(*) as count')
            ->groupBy('year', 'month')
            ->orderBy('year')
            ->orderBy('month')
            ->get();

        $detectionsByDay = Detection::whereBetween('detected_at', [Carbon::now()->startOfMonth(), Carbon::now()->endOfMonth()])
            ->selectRaw('DATE(detected_at) as date, COUNT(*) as count')
            ->groupBy('date')
            ->orderBy('date')
            ->get();

        return response()->json([
            'data' => [
                'total_users' => $totalUsers,
                'total_detections' => $totalDetections,
                'total_warnings' => $totalWarnings,
                'users_by_month' => $usersByMonth,
                'detections_by_day' => $detectionsByDay,
            ],
        ]);
    }

    public function heatmapData(): JsonResponse
    {
        $detections = Detection::whereYear('detected_at', Carbon::now()->year)
            ->selectRaw('DATE(detected_at) as date, COUNT(*) as count')
            ->groupBy('date')
            ->orderBy('date')
            ->get();

        return response()->json([
            'data' => $detections,
        ]);
    }
}
