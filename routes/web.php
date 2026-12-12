<?php

use App\Http\Controllers\Admin\TrainScheduleController;
use App\Http\Controllers\Auth\SessionController;
use App\Http\Controllers\PublicScheduleController;
use App\Http\Controllers\ReportController;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Storage;

Route::get('/', [PublicScheduleController::class, 'index'])->name('home');
Route::get('/jadwal/{trainSchedule}', [PublicScheduleController::class, 'show'])->whereNumber('trainSchedule')->name('schedules.show');
Route::get('/storage/uploads/schedules/{filename}', function (string $filename) {
    $safeName = basename($filename);
    if ($safeName !== $filename || ! preg_match('/^[A-Za-z0-9._-]+$/', $safeName)) {
        abort(404);
    }

    $path = 'uploads/schedules/'.$safeName;
    if (! Storage::disk('public')->exists($path)) {
        abort(404);
    }

    return Storage::disk('public')->response($path);
})->name('schedules.image');

Route::middleware('guest')->group(function (): void {
    Route::get('/login', [SessionController::class, 'create'])->name('login');
    Route::post('/login', [SessionController::class, 'store'])->middleware('throttle:6,1')->name('login.store');
});

Route::post('/logout', [SessionController::class, 'destroy'])->middleware('auth')->name('logout');

Route::middleware('auth')->prefix('admin')->name('admin.')->group(function (): void {
    Route::get('/', [TrainScheduleController::class, 'index'])->name('dashboard');
    Route::get('/jadwal/create', [TrainScheduleController::class, 'create'])->name('schedules.create');
    Route::post('/jadwal', [TrainScheduleController::class, 'store'])->name('schedules.store');
    Route::get('/jadwal/{trainSchedule}/edit', [TrainScheduleController::class, 'edit'])->whereNumber('trainSchedule')->name('schedules.edit');
    Route::put('/jadwal/{trainSchedule}', [TrainScheduleController::class, 'update'])->whereNumber('trainSchedule')->name('schedules.update');
    Route::delete('/jadwal/{trainSchedule}', [TrainScheduleController::class, 'destroy'])->whereNumber('trainSchedule')->name('schedules.destroy');
    Route::get('/laporan/pdf', [ReportController::class, 'pdf'])->name('reports.pdf');
});
