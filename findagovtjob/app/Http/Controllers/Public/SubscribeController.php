<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Subscriber;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class SubscribeController extends Controller
{
    public function __invoke(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'email' => ['required', 'email', 'max:255'],
            'topic' => ['nullable', 'string', 'max:100'],
            'topics' => ['nullable', 'array'],
            'topics.*' => ['string', 'max:40'],
        ]);

        $topic = $data['topic'] ?? 'global';
        if (! empty($data['topics'])) {
            $topic = implode(',', $data['topics']);
        }

        Subscriber::query()->updateOrCreate(
            ['email' => $data['email']],
            [
                'topic' => $topic,
                'is_active' => true,
                'consented_at' => now(),
            ]
        );

        return back()->with(
            'subscribe_ok',
            '✓ Free Job Alerts activated! We saved your email for Sarkari updates.'
        );
    }
}
