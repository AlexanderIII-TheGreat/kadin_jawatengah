@extends('layouts.sidebar')

@section('title', 'Edit Sertifikat - ' . $pendaftar->kode)
@section('page-title', 'Edit & Download Sertifikat')

@section('content')
<style>
    :root { --primary: #131D80; --accent: #FEC60D; }

    .sert-card {
        background: white; border-radius: 14px; padding: 28px;
        box-shadow: 0 2px 10px rgba(0,0,0,0.06); margin-bottom: 20px;
    }
    .sert-section-title {
        font-size: 12px; font-weight: 800; color: var(--primary);
        text-transform: uppercase; letter-spacing: .6px;
        border-bottom: 2px solid #eef0fb; padding-bottom: 8px; margin-bottom: 16px;
        display: flex; align-items: center; gap: 8px;
    }
    .form-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 14px; }
    .form-full  { grid-column: 1 / -1; }
    .form-group { display: flex; flex-direction: column; gap: 5px; }
    .form-label { font-size: 12px; font-weight: 700; color: #4a5568; }
    .form-input, .form-select {
        padding: 9px 12px; border: 1px solid #e2e8f0; border-radius: 8px;
        font-size: 13px; font-family: inherit; background: white;
        transition: border-color .2s;
    }
    .form-input:focus, .form-select:focus { outline: none; border-color: var(--primary); box-shadow: 0 0 0 3px rgba(19,29,128,.07); }

    /* Kompetensi rows */
    .kompetensi-table { width: 100%; border-collapse: collapse; font-size: 13px; }
    .kompetensi-table th {
        background: #f7fafc; padding: 9px 12px; text-align: left;
        font-size: 11px; font-weight: 700; color: #4a5568;
        text-transform: uppercase; letter-spacing: .4px;
        border-bottom: 2px solid #e2e8f0; white-space: nowrap;
    }
    .kompetensi-table td { padding: 8px 6px; border-bottom: 1px solid #f0f4f8; vertical-align: middle; }
    .kompetensi-table input, .kompetensi-table select {
        width: 100%; padding: 7px 9px; border: 1px solid #e2e8f0;
        border-radius: 7px; font-size: 12px; font-family: inherit;
    }
    .kompetensi-table input:focus, .kompetensi-table select:focus {
        outline: none; border-color: var(--primary);
    }
    .row-num {
        width: 32px; height: 32px; border-radius: 50%;
        background: #eef0fb; color: var(--primary);
        display: inline-flex; align-items: center; justify-content: center;
        font-size: 12px; font-weight: 800;
    }

    .btn-download {
        display: inline-flex; align-items: center; gap: 8px;
        padding: 12px 28px; background: #16a34a; color: white;
        border: none; border-radius: 10px; font-size: 14px;
        font-weight: 700; cursor: pointer; transition: .2s;
    }
    .btn-download:hover { background: #15803d; }
    .btn-back {
        display: inline-flex; align-items: center; gap: 6px;
        padding: 10px 18px; background: #f1f5f9; color: #475569;
        border: none; border-radius: 10px; font-size: 13px;
        font-weight: 600; cursor: pointer; text-decoration: none;
        transition: .2s;
    }
    .btn-back:hover { background: #e2e8f0; }
    .info-badge {
        display: inline-flex; align-items: center; gap: 5px;
        padding: 5px 12px; border-radius: 20px; font-size: 11px; font-weight: 700;
    }
    .badge-primary { background: #eef0fb; color: var(--primary); }
</style>

<div style="display:flex;align-items:center;gap:12px;margin-bottom:20px;flex-wrap:wrap">
    <a href="{{ route('master.pendaftar.index') }}" class="btn-back">
        <i class="fas fa-arrow-left"></i> Kembali
    </a>
    <div>
        <h2 style="font-size:16px;font-weight:800;margin:0">Edit Sertifikat</h2>
        <p style="font-size:12px;color:#9ca3af;margin:0">
            <span class="info-badge badge-primary"><i class="fas fa-building"></i> {{ $pendaftar->nama_perusahaan }}</span>
            <span class="info-badge badge-primary" style="margin-left:6px"><i class="fas fa-key"></i> {{ $pendaftar->kode }}</span>
        </p>
    </div>
</div>

@if(session('error'))
<div style="background:#fee2e2;border:1px solid #fca5a5;border-radius:10px;padding:12px 16px;color:#7f1d1d;font-size:13px;margin-bottom:16px">
    <i class="fas fa-exclamation-circle"></i> {{ session('error') }}
</div>
@endif

<form method="POST" action="{{ route('master.sertifikat.generate', $pendaftar) }}">
@csrf

{{-- Data Utama --}}
<div class="sert-card">
    <div class="sert-section-title"><i class="fas fa-certificate"></i> Data Sertifikat</div>
    <div class="form-grid">
        <div class="form-group">
            <label class="form-label">Nomor Sertifikat <span style="color:#dc2626">*</span></label>
            <input type="text" name="nomor_sertifikat" class="form-input" value="{{ old('nomor_sertifikat', $pendaftar->nomor_sertifikat) }}" required>
        </div>
        <div class="form-group">
            <label class="form-label">Tanggal Terbit</label>
            <input type="text" name="tanggal_terbit" class="form-input" value="{{ old('tanggal_terbit', now()->locale('id')->isoFormat('D MMMM YYYY')) }}" placeholder="contoh: 8 Juni 2026">
        </div>
        <div class="form-group">
            <label class="form-label">Berlaku Sampai</label>
            <input type="text" name="tanggal_berlaku" class="form-input" value="{{ old('tanggal_berlaku', now()->addYears(3)->locale('id')->isoFormat('D MMMM YYYY')) }}" placeholder="contoh: 8 Juni 2029">
        </div>
        <div class="form-group">
            <label class="form-label">Nomor KTAB KADIN</label>
            <input type="text" name="nomor_ktab" class="form-input" value="{{ old('nomor_ktab', $pendaftar->nomor_ktab) }}" placeholder="contoh: 123456">
        </div>
    </div>
</div>

{{-- Data Perusahaan --}}
<div class="sert-card">
    <div class="sert-section-title"><i class="fas fa-building"></i> Data Perusahaan</div>
    <div class="form-grid">
        <div class="form-group form-full">
            <label class="form-label">Nama Perusahaan <span style="color:#dc2626">*</span></label>
            <input type="text" name="nama_perusahaan" class="form-input" value="{{ old('nama_perusahaan', $pendaftar->nama_perusahaan) }}" required>
        </div>
        <div class="form-group">
            <label class="form-label">Bentuk Usaha</label>
            <input type="text" name="bentuk_usaha" class="form-input" value="{{ old('bentuk_usaha', $pendaftar->bentuk_usaha) }}">
        </div>
        <div class="form-group">
            <label class="form-label">Nomor Telepon</label>
            <input type="text" name="telepon" class="form-input" value="{{ old('telepon', $pendaftar->telepon) }}">
        </div>
        <div class="form-group">
            <label class="form-label">NPWP Perusahaan</label>
            <input type="text" name="npwp" class="form-input" value="{{ old('npwp', $pendaftar->npwp) }}" placeholder="00.000.000.0-000.000">
        </div>
        <div class="form-group">
            <label class="form-label">NIB / Surat Usaha Perdagangan</label>
            <input type="text" name="nib" class="form-input" value="{{ old('nib', $pendaftar->nib) }}">
        </div>
    </div>
</div>

{{-- Data Direktur --}}
<div class="sert-card">
    <div class="sert-section-title"><i class="fas fa-user-tie"></i> Direktur Utama / Penanggung Jawab</div>
    <div class="form-grid">
        <div class="form-group form-full">
            <label class="form-label">Nama Direktur Utama / Penanggung Jawab</label>
            <input type="text" name="nama_direktur" class="form-input" value="{{ old('nama_direktur', $pendaftar->nama_lengkap) }}">
        </div>
    </div>
</div>

{{-- Alamat --}}
<div class="sert-card">
    <div class="sert-section-title"><i class="fas fa-map-marker-alt"></i> Alamat Perusahaan</div>
    <div class="form-grid">
        <div class="form-group form-full">
            <label class="form-label">Alamat</label>
            <textarea name="alamat" class="form-input" rows="2" style="resize:vertical" placeholder="Jl. Nama Jalan No. X">{{ old('alamat', $pendaftar->alamat) }}</textarea>
        </div>
        <div class="form-group">
            <label class="form-label">Kabupaten / Kota</label>
            <input type="text" name="kabupaten_kota" class="form-input" value="{{ old('kabupaten_kota', $pendaftar->kabupaten_kota) }}" placeholder="Kota Semarang">
        </div>
        <div class="form-group">
            <label class="form-label">Status PMDN/PMA</label>
            <select name="pmdn" class="form-select">
                <option value="">-- Pilih --</option>
                <option value="PMDN" {{ old('pmdn', $pendaftar->pmdn) === 'PMDN' ? 'selected' : '' }}>PMDN</option>
                <option value="PMA"  {{ old('pmdn', $pendaftar->pmdn) === 'PMA'  ? 'selected' : '' }}>PMA</option>
            </select>
        </div>
    </div>
</div>

{{-- NPWP Direktur --}}
<div class="sert-card">
    <div class="sert-section-title"><i class="fas fa-id-card"></i> NPWP Direktur Utama</div>
    <div class="form-grid">
        <div class="form-group">
            <label class="form-label">NPWP Direktur Utama / Penanggung Jawab</label>
            <input type="text" name="npwp_direktur" class="form-input" value="{{ old('npwp_direktur', $pendaftar->npwp_direktur) }}" placeholder="15-16 digit">
        </div>
    </div>
</div>

{{-- Akta --}}
<div class="sert-card">
    <div class="sert-section-title"><i class="fas fa-file-contract"></i> Data Akta</div>
    <div style="margin-bottom:14px">
        <p style="font-size:12px;font-weight:700;color:#374151;margin-bottom:10px">Akta Pendirian</p>
        <div class="form-grid">
            <div class="form-group"><label class="form-label">Nama Notaris</label><input type="text" name="akta_notaris" class="form-input" value="{{ old('akta_notaris', $pendaftar->akta_notaris) }}"></div>
            <div class="form-group"><label class="form-label">Nomor Akte</label><input type="text" name="akta_nomor" class="form-input" value="{{ old('akta_nomor', $pendaftar->akta_nomor) }}"></div>
            <div class="form-group"><label class="form-label">Tanggal Pendirian</label><input type="text" name="akta_tanggal" class="form-input" value="{{ old('akta_tanggal', $pendaftar->akta_tanggal) }}" placeholder="DD/MM/YYYY"></div>
        </div>
    </div>
    <div>
        <p style="font-size:12px;font-weight:700;color:#374151;margin-bottom:10px">Akta Perubahan Terakhir <span style="font-weight:400;color:#9ca3af">(Jika ada)</span></p>
        <div class="form-grid">
            <div class="form-group"><label class="form-label">Nama Notaris</label><input type="text" name="akta_perubahan_notaris" class="form-input" value="{{ old('akta_perubahan_notaris', $pendaftar->akta_perubahan_notaris) }}"></div>
            <div class="form-group"><label class="form-label">Nomor Akte</label><input type="text" name="akta_perubahan_nomor" class="form-input" value="{{ old('akta_perubahan_nomor', $pendaftar->akta_perubahan_nomor) }}"></div>
            <div class="form-group"><label class="form-label">Tanggal</label><input type="text" name="akta_perubahan_tanggal" class="form-input" value="{{ old('akta_perubahan_tanggal', $pendaftar->akta_perubahan_tanggal) }}" placeholder="DD/MM/YYYY"></div>
        </div>
    </div>
</div>

{{-- Permodalan --}}
<div class="sert-card">
    <div class="sert-section-title"><i class="fas fa-coins"></i> Kemampuan Permodalan</div>
    <div class="form-grid">
        <div class="form-group"><label class="form-label">Modal Statuta</label><input type="text" name="modal_statuta" class="form-input" value="{{ old('modal_statuta', $pendaftar->modal_statuta) }}" placeholder="Rp 0"></div>
        <div class="form-group"><label class="form-label">Modal Dasar</label><input type="text" name="modal_dasar" class="form-input" value="{{ old('modal_dasar', $pendaftar->modal_dasar) }}" placeholder="Rp 0"></div>
        <div class="form-group"><label class="form-label">Modal Ditempatkan</label><input type="text" name="modal_ditempatkan" class="form-input" value="{{ old('modal_ditempatkan', $pendaftar->modal_ditempatkan) }}" placeholder="Rp 0"></div>
        <div class="form-group"><label class="form-label">Modal Non-Ekuitas</label><input type="text" name="modal_non_ekuitas" class="form-input" value="{{ old('modal_non_ekuitas', $pendaftar->modal_non_ekuitas) }}" placeholder="Rp 0"></div>
        <div class="form-group"><label class="form-label">Kemampuan Keuangan</label><input type="text" name="kemampuan_keuangan" class="form-input" value="{{ old('kemampuan_keuangan', $pendaftar->kemampuan_keuangan) }}" placeholder="Rp 0"></div>
        <div class="form-group"><label class="form-label">Surat Dukungan Bank</label><input type="text" name="surat_dukungan_bank" class="form-input" value="{{ old('surat_dukungan_bank', $pendaftar->surat_dukungan_bank) }}" placeholder="Nama/nomor bank"></div>
    </div>
</div>

{{-- Referensi Proyek --}}
<div class="sert-card">
    <div class="sert-section-title"><i class="fas fa-project-diagram"></i> Referensi Proyek</div>
    <div class="form-grid">
        <div class="form-group"><label class="form-label">Nilai Proyek Tertinggi 5 Tahun Terakhir</label><input type="text" name="nilai_proyek" class="form-input" value="{{ old('nilai_proyek', $pendaftar->nilai_proyek) }}" placeholder="Rp 0"></div>
        <div class="form-group"><label class="form-label">Omset Tahunan Tertinggi 5 Tahun Terakhir</label><input type="text" name="omset_tahunan" class="form-input" value="{{ old('omset_tahunan', $pendaftar->omset_tahunan) }}" placeholder="Rp 0"></div>
    </div>
</div>

{{-- Kompetensi --}}
<div class="sert-card">
    <div class="sert-section-title"><i class="fas fa-layer-group"></i> Kompetensi (Maks 4 Baris)</div>
    <p style="font-size:12px;color:#9ca3af;margin-bottom:14px">
        Isi data kompetensi perusahaan. Data KBLI dari pendaftaran sudah otomatis diisi di baris pertama.
    </p>
    <div style="overflow-x:auto">
    <table class="kompetensi-table">
        <thead>
            <tr>
                <th style="width:40px">#</th>
                <th style="width:100px">Kode Sub Bidang</th>
                <th style="min-width:200px">Sub Bidang</th>
                <th style="width:130px">Kualifikasi</th>
                <th style="width:120px">Jml Tenaga Ahli</th>
                <th style="min-width:150px">Jml Kontrak 5Thn</th>
            </tr>
        </thead>
        <tbody>
            @php
                // Ambil dari kompetensis DB, fallback ke kbli utama
                $kompetensis = $pendaftar->kompetensis;
                if ($kompetensis->isEmpty() && $pendaftar->kbli) {
                    $kompetensis = collect([[
                        'kbli'              => $pendaftar->kbli,
                        'kualifikasi'       => $pendaftar->jenisUsaha?->nama ?? '',
                        'jumlah_tenaga_ahli'=> '',
                        'jumlah_kontrak'    => '',
                    ]]);
                    $fromArray = true;
                } else {
                    $fromArray = false;
                }
            @endphp

            @for($i = 0; $i < 4; $i++)
                @php
                    if (!$fromArray) {
                        $k = $kompetensis[$i] ?? null;
                        $kbliKode = $k?->kbli?->kode ?? '';
                        $kbliNama = $k?->kbli?->nama ?? '';
                        $kualifikasi = $k?->kualifikasi ?? '';
                        $tenaga = $k?->jumlah_tenaga_ahli ?? '';
                        $kontrak = $k?->jumlah_kontrak ?? '';
                    } else {
                        $k = $i === 0 ? $kompetensis[0] : null;
                        $kbliKode = is_array($k) ? ($k['kbli']?->kode ?? '') : '';
                        $kbliNama = is_array($k) ? ($k['kbli']?->nama ?? '') : '';
                        $kualifikasi = is_array($k) ? ($k['kualifikasi'] ?? '') : '';
                        $tenaga = '';
                        $kontrak = '';
                    }
                @endphp
                <tr>
                    <td><span class="row-num">{{ $i + 1 }}</span></td>
                    <td>
                        <input type="text" name="kompetensis[{{ $i }}][kbli_kode]"
                            value="{{ old("kompetensis.$i.kbli_kode", $kbliKode) }}"
                            placeholder="1.02.02">
                    </td>
                    <td>
                        <input type="text" name="kompetensis[{{ $i }}][kbli_nama]"
                            value="{{ old("kompetensis.$i.kbli_nama", $kbliNama) }}"
                            placeholder="Nama sub bidang KBLI">
                    </td>
                    <td>
                        <input type="text" name="kompetensis[{{ $i }}][kualifikasi]"
                            value="{{ old("kompetensis.$i.kualifikasi", $kualifikasi) }}"
                            placeholder="Kecil / Menengah">
                    </td>
                    <td>
                        <input type="text" name="kompetensis[{{ $i }}][jumlah_tenaga_ahli]"
                            value="{{ old("kompetensis.$i.jumlah_tenaga_ahli", $tenaga) }}"
                            placeholder="5">
                    </td>
                    <td>
                        <input type="text" name="kompetensis[{{ $i }}][jumlah_kontrak]"
                            value="{{ old("kompetensis.$i.jumlah_kontrak", $kontrak) }}"
                            placeholder="Rp 500.000.000">
                    </td>
                </tr>
            @endfor
        </tbody>
    </table>
    </div>
</div>

{{-- Actions --}}
<div style="display:flex;gap:12px;align-items:center;flex-wrap:wrap">
    <button type="submit" class="btn-download">
        <i class="fas fa-file-word"></i> Generate & Download DOCX
    </button>
    <a href="{{ route('master.pendaftar.index') }}" class="btn-back">
        Batal
    </a>
    <p style="font-size:12px;color:#9ca3af;margin:0">
        <i class="fas fa-info-circle"></i> Data yang diisi di sini hanya untuk sertifikat. Data pendaftar asli tidak berubah.
    </p>
</div>

</form>
@endsection