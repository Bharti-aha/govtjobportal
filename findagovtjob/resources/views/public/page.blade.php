@extends('layouts.public')

@section('title', $page->meta_title ?: $page->title)
@section('meta_description', $page->meta_description ?: \Illuminate\Support\Str::limit(strip_tags($page->body_html), 155))
@section('main_class', match ($page->slug) { 'contact' => 'contact-main', 'about' => 'about-main', default => 'container' })

@section('content')
@if($page->slug === 'contact')
  @php
    $settings = $siteSettings ?? \App\Models\Setting::siteDefaults();
    $whatsapp = $settings['whatsapp'] ?? '';
    $whatsappUrl = $whatsapp === '' ? null : (str_starts_with($whatsapp, 'http') ? $whatsapp : 'https://wa.me/'.preg_replace('/\D+/', '', $whatsapp));
    $phone = $settings['phone'] ?? '';
    $officeAddress = trim($settings['office_address'] ?? '');
    $socialLinks = array_filter([
      'facebook' => $settings['facebook_url'] ?? '',
      'telegram' => $settings['telegram_url'] ?? '',
      'x' => $settings['twitter_url'] ?? '',
      'youtube' => $settings['youtube_url'] ?? '',
      'whatsapp' => $whatsappUrl ?? '',
    ]);
    $socialLabels = ['facebook' => 'Facebook', 'telegram' => 'Telegram', 'x' => 'X', 'youtube' => 'YouTube', 'whatsapp' => 'WhatsApp'];
  @endphp

  <section class="contact-hero">
    <div class="container contact-hero__grid">
      <div class="contact-info">
        <h1>{{ $page->title }}</h1>
        <div class="contact-info__body">{!! $page->body_html !!}</div>

        <ul class="contact-lines">
          @if(! empty($settings['contact_email']))
            <li>
              <span class="contact-lines__icon" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6"><rect x="3" y="5" width="18" height="14" rx="2"/><path d="m3 7 9 6 9-6"/></svg></span>
              <span><a href="mailto:{{ $settings['contact_email'] }}">{{ $settings['contact_email'] }}</a></span>
            </li>
          @endif
          @if($phone !== '')
            <li>
              <span class="contact-lines__icon" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6"><rect x="6" y="2.5" width="12" height="19" rx="2"/><path d="M10.5 18.5h3"/></svg></span>
              <span>
                <a href="tel:{{ preg_replace('/[^\d+]/', '', $phone) }}">Tel: {{ $phone }}</a>
                @if(! empty($settings['support_hours']))
                  <small>({{ $settings['support_hours'] }})</small>
                @endif
              </span>
            </li>
          @endif
          @if($whatsappUrl)
            <li>
              <span class="contact-lines__icon" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6"><path d="M4 20l1.3-3.9A8 8 0 1 1 8 18.8L4 20Z"/><path d="M9 9.5c.3 1.8 1.7 3.4 3.5 4l1.2-1.1 2 .9c-.3 1.2-1.3 1.7-2.4 1.5-2.7-.6-4.6-2.6-5.1-5.2-.2-1 .4-2 1.5-2.3l.9 2Z"/></svg></span>
              <span>
                <a href="{{ $whatsappUrl }}" target="_blank" rel="noopener noreferrer">Chat on WhatsApp</a>
                @if($phone === '' && ! empty($settings['support_hours']))
                  <small>({{ $settings['support_hours'] }})</small>
                @endif
              </span>
            </li>
          @endif
        </ul>

        <div class="contact-info__divider"></div>

        <h2>Free Job Alerts</h2>
        <ul class="contact-lines">
          <li>
            <span class="contact-lines__icon" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6"><path d="M6 16V11a6 6 0 1 1 12 0v5l1.5 2h-15L6 16Z"/><path d="M10 20.5a2 2 0 0 0 4 0"/></svg></span>
            <span>
              <a href="{{ route('home') }}?alerts=1">Subscribe to email updates</a>
              <small>(New jobs, results &amp; admit cards — free, unsubscribe anytime)</small>
            </span>
          </li>
        </ul>
      </div>

      <div class="contact-side">
        @if($officeAddress !== '')
          <div class="contact-map">
            <iframe
              src="https://maps.google.com/maps?q={{ urlencode($officeAddress) }}&amp;z=15&amp;output=embed"
              title="Office location map"
              loading="lazy"
              referrerpolicy="no-referrer-when-downgrade"
              allowfullscreen></iframe>
          </div>
          <div class="contact-address">
            <strong>Office Address</strong>
            <span>{{ $officeAddress }}</span>
          </div>
        @else
          <div class="contact-side__card">
            <span class="contact-side__badge" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7"><path d="M12 21s-7-6.2-7-11.5a7 7 0 1 1 14 0C19 14.8 12 21 12 21Z"/><circle cx="12" cy="9.5" r="2.5"/></svg></span>
            <strong>{{ $settings['name'] ?? 'FindAGovtJob' }}</strong>
            <span>{{ $settings['footer_about'] ?? '' }}</span>
          </div>
        @endif

        @if($socialLinks)
          <div class="contact-icons" aria-label="Social links">
            @foreach($socialLinks as $network => $url)
              <a href="{{ $url }}" target="_blank" rel="noopener noreferrer" aria-label="{{ $socialLabels[$network] }}" title="{{ $socialLabels[$network] }}">
                @switch($network)
                  @case('facebook')
                    <svg viewBox="0 0 24 24" fill="currentColor"><path d="M14 8.5V6.8c0-.8.5-1 .9-1H17V2.2L14 2.2c-3.3 0-4 2.4-4 4V8.5H8v3.7h2V22h4v-9.8h2.8l.4-3.7H14Z"/></svg>
                    @break
                  @case('telegram')
                    <svg viewBox="0 0 24 24" fill="currentColor"><path d="M21.6 3.4 2.9 10.6c-1.3.5-1.2 1.3-.2 1.6l4.8 1.5 1.8 5.6c.2.7.5.9 1 .9.4 0 .6-.2.9-.4l2.3-2.2 4.8 3.5c.9.5 1.5.2 1.7-.8l3.1-14.7c.3-1.3-.5-1.9-1.5-1.2ZM9.4 13.3l8.6-5.4c.4-.3.8-.1.5.2l-7.3 6.6-.3 3.2-1.5-4.6Z"/></svg>
                    @break
                  @case('x')
                    <svg viewBox="0 0 24 24" fill="currentColor"><path d="M17.8 2.5h3.1l-6.8 7.8 8 10.6h-6.3l-4.9-6.4-5.6 6.4H2.2l7.3-8.3L1.8 2.5h6.4l4.4 5.9 5.2-5.9Zm-1.1 16.5h1.7L7.4 4.3H5.6L16.7 19Z"/></svg>
                    @break
                  @case('youtube')
                    <svg viewBox="0 0 24 24" fill="currentColor"><path d="M23 7.2a3 3 0 0 0-2.1-2.1C19 4.6 12 4.6 12 4.6s-7 0-8.9.5A3 3 0 0 0 1 7.2 31 31 0 0 0 .5 12 31 31 0 0 0 1 16.8a3 3 0 0 0 2.1 2.1c1.9.5 8.9.5 8.9.5s7 0 8.9-.5a3 3 0 0 0 2.1-2.1 31 31 0 0 0 .5-4.8 31 31 0 0 0-.5-4.8ZM9.8 15V9l5.8 3-5.8 3Z"/></svg>
                    @break
                  @case('whatsapp')
                    <svg viewBox="0 0 24 24" fill="currentColor"><path d="M12 2a10 10 0 0 0-8.6 15.1L2 22l5-1.3A10 10 0 1 0 12 2Zm5.8 14.1c-.2.7-1.4 1.3-2 1.4-.5.1-1.2.1-1.9-.1a17 17 0 0 1-1.7-.6 13.5 13.5 0 0 1-5.2-4.6c-.4-.5-1.2-1.7-1.2-3.2s.8-2.3 1.1-2.6c.3-.3.6-.4.8-.4h.6c.2 0 .4 0 .7.5l1 2.4c.1.2.1.4 0 .6l-.3.5-.5.5c-.2.2-.3.4-.1.7.2.4.9 1.4 1.9 2.3 1.3 1.1 2.4 1.5 2.7 1.7.3.2.5.1.7-.1l1-1.2c.2-.3.4-.3.7-.2l2.3 1.1c.3.2.5.2.6.4.1.1.1.7-.1 1.4Z"/></svg>
                    @break
                @endswitch
              </a>
            @endforeach
          </div>
        @endif
      </div>
    </div>
  </section>

  <section class="contact-feedback" id="feedback">
    <div class="contact-feedback__inner">
      <h2>Feedback and Suggestions</h2>
      <p>We value your feedback! Let us know how we can improve the portal.</p>
      @if(! empty($settings['contact_email']))
        <p class="contact-feedback__mail">
          <span class="contact-lines__icon" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6"><rect x="3" y="5" width="18" height="14" rx="2"/><path d="m3 7 9 6 9-6"/></svg></span>
          <a href="mailto:{{ $settings['contact_email'] }}">{{ $settings['contact_email'] }}</a>
        </p>
      @endif

      @if(session('report_ok'))
        <p class="contact-feedback__ok" role="status">Thank you — your feedback has been sent to our team.</p>
      @endif

      <form method="POST" action="{{ route('reports.store') }}" class="contact-form">
        @csrf
        <input type="hidden" name="issue_type" value="Feedback">
        <input type="hidden" name="url" value="{{ url()->current() }}">
        <div class="contact-form__row">
          <label>
            <span>Name:</span>
            <input type="text" name="reporter_name" value="{{ old('reporter_name') }}" maxlength="120" autocomplete="name">
          </label>
          <label>
            <span>Email:</span>
            <input type="email" name="reporter_email" value="{{ old('reporter_email') }}" maxlength="255" autocomplete="email">
          </label>
        </div>
        <label>
          <span>Message:</span>
          <textarea name="message" rows="5" maxlength="2000" required>{{ old('message') }}</textarea>
        </label>
        @if($errors->any())
          <p class="contact-form__error">{{ $errors->first() }}</p>
        @endif
        <button type="submit" class="contact-form__submit">Submit Feedback</button>
      </form>
    </div>
  </section>
