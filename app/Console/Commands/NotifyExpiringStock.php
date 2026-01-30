<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\StockBatch;
use App\Services\WhatsAppService;

class NotifyExpiringStock extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:notify-expiring-stock';

    protected $description = 'Send WhatsApp notifications for items near expiry date.';

    public function handle(WhatsAppService $whatsappService)
    {
        $expiringBatches = StockBatch::with('item')
            ->where('current_quantity', '>', 0)
            ->whereNotNull('expiry_date')
            ->where('expiry_date', '<=', now()->addDays(30))
            ->orderBy('expiry_date', 'asc')
            ->get();

        if ($expiringBatches->isEmpty()) {
            $this->info("No expiring batches found.");
            return;
        }

        $message = "⏰ *PENGINGAT KADALUARSA*\n\n";
        $message .= "Beberapa stok akan segera kadaluarsa dalam 30 hari ke depan:\n\n";

        foreach ($expiringBatches as $batch) {
            $daysLeft = now()->diffInDays($batch->expiry_date, false);
            $message .= "• *{$batch->item->name}*\n";
            $message .= "  Exp: {$batch->expiry_date->format('d/m/Y')} ({$daysLeft} hari lagi)\n";
            $message .= "  Sisa: {$batch->current_quantity} {$batch->item->unit}\n\n";
        }

        $message .= "Mohon prioritized penggunaan batch-batch di atas dalam produksi.";

        $whatsappService->sendOwnerAlert($message);
        $this->info("Notification sent for " . $expiringBatches->count() . " batches.");
    }
}
