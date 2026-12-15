@extends('layouts.public')

@section('title', 'Latest Government Jobs, Results & Admit Cards')
@section('main_class', 'container home-page')

@section('pre_main')
<section class="home-hero">
  <div class="home-hero-bg" aria-hidden="true">
    @foreach(['hero-aspirants', 'hero-exam-hall', 'hero-officers', 'hero-study'] as $heroSlide)
      <span class="home-hero-slide" style="background-image:url('{{ asset('images/hero/'.$heroSlide.'.jpg') }}')"></span>
    @endforeach
    <span class="home-hero-overlay"></span>
    <svg class="home-hero-waves" viewBox="0 0 1440 400" preserveAspectRatio="none">
      <path d="M0 260 C 240 180, 420 340, 720 250 S 1200 150, 1440 230"/>
      <path d="M0 310 C 300 230, 520 380, 820 300 S 1260 210, 1440 290"/>
    </svg>
    @foreach(range(1, 8) as $bubble)
      <span class="home-hero-bubble home-hero-bubble--{{ $bubble }}"></span>
    @endforeach
    <div class="home-hero-dots">
      @foreach(range(1, 4) as $dot)
        <span></span>
      @endforeach
    </div>
  </div>
  <div class="container home-hero-inner">
    <div class="home-hero-copy">
      <span class="eyebrow">✦ Updated daily · Official sources verified</span>
      <h1>Your next government job<br>starts with the right update.</h1>
      <p>Find the latest Sarkari Naukri, exam notifications, results and admit cards — all organised in one simple place.</p>
      <form class="home-searchbox" role="search" action="{{ route('jobs.index') }}" method="get">
        <input id="searchInput" name="q" type="search" value="{{ request('q') }}" placeholder="Search jobs, exams, departments or qualifications..." aria-label="Search jobs">
        <button type="submit">Search →</button>
      </form>
      <div class="home-quick-links">
        <span>Popular:</span>
        @foreach($departments->take(4) as $dept)
          <a class="home-quick-chip" href="{{ route('jobs.index', ['department' => $dept->slug]) }}" data-chip="{{ $dept->slug }}">
            <span class="home-quick-icon" aria-hidden="true">
              @switch($dept->slug)
                @case('ssc')
                  <svg viewBox="0 0 24 24" fill="none"><path d="M4 19V9.5L12 5l8 4.5V19" stroke="currentColor" stroke-width="1.8" stroke-linejoin="round"/><path d="M9 19v-5h6v5" stroke="currentColor" stroke-width="1.8" stroke-linejoin="round"/><path d="M12 5v3.5" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/></svg>
                  @break
                @case('upsc')
                  <svg viewBox="0 0 24 24" fill="none"><path d="M12 3l2.2 4.5 5 .7-3.6 3.5.9 5.1L12 14.8 7.5 16.8l.9-5.1L4.8 8.2l5-.7L12 3z" stroke="currentColor" stroke-width="1.7" stroke-linejoin="round"/></svg>
                  @break
                @case('railway')
                  <svg viewBox="0 0 24 24" fill="none"><rect x="6" y="3.5" width="12" height="13" rx="3" stroke="currentColor" stroke-width="1.8"/><path d="M6 10.5h12M9 16.5l-2.5 3.5M15 16.5l2.5 3.5M8.5 13.5h.01M15.5 13.5h.01" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/><path d="M9 7h6" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/></svg>
                  @break
                @case('banking')
                  <svg viewBox="0 0 24 24" fill="none"><path d="M3.5 9.5L12 4l8.5 5.5" stroke="currentColor" stroke-width="1.8" stroke-linejoin="round"/><path d="M5 10.5V17h2.5V10.5M10.75 10.5V17h2.5V10.5M16.5 10.5V17H19V10.5" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/><path d="M3.5 19h17" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/></svg>
                  @break
                @default
                  <svg viewBox="0 0 24 24" fill="none"><path d="M7 7h10v10H7z" stroke="currentColor" stroke-width="1.8" stroke-linejoin="round"/><path d="M9.5 11.5h5M9.5 14h3.5" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/></svg>
              @endswitch
            </span>
            <span>{{ $dept->name }}</span>
          </a>
        @endforeach
        @foreach($qualifications->take(1) as $qual)
          <a class="home-quick-chip" href="{{ route('jobs.index', ['qualification' => $qual->slug]) }}" data-chip="{{ $qual->slug }}">
            <span class="home-quick-icon" aria-hidden="true">
              <svg viewBox="0 0 24 24" fill="none"><path d="M3.5 10.5L12 6l8.5 4.5L12 15 3.5 10.5z" stroke="currentColor" stroke-width="1.8" stroke-linejoin="round"/><path d="M7 12.2v4.1c0 .6 2.2 2.2 5 2.2s5-1.6 5-2.2v-4.1" stroke="currentColor" stroke-width="1.8" stroke-linejoin="round"/><path d="M20.5 10.8v5.2" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/></svg>
            </span>
            <span>{{ $qual->name }}</span>
          </a>
        @endforeach
      </div>
    </div>
  </div>
