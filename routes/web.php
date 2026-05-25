<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\PengajuanController;
use App\Http\Controllers\AdminController;
use App\Models\Pengajuan;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;

Route::get('/', function () {
    return redirect('/login');
});

// Halaman Dashboard Utama (Bisa mendeteksi Admin / Customer)
Route::get('/dashboard', function () {
    // Jika yang login adalah Admin, lempar ke halaman admin
    if (Auth::user()->role === 'admin') {
        return redirect()->route('admin.dashboard');
    }
    
    // Jika Customer, tampilkan form seperti biasa
    $riwayat = Pengajuan::where('user_id', Auth::id())->latest()->get();
    return view('dashboard', compact('riwayat'));
})->middleware(['auth', 'verified'])->name('dashboard');

// Jalur Customer
Route::post('/pengajuan', [PengajuanController::class, 'store'])->middleware('auth')->name('pengajuan.store');

// Jalur Khusus Admin
Route::middleware('auth')->group(function () {
    Route::get('/admin/dashboard', [AdminController::class, 'index'])->name('admin.dashboard');
    Route::post('/admin/pengajuan/{id}', [AdminController::class, 'updateStatus'])->name('admin.pengajuan.update');
});

// Route bawaan profil
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';