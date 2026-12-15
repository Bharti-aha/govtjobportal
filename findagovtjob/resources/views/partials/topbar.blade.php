@php
  $settings = $siteSettings ?? \App\Models\Setting::siteDefaults();
  $timezone = $settings['timezone'] ?? 'Asia/Kolkata';
@endphp
<div class="topbar">
  <div class="container">
    <span class="topbar-tagline">{{ $settings['tagline'] }}</span>
    <span class="topbar-date">{{ now()->timezone($timezone)->format('l, d F Y') }}</span>
    <div class="topbar-right">
      @if(!empty($settings['contact_email']) || !empty($settings['whatsapp']) || !empty($settings['facebook_url']) || !empty($settings['telegram_url']) || !empty($settings['twitter_url']) || !empty($settings['youtube_url']))
        <div class="topbar-social" aria-label="Social links">
          @if(!empty($settings['facebook_url']))
            <a href="{{ $settings['facebook_url'] }}" target="_blank" rel="noopener noreferrer">Facebook</a>
          @endif
          @if(!empty($settings['telegram_url']))
            <a href="{{ $settings['telegram_url'] }}" target="_blank" rel="noopener noreferrer">Telegram</a>
          @endif
          @if(!empty($settings['twitter_url']))
            <a href="{{ $settings['twitter_url'] }}" target="_blank" rel="noopener noreferrer">X</a>
          @endif
          @if(!empty($settings['youtube_url']))
            <a href="{{ $settings['youtube_url'] }}" target="_blank" rel="noopener noreferrer">YouTube</a>
          @endif
          @if(!empty($settings['whatsapp']))
            @php
              $wa = $settings['whatsapp'];
              $waUrl = str_starts_with($wa, 'http') ? $wa : 'https://wa.me/'.preg_replace('/\D+/', '', $wa);
            @endphp
            <a href="{{ $waUrl }}" target="_blank" rel="noopener noreferrer">WhatsApp</a>
          @endif
          @if(!empty($settings['contact_email']))
            <a href="mailto:{{ $settings['contact_email'] }}">Email</a>
          @endif
        </div>
      @endif
      <div class="lang-toggle" aria-label="Language switcher">
        <a href="?lang=en" class="active">English</a>
        <a href="?lang=hi">हिन्दी</a>
      </div>
    </div>
  </div>
</div>
