<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pendaftaran Terverifikasi - Kadin Jawa Tengah</title>
    <style>
        body {
            font-family: 'Inter', Helvetica, Arial, sans-serif;
            background-color: #f8fafc;
            margin: 0;
            padding: 0;
            -webkit-font-smoothing: antialiased;
            color: #334155;
        }
        .wrapper {
            width: 100%;
            background-color: #f8fafc;
            padding: 40px 20px;
            box-sizing: border-box;
        }
        .container {
            max-width: 600px;
            margin: 0 auto;
            background-color: #ffffff;
            border-radius: 16px;
            overflow: hidden;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05), 0 2px 4px -2px rgba(0, 0, 0, 0.05);
            border: 1px solid #f1f5f9;
        }
        .header {
            background-color: #0f172a;
            padding: 32px;
            text-align: center;
            border-bottom: 4px solid #e2a93b;
        }
        .header h1 {
            color: #ffffff;
            margin: 0;
            font-size: 20px;
            font-weight: 700;
            letter-spacing: 0.05em;
        }
        .header p {
            color: #94a3b8;
            margin: 4px 0 0 0;
            font-size: 12px;
            text-transform: uppercase;
            letter-spacing: 0.1em;
        }
        .content {
            padding: 40px 32px;
        }
        .welcome-text {
            font-size: 16px;
            line-height: 1.6;
            margin-bottom: 24px;
        }
        .welcome-text strong {
            color: #0f172a;
        }
        
        /* Progress Tracker */
        .progress-tracker {
            margin: 32px 0;
            padding: 20px;
            background-color: #f8fafc;
            border-radius: 12px;
            border: 1px dashed #e2e8f0;
        }
        .progress-title {
            font-size: 13px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            color: #64748b;
            margin-bottom: 16px;
            text-align: center;
        }
        .steps {
            display: flex;
            justify-content: space-between;
            align-items: center;
            position: relative;
        }
        .step-item {
            flex: 1;
            text-align: center;
            position: relative;
            z-index: 2;
        }
        .step-badge {
            width: 36px;
            height: 36px;
            line-height: 36px;
            border-radius: 50%;
            background-color: #cbd5e1;
            color: #64748b;
            font-size: 14px;
            font-weight: 700;
            margin: 0 auto 8px auto;
            transition: all 0.3s ease;
            display: inline-block;
        }
        .step-badge.active {
            background-color: #e2a93b;
            color: #0f172a;
            box-shadow: 0 0 0 4px rgba(226, 169, 59, 0.2);
        }
        .step-badge.completed {
            background-color: #0f172a;
            color: #ffffff;
        }
        .step-label {
            font-size: 11px;
            font-weight: 600;
            color: #64748b;
        }
        .step-label.active {
            color: #0f172a;
            font-weight: 700;
        }
        .step-label.completed {
            color: #0f172a;
        }
        
        /* Detail Table */
        .detail-card {
            border: 1px solid #e2e8f0;
            border-radius: 12px;
            overflow: hidden;
            margin-bottom: 32px;
        }
        .detail-title {
            background-color: #f1f5f9;
            padding: 12px 20px;
            font-weight: 700;
            font-size: 14px;
            color: #334155;
            border-bottom: 1px solid #e2e8f0;
        }
        .detail-table {
            width: 100%;
            border-collapse: collapse;
        }
        .detail-table td {
            padding: 12px 20px;
            font-size: 14px;
            border-bottom: 1px solid #f1f5f9;
        }
        .detail-table tr:last-child td {
            border-bottom: none;
        }
        .detail-label {
            color: #64748b;
            width: 35%;
            font-weight: 500;
        }
        .detail-val {
            color: #0f172a;
            font-weight: 600;
        }
        
        /* Button */
        .btn-container {
            text-align: center;
            margin: 32px 0;
        }
        .btn {
            display: inline-block;
            background-color: #10b981;
            color: #ffffff;
            text-decoration: none;
            padding: 14px 28px;
            border-radius: 8px;
            font-weight: 600;
            font-size: 15px;
            box-shadow: 0 4px 6px -1px rgba(16, 185, 129, 0.2);
            transition: background-color 0.2s ease;
        }
        .btn:hover {
            background-color: #059669;
        }
        
        .footer {
            background-color: #f1f5f9;
            padding: 24px;
            text-align: center;
            font-size: 12px;
            color: #64748b;
            border-top: 1px solid #e2e8f0;
        }
        .footer p {
            margin: 4px 0;
            line-height: 1.5;
        }
        .footer a {
            color: #0f172a;
            text-decoration: underline;
        }
    </style>
