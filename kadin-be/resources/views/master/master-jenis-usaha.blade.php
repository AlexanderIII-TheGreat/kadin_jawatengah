@extends('layouts.sidebar')

@section('title', 'Master Jenis Usaha - Admin Panel')
@section('page-title', 'Master Jenis Usaha')

@section('content')
<style>
    .table-container {
        background: white;
        border-radius: 12px;
        padding: 24px;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.05);
    }

    .table-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 20px;
        flex-wrap: wrap;
        gap: 12px;
    }

    .table-title {
        font-size: 18px;
        font-weight: 600;
        color: #1a202c;
    }

    .header-actions {
        display: flex;
        gap: 12px;
        align-items: center;
    }

    .search-input {
        padding: 8px 16px;
        border: 1px solid #e2e8f0;
        border-radius: 8px;
        font-size: 14px;
        width: 220px;
        transition: border-color 0.2s;
    }

    .search-input:focus {
        outline: none;
        border-color: #131D80;
    }

    .btn-add {
        padding: 8px 18px;
        background-color: #131D80;
        color: white;
        border: none;
        border-radius: 8px;
        font-size: 14px;
        font-weight: 600;
        cursor: pointer;
        transition: background-color 0.3s;
        display: inline-flex;
        align-items: center;
        gap: 6px;
    }

    .btn-add:hover {
        background-color: #0f1660;
    }

    .btn-import {
        padding: 8px 18px;
        background-color: #10b981;
        color: white;
        border: none;
        border-radius: 8px;
        font-size: 14px;
        font-weight: 600;
        cursor: pointer;
        transition: background-color 0.3s;
        display: inline-flex;
        align-items: center;
        gap: 6px;
    }

    .btn-import:hover {
        background-color: #059669;
    }

    table {
        width: 100%;
        border-collapse: collapse;
        min-width: 500px;
    }

    .table-wrapper {
        overflow-x: auto;
        margin-top: 4px;
    }

    thead {
        background-color: #f7fafc;
    }

    th {
        padding: 12px 16px;
        text-align: left;
        font-size: 13px;
        font-weight: 600;
        color: #4a5568;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        border-bottom: 2px solid #e2e8f0;
    }

    td {
        padding: 16px;
        border-bottom: 1px solid #f7fafc;
        font-size: 14px;
        color: #2d3748;
        vertical-align: middle;
    }

    tbody tr:hover {
        background-color: #f7fafc;
    }

    .action-buttons {
        display: flex;
        gap: 8px;
    }

    .btn {
        padding: 6px 14px;
        border: none;
        border-radius: 6px;
        cursor: pointer;
        font-size: 13px;
        font-weight: 600;
        transition: all 0.3s;
        display: inline-flex;
        align-items: center;
        gap: 4px;
    }

    .btn-edit {
        background-color: #FEC60D;
        color: #131D80;
    }

    .btn-edit:hover {
        background-color: #e5b20c;
    }

    .btn-delete {
        background-color: #fee2e2;
        color: #dc2626;
    }

    .btn-delete:hover {
        background-color: #fecaca;
    }

    .empty-state {
        text-align: center;
        padding: 48px 16px;
        color: #718096;
    }

    .empty-state i {
        font-size: 40px;
        margin-bottom: 12px;
        opacity: 0.4;
        display: block;
    }

    /* -------- Alert Flash -------- */
    .flash-alert {
        display: flex;
        align-items: center;
        gap: 10px;
        padding: 12px 18px;
        border-radius: 8px;
        font-size: 14px;
        font-weight: 500;
        margin-bottom: 18px;
    }

    .flash-success {
        background-color: #d4edda;
        color: #155724;
        border: 1px solid #c3e6cb;
    }

    .flash-error {
        background-color: #f8d7da;
        color: #721c24;
        border: 1px solid #f5c6cb;
    }

    /* -------- Modal Overlay -------- */
    .modal-overlay {
        display: none;
        position: fixed;
        inset: 0;
        background: rgba(0, 0, 0, 0.45);
        z-index: 2000;
        align-items: center;
        justify-content: center;
    }

    .modal-overlay.show {
        display: flex;
    }

    .modal-box {
        background: white;
        border-radius: 14px;
        padding: 32px;
        width: 100%;
        max-width: 480px;
        box-shadow: 0 20px 60px rgba(0, 0, 0, 0.2);
        animation: slideUp 0.2s ease;
    }

    @keyframes slideUp {
        from { transform: translateY(20px); opacity: 0; }
        to   { transform: translateY(0);   opacity: 1; }
    }

    .modal-title {
        font-size: 18px;
        font-weight: 700;
        color: #1a202c;
        margin-bottom: 20px;
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .modal-title i {
        color: #131D80;
    }

    .form-group {
        margin-bottom: 18px;
    }

    .form-label {
        display: block;
        font-size: 13px;
        font-weight: 600;
        color: #4a5568;
        margin-bottom: 6px;
    }

    .form-label span.req {
        color: #dc2626;
        margin-left: 2px;
    }

    .form-input,
    .form-textarea {
        width: 100%;
        padding: 9px 14px;
        border: 1px solid #e2e8f0;
        border-radius: 8px;
        font-size: 14px;
        font-family: inherit;
        transition: border-color 0.2s;
        resize: vertical;
    }

    .form-input:focus,
    .form-textarea:focus {
        outline: none;
        border-color: #131D80;
        box-shadow: 0 0 0 3px rgba(19, 29, 128, 0.08);
    }

    .form-error {
        font-size: 12px;
        color: #dc2626;
        margin-top: 4px;
    }

    .modal-actions {
        display: flex;
        justify-content: flex-end;
        gap: 10px;
        margin-top: 24px;
    }

    .btn-cancel {
        padding: 9px 20px;
        background: #e2e8f0;
        color: #4a5568;
        border: none;
        border-radius: 8px;
        font-size: 14px;
        font-weight: 600;
        cursor: pointer;
        transition: background-color 0.2s;
    }

    .btn-cancel:hover { background: #cbd5e0; }

    .btn-save {
        padding: 9px 22px;
        background: #131D80;
        color: white;
        border: none;
        border-radius: 8px;
        font-size: 14px;
        font-weight: 600;
        cursor: pointer;
        transition: background-color 0.2s;
    }

    .btn-save:hover { background: #0f1660; }
</style>

{{-- Flash Messages --}}
@if(session('success'))
<div class="flash-alert flash-success">
    <i class="fas fa-check-circle"></i>
    {{ session('success') }}
</div>
@endif

@if($errors->any())
<div class="flash-alert flash-error">
    <i class="fas fa-exclamation-circle"></i>
    {{ $errors->first() }}
</div>
@endif

<div class="table-container">
    <div class="table-header">
        <h2 class="table-title">Data Jenis Usaha</h2>
        <div class="header-actions">
            <input type="text" class="search-input" id="searchInput" placeholder="Cari jenis usaha...">
            <button class="btn-import" onclick="openImportModal()">
                <i class="fas fa-file-import"></i> Import Data
            </button>
            <button class="btn-add" onclick="openModal('add')">
                <i class="fas fa-plus"></i> Tambah Jenis Usaha
            </button>
        </div>
    </div>

    <div class="table-wrapper">
        <table>
            <thead>
                <tr>
                    <th style="width:60px">No</th>
                    <th>Nama Jenis Usaha</th>
                    <th>Keterangan</th>
                    <th style="width:160px">Aksi</th>
                </tr>
            </thead>
            <tbody id="tableBody">
                @forelse($jenisUsahas as $index => $item)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td><strong>{{ $item->nama }}</strong></td>
                    <td>{{ $item->keterangan ?: '-' }}</td>
                    <td>
                        <div class="action-buttons">
                            <button class="btn btn-edit"
                                onclick="openModal('edit', {{ $item->id }}, '{{ addslashes($item->nama) }}', '{{ addslashes($item->keterangan) }}')">
                                <i class="fas fa-edit"></i> Edit
                            </button>
                            <button class="btn btn-delete"
                                onclick="confirmDelete({{ $item->id }}, '{{ addslashes($item->nama) }}')">
                                <i class="fas fa-trash"></i> Hapus
                            </button>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="4">
                        <div class="empty-state">
                            <i class="fas fa-briefcase"></i>
                            Belum ada data jenis usaha. Klik <strong>Tambah Jenis Usaha</strong> untuk menambahkan.
                        </div>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

{{-- Modal Tambah / Edit --}}
<div class="modal-overlay" id="modalOverlay">
    <div class="modal-box">
        <div class="modal-title">
            <i class="fas fa-briefcase"></i>
            <span id="modalTitle">Tambah Jenis Usaha</span>
        </div>

        <form id="jenisUsahaForm" method="POST">
            @csrf
            <span id="methodSpoof"></span>

            <div class="form-group">
                <label class="form-label">Nama Jenis Usaha <span class="req">*</span></label>
                <input type="text" name="nama" id="inputNama" class="form-input"
                    placeholder="cth: Konstruksi" maxlength="100" autocomplete="off">
                <div class="form-error" id="errorNama"></div>
            </div>

            <div class="form-group">
                <label class="form-label">Keterangan</label>
                <textarea name="keterangan" id="inputKeterangan" class="form-textarea"
                    placeholder="Deskripsi singkat (opsional)" rows="3" maxlength="500"></textarea>
            </div>

            <div class="modal-actions">
                <button type="button" class="btn-cancel" onclick="closeModal()">Batal</button>
                <button type="submit" class="btn-save">
                    <i class="fas fa-save"></i> Simpan
                </button>
            </div>
        </form>
    </div>
</div>

{{-- Modal Import --}}
<div class="modal-overlay" id="modalImportOverlay">
    <div class="modal-box">
        <div class="modal-title">
            <i class="fas fa-file-import" style="color:#10b981;"></i>
            <span>Import Jenis Usaha</span>
        </div>

        <form action="{{ route('master.jenis-usaha.import') }}" method="POST" enctype="multipart/form-data">
            @csrf
            <div style="background:#f8fafc; padding:16px; border-radius:8px; margin-bottom:20px; font-size:13px; color:#4a5568; border:1px solid #e2e8f0;">
                <strong style="color:#1a202c; display:block; margin-bottom:6px;">Panduan Format CSV:</strong>
                <ul style="margin-left:20px; line-height:1.6; margin-bottom:12px;">
                    <li>Baris pertama akan diabaikan (header).</li>
                    <li><strong>Kolom 1:</strong> Nama Jenis Usaha (Wajib, unik)</li>
                    <li><strong>Kolom 2:</strong> Keterangan (Opsional)</li>
                </ul>
                <a href="{{ route('master.jenis-usaha.export-template') }}" style="color: #10b981; font-weight: 600; text-decoration: none; display: inline-flex; align-items: center; gap: 4px;">
                    <i class="fas fa-download"></i> Download Contoh File CSV
                </a>
            </div>

            <div class="form-group">
                <label class="form-label">Upload File CSV <span class="req">*</span></label>
                <input type="file" name="file" class="form-input" accept=".csv,.txt" required style="padding: 6px 10px;">
                <div style="font-size:12px; color:#a0aec0; margin-top:6px;">Maksimal 4MB. Format file: .csv</div>
            </div>

            <div class="modal-actions">
                <button type="button" class="btn-cancel" onclick="closeImportModal()">Batal</button>
                <button type="submit" class="btn-save" style="background-color: #10b981;">
                    <i class="fas fa-upload"></i> Import Data
                </button>
            </div>
        </form>
    </div>
</div>

{{-- Hidden delete form --}}
<form id="deleteForm" method="POST" style="display:none">
    @csrf
    @method('DELETE')
</form>

<script>
    const BASE_URL = '{{ url("master/jenis-usaha") }}';

    // Search
    document.getElementById('searchInput').addEventListener('keyup', function () {
        const q = this.value.toLowerCase();
        document.querySelectorAll('#tableBody tr').forEach(row => {
            if (row.querySelector('.empty-state')) return;
            const text = row.textContent.toLowerCase();
            row.style.display = text.includes(q) ? '' : 'none';
        });
    });

    // Open modal
    function openModal(mode, id = null, nama = '', keterangan = '') {
        const overlay   = document.getElementById('modalOverlay');
        const form      = document.getElementById('jenisUsahaForm');
        const title     = document.getElementById('modalTitle');
        const spoof     = document.getElementById('methodSpoof');
        const inputNama = document.getElementById('inputNama');
        const inputKet  = document.getElementById('inputKeterangan');
        const errNama   = document.getElementById('errorNama');

        errNama.textContent = '';

        if (mode === 'add') {
            title.textContent = 'Tambah Jenis Usaha';
            form.action = BASE_URL;
            spoof.innerHTML = '';
            inputNama.value = '';
            inputKet.value  = '';
        } else {
            title.textContent = 'Edit Jenis Usaha';
            form.action = BASE_URL + '/' + id;
            spoof.innerHTML = '<input type="hidden" name="_method" value="PUT">';
            inputNama.value = nama;
            inputKet.value  = keterangan;
        }

        overlay.classList.add('show');
        setTimeout(() => inputNama.focus(), 100);
    }

    function closeModal() {
        document.getElementById('modalOverlay').classList.remove('show');
    }

    // Close on backdrop click (untuk semua modal)
    document.querySelectorAll('.modal-overlay').forEach(overlay => {
        overlay.addEventListener('click', function (e) {
            if (e.target === this) {
                this.classList.remove('show');
            }
        });
    });

    // Import modal handle
    function openImportModal() {
        document.getElementById('modalImportOverlay').classList.add('show');
    }

    function closeImportModal() {
        document.getElementById('modalImportOverlay').classList.remove('show');
    }

    // Client-side required validation
    document.getElementById('jenisUsahaForm').addEventListener('submit', function (e) {
        const nama = document.getElementById('inputNama').value.trim();
        const err  = document.getElementById('errorNama');
        if (!nama) {
            e.preventDefault();
            err.textContent = 'Nama jenis usaha wajib diisi.';
            document.getElementById('inputNama').focus();
        }
    });

    // Delete confirmation
    function confirmDelete(id, nama) {
        if (!confirm('Hapus jenis usaha "' + nama + '"?\nData yang sudah dihapus tidak dapat dikembalikan.')) return;
        const form = document.getElementById('deleteForm');
        form.action = BASE_URL + '/' + id;
        form.submit();
    }

    // Show modal again if there are validation errors (server-side)
    @if($errors->any())
        openModal(
            '{{ old("_method") === "PUT" ? "edit" : "add" }}',
            null,
            '{{ old("nama") }}',
            '{{ old("keterangan") }}'
        );
        document.getElementById('errorNama').textContent = '{{ $errors->first("nama") }}';
    @endif
</script>
@endsection
