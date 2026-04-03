<?php

use App\Http\Controllers\CatatanController;
use App\Http\Controllers\MataKuliahController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\SemesterController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\TugasController;
use App\Http\Controllers\MateriController;
use App\Http\Controllers\ProjectController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    //Semester 
    Route::resource('semester', SemesterController::class);
    Route::post('/semester/{id}/active', [SemesterController::class, 'setActive'])
        ->name('semester.active');
    Route::put('/semester/{id}', [SemesterController::class, 'update']);
    Route::delete('/semester/{id}',[SemesterController::class, 'destroy']);

    //MataKuliah 
    Route::resource('matakuliah', MataKuliahController::class);

    //Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    //Tugas
    Route::resource('tugas', TugasController::class);

    //Materi
    Route::resource('materi', MateriController::class);

    //Project
    Route::resource('project', ProjectController::class);

    //Catatan
    Route::post('/catatan', [CatatanController::class, 'store'])
        ->name('catatan.store');

    //All task
    Route::get('/all-task', [TugasController::class, 'allTasks'])
        ->name('tugas.all');
    });


require __DIR__.'/auth.php';
