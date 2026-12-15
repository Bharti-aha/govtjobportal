<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class WhatsAppNotifier
{
    public function configured(): bool
    {
        return filled(config('services.whatsapp.token'))
            && filled(config('services.whatsapp.phone_number_id'))
            && filled(config('services.whatsapp.alert_to'));
    }

    /**
     * @return list<string>
     */
    public function recipients(): array
    {
        $raw = (string) config('services.whatsapp.alert_to', '');

        return collect(preg_split('/[\s,;]+/', $raw) ?: [])
            ->map(fn (string $n) => preg_replace('/\D+/', '', $n) ?? '')
            ->filter()
            ->values()
            ->all();
    }

    /**
     * @param  array{subject?:string,intro?:string,body?:string,cta_url?:?string,cta_label?:?string}  $payload
     */
    public function sendAlert(array $payload): int
    {
        if (! $this->configured()) {
            return 0;
        }

        $text = trim(implode("\n\n", array_filter([
            $payload['subject'] ?? 'FindAGovtJob update',
            $payload['intro'] ?? null,
            $payload['body'] ?? null,
            filled($payload['cta_url'] ?? null)
                ? (($payload['cta_label'] ?? 'View').': '.$payload['cta_url'])
                : null,
        ])));

        $sent = 0;
        foreach ($this->recipients() as $to) {
            if ($this->sendTo($to, $text, $payload)) {
                $sent++;
            }
        }

        return $sent;
    }

    /**
     * @param  array{subject?:string,intro?:string,body?:string,cta_url?:?string,cta_label?:?string}  $payload
     */
    public function sendTo(string $to, string $text, array $payload = []): bool
    {
        $token = config('services.whatsapp.token');
        $phoneNumberId = config('services.whatsapp.phone_number_id');
        $version = config('services.whatsapp.graph_version', 'v21.0');
        $template = config('services.whatsapp.template');

        $body = filled($template)
            ? $this->templatePayload($to, (string) $template, $payload)
            : [
                'messaging_product' => 'whatsapp',
                'to' => $to,
                'type' => 'text',
                'text' => [
                    'preview_url' => true,
                    'body' => mb_substr($text, 0, 4096),
                ],
            ];

        try {
            $response = Http::withToken((string) $token)
                ->timeout(20)
                ->post("https://graph.facebook.com/{$version}/{$phoneNumberId}/messages", $body);

            if (! $response->successful()) {
                Log::warning('WhatsApp alert failed', [
                    'to' => $to,
                    'status' => $response->status(),
                    'body' => $response->json() ?? $response->body(),
                ]);

                return false;
            }

            return true;
        } catch (\Throwable $e) {
            Log::warning('WhatsApp alert exception', [
                'to' => $to,
                'message' => $e->getMessage(),
            ]);

            return false;
        }
    }

    /**
     * @param  array{subject?:string,intro?:string,body?:string,cta_url?:?string,cta_label?:?string}  $payload
     * @return array<string, mixed>
     */
    private function templatePayload(string $to, string $template, array $payload): array
    {
        $bodyText = trim(implode(' — ', array_filter([
            $payload['subject'] ?? null,
            $payload['intro'] ?? null,
        ]))) ?: 'New government job update';

        return [
            'messaging_product' => 'whatsapp',
            'to' => $to,
            'type' => 'template',
            'template' => [
                'name' => $template,
                'language' => ['code' => config('services.whatsapp.template_lang', 'en')],
                'components' => [
                    [
                        'type' => 'body',
                        'parameters' => [
                            ['type' => 'text', 'text' => mb_substr($bodyText, 0, 1024)],
                        ],
                    ],
                ],
            ],
        ];
    }
}
