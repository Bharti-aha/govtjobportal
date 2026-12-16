@php
  $settings = $siteSettings ?? \App\Models\Setting::siteDefaults();
  $siteName = $settings['name'] ?? 'FindAGovtJob';
  $copyright = str_replace('{year}', (string) date('Y'), $settings['copyright_text'] ?? ('© '.date('Y').' FindAGovtJob. All rights reserved.'));
@endphp
<footer class="footer">
  <div class="container footer-grid">
    <div>
      <a href="{{ url('/') }}" class="footer-brand" aria-label="{{ $siteName }} home">
        <img src="{{ asset('images/logo.png') }}" alt="{{ $siteName }}.com" class="footer-logo" width="220" height="48">
      </a>
      <p>{{ $settings['footer_about'] }}</p>
      @if(!empty($settings['contact_email']) || !empty($settings['whatsapp']))
        <p class="footer-contact">
          @if(!empty($settings['contact_email']))
            <a href="mailto:{{ $settings['contact_email'] }}">{{ $settings['contact_email'] }}</a>
          @endif
          @if(!empty($settings['whatsapp']))
            @php
              $wa = $settings['whatsapp'];
              $waUrl = str_starts_with($wa, 'http') ? $wa : 'https://wa.me/'.preg_replace('/\D+/', '', $wa);
            @endphp
            <a href="{{ $waUrl }}" target="_blank" rel="noopener noreferrer">WhatsApp</a>
          @endif
        </p>
      @endif
    </div>
    <div>
      <h4>{{ __('Quick Links') }}</h4>
      <a href="{{ route('jobs.index') }}">{{ __('Latest Jobs') }}</a>
      <a href="{{ route('results.index') }}">{{ __('Results') }}</a>
      <a href="{{ route('admit-card.index') }}">{{ __('Admit Cards') }}</a>
      <a href="{{ route('answer-key.index') }}">{{ __('Answer Keys') }}</a>
    </div>
    <div>
      <h4>{{ __('Browse') }}</h4>
      <a href="{{ route('news.index') }}">{{ __('News & Notices') }}</a>
      <a href="{{ route('syllabus.index') }}">{{ __('Syllabus') }}</a>
      @php
        $pages = $policyPages ?? collect();
        $companyLinks = [
          'About Us' => ['slug' => 'about', 'setting' => 'about_url'],
          'FAQ' => ['slug' => 'faq', 'setting' => null],
          'Contact Us' => ['slug' => 'contact', 'setting' => null],
        ];
        $policies = [
          'Privacy' => ['slug' => 'privacy', 'setting' => 'privacy_url'],
          'Disclaimer' => ['slug' => 'disclaimer', 'setting' => 'disclaimer_url'],
          'Editorial Policy' => ['slug' => 'editorial-policy', 'setting' => 'editorial_url'],
        ];
      @endphp
      @foreach($companyLinks as $label => $meta)
        @php
          $page = $pages->get($meta['slug']);
          $href = $page
            ? route('pages.show', $page)
            : ($meta['setting'] ? (($settings[$meta['setting']] ?? null) ?: '#') : null);
        @endphp
        @if($href)
          <a href="{{ $href }}">{{ __($label) }}</a>
        @endif
      @endforeach
      @if(!empty($settings['show_admin_login']))
        <a href="{{ url('/admin') }}">{{ __('Admin Login') }}</a>
      @endif
    </div>
    <div>
      <h4>{{ __('Policies') }}</h4>
      @foreach($policies as $label => $meta)
        @php
          $page = $pages->get($meta['slug']);
          $href = $page
            ? route('pages.show', $page)
            : ($meta['setting'] ? (($settings[$meta['setting']] ?? null) ?: '#') : null);
        @endphp
        @if($href)
          <a href="{{ $href }}">{{ __($label) }}</a>
        @endif
      @endforeach
    </div>
  </div>
  <div class="container copyright">
    <span>{{ $copyright }}</span>
    <span>{{ $settings['disclaimer_line'] }}</span>
  </div>
</footer>
