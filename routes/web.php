<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use App\Http\Controllers\SiswaController;
use App\Http\Controllers\GuruController;
use App\Http\Controllers\MataPelajaranController;
use App\Http\Controllers\RuanganController;
use App\Http\Controllers\GenerateJadwalController;
use App\Http\Controllers\JadwalUjianController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\JurusanController;
use App\Http\Controllers\KelasController;   

// Route login (publik)
Route::get('/login', function () {
    return view('auth.login');
})->name('login')->middleware('guest');

Route::post('/login', function (Request $request) {
    $request->validate(['email' => 'required|email', 'password' => 'required']);
    if (Auth::attempt($request->only('email', 'password'))) {
        $request->session()->regenerate();
        return redirect()->intended('/dashboard');
    }
    return back()->withErrors(['email' => 'Email atau password salah.']);
})->middleware('guest');

// Logout
Route::post('/logout', function () {
    Auth::logout();
    return redirect('/');
})->name('logout')->middleware('auth');

// Semua route aplikasi (dilindungi)
Route::middleware('auth')->group(function () {
    Route::get('/', fn() => redirect()->route('dashboard'));
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::resource('jurusan', JurusanController::class);
    Route::resource('kelas', KelasController::class)->parameters(['kelas' => 'kelas']);
    Route::resource('guru', GuruController::class);
    Route::resource('mata-pelajaran', MataPelajaranController::class);
    Route::resource('ruangan', RuanganController::class);
    Route::get('/jadwal-ujian/cetak', [JadwalUjianController::class, 'cetak'])->name('jadwal-ujian.cetak');
    Route::delete('/jadwal-ujian/bulk-delete', [JadwalUjianController::class, 'bulkDestroy'])->name('jadwal-ujian.bulk-delete');
    Route::resource('jadwal-ujian', JadwalUjianController::class);
    

    Route::get('/generate-jadwal', [GenerateJadwalController::class, 'index'])->name('generate-jadwal.index');
    Route::post('/generate-jadwal', [GenerateJadwalController::class, 'generate'])->name('generate-jadwal.generate');
    Route::post('/generate-jadwal/preview', [GenerateJadwalController::class, 'preview'])->name('generate-jadwal.preview');
});