<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\SiswaController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\KotaController;
use App\Http\Controllers\JurusanController;
use App\Models\Siswa;

/*
|--------------------------------------------------------------------------
| Default Route
|--------------------------------------------------------------------------
*/

Route::get('/', function () {
    return view('auth.login');
});

/*
|--------------------------------------------------------------------------
| Dashboard
|--------------------------------------------------------------------------
*/

Route::get('/dashboard', [DashboardController::class, 'index'])
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

/*
|--------------------------------------------------------------------------
| Auth Routes (Profile)
|--------------------------------------------------------------------------
*/

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';

/*
|--------------------------------------------------------------------------
| Siswa Routes
|--------------------------------------------------------------------------
*/

// Halaman utama (untuk link menu atau data siswa index)
Route::get('/crud', [SiswaController::class, 'index'])->name('crud');

// Resource routes, tanpa show dan index karena sudah disesuaikan
Route::resource('siswa', SiswaController::class)->except(['show', 'index']);

// Export routes
Route::get('/siswa/export/excel', [SiswaController::class, 'exportExcel'])->name('siswa.export.excel');
Route::get('/siswa/export/pdf', [SiswaController::class, 'exportPDF'])->name('siswa.export.pdf');

// API siswa
Route::get('/api/siswa', [\App\Http\Controllers\Api\SiswaController::class, 'index']);

// Tes akses semua siswa (tidak perlu kalau sudah pakai controller)
Route::get('/siswa', function () {
    return Siswa::all();
});

/*
|--------------------------------------------------------------------------
| Kota Routes
|--------------------------------------------------------------------------
*/

// Gunakan resource, tanpa create/edit/show karena pakai modal dan tidak butuh route terpisah
Route::resource('kota', KotaController::class)->except(['create', 'edit', 'show']);
Route::resource('kota', KotaController::class);

Route::resource('jurusan', JurusanController::class)->except(['create', 'edit', 'show']);
Route::resource('jurusan', JurusanController::class);


Route::post('/logout', function () {
    Auth::logout();
    return redirect('/login');
})->name('logout');

/*
|--------------------------------------------------------------------------
| Soft delete dan Delete permanen dan indexnya
|--------------------------------------------------------------------------
*/
Route::get('/trash', [SiswaController::class, 'trash'])->name('siswa.trash');
Route::put('/restore/{id}', [SiswaController::class, 'restore'])->name('siswa.restore');
Route::delete('/force-delete/{id}', [SiswaController::class, 'forceDelete'])->name('siswa.forceDelete');