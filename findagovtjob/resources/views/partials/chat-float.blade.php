@php
  $settings = $siteSettings ?? \App\Models\Setting::site();
  $whatsapp = $settings['whatsapp'] ?? '';
  $whatsappUrl = $whatsapp === '' ? null : (str_starts_with($whatsapp, 'http') ? $whatsapp : 'https://wa.me/'.preg_replace('/\D+/', '', $whatsapp));
  $telegramUrl = $settings['telegram_url'] ?? '';
@endphp
@if($whatsappUrl || filled($telegramUrl))
  <div class="chat-float" aria-label="Chat shortcuts">
    @if(filled($telegramUrl))
      <a class="chat-float__btn chat-float__btn--telegram" href="{{ $telegramUrl }}" target="_blank" rel="noopener noreferrer" aria-label="Join Telegram">
        <span aria-hidden="true">✈</span>
        <span class="chat-float__label">Telegram</span>
      </a>
    @endif
    @if($whatsappUrl)
      <a class="chat-float__btn chat-float__btn--whatsapp" href="{{ $whatsappUrl }}" target="_blank" rel="noopener noreferrer" aria-label="Chat on WhatsApp">
        <span aria-hidden="true">✆</span>
        <span class="chat-float__label">WhatsApp</span>
      </a>
    @endif
  </div>
@endif
