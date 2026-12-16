<div class="alert-modal" id="alertModal" hidden aria-hidden="true">
  <div class="alert-modal__backdrop" data-alert-close></div>
  <div class="alert-modal__dialog" role="dialog" aria-modal="true" aria-labelledby="alertModalTitle">
    <button type="button" class="alert-modal__close" data-alert-close aria-label="{{ __('Close') }}">&times;</button>

    <div class="alert-modal__hero">
      <span class="alert-modal__badge">{{ __('Free · No spam') }}</span>
      <h2 id="alertModalTitle">{{ __('Get Free Job Alerts') }}</h2>
      <p>{{ __('Like Sarkari Result / Naukri alert boxes — get new jobs, results & admit cards on your email.') }}</p>
    </div>

    <ul class="alert-modal__perks">
      <li>{{ __('Latest Sarkari Naukri updates') }}</li>
      <li>{{ __('Results & admit card reminders') }}</li>
      <li>{{ __('Unsubscribe anytime') }}</li>
    </ul>

    <form method="POST" action="{{ route('subscribe') }}" class="alert-modal__form" id="alertSubscribeForm">
      @csrf
      <label class="alert-modal__label" for="alertEmail">{{ __('Email address') }}</label>
      <input
        id="alertEmail"
        type="email"
        name="email"
        placeholder="e.g. yourname@gmail.com"
        required
        autocomplete="email"
      >

      <p class="alert-modal__label">{{ __('I want alerts for') }}</p>
      <div class="alert-modal__topics">
        <label><input type="checkbox" name="topics[]" value="jobs" checked> {{ __('Latest Jobs') }}</label>
        <label><input type="checkbox" name="topics[]" value="results" checked> {{ __('Results') }}</label>
        <label><input type="checkbox" name="topics[]" value="admit_card"> {{ __('Admit Cards') }}</label>
      </div>
      <input type="hidden" name="topic" id="alertTopicField" value="{{ $alertTopic ?? 'global' }}">

      <button class="btn btn-primary alert-modal__submit" type="submit">{{ __('Activate Free Alerts') }}</button>
      <p class="alert-modal__note">{{ __('We respect your privacy. Only official exam & vacancy updates.') }}</p>
    </form>

    @php
      $alertSettings = $siteSettings ?? \App\Models\Setting::site();
      $alertWhatsapp = $alertSettings['whatsapp'] ?? '';
      $alertWhatsappUrl = $alertWhatsapp === '' ? null : (str_starts_with($alertWhatsapp, 'http') ? $alertWhatsapp : 'https://wa.me/'.preg_replace('/\D+/', '', $alertWhatsapp));
      $alertTelegramUrl = $alertSettings['telegram_url'] ?? '';
    @endphp
    @if($alertWhatsappUrl || filled($alertTelegramUrl))
      <div class="alert-modal__channels">
        <p class="alert-modal__channels-label">{{ __('Also get updates on') }}</p>
        <div class="alert-modal__channel-links">
          @if(filled($alertTelegramUrl))
            <a class="alert-modal__channel alert-modal__channel--telegram" href="{{ $alertTelegramUrl }}" target="_blank" rel="noopener noreferrer">{{ __('Join Telegram') }}</a>
          @endif
          @if($alertWhatsappUrl)
            <a class="alert-modal__channel alert-modal__channel--whatsapp" href="{{ $alertWhatsappUrl }}" target="_blank" rel="noopener noreferrer">{{ __('Chat on WhatsApp') }}</a>
          @endif
        </div>
      </div>
    @endif
  </div>
</div>
