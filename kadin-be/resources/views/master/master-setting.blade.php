@extends('layouts.sidebar')

@section('title', 'Pengaturan')

@section('content')
<style>
    :root { --primary: #131D80; --accent: #FEC60D; }
    .sett-card { background:white;border-radius:14px;padding:24px;box-shadow:0 2px 8px rgba(0,0,0,0.05);margin-bottom:20px; }
    .sett-title { font-size:13px;font-weight:800;color:var(--primary);text-transform:uppercase;letter-spacing:.5px;border-bottom:2px solid #eef0fb;padding-bottom:10px;margin-bottom:18px;display:flex;align-items:center;gap:8px; }
    .form-label { font-size:12px;font-weight:700;color:#4a5568;display:block;margin-bottom:6px; }
    .form-input { padding:9px 12px;border:1px solid #e2e8f0;border-radius:8px;font-size:13px;width:100%;box-sizing:border-box; }
    .form-input:focus { outline:none;border-color:var(--primary); }
    .form-select { padding:9px 12px;border:1px solid #e2e8f0;border-radius:8px;font-size:13px;background:white;width:100%; }
    .btn-save { display:inline-flex;align-items:center;gap:6px;padding:9px 20px;background:var(--primary);color:white;border:none;border-radius:8px;font-size:13px;font-weight:700;cursor:pointer; }
    .btn-save:hover { background:#0f1660; }
    .btn-danger { display:inline-flex;align-items:center;gap:6px;padding:6px 14px;background:#fee2e2;color:#dc2626;border:none;border-radius:7px;font-size:12px;font-weight:600;cursor:pointer; }
    .ttd-grid { display:grid;grid-template-columns:repeat(auto-fill,minmax(240px,1fr));gap:14px; }
    .ttd-item { border:1px solid #e2e8f0;border-radius:10px;padding:14px;background:#f8fafc; }
    .ttd-item.has-ttd { border-color:#bbf7d0;background:#f0fdf4; }
    .ttd-img { width:100%;max-height:80px;object-fit:contain;border-radius:6px;background:white;border:1px solid #e2e8f0;padding:4px;box-sizing:border-box; }
    .preview-img { width:140px;height:80px;object-fit:contain;border:1px solid #e2e8f0;border-radius:8px;background:white;padding:4px; }
    .alert-success { background:#d1fae5;color:#065f46;border:1px solid #a7f3d0;border-radius:10px;padding:12px 16px;font-size:13px;margin-bottom:16px;display:flex;align-items:center;gap:8px; }
</style>

@if(session('success'))
<div class="alert-success"><i class="fas fa-check-circle"></i> {{ session('success') }}</div>
@endif

{{-- QRIS --}}
<div class="sett-card">
    <div class="sett-title"><i class="fas fa-qrcode"></i> Gambar QRIS Pembayaran</div>
    <div style="display:flex;gap:24px;align-items:flex-start;flex-wrap:wrap">
        <div>
            @if($qrisPath && Storage::disk('public')->exists($qrisPath))
                <img src="{{ Storage::disk('public')->url($qrisPath) }}" style="width:160px;height:160px;object-fit:contain;border:2px solid #e2e8f0;border-radius:12px;background:white;padding:4px">
                <p style="font-size:11px;color:#22c55e;margin-top:6px"><i class="fas fa-check-circle"></i> QRIS aktif</p>
            @else
                <div style="width:160px;height:160px;border:2px dashed #e2e8f0;border-radius:12px;display:flex;align-items:center;justify-content:center;color:#9ca3af;font-size:12px">Belum ada</div>
            @endif
        </div>
        <form action="{{ route('master.setting.upload-qris') }}" method="POST" enctype="multipart/form-data" style="flex:1;min-width:220px">
            @csrf
            <div style="margin-bottom:12px">
                <label class="form-label">{{ $qrisPath ? 'Ganti' : 'Upload' }} Gambar QRIS</label>
                <input type="file" name="qris_image" class="form-input" accept="image/*" style="padding:6px;cursor:pointer">
                @error('qris_image')<p style="color:#dc2626;font-size:12px;margin-top:4px">{{ $message }}</p>@enderror
            </div>
            <button type="submit" class="btn-save"><i class="fas fa-upload"></i> Simpan QRIS</button>
        </form>
    </div>
</div>

{{-- TTD KADIN Jateng --}}
<div class="sett-card">
    <div class="sett-title"><i class="fas fa-signature"></i> TTD + Cap KADIN Jawa Tengah</div>
    <p style="font-size:12px;color:#9ca3af;margin-bottom:16px">Tanda tangan + cap resmi KADIN Jawa Tengah. Akan muncul di kolom kanan sertifikat (Ketua Umum Harry Nuryanto Soediro). Format PNG transparan.</p>
    <div style="display:flex;gap:24px;align-items:flex-start;flex-wrap:wrap">
        <div>
            @if($ttdKadinPath && Storage::disk('public')->exists($ttdKadinPath))
                <img src="{{ Storage::disk('public')->url($ttdKadinPath) }}" class="preview-img" style="width:200px;height:120px">
                <p style="font-size:11px;color:#22c55e;margin-top:6px"><i class="fas fa-check-circle"></i> TTD aktif</p>
            @else
                <div style="width:200px;height:100px;border:2px dashed #e2e8f0;border-radius:10px;display:flex;align-items:center;justify-content:center;color:#9ca3af;font-size:12px">Belum ada</div>
            @endif
        </div>
        <form action="{{ route('master.setting.upload-ttd-kadin') }}" method="POST" enctype="multipart/form-data" style="flex:1;min-width:220px">
            @csrf
            <div style="margin-bottom:12px">
                <label class="form-label">{{ $ttdKadinPath ? 'Ganti' : 'Upload' }} TTD KADIN Jateng</label>
                <input type="file" name="ttd_kadin" class="form-input" accept="image/png,image/jpeg" style="padding:6px;cursor:pointer">
                @error('ttd_kadin')<p style="color:#dc2626;font-size:12px;margin-top:4px">{{ $message }}</p>@enderror
            </div>
            <button type="submit" class="btn-save"><i class="fas fa-upload"></i> Simpan TTD</button>
        </form>
    </div>
</div>

{{-- TTD Per Kota --}}
<div class="sett-card">
    <div class="sett-title"><i class="fas fa-map-marker-alt"></i> TTD + Cap Ketua KADIN per Kota/Kabupaten</div>
    <p style="font-size:12px;color:#9ca3af;margin-bottom:16px">Upload TTD Ketua KADIN masing-masing kota. Akan muncul di kolom kiri sertifikat sesuai kota pendaftar. Format PNG transparan.</p>

    {{-- Form Upload TTD Kota --}}
    <form action="{{ route('master.setting.upload-ttd-kota') }}" method="POST" enctype="multipart/form-data"
        style="background:#f8fafc;border:1px solid #e2e8f0;border-radius:12px;padding:16px;margin-bottom:20px">
        @csrf
        <div style="display:grid;grid-template-columns:1fr 1.5fr auto;gap:10px;align-items:flex-end">
            <div>
                <label class="form-label">Kota/Kabupaten</label>
                <select name="kota" class="form-select" required>
                    <option value="">-- Pilih Kota --</option>
                    @foreach($kotaList as $k)
                        <option value="{{ $k }}">{{ $k }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="form-label">File TTD (PNG transparan)</label>
                <input type="file" name="ttd_kota" class="form-input" accept="image/png,image/jpeg" style="padding:6px;cursor:pointer" required>
            </div>
            <div>
                <button type="submit" class="btn-save"><i class="fas fa-upload"></i> Upload</button>
            </div>
        </div>
        @error('ttd_kota')<p style="color:#dc2626;font-size:12px;margin-top:6px">{{ $message }}</p>@enderror
    </form>

    {{-- Grid TTD Per Kota --}}
    <div class="ttd-grid">
        @foreach($kotaList as $kota)
            @php $path = $ttdKotas[$kota] ?? null; @endphp
            <div class="ttd-item {{ $path ? 'has-ttd' : '' }}">
                <p style="font-size:12px;font-weight:700;color:#374151;margin-bottom:8px">{{ $kota }}</p>
                @if($path && Storage::disk('public')->exists($path))
                    <img src="{{ Storage::disk('public')->url($path) }}" class="ttd-img">
                    <div style="display:flex;justify-content:flex-end;margin-top:8px">
                        <form action="{{ route('master.setting.delete-ttd-kota') }}" method="POST">
                            @csrf
                            <input type="hidden" name="kota" value="{{ $kota }}">
                            <button type="submit" class="btn-danger" onclick="return confirm('Hapus TTD {{ $kota }}?')">
                                <i class="fas fa-trash"></i> Hapus
                            </button>
                        </form>
                    </div>
                @else
                    <div style="height:50px;border:1px dashed #e2e8f0;border-radius:6px;display:flex;align-items:center;justify-content:center;color:#d1d5db;font-size:11px">
                        Belum ada TTD
                    </div>
                @endif
            </div>
        @endforeach
    </div>
</div>

{{-- Profile --}}
<div class="sett-card">
    <div class="sett-title"><i class="fas fa-user-circle"></i> Profil Admin</div>
    <a href="{{ route('profile.edit') }}" class="btn-save"><i class="fas fa-edit"></i> Edit Profil & Password</a>
</div>

@endsection