</head>
<body>
    <div class="wrapper">
        <div class="container">
            <!-- Header -->
            <div class="header">
                <h1>KADIN JAWA TENGAH</h1>
                <p>Kamar Dagang dan Industri Jawa Tengah</p>
            </div>
            
            <!-- Content -->
            <div class="content">
                <div class="welcome-text" style="text-align: center;">
                    <span style="font-size: 40px;">✅</span>
                    <h2 style="color: #0f172a; margin-top: 8px; margin-bottom: 8px;">Pendaftaran Anda Terverifikasi!</h2>
                    <p style="color: #64748b; margin-top: 0;">Silakan lakukan pembayaran iuran keanggotaan Anda.</p>
                </div>

                <div class="welcome-text">
                    Yth. <strong>{{ $pendaftar->nama_lengkap }}</strong>,<br><br>
                    Kabar baik! Berkas pendaftaran keanggotaan Kadin Jawa Tengah untuk <strong>{{ $pendaftar->nama_perusahaan }}</strong> telah berhasil <strong>diverifikasi</strong> oleh admin kami. Langkah selanjutnya adalah menyelesaikan pembayaran iuran keanggotaan.
                </div>
                
                <!-- Progress Tracker -->
                <div class="progress-tracker">
                    <div class="progress-title">Status Sertifikat Anda</div>
                    <div class="steps">
                        <div class="step-item">
                            <div class="step-badge completed">✓</div>
                            <div class="step-label completed">Verifikasi</div>
                        </div>
                        <div class="step-item">
                            <div class="step-badge active">2</div>
                            <div class="step-label active">Pembayaran</div>
                        </div>
                        <div class="step-item">
                            <div class="step-badge">3</div>
                            <div class="step-label">Penerbitan</div>
                        </div>
                        <div class="step-item">
                            <div class="step-badge">4</div>
                            <div class="step-label">Siap Diambil</div>
                        </div>
                    </div>
                </div>
                
                <!-- Detail Card -->
                <div class="detail-card">
                    <div class="detail-title">Rincian Tagihan</div>
                    <table class="detail-table">
                        <tr>
                            <td class="detail-label">Kode Pendaftaran</td>
                            <td class="detail-val"><span style="background-color: #f1f5f9; padding: 4px 8px; border-radius: 4px; font-family: monospace;">{{ $pendaftar->kode }}</span></td>
                        </tr>
                        <tr>
                            <td class="detail-label">Nama Perusahaan</td>
                            <td class="detail-val">{{ $pendaftar->nama_perusahaan }}</td>
                        </tr>
                        <tr>
                            <td class="detail-label">Nominal Iuran</td>
                            <td class="detail-val" style="color: #10b981; font-size: 16px;">Rp {{ number_format($pendaftar->nominal_pembayaran, 0, ',', '.') }}</td>
                        </tr>
                        <tr>
                            <td class="detail-label">Status Bayar</td>
                            <td class="detail-val" style="color: #ef4444;">❌ Belum Dibayar</td>
                        </tr>
                    </table>
                </div>

                <div class="welcome-text">
                    Silakan klik tombol di bawah untuk diarahkan ke halaman pembayaran keanggotaan. Pembayaran didukung berbagai metode instan (QRIS, Virtual Account, Retail Store).
                </div>
                
                <!-- Button -->
                <div class="btn-container">
                    <a href="{{ rtrim(env('FRONTEND_URL', 'http://localhost:3000'), '/') . '/cek-status?kode=' . $pendaftar->kode }}" class="btn">
                        💳 Bayar Iuran Sekarang
                    </a>
                </div>
                
                <div class="welcome-text" style="font-size: 14px; color: #64748b; text-align: center; border-top: 1px solid #f1f5f9; padding-top: 16px;">
                    Setelah pembayaran Anda sukses, sistem kami akan langsung memproses nomor registrasi dan pencetakan sertifikat fisik Anda.
                </div>
            </div>
            
            <!-- Footer -->
            <div class="footer">
                <p><strong>Kamar Dagang dan Industri (KADIN) Jawa Tengah</strong></p>
                <p>Jl. Pahlawan No.11-15, Semarang, Jawa Tengah</p>
                <p>Website: <a href="https://kadinjateng.com" target="_blank">kadinjateng.com</a> | Email: info@kadinjateng.com</p>
                <p style="margin-top: 16px; font-size: 11px; color: #94a3b8;">Email ini dikirim secara otomatis oleh sistem. Harap tidak membalas email ini.</p>
            </div>
        </div>
    </div>
</body>
</html>
