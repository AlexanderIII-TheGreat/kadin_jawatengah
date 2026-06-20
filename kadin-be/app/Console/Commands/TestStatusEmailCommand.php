<?php
 
namespace App\Console\Commands;
 
use App\Models\Pendaftar;
use App\Mail\PendaftarMenungguVerifikasiMail;
use App\Mail\PendaftarMenungguPembayaranMail;
use App\Mail\PendaftarProsesCetakMail;
use App\Mail\PendaftarSiapDiambilMail;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Mail;
 
class TestStatusEmailCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'email:test-status {kode} {status} {--to=}';
 
    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Kirim email uji coba status pendaftaran tertentu berdasarkan kode pendaftar';
 
    /**
     * Execute the console command.
     */
    public function handle()
    {
        $kode = $this->argument('kode');
        $status = $this->argument('status');
        $to = $this->option('to');
 
        $pendaftar = Pendaftar::where('kode', $kode)->first();
 
        if (!$pendaftar) {
            $this->error("Pendaftar dengan kode '{$kode}' tidak ditemukan!");
            return Command::FAILURE;
        }
 
        $recipient = $to ?: $pendaftar->email;
        $this->info("Mengirim email simulasi status '{$status}' ke: {$recipient}");
 
        try {
            $mailable = match ($status) {
                'menunggu_verifikasi' => new PendaftarMenungguVerifikasiMail($pendaftar),
                'menunggu_pembayaran' => new PendaftarMenungguPembayaranMail($pendaftar),
                'proses_cetak'        => new PendaftarProsesCetakMail($pendaftar),
                'siap_diambil'        => new PendaftarSiapDiambilMail($pendaftar),
                default               => null
            };
 
            if (!$mailable) {
                $this->error("Status '{$status}' tidak valid. Pilih: menunggu_verifikasi, menunggu_pembayaran, proses_cetak, siap_diambil");
                return Command::FAILURE;
            }
 
            Mail::to($recipient)->send($mailable);
            $this->info("✓ Email berhasil dikirim!");
 
            return Command::SUCCESS;
        } catch (\Exception $e) {
            $this->error("✗ Gagal mengirim email: " . $e->getMessage());
            return Command::FAILURE;
        }
    }
}
