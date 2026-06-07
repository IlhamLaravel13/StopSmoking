<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\ProfileController;
use App\Http\Controllers\Api\DetectionController;
use App\Http\Controllers\Api\StatisticsController;
use App\Http\Controllers\Api\ArticleController;
use App\Http\Controllers\Api\NotificationController;
use App\Http\Controllers\Api\ImageController;
use App\Http\Controllers\Api\AdminController;

Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);

Route::get('/articles', [ArticleController::class, 'index']);
Route::get('/articles/{slug}', [ArticleController::class, 'show']);
Route::get('/images', [ImageController::class, 'index']);
Route::get('/images/{id}', [ImageController::class, 'show']);

Route::middleware('auth:sanctum')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::get('/user', [AuthController::class, 'user']);

    Route::get('/profile', [ProfileController::class, 'show']);
    Route::put('/profile', [ProfileController::class, 'update']);
    Route::post('/profile/avatar', [ProfileController::class, 'uploadAvatar']);

    Route::get('/detections', [DetectionController::class, 'index']);
    Route::post('/detections', [DetectionController::class, 'store']);
    Route::get('/detections/{id}', [DetectionController::class, 'show']);
    Route::get('/stats/today', [DetectionController::class, 'getToday']);
    Route::get('/stats/weekly', [DetectionController::class, 'getWeekly']);
    Route::get('/stats/monthly', [DetectionController::class, 'getMonthly']);

    Route::get('/statistics/dashboard', [StatisticsController::class, 'dashboard']);
    Route::get('/statistics/health-score', [StatisticsController::class, 'healthScore']);
    Route::get('/statistics/weekly', [StatisticsController::class, 'weeklyStats']);
    Route::get('/statistics/monthly', [StatisticsController::class, 'monthlyStats']);
    Route::get('/statistics/export/pdf', [StatisticsController::class, 'exportPDF']);
    Route::get('/statistics/export/excel', [StatisticsController::class, 'exportExcel']);
    Route::get('/statistics/export/csv', [StatisticsController::class, 'exportCSV']);

    Route::get('/notifications', [NotificationController::class, 'index']);
    Route::put('/notifications/{id}/read', [NotificationController::class, 'markAsRead']);
    Route::put('/notifications/read-all', [NotificationController::class, 'markAllAsRead']);
    Route::delete('/notifications/{id}', [NotificationController::class, 'destroy']);

    Route::post('/articles', [ArticleController::class, 'store']);
    Route::put('/articles/{id}', [ArticleController::class, 'update']);
    Route::delete('/articles/{id}', [ArticleController::class, 'destroy']);

    Route::post('/images', [ImageController::class, 'store']);
    Route::put('/images/{id}', [ImageController::class, 'update']);
    Route::delete('/images/{id}', [ImageController::class, 'destroy']);

    Route::middleware('role:admin')->prefix('admin')->group(function () {
        Route::get('/dashboard', [AdminController::class, 'dashboard']);
        Route::get('/users', [AdminController::class, 'users']);
        Route::get('/users/{id}', [AdminController::class, 'userDetail']);
        Route::put('/users/{id}/toggle-status', [AdminController::class, 'toggleUserStatus']);
        Route::get('/statistics', [AdminController::class, 'statistics']);
        Route::get('/heatmap', [AdminController::class, 'heatmapData']);
    });
});