</section>

@if($ticker->isNotEmpty())
<div class="home-ticker">
  <span class="home-ticker-label">LATEST UPDATES</span>
  <div class="home-ticker-items" aria-label="Latest updates ticker">
    <div class="home-ticker-track">
      @foreach($ticker as $item)
        <a href="{{ $item->publicPath() }}">{{ $item->title }}</a>
      @endforeach
      @foreach($ticker as $item)
        <a href="{{ $item->publicPath() }}" aria-hidden="true" tabindex="-1">{{ $item->title }}</a>
      @endforeach
    </div>
  </div>
</div>
@endif
@endsection

@section('content')
<section class="home-section" id="categories">
  <div class="home-section-head">
    <div>
      <h2>Explore by category</h2>
      <p>Go directly to the update you are looking for.</p>
    </div>
    <a class="home-view-all" href="{{ route('jobs.index') }}">View all categories →</a>
  </div>
  <div class="home-category-grid">
    <a class="home-cat" href="{{ route('jobs.index') }}">
      <span class="home-cat-icon" aria-hidden="true">
        <svg viewBox="0 0 48 48" width="28" height="28"><rect x="8" y="14" width="32" height="24" rx="3" fill="#8B5E3C"/><rect x="12" y="18" width="24" height="16" rx="1.5" fill="#F5E6D3"/><path d="M18 14v-2a6 6 0 0 1 12 0v2" fill="none" stroke="#5D4037" stroke-width="3"/><circle cx="24" cy="26" r="3" fill="#C62828"/></svg>
      </span>
      <span><strong>Latest Jobs</strong><small>Government vacancies</small></span>
    </a>
    <a class="home-cat" href="{{ route('results.index') }}">
      <span class="home-cat-icon" aria-hidden="true">
        <svg viewBox="0 0 48 48" width="28" height="28"><rect x="8" y="8" width="32" height="32" rx="4" fill="#E3F2FD"/><rect x="14" y="28" width="5" height="8" rx="1" fill="#1976D2"/><rect x="22" y="20" width="5" height="16" rx="1" fill="#42A5F5"/><rect x="30" y="14" width="5" height="22" rx="1" fill="#1565C0"/><path d="M14 18l8-6 8 4 6-6" fill="none" stroke="#EF6C00" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"/></svg>
      </span>
      <span><strong>Results</strong><small>Latest exam results</small></span>
    </a>
    <a class="home-cat" href="{{ route('admit-card.index') }}">
      <span class="home-cat-icon" aria-hidden="true">
        <svg viewBox="0 0 48 48" width="28" height="28"><rect x="6" y="14" width="36" height="22" rx="4" fill="#FFE082"/><rect x="6" y="14" width="36" height="8" rx="4" fill="#FFB300"/><circle cx="14" cy="30" r="3" fill="#FFF8E1"/><rect x="22" y="27" width="14" height="2.5" rx="1" fill="#F57C00"/><rect x="22" y="32" width="10" height="2.5" rx="1" fill="#F57C00"/></svg>
      </span>
      <span><strong>Admit Cards</strong><small>Hall tickets &amp; dates</small></span>
    </a>
    <a class="home-cat" href="{{ route('answer-key.index') }}">
      <span class="home-cat-icon" aria-hidden="true">
        <svg viewBox="0 0 48 48" width="28" height="28"><circle cx="18" cy="22" r="9" fill="#FFD54F" stroke="#F9A825" stroke-width="2"/><circle cx="18" cy="22" r="3.5" fill="#FFF8E1"/><path d="M25 28l12 8v4h-4l-2-2-2 2h-4v-4l4-6" fill="#B0BEC5"/><rect x="33" y="34" width="5" height="3" rx="1" fill="#78909C"/></svg>
      </span>
      <span><strong>Answer Keys</strong><small>Keys &amp; response sheets</small></span>
    </a>
    <a class="home-cat" href="{{ route('news.index') }}">
      <span class="home-cat-icon" aria-hidden="true">
        <svg viewBox="0 0 48 48" width="28" height="28"><path d="M24 10L6 20l18 10 16-8.9V34h4V20L24 10z" fill="#1565C0"/><path d="M12 24.2V32c0 2.8 5.4 5 12 5s12-2.2 12-5v-7.8L24 32 12 24.2z" fill="#0D47A1"/><circle cx="40" cy="22" r="2" fill="#F9A825"/></svg>
      </span>
      <span><strong>Admissions</strong><small>University &amp; entrance</small></span>
    </a>
    <a class="home-cat" href="{{ route('jobs.index') }}">
      <span class="home-cat-icon" aria-hidden="true">
        <svg viewBox="0 0 48 48" width="28" height="28"><path d="M10 30c0-2 1-4 3-5l4-2v14H13c-1.7 0-3-1.3-3-3v-4z" fill="#EC407A"/><path d="M17 18l14-8c1.2-.7 2.5.2 2.5 1.6V36c0 1.4-1.3 2.3-2.5 1.6L17 30V18z" fill="#F06292"/><path d="M36 18c3 3 3 9 0 12" fill="none" stroke="#AD1457" stroke-width="2.5" stroke-linecap="round"/><path d="M39 14c5 5 5 15 0 20" fill="none" stroke="#AD1457" stroke-width="2.5" stroke-linecap="round"/></svg>
      </span>
      <span><strong>Exam Notifications</strong><small>Upcoming examinations</small></span>
    </a>
    <a class="home-cat" href="{{ route('syllabus.index') }}">
      <span class="home-cat-icon" aria-hidden="true">
        <svg viewBox="0 0 48 48" width="28" height="28"><rect x="10" y="8" width="22" height="28" rx="2" fill="#66BB6A" transform="rotate(-8 21 22)"/><rect x="14" y="10" width="22" height="28" rx="2" fill="#42A5F5" transform="rotate(-2 25 24)"/><rect x="18" y="12" width="22" height="28" rx="2" fill="#EF5350"/><rect x="22" y="18" width="14" height="2" rx="1" fill="#FFCDD2"/><rect x="22" y="23" width="14" height="2" rx="1" fill="#FFCDD2"/><rect x="22" y="28" width="10" height="2" rx="1" fill="#FFCDD2"/></svg>
      </span>
      <span><strong>Syllabus &amp; Papers</strong><small>Prepare with confidence</small></span>
    </a>
    <a class="home-cat" href="{{ route('news.index') }}">
      <span class="home-cat-icon" aria-hidden="true">
        <svg viewBox="0 0 48 48" width="28" height="28"><rect x="10" y="8" width="28" height="34" rx="3" fill="#CE93D8"/><rect x="14" y="12" width="20" height="26" rx="1.5" fill="#F3E5F5"/><rect x="17" y="17" width="10" height="2.5" rx="1" fill="#AB47BC"/><rect x="17" y="23" width="14" height="2" rx="1" fill="#CE93D8"/><rect x="17" y="28" width="14" height="2" rx="1" fill="#CE93D8"/><rect x="17" y="33" width="9" height="2" rx="1" fill="#CE93D8"/></svg>
      </span>
      <span><strong>Other Updates</strong><small>Verification &amp; notices</small></span>
    </a>
  </div>
