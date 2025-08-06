<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\WaspangController;
use App\Http\Controllers\ProjectController;
use App\Http\Controllers\MaterialController;
use App\Http\Controllers\MaterialRequestController;
use App\Http\Controllers\RekapController;
use App\Http\Controllers\RequestController;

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

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

    Route::get('/home', function () {
        $role = auth()->user()->role;

        if ($role === 'admin') {
            return redirect()->route('admin.dashboard');
        } elseif ($role === 'waspang') {
            return redirect()->route('waspang.dashboard');
        }

        abort(403); // jika rolenya tidak dikenali
    })->middleware('auth')->name('home');

Route::middleware(['auth'])->group(function () {
    // Route untuk Admin
    Route::get('/admin/dashboard', [AdminController::class, 'index'])->name('admin.dashboard');

    // Route untuk Waspang
    Route::get('/waspang/dashboard', [WaspangController::class, 'index'])->name('waspang.dashboard');

    // Route resource untuk Daftar Proyek
    Route::resource('projects', ProjectController::class)->names('projects');

    // Route resource untuk Daftar Material
    Route::resource('materials', MaterialController::class);

    // Permintaan Material
    Route::resource('requests', MaterialRequestController::class)->names('requests')->parameters(['requests' => 'materialRequest']);

    // Route untuk rekap
    Route::get('/rekap', [RekapController::class, 'index'])->name('rekap.index')->middleware('auth');
    Route::get('/rekap/export/pdf', [RekapController::class, 'exportPdf'])->name('rekap.export.pdf');

});

require __DIR__.'/auth.php';
