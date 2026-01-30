<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Services\WhatsAppService;

class TestWhatsAppFinal extends Command
{
    protected $signature = 'app:test-wa-final';
    protected $description = 'Send a final live WhatsApp test';

    public function handle(WhatsAppService $whatsappService)
    {
        $this->info("Mengirim pesan test live ke WA Bos...");
        
        $success = $whatsappService->sendOwnerAlert(
            "✅ *KONEKSI BERHASIL! (Live Test)*\n\n" .
            "Selamat, Bos! Sistem Parcella sekarang sudah benar-benar terhubung ke nomor Anda.\n" .
            "Draf pesanan otomatis dan peringatan margin akan muncul di sini mulai sekarang."
        );

        if ($success) {
            $this->info("Mantap! Pesan berhasil dikirim.");
        } else {
            $this->error("Waduh, masih gagal. Coba pastikan HP-nya tetap online ya.");
        }
    }
}
