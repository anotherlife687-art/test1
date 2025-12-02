<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\AdminUserController;
use App\Http\Controllers\GuruController;
use App\Http\Controllers\SiswaController;
use App\Http\Controllers\AdminSiswaController;
use App\Http\Controllers\SiswaMapelController;
use App\Http\Controllers\GuruMapelController;
use App\Http\Controllers\SiswaNilaiController;
use App\Http\Controllers\GuruNilaiController;
use App\Http\Controllers\AdminGuruController;
use App\Http\Controllers\AdminMapelController;
use App\Http\Controllers\SiswaProfileController;
use App\Http\Controllers\GuruProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Middleware\CheckRole;
use App\Http\Middleware\CheckProfileCompletion;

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
    Route::post('/profile/upload-foto', [ProfileController::class, 'uploadFoto'])->name('profile.uploadFoto');
});


Route::prefix('admin')->name('admin.')->middleware(['auth', CheckRole::class.':admin'])->group(function () {
    Route::get('/dashboard', [AdminUserController::class, 'dashboard'])->name('dashboard');
    Route::get('/users', [AdminUserController::class, 'index']);
    Route::post('/users/{id}/change-role', [AdminUserController::class, 'changeRole']);
    Route::get('/guru-approval', [AdminUserController::class, 'guruApproval']);
    Route::post('/approve-guru/{id}', [AdminUserController::class, 'approveGuru'])->name('approveGuru');
    Route::post('/reject-guru/{id}', [AdminUserController::class, 'rejectGuru'])->name('reject-guru');
    Route::post('/change-role/{id}', [AdminUserController::class, 'changeRole'])->name('changeRole');

    // Resource route untuk siswa, guru, mapel
    Route::resource('siswa', AdminSiswaController::class);
    Route::resource('guru', AdminGuruController::class);
    Route::resource('mapel', AdminMapelController::class);
});

// Guru routes
Route::middleware(['auth'])->group(function () {
    Route::get('/guru/complete-profile', [GuruController::class, 'create'])->name('guru.complete-profile');
    Route::post('/guru/complete-profile', [GuruController::class, 'store'])->name('guru.store-profile');
    Route::get('/guru/profile', [GuruProfileController::class, 'create'])
        ->name('guru.profile'); // <- ini harus ada
    Route::post('/guru/profile', [GuruProfileController::class, 'store'])
        ->name('guru.profile.store');
});

// Guru routes (hanya untuk guru yang sudah disetujui)
Route::middleware(['auth',  CheckRole::class.':guru', CheckProfileCompletion::class])->group(function () {
    Route::get('/guru/dashboard', [GuruController::class, 'index'])
        ->name('guru.dashboard');
    Route::get('/guru/mapel', [GuruMapelController::class, 'index'])->name('guru.mapel');
   Route::get('/guru/nilai', [GuruNilaiController::class, 'index'])
    ->name('guru.nilai')
    ->name('guru.nilai.index');

});

// Siswa routes
Route::middleware(['auth', CheckRole::class.':siswa'])->group(function () {
    Route::get('/siswa/dashboard', [SiswaController::class, 'index'])->name('siswa.dashboard');
    Route::get('/siswa/mapel', [SiswaMapelController::class, 'index'])->name('siswa.mapel');
    Route::get('/siswa/nilai', [SiswaNilaiController::class, 'index'])->name('siswa.nilai');
    Route::get('/siswa/complete-profile', [SiswaProfileController::class, 'create'])
        ->name('siswa.complete-profile');
    Route::post('/siswa/complete-profile', [SiswaProfileController::class, 'store'])
        ->name('siswa.store-profile');
});

//Guru-nilai
Route::prefix('guru')->middleware(['auth', CheckRole::class.':guru'])->group(function () {
    Route::get('/nilai', [GuruNilaiController::class, 'index'])->name('guru.nilai.index');
    Route::post('/nilai', [GuruNilaiController::class, 'store'])->name('guru.nilai.store');
    Route::get('/nilai/{id}/edit', [GuruNilaiController::class, 'edit'])->name('guru.nilai.edit');
    Route::put('/nilai/{id}', [GuruNilaiController::class, 'update'])->name('guru.nilai.update');
    Route::delete('/nilai/{id}', [GuruNilaiController::class, 'destroy'])->name('guru.nilai.destroy');
    Route::get('/nilai/input', [GuruNilaiController::class, 'input'])->name('guru.nilai.input');
    Route::post('/nilai/store', [GuruNilaiController::class, 'storeInput'])->name('guru.nilai.storeInput');
});


Route::prefix('guru')->middleware(['auth', CheckRole::class.':guru'])->group(function () {
    Route::resource('mapel', GuruMapelController::class)->names([
        'index' => 'guru.mapel.index',
        'create' => 'guru.mapel.create',
        'store' => 'guru.mapel.store',
        'edit' => 'guru.mapel.edit',
        'update' => 'guru.mapel.update',
        'destroy' => 'guru.mapel.destroy']);

    Route::get('/guru/mapel', [GuruMapelController::class, 'index'])->name('guru.mapel.index');
    Route::get('/guru/mapel/create', [GuruMapelController::class, 'create'])->name('guru.mapel.create');
    Route::post('/guru/mapel', [GuruMapelController::class, 'store'])->name('guru.mapel.store');
});








require __DIR__.'/auth.php';
