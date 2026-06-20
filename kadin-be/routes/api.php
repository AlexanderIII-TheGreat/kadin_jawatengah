<?php

use App\Http\Controllers\Api\JenisUsahaController;
use App\Http\Controllers\Api\KbliController;
use App\Http\Controllers\Api\PaymentController;
use App\Http\Controllers\Api\PendaftarController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

// Endpoint Public (Tidak butuh token)
Route::post('/pendaftar', [PendaftarController::class , 'store']);
Route::post('/pendaftar/cek-status', [PendaftarController::class , 'checkStatus']);
Route::get('/pendaftar/status/{kode}', [PendaftarController::class , 'showByKode']); // Public: cek by kode
Route::post('/pendaftar/upload-bukti', [PendaftarController::class, 'uploadBuktiBayar']); // Public: upload bukti bayar QRIS
Route::get('/pendaftar/download-docx/{kode}', [PendaftarController::class, 'downloadDocx']); // Public: download DOCX
Route::get('/pendaftar/download-pdf/{kode}', [PendaftarController::class, 'downloadPdf']); // Public: download PDF


Route::post('/payment/callback', [PaymentController::class , 'callback'])->name('api.payment.callback');

// Validasi Public
Route::post('/validate/cek-sertifikat', [\App\Http\Controllers\Api\ValidationController::class, 'cekSertifikat']);
Route::post('/validate/nomor-sertifikat', [\App\Http\Controllers\Api\ValidationController::class, 'checkNomorSertifikat']);

// Setting Public
Route::get('/setting/qris', [\App\Http\Controllers\Api\SettingController::class, 'qris']); // Public: ambil gambar QRIS

// Jenis Usaha Public
Route::get('/jenis-usaha', [JenisUsahaController::class , 'index']);
Route::get('/jenis-usaha/{jenisUsaha}', [JenisUsahaController::class , 'show']);

// KBLI Public Routes
Route::get('/kbli', [KbliController::class, 'index']);
Route::get('/kbli/tree', [KbliController::class, 'tree']);
Route::get('/kbli/{id}', [KbliController::class, 'show']);

// Endpoint Protected (Butuh token Sanctum)
Route::middleware(['auth:sanctum'])->group(function () {
    Route::get('/user', function (Request $request) {
            return $request->user();
        }
        );

        Route::apiResource('jenis-usaha', JenisUsahaController::class)->except(['index', 'show']);

        // KBLI Protected Routes
        Route::post('/kbli', [KbliController::class, 'store']);
        Route::put('/kbli/{id}', [KbliController::class, 'update']);
        Route::delete('/kbli/{id}', [KbliController::class, 'destroy']);

        Route::get('/pendaftar', [PendaftarController::class , 'index']);
        Route::get('/pendaftar/{id}', [PendaftarController::class , 'show']);
        Route::put('/pendaftar/{pendaftar}/status', [PendaftarController::class , 'updateStatus']);

        Route::post('/payment/create', [PaymentController::class , 'createPayment']);
    });