<?php
require __DIR__.'/auth.php';

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\PengaduanController;

/*
|--------------------------------------------------------------------------
| HALAMAN UTAMA
|--------------------------------------------------------------------------
*/

Route::get('/', function () {
    return view('welcome');
});

/*
|--------------------------------------------------------------------------
| LOGIN & register
|--------------------------------------------------------------------------
*/





/*
|--------------------------------------------------------------------------
| USER (PENGADUAN)
|--------------------------------------------------------------------------
*/

Route::get('/dashboard-user', [PengaduanController::class, 'dashboardUser']);
Route::get('/pengaduan', [PengaduanController::class, 'create'])->name('pengaduan');
Route::post('/pengaduan', [PengaduanController::class, 'store'])->name('pengaduan.store');
Route::get('/cek-pengaduan', [PengaduanController::class, 'cekPengaduan'])->name('cek.pengaduan');

/*
|--------------------------------------------------------------------------
| ADMIN
|--------------------------------------------------------------------------
*/

Route::prefix('admin')->group(function () {

    // DASHBOARD
    Route::get('/dashboard', [PengaduanController::class, 'dashboard'])->name('admin.dashboard');

    // DATA PENGADUAN
    Route::get('/data', [PengaduanController::class, 'data'])->name('admin.data');

    // LAPORAN
    Route::get('/laporan', [PengaduanController::class, 'laporan'])->name('admin.laporan');

    // ARSIP
    Route::get('/arsip', [PengaduanController::class, 'arsip'])->name('admin.arsip');

    // PENGATURAN
    Route::get('/pengaturan', [PengaduanController::class, 'pengaturan'])
        ->name('admin.pengaturan');

    Route::post('/pengaturan', [PengaduanController::class, 'update'])
        ->name('admin.pengaturan.update');

    // BALAS
    Route::get('/balas/{id}', [PengaduanController::class, 'formBalas'])
        ->name('admin.balas.form');

    Route::post('/balas/{id}', [PengaduanController::class, 'kirimBalasan'])
        ->name('admin.balas.kirim');

    // HAPUS
    Route::delete('/hapus/{id}', [PengaduanController::class, 'hapus'])
        ->name('admin.hapus');

    // UBAH STATUS
    Route::get('/status/{id}/{status}', [PengaduanController::class, 'ubahStatus'])
        ->name('admin.status');

});

/*
|--------------------------------------------------------------------------
| LOGOUT
|--------------------------------------------------------------------------
*/

use Illuminate\Http\Request;


Route::post('/logout', function (Request $request) {
    Auth::logout();

    $request->session()->invalidate();
    $request->session()->regenerateToken();

    return redirect('/login');
})->name('logout');