</section>

@include('partials.banner', ['banners' => ($headerBanners ?? collect())->take(1), 'size' => 'banner-header'])

<div class="home-content-layout">
  <div>
    <section class="home-panel" id="jobs">
      <div class="home-section-head home-panel-head">
        <div>
          <h2>Latest Government Jobs</h2>
          <p>Fresh opportunities from verified official sources.</p>
        </div>
        <a class="home-view-all" href="{{ route('jobs.index') }}">All jobs →</a>
      </div>

      <div class="home-tabs" role="tablist" aria-label="Filter latest jobs">
        <button type="button" class="home-tab active" role="tab" aria-selected="true" data-home-tab="all">All Updates</button>
        @foreach($jobTabs as $tab)
          <button type="button" class="home-tab" role="tab" aria-selected="false" data-home-tab="{{ $tab->slug }}">{{ $tab->name }}</button>
        @endforeach
      </div>

      <div id="jobList">
        @forelse($jobs as $i => $job)
          <article class="job-row {{ $job->isClosingSoon() ? 'is-closing' : '' }}" data-type="{{ $job->department?->slug ?? 'all' }}">
            <div>
              <a class="job-title" href="{{ $job->publicPath() }}">{{ $job->title }}</a>
              <div class="job-meta">
                @if($job->authority)<span>🏢 {{ $job->authority }}</span>@endif
                @if($job->qualification)<span>🎓 {{ $job->qualification->name }}</span>@endif
                @if($job->state)<span>📍 {{ $job->state->name }}</span>@endif
                @if($job->vacancies)<span>👥 {{ number_format($job->vacancies) }} Vacancies</span>@endif
              </div>
              @php
                $keyFacts = array_filter([
                  'Age' => $job->factValue(['Age Limit', 'Age']),
                  'Fee' => $job->factValue(['Application Fee', 'Fee']),
                  'Salary' => $job->factValue(['Salary', 'Pay Scale', 'Pay Level']),
                ]);
                $keyFactIcons = ['Age' => '🎂', 'Fee' => '💳', 'Salary' => '💰'];
              @endphp
              @if($keyFacts)
                <div class="job-keyfacts">
                  @foreach($keyFacts as $factLabel => $factValue)
                    <span><i aria-hidden="true">{{ $keyFactIcons[$factLabel] }}</i><b>{{ $factLabel }}:</b> {{ $factValue }}</span>
                  @endforeach
                </div>
              @endif
              <div class="badge-row">
                @if($job->badge_label)<span class="pill home-pill-new">{{ $job->badge_label }}</span>@endif
                @if($job->is_verified)
                  <span class="pill home-pill-verified">✓ Verified @if($job->published_at){{ $job->published_at->format('d M') }}@endif</span>
                @endif
                @if($job->published_at)
                  <span class="job-posted">🕒 Posted {{ $job->published_at->diffForHumans() }}</span>
                @endif
              </div>
            </div>
            <div class="job-right">
              @if($job->last_date)
                @php
                  $daysLeft = $job->daysLeft();
                @endphp
                <div class="job-deadline {{ $daysLeft !== null && $daysLeft <= 7 ? 'is-urgent' : '' }}">
                  <span class="date">Last date<strong>{{ $job->last_date->format('d M Y') }}</strong></span>
                  @if($daysLeft !== null)
                    <span class="job-days-left {{ $daysLeft <= 7 ? 'is-urgent' : '' }}">⏳ {{ $daysLeft === 0 ? 'Last day today' : $daysLeft.' '.\Illuminate\Support\Str::plural('day', $daysLeft).' left' }}</span>
                  @endif
                </div>
                @if($job->isClosingSoon())
                  <span class="pill home-pill-closing">Closing soon</span>
                @else
                  <span class="pill home-pill-new">Apply now</span>
                @endif
              @endif
            </div>
          </article>
          @if($i === 2)
            @include('partials.banner', ['banners' => ($inArticleBanners ?? collect())->take(1), 'size' => 'banner-inline'])
          @endif
        @empty
          <div style="padding:24px;color:var(--muted);font-size:13px">No jobs published yet.</div>
        @endforelse
      </div>

      <div class="home-empty" id="emptyJobs">No updates in this tab right now. <a class="home-view-all" href="{{ route('jobs.index') }}">View all jobs →</a></div>
      <div class="home-panel-footer"><a class="home-view-all" href="{{ route('jobs.index') }}">Browse all government jobs →</a></div>
    </section>

    <section class="home-panel" id="results-admit">
      <div class="home-section-head home-panel-head">
        <div>
          <h2>Latest Results &amp; Admit Cards</h2>
          <p>Continue your exam journey with the next important update.</p>
        </div>
        <a class="home-view-all" href="{{ route('results.index') }}">See all →</a>
      </div>

      @forelse($updates as $update)
        @php
          $updateFacts = match ($update->type) {
            'result' => array_filter([
              'Stage' => $update->factValue(['Exam Stage']),
              'Shortlisted' => $update->factValue(['Shortlisted', 'Qualified']),
              'Next' => $update->factValue(['Next Stage']),
            ]),
            'admit_card' => array_filter([
              'Exam' => $update->factValue(['Exam Name']),
              'Download' => $update->factValue(['Admit Card Status', 'Download Window']),
              'Login' => $update->factValue(['Login Credentials']),
            ]),
            default => array_filter([
              'Exam' => $update->factValue(['Exam Name']),
              'Status' => $update->factValue(['Key Status']),
              'Challenge fee' => $update->factValue(['Challenge Fee']),
            ]),
          };
          $updateFactIcons = ['Stage' => '🎯', 'Shortlisted' => '✅', 'Next' => '➡️', 'Exam' => '📝', 'Download' => '⬇️', 'Login' => '🔐', 'Status' => '📌', 'Challenge fee' => '💳'];
        @endphp
        <article class="job-row update-row update-row--{{ str_replace('_', '-', $update->type) }}">
          <div>
            <a class="job-title" href="{{ $update->publicPath() }}">{{ $update->title }}</a>
            @if($update->lead)
              <p class="update-lead">{{ $update->lead }}</p>
            @endif
            <div class="job-meta">
              <span class="update-type">
                @if($update->type === 'result')📊 Result
                @elseif($update->type === 'admit_card')🎫 Admit Card
                @else🗝️ Answer Key
                @endif
              </span>
              @if($update->department)<span>🏢 {{ $update->department->name }}</span>@endif
              @if($update->published_at)<span>📅 Updated {{ $update->published_at->format('d M Y') }}</span>@endif
            </div>
            @if($updateFacts)
              <div class="job-keyfacts update-keyfacts">
                @foreach($updateFacts as $factLabel => $factValue)
                  <span><i aria-hidden="true">{{ $updateFactIcons[$factLabel] }}</i><b>{{ $factLabel }}:</b> {{ $factValue }}</span>
                @endforeach
              </div>
            @endif
          </div>
          <div class="job-right">
            @if($update->type === 'result')
              <span class="pill home-pill-new">RESULT OUT</span>
            @elseif($update->type === 'admit_card')
              <span class="pill home-pill-verified">AVAILABLE</span>
            @elseif($update->isObjectionOpen())
              <span class="pill home-pill-closing">Objection window</span>
            @else
              <span class="pill home-pill-verified">{{ strtoupper($update->typeLabel()) }}</span>
            @endif
            <span class="update-status">
              @if($update->type === 'answer_key' && $update->isObjectionOpen())
                @php
                  $objectionDaysLeft = (int) now()->startOfDay()->diffInDays($update->objection_end->copy()->startOfDay());
                @endphp
                <span class="is-urgent">⏳ Objection closes {{ $objectionDaysLeft === 0 ? 'today' : 'in '.$objectionDaysLeft.' '.\Illuminate\Support\Str::plural('day', $objectionDaysLeft) }}</span>
              @elseif($update->type === 'result' && $update->declared_at)
                <span>🏁 Declared {{ $update->declared_at->format('d M Y') }}</span>
              @endif
              @if($update->published_at)
                <span>🕒 {{ $update->published_at->diffForHumans() }}</span>
              @endif
            </span>
            <a class="update-details" href="{{ $update->publicPath() }}">View details →</a>
          </div>
        </article>
      @empty
        <div style="padding:24px;color:var(--muted);font-size:13px">No result or admit card updates yet.</div>
      @endforelse
      <div class="home-panel-footer"><a class="home-view-all" href="{{ route('results.index') }}">View all results &amp; admit cards →</a></div>
    </section>
  </div>

  <aside class="home-sidebar" id="alerts">
    <div class="side-panel home-side-card home-side-closing">
      <div class="home-side-head">
        <span class="home-side-icon" aria-hidden="true">🔥</span>
        <div>
          <h3>Closing Soon</h3>
          <p>Apply before these deadlines</p>
        </div>
      </div>
      <div class="home-closing-list">
        @forelse($closingSoon as $item)
          @php
            $itemDaysLeft = $item->daysLeft();
          @endphp
          <a href="{{ $item->publicPath() }}">
            <span class="home-closing-date">
              <b>{{ $item->last_date?->format('d') }}</b>
              <small>{{ $item->last_date?->format('M') }}</small>
            </span>
            <span class="home-closing-text">
              <strong>{{ Str::limit($item->title, 58) }}</strong>
              @if($itemDaysLeft !== null)
                <small>⏳ {{ $itemDaysLeft === 0 ? 'Last day today' : $itemDaysLeft.' '.Str::plural('day', $itemDaysLeft).' left' }}</small>
              @endif
            </span>
          </a>
        @empty
          <span class="home-side-empty">No deadlines in the next 14 days.</span>
        @endforelse
      </div>
    </div>

    @include('partials.banner', ['banners' => ($sidebarBanners ?? collect())->take(1), 'size' => 'banner-sidebar'])

    <div class="alert-box home-alert-box">
      <span class="home-alert-bell" aria-hidden="true">🔔</span>
      <h3>Never miss an update.</h3>
      <p>Get relevant job and exam alerts. Subscribe only to the categories you choose.</p>
      <ul>
        <li>New jobs & vacancies</li>
        <li>Results & admit cards</li>
        <li>100% free, unsubscribe anytime</li>
      </ul>
      <button type="button" class="btn btn-primary" data-open-alert-modal>Get Free Alerts →</button>
    </div>

    <div class="side-panel home-side-card">
      <div class="home-side-head">
        <span class="home-side-icon home-side-icon--blue" aria-hidden="true">📂</span>
        <div>
          <h3>Popular Categories</h3>
          <p>Most searched job types</p>
        </div>
      </div>
      <div class="home-pop-list">
        @foreach($popularCategories as $category)
          <a href="{{ $category['url'] }}">
            <span>{{ $category['label'] }}</span>
            <span class="count {{ $category['count'] ? 'has-jobs' : '' }}">{{ $category['count'] }}</span>
          </a>
        @endforeach
      </div>
    </div>
  </aside>
