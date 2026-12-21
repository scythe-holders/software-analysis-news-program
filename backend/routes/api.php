<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ProgramController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\ReportFileController;
use App\Http\Controllers\Admin\ReportReviewController;
use App\Http\Controllers\Admin\UserRoleController;
use App\Http\Controllers\PublicNewsController;
use Illuminate\Http\Request;

// Public APIs
Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);

Route::get('/programs', [ProgramController::class, 'index']);

Route::get('/public/news', [PublicNewsController::class, 'index']);

// Authenticated user APIs
Route::middleware('auth:sanctum')->group(function () {

   Route::get('/me', function (Request $request) {
        return response()->json($request->user());
    });


    Route::post('/logout', [AuthController::class, 'logout']);

    Route::post('/reports', [ReportController::class, 'store']);
    Route::get('/my-reports', [ReportController::class, 'myReports']);

    Route::put('/reports/{report}', [
        ReportController::class,
        'update'
    ]);

    Route::post('/reports/{report}/files', [
        ReportFileController::class,
        'store'
    ]);

});

// Admin APIs
Route::middleware(['auth:sanctum', 'can:admin'])
    ->prefix('admin')
    ->group(function () {

        Route::get('/users', function () {
    return \App\Models\User::select('id', 'name', 'email', 'role')->get();
});
    
        Route::get('/reports', [
            ReportReviewController::class,
            'index'
        ]);

        Route::patch('/reports/{report}/review', [
            ReportReviewController::class,
            'review'
        ]);

        Route::delete('/reports/{report}', [
            ReportReviewController::class,
            'destroy'
        ]);

        Route::patch('/users/{user}/role', [
            UserRoleController::class,
            'update'
        ]);

    });