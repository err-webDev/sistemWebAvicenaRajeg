<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;

// Route login (publik)
Route::get('/login', function () {
    return view('auth.login');
})->name('login')->middleware('guest');

Route::post('/login', function (\Illuminate\Http\Request $request) {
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
    Route::get('/dashboard', [\App\Http\Controllers\DashboardController::class, 'index'])->name('dashboard');

    Route::resource('jurusan', \App\Http\Controllers\JurusanController::class);
    Route::resource('kelas', \App\Http\Controllers\KelasController::class)->parameters(['kelas' => 'kelas']);
    Route::resource('siswa', \App\Http\Controllers\SiswaController::class);
    Route::resource('guru', \App\Http\Controllers\GuruController::class);
    Route::resource('mata-pelajaran', \App\Http\Controllers\MataPelajaranController::class);
    Route::resource('ruangan', \App\Http\Controllers\RuanganController::class);
    Route::resource('jadwal-ujian', \App\Http\Controllers\JadwalUjianController::class);

    Route::get('/generate-jadwal', [\App\Http\Controllers\GenerateJadwalController::class, 'index'])->name('generate-jadwal.index');
    Route::post('/generate-jadwal', [\App\Http\Controllers\GenerateJadwalController::class, 'generate'])->name('generate-jadwal.generate');
    Route::post('/generate-jadwal/preview', [\App\Http\Controllers\GenerateJadwalController::class, 'preview'])->name('generate-jadwal.preview');
});