@extends('layouts.sidebar')

@section('title', 'Dashboard - Admin Panel')

@section('page-title', 'Dashboard')

@section('content')
<style>
    .stats-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
        gap: 20px;
        margin-bottom: 28px;
    }

    .stat-card {
        background: white;
        border-radius: 14px;
        padding: 22px 24px;
        box-shadow: 0 2px 10px rgba(0, 0, 0, 0.06);
        transition: transform 0.25s, box-shadow 0.25s;
        display: flex;
        align-items: center;
        gap: 18px;
    }

    .stat-card:hover {
        transform: translateY(-3px);
        box-shadow: 0 8px 20px rgba(0, 0, 0, 0.1);
    }

    .stat-icon {
        width: 52px;
        height: 52px;
        border-radius: 14px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 22px;
        flex-shrink: 0;
    }

    .stat-icon.indigo  { background: #e8eaf5; color: #131D80; }
    .stat-icon.yellow  { background: #fffbeb; color: #D4A017; }
    .stat-icon.sky     { background: #e0f2fe; color: #0284c7; }
    .stat-icon.violet  { background: #ede9fe; color: #7c3aed; }
    .stat-icon.emerald { background: #d1fae5; color: #059669; }

    .stat-info { flex: 1; }

    .stat-label {
        font-size: 12px;
        color: #718096;
        font-weight: 500;
        margin-bottom: 4px;
        text-transform: uppercase;
        letter-spacing: 0.04em;
    }

    .stat-value {
        font-size: 30px;
        font-weight: 700;
        color: #1a202c;
        line-height: 1;
    }

    /* Progress bar row */
    .progress-row {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 16px;
        margin-bottom: 28px;
    }

    .progress-card {
        background: white;
        border-radius: 14px;
        padding: 18px 20px;
        box-shadow: 0 2px 10px rgba(0, 0, 0, 0.06);
    }

    .progress-label {
        font-size: 12px;
        font-weight: 600;
        color: #4a5568;
        margin-bottom: 10px;
    }

    .progress-bar {
        height: 8px;
        border-radius: 99px;
        background: #edf2f7;
        overflow: hidden;
        margin-bottom: 8px;
    }

    .progress-fill {
        height: 100%;
        border-radius: 99px;
        transition: width 1s ease;
    }

    .progress-count {
        font-size: 20px;
        font-weight: 700;
        color: #1a202c;
    }

    /* Table card */
    .table-card {
        background: white;
        border-radius: 14px;
        padding: 24px;
        box-shadow: 0 2px 10px rgba(0, 0, 0, 0.06);
    }

    .card-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 18px;
        padding-bottom: 14px;
        border-bottom: 1px solid #e2e8f0;
    }

    .card-title {
        font-size: 16px;
        font-weight: 700;
        color: #1a202c;
    }

    .card-action {
        font-size: 13px;
        color: #131D80;
        text-decoration: none;
        font-weight: 500;
        transition: color 0.2s;
    }

    .card-action:hover { color: #0a1250; }

    .dash-table { width: 100%; border-collapse: collapse; }
    .dash-table th {
        font-size: 11px;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.05em;
        color: #a0aec0;
        padding: 0 12px 12px;
        text-align: left;
    }
    .dash-table td {
        padding: 12px;
        font-size: 13.5px;
        color: #2d3748;
        border-bottom: 1px solid #f7fafc;
    }
    .dash-table tr:last-child td { border-bottom: none; }
    .dash-table tr:hover td { background: #f7fafc; }

    .badge {
        display: inline-block;
        padding: 3px 10px;
        border-radius: 99px;
        font-size: 11px;
        font-weight: 600;
    }
    .badge-warning  { background: #fefce8; color: #a16207; }
    .badge-info     { background: #e0f2fe; color: #0369a1; }
    .badge-primary  { background: #ede9fe; color: #6d28d9; }
    .badge-success  { background: #dcfce7; color: #16a34a; }
    .badge-secondary{ background: #f1f5f9; color: #64748b; }

    .empty-state {
        text-align: center;
        padding: 40px;
        color: #a0aec0;
        font-size: 14px;
    }
    .empty-state i { font-size: 40px; display: block; margin-bottom: 12px; opacity: 0.4; }

    @media (max-width: 1024px) {
        .progress-row { grid-template-columns: repeat(2, 1fr); }
    }
    @media (max-width: 640px) {
        .progress-row { grid-template-columns: 1fr; }
    }
</style>

@php
    $total = $stats['total'] ?? 0;
    $pct = fn($val) => $total > 0 ? round(($val / $total) * 100) : 0;
@endphp

{{-- ─── Stat Cards ─────────────────────────────────────────────────────────── --}}
<div class="stats-grid">
    <div class="stat-card">
        <div class="stat-icon indigo"><i class="fas fa-users"></i></div>
        <div class="stat-info">
            <div class="stat-label">Total Penftar</div>
            <div class="stat-value">{{ number_format($stats['total']) }}</div>
        </div>
    </div>

    <div class="stat-card">
        <div class="stat-icon yellow"><i class="fas fa-hourglass-half"></i></div>
        <div class="stat-info">
            <div class="stat-label">Menunggu Verifikasi</div>
            <div class="stat-value">{{ number_format($stats['menunggu_verifikasi']) }}</div>
        </div>
    </div>

    <div class="stat-card">
        <div class="stat-icon sky"><i class="fas fa-money-bill-wave"></i></div>
        <div class="stat-info">
            <div class="stat-label">Menunggu Pembayaran</div>
            <div class="stat-value">{{ number_format($stats['menunggu_pembayaran']) }}</div>
        </div>
    </div>

    <div class="stat-card">
        <div class="stat-icon violet"><i class="fas fa-print"></i></div>
        <div class="stat-info">
            <div class="stat-label">Proses Cetak</div>
            <div class="stat-value">{{ number_format($stats['proses_cetak']) }}</div>
        </div>
    </div>

    <div class="stat-card">
        <div class="stat-icon emerald"><i class="fas fa-check-circle"></i></div>
        <div class="stat-info">
            <div class="stat-label">Siap Diambil</div>
            <div class="stat-value">{{ number_format($stats['siap_diambil']) }}</div>
        </div>
    </div>
</div>

{{-- ─── Progress per Status ────────────────────────────────────────────────── --}}
<div class="progress-row">
    <div class="progress-card">
        <div class="progress-label">⏳ Menunggu Verifikasi</div>
        <div class="progress-bar">
            <div class="progress-fill" style="width:{{ $pct($stats['menunggu_verifikasi']) }}%; background:#D4A017;"></div>
        </div>
        <div class="progress-count">{{ $stats['menunggu_verifikasi'] }}</div>
    </div>
    <div class="progress-card">
        <div class="progress-label">💳 Menunggu Pembayaran</div>
        <div class="progress-bar">
            <div class="progress-fill" style="width:{{ $pct($stats['menunggu_pembayaran']) }}%; background:#0284c7;"></div>
        </div>
        <div class="progress-count">{{ $stats['menunggu_pembayaran'] }}</div>
    </div>
    <div class="progress-card">
        <div class="progress-label">🖨️ Proses Cetak Sertifikat</div>
        <div class="progress-bar">
            <div class="progress-fill" style="width:{{ $pct($stats['proses_cetak']) }}%; background:#7c3aed;"></div>
        </div>
        <div class="progress-count">{{ $stats['proses_cetak'] }}</div>
    </div>
    <div class="progress-card">
        <div class="progress-label">✅ Siap Diambil</div>
        <div class="progress-bar">
            <div class="progress-fill" style="width:{{ $pct($stats['siap_diambil']) }}%; background:#059669;"></div>
        </div>
        <div class="progress-count">{{ $stats['siap_diambil'] }}</div>
    </div>
</div>

{{-- ─── Tabel Pendaftar Terbaru ────────────────────────────────────────────── --}}
<div class="table-card">
    <div class="card-header">
        <h3 class="card-title">Pendaftar Terbaru</h3>
        <a href="{{ route('master.pendaftar.index') }}" class="card-action">
            Lihat Semua <i class="fas fa-arrow-right"></i>
        </a>
    </div>

    @if($pendaftarTerbaru->isEmpty())
        <div class="empty-state">
            <i class="fas fa-inbox"></i>
            Belum ada data pendaftar.
        </div>
    @else
        <table class="dash-table">
            <thead>
                <tr>
                    <th>Kode</th>
                    <th>Nama Perusahaan</th>
                    <th>Jenis Usaha</th>
                    <th>Kota</th>
                    <th>Status</th>
                    <th>Didaftarkan</th>
                </tr>
            </thead>
            <tbody>
                @foreach($pendaftarTerbaru as $p)
                @php
                    $badgeClass = match($p->status) {
                        'menunggu_verifikasi' => 'badge-warning',
                        'menunggu_pembayaran' => 'badge-info',
                        'proses_cetak'        => 'badge-primary',
                        'siap_diambil'        => 'badge-success',
                        default               => 'badge-secondary',
                    };
                @endphp
                <tr>
                    <td><code style="font-size:12px; background:#f7fafc; padding:2px 6px; border-radius:4px;">{{ $p->kode }}</code></td>
                    <td><strong>{{ $p->nama_perusahaan }}</strong></td>
                    <td>{{ $p->jenisUsaha?->nama ?? '-' }}</td>
                    <td>{{ $p->kota ?? '-' }}</td>
                    <td><span class="badge {{ $badgeClass }}">{{ $p->status_label }}</span></td>
                    <td style="color:#a0aec0; font-size:12px;">{{ $p->created_at->diffForHumans() }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    @endif
</div>
@endsection
