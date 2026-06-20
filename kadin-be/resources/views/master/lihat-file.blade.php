@extends('layouts.sidebar')

@section('title', 'Lihat File Pendaftar - Admin Panel')

@section('page-title', 'Lihat File Pendaftar')

@section('content')
<style>
    .back-button {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 10px 20px;
        background-color: #e2e8f0;
        color: #2d3748;
        text-decoration: none;
        border-radius: 8px;
        font-size: 14px;
        margin-bottom: 24px;
        transition: background-color 0.3s;
    }

    .back-button:hover {
        background-color: #cbd5e0;
    }

    .info-card {
        background: white;
        border-radius: 12px;
        padding: 24px;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.05);
        margin-bottom: 24px;
    }

    .info-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
        gap: 16px;
    }

    .info-item {
        display: flex;
        flex-direction: column;
        gap: 4px;
    }

    .info-label {
        font-size: 12px;
        color: #718096;
        font-weight: 600;
        text-transform: uppercase;
    }

    .info-value {
        font-size: 14px;
        color: #1a202c;
        font-weight: 500;
    }

    .files-card {
        background: white;
        border-radius: 12px;
        padding: 24px;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.05);
    }

    .files-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 24px;
        padding-bottom: 16px;
        border-bottom: 2px solid #e2e8f0;
    }

    .files-title {
        font-size: 18px;
        font-weight: 600;
        color: #1a202c;
    }

    .btn-download-all {
        padding: 10px 20px;
        background: #FEC60D;
        color: #131D80;
        border: none;
        border-radius: 8px;
        cursor: pointer;
        font-size: 14px;
        font-weight: 600;
        display: inline-flex;
        align-items: center;
        gap: 8px;
        transition: transform 0.2s, background-color 0.3s;
    }

    .btn-download-all:hover {
        transform: translateY(-2px);
        background-color: #e5b20c;
    }

    .file-list {
        display: flex;
        flex-direction: column;
        gap: 12px;
    }

    .file-item {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 16px;
        background-color: #f7fafc;
        border-radius: 8px;
        border: 1px solid #e2e8f0;
        transition: all 0.3s;
    }

    .file-item:hover {
        background-color: #edf2f7;
        border-color: #cbd5e0;
    }

    .file-info {
        display: flex;
        align-items: center;
        gap: 16px;
        flex: 1;
    }

    .file-icon {
        width: 48px;
        height: 48px;
        background: #131D80;
        border-radius: 8px;
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        font-size: 20px;
    }

    .file-details {
        flex: 1;
    }

    .file-name {
        font-size: 14px;
        font-weight: 600;
        color: #1a202c;
        margin-bottom: 4px;
    }

    .file-size {
        font-size: 12px;
        color: #718096;
    }

    .file-actions {
        display: flex;
        gap: 8px;
    }

    .btn {
        padding: 8px 16px;
        border: none;
        border-radius: 6px;
        cursor: pointer;
        font-size: 13px;
        transition: all 0.3s;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 6px;
    }

    .btn-view {
        background-color: #FEC60D;
        color: #131D80;
        font-weight: 600;
    }

    .btn-view:hover {
        background-color: #e5b20c;
    }

    .btn-download {
        background-color: #FEC60D;
        color: #131D80;
        font-weight: 600;
    }

    .btn-download:hover {
        background-color: #e5b20c;
    }
</style>


<a href="{{ route('master.pendaftar') }}" class="back-button">
    <i class="fas fa-arrow-left"></i> Kembali
</a>

<div class="info-card">
    <h3 style="font-size: 16px; font-weight: 600; margin-bottom: 16px; color: #1a202c;">Informasi Pendaftar</h3>
    <div class="info-grid">
        <div class="info-item">
            <span class="info-label">Code</span>
            <span class="info-value"><strong>#12345678</strong></span>
        </div>
        <div class="info-item">
            <span class="info-label">Nama Perusahaan</span>
            <span class="info-value">PT Maju Jaya Sentosa</span>
        </div>
        <div class="info-item">
            <span class="info-label">Bentuk Usaha</span>
            <span class="info-value">PT</span>
        </div>
        <div class="info-item">
            <span class="info-label">NPWP</span>
            <span class="info-value">01.234.567.8-901.000</span>
        </div>
        <div class="info-item">
            <span class="info-label">NIB</span>
            <span class="info-value">1234567890123</span>
        </div>
        <div class="info-item">
            <span class="info-label">Nama Pimpinan</span>
            <span class="info-value">Budi Santoso</span>
        </div>
        <div class="info-item">
            <span class="info-label">Email</span>
            <span class="info-value">budi@majujaya.com</span>
        </div>
    </div>
