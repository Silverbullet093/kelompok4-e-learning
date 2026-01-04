<?php

use App\Http\Controllers\Auth\ForgotPasswordController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Mahasiswa\DashboardController;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\Dosen\SertifikatController;
use App\Http\Controllers\Mahasiswa\SertifikatController as MhsSertifikatController;



// ==========================================================
// IMPORT CONTROLLER
// ==========================================================

// 1. Controller Mahasiswa
use App\Http\Controllers\Mahasiswa\JadwalController;
use App\Http\Controllers\Mahasiswa\KelasController;

// 2. Controller Dosen
use App\Http\Controllers\Dosen\MateriController;
use App\Http\Controllers\Dosen\KuisController;
use App\Http\Controllers\Dosen\JadwalController as DosenJadwalController;


// ==========================================================
// ROUTE AUTHENTICATION
// ==========================================================
Auth::routes(['register' => false, 'reset' => false, 'verify' => false, 'confirm' => false, 'forgot' => false]);

Route::get('/', fn () => redirect(route('login')));

Route::get('forgot-password', [ForgotPasswordController::class, 'showPageForgotPassword'])->name('forgot.password');
Route::post('forgot-password', [ForgotPasswordController::class, 'sendEmail']);
Route::get('riset-password', [ForgotPasswordController::class, 'showPageRisetPassword'])->name('riset.password');
Route::patch('riset-password', [ForgotPasswordController::class, 'updatePassword']);


// ==========================================================
// 1. GRUP ROUTE MAHASISWA (Disini tempat Mahasiswa Mengerjakan Tugas)
// ==========================================================
Route::middleware('auth:mahasiswa', 'disable.back')->group(function () {
    Route::prefix('user')->get('dashboard', [DashboardController::class, 'dashboard'])->name('dashboard.mahasiswa');
    Route::prefix('user')->post('dashboard/update-profile', [DashboardController::class, 'updateProfile'])->name('dashboard.mahasiswa_updateProfile');

    Route::get('jadwal-kuliah', [JadwalController::class, 'jadwalKuliah'])->name('jadwalKuliah');

    Route::get('masuk/kelas/{jadwal}', [KelasController::class, 'masuk'])->name('mahasiswa.masukKelas');
    Route::post('kelas/absen', [KelasController::class, 'absen'])->name('absen');
    Route::get('materi/{jadwal}', [KelasController::class, 'materi'])->name('materi.mhs');
    Route::get('assignment/{jadwal}', [KelasController::class, 'tugas'])->name('tugas.mhs');
    Route::get('send-assignment/{jadwal}/{tugas}', [KelasController::class, 'sendTugas'])->name('sendTugas');
    Route::post('send-assignment/{jadwal}/{tugas}', [KelasController::class, 'store']);

    // --- PERBAIKAN DISINI (Sudah dipindah ke Grup Mahasiswa) ---
    // Menggunakan 'mulai-ujian' agar tidak bentrok
    Route::get('mulai-ujian/{id}', [KelasController::class, 'kerjakanKuis'])->name('mahasiswa.kuis.kerjakan');
    Route::post('mulai-ujian/submit/{id}', [KelasController::class, 'submitKuis'])->name('mahasiswa.kuis.submit');

    Route::get('sertifikat-saya', [MhsSertifikatController::class, 'index'])->name('mahasiswa.sertifikat.index');
Route::get('sertifikat-saya/{id}/download', [MhsSertifikatController::class, 'download'])->name('mahasiswa.sertifikat.download');
});


// ==========================================================
// 2. GRUP ROUTE DOSEN (Hanya untuk Dosen Edit/Buat Soal)
// ==========================================================
Route::middleware(['auth:dosen', 'disable.back'])->group(function () {

    // --- A. JADWAL MENGAJAR ---
    Route::get('jadwal-mengajar', [DosenJadwalController::class, 'jadwalMengajar'])
         ->name('jadwals.mengajar');

    // --- B. MATERI & KELAS ---
    Route::get('mengajar/{jadwal}', [MateriController::class, 'create'])
         ->name('dosen.mengajar');

    Route::resource('materis', MateriController::class);

    // --- C. KUIS (CREATE / EDIT / DELETE) ---
    Route::get('kuis/create/{jadwal}', [KuisController::class, 'create'])->name('kuis.create');
    Route::post('kuis', [KuisController::class, 'store'])->name('kuis.store');

    Route::get('kuis/{id}/edit', [KuisController::class, 'edit'])->name('kuis.edit');
    Route::put('kuis/{id}', [KuisController::class, 'update'])->name('kuis.update');
    Route::delete('kuis/{id}', [KuisController::class, 'destroy'])->name('kuis.destroy');

    Route::resource('sertifikat', SertifikatController::class);

    Route::get('sertifikat/{id}/download', [SertifikatController::class, 'download'])->name('sertifikat.download');


    });
// (Route mahasiswa.kuis.kerjakan SUDAH DIHAPUS DARI SINI karena salah tempat)
