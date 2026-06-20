@extends('layouts.sidebar')

@section('title', 'Master KBLI - Admin Panel')
@section('page-title', 'Master KBLI')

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

    table {
        width: 100%;
        border-collapse: collapse;
        min-width: 600px;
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
        flex-wrap: wrap;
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
        white-space: nowrap;
    }

    .btn-view {
        background-color: #dbeafe;
        color: #1e40af;
    }

    .btn-view:hover {
        background-color: #bfdbfe;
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

    .btn-disabled {
        background-color: #f3f4f6;
        color: #9ca3af;
        cursor: not-allowed;
    }

    .count-badge {
        background: #131D80;
        color: white;
        padding: 2px 8px;
        border-radius: 12px;
        font-size: 11px;
        font-weight: 700;
        margin-left: 4px;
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
        max-width: 700px;
        max-height: 85vh;
        overflow-y: auto;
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

    .breadcrumb {
        display: flex;
        align-items: center;
        gap: 8px;
        margin-bottom: 20px;
        padding: 10px 14px;
        background: #f7fafc;
        border-radius: 8px;
        font-size: 13px;
        flex-wrap: wrap;
    }

    .breadcrumb-item {
        color: #4a5568;
        cursor: pointer;
        transition: color 0.2s;
    }

    .breadcrumb-item:hover {
        color: #131D80;
    }

    .breadcrumb-item.active {
        color: #131D80;
        font-weight: 600;
    }

    .breadcrumb-separator {
        color: #cbd5e0;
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
    .form-select {
        width: 100%;
        padding: 9px 14px;
        border: 1px solid #e2e8f0;
        border-radius: 8px;
        font-size: 14px;
        font-family: inherit;
        transition: border-color 0.2s;
    }

    .form-input:focus,
    .form-select:focus {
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

    .level-badge {
        display: inline-block;
        padding: 4px 10px;
        border-radius: 6px;
        font-size: 12px;
        font-weight: 600;
    }

    .level-1 { background: #dbeafe; color: #1e40af; }
    .level-2 { background: #dcfce7; color: #15803d; }
    .level-3 { background: #fef3c7; color: #a16207; }
    .level-4 { background: #fce7f3; color: #9f1239; }
</style>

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
        <h2 class="table-title">Data KBLI - Kategori</h2>
        <div class="header-actions">
            <input type="text" class="search-input" id="searchInput" placeholder="Cari kategori...">
            <button class="btn-add" onclick="openFormModal('add', 1)">
                <i class="fas fa-plus"></i> Tambah Kategori
            </button>
        </div>
    </div>

    <div class="table-wrapper">
        <table>
            <thead>
                <tr>
                    <th style="width:60px">No</th>
                    <th>Nama Kategori</th>
                    <th style="width:300px">Aksi</th>
                </tr>
            </thead>
            <tbody id="tableBody">
                @forelse($kategoris as $index => $kategori)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td><strong>{{ $kategori->nama }}</strong></td>
                    <td>
                        <div class="action-buttons">
                            <button class="btn btn-view" onclick="viewChildren({{ $kategori->id }}, '{{ addslashes($kategori->nama) }}', 2)">
                                <i class="fas fa-folder-open"></i> Lihat Bidang
                                <span class="count-badge">{{ $kategori->children->count() }}</span>
                            </button>
                            <button class="btn btn-edit" onclick='openFormModal("edit", 1, {{ $kategori->id }}, null, "{{ addslashes($kategori->nama) }}")'>
                                <i class="fas fa-edit"></i> Edit
                            </button>
                            <button class="btn btn-delete" onclick='confirmDelete({{ $kategori->id }}, "{{ addslashes($kategori->nama) }}")'>
                                <i class="fas fa-trash"></i> Hapus
                            </button>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="3">
                        <div class="empty-state">
                            <i class="fas fa-list-alt"></i>
                            Belum ada kategori. Klik <strong>Tambah Kategori</strong> untuk menambahkan.
                        </div>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

{{-- Modal untuk melihat children --}}
<div class="modal-overlay" id="viewModal">
    <div class="modal-box">
        <div class="modal-title">
            <i class="fas fa-list-alt"></i>
            <span id="viewModalTitle">Data KBLI</span>
        </div>

        <div class="breadcrumb" id="breadcrumb"></div>

        <div style="margin-bottom: 16px; display: flex; justify-content: space-between; align-items: center;">
            <input type="text" class="search-input" id="modalSearchInput" placeholder="Cari..." style="width: 300px;">
            <button class="btn-add" id="addChildBtn" onclick="openFormModalFromView()">
                <i class="fas fa-plus"></i> <span id="addChildBtnText">Tambah</span>
            </button>
        </div>

        <div class="table-wrapper">
            <table>
                <thead>
                    <tr>
                        <th style="width:60px">No</th>
                        <th style="width:120px">Kode</th>
                        <th>Nama</th>
                        <th style="width:280px">Aksi</th>
                    </tr>
                </thead>
                <tbody id="viewTableBody">
                    <tr>
                        <td colspan="4" style="text-align: center; padding: 20px;">
                            <i class="fas fa-spinner fa-spin"></i> Loading...
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>

        <div class="modal-actions">
            <button type="button" class="btn-cancel" onclick="closeViewModal()">Tutup</button>
        </div>
    </div>
</div>

{{-- Modal untuk form tambah/edit --}}
<div class="modal-overlay" id="formModal">
    <div class="modal-box" style="max-width: 520px;">
        <div class="modal-title">
            <i class="fas fa-list-alt"></i>
            <span id="formModalTitle">Tambah KBLI</span>
        </div>

        <form id="kbliForm" method="POST">
            @csrf
            <span id="methodSpoof"></span>
            <input type="hidden" name="level" id="inputLevel">
            <input type="hidden" name="parent_id" id="inputParent">

            <div class="form-group">
                <label class="form-label">Kode</label>
                <input type="text" name="kode" id="inputKode" class="form-input"
                    placeholder="cth: 1.01 atau 1.01.01" maxlength="50" autocomplete="off">
            </div>

            <div class="form-group">
                <label class="form-label">Nama <span class="req">*</span></label>
                <input type="text" name="nama" id="inputNama" class="form-input"
                    placeholder="Nama KBLI" maxlength="255" autocomplete="off" required>
                <div class="form-error" id="errorNama"></div>
            </div>

            <div class="modal-actions">
                <button type="button" class="btn-cancel" onclick="closeFormModal()">Batal</button>
                <button type="submit" class="btn-save">
                    <i class="fas fa-save"></i> Simpan
                </button>
            </div>
        </form>
    </div>
</div>

<form id="deleteForm" method="POST" style="display:none">
    @csrf
    @method('DELETE')
</form>

<script>
    const BASE_URL = '{{ url("master/kbli") }}';
    let currentParentId = null;
    let currentLevel = 1;
    let currentParentName = '';
    let breadcrumbStack = [];

    // Search untuk tabel utama
    document.getElementById('searchInput').addEventListener('keyup', function () {
        const q = this.value.toLowerCase();
        document.querySelectorAll('#tableBody tr').forEach(row => {
            if (row.querySelector('.empty-state')) return;
            const text = row.textContent.toLowerCase();
            row.style.display = text.includes(q) ? '' : 'none';
        });
    });

    // Search untuk modal
    document.getElementById('modalSearchInput').addEventListener('keyup', function () {
        const q = this.value.toLowerCase();
        document.querySelectorAll('#viewTableBody tr').forEach(row => {
            if (row.querySelector('.empty-state')) return;
            const text = row.textContent.toLowerCase();
            row.style.display = text.includes(q) ? '' : 'none';
        });
    });

    async function viewChildren(parentId, parentName, level) {
        currentParentId = parentId;
        currentLevel = level;
        currentParentName = parentName;

        const levelNames = ['', 'Kategori', 'Bidang', 'Sub Bidang', 'Cabang Sub Bidang'];
        document.getElementById('viewModalTitle').textContent = `Data ${levelNames[level]}`;
        document.getElementById('addChildBtnText').textContent = `Tambah ${levelNames[level]}`;

        // Update breadcrumb
        if (level === 2) {
            breadcrumbStack = [{ id: null, name: 'Kategori', level: 1 }, { id: parentId, name: parentName, level: 2 }];
        } else {
            breadcrumbStack.push({ id: parentId, name: parentName, level: level });
        }
        updateBreadcrumb();

        document.getElementById('viewModal').classList.add('show');
        await loadChildren(parentId, level);
    }

    async function loadChildren(parentId, level) {
        const tbody = document.getElementById('viewTableBody');
        tbody.innerHTML = '<tr><td colspan="4" style="text-align: center; padding: 20px;"><i class="fas fa-spinner fa-spin"></i> Loading...</td></tr>';

        try {
            const response = await fetch(`/api/kbli?parent_id=${parentId}`);
            const data = await response.json();
            
            if (data.success && data.data.length > 0) {
                tbody.innerHTML = '';
                data.data.forEach((item, index) => {
                    const childrenCount = item.children_count || 0;
                    const nextLevel = level + 1;
                    const canHaveChildren = level < 4;
                    
                    let actionButtons = '';
                    
                    if (canHaveChildren) {
                        if (nextLevel === 4) {
                            // Sub Bidang - bisa punya cabang sub bidang
                            actionButtons = `
                                <button class="btn btn-view" onclick="viewChildren(${item.id}, '${item.nama.replace(/'/g, "\\'")}', ${nextLevel})">
                                    <i class="fas fa-folder-open"></i> Lihat Cabang
                                    <span class="count-badge">${childrenCount}</span>
                                </button>
                            `;
                        } else {
                            // Bidang - bisa punya sub bidang
                            actionButtons = `
                                <button class="btn btn-view" onclick="viewChildren(${item.id}, '${item.nama.replace(/'/g, "\\'")}', ${nextLevel})">
                                    <i class="fas fa-folder-open"></i> Lihat Sub Bidang
                                    <span class="count-badge">${childrenCount}</span>
                                </button>
                            `;
                        }
                    } else {
                        // Cabang Sub Bidang - tidak bisa punya children
                        actionButtons = `
                            <button class="btn btn-disabled" disabled>
                                <i class="fas fa-ban"></i> Tidak ada cabang lagi
                            </button>
                        `;
                    }

                    tbody.innerHTML += `
                        <tr>
                            <td>${index + 1}</td>
                            <td><strong>${item.kode || '-'}</strong></td>
                            <td>${item.nama}</td>
                            <td>
                                <div class="action-buttons">
                                    ${actionButtons}
                                    <button class="btn btn-edit" onclick='openFormModal("edit", ${level}, ${item.id}, ${parentId}, "${item.nama.replace(/'/g, "\\'")}","${item.kode || ''}")'>
                                        <i class="fas fa-edit"></i> Edit
                                    </button>
                                    <button class="btn btn-delete" onclick='confirmDelete(${item.id}, "${item.nama.replace(/'/g, "\\'")}")'>
                                        <i class="fas fa-trash"></i> Hapus
                                    </button>
                                </div>
                            </td>
                        </tr>
                    `;
                });
            } else {
                const levelNames = ['', 'kategori', 'bidang', 'sub bidang', 'cabang sub bidang'];
                tbody.innerHTML = `
                    <tr>
                        <td colspan="4">
                            <div class="empty-state">
                                <i class="fas fa-folder-open"></i>
                                Belum ada ${levelNames[level]}. Klik <strong>Tambah ${levelNames[level].charAt(0).toUpperCase() + levelNames[level].slice(1)}</strong> untuk menambahkan.
                            </div>
                        </td>
                    </tr>
                `;
            }
        } catch (error) {
            console.error('Error loading children:', error);
            tbody.innerHTML = '<tr><td colspan="4" style="text-align: center; padding: 20px; color: #dc2626;"><i class="fas fa-exclamation-circle"></i> Error loading data</td></tr>';
        }
    }

    function updateBreadcrumb() {
        const breadcrumb = document.getElementById('breadcrumb');
        breadcrumb.innerHTML = '';
        
        breadcrumbStack.forEach((item, index) => {
            if (index > 0) {
                const separator = document.createElement('span');
                separator.className = 'breadcrumb-separator';
                separator.innerHTML = '<i class="fas fa-chevron-right"></i>';
                breadcrumb.appendChild(separator);
            }
            
            const crumb = document.createElement('span');
            crumb.className = 'breadcrumb-item' + (index === breadcrumbStack.length - 1 ? ' active' : '');
            crumb.textContent = item.name;
            
            if (index < breadcrumbStack.length - 1) {
                crumb.onclick = () => navigateToBreadcrumb(index);
            }
            
            breadcrumb.appendChild(crumb);
        });
    }

    function navigateToBreadcrumb(index) {
        if (index === 0) {
            closeViewModal();
            return;
        }
        
        breadcrumbStack = breadcrumbStack.slice(0, index + 1);
        const item = breadcrumbStack[index];
        currentParentId = item.id;
        currentLevel = item.level;
        currentParentName = item.name;
        
        const levelNames = ['', 'Kategori', 'Bidang', 'Sub Bidang', 'Cabang Sub Bidang'];
        document.getElementById('viewModalTitle').textContent = `Data ${levelNames[item.level]}`;
        document.getElementById('addChildBtnText').textContent = `Tambah ${levelNames[item.level]}`;
        
        updateBreadcrumb();
        loadChildren(item.id, item.level);
    }

    function closeViewModal() {
        document.getElementById('viewModal').classList.remove('show');
        breadcrumbStack = [];
        location.reload(); // Reload untuk refresh data
    }

    function openFormModalFromView() {
        openFormModal('add', currentLevel, null, currentParentId);
    }

    function openFormModal(mode, level, id = null, parentId = null, nama = '', kode = '') {
        const modal = document.getElementById('formModal');
        const form = document.getElementById('kbliForm');
        const title = document.getElementById('formModalTitle');
        const spoof = document.getElementById('methodSpoof');
        const levelNames = ['', 'Kategori', 'Bidang', 'Sub Bidang', 'Cabang Sub Bidang'];

        document.getElementById('errorNama').textContent = '';

        if (mode === 'add') {
            title.textContent = `Tambah ${levelNames[level]}`;
            form.action = BASE_URL;
            spoof.innerHTML = '';
            document.getElementById('inputKode').value = '';
            document.getElementById('inputNama').value = '';
            document.getElementById('inputLevel').value = level;
            document.getElementById('inputParent').value = parentId || '';
        } else {
            title.textContent = `Edit ${levelNames[level]}`;
            form.action = BASE_URL + '/' + id;
            spoof.innerHTML = '<input type="hidden" name="_method" value="PUT">';
            document.getElementById('inputKode').value = kode;
            document.getElementById('inputNama').value = nama;
            document.getElementById('inputLevel').value = level;
            document.getElementById('inputParent').value = parentId || '';
        }

        modal.classList.add('show');
        setTimeout(() => document.getElementById('inputNama').focus(), 100);
    }

    function closeFormModal() {
        document.getElementById('formModal').classList.remove('show');
    }

    document.querySelectorAll('.modal-overlay').forEach(overlay => {
        overlay.addEventListener('click', function (e) {
            if (e.target === this) {
                this.classList.remove('show');
            }
        });
    });

    function confirmDelete(id, nama) {
        if (!confirm('Hapus KBLI "' + nama + '"?\n\nPeringatan: Semua data children di bawahnya juga akan terhapus!\n\nData yang sudah dihapus tidak dapat dikembalikan.')) return;
        const form = document.getElementById('deleteForm');
        form.action = BASE_URL + '/' + id;
        form.submit();
    }

    @if($errors->any())
        openFormModal(
            '{{ old("_method") === "PUT" ? "edit" : "add" }}',
            {{ old("level") ?: 1 }},
            null,
            {{ old("parent_id") ?: "null" }},
            '{{ old("nama") }}',
            '{{ old("kode") }}'
        );
        document.getElementById('errorNama').textContent = '{{ $errors->first("nama") }}';
    @endif
</script>
@endsection
