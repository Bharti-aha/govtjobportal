<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class TelegramNotifier
{
    public function configured(): bool
    {
        return filled(config('services.telegram.bot_token'))
            && filled(config('services.telegram.chat_id'));
    }

    /**
     * @param  array{subject?:string,intro?:string,body?:string,cta_url?:?string,cta_label?:?string}  $payload
     */
    public function sendAlert(array $payload): bool
    {
        if (! $this->configured()) {
            return false;
        }

        $lines = array_filter([
            '<b>'.e($payload['subject'] ?? 'FindAGovtJob update').'</b>',
            filled($payload['intro'] ?? null) ? e($payload['intro']) : null,
            filled($payload['body'] ?? null) ? e($payload['body']) : null,
            filled($payload['cta_url'] ?? null)
                ? '<a href="'.e($payload['cta_url']).'">'.e($payload['cta_label'] ?: 'View details').'</a>'
                : null,
        ]);

        return $this->sendMessage(implode("\n\n", $lines));
    }

    public function sendMessage(string $text): bool
    {
        if (! $this->configured()) {
            return false;
        }

        $token = config('services.telegram.bot_token');
        $chatId = config('services.telegram.chat_id');

        try {
            $response = Http::timeout(15)
                ->asForm()
                ->post("https://api.telegram.org/bot{$token}/sendMessage", [
                    'chat_id' => $chatId,
                    'text' => $text,
                    'parse_mode' => 'HTML',
                    'disable_web_page_preview' => false,
                ]);

            if (! $response->successful() || ! ($response->json('ok') ?? false)) {
                Log::warning('Telegram alert failed', [
                    'status' => $response->status(),
                    'body' => $response->json() ?? $response->body(),
                ]);

                return false;
            }

            return true;
        } catch (\Throwable $e) {
            Log::warning('Telegram alert exception', ['message' => $e->getMessage()]);

            return false;
        }
    }
}
