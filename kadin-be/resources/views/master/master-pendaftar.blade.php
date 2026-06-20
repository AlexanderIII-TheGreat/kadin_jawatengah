@extends('layouts.sidebar')

@section('title', 'Master Pendaftar - Admin Panel')
@section('page-title', 'Master Pendaftar')

@section('content')
<style>
    :root {
        --primary: #131D80;
        --primary-dark: #0f1660;
        --accent: #FEC60D;
        --accent-dark: #e5b20c;
    }

    .page-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 20px;
        flex-wrap: wrap;
        gap: 12px;
    }

    .stats-bar {
        display: flex;
        gap: 12px;
        flex-wrap: wrap;
        margin-bottom: 20px;
    }

    .stat-card {
        background: white;
        border-radius: 10px;
        padding: 14px 20px;
        box-shadow: 0 2px 6px rgba(0,0,0,0.05);
        display: flex;
        align-items: center;
        gap: 12px;
        min-width: 180px;
        flex: 1;
    }

    .stat-icon {
        width: 42px; height: 42px;
        border-radius: 10px;
        display: flex; align-items: center; justify-content: center;
        font-size: 18px;
    }

    .stat-count { font-size: 22px; font-weight: 700; color: #1a202c; }
    .stat-label { font-size: 12px; color: #718096; }

    /* Table */
    .table-container {
        background: white;
        border-radius: 12px;
        padding: 24px;
        box-shadow: 0 2px 8px rgba(0,0,0,0.05);
    }

    .filter-row {
        display: flex;
        gap: 10px;
        flex-wrap: wrap;
        margin-bottom: 16px;
        align-items: flex-end;
    }

    .filter-group { display: flex; flex-direction: column; gap: 4px; }
    .filter-label { font-size: 12px; font-weight: 600; color: #4a5568; }

    .filter-input, .filter-select {
        padding: 8px 12px;
        border: 1px solid #e2e8f0;
        border-radius: 8px;
        font-size: 13px;
        background: white;
        transition: border-color 0.2s;
    }

    .filter-input { width: 200px; }
    .filter-select { min-width: 150px; }

    .filter-input:focus, .filter-select:focus {
        outline: none; border-color: var(--primary);
    }

    .btn-add {
        padding: 9px 18px;
        background: var(--primary);
        color: white;
        border: none;
        border-radius: 8px;
        font-size: 13px;
        font-weight: 700;
        cursor: pointer;
        display: inline-flex;
        align-items: center;
        gap: 6px;
        transition: background 0.2s;
        text-decoration: none;
    }

    .btn-add:hover { background: var(--primary-dark); color: white; }

    .scroll-wrapper { overflow-x: auto; }
    .table-wrapper { overflow: visible; }

    table {
        width: 100%;
        border-collapse: collapse;
        min-width: 1450px;
        font-size: 13px;
    }

    /* File badge */
    .file-badge {
        display: inline-flex; align-items: center; gap: 4px;
        padding: 3px 8px; border-radius: 12px;
        background: #eef0fb; color: var(--primary);
        font-size: 11px; font-weight: 700; cursor: pointer;
        transition: background 0.2s;
    }
    .file-badge:hover { background: #d6dafb; }
    .file-badge.has-files { background: #dcfce7; color: #15803d; }
    .file-badge.has-files:hover { background: #bbf7d0; }

    /* File modal */
    .file-list { display: flex; flex-direction: column; gap: 8px; margin: 14px 0; }
    .file-item {
        display: flex; align-items: center; gap: 10px;
        padding: 10px 14px; border: 1px solid #e2e8f0;
        border-radius: 8px; background: #f8fafc;
    }
    .file-item-icon { font-size: 20px; width: 28px; text-align: center; flex-shrink: 0; }
    .file-item-info { flex: 1; min-width: 0; }
    .file-item-label { font-size: 12px; font-weight: 700; color: #374151; }
    .file-item-name { font-size: 11px; color: #9ca3af; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
    .file-item-size { font-size: 10px; color: #cbd5e1; margin-top: 1px; }
    .file-item-actions { display: flex; gap: 4px; flex-shrink: 0; }
    .btn-file-dl { padding: 4px 8px; background: var(--primary); color: white; border: none; border-radius: 5px; font-size: 11px; cursor: pointer; text-decoration: none; }
    .btn-file-del { padding: 4px 8px; background: #fee2e2; color: #dc2626; border: none; border-radius: 5px; font-size: 11px; cursor: pointer; }
    .upload-area { border: 2px dashed #cbd5e1; border-radius: 10px; padding: 14px; margin-top: 14px; }
    .upload-area:hover { border-color: var(--primary); }

    thead { background: #f7fafc; }

    th {
        padding: 11px 14px;
        text-align: left;
        font-size: 11px;
        font-weight: 700;
        color: #4a5568;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        border-bottom: 2px solid #e2e8f0;
        white-space: nowrap;
    }

    td {
        padding: 14px;
        border-bottom: 1px solid #f0f4f8;
        color: #2d3748;
        vertical-align: middle;
    }

    tbody tr:hover { background: #f8fafc; }

    .kode-badge {
        font-family: monospace;
        font-size: 12px;
        font-weight: 700;
        color: var(--primary);
        background: #eef0fb;
        padding: 3px 8px;
        border-radius: 5px;
    }

    /* Status Badges */
    .status-badge {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        padding: 5px 10px;
        border-radius: 20px;
        font-size: 11px;
        font-weight: 700;
        white-space: nowrap;
    }

    .badge-menunggu_verifikasi  { background: #fff7e6; color: #b45309; }
    .badge-menunggu_pembayaran  { background: #e0f2fe; color: #0369a1; }
    .badge-proses_cetak         { background: #ede9fe; color: #5b21b6; }
    .badge-siap_diambil         { background: #dcfce7; color: #15803d; }

    /* Action buttons */
    .action-col { display: flex; gap: 5px; flex-wrap: wrap; align-items: center; }

    .btn { display: inline-flex; align-items: center; gap: 4px; padding: 5px 10px; border: none; border-radius: 6px; font-size: 12px; font-weight: 600; cursor: pointer; transition: all 0.2s; text-decoration: none; }

    .btn-detail  { background: #f1f5f9; color: #475569; }
    .btn-detail:hover { background: #e2e8f0; }
    .btn-edit    { background: var(--accent); color: var(--primary); }
    .btn-edit:hover { background: var(--accent-dark); }
    .btn-delete  { background: #fee2e2; color: #dc2626; }
    .btn-delete:hover { background: #fecaca; }
    .btn-status  { background: var(--primary); color: white; }
    .btn-status:hover { background: var(--primary-dark); }
    .btn-pay     { background: #16a34a; color: white; }
    .btn-pay:hover { background: #15803d; }

    /* Dropdown — fixed panel, escape overflow */
    .dropdown { display: inline-block; }

    #statusFloatingMenu {
        display: none;
        position: fixed;
        background: white;
        border: 1px solid #e2e8f0;
        border-radius: 10px;
        box-shadow: 0 8px 32px rgba(0,0,0,0.18);
        z-index: 9999;
        min-width: 240px;
        overflow: hidden;
    }

    #statusFloatingMenu.show { display: block; }

    .dropdown-item {
        display: flex;
        align-items: center;
        gap: 8px;
        padding: 10px 14px;
        font-size: 13px;
        color: #374151;
        cursor: pointer;
        border: none;
        background: none;
        width: 100%;
        text-align: left;
        transition: background 0.15s;
    }

    .dropdown-item:hover { background: #f9fafb; }
    .dropdown-item.active-status { font-weight: 700; background: #f0fdf4; color: #15803d; }
    .dropdown-item i { width: 16px; }

    /* Pagination */
    .pagination-wrap { margin-top: 20px; display: flex; justify-content: center; }
    .pagination-wrap nav { display: flex; gap: 4px; }

    /* Flash alert */
    .flash-alert {
        display: flex; align-items: center; gap: 10px;
        padding: 12px 18px; border-radius: 10px;
        font-size: 14px; font-weight: 500;
        margin-bottom: 16px;
        animation: fadeIn 0.3s ease;
    }

    @keyframes fadeIn { from { opacity: 0; transform: translateY(-8px); } to { opacity: 1; } }

    .flash-success { background: #d1fae5; color: #065f46; border: 1px solid #a7f3d0; }
    .flash-error   { background: #fee2e2; color: #7f1d1d; border: 1px solid #fca5a5; }

    /* Modal */
    .modal-overlay {
        display: none; position: fixed; inset: 0;
        background: rgba(0,0,0,0.45); z-index: 2000;
        align-items: flex-start; justify-content: center;
        overflow-y: auto; padding: 30px 16px;
    }

    .modal-overlay.show { display: flex; }

    .modal-box {
        background: white; border-radius: 16px; padding: 32px;
        width: 100%; max-width: 620px;
        box-shadow: 0 20px 60px rgba(0,0,0,0.2);
        animation: slideUp 0.2s ease; margin: auto;
    }

    @keyframes slideUp { from { transform: translateY(20px); opacity: 0; } to { transform: translateY(0); opacity: 1; } }

    .modal-title {
        font-size: 18px; font-weight: 700; color: #1a202c;
        margin-bottom: 20px; display: flex; align-items: center; gap: 10px;
        padding-bottom: 16px; border-bottom: 1px solid #e2e8f0;
    }

    .modal-title i { color: var(--primary); }

    .form-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 14px; }
    .form-full { grid-column: 1 / -1; }

    .form-group { display: flex; flex-direction: column; gap: 5px; }
    .form-label { font-size: 12px; font-weight: 700; color: #4a5568; }
    .form-label .req { color: #dc2626; margin-left: 2px; }

    .form-input, .form-select, .form-textarea {
        padding: 9px 12px; border: 1px solid #e2e8f0;
        border-radius: 8px; font-size: 13px; font-family: inherit;
        transition: border-color 0.2s; background: white;
    }

    .form-input:focus, .form-select:focus, .form-textarea:focus {
        outline: none; border-color: var(--primary);
        box-shadow: 0 0 0 3px rgba(19,29,128,0.07);
    }

    .form-textarea { resize: vertical; }

    .modal-actions {
        display: flex; justify-content: flex-end; gap: 10px;
        margin-top: 24px; padding-top: 16px; border-top: 1px solid #e2e8f0;
    }

    .btn-cancel { padding: 9px 20px; background: #f1f5f9; color: #475569; border: none; border-radius: 8px; font-size: 13px; font-weight: 600; cursor: pointer; transition: 0.2s; }
    .btn-cancel:hover { background: #e2e8f0; }
    .btn-save { padding: 9px 22px; background: var(--primary); color: white; border: none; border-radius: 8px; font-size: 13px; font-weight: 700; cursor: pointer; transition: 0.2s; }
    .btn-save:hover { background: var(--primary-dark); }

    /* Detail modal */
    .detail-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 12px; }
    .detail-item { display: flex; flex-direction: column; gap: 2px; }
    .detail-item-label { font-size: 11px; font-weight: 700; color: #9ca3af; text-transform: uppercase; letter-spacing: 0.5px; }
    .detail-item-value { font-size: 13px; color: #1a202c; }
    .detail-section-title { font-size: 12px; font-weight: 700; color: var(--primary); text-transform: uppercase; letter-spacing: 0.5px; margin: 12px 0 8px; padding-bottom: 4px; border-bottom: 1px solid #e2e8f0; grid-column: 1 / -1; }

    /* Payment modal */
    .payment-channel-list { display: grid; grid-template-columns: 1fr 1fr; gap: 10px; margin-bottom: 16px; }
    .channel-opt { border: 2px solid #e2e8f0; border-radius: 8px; padding: 10px 14px; cursor: pointer; transition: 0.2s; display: flex; align-items: center; gap: 8px; }
    .channel-opt:hover { border-color: var(--primary); }
    .channel-opt input[type=radio] { accent-color: var(--primary); }
    .channel-opt.selected { border-color: var(--primary); background: #eef0fb; }

    .empty-state { text-align: center; padding: 60px 20px; color: #9ca3af; }
    .empty-state i { font-size: 48px; margin-bottom: 16px; opacity: 0.3; display: block; }

    /* Pastikan SweetAlert2 selalu tampil di atas semua modal */
    .swal2-container { z-index: 99999 !important; }

    /* KBLI Selector modal z-index lebih tinggi dari modal pendaftar */
    #kbliSelectorOverlay { z-index: 3000; }
</style>

{{-- Flash Messages --}}
@if(session('success'))
<div class="flash-alert flash-success"><i class="fas fa-check-circle"></i>{{ session('success') }}</div>
@endif
@if(session('error'))
<div class="flash-alert flash-error"><i class="fas fa-exclamation-circle"></i>{{ session('error') }}</div>
@endif

{{-- Stats Bar --}}
<div class="stats-bar">
    @php
        $all = $pendaftars->total();
        $statusCounts = \App\Models\Pendaftar::selectRaw('status, count(*) as total')->groupBy('status')->pluck('total','status');
        $stats = [
            ['label'=>'Total Pendaftar','count'=>$all,'icon'=>'fa-users','color'=>'#131D80','bg'=>'#eef0fb'],
            ['label'=>'Menunggu Verifikasi','count'=>$statusCounts['menunggu_verifikasi']??0,'icon'=>'fa-hourglass-half','color'=>'#b45309','bg'=>'#fff7e6'],
            ['label'=>'Menunggu Pembayaran','count'=>$statusCounts['menunggu_pembayaran']??0,'icon'=>'fa-credit-card','color'=>'#0369a1','bg'=>'#e0f2fe'],
            ['label'=>'Proses Cetak','count'=>$statusCounts['proses_cetak']??0,'icon'=>'fa-print','color'=>'#5b21b6','bg'=>'#ede9fe'],
            ['label'=>'Siap Diambil','count'=>$statusCounts['siap_diambil']??0,'icon'=>'fa-certificate','color'=>'#15803d','bg'=>'#dcfce7'],
        ];
    @endphp
    @foreach($stats as $s)
    <div class="stat-card">
        <div class="stat-icon" style="background:{{ $s['bg'] }}; color:{{ $s['color'] }}">
            <i class="fas {{ $s['icon'] }}"></i>
        </div>
        <div>
            <div class="stat-count">{{ $s['count'] }}</div>
            <div class="stat-label">{{ $s['label'] }}</div>
        </div>
    </div>
    @endforeach
</div>

{{-- Table Container --}}
<div class="table-container">
    {{-- Filters --}}
    <form method="GET" action="{{ route('master.pendaftar.index') }}" id="filterForm">
        <div class="filter-row">
            <div class="filter-group">
                <label class="filter-label">Cari</label>
                <input type="text" name="search" class="filter-input" placeholder="Nama perusahaan / kode..." value="{{ request('search') }}">
            </div>
            <div class="filter-group">
                <label class="filter-label">Status</label>
                <select name="status" class="filter-select" onchange="document.getElementById('filterForm').submit()">
                    <option value="">Semua Status</option>
                    <option value="menunggu_verifikasi" {{ request('status')=='menunggu_verifikasi'?'selected':'' }}>Menunggu Verifikasi</option>
                    <option value="menunggu_pembayaran" {{ request('status')=='menunggu_pembayaran'?'selected':'' }}>Menunggu Pembayaran</option>
                    <option value="proses_cetak" {{ request('status')=='proses_cetak'?'selected':'' }}>Proses Cetak</option>
                    <option value="siap_diambil" {{ request('status')=='siap_diambil'?'selected':'' }}>Siap Diambil</option>
                </select>
            </div>
            <div class="filter-group">
                <label class="filter-label">Bentuk Usaha</label>
                <select name="bentuk_usaha" class="filter-select" onchange="document.getElementById('filterForm').submit()">
                    <option value="">Semua</option>
                    @foreach(['PT','CV','UD','Firma','Koperasi','Yayasan','Lainnya'] as $b)
                    <option value="{{ $b }}" {{ request('bentuk_usaha')==$b?'selected':'' }}>{{ $b }}</option>
                    @endforeach
                </select>
            </div>
            <div class="filter-group">
                <label class="filter-label">Jenis Usaha</label>
                <select name="jenis_usaha_id" class="filter-select" onchange="document.getElementById('filterForm').submit()">
                    <option value="">Semua</option>
                    @foreach($jenisUsahas as $j)
                    <option value="{{ $j->id }}" {{ request('jenis_usaha_id')==$j->id?'selected':'' }}>{{ $j->nama }}</option>
                    @endforeach
                </select>
            </div>
            <div class="filter-group">
                <label class="filter-label">&nbsp;</label>
                <div style="display:flex;gap:6px">
                    <button type="submit" class="btn-add"><i class="fas fa-search"></i> Cari</button>
                    <a href="{{ route('master.pendaftar.index') }}" class="btn-add" style="background:#64748b"><i class="fas fa-undo"></i></a>
                    <button type="button" class="btn-add" onclick="openModal('add')"><i class="fas fa-plus"></i> Tambah</button>
                </div>
            </div>
        </div>
    </form>

    {{-- Table --}}
    <div class="scroll-wrapper">
        <div class="table-wrapper">
        <table>
            <thead>
                <tr>
                    <th>No</th>
                    <th>Kode</th>
                    <th>Bentuk Usaha</th>
                    <th>Nama Perusahaan</th>
                    <th>Jenis Usaha</th>
                    <th>KBLI</th>
                    <th>NPWP</th>
                    <th>NIB</th>
                    <th>Nama Lengkap</th>
                    <th>Email</th>
                    <th>Telepon</th>
                    <th>Karyawan</th>
                    <th>File</th>
                    <th>No. Sertifikat</th>
                    <th>Status</th>
                    <th>Bukti Bayar</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($pendaftars as $i => $p)
                <tr>
                    <td>{{ $pendaftars->firstItem() + $i }}</td>
                    <td><span class="kode-badge">{{ $p->kode }}</span></td>
                    <td>{{ $p->bentuk_usaha }}</td>
                    <td><strong>{{ $p->nama_perusahaan }}</strong></td>
                    <td>{{ $p->jenisUsaha?->nama ?? '-' }}</td>
                    <td>
                        @if($p->kbli)
                            <span style="font-size:11px;color:#5b21b6;background:#ede9fe;padding:3px 8px;border-radius:5px;display:inline-block">
                                <i class="fas fa-industry"></i> {{ $p->kbli->nama }}
                            </span>
                        @else
                            <span style="color:#9ca3af;font-size:12px">-</span>
                        @endif
                    </td>
                    <td>{{ $p->npwp ?: '-' }}</td>
                    <td>{{ $p->nib ?: '-' }}</td>
                    <td>{{ $p->nama_lengkap }}</td>
                    <td>{{ $p->email }}</td>
                    <td>{{ $p->telepon }}</td>
                    <td>{{ $p->jumlah_karyawan }}</td>
                    <td>
                        @php $fileCount = $p->files->count(); @endphp
                        <button type="button"
                            class="file-badge {{ $fileCount > 0 ? 'has-files' : '' }}"
                            onclick="openFileModal({{ $p->id }}, '{{ addslashes($p->nama_perusahaan) }}')"
                            title="Kelola File">
                            <i class="fas fa-paperclip"></i>
                            {{ $fileCount }}
                        </button>
                    </td>
                    <td>
                        @if($p->nomor_sertifikat)
                            <span class="kode-badge" style="background:#dcfce7;color:#15803d">
                                <i class="fas fa-certificate"></i> {{ $p->nomor_sertifikat }}
                            </span>
                        @else
                            <span style="color:#9ca3af;font-size:12px">-</span>
                        @endif
                    </td>
                    <td>
                        <span class="status-badge badge-{{ $p->status }}">
                            @php
                                $icn = match($p->status){
                                    'menunggu_verifikasi'=>'fa-hourglass-half',
                                    'menunggu_pembayaran'=>'fa-credit-card',
                                    'proses_cetak'=>'fa-print',
                                    'siap_diambil'=>'fa-certificate',
                                    default=>'fa-circle'
                                };
                            @endphp
                            <i class="fas {{ $icn }}"></i>
                            {{ $p->status_label }}
                        </span>
                    </td>
                    <td>
                        @if($p->bukti_bayar_path)
                            <a href="/storage/{{ $p->bukti_bayar_path }}" target="_blank"
                                style="display:inline-flex;align-items:center;gap:5px;padding:4px 10px;background:#dcfce7;color:#15803d;border-radius:8px;font-size:11px;font-weight:700;text-decoration:none"
                                title="{{ $p->bukti_bayar_original_name }}">
                                <i class="fas fa-file-image"></i> Lihat
                            </a>
                            @if($p->payment_status === 'menunggu_konfirmasi')
                                <span style="display:block;margin-top:4px;font-size:10px;color:#b45309;background:#fff7e6;padding:2px 6px;border-radius:4px">
                                    <i class="fas fa-clock"></i> Menunggu konfirmasi
                                </span>
                            @elseif($p->payment_status === 'paid')
                                <span style="display:block;margin-top:4px;font-size:10px;color:#15803d;background:#dcfce7;padding:2px 6px;border-radius:4px">
                                    <i class="fas fa-check-circle"></i> Terkonfirmasi
                                </span>
                            @endif
                        @else
                            <span style="color:#9ca3af;font-size:12px">-</span>
                        @endif
                    </td>
                    <td>
                        <div class="action-col">
                            {{-- Detail --}}
                            <button class="btn btn-detail" onclick='openDetail(@json($p->load("jenisUsaha", "kbli")))' title="Detail">
                                <i class="fas fa-eye"></i>
                            </button>

                            {{-- Edit --}}
                            <button class="btn btn-edit" onclick='openModal("edit", @json($p->load("jenisUsaha","kbli","kompetensis.kbli")))' title="Edit">
                                <i class="fas fa-edit"></i>
                            </button>

                            {{-- Ganti Status --}}
                            <div class="dropdown">
                                <button class="btn btn-status" onclick="toggleDD(event, {{ $p->id }}, '{{ $p->status }}', '{{ $p->nomor_sertifikat }}')" title="Ganti Status">
                                    <i class="fas fa-sync-alt"></i> Status
                                </button>
                            </div>

                            {{-- Download DOCX Sertifikat --}}
                            @if($p->status === 'siap_diambil' || $p->status === 'proses_cetak')
                            <a href="{{ route('master.sertifikat.generate-download', $p) }}" class="btn btn-pay" title="Download DOCX Sertifikat">
                                <i class="fas fa-file-word"></i> SBU
                            </a>
                            @endif

                            {{-- Hapus --}}
                            <button class="btn btn-delete" onclick="confirmDelete({{ $p->id }}, '{{ addslashes($p->nama_perusahaan) }}')" title="Hapus">
                                <i class="fas fa-trash"></i>
                            </button>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="17">
                        <div class="empty-state">
                            <i class="fas fa-building"></i>
                            Belum ada data pendaftar.
                            <div style="margin-top:12px">
                                <button class="btn-add" onclick="openModal('add')"><i class="fas fa-plus"></i> Tambah Pendaftar</button>
                            </div>
                        </div>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
        </div>{{-- end table-wrapper --}}
    </div>{{-- end scroll-wrapper --}}

    {{-- Pagination --}}
    <div class="pagination-wrap">
        {{ $pendaftars->links() }}
    </div>
</div>

{{-- ============================================================
     MODAL: TAMBAH / EDIT PENDAFTAR
============================================================ --}}
<div class="modal-overlay" id="modalOverlay">
    <div class="modal-box" style="max-width:800px">
        <div class="modal-title">
            <i class="fas fa-building"></i>
            <span id="modalTitle">Tambah Pendaftar</span>
        </div>
        <form id="pendaftarForm" method="POST" enctype="multipart/form-data">
            @csrf
            <input type="hidden" name="_method" id="formMethod" value="POST">
            <div class="form-grid">
                {{-- Nama Perusahaan --}}
                <div class="form-group form-full">
                    <label class="form-label">Nama Perusahaan <span class="req">*</span></label>
                    <input type="text" name="nama_perusahaan" id="f_nama_perusahaan" class="form-input" required maxlength="200">
                </div>

                {{-- Bentuk Usaha --}}
                <div class="form-group">
                    <label class="form-label">Bentuk Usaha <span class="req">*</span></label>
                    <select name="bentuk_usaha" id="f_bentuk_usaha" class="form-select" required>
                        @foreach(['PT','CV','UD','Firma','Koperasi','Yayasan','Lainnya'] as $b)
                        <option value="{{ $b }}">{{ $b }}</option>
                        @endforeach
                    </select>
                </div>

                {{-- Jenis Usaha --}}
                <div class="form-group">
                    <label class="form-label">Jenis Usaha</label>
                    <select name="jenis_usaha_id" id="f_jenis_usaha_id" class="form-select">
                        <option value="">-- Pilih Jenis Usaha --</option>
                        @foreach($jenisUsahas as $j)
                        <option value="{{ $j->id }}">{{ $j->nama }}</option>
                        @endforeach
                    </select>
                </div>

                {{-- KBLI Multi --}}
                <div class="form-group form-full">
                    <label class="form-label">KBLI / Bidang Kompetensi <span style="color:#9ca3af;font-weight:400">(maks 4)</span></label>
                    <input type="hidden" name="kbli_id" id="f_kbli_id">
                    <div id="kbliListContainer" style="display:flex;flex-direction:column;gap:6px;margin-bottom:8px"></div>
                    <button type="button" onclick="openKbliSelectorForList()"
                        id="btnTambahKbli"
                        style="padding:7px 14px;background:#eef0fb;color:var(--primary);border:1px dashed var(--primary);border-radius:8px;font-size:12px;font-weight:600;cursor:pointer;width:100%">
                        <i class="fas fa-plus"></i> Tambah Bidang KBLI
                    </button>
                </div>

                {{-- NPWP --}}
                <div class="form-group">
                    <label class="form-label">NPWP</label>
                    <input type="text" name="npwp" id="f_npwp" class="form-input" maxlength="30" placeholder="00.000.000.0-000.000">
                </div>

                {{-- NIB --}}
                <div class="form-group">
                    <label class="form-label">NIB</label>
                    <input type="text" name="nib" id="f_nib" class="form-input" maxlength="30">
                </div>

                {{-- Jumlah Karyawan --}}
                <div class="form-group">
                    <label class="form-label">Jumlah Karyawan <span class="req">*</span></label>
                    <select name="jumlah_karyawan" id="f_jumlah_karyawan" class="form-select" required>
                        @foreach(['1-5','5-10','10-50','50-100','100-500','>500'] as $k)
                        <option value="{{ $k }}">{{ $k }} orang</option>
                        @endforeach
                    </select>
                </div>

                <div style="grid-column:1/-1;border-top:1px solid #e2e8f0;padding-top:12px;font-size:12px;font-weight:700;color:var(--primary);text-transform:uppercase;letter-spacing:.5px">Data Pimpinan</div>

                {{-- Nama Lengkap --}}
                <div class="form-group">
                    <label class="form-label">Nama Lengkap <span class="req">*</span></label>
                    <input type="text" name="nama_lengkap" id="f_nama_lengkap" class="form-input" required>
                </div>

                {{-- Email --}}
                <div class="form-group">
                    <label class="form-label">Email <span class="req">*</span></label>
                    <input type="email" name="email" id="f_email" class="form-input" required>
                </div>

                {{-- Telp --}}
                <div class="form-group">
                    <label class="form-label">Telepon <span class="req">*</span></label>
                    <input type="text" name="telepon" id="f_telepon" class="form-input" required>
                </div>
                
                {{-- Password --}}
                <div class="form-group">
                    <label class="form-label">Password</label>
                    <input type="text" name="password" id="f_password" class="form-input" placeholder="Isi untuk mengubah password">
                </div>

                {{-- Catatan Admin --}}
                <div class="form-group form-full">
                    <label class="form-label">Catatan Admin</label>
                    <textarea name="catatan_admin" id="f_catatan_admin" class="form-textarea form-input" rows="2" placeholder="Catatan internal (tidak dikirim ke pendaftar)"></textarea>
                </div>

                <div style="grid-column:1/-1;border-top:1px solid #e2e8f0;padding-top:12px;font-size:12px;font-weight:700;color:var(--primary);text-transform:uppercase;letter-spacing:.5px">Data Tambahan</div>
                <div class="form-group">
                    <label class="form-label">NPWP Direktur Utama</label>
                    <input type="text" name="npwp_direktur" id="f_npwp_direktur" class="form-input" maxlength="20" placeholder="15-16 digit">
                </div>
                <div class="form-group">
                    <label class="form-label">Nomor KTAB KADIN</label>
                    <input type="text" name="nomor_ktab" id="f_nomor_ktab" class="form-input" maxlength="50" placeholder="Nomor KTAB Kadin">
                </div>
                <div class="form-group">
                    <label class="form-label">Status PMDN/PMA</label>
                    <select name="pmdn" id="f_pmdn" class="form-select">
                        <option value="">-- Pilih --</option>
                        <option value="PMDN">PMDN</option>
                        <option value="PMA">PMA</option>
                    </select>
                </div>
                <div class="form-group form-full">
                    <label class="form-label">Alamat Perusahaan</label>
                    <textarea name="alamat" id="f_alamat" class="form-textarea form-input" rows="2" placeholder="Jl. Nama Jalan No. X"></textarea>
                </div>
                <div class="form-group">
                    <label class="form-label">Kabupaten / Kota</label>
                    <select name="kabupaten_kota" id="f_kabupaten_kota" class="form-select">
                        <option value="">-- Pilih Kabupaten/Kota --</option>
                        @foreach(['Kota Semarang','Kota Solo','Kota Salatiga','Kota Magelang','Kota Tegal','Kota Pekalongan','Kab. Semarang','Kab. Kendal','Kab. Demak','Kab. Grobogan','Kab. Kudus','Kab. Jepara','Kab. Pati','Kab. Rembang','Kab. Blora','Kab. Boyolali','Kab. Klaten','Kab. Sukoharjo','Kab. Wonogiri','Kab. Karanganyar','Kab. Sragen','Kab. Magelang','Kab. Temanggung','Kab. Wonosobo','Kab. Purworejo','Kab. Kebumen','Kab. Cilacap','Kab. Banyumas','Kab. Purbalingga','Kab. Banjarnegara','Kab. Pekalongan','Kab. Batang','Kab. Pemalang','Kab. Tegal','Kab. Brebes'] as $kota)
                        <option value="{{ $kota }}">{{ $kota }}</option>
                        @endforeach
                    </select>
                </div>

                <div style="grid-column:1/-1;border-top:1px solid #e2e8f0;padding-top:12px;font-size:12px;font-weight:700;color:var(--primary);text-transform:uppercase;letter-spacing:.5px">Akta Pendirian</div>
                <div class="form-group"><label class="form-label">Nama Notaris</label><input type="text" name="akta_notaris" id="f_akta_notaris" class="form-input"></div>
                <div class="form-group"><label class="form-label">Nomor Akte</label><input type="text" name="akta_nomor" id="f_akta_nomor" class="form-input"></div>
                <div class="form-group"><label class="form-label">Tanggal Pendirian</label><input type="text" name="akta_tanggal" id="f_akta_tanggal" class="form-input" placeholder="DD/MM/YYYY"></div>

                <div style="grid-column:1/-1;border-top:1px solid #e2e8f0;padding-top:12px;font-size:12px;font-weight:700;color:var(--primary);text-transform:uppercase;letter-spacing:.5px">Akta Perubahan <span style="font-weight:400;text-transform:none;font-size:11px;color:#9ca3af">(jika ada)</span></div>
                <div class="form-group"><label class="form-label">Nama Notaris</label><input type="text" name="akta_perubahan_notaris" id="f_akta_perubahan_notaris" class="form-input"></div>
                <div class="form-group"><label class="form-label">Nomor Akte</label><input type="text" name="akta_perubahan_nomor" id="f_akta_perubahan_nomor" class="form-input"></div>
                <div class="form-group"><label class="form-label">Tanggal</label><input type="text" name="akta_perubahan_tanggal" id="f_akta_perubahan_tanggal" class="form-input" placeholder="DD/MM/YYYY"></div>

                <div style="grid-column:1/-1;border-top:1px solid #e2e8f0;padding-top:12px;font-size:12px;font-weight:700;color:var(--primary);text-transform:uppercase;letter-spacing:.5px">Pendaftaran & Legalitas Lainnya</div>
                <div class="form-group form-full"><label class="form-label">Pendaftaran di Pengadilan Negeri (Nomor/Tanggal)</label><input type="text" name="pn_nomor_tanggal" id="f_pn_nomor_tanggal" class="form-input" placeholder="No. 123 / 01-01-2020"></div>
                <div class="form-group form-full"><label class="form-label">Pengesahan Menteri Kehakiman RI (Nomor/Tanggal)</label><input type="text" name="kehakiman_nomor_tanggal" id="f_kehakiman_nomor_tanggal" class="form-input" placeholder="No. AHU-123 / 01-01-2020"></div>
                <div class="form-group"><label class="form-label">Berita Negara Nomor</label><input type="text" name="berita_negara_nomor" id="f_berita_negara_nomor" class="form-input"></div>
                <div class="form-group"><label class="form-label">Berita Negara Tanggal</label><input type="text" name="berita_negara_tanggal" id="f_berita_negara_tanggal" class="form-input" placeholder="DD/MM/YYYY"></div>
                <div class="form-group"><label class="form-label">PMDN/PMA Nomor Ijin</label><input type="text" name="pmdn_nomor_ijin" id="f_pmdn_nomor_ijin" class="form-input"></div>
                <div class="form-group"><label class="form-label">PMDN/PMA Tanggal Ijin</label><input type="text" name="pmdn_tanggal_ijin" id="f_pmdn_tanggal_ijin" class="form-input" placeholder="DD/MM/YYYY"></div>
                <div class="form-group"><label class="form-label">Surat Usaha Perdagangan Nomor Ijin</label><input type="text" name="sup_nomor_ijin" id="f_sup_nomor_ijin" class="form-input"></div>
                <div class="form-group"><label class="form-label">Surat Usaha Perdagangan Tanggal Ijin</label><input type="text" name="sup_tanggal_ijin" id="f_sup_tanggal_ijin" class="form-input" placeholder="DD/MM/YYYY"></div>
                <div class="form-group"><label class="form-label">Surat Ijin Khusus Sektoral Nomor</label><input type="text" name="siks_nomor_ijin" id="f_siks_nomor_ijin" class="form-input"></div>
                <div class="form-group"><label class="form-label">Surat Ijin Khusus Sektoral Tanggal</label><input type="text" name="siks_tanggal_ijin" id="f_siks_tanggal_ijin" class="form-input" placeholder="DD/MM/YYYY"></div>

                <div style="grid-column:1/-1;border-top:1px solid #e2e8f0;padding-top:12px;font-size:12px;font-weight:700;color:var(--primary);text-transform:uppercase;letter-spacing:.5px">Kemampuan Permodalan</div>
                <div class="form-group"><label class="form-label">Modal Statuta</label><input type="text" name="modal_statuta" id="f_modal_statuta" class="form-input" placeholder="Rp 0"></div>
                <div class="form-group"><label class="form-label">Modal Dasar</label><input type="text" name="modal_dasar" id="f_modal_dasar" class="form-input" placeholder="Rp 0"></div>
                <div class="form-group"><label class="form-label">Modal Ditempatkan</label><input type="text" name="modal_ditempatkan" id="f_modal_ditempatkan" class="form-input" placeholder="Rp 0"></div>
                <div class="form-group"><label class="form-label">Modal Non-Ekuitas</label><input type="text" name="modal_non_ekuitas" id="f_modal_non_ekuitas" class="form-input" placeholder="Rp 0"></div>
                <div class="form-group"><label class="form-label">Kemampuan Keuangan</label><input type="text" name="kemampuan_keuangan" id="f_kemampuan_keuangan" class="form-input" placeholder="Rp 0"></div>
                <div class="form-group"><label class="form-label">Surat Dukungan Bank</label><input type="text" name="surat_dukungan_bank" id="f_surat_dukungan_bank" class="form-input"></div>

                <div style="grid-column:1/-1;border-top:1px solid #e2e8f0;padding-top:12px;font-size:12px;font-weight:700;color:var(--primary);text-transform:uppercase;letter-spacing:.5px">Referensi Proyek</div>
                <div class="form-group"><label class="form-label">Nilai Proyek Tertinggi 5 Tahun Terakhir</label><input type="text" name="nilai_proyek" id="f_nilai_proyek" class="form-input" placeholder="Rp 0"></div>
                <div class="form-group"><label class="form-label">Omset Tahunan Tertinggi 5 Tahun Terakhir</label><input type="text" name="omset_tahunan" id="f_omset_tahunan" class="form-input" placeholder="Rp 0"></div>

                {{-- Upload File (hanya saat tambah) --}}
                <div class="form-full" id="fileUploadSection" style="display:none">
                    <div style="border-top:1px solid #e2e8f0;padding-top:12px;font-size:12px;font-weight:700;color:var(--primary);text-transform:uppercase;letter-spacing:.5px;margin-bottom:10px">
                        <i class="fas fa-paperclip"></i> Upload File Dokumen
                    </div>
                    <div id="fileInputList">
                        <div class="file-upload-row" style="display:grid;grid-template-columns:1fr 1.5fr auto;gap:8px;margin-bottom:8px;align-items:center">
                            <input type="text" name="file_labels[]" class="form-input" placeholder="Label (cth: KTP Pimpinan)">
                            <input type="file" name="files[]" class="form-input" style="padding:5px" accept=".pdf,.jpg,.jpeg,.png,.doc,.docx,.xls,.xlsx">
                            <button type="button" onclick="removeFileRow(this)" style="padding:6px 10px;background:#fee2e2;color:#dc2626;border:none;border-radius:6px;cursor:pointer"><i class="fas fa-times"></i></button>
                        </div>
                    </div>
                    <button type="button" onclick="addFileRow()" style="margin-top:4px;padding:7px 14px;background:#f1f5f9;color:#475569;border:none;border-radius:7px;font-size:12px;font-weight:600;cursor:pointer">
                        <i class="fas fa-plus"></i> Tambah File
                    </button>
                    <p style="font-size:11px;color:#9ca3af;margin-top:6px">Format: PDF, JPG, PNG, DOC, XLS — Maks 10 MB per file</p>
                </div>
            </div>

            <div class="modal-actions">
                <button type="button" class="btn-cancel" onclick="closeModal()">Batal</button>
                <button type="submit" class="btn-save"><i class="fas fa-save"></i> Simpan</button>
            </div>
        </form>
    </div>
</div>

{{-- ============================================================
     MODAL: DETAIL PENDAFTAR
============================================================ --}}
<div class="modal-overlay" id="detailOverlay">
    <div class="modal-box" style="max-width:680px">
        <div class="modal-title">
            <i class="fas fa-building"></i>
            <span>Detail Pendaftar</span>
            <button onclick="closeDetail()" style="margin-left:auto;background:none;border:none;font-size:18px;cursor:pointer;color:#64748b">✕</button>
        </div>
        <div class="detail-grid" id="detailContent"></div>
    </div>
</div>

{{-- Global floating status dropdown (fixed position, escapes any overflow) --}}
<div id="statusFloatingMenu"></div>

{{-- ============================================================
     MODAL: KELOLA FILE PENDAFTAR
============================================================ --}}
<div class="modal-overlay" id="fileModalOverlay">
    <div class="modal-box" style="max-width:660px">
        <div class="modal-title">
            <i class="fas fa-paperclip"></i>
            <span>File Dokumen — <span id="fileModalCompany">-</span></span>
            <button onclick="closeFileModal()" style="margin-left:auto;background:none;border:none;font-size:18px;cursor:pointer;color:#64748b">✕</button>
        </div>

        {{-- Daftar file yang sudah ada --}}
        <div id="fileListContainer">
            <div style="text-align:center;padding:30px;color:#9ca3af"><i class="fas fa-spinner fa-spin"></i> Memuat...</div>
        </div>

        {{-- Form upload file baru --}}
        <div style="border-top:1px solid #e2e8f0;margin-top:16px;padding-top:16px">
            <div style="font-size:12px;font-weight:700;color:var(--primary);text-transform:uppercase;letter-spacing:.5px;margin-bottom:10px">
                <i class="fas fa-upload"></i> Upload File Baru
            </div>
            <form id="fileUploadForm" method="POST" enctype="multipart/form-data">
                @csrf
                <div style="display:grid;grid-template-columns:1fr 1.6fr auto;gap:8px;align-items:center">
                    <input type="text" name="label" id="fileUploadLabel" class="form-input" placeholder="Label dokumen" required maxlength="100">
                    <input type="file" name="file" id="fileUploadInput" class="form-input" style="padding:5px"
                        accept=".pdf,.jpg,.jpeg,.png,.doc,.docx,.xls,.xlsx" required>
                    <button type="submit" class="btn-save" style="white-space:nowrap;padding:8px 14px">
                        <i class="fas fa-upload"></i> Upload
                    </button>
                </div>
                <p style="font-size:11px;color:#9ca3af;margin-top:6px">Format: PDF, JPG, PNG, DOC, XLS — Maks 10 MB</p>
            </form>
        </div>
    </div>
</div>

{{-- Hidden forms --}}
<form id="deleteForm" method="POST" style="display:none">@csrf @method('DELETE')</form>
<form id="statusForm" method="POST" style="display:none">@csrf <input type="hidden" name="status" id="statusValue"></form>
<form id="fileDeleteForm" method="POST" style="display:none">@csrf @method('DELETE')</form>

{{-- ============================================================
     MODAL: KBLI SELECTOR
============================================================ --}}
<div class="modal-overlay" id="kbliSelectorOverlay">
    <div class="modal-box" style="max-width:700px">
        <div class="modal-title">
            <i class="fas fa-industry"></i>
            <span>Pilih KBLI</span>
            <button onclick="closeKbliSelector()" style="margin-left:auto;background:none;border:none;font-size:18px;cursor:pointer;color:#64748b">✕</button>
        </div>
        
        <div id="kbliSelectorContent" style="min-height:300px">
            <div style="text-align:center;padding:40px;color:#9ca3af">
                <i class="fas fa-spinner fa-spin" style="font-size:32px;margin-bottom:12px"></i>
                <p>Memuat data KBLI...</p>
            </div>
        </div>
    </div>
</div>

{{-- MODAL: PREVIEW PDF SERTIFIKAT --}}
<div class="modal-overlay" id="pdfPreviewOverlay">
    <div class="modal-box" style="max-width:800px">
        <div class="modal-title">
            <i class="fas fa-file-pdf" style="color:#7c3aed"></i>
            <span>PDF Sertifikat — <span id="pdfPreviewCompany"></span></span>
            <button onclick="closePdfPreview()" style="margin-left:auto;background:none;border:none;font-size:18px;cursor:pointer;color:#64748b">✕</button>
        </div>
        <div style="margin-bottom:16px">
            <iframe id="pdfPreviewFrame" src="" style="width:100%;height:500px;border:1px solid #e2e8f0;border-radius:8px"></iframe>
        </div>
        <div style="display:flex;justify-content:space-between;align-items:center">
            <a id="pdfDownloadLink" href="#" target="_blank" class="btn-save" style="text-decoration:none">
                <i class="fas fa-download"></i> Download PDF
            </a>
            <button onclick="closePdfPreviewAndUpload()" style="padding:9px 18px;background:#7c3aed;color:white;border:none;border-radius:8px;font-size:13px;font-weight:600;cursor:pointer">
                <i class="fas fa-sync-alt"></i> Ganti PDF
            </button>
        </div>
    </div>
</div>

{{-- MODAL: UPLOAD PDF SERTIFIKAT --}}
<div class="modal-overlay" id="uploadPdfOverlay">
    <div class="modal-box" style="max-width:500px">
        <div class="modal-title">
            <i class="fas fa-file-pdf" style="color:#7c3aed"></i>
            <span>Upload PDF Sertifikat</span>
            <button onclick="closeUploadPdf()" style="margin-left:auto;background:none;border:none;font-size:18px;cursor:pointer;color:#64748b">✕</button>
        </div>
        <p style="font-size:13px;color:#64748b;margin-bottom:16px" id="uploadPdfCompany"></p>
        <form id="uploadPdfForm" method="POST" enctype="multipart/form-data">
            @csrf
            <div style="margin-bottom:16px">
                <label style="display:block;font-size:12px;font-weight:700;color:#4a5568;margin-bottom:6px">File PDF Sertifikat <span style="color:#dc2626">*</span></label>
                <input type="file" name="sertifikat_pdf" id="sertifikatPdfInput" class="form-input" accept=".pdf" style="padding:6px;cursor:pointer" required>
                <p style="font-size:11px;color:#9ca3af;margin-top:4px">Format: PDF — Maks 10 MB</p>
            </div>
            <div class="modal-actions">
                <button type="button" class="btn-cancel" onclick="closeUploadPdf()">Batal</button>
                <button type="submit" class="btn-save" style="background:#7c3aed">
                    <i class="fas fa-upload"></i> Upload PDF
                </button>
            </div>
        </form>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.all.min.js"></script>
<script>
const BASE = '{{ url("master/pendaftar") }}';

// ---- Dropdown Status (fixed floating panel) ----
const floatingMenu = document.getElementById('statusFloatingMenu');
let activeBtn = null;

function toggleDD(e, pendaftarId, currentStatus, nomorSertifikat) {
    e.stopPropagation();
    const btn = e.currentTarget;

    // If same button clicked again → close
    if (activeBtn === btn && floatingMenu.classList.contains('show')) {
        floatingMenu.classList.remove('show');
        activeBtn = null;
        return;
    }

    activeBtn = btn;

    // Build menu items
    const statusList = [
        { value: 'menunggu_verifikasi', icon: 'fa-hourglass-half', label: 'Menunggu Verifikasi' },
        { value: 'menunggu_pembayaran', icon: 'fa-credit-card',    label: 'Sudah Verifikasi, Menunggu Pembayaran' },
        { value: 'proses_cetak',        icon: 'fa-print',          label: 'Proses Cetak Sertifikat' },
        { value: 'siap_diambil',        icon: 'fa-certificate',    label: 'Sertifikat Siap Diambil' },
    ];

    floatingMenu.innerHTML = statusList.map(s => `
        <button class="dropdown-item ${s.value === currentStatus ? 'active-status' : ''}"
            onclick="changeStatus(${pendaftarId}, '${s.value}', '${s.label}', '${nomorSertifikat || ''}')">
            <i class="fas ${s.icon}"></i>
            ${s.label}
            ${s.value === currentStatus ? '<i class="fas fa-check" style="margin-left:auto"></i>' : ''}
        </button>
    `).join('');

    // Position below the button
    const rect = btn.getBoundingClientRect();
    const menuW = 250;
    let left = rect.right - menuW;
    if (left < 8) left = 8;
    let top = rect.bottom + 4;

    // Flip up if not enough space below
    const estHeight = statusList.length * 44;
    if (top + estHeight > window.innerHeight - 8) {
        top = rect.top - estHeight - 4;
    }

    floatingMenu.style.top  = top + 'px';
    floatingMenu.style.left = left + 'px';
    floatingMenu.style.minWidth = menuW + 'px';
    floatingMenu.classList.add('show');
}

// Close when clicking outside
document.addEventListener('click', e => {
    if (!floatingMenu.contains(e.target) && e.target !== activeBtn) {
        floatingMenu.classList.remove('show');
        activeBtn = null;
    }
});

// Reposition on scroll
window.addEventListener('scroll', () => floatingMenu.classList.remove('show'), true);

// ---- Change Status ----
function changeStatus(id, status, label, currentNomorSertifikat) {
    floatingMenu.classList.remove('show');
    activeBtn = null;

    const statusColors = {
        menunggu_verifikasi: '#b45309',
        menunggu_pembayaran: '#0369a1',
        proses_cetak:        '#5b21b6',
        siap_diambil:        '#15803d',
    };
    const statusIcons = {
        menunggu_verifikasi: 'fa-hourglass-half',
        menunggu_pembayaran: 'fa-credit-card',
        proses_cetak:        'fa-print',
        siap_diambil:        'fa-certificate',
    };

    // Jika status adalah menunggu_pembayaran, minta input nominal
    if (status === 'menunggu_pembayaran') {
        Swal.fire({
            title: 'Ubah Status ke Menunggu Pembayaran',
            html: `<div style="text-align:left">
                <div style="display:inline-flex;align-items:center;gap:10px;background:#f8fafc;border:1px solid #e2e8f0;border-radius:10px;padding:10px 18px;font-size:14px;font-weight:700;color:${statusColors[status]};margin-bottom:16px">
                    <i class="fas ${statusIcons[status]}"></i>
                    ${label}
                </div>
                <div style="margin-top:16px">
                    <label style="display:block;font-size:12px;font-weight:700;color:#4a5568;margin-bottom:6px">
                        Nominal Pembayaran (Rp) <span style="color:#dc2626">*</span>
                    </label>
                    <input type="number" id="nominalPembayaran" class="swal2-input" placeholder="500000" min="10000" style="width:100%;padding:10px;border:1px solid #e2e8f0;border-radius:8px;font-size:13px;margin:0">
                    <p style="font-size:11px;color:#9ca3af;margin-top:6px">Minimal Rp 10.000 - User akan melakukan pembayaran melalui halaman cek status</p>
                </div>
                <p style="margin-top:14px;font-size:13px;color:#64748b">📧 Email notifikasi akan dikirim otomatis ke pendaftar.</p>
            </div>`,
            icon: 'question',
            showCancelButton: true,
            confirmButtonColor: '#131D80',
            cancelButtonColor: '#64748b',
            confirmButtonText: '<i class="fas fa-check"></i> Ya, Ubah Status',
            cancelButtonText: 'Batal',
            reverseButtons: true,
            showLoaderOnConfirm: true,
            preConfirm: () => {
                const nominal = document.getElementById('nominalPembayaran').value.trim();
                
                if (!nominal) {
                    Swal.showValidationMessage('Nominal pembayaran wajib diisi');
                    return false;
                }
                
                if (parseInt(nominal) < 10000) {
                    Swal.showValidationMessage('Nominal minimal Rp 10.000');
                    return false;
                }

                return { nominal };
            },
            allowOutsideClick: () => !Swal.isLoading()
        }).then(result => {
            if (result.isConfirmed) {
                const form = document.getElementById('statusForm');
                form.action = BASE + '/' + id + '/status';
                document.getElementById('statusValue').value = status;
                
                // Tambahkan input hidden untuk nominal pembayaran
                let nominalInput = document.getElementById('nominalPembayaranInput');
                if (!nominalInput) {
                    nominalInput = document.createElement('input');
                    nominalInput.type = 'hidden';
                    nominalInput.name = 'nominal_pembayaran';
                    nominalInput.id = 'nominalPembayaranInput';
                    form.appendChild(nominalInput);
                }
                nominalInput.value = result.value.nominal;
                
                // Hapus input nomor sertifikat jika ada
                const nomorInput = document.getElementById('nomorSertifikatInput');
                if (nomorInput) {
                    nomorInput.remove();
                }
                
                form.submit();
            }
        });
    }
    // Jika status adalah proses_cetak, minta input nomor sertifikat
    else if (status === 'proses_cetak') {
        Swal.fire({
            title: 'Ubah Status ke Proses Cetak',
            html: `<div style="text-align:left">
                <div style="display:inline-flex;align-items:center;gap:10px;background:#f8fafc;border:1px solid #e2e8f0;border-radius:10px;padding:10px 18px;font-size:14px;font-weight:700;color:${statusColors[status]};margin-bottom:16px">
                    <i class="fas ${statusIcons[status]}"></i>
                    ${label}
                </div>
                <div style="margin-top:16px">
                    <label style="display:block;font-size:12px;font-weight:700;color:#4a5568;margin-bottom:6px">
                        Nomor Sertifikat <span style="color:#dc2626">*</span>
                    </label>
                    <select id="nomorSertifikat" class="swal2-input" style="width:100%;padding:10px;border:1px solid #e2e8f0;border-radius:8px;font-size:13px;margin:0">
                        <option value="">Memuat stok nomor...</option>
                    </select>
                    <p style="font-size:11px;color:#9ca3af;margin-top:6px">Pilih dari stok nomor yang tersedia</p>
                </div>
                <p style="margin-top:14px;font-size:13px;color:#64748b">📧 Email notifikasi akan dikirim otomatis ke pendaftar.</p>
            </div>`,
            icon: 'question',
            showCancelButton: true,
            confirmButtonColor: '#131D80',
            cancelButtonColor: '#64748b',
            confirmButtonText: '<i class="fas fa-check"></i> Ya, Ubah Status',
            cancelButtonText: 'Batal',
            reverseButtons: true,
            showLoaderOnConfirm: true,
            preConfirm: async () => {
                const nomorSertifikat = document.getElementById('nomorSertifikat').value.trim();
                if (!nomorSertifikat) {
                    Swal.showValidationMessage('Pilih nomor sertifikat terlebih dahulu');
                    return false;
                }
                return { nomorSertifikat };
            },
            allowOutsideClick: () => !Swal.isLoading(),
            didOpen: () => { loadStokNomor(); }
        }).then(result => {
            if (result.isConfirmed) {
                const form = document.getElementById('statusForm');
                form.action = BASE + '/' + id + '/status';
                document.getElementById('statusValue').value = status;
                
                let nomorInput = document.getElementById('nomorSertifikatInput');
                if (!nomorInput) {
                    nomorInput = document.createElement('input');
                    nomorInput.type = 'hidden';
                    nomorInput.name = 'nomor_sertifikat';
                    nomorInput.id = 'nomorSertifikatInput';
                    form.appendChild(nomorInput);
                }
                nomorInput.value = result.value.nomorSertifikat;
                
                // Hapus input nominal pembayaran jika ada
                const nominalInput = document.getElementById('nominalPembayaranInput');
                if (nominalInput) {
                    nominalInput.remove();
                }
                
                form.submit();
            }
        });
    }
    // Jika status adalah siap_diambil, cek apakah nomor sertifikat sudah ada
    else if (status === 'siap_diambil') {
        // Cek apakah nomor sertifikat sudah ada
        if (!currentNomorSertifikat) {
            Swal.fire({
                title: 'Nomor Sertifikat Belum Ada',
                html: `<div style="text-align:center">
                    <p style="font-size:14px;color:#dc2626;margin-bottom:12px">⚠️ Nomor sertifikat belum diisi!</p>
                    <p style="font-size:13px;color:#64748b">Harap ubah status ke <strong>"Proses Cetak"</strong> terlebih dahulu untuk mengisi nomor sertifikat.</p>
                </div>`,
                icon: 'error',
                confirmButtonColor: '#131D80',
                confirmButtonText: 'OK'
            });
            return;
        }
        
        // Jika nomor sertifikat sudah ada, langsung konfirmasi ubah status
        Swal.fire({
            title: 'Ubah Status ke Siap Diambil?',
            html: `<div style="text-align:center">
                <div style="display:inline-flex;align-items:center;gap:10px;background:#f8fafc;border:1px solid #e2e8f0;border-radius:10px;padding:10px 18px;font-size:14px;font-weight:700;color:${statusColors[status]};margin-bottom:12px">
                    <i class="fas ${statusIcons[status]}"></i>
                    ${label}
                </div>
                <div style="background:#f0fdf4;border:1px solid #86efac;border-radius:8px;padding:12px;margin-top:12px">
                    <p style="font-size:12px;color:#15803d;margin:0">
                        <i class="fas fa-check-circle"></i> Nomor Sertifikat: <strong>${currentNomorSertifikat}</strong>
                    </p>
                </div>
                <p style="margin-top:14px;font-size:13px;color:#64748b">📧 Email notifikasi akan dikirim otomatis ke pendaftar.</p>
            </div>`,
            icon: 'question',
            showCancelButton: true,
            confirmButtonColor: '#131D80',
            cancelButtonColor: '#64748b',
            confirmButtonText: '<i class="fas fa-check"></i> Ya, Ubah Status',
            cancelButtonText: 'Batal',
            reverseButtons: true,
        }).then(result => {
            if (result.isConfirmed) {
                const form = document.getElementById('statusForm');
                form.action = BASE + '/' + id + '/status';
                document.getElementById('statusValue').value = status;
                
                // Hapus input nomor sertifikat dan nominal jika ada
                const nomorInput = document.getElementById('nomorSertifikatInput');
                if (nomorInput) {
                    nomorInput.remove();
                }
                const nominalInput = document.getElementById('nominalPembayaranInput');
                if (nominalInput) {
                    nominalInput.remove();
                }
                
                form.submit();
            }
        });
    } else {
        // Status lainnya, tidak perlu input tambahan
        Swal.fire({
            title: 'Ubah Status Pendaftar?',
            html: `<div style="text-align:center">
                <div style="display:inline-flex;align-items:center;gap:10px;background:#f8fafc;border:1px solid #e2e8f0;border-radius:10px;padding:10px 18px;font-size:14px;font-weight:700;color:${statusColors[status] ?? '#131D80'}">
                    <i class="fas ${statusIcons[status] ?? 'fa-circle'}"></i>
                    ${label}
                </div>
                <p style="margin-top:14px;font-size:13px;color:#64748b">📧 Email notifikasi akan dikirim otomatis ke pendaftar.</p>
            </div>`,
            icon: 'question',
            showCancelButton: true,
            confirmButtonColor: '#131D80',
            cancelButtonColor: '#64748b',
            confirmButtonText: '<i class="fas fa-check"></i> Ya, Ubah Status',
            cancelButtonText: 'Batal',
            reverseButtons: true,
        }).then(result => {
            if (result.isConfirmed) {
                const form = document.getElementById('statusForm');
                form.action = BASE + '/' + id + '/status';
                document.getElementById('statusValue').value = status;
                
                // Hapus input nomor sertifikat dan nominal jika ada
                const nomorInput = document.getElementById('nomorSertifikatInput');
                if (nomorInput) {
                    nomorInput.remove();
                }
                const nominalInput = document.getElementById('nominalPembayaranInput');
                if (nominalInput) {
                    nominalInput.remove();
                }
                
                form.submit();
            }
        });
    }
}

// ---- Delete ----
function confirmDelete(id, nama) {
    Swal.fire({
        title: 'Hapus Pendaftar?',
        html: `<p style="font-size:14px;color:#374151">Anda akan menghapus data:</p>
               <strong style="font-size:15px;color:#dc2626">${nama}</strong>
               <p style="margin-top:10px;font-size:13px;color:#9ca3af">Tindakan ini tidak dapat dibatalkan.</p>`,
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#dc2626',
        cancelButtonColor: '#64748b',
        confirmButtonText: '<i class="fas fa-trash"></i> Ya, Hapus',
        cancelButtonText: 'Batal',
        reverseButtons: true,
    }).then(result => {
        if (result.isConfirmed) {
            const form = document.getElementById('deleteForm');
            form.action = BASE + '/' + id;
            form.submit();
        }
    });
}

// ---- Modal Tambah/Edit ----
function openModal(mode, data = null) {
    const overlay = document.getElementById('modalOverlay');
    const form    = document.getElementById('pendaftarForm');
    const fields  = ['nama_perusahaan','bentuk_usaha','jenis_usaha_id','npwp','nib','jumlah_karyawan',
                     'nama_lengkap','email','telepon','password','catatan_admin','nomor_ktab',
                     'npwp_direktur','pmdn','alamat','kabupaten_kota',
                     'akta_notaris','akta_nomor','akta_tanggal',
                     'akta_perubahan_notaris','akta_perubahan_nomor','akta_perubahan_tanggal',
                     'modal_statuta','modal_dasar','modal_ditempatkan','modal_non_ekuitas',
                     'kemampuan_keuangan','surat_dukungan_bank','nilai_proyek','omset_tahunan',
                     'pn_nomor_tanggal','kehakiman_nomor_tanggal','berita_negara_nomor','berita_negara_tanggal',
                     'pmdn_nomor_ijin','pmdn_tanggal_ijin','sup_nomor_ijin','sup_tanggal_ijin',
                     'siks_nomor_ijin','siks_tanggal_ijin','modal_dasar','modal_ditempatkan'];
    const fileSection = document.getElementById('fileUploadSection');

    if (mode === 'add') {
        document.getElementById('modalTitle').textContent = 'Tambah Pendaftar';
        form.action = BASE;
        document.getElementById('formMethod').value = 'POST';
        fields.forEach(f => {
            const el = document.getElementById('f_' + f);
            if (el) el.value = '';
        });
        // Reset KBLI list
        kbliEditList = [];
        document.getElementById('f_kbli_id').value = '';
        renderKbliList();
        // Tampilkan seksi upload file
        fileSection.style.display = 'block';
        // Reset file rows ke 1 baris kosong
        document.getElementById('fileInputList').innerHTML = `
            <div class="file-upload-row" style="display:grid;grid-template-columns:1fr 1.5fr auto;gap:8px;margin-bottom:8px;align-items:center">
                <input type="text" name="file_labels[]" class="form-input" placeholder="Label (cth: KTP Pimpinan)">
                <input type="file" name="files[]" class="form-input" style="padding:5px" accept=".pdf,.jpg,.jpeg,.png,.doc,.docx,.xls,.xlsx">
                <button type="button" onclick="removeFileRow(this)" style="padding:6px 10px;background:#fee2e2;color:#dc2626;border:none;border-radius:6px;cursor:pointer"><i class="fas fa-times"></i></button>
            </div>`;
    } else {
        document.getElementById('modalTitle').textContent = 'Edit Pendaftar';
        form.action = BASE + '/' + data.id;
        document.getElementById('formMethod').value = 'PUT';
        fields.forEach(f => {
            const el = document.getElementById('f_' + f);
            if (el) el.value = data[f] ?? '';
        });
        // Set KBLI list
        kbliEditList = [];
        if (data.kompetensis && data.kompetensis.length > 0) {
            data.kompetensis.forEach(k => {
                if (k.kbli_id) kbliEditList.push({ id: k.kbli_id, nama: k.kbli?.nama ?? 'KBLI #' + k.kbli_id });
            });
        } else if (data.kbli_id) {
            kbliEditList.push({ id: data.kbli_id, nama: data.kbli?.nama ?? 'KBLI #' + data.kbli_id });
        }
        document.getElementById('f_kbli_id').value = kbliEditList[0]?.id ?? '';
        renderKbliList();
        // Sembunyikan seksi upload file pada mode edit (gunakan modal file terpisah)
        fileSection.style.display = 'none';
    }

    overlay.classList.add('show');
    setTimeout(() => document.getElementById('f_nama_perusahaan').focus(), 100);
}

function closeModal() {
    document.getElementById('modalOverlay').classList.remove('show');
}

function addFileRow() {
    const list = document.getElementById('fileInputList');
    const row = document.createElement('div');
    row.className = 'file-upload-row';
    row.style.cssText = 'display:grid;grid-template-columns:1fr 1.5fr auto;gap:8px;margin-bottom:8px;align-items:center';
    row.innerHTML = `
        <input type="text" name="file_labels[]" class="form-input" placeholder="Label (cth: NPWP)">
        <input type="file" name="files[]" class="form-input" style="padding:5px" accept=".pdf,.jpg,.jpeg,.png,.doc,.docx,.xls,.xlsx">
        <button type="button" onclick="removeFileRow(this)" style="padding:6px 10px;background:#fee2e2;color:#dc2626;border:none;border-radius:6px;cursor:pointer"><i class="fas fa-times"></i></button>`;
    list.appendChild(row);
}

function removeFileRow(btn) {
    const list = document.getElementById('fileInputList');
    if (list.children.length <= 1) {
        // Kosongkan saja jika hanya 1 baris
        btn.closest('.file-upload-row').querySelectorAll('input').forEach(i => i.value = '');
        return;
    }
    btn.closest('.file-upload-row').remove();
}

// ---- File Modal ----
let currentFileModalPendaftarId = null;

function openFileModal(pendaftarId, company) {
    currentFileModalPendaftarId = pendaftarId;
    document.getElementById('fileModalCompany').textContent = company;
    document.getElementById('fileUploadForm').action = BASE + '/' + pendaftarId + '/files';
    document.getElementById('fileUploadLabel').value = '';
    document.getElementById('fileUploadInput').value = '';
    loadFileList(pendaftarId);
    document.getElementById('fileModalOverlay').classList.add('show');
}

function closeFileModal() {
    document.getElementById('fileModalOverlay').classList.remove('show');
    currentFileModalPendaftarId = null;
}

document.getElementById('fileModalOverlay').addEventListener('click', function(e) {
    if (e.target === this) closeFileModal();
});

function fileIcon(mime) {
    if (!mime) return '📄';
    if (mime === 'application/pdf') return '📕';
    if (mime.startsWith('image/')) return '🖼️';
    if (mime.includes('word') || mime.includes('document')) return '📝';
    if (mime.includes('excel') || mime.includes('sheet')) return '📊';
    return '📄';
}

function formatBytes(bytes) {
    if (!bytes) return '-';
    if (bytes >= 1048576) return (bytes / 1048576).toFixed(1) + ' MB';
    if (bytes >= 1024) return Math.round(bytes / 1024) + ' KB';
    return bytes + ' B';
}

function loadFileList(pendaftarId) {
    const container = document.getElementById('fileListContainer');
    container.innerHTML = '<div style="text-align:center;padding:24px;color:#9ca3af"><i class="fas fa-spinner fa-spin"></i> Memuat...</div>';

    fetch(BASE + '/' + pendaftarId + '/files', {
        headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' }
    })
    .then(r => r.json())
    .then(files => {
        if (!files.length) {
            container.innerHTML = '<div style="text-align:center;padding:24px;color:#9ca3af"><i class="fas fa-folder-open" style="font-size:32px;display:block;margin-bottom:8px;opacity:0.3"></i>Belum ada file dokumen.</div>';
            return;
        }
        container.innerHTML = '<div class="file-list">' + files.map(f => `
            <div class="file-item">
                <div class="file-item-icon">${fileIcon(f.mime_type)}</div>
                <div class="file-item-info">
                    <div class="file-item-label">${escHtml(f.label)}</div>
                    <div class="file-item-name" title="${escHtml(f.original_name)}">${escHtml(f.original_name)}</div>
                    <div class="file-item-size">${formatBytes(f.size)}</div>
                </div>
                <div class="file-item-actions">
                    <a href="/storage/${f.file_path}" target="_blank" class="btn-file-dl" title="Download">
                        <i class="fas fa-download"></i>
                    </a>
                    <button class="btn-file-del" onclick="deleteFile(${f.id})" title="Hapus">
                        <i class="fas fa-trash"></i>
                    </button>
                </div>
            </div>`).join('') + '</div>';
    })
    .catch(() => {
        container.innerHTML = '<div style="color:#dc2626;padding:16px">Gagal memuat daftar file.</div>';
    });
}

function deleteFile(fileId) {
    Swal.fire({
        title: 'Hapus file ini?',
        text: 'File akan dihapus permanen.',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#dc2626',
        cancelButtonColor: '#64748b',
        confirmButtonText: '<i class="fas fa-trash"></i> Hapus',
        cancelButtonText: 'Batal',
    }).then(result => {
        if (result.isConfirmed) {
            const form = document.getElementById('fileDeleteForm');
            form.action = BASE + '/files/' + fileId;
            form.submit();
        }
    });
}

function escHtml(str) {
    return String(str).replace(/&/g,'&amp;').replace(/</g,'&lt;').replace(/>/g,'&gt;').replace(/"/g,'&quot;');
}

document.getElementById('modalOverlay').addEventListener('click', function(e) {
    if (e.target === this) closeModal();
});

// ---- Detail ----
function openDetail(data) {
    const d = document.getElementById('detailContent');
    const row = (label, value) => `
        <div class="detail-item">
            <span class="detail-item-label">${label}</span>
            <span class="detail-item-value">${value || '-'}</span>
        </div>`;
    const section = title => `<div class="detail-section-title">${title}</div>`;

    const statusLabels = {
        menunggu_verifikasi: 'Menunggu Verifikasi',
        menunggu_pembayaran: 'Sudah Verifikasi, Menunggu Pembayaran',
        proses_cetak:        'Proses Cetak Sertifikat',
        siap_diambil:        'Sertifikat Siap Diambil',
    };

    d.innerHTML =
        section('Identitas Perusahaan') +
        row('Kode', `<span class="kode-badge">${data.kode}</span>`) +
        row('Nama Perusahaan', `<strong>${data.nama_perusahaan}</strong>`) +
        row('Bentuk Usaha', data.bentuk_usaha) +
        row('Jenis Usaha', data.jenis_usaha?.nama) +
        row('KBLI', data.kbli?.nama || '-') +
        row('NPWP', data.npwp) +
        row('NIB', data.nib) +
        section('Data Pimpinan') +
        row('Nama Lengkap', data.nama_lengkap) +
        row('Email', data.email) +
        row('Telepon', data.telepon) +
        row('Jumlah Karyawan', data.jumlah_karyawan + ' orang') +
        section('Status & Sertifikat') +
        row('Status', statusLabels[data.status] || data.status) +
        row('Nomor Sertifikat', data.nomor_sertifikat ? `<span class="kode-badge" style="background:#dcfce7;color:#15803d"><i class="fas fa-certificate"></i> ${data.nomor_sertifikat}</span>` : '-') +
        row('Nomor KTAB KADIN', data.nomor_ktab || '-') +
        section('Pembayaran') +
        row('Status Bayar', data.payment_status) +
        row('Nominal', data.nominal_pembayaran ? 'Rp ' + Number(data.nominal_pembayaran).toLocaleString('id') : '-') +
        row('Tanggal Bayar', data.tanggal_bayar) +
        `<div class="detail-item form-full"><span class="detail-item-label">Catatan Admin</span><span class="detail-item-value">${data.catatan_admin || '-'}</span></div>`;

    document.getElementById('detailOverlay').classList.add('show');
}

function closeDetail() {
    document.getElementById('detailOverlay').classList.remove('show');
}

document.getElementById('detailOverlay').addEventListener('click', function(e) {
    if (e.target === this) closeDetail();
});

// Auto dismiss flash
setTimeout(() => {
    document.querySelectorAll('.flash-alert').forEach(el => {
        el.style.transition = 'opacity 0.5s';
        el.style.opacity = '0';
        setTimeout(() => el.remove(), 500);
    });
}, 5000);

// ---- KBLI Selector ----
let kbliStack = [];

function openKbliSelector() {
    kbliStack = [];
    document.getElementById('kbliSelectorOverlay').classList.add('show');
    loadKbliLevel(null);
}

function closeKbliSelector() {
    document.getElementById('kbliSelectorOverlay').classList.remove('show');
    kbliStack = [];
}

function loadKbliLevel(parentId) {
    const container = document.getElementById('kbliSelectorContent');
    container.innerHTML = '<div style="text-align:center;padding:40px;color:#9ca3af"><i class="fas fa-spinner fa-spin" style="font-size:32px"></i></div>';

    // Jika parentId null, jangan kirim parameter parent_id sama sekali
    const url = parentId ? `/api/kbli?parent_id=${parentId}` : '/api/kbli';
    
    fetch(url)
        .then(r => r.json())
        .then(response => {
            const data = response.data || response; // Handle both {data: [...]} and [...] formats
            
            if (!data.length) {
                container.innerHTML = '<div style="text-align:center;padding:40px;color:#9ca3af">Tidak ada data</div>';
                return;
            }

            let html = '';
            
            // Breadcrumb
            if (kbliStack.length > 0) {
                html += '<div style="display:flex;align-items:center;gap:8px;margin-bottom:16px;padding:10px;background:#f8fafc;border-radius:8px;font-size:12px">';
                html += '<button onclick="loadKbliLevel(null);kbliStack=[]" style="padding:4px 10px;background:white;border:1px solid #e2e8f0;border-radius:6px;cursor:pointer"><i class="fas fa-home"></i></button>';
                kbliStack.forEach((item, idx) => {
                    html += '<i class="fas fa-chevron-right" style="color:#cbd5e1"></i>';
                    html += `<button onclick="backToKbliLevel(${idx})" style="padding:4px 10px;background:white;border:1px solid #e2e8f0;border-radius:6px;cursor:pointer">${escHtml(item.nama)}</button>`;
                });
                html += '</div>';
            }

            // List items
            html += '<div style="display:grid;gap:8px">';
            data.forEach(item => {
                // Level 1-2: Harus drill-down
                // Level 3: Bisa pilih jika tidak punya anak, atau drill-down jika punya anak
                // Level 4: Selalu bisa dipilih
                const hasChildren = item.children_count > 0; // Gunakan children_count dari API
                const canSelect = item.level === 4 || (item.level === 3 && !hasChildren);
                const mustDrillDown = item.level < 3 || (item.level === 3 && hasChildren);
                
                const levelColors = {1:'#b45309',2:'#0369a1',3:'#5b21b6',4:'#15803d'};
                const levelBgs = {1:'#fff7e6',2:'#e0f2fe',3:'#ede9fe',4:'#dcfce7'};
                const levelLabels = {1:'Kategori',2:'Bidang',3:'Sub Bidang',4:'Cabang'};
                
                const clickAction = mustDrillDown 
                    ? `drillDownKbli(${item.id}, '${escHtml(item.nama)}')`
                    : `selectKbli(${item.id}, '${escHtml(item.nama)}')`;
                
                html += `<div style="display:flex;align-items:center;gap:10px;padding:12px;border:1px solid #e2e8f0;border-radius:8px;background:white;cursor:pointer;transition:0.2s" 
                    onmouseover="this.style.background='#f8fafc'" 
                    onmouseout="this.style.background='white'"
                    onclick="${clickAction}">
                    <div style="width:60px;text-align:center;padding:6px;background:${levelBgs[item.level]};color:${levelColors[item.level]};border-radius:6px;font-size:10px;font-weight:700">${levelLabels[item.level]}</div>
                    ${item.kode ? `<div style="font-family:monospace;font-size:11px;color:#64748b;min-width:80px">${item.kode}</div>` : ''}
                    <div style="flex:1;font-size:13px;color:#1a202c;font-weight:500">${escHtml(item.nama)}</div>
                    ${mustDrillDown ? '<i class="fas fa-chevron-right" style="color:#cbd5e1"></i>' : '<i class="fas fa-check-circle" style="color:#15803d"></i>'}
                </div>`;
            });
            html += '</div>';

            container.innerHTML = html;
        })
        .catch(err => {
            console.error('Error loading KBLI:', err);
            container.innerHTML = '<div style="color:#dc2626;padding:40px;text-align:center">Gagal memuat data</div>';
        });
}

function drillDownKbli(id, nama) {
    kbliStack.push({id, nama});
    loadKbliLevel(id);
}

function backToKbliLevel(idx) {
    kbliStack = kbliStack.slice(0, idx + 1);
    const parentId = kbliStack[idx].id;
    loadKbliLevel(parentId);
}

function selectKbli(id, nama) {
    if (window._kbliSelectorMode === 'list') {
        if (!kbliEditList.find(k => k.id == id)) {
            kbliEditList.push({ id: id, nama: nama });
            renderKbliList();
        }
        window._kbliSelectorMode = null;
    } else {
        document.getElementById('f_kbli_id').value = id;
    }
    closeKbliSelector();
}

function clearKbli() {
    document.getElementById('f_kbli_id').value = '';
}

// ---- Multi KBLI ----
let kbliEditList = [];

function renderKbliList() {
    const container = document.getElementById('kbliListContainer');
    const btn = document.getElementById('btnTambahKbli');
    if (!container) return;
    if (kbliEditList.length === 0) {
        container.innerHTML = '<p style="font-size:12px;color:#9ca3af;text-align:center;padding:8px">Belum ada KBLI dipilih</p>';
    } else {
        container.innerHTML = kbliEditList.map((k, idx) => `
            <div style="display:flex;align-items:center;gap:8px;padding:8px 12px;background:#f0fdf4;border:1px solid #bbf7d0;border-radius:8px">
                <span style="width:22px;height:22px;border-radius:50%;background:#dcfce7;color:#15803d;font-size:11px;font-weight:700;display:inline-flex;align-items:center;justify-content:center;flex-shrink:0">${idx+1}</span>
                <span style="flex:1;font-size:12px;color:#374151">${escHtml(k.nama)}</span>
                <button type="button" onclick="removeKbliFromList(${idx})"
                    style="padding:3px 8px;background:#fee2e2;color:#dc2626;border:none;border-radius:5px;font-size:11px;cursor:pointer">
                    <i class="fas fa-times"></i>
                </button>
            </div>`).join('');
    }
    // Hidden inputs
    container.querySelectorAll('input[name="kompetensis_ids[]"]').forEach(el => el.remove());
    kbliEditList.forEach(k => {
        const inp = document.createElement('input');
        inp.type = 'hidden'; inp.name = 'kompetensis_ids[]'; inp.value = k.id;
        container.appendChild(inp);
    });
    document.getElementById('f_kbli_id').value = kbliEditList[0]?.id ?? '';
    if (btn) btn.style.display = kbliEditList.length >= 4 ? 'none' : 'block';
}

function removeKbliFromList(idx) {
    kbliEditList.splice(idx, 1);
    renderKbliList();
}

function openKbliSelectorForList() {
    kbliStack = [];
    document.getElementById('kbliSelectorOverlay').classList.add('show');
    loadKbliLevel(null);
    window._kbliSelectorMode = 'list';
}

// Load stok nomor ke dropdown saat Swal proses_cetak muncul
function loadStokNomor() {
    const sel = document.getElementById('nomorSertifikat');
    if (!sel) return;
    sel.innerHTML = '<option value="">Memuat...</option>';
    fetch('/api-internal/stok-nomor/tersedia')
        .then(r => r.json())
        .then(res => {
            const data = res.data || [];
            if (data.length === 0) {
                sel.innerHTML = '<option value="">Stok habis - hubungi Kepala</option>';
            } else {
                sel.innerHTML = '<option value="">-- Pilih Nomor Sertifikat --</option>';
                data.forEach(d => {
                    sel.innerHTML += `<option value="${d.nomor}">${d.nomor}</option>`;
                });
            }
        })
        .catch(() => {
            sel.innerHTML = '<option value="">Gagal memuat stok</option>';
        });
}

// Override Swal didOpen untuk proses_cetak
document.addEventListener('DOMContentLoaded', () => {
    const _origSwal = Swal.fire.bind(Swal);
});
// ---- Preview PDF Sertifikat ----
let _currentPdfPendaftarId = null;
let _currentPdfCompany = null;

function openPdfPreview(pdfUrl, pendaftarId, company) {
    _currentPdfPendaftarId = pendaftarId;
    _currentPdfCompany = company;
    document.getElementById('pdfPreviewCompany').textContent = company;
    document.getElementById('pdfPreviewFrame').src = pdfUrl;
    document.getElementById('pdfDownloadLink').href = pdfUrl;
    document.getElementById('pdfPreviewOverlay').classList.add('show');
}

function closePdfPreview() {
    document.getElementById('pdfPreviewOverlay').classList.remove('show');
    document.getElementById('pdfPreviewFrame').src = '';
}

function closePdfPreviewAndUpload() {
    closePdfPreview();
    openUploadPdf(_currentPdfPendaftarId, _currentPdfCompany);
}

document.getElementById('pdfPreviewOverlay').addEventListener('click', function(e) {
    if (e.target === this) closePdfPreview();
});

// ---- Upload PDF Sertifikat ----
function openUploadPdf(pendaftarId, company) {
    document.getElementById('uploadPdfCompany').textContent = 'Perusahaan: ' + company;
    document.getElementById('uploadPdfForm').action = BASE + '/' + pendaftarId + '/sertifikat/upload-pdf';
    document.getElementById('sertifikatPdfInput').value = '';
    document.getElementById('uploadPdfOverlay').classList.add('show');
}
function closeUploadPdf() {
    document.getElementById('uploadPdfOverlay').classList.remove('show');
}
document.getElementById('uploadPdfOverlay').addEventListener('click', function(e) {
    if (e.target === this) closeUploadPdf();
});
</script>
@endsection