</div>

<div class="files-card">
    <div class="files-header">
        <h3 class="files-title">Dokumen Persyaratan</h3>
        <button class="btn-download-all">
            <i class="fas fa-download"></i> Download Semua File
        </button>
    </div>

    <div class="file-list">
        <div class="file-item">
            <div class="file-info">
                <div class="file-icon">
                    <i class="fas fa-file-pdf"></i>
                </div>
                <div class="file-details">
                    <div class="file-name">Fotocopy Akte Pendirian Perusahaan dan Akte Perubahan Terakhir</div>
                    <div class="file-size">2.4 MB • PDF</div>
                </div>
            </div>
            <div class="file-actions">
                <a href="#" class="btn btn-view">
                    <i class="fas fa-eye"></i> Lihat
                </a>
                <a href="#" class="btn btn-download">
                    <i class="fas fa-download"></i> Download
                </a>
            </div>
        </div>

        <div class="file-item">
            <div class="file-info">
                <div class="file-icon">
                    <i class="fas fa-file-pdf"></i>
                </div>
                <div class="file-details">
                    <div class="file-name">Fotocopy KTP Pimpinan / Pengurus Perusahaan</div>
                    <div class="file-size">1.2 MB • PDF</div>
                </div>
            </div>
            <div class="file-actions">
                <a href="#" class="btn btn-view">
                    <i class="fas fa-eye"></i> Lihat
                </a>
                <a href="#" class="btn btn-download">
                    <i class="fas fa-download"></i> Download
                </a>
            </div>
        </div>

        <div class="file-item">
            <div class="file-info">
                <div class="file-icon">
                    <i class="fas fa-file-pdf"></i>
                </div>
                <div class="file-details">
                    <div class="file-name">Fotocopy NIB OSS</div>
                    <div class="file-size">856 KB • PDF</div>
                </div>
            </div>
            <div class="file-actions">
                <a href="#" class="btn btn-view">
                    <i class="fas fa-eye"></i> Lihat
                </a>
                <a href="#" class="btn btn-download">
                    <i class="fas fa-download"></i> Download
                </a>
            </div>
        </div>

        <div class="file-item">
            <div class="file-info">
                <div class="file-icon">
                    <i class="fas fa-file-pdf"></i>
                </div>
                <div class="file-details">
                    <div class="file-name">Fotocopy Surat Izin Khusus Sektoral (Teknik) dari Instansi Terkait</div>
                    <div class="file-size">1.8 MB • PDF</div>
                </div>
            </div>
            <div class="file-actions">
                <a href="#" class="btn btn-view">
                    <i class="fas fa-eye"></i> Lihat
                </a>
                <a href="#" class="btn btn-download">
                    <i class="fas fa-download"></i> Download
                </a>
            </div>
        </div>

        <div class="file-item">
            <div class="file-info">
                <div class="file-icon">
                    <i class="fas fa-file-pdf"></i>
                </div>
                <div class="file-details">
                    <div class="file-name">Fotocopy Keterangan Domisili Perusahaan</div>
                    <div class="file-size">1.1 MB • PDF</div>
                </div>
            </div>
            <div class="file-actions">
                <a href="#" class="btn btn-view">
                    <i class="fas fa-eye"></i> Lihat
                </a>
                <a href="#" class="btn btn-download">
                    <i class="fas fa-download"></i> Download
                </a>
            </div>
        </div>

        <div class="file-item">
            <div class="file-info">
                <div class="file-icon">
                    <i class="fas fa-file-pdf"></i>
                </div>
                <div class="file-details">
                    <div class="file-name">Fotocopy Tanda Keanggotaan KADIN Provinsi Jawa Tengah</div>
                    <div class="file-size">945 KB • PDF</div>
                </div>
            </div>
            <div class="file-actions">
                <a href="#" class="btn btn-view">
                    <i class="fas fa-eye"></i> Lihat
                </a>
                <a href="#" class="btn btn-download">
                    <i class="fas fa-download"></i> Download
                </a>
            </div>
        </div>

        <div class="file-item">
            <div class="file-info">
                <div class="file-icon">
                    <i class="fas fa-file-pdf"></i>
                </div>
                <div class="file-details">
                    <div class="file-name">Fotocopy Ijazah dan KTP Tenaga Ahli / Tenaga Inti</div>
                    <div class="file-size">2.1 MB • PDF</div>
                </div>
            </div>
            <div class="file-actions">
                <a href="#" class="btn btn-view">
                    <i class="fas fa-eye"></i> Lihat
                </a>
                <a href="#" class="btn btn-download">
                    <i class="fas fa-download"></i> Download
                </a>
            </div>
        </div>

        <div class="file-item">
            <div class="file-info">
                <div class="file-icon">
                    <i class="fas fa-file-pdf"></i>
                </div>
                <div class="file-details">
                    <div class="file-name">Fotocopy Kontrak/SPK (5 tahun terakhir)</div>
                    <div class="file-size">3.5 MB • PDF</div>
                </div>
            </div>
            <div class="file-actions">
                <a href="#" class="btn btn-view">
                    <i class="fas fa-eye"></i> Lihat
                </a>
                <a href="#" class="btn btn-download">
                    <i class="fas fa-download"></i> Download
                </a>
            </div>
        </div>

        <div class="file-item">
            <div class="file-info">
                <div class="file-icon">
                    <i class="fas fa-file-pdf"></i>
                </div>
                <div class="file-details">
                    <div class="file-name">Fotocopy SPPT-PPh Badan / Perusahaan (tahun terakhir)</div>
                    <div class="file-size">1.3 MB • PDF</div>
                </div>
            </div>
            <div class="file-actions">
                <a href="#" class="btn btn-view">
                    <i class="fas fa-eye"></i> Lihat
                </a>
                <a href="#" class="btn btn-download">
                    <i class="fas fa-download"></i> Download
                </a>
            </div>
        </div>

        <div class="file-item">
            <div class="file-info">
                <div class="file-icon">
                    <i class="fas fa-file-pdf"></i>
                </div>
                <div class="file-details">
                    <div class="file-name">Fotocopy NPWP Badan / Perusahaan</div>
                    <div class="file-size">768 KB • PDF</div>
                </div>
            </div>
            <div class="file-actions">
                <a href="#" class="btn btn-view">
                    <i class="fas fa-eye"></i> Lihat
                </a>
                <a href="#" class="btn btn-download">
                    <i class="fas fa-download"></i> Download
                </a>
            </div>
        </div>

        <div class="file-item">
            <div class="file-info">
                <div class="file-icon">
                    <i class="fas fa-file-pdf"></i>
                </div>
                <div class="file-details">
                    <div class="file-name">Fotocopy NPWP Direktur Utama / Penanggung Jawab</div>
                    <div class="file-size">654 KB • PDF</div>
                </div>
            </div>
            <div class="file-actions">
                <a href="#" class="btn btn-view">
                    <i class="fas fa-eye"></i> Lihat
                </a>
                <a href="#" class="btn btn-download">
                    <i class="fas fa-download"></i> Download
                </a>
            </div>
        </div>

        <div class="file-item">
            <div class="file-info">
                <div class="file-icon">
                    <i class="fas fa-file-image"></i>
                </div>
                <div class="file-details">
                    <div class="file-name">Pas Photo Terbaru Pimpinan Perusahaan ukuran 3x4 (2 lembar)</div>
                    <div class="file-size">425 KB • JPG</div>
                </div>
            </div>
            <div class="file-actions">
                <a href="#" class="btn btn-view">
                    <i class="fas fa-eye"></i> Lihat
                </a>
                <a href="#" class="btn btn-download">
                    <i class="fas fa-download"></i> Download
                </a>
            </div>
        </div>
    </div>
</div>
@endsection
