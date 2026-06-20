<?php

use App\Http\Controllers\AuthController;
use Illuminate\Support\Facades\Route;

// ─── Guest Routes (hanya bisa diakses jika belum login) ───────────────────────
Route::middleware('guest')->group(function () {
    Route::get('/', fn() => redirect()->route('login'));
    Route::get('/login', fn() => view('auth.login'))->name('login');
    Route::post('/login', [AuthController::class , 'login'])->name('login.post');
});

// ─── Auth Routes (harus login) ────────────────────────────────────────────────
Route::middleware('auth')->group(function () {

    Route::get('dashboard', function () {
            $stats = [
                'total' => \App\Models\Pendaftar::count(),
                'menunggu_verifikasi' => \App\Models\Pendaftar::where('status', 'menunggu_verifikasi')->count(),
                'menunggu_pembayaran' => \App\Models\Pendaftar::where('status', 'menunggu_pembayaran')->count(),
                'proses_cetak' => \App\Models\Pendaftar::where('status', 'proses_cetak')->count(),
                'siap_diambil' => \App\Models\Pendaftar::where('status', 'siap_diambil')->count(),
            ];
            $pendaftarTerbaru = \App\Models\Pendaftar::with('jenisUsaha')
                ->latest()
                ->take(5)
                ->get();
            return view('home.dashboard', compact('stats', 'pendaftarTerbaru'));
        }
        )->name('dashboard');

        // Master Pendaftar
        Route::controller(\App\Http\Controllers\PendaftarController::class)
            ->prefix('master/pendaftar')
            ->name('master.pendaftar.')
            ->group(function () {
            Route::get('/', 'index')->name('index');
            Route::post('/', 'store')->name('store');
            Route::put('/{pendaftar}', 'update')->name('update');
            Route::delete('/{pendaftar}', 'destroy')->name('destroy');
            Route::post('/{pendaftar}/status', 'updateStatus')->name('updateStatus');
            Route::post('/{pendaftar}/payment', 'createPayment')->name('createPayment');
            Route::post('/callback', 'paymentCallback')->name('callback');
            // File management
            Route::get('/{pendaftar}/files', 'files')->name('files');
            Route::post('/{pendaftar}/files', 'uploadFile')->name('uploadFile');
            Route::delete('/files/{file}', 'deleteFile')->name('deleteFile');
        });

        // Sertifikat
        Route::get('master/pendaftar/{pendaftar}/sertifikat/generate-download', [\App\Http\Controllers\SertifikatController::class, 'generateDownload'])->name('master.sertifikat.generate-download');
        Route::post('master/pendaftar/{pendaftar}/sertifikat/upload-pdf', [\App\Http\Controllers\SertifikatController::class, 'uploadPdf'])->name('master.sertifikat.upload-pdf');
        Route::get('master/pendaftar/{pendaftar}/sertifikat/edit', [\App\Http\Controllers\SertifikatController::class, 'edit'])->name('master.sertifikat.edit');
        Route::post('master/pendaftar/{pendaftar}/sertifikat/generate', [\App\Http\Controllers\SertifikatController::class, 'generateAndDownload'])->name('master.sertifikat.generate');
        Route::get('master/pendaftar/{pendaftar}/sertifikat/download', [\App\Http\Controllers\SertifikatController::class, 'download'])->name('master.pendaftar.download-sertifikat');

        // Master Jenis Usaha
        Route::get('master/jenis-usaha/export-template', [\App\Http\Controllers\JenisUsahaController::class , 'exportTemplate'])->name('master.jenis-usaha.export-template');
        Route::post('master/jenis-usaha/import', [\App\Http\Controllers\JenisUsahaController::class , 'import'])->name('master.jenis-usaha.import');
        Route::resource('master/jenis-usaha', \App\Http\Controllers\JenisUsahaController::class)
            ->only(['index', 'store', 'update', 'destroy'])
            ->names([
            'index' => 'master.jenis-usaha.index',
            'store' => 'master.jenis-usaha.store',
            'update' => 'master.jenis-usaha.update',
            'destroy' => 'master.jenis-usaha.destroy',
        ])
            ->parameters(['jenis-usaha' => 'jenisUsaha']);

        // Master KBLI
        Route::get('master/kbli/children/{parentId}', [\App\Http\Controllers\KbliController::class, 'getChildren'])->name('master.kbli.children');
        Route::resource('master/kbli', \App\Http\Controllers\KbliController::class)
            ->only(['index', 'store', 'update', 'destroy'])
            ->names([
            'index' => 'master.kbli.index',
            'store' => 'master.kbli.store',
            'update' => 'master.kbli.update',
            'destroy' => 'master.kbli.destroy',
        ]);

        // Stok Nomor Sertifikat
        Route::get('master/stok-nomor', [\App\Http\Controllers\StokNomorController::class, 'index'])->name('master.stok-nomor.index');
        Route::post('master/stok-nomor/login', [\App\Http\Controllers\StokNomorController::class, 'login'])->name('master.stok-nomor.login');
        Route::post('master/stok-nomor/logout', [\App\Http\Controllers\StokNomorController::class, 'logout'])->name('master.stok-nomor.logout');
        Route::get('master/stok-nomor/template', [\App\Http\Controllers\StokNomorController::class, 'downloadTemplate'])->name('master.stok-nomor.template');
        Route::post('master/stok-nomor/import', [\App\Http\Controllers\StokNomorController::class, 'import'])->name('master.stok-nomor.import');
        Route::delete('master/stok-nomor/{stokNomor}', [\App\Http\Controllers\StokNomorController::class, 'destroy'])->name('master.stok-nomor.destroy');
        Route::get('api-internal/stok-nomor/tersedia', [\App\Http\Controllers\StokNomorController::class, 'tersedia']);

        // Setting
        Route::get('master/setting', [\App\Http\Controllers\SettingController::class, 'index'])->name('master.setting.index');
        Route::post('master/setting/qris', [\App\Http\Controllers\SettingController::class, 'uploadQris'])->name('master.setting.upload-qris');
        Route::post('master/setting/ttd-kadin', [\App\Http\Controllers\SettingController::class, 'uploadTtdKadin'])->name('master.setting.upload-ttd-kadin');
        Route::post('master/setting/ttd-kota', [\App\Http\Controllers\SettingController::class, 'uploadTtdKota'])->name('master.setting.upload-ttd-kota');
        Route::post('master/setting/ttd-kota/delete', [\App\Http\Controllers\SettingController::class, 'deleteTtdKota'])->name('master.setting.delete-ttd-kota');

        // Logout
        Route::post('logout', [AuthController::class , 'logout'])->name('logout');
    });

require __DIR__ . '/settings.php';