</div>

<section class="home-stats-band" aria-label="Today's opportunity snapshot">
  <div class="home-stat">
    <span class="home-stat-icon" aria-hidden="true"><svg viewBox="0 0 24 24" fill="currentColor"><path d="M9 3h6a2 2 0 0 1 2 2v1h3a2 2 0 0 1 2 2v4H2V8a2 2 0 0 1 2-2h3V5a2 2 0 0 1 2-2Zm0 3h6V5H9v1Zm-7 8h8v1a1 1 0 0 0 1 1h2a1 1 0 0 0 1-1v-1h8v5a2 2 0 0 1-2 2H4a2 2 0 0 1-2-2v-5Z"/></svg></span>
    <b data-count-up="{{ $jobCount }}">{{ number_format($jobCount) }}</b>
    <span>Active Job Updates</span>
  </div>
  <div class="home-stat">
    <span class="home-stat-icon" aria-hidden="true"><svg viewBox="0 0 24 24" fill="currentColor"><path d="M12 2a10 10 0 1 1 0 20 10 10 0 0 1 0-20Zm1 5h-2v6l5 3 1-1.7-4-2.4V7Z"/></svg></span>
    <b data-count-up="{{ $closingCount }}">{{ number_format($closingCount) }}</b>
    <span>Closing This Week</span>
  </div>
  <div class="home-stat">
    <span class="home-stat-icon" aria-hidden="true"><svg viewBox="0 0 24 24" fill="currentColor"><path d="M7 3h10v2h4v3a5 5 0 0 1-4.6 5A5 5 0 0 1 13 15.9V18h3v3H8v-3h3v-2.1A5 5 0 0 1 7.6 13 5 5 0 0 1 3 8V5h4V3Zm10 4v4a3 3 0 0 0 2-3V7h-2ZM5 7v1a3 3 0 0 0 2 3V7H5Z"/></svg></span>
    <b data-count-up="{{ $resultCount }}">{{ number_format($resultCount) }}</b>
    <span>New Results</span>
  </div>
  <div class="home-stat">
    <span class="home-stat-icon" aria-hidden="true"><svg viewBox="0 0 24 24" fill="currentColor"><path d="M4 4h16a2 2 0 0 1 2 2v12a2 2 0 0 1-2 2H4a2 2 0 0 1-2-2V6a2 2 0 0 1 2-2Zm5 4a2.5 2.5 0 1 0 0 5 2.5 2.5 0 0 0 0-5Zm-4 9h8c0-2-1.8-3-4-3s-4 1-4 3Zm9-8v2h5V9h-5Zm0 4v2h4v-2h-4Z"/></svg></span>
    <b data-count-up="{{ $admitCount }}">{{ number_format($admitCount) }}</b>
    <span>Admit Cards Released</span>
  </div>
