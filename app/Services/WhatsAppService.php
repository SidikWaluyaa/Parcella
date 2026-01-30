<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class WhatsAppService
{
    protected $token;
    protected $baseUrl;
    protected $ownerNumber;

    public function __construct()
    {
        $this->token = config('services.whatsapp.token');
        $this->baseUrl = config('services.whatsapp.base_url', 'https://api.fonnte.com');
        $this->ownerNumber = config('services.whatsapp.owner_number');
    }

    /**
     * Send a WhatsApp message.
     *
     * @param string $to Recipient phone number (e.g. 628123456789)
     * @param string $message The message content
     * @return bool
     */
    public function sendMessage($to, $message)
    {
        if (empty($this->token)) {
            Log::info("WhatsApp Mock Send to {$to}: {$message}");
            return true;
        }

        try {
            $response = Http::withHeaders([
                'Authorization' => $this->token,
            ])->post("{$this->baseUrl}/send", [
                'target' => $to,
                'message' => $message,
                'countryCode' => '62', // Default Indonesia
            ]);

            if ($response->successful()) {
                $data = $response->json();
                if (isset($data['status']) && $data['status'] === true) {
                    return true;
                }
                Log::error("WhatsApp API Logical Error: " . ($data['reason'] ?? 'Unknown reason'));
                return false;
            }

            Log::error("WhatsApp Notification HTTP Failed: " . $response->body());
            return false;
        } catch (\Exception $e) {
            Log::error("WhatsApp Notification Exception: " . $e->getMessage());
            return false;
        }
    }

    /**
     * Send alert to the business owner.
     */
    public function sendOwnerAlert($message)
    {
        if (empty($this->ownerNumber)) {
            Log::warning("WhatsApp Owner Number not configured.");
            return false;
        }

        return $this->sendMessage($this->ownerNumber, "⚠️ *PARCELLA ALERT* ⚠️\n\n" . $message);
    }
}
