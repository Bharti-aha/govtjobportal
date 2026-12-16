@php
  $active = $navActive ?? '';
  $settings = $siteSettings ?? \App\Models\Setting::siteDefaults();
  $siteName = $settings['name'] ?? 'FindAGovtJob';
@endphp
<header>
  <div class="container nav">
    <a class="brand" href="{{ url('/') }}" aria-label="{{ $siteName }} home">
      <img src="{{ asset('images/logo-light.jpg') }}" alt="{{ $siteName }}.com – Sarkari Naukri, Results, Admit Card, Answer Key, Syllabus" class="brand-logo">
    </a>
    <nav class="navlinks" id="primaryNav" aria-label="{{ __('Primary navigation') }}">
      <a href="{{ route('home') }}" class="{{ $active === 'home' ? 'active' : '' }}">{{ __('Home') }}</a>
      <a href="{{ route('jobs.index') }}" class="{{ $active === 'jobs' ? 'active' : '' }}">{{ __('Latest Jobs') }}</a>
      <a href="{{ route('results.index') }}" class="{{ $active === 'results' ? 'active' : '' }}">{{ __('Results') }}</a>
      <a href="{{ route('admit-card.index') }}" class="{{ $active === 'admit_card' ? 'active' : '' }}">{{ __('Admit Cards') }}</a>
      <a href="{{ route('answer-key.index') }}" class="{{ $active === 'answer_key' ? 'active' : '' }}">{{ __('Answer Keys') }}</a>
      <a href="{{ route('syllabus.index') }}" class="{{ $active === 'syllabus' ? 'active' : '' }}">{{ __('Syllabus') }}</a>
      <a href="{{ route('news.index') }}" class="{{ $active === 'news' ? 'active' : '' }}">{{ __('News & Notices') }}</a>
    </nav>
    <div class="nav-actions">
      <button type="button" class="btn btn-light" id="openAlertModal" aria-haspopup="dialog" aria-controls="alertModal">🔔 {{ __('Alerts') }}</button>
      <a class="btn btn-primary" href="{{ route('jobs.index') }}">{{ __('Jobs') }} ↗</a>
      <button class="menu-btn" id="menuBtn" aria-label="{{ __('Open menu') }}" aria-expanded="false" aria-controls="primaryNav">☰</button>
    </div>
  </div>
</header>