</section>

<section class="home-section" id="browse">
  <div class="home-section-head">
    <div>
      <h2>Find jobs that match your profile</h2>
      <p>Browse curated pages by qualification, location and department.</p>
    </div>
  </div>
  @php
    $browseGroups = [
      ['title' => 'By Qualification', 'more' => 'All qualifications', 'note' => 'Jobs matching your education level', 'tone' => 'blue', 'param' => 'qualification', 'items' => $browseQualifications, 'icon' => 'M12 3 1 9l11 6 9-4.9V17h2V9L12 3Zm-6.8 9.6V16c0 1.7 3 3.5 6.8 3.5s6.8-1.8 6.8-3.5v-3.4L12 16.4l-6.8-3.8Z'],
      ['title' => 'By State / UT', 'more' => 'All states & UTs', 'note' => 'State government & local vacancies', 'tone' => 'green', 'param' => 'state', 'items' => $browseStates, 'icon' => 'M12 2a7 7 0 0 0-7 7c0 5.2 7 13 7 13s7-7.8 7-13a7 7 0 0 0-7-7Zm0 9.5A2.5 2.5 0 1 1 12 6.5a2.5 2.5 0 0 1 0 5Z'],
      ['title' => 'By Department', 'more' => 'All departments', 'note' => 'Central recruiting bodies & sectors', 'tone' => 'gold', 'param' => 'department', 'items' => $browseDepartments, 'icon' => 'M12 2 2 7v2h20V7L12 2ZM4 11v7h3v-7H4Zm6.5 0v7h3v-7h-3Zm6.5 0v7h3v-7h-3ZM2 20v2h20v-2H2Z'],
    ];
  @endphp
  <div class="home-browse-grid">
    @foreach($browseGroups as $group)
      <div class="home-browse-card home-browse-card--{{ $group['tone'] }}">
        <div class="home-browse-head">
          <span class="home-browse-icon" aria-hidden="true"><svg viewBox="0 0 24 24" fill="currentColor"><path d="{{ $group['icon'] }}"/></svg></span>
          <div>
            <h3>{{ $group['title'] }}</h3>
            <p>{{ $group['note'] }}</p>
          </div>
          <span class="home-browse-total" title="Active jobs">{{ number_format($group['items']->sum('posts_count')) }} jobs</span>
        </div>
        <div class="home-chips">
          @foreach($group['items'] as $item)
            <a class="home-chip" href="{{ route('jobs.index', [$group['param'] => $item->slug]) }}">
              {{ $item->name }}
              <em class="{{ $item->posts_count ? 'has-jobs' : '' }}">{{ $item->posts_count }}</em>
            </a>
          @endforeach
        </div>
        <a class="home-browse-more" href="{{ route('jobs.index') }}">{{ $group['more'] }} →</a>
      </div>
    @endforeach
  </div>
