@extends('layouts.public')

@section('title', $pageTitle)
@section('meta_description', $pageLead)

@section('content')
<section class="article-header">
  <div class="status-bar">
    <span class="pill pill-open">● {{ $posts->total() }} {{ __('Published') }}</span>
    <span class="pill pill-verified">✓ {{ __('Verified Sources') }}</span>
  </div>
  <h1>{{ $pageTitle }}</h1>
  <p class="article-lead">{{ $pageLead }}</p>
</section>

@if($type === 'job')
<section class="filter-panel" aria-label="{{ __('Filter jobs') }}">
  <form method="GET" class="filter-row">
    <input class="filter-input" type="search" name="q" value="{{ request('q') }}" placeholder="{{ __('Search post, exam, or board...') }}">
    <select name="qualification" class="filter-select">
      <option value="">{{ __('All Qualifications') }}</option>
      @foreach($qualifications as $q)
        <option value="{{ $q->slug }}" @selected(request('qualification') === $q->slug)>{{ __($q->name) }}</option>
      @endforeach
    </select>
    <select name="department" class="filter-select">
      <option value="">{{ __('All Departments') }}</option>
      @foreach($departments as $d)
        <option value="{{ $d->slug }}" @selected(request('department') === $d->slug)>{{ __($d->name) }}</option>
      @endforeach
    </select>
    <select name="state" class="filter-select">
      <option value="">{{ __('All States') }}</option>
      @foreach(($siteStates ?? collect()) as $st)
        <option value="{{ $st->slug }}" @selected(request('state') === $st->slug)>{{ __($st->name) }}</option>
      @endforeach
    </select>
    <select name="sort" class="filter-select">
      <option value="latest" @selected(request('sort','latest')==='latest')>{{ __('Sort: Latest Published') }}</option>
      <option value="closing" @selected(request('sort')==='closing')>{{ __('Sort: Closing Soonest') }}</option>
      <option value="vacancies" @selected(request('sort')==='vacancies')>{{ __('Sort: Highest Vacancies') }}</option>
    </select>
    <button class="btn btn-outline" type="submit">{{ __('Filter') }}</button>
  </form>
</section>
@endif

<div class="detail-layout">
  <div>
    <section class="listing-panel">
      @forelse($posts as $i => $post)
        <article class="job-row">
          <div>
            <a class="job-title" href="{{ $post->publicPath() }}">{{ $post->title }}</a>
            <div class="job-meta">
              @if($post->authority)<span>🏢 {{ $post->authority }}</span>@endif
              @if($post->qualification)<span>🎓 {{ $post->qualification->name }}</span>@endif
              @if($post->state)<span>📍 {{ $post->state->name }}</span>@endif
              @if($post->vacancies)<span>👥 {{ number_format($post->vacancies) }} Vacancies</span>@endif
            </div>
            <div class="badge-row">
              @if($post->badge_label)<span class="pill pill-open">{{ $post->badge_label }}</span>@endif
              @if($post->is_verified)<span class="pill pill-verified">✓ Verified {{ optional($post->verified_at)->format('d M') }}</span>@endif
              @if($post->isObjectionOpen())<span class="pill pill-closing">Objection Window Open</span>@endif
            </div>
          </div>
          <div class="job-right">
            @if($post->last_date)
              <span class="date">Last date<strong>{{ $post->last_date->format('d M Y') }}</strong></span>
              @if($post->isClosingSoon())
                <span class="pill pill-closing">Closing soon</span>
              @else
                <span class="pill pill-open">Open</span>
              @endif
            @elseif($post->declared_at)
              <span class="date">Declared<strong>{{ $post->declared_at->format('d M Y') }}</strong></span>
            @elseif($post->published_at)
              <span class="date">Published<strong>{{ $post->published_at->format('d M Y') }}</strong></span>
            @endif
          </div>
        </article>
        @if($i === 2 && ($inFeedBanners ?? collect())->isNotEmpty())
          <div class="listing-ad">
            @include('partials.banner', ['banners' => ($inFeedBanners ?? collect())->take(1), 'size' => 'banner-infeed'])
          </div>
        @endif
      @empty
        <div style="padding:24px">No posts found.</div>
      @endforelse

      @if($posts->hasPages())
        <div class="pagination">
          <span>Page {{ $posts->currentPage() }} of {{ $posts->lastPage() }}</span>
          <div class="page-btns">
            @if($posts->onFirstPage())
              <span class="page-btn">Prev</span>
            @else
              <a class="page-btn" href="{{ $posts->previousPageUrl() }}">Prev</a>
            @endif
            @if($posts->hasMorePages())
              <a class="page-btn" href="{{ $posts->nextPageUrl() }}">Next</a>
            @else
              <span class="page-btn">Next</span>
            @endif
          </div>
        </div>
      @endif
    </section>
  </div>
  @include('partials.sidebar', ['departments' => $departments])
</div>
@endsection
