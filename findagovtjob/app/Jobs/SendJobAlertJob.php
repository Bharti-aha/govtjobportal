<?php

namespace App\Jobs;

use App\Mail\JobAlertMail;
use App\Models\Subscriber;
use App\Services\TelegramNotifier;
use App\Services\WhatsAppNotifier;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\Mail;

class SendJobAlertJob implements ShouldQueue
{
    use Queueable;

    /**
     * @param  array{
     *   subject:string,
     *   intro:string,
     *   body:string,
     *   cta_url:?string,
     *   cta_label:?string,
     *   topic:string,
     *   channels?:list<string>
     * }  $payload
     */
    public function __construct(public array $payload) {}

    /**
     * @return array{email:int,telegram:bool,whatsapp:int}
     */
    public function handle(TelegramNotifier $telegram, WhatsAppNotifier $whatsapp): array
    {
        $channels = $this->payload['channels'] ?? ['email', 'telegram', 'whatsapp'];
        $result = ['email' => 0, 'telegram' => false, 'whatsapp' => 0];

        if (in_array('email', $channels, true)) {
            $result['email'] = $this->sendEmails();
        }

        if (in_array('telegram', $channels, true)) {
            $result['telegram'] = $telegram->sendAlert($this->payload);
        }

        if (in_array('whatsapp', $channels, true)) {
            $result['whatsapp'] = $whatsapp->sendAlert($this->payload);
        }

        return $result;
    }

    private function sendEmails(): int
    {
        $topic = $this->payload['topic'] ?? 'all';
        $sent = 0;

        Subscriber::query()
            ->where('is_active', true)
            ->when($topic !== 'all', function ($query) use ($topic) {
                $query->where(function ($inner) use ($topic) {
                    $inner->where('topic', 'global')
                        ->orWhere('topic', 'like', '%'.$topic.'%');
                });
            })
            ->orderBy('id')
            ->chunkById(50, function ($subscribers) use (&$sent): void {
                foreach ($subscribers as $subscriber) {
                    Mail::to($subscriber->email)->send(new JobAlertMail(
                        alertSubject: $this->payload['subject'],
                        intro: $this->payload['intro'],
                        body: $this->payload['body'],
                        ctaUrl: $this->payload['cta_url'] ?: null,
                        ctaLabel: $this->payload['cta_label'] ?: null,
                    ));
                    $sent++;
                }
            });

        return $sent;
    }
}
