@extends('layouts.sidebar')
@section('title', 'Stok Nomor Sertifikat')
@section('content')
<div style="max-width:420px;margin:80px auto">
    <div style="background:white;border-radius:16px;padding:36px;box-shadow:0 4px 24px rgba(0,0,0,0.08)">
        <div style="text-align:center;margin-bottom:28px">
            <div style="width:56px;height:56px;background:#eef0fb;border-radius:14px;display:flex;align-items:center;justify-content:center;margin:0 auto 14px">
                <i class="fas fa-lock" style="font-size:22px;color:#131D80"></i>
            </div>
            <h2 style="font-size:18px;font-weight:700;color:#1a202c;margin:0 0 6px">Menu Stok Nomor</h2>
            <p style="font-size:13px;color:#9ca3af;margin:0">Masukkan password untuk mengakses menu ini</p>
        </div>

        @if(session('error'))
        <div style="background:#fee2e2;color:#dc2626;border-radius:8px;padding:10px 14px;font-size:13px;margin-bottom:16px">
            <i class="fas fa-exclamation-circle"></i> {{ session('error') }}
        </div>
        @endif

        <form method="POST" action="{{ route('master.stok-nomor.login') }}">
            @csrf
            <div style="margin-bottom:16px">
                <label style="display:block;font-size:12px;font-weight:700;color:#4a5568;margin-bottom:6px">Password</label>
                <input type="password" name="stok_password" autofocus
                    style="width:100%;padding:10px 14px;border:1px solid #e2e8f0;border-radius:8px;font-size:14px;box-sizing:border-box"
                    placeholder="Masukkan password">
            </div>
            <button type="submit"
                style="width:100%;padding:11px;background:#131D80;color:white;border:none;border-radius:8px;font-size:14px;font-weight:700;cursor:pointer">
                <i class="fas fa-unlock-alt"></i> Masuk
            </button>
        </form>
    </div>
</div>
@endsection
