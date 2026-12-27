<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\CalendarController;
use App\Http\Controllers\Api\CaseController;
use App\Http\Controllers\Api\ClientController;
use App\Http\Controllers\Api\DashboardController;
use App\Http\Controllers\Api\DiaryController;
use App\Http\Controllers\Api\DocumentController;
use App\Http\Controllers\Api\FeeController;
use App\Http\Controllers\Api\HearingController;
use App\Http\Controllers\Api\ReminderController;
use App\Http\Controllers\Api\SearchController;
use Illuminate\Support\Facades\Route;

Route::get('/health', [AuthController::class, 'health']);
Route::post('/login', [AuthController::class, 'login']);

Route::middleware('auth:sanctum')->group(function () {
    Route::get('/me', [AuthController::class, 'me']);
    Route::post('/logout', [AuthController::class, 'logout']);

    Route::get('/dashboard', DashboardController::class);
    Route::get('/calendar', CalendarController::class);
    Route::get('/search', SearchController::class);

    Route::apiResource('clients', ClientController::class);
    Route::apiResource('cases', CaseController::class);
    Route::get('/cases/{case}/hearings', [CaseController::class, 'hearings']);

    Route::post('/hearings', [HearingController::class, 'store']);
    Route::put('/hearings/{hearing}', [HearingController::class, 'update']);
    Route::delete('/hearings/{hearing}', [HearingController::class, 'destroy']);

    Route::get('/diary', [DiaryController::class, 'index']);
    Route::post('/diary', [DiaryController::class, 'store']);
    Route::put('/diary/{diary}', [DiaryController::class, 'update']);
    Route::delete('/diary/{diary}', [DiaryController::class, 'destroy']);

    Route::get('/fees', [FeeController::class, 'index']);
    Route::post('/fees', [FeeController::class, 'store']);
    Route::put('/fees/{fee}', [FeeController::class, 'update']);
    Route::delete('/fees/{fee}', [FeeController::class, 'destroy']);

    Route::get('/documents', [DocumentController::class, 'index']);
    Route::post('/documents', [DocumentController::class, 'store']);
    Route::get('/documents/{document}/download', [DocumentController::class, 'download']);
    Route::delete('/documents/{document}', [DocumentController::class, 'destroy']);

    Route::get('/reminders', [ReminderController::class, 'index']);
    Route::post('/reminders', [ReminderController::class, 'store']);
    Route::put('/reminders/{reminder}', [ReminderController::class, 'update']);
    Route::delete('/reminders/{reminder}', [ReminderController::class, 'destroy']);
});
