<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Pendaftar;
use Illuminate\Http\Request;

class PaymentController extends Controller
{
    /**
     * POST /api/payment/create
     * Mendapatkan URL Checkout TriPay untuk pendaftar
     */
    public function createPayment(Request $request)
    {
        $request->validate([
            'kode_pendaftar' => 'required|exists:pendaftars,kode',
            'nominal_pembayaran' => 'required|numeric|min:1000',
            'channel' => 'required|string',
        ]);

        $pendaftar = Pendaftar::where('kode', $request->kode_pendaftar)->firstOrFail();
        $nominal = (int)$request->nominal_pembayaran;

        $isProduction = env('TRIPAY_IS_PRODUCTION', false);
        $baseUrl = $isProduction ? env('TRIPAY_URL_PRODUCTION') : env('TRIPAY_URL_SANDBOX');
        $apiKey = env('TRIPAY_API_KEY');
        $privateKey = env('TRIPAY_PRIVATE_KEY');
        $merchantCode = env('TRIPAY_MERCHANT_CODE');

        if (!$apiKey || !$privateKey || !$merchantCode) {
            return response()->json(['success' => false, 'message' => 'Konfigurasi TriPay belum diatur.'], 500);
        }

        $signature = hash_hmac('sha256', $merchantCode . $pendaftar->kode . $nominal, $privateKey);

        $payload = [
            'method' => $request->channel,
            'merchant_ref' => $pendaftar->kode,
            'amount' => $nominal,
            'customer_name' => $pendaftar->nama_pimpinan,
            'customer_email' => $pendaftar->email,
            'customer_phone' => $pendaftar->no_telepon,
            'order_items' => [
                [
                    'sku' => 'KADIN-MEMBER',
                    'name' => 'Iuran Keanggotaan Kadin Jateng - ' . $pendaftar->nama_perusahaan,
                    'price' => $nominal,
                    'quantity' => 1,
                ],
            ],
            // Callback ke api callback URL
            'return_url' => rtrim(env('FRONTEND_URL', env('APP_URL')), '/') . '/cek-status?kode=' . $pendaftar->kode,
            'callback_url' => route('api.payment.callback'),
            'signature' => $signature,
            'expired_time' => now()->addDay()->timestamp,
        ];

        $ch = curl_init();
        curl_setopt_array($ch, [
            CURLOPT_FRESH_CONNECT => true,
            CURLOPT_URL => $baseUrl . '/transaction/create',
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_HEADER => false,
            CURLOPT_HTTPHEADER => ['Authorization: Bearer ' . $apiKey],
            CURLOPT_FAILONERROR => false,
            CURLOPT_POST => true,
            CURLOPT_POSTFIELDS => http_build_query($payload),
            CURLOPT_SSL_VERIFYPEER => false,
        ]);

        $response = curl_exec($ch);
        $error = curl_error($ch);
        curl_close($ch);

        if ($error) {
            return response()->json(['success' => false, 'message' => 'Gagal terhubung ke TriPay: ' . $error], 500);
        }

        $result = json_decode($response, true);

        if (!isset($result['success']) || !$result['success']) {
            return response()->json([
                'success' => false,
                'message' => $result['message'] ?? 'Terjadi kesalahan pada TriPay.',
            ], 400);
        }

        $data = $result['data'];

        // Update payment reference
        $pendaftar->update([
            'payment_reference' => $data['reference'],
            'payment_url' => $data['checkout_url'],
            'nominal_pembayaran' => $nominal,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Transaksi berhasil dibuat.',
            'data' => [
                'checkout_url' => $data['checkout_url'],
                'reference' => $data['reference']
            ]
        ]);
    }

    /**
     * POST /api/payment/callback
     * Webhook dari TriPay untuk update status otomatis
     */
    public function callback(Request $request)
    {
        $privateKey = env('TRIPAY_PRIVATE_KEY');
        $callbackSignature = $request->server('HTTP_X_CALLBACK_SIGNATURE');
        $json = $request->getContent();

        $signature = hash_hmac('sha256', $json, $privateKey);

        if ($signature !== $callbackSignature) {
            return response()->json(['success' => false, 'message' => 'Invalid signature'], 403);
        }

        $data = json_decode($json, true);
        $ref = $data['merchant_ref'] ?? null;
        $status = $data['status'] ?? null;

        if (!$ref)
            return response()->json(['success' => false, 'message' => 'No reference found']);

        $pendaftar = Pendaftar::where('kode', $ref)->first();
        if (!$pendaftar)
            return response()->json(['success' => false, 'message' => 'Pendaftar not found']);

        // Update jika PAID
        if ($status === 'PAID') {
            $pendaftar->update([
                'payment_status' => 'paid',
                'tanggal_bayar' => now(),
                'status' => 'proses_cetak',
            ]);
        }
        elseif (in_array($status, ['FAILED', 'EXPIRED'])) {
            $pendaftar->update(['payment_status' => strtolower($status)]);
        }

        return response()->json(['success' => true, 'message' => 'Callback processed']);
    }
}