</section>

<section class="home-section" id="exams">
  <div class="home-section-head">
    <div>
      <h2>Popular examinations</h2>
      <p>One place for every stage of your exam journey.</p>
    </div>
    <a class="home-view-all" href="{{ route('jobs.index') }}">All exams →</a>
  </div>
  <div class="home-exam-grid">
    @foreach($popularExams as $exam)
      <a class="home-exam" href="{{ $exam['url'] }}">
        <div class="home-exam-top">
          <span class="home-exam-badge" aria-hidden="true">{{ $exam['short'] }}</span>
          <div>
            <strong>{{ $exam['title'] }}</strong>
            <small>{{ $exam['body'] }}</small>
          </div>
        </div>
        <div class="home-exam-stages">
          @foreach(explode(' · ', $exam['stages']) as $stage)
            <span>{{ $stage }}</span>
          @endforeach
        </div>
        <div class="home-exam-foot">
          <span>🎓 {{ $exam['eligibility'] }}</span>
          <span class="home-exam-updates">{{ $exam['updates'] ? $exam['updates'].' '.\Illuminate\Support\Str::plural('update', $exam['updates']) : 'Track exam' }} →</span>
        </div>
      </a>
    @endforeach
  </div>
</section>

<section class="home-section" id="guides">
  <div class="home-section-head">
    <div>
      <h2>Helpful preparation guides</h2>
      <p>Useful information beyond daily notifications.</p>
    </div>
    <a class="home-view-all" href="{{ route('news.index') }}">Read all guides →</a>
  </div>
  @php
    $guides = [
      [
        'step' => '01', 'tag' => 'Before applying', 'read' => '4 min read', 'url' => route('news.index'),
        'title' => 'How to read a government job notification',
        'text' => 'Understand eligibility, age limits, fees and important dates before applying.',
        'points' => ['Check age limit & relaxation', 'Verify qualification & fee', 'Note last date & exam date'],
      ],
      [
        'step' => '02', 'tag' => 'Application', 'read' => '3 min read', 'url' => route('news.index'),
        'title' => 'Documents required for online applications',
        'text' => 'Prepare certificates, photographs and signatures before the application window opens.',
        'points' => ['Photo & signature in correct size', 'Category / domicile certificates', 'Valid ID proof & mark sheets'],
      ],
      [
        'step' => '03', 'tag' => 'After applying', 'read' => '5 min read', 'url' => route('syllabus.index'),
        'title' => 'How to track your exam timeline',
        'text' => 'Follow notification, application, exam, admit card, answer key and result updates.',
        'points' => ['Admit card & exam city slip', 'Answer key & objection window', 'Result & next stage dates'],
      ],
    ];
  @endphp
  <div class="home-browse-grid">
    @foreach($guides as $guide)
      <a class="home-guide" href="{{ $guide['url'] }}">
        <div class="home-guide-top">
          <span class="home-guide-step">{{ $guide['step'] }}</span>
          <span class="home-guide-tag">{{ $guide['tag'] }}</span>
          <span class="home-guide-read">🕒 {{ $guide['read'] }}</span>
        </div>
        <h3>{{ $guide['title'] }}</h3>
        <p>{{ $guide['text'] }}</p>
        <ul>
          @foreach($guide['points'] as $point)
            <li>{{ $point }}</li>
          @endforeach
        </ul>
        <span class="home-guide-cta">Read guide →</span>
      </a>
    @endforeach
  </div>
