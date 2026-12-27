<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\Teams\TeamInvitationController;
use App\Http\Controllers\Web\CalendarController;
use App\Http\Controllers\Web\CaseController;
use App\Http\Controllers\Web\ClientController;
use App\Http\Controllers\Web\DiaryController;
use App\Http\Controllers\Web\DocumentController;
use App\Http\Controllers\Web\FeeController;
use App\Http\Controllers\Web\HearingController;
use App\Http\Controllers\Web\ReminderController;
use App\Http\Controllers\Web\SearchController;
use App\Http\Middleware\EnsureTeamMembership;
use Illuminate\Support\Facades\Route;

Route::inertia('/', 'Welcome')->name('home');

Route::prefix('{current_team}')
    ->middleware(['auth', 'verified', EnsureTeamMembership::class])
    ->group(function () {
        Route::get('dashboard', DashboardController::class)->name('dashboard');
        Route::get('calendar', CalendarController::class)->name('calendar');
        Route::get('search', SearchController::class)->name('search');

        Route::get('clients', [ClientController::class, 'index'])->name('clients.index');
        Route::post('clients', [ClientController::class, 'store'])->name('clients.store');
        Route::put('clients/{client}', [ClientController::class, 'update'])->name('clients.update');
        Route::delete('clients/{client}', [ClientController::class, 'destroy'])->name('clients.destroy');

        Route::get('cases', [CaseController::class, 'index'])->name('cases.index');
        Route::post('cases', [CaseController::class, 'store'])->name('cases.store');
        Route::get('cases/{case}', [CaseController::class, 'show'])->name('cases.show');
        Route::put('cases/{case}', [CaseController::class, 'update'])->name('cases.update');
        Route::delete('cases/{case}', [CaseController::class, 'destroy'])->name('cases.destroy');

        Route::get('hearings', [HearingController::class, 'index'])->name('hearings.index');
        Route::post('hearings', [HearingController::class, 'store'])->name('hearings.store');
        Route::put('hearings/{hearing}', [HearingController::class, 'update'])->name('hearings.update');
        Route::delete('hearings/{hearing}', [HearingController::class, 'destroy'])->name('hearings.destroy');

        Route::get('diary', [DiaryController::class, 'index'])->name('diary.index');
        Route::post('diary', [DiaryController::class, 'store'])->name('diary.store');
        Route::put('diary/{diary}', [DiaryController::class, 'update'])->name('diary.update');
        Route::delete('diary/{diary}', [DiaryController::class, 'destroy'])->name('diary.destroy');

        Route::get('fees', [FeeController::class, 'index'])->name('fees.index');
        Route::post('fees', [FeeController::class, 'store'])->name('fees.store');
        Route::put('fees/{fee}', [FeeController::class, 'update'])->name('fees.update');
        Route::delete('fees/{fee}', [FeeController::class, 'destroy'])->name('fees.destroy');

        Route::get('documents', [DocumentController::class, 'index'])->name('documents.index');
        Route::post('documents', [DocumentController::class, 'store'])->name('documents.store');
        Route::get('documents/{document}/download', [DocumentController::class, 'download'])->name('documents.download');
        Route::delete('documents/{document}', [DocumentController::class, 'destroy'])->name('documents.destroy');

        Route::get('reminders', [ReminderController::class, 'index'])->name('reminders.index');
        Route::post('reminders', [ReminderController::class, 'store'])->name('reminders.store');
        Route::put('reminders/{reminder}', [ReminderController::class, 'update'])->name('reminders.update');
        Route::delete('reminders/{reminder}', [ReminderController::class, 'destroy'])->name('reminders.destroy');
    });

Route::middleware(['auth'])->group(function () {
    Route::post('invitations/{invitation}/accept', [TeamInvitationController::class, 'accept'])->name('invitations.accept');
    Route::delete('invitations/{invitation}', [TeamInvitationController::class, 'decline'])->name('invitations.decline');
});

require __DIR__.'/settings.php';
