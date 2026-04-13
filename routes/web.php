<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\AdminController; // 
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

// Rute untuk Profile (Bawaan Breeze)
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// Rute untuk Admin SMARTTOBA [cite: 156]
Route::middleware('auth')->group(function () {
    // Tampilkan halaman utama admin [cite: 157]
    Route::get('/admin', [AdminController::class, 'index'])->name('admin');

    // Simpan data room baru [cite: 158]
    Route::post('/admin/store', [AdminController::class, 'store'])->name('admin.store');

    // Update data room yang sudah ada 
    Route::put('/admin/{room}', [AdminController::class, 'update'])->name('admin.update');

    // Hapus data room [cite: 159, 160]
    Route::delete('/admin/{room}', [AdminController::class, 'destroy'])->name('admin.destroy');
});

require __DIR__ . '/auth.php';
