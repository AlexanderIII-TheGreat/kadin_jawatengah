@extends('layouts.sidebar')
@section('title', 'Stok Nomor Sertifikat')
@section('content')
<style>
    .stok-card { background:white;border-radius:12px;padding:22px;box-shadow:0 2px 8px rgba(0,0,0,0.05);margin-bottom:18px; }
    .stok-title { font-size:13px;font-weight:800;color:#131D80;text-transform:uppercase;letter-spacing:.5px;border-bottom:2px solid #eef0fb;padding-bottom:10px;margin-bottom:16px;display:flex;align-items:center;gap:8px; }
    .badge-tersedia { background:#dcfce7;color:#15803d;padding:3px 10px;border-radius:20px;font-size:11px;font-weight:700; }
    .badge-terpakai { background:#f1f5f9;color:#64748b;padding:3px 10px;border-radius:20px;font-size:11px;font-weight:700; }
    .btn-primary { padding:8px 18px;background:#131D80;color:white;border:none;border-radius:8px;font-size:13px;font-weight:700;cursor:pointer;display:inline-flex;align-items:center;gap:6px;text-decoration:none; }
    .btn-danger { padding:6px 12px;background:#fee2e2;color:#dc2626;border:none;border-radius:6px;font-size:12px;font-weight:600;cursor:pointer; }
    .btn-secondary { padding:8px 16px;background:#f1f5f9;color:#475569;border:none;border-radius:8px;font-size:13px;font-weight:600;cursor:pointer;display:inline-flex;align-items:center;gap:6px;text-decoration:none; }
    .form-input { padding:9px 12px;border:1px solid #e2e8f0;border-radius:8px;font-size:13px;width:100%;box-sizing:border-box; }
    table { width:100%;border-collapse:collapse;font-size:13px; }
    th { padding:10px 14px;text-align:left;font-size:11px;font-weight:700;color:#4a5568;text-transform:uppercase;letter-spacing:.5px;border-bottom:2px solid #e2e8f0;background:#f7fafc; }
    td { padding:12px 14px;border-bottom:1px solid #f0f4f8;color:#2d3748; }
    .flash-success { background:#d1fae5;color:#065f46;border:1px solid #a7f3d0;border-radius:8px;padding:12px 16px;font-size:13px;margin-bottom:16px; }
    .flash-error { background:#fee2e2;color:#7f1d1d;border:1px solid #fca5a5;border-radius:8px;padding:12px 16px;font-size:13px;margin-bottom:16px; }
</style>

@if(session('success'))
<div class="flash-success"><i class="fas fa-check-circle"></i> {{ session('success') }}</div>
@endif
@if(session('error'))
<div class="flash-error"><i class="fas fa-exclamation-circle"></i> {{ session('error') }}</div>
@endif

{{-- Stats --}}
<div style="display:grid;grid-template-columns:repeat(3,1fr);gap:14px;margin-bottom:18px">
    <div style="background:white;border-radius:10px;padding:18px;box-shadow:0 2px 6px rgba(0,0,0,0.05);display:flex;align-items:center;gap:12px">
        <div style="width:42px;height:42px;background:#dcfce7;border-radius:10px;display:flex;align-items:center;justify-content:center"><i class="fas fa-ticket-alt" style="color:#15803d;font-size:18px"></i></div>
        <div><div style="font-size:22px;font-weight:700">{{ $totalTersedia }}</div><div style="font-size:12px;color:#718096">Tersedia</div></div>
    </div>
    <div style="background:white;border-radius:10px;padding:18px;box-shadow:0 2px 6px rgba(0,0,0,0.05);display:flex;align-items:center;gap:12px">
        <div style="width:42px;height:42px;background:#f1f5f9;border-radius:10px;display:flex;align-items:center;justify-content:center"><i class="fas fa-check-double" style="color:#64748b;font-size:18px"></i></div>
        <div><div style="font-size:22px;font-weight:700">{{ $totalTerpakai }}</div><div style="font-size:12px;color:#718096">Terpakai</div></div>
    </div>
    <div style="background:white;border-radius:10px;padding:18px;box-shadow:0 2px 6px rgba(0,0,0,0.05);display:flex;align-items:center;gap:12px">
        <div style="width:42px;height:42px;background:#eef0fb;border-radius:10px;display:flex;align-items:center;justify-content:center"><i class="fas fa-layer-group" style="color:#131D80;font-size:18px"></i></div>
        <div><div style="font-size:22px;font-weight:700">{{ $totalTersedia + $totalTerpakai }}</div><div style="font-size:12px;color:#718096">Total</div></div>
    </div>
</div>

{{-- Import & Template --}}
<div class="stok-card">
    <div class="stok-title"><i class="fas fa-file-excel"></i> Import Nomor Sertifikat</div>
    <div style="display:flex;gap:16px;align-items:flex-start;flex-wrap:wrap">
        <form action="{{ route('master.stok-nomor.import') }}" method="POST" enctype="multipart/form-data" style="display:flex;gap:10px;align-items:flex-end;flex:1;min-width:280px">
            @csrf
            <div style="flex:1">
                <label style="display:block;font-size:12px;font-weight:700;color:#4a5568;margin-bottom:6px">File Excel/CSV</label>
                <input type="file" name="file" class="form-input" accept=".xlsx,.xls,.csv,.txt" style="padding:6px;cursor:pointer" required>
                <p style="font-size:11px;color:#9ca3af;margin-top:4px">Format: Excel (.xlsx/.xls) atau CSV. Kolom pertama: nomor_sertifikat</p>
            </div>
            <button type="submit" class="btn-primary" style="white-space:nowrap"><i class="fas fa-upload"></i> Import</button>
        </form>
        <a href="{{ route('master.stok-nomor.template') }}" class="btn-secondary" style="white-space:nowrap;margin-top:24px">
            <i class="fas fa-download"></i> Download Template CSV
        </a>
        <form method="POST" action="{{ route('master.stok-nomor.logout') }}" style="margin-top:24px">
            @csrf
            <button type="submit" class="btn-secondary" style="color:#dc2626"><i class="fas fa-sign-out-alt"></i> Keluar</button>
        </form>
    </div>
</div>

{{-- Tabel Stok --}}
<div class="stok-card">
    <div class="stok-title"><i class="fas fa-list-ol"></i> Daftar Nomor Sertifikat</div>
    <div style="overflow-x:auto">
        <table>
            <thead>
                <tr>
                    <th>No</th>
                    <th>Nomor Sertifikat</th>
                    <th>Status</th>
                    <th>Digunakan Oleh</th>
                    <th>Tgl Import</th>
                    <th>Tgl Pakai</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($stoks as $i => $s)
                <tr>
                    <td>{{ $stoks->firstItem() + $i }}</td>
                    <td><span style="font-family:monospace;font-weight:700;color:#131D80">{{ $s->nomor }}</span></td>
                    <td><span class="badge-{{ $s->status }}">{{ $s->status === 'tersedia' ? 'Tersedia' : 'Terpakai' }}</span></td>
                    <td>
                        @if($s->pendaftar)
                            <span style="font-size:12px">{{ $s->pendaftar->nama_perusahaan }}<br>
                            <span style="color:#9ca3af">{{ $s->pendaftar->kode }}</span></span>
                        @else -
                        @endif
                    </td>
                    <td style="font-size:12px;color:#64748b">{{ $s->imported_at?->format('d/m/Y') ?? '-' }}</td>
                    <td style="font-size:12px;color:#64748b">{{ $s->used_at?->format('d/m/Y') ?? '-' }}</td>
                    <td>
                        @if($s->status === 'tersedia')
                        <form method="POST" action="{{ route('master.stok-nomor.destroy', $s) }}" style="display:inline">
                            @csrf @method('DELETE')
                            <button type="submit" class="btn-danger" onclick="return confirm('Hapus nomor {{ $s->nomor }}?')">
                                <i class="fas fa-trash"></i>
                            </button>
                        </form>
                        @else
                        <span style="color:#9ca3af;font-size:12px">-</span>
                        @endif
                    </td>
                </tr>
                @empty
                <tr><td colspan="7" style="text-align:center;padding:40px;color:#9ca3af">Belum ada stok nomor sertifikat. Import dulu.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div style="margin-top:16px;display:flex;justify-content:center">
        {{ $stoks->links() }}
    </div>
</div>
@endsection