@elseif($page->slug === 'about')
  @php
    $settings = $siteSettings ?? \App\Models\Setting::siteDefaults();
    $siteName = $settings['name'] ?? 'FindAGovtJob';
    $coverage = [
      ['route' => 'jobs.index', 'title' => 'Latest Jobs', 'text' => 'Central & state government vacancies with eligibility, fees and last dates.', 'tone' => 'blue', 'icon' => '<path d="M4 8h16v11H4z"/><path d="M9 8V6a1 1 0 0 1 1-1h4a1 1 0 0 1 1 1v2"/><path d="M4 13h16"/>'],
      ['route' => 'results.index', 'title' => 'Results', 'text' => 'Exam results, merit lists and cut-off marks as soon as they are declared.', 'tone' => 'green', 'icon' => '<path d="M8 4h8v4a4 4 0 0 1-8 0V4Z"/><path d="M12 12v4"/><path d="M8 20h8"/><path d="M16 5h3a3 3 0 0 1-3 4M8 5H5a3 3 0 0 0 3 4"/>'],
      ['route' => 'admit-card.index', 'title' => 'Admit Cards', 'text' => 'Hall ticket download links with exam date, city and reporting details.', 'tone' => 'orange', 'icon' => '<rect x="3" y="5" width="18" height="14" rx="2"/><circle cx="9" cy="11" r="2"/><path d="M6 16c.6-1.5 1.7-2 3-2s2.4.5 3 2M14 10h4M14 13h3"/>'],
      ['route' => 'answer-key.index', 'title' => 'Answer Keys', 'text' => 'Provisional and final answer keys with objection window dates.', 'tone' => 'purple', 'icon' => '<circle cx="8" cy="12" r="4"/><path d="M12 12h9M18 12v3M21 12v2"/>'],
      ['route' => 'news.index', 'title' => 'News & Notices', 'text' => 'Exam calendars, schedule changes and official announcements.', 'tone' => 'red', 'icon' => '<path d="M4 5h13v14H6a2 2 0 0 1-2-2V5Z"/><path d="M17 9h3v8a2 2 0 0 1-2 2"/><path d="M8 9h5M8 12h5M8 15h3"/>'],
      ['route' => 'syllabus.index', 'title' => 'Syllabus', 'text' => 'Exam patterns, subject-wise syllabus and preparation resources.', 'tone' => 'teal', 'icon' => '<path d="M4 5a2 2 0 0 1 2-2h12v16H6a2 2 0 0 0-2 2V5Z"/><path d="M4 19a2 2 0 0 1 2-2h12v4H6a2 2 0 0 1-2-2Z"/><path d="M9 7h6"/>'],
    ];
    $values = [
      ['title' => 'Verified updates', 'text' => 'Every post is checked against the official notification before it goes live.', 'icon' => '<path d="M12 3 4 6v6c0 4.5 3.4 8.3 8 9 4.6-.7 8-4.5 8-9V6l-8-3Z"/><path d="m8.5 12 2.5 2.5 4.5-5"/>'],
      ['title' => 'Official links only', 'text' => 'We always point you to the official website to apply — never a third party.', 'icon' => '<path d="M10 14a4 4 0 0 0 5.7 0l3-3a4 4 0 0 0-5.7-5.7l-1 1"/><path d="M14 10a4 4 0 0 0-5.7 0l-3 3a4 4 0 0 0 5.7 5.7l1-1"/>'],
      ['title' => '100% free', 'text' => 'All notifications, results and email alerts are free for every candidate.', 'icon' => '<path d="M20 12v8H4v-8"/><path d="M2 7h20v5H2z"/><path d="M12 22V7"/><path d="M12 7H8a2.5 2.5 0 1 1 0-5c3 0 4 5 4 5Zm0 0h4a2.5 2.5 0 1 0 0-5c-3 0-4 5-4 5Z"/>'],
    ];
  @endphp

  <section class="about-hero">
    <div class="container about-hero__grid">
      <div>
        <span class="about-eyebrow">About Us</span>
        <h1>{{ $page->title }}</h1>
        <p class="about-hero__lead">{{ $settings['footer_about'] ?? '' }}</p>
        <div class="about-hero__actions">
          <a href="{{ route('jobs.index') }}" class="about-btn about-btn--primary">Browse Latest Jobs →</a>
          <button type="button" class="about-btn about-btn--ghost" data-open-alert-modal>🔔 Get Free Alerts</button>
        </div>
      </div>
      <figure class="about-quote">
        <span class="about-quote__mark" aria-hidden="true">“</span>
        <blockquote>{{ $settings['tagline'] ?? '' }}</blockquote>
        <figcaption>
          <span class="about-quote__avatar" aria-hidden="true">{{ \Illuminate\Support\Str::substr($siteName, 0, 1) }}</span>
          <span><strong>Team {{ $siteName }}</strong><small>Our mission</small></span>
        </figcaption>
      </figure>
    </div>
  </section>

  <section class="container about-intro">
    <div class="about-intro__text">
      <span class="about-eyebrow about-eyebrow--dark">Who we are</span>
      <h2>Your trusted guide to Sarkari Naukri</h2>
      <div class="about-intro__body">{!! $page->body_html !!}</div>
    </div>
    <div class="about-values">
      @foreach($values as $value)
        <div class="about-value">
          <span class="about-value__icon" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round">{!! $value['icon'] !!}</svg></span>
          <span><strong>{{ $value['title'] }}</strong><small>{{ $value['text'] }}</small></span>
        </div>
      @endforeach
    </div>
  </section>

  <section class="container about-stats">
    <h2>{{ $siteName }} in numbers</h2>
    <div class="about-stats__grid">
      @foreach($aboutStats ?? [] as $stat)
        <div class="about-stat">
          <strong>{{ number_format($stat['value']) }}</strong>
          <span>{{ $stat['label'] }}</span>
        </div>
      @endforeach
    </div>
  </section>

  <section class="container about-cover">
    <div class="about-section-head">
      <span class="about-eyebrow about-eyebrow--dark">What we cover</span>
      <h2>Everything you need, in one place</h2>
    </div>
    <div class="about-cover__grid">
      @foreach($coverage as $item)
        <a href="{{ route($item['route']) }}" class="about-cover__card about-tone-{{ $item['tone'] }}">
          <span class="about-cover__icon" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round">{!! $item['icon'] !!}</svg></span>
          <strong>{{ $item['title'] }}</strong>
          <small>{{ $item['text'] }}</small>
          <span class="about-cover__more">Explore →</span>
        </a>
      @endforeach
    </div>
  </section>

  <section class="container">
    <div class="about-cta">
      <div>
        <span class="about-cta__tag">Start your journey</span>
        <h2>Never miss a government job update again.</h2>
        <p>Get new vacancies, results and admit cards delivered to your inbox — free, and only for the categories you choose.</p>
      </div>
      <div class="about-cta__actions">
        <button type="button" class="about-btn about-btn--primary" data-open-alert-modal>Subscribe for Free Alerts</button>
        <a href="{{ route('pages.show', 'contact') }}" class="about-btn about-btn--light">Contact Us</a>
      </div>
    </div>
  </section>

  @if(! empty($faqPreview))
    <section class="container about-faq">
      <div class="about-section-head">
        <span class="about-eyebrow about-eyebrow--dark">Need help?</span>
        <h2>Frequently asked questions</h2>
      </div>
      <div class="about-faq__list">
        @foreach($faqPreview as $faq)
          <details class="about-faq__item" @if($loop->first) open @endif>
            <summary>{{ $faq['question'] }}</summary>
            <p>{{ $faq['answer'] }}</p>
          </details>
        @endforeach
      </div>
      <a href="{{ route('pages.show', 'faq') }}" class="about-faq__all">View all FAQs →</a>
    </section>
  @endif
@else
  <article class="sn-article site-page">
    <h1>{{ $page->title }}</h1>
    <div class="site-page__body">
      {!! $page->body_html !!}
    </div>
  </article>
@endif
@endsection