</section>
@endsection

@push('scripts')
<script>
(function(){
  const tabs=document.querySelectorAll('[data-home-tab]');
  const rows=document.querySelectorAll('#jobList .job-row[data-type]');
  const empty=document.getElementById('emptyJobs');
  if(!tabs.length||!rows.length) return;

  tabs.forEach(tab=>{
    tab.addEventListener('click',()=>{
      const type=tab.getAttribute('data-home-tab');
      tabs.forEach(x=>{
        x.classList.toggle('active',x===tab);
        x.setAttribute('aria-selected',x===tab?'true':'false');
      });

      let visible=0;
      rows.forEach(row=>{
        const match=type==='all'||row.dataset.type===type;
        row.style.display=match?'grid':'none';
        if(match) visible++;
      });

      if(empty) empty.style.display=visible===0?'block':'none';
    });
  });
})();

(function(){
  const counters=document.querySelectorAll('[data-count-up]');
  if(!counters.length||!('IntersectionObserver' in window)||window.matchMedia('(prefers-reduced-motion: reduce)').matches) return;

  const format=new Intl.NumberFormat('en-IN');
  const animate=el=>{
    const target=parseInt(el.dataset.countUp,10)||0;
    const duration=1800;
    const start=performance.now();
    const step=now=>{
      const progress=Math.min((now-start)/duration,1);
      const eased=1-Math.pow(1-progress,3);
      el.textContent=format.format(Math.round(target*eased));
      if(progress<1) requestAnimationFrame(step);
    };
    requestAnimationFrame(step);
  };

  counters.forEach(el=>{ el.textContent='0'; });
  const observer=new IntersectionObserver(entries=>{
    entries.forEach(entry=>{
      if(!entry.isIntersecting) return;
      animate(entry.target);
      observer.unobserve(entry.target);
    });
  },{threshold:.4});
  counters.forEach(el=>observer.observe(el));
})();
</script>
@endpush
