@extends('layouts.public')

@section('title', $post->meta_title ?: $post->title)
@section('meta_description', $post->meta_description ?: Str::limit(strip_tags($post->lead), 155))

@if(! empty($post->faqs))
@push('head')
<script type="application/ld+json">
{!! json_encode([
  '@context' => 'https://schema.org',
  '@type' => 'FAQPage',
  'mainEntity' => collect($post->faqs)
    ->filter(fn ($faq) => filled($faq['question'] ?? null) && filled($faq['answer'] ?? null))
    ->map(fn ($faq) => [
      '@type' => 'Question',
      'name' => $faq['question'],
      'acceptedAnswer' => ['@type' => 'Answer', 'text' => $faq['answer']],
    ])
    ->values()
    ->all(),
], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG) !!}
</script>
@endpush
@endif

@section('content')
@php
  $orgShort = strtoupper(Str::of($post->authority ?? $post->department?->name ?? 'GOVT')->explode(' ')->take(2)->map(fn ($w) => Str::substr($w, 0, 1))->join(''));
  if (strlen($orgShort) < 2) { $orgShort = 'FG'; }
@endphp
<div class="detail-layout">
  <div>
    <article class="sn-article">
      <div class="sn-org-mark">{{ $orgShort }}</div>
      <h1>{{ $post->title }}</h1>

      <div class="sn-meta-row">
        @if($post->published_at)
          <span class="sn-date-pill">{{ $post->published_at->timezone('Asia/Kolkata')->format('g:i A d/m/Y') }}</span>
        @endif
        @if($post->verified_by)
          <span class="sn-byline">By <strong>{{ $post->verified_by }}</strong> · Editorial Desk</span>
        @endif
      </div>

      @if($post->is_verified)
        <div class="sn-verified">
          ✔ Verified from the official notification · आधिकारिक अधिसूचना से सत्यापित
          @if($post->source_url)
            <a href="{{ $post->source_url }}" target="_blank" rel="noopener noreferrer">Source ↗</a>
          @endif
        </div>
      @endif

      @if($post->facts)
        <ul class="sn-summary">
          @foreach($post->facts as $fact)
            <li><strong>{{ $fact['label'] ?? '' }}:</strong> {{ $fact['value'] ?? '' }}</li>
          @endforeach
          @if($post->authority)
            <li><strong>Department / Authority:</strong> {{ $post->authority }}</li>
          @endif
          @if($post->last_date)
            <li><strong>Last Date:</strong> {{ $post->last_date->format('d M Y') }}
              @if($post->last_date->isFuture())
                ({{ (int) now()->diffInDays($post->last_date) }} days left)
              @endif
            </li>
          @endif
        </ul>
      @elseif($post->lead)
        <p class="article-lead">{{ $post->lead }}</p>
      @endif

      <div class="sn-keyfacts" aria-label="Key facts">
        @if($post->vacancies)
          <div><small>Vacancies · पद</small><strong>{{ number_format($post->vacancies) }}</strong></div>
        @endif
        @if($post->last_date)
          <div><small>Last date · अंतिम तिथि</small><strong class="highlight-date">{{ $post->last_date->format('d M Y') }}</strong></div>
        @endif
        @if($post->qualification)
          <div><small>Qualification</small><strong>{{ $post->qualification->name }}</strong></div>
        @endif
        @if($post->state)
          <div><small>Location</small><strong>{{ $post->state->name }}</strong></div>
        @endif
      </div>

      <div class="sn-cat-tags">
        @if($post->qualification)
          <a href="{{ route('jobs.index', ['qualification' => $post->qualification->slug]) }}">{{ $post->qualification->name }}</a>
        @endif
        @if($post->department)
          <a href="{{ route('jobs.index', ['department' => $post->department->slug]) }}">{{ $post->department->name }}</a>
        @endif
        @if($post->state)
          <a href="{{ route('jobs.index', ['state' => $post->state->slug]) }}">{{ $post->state->name }}</a>
        @endif
        <a href="{{ url('/'.match($post->type){'job'=>'jobs','result'=>'results','admit_card'=>'admit-card','answer_key'=>'answer-key','news'=>'news','syllabus'=>'syllabus',default=>'jobs'}) }}">{{ $post->typeLabel() }}</a>
      </div>

      @include('partials.banner', ['banners' => ($inArticleBanners ?? collect())->take(1), 'size' => 'banner-inline'])

      @if($post->important_dates)
      <section class="card">
        <h2>🗓️ Important Dates</h2>
        <div class="table-wrap">
          <table>
            <thead><tr><th>Event / Stage</th><th>Schedule / Details</th></tr></thead>
            <tbody>
              @foreach($post->important_dates as $row)
                <tr>
                  <td>{{ $row['event'] ?? '' }}</td>
                  <td class="{{ !empty($row['highlight']) ? 'highlight-date' : '' }}">{{ $row['detail'] ?? '' }}</td>
                </tr>
              @endforeach
            </tbody>
          </table>
        </div>
      </section>
      @endif

      @if($post->body_html)
      <section class="card">
        {!! $post->body_html !!}
      </section>
      @endif

      @foreach($post->tables ?? [] as $table)
        @php
          $headers = array_map('trim', explode(',', $table['headers_csv'] ?? implode(',', $table['headers'] ?? [])));
          $rowsRaw = $table['rows_pipe'] ?? null;
          if ($rowsRaw) {
            $rows = array_values(array_filter(array_map(fn($l) => array_map('trim', explode('|', $l)), preg_split('/\r\n|\r|\n/', $rowsRaw))));
          } else {
            $rows = $table['rows'] ?? [];
          }
        @endphp
        <section class="card">
          <h2>{{ $table['title'] ?? 'Details' }}</h2>
          <div class="table-wrap">
            <table>
              <thead><tr>@foreach($headers as $h)<th>{{ $h }}</th>@endforeach</tr></thead>
              <tbody>
                @foreach($rows as $row)
                  <tr>@foreach((array)$row as $cell)<td>{{ $cell }}</td>@endforeach</tr>
                @endforeach
              </tbody>
            </table>
          </div>
        </section>
      @endforeach

      @if($post->steps)
      <section class="card">
        <h2>📝 How to Apply / Proceed</h2>
        <ol>
          @foreach($post->steps as $step)
            <li>{{ is_array($step) ? ($step['text'] ?? '') : $step }}</li>
          @endforeach
        </ol>
      </section>
      @endif

      @if($post->bullets)
      <section class="card">
        <h2>📋 Important Instructions</h2>
        <ul>
          @foreach($post->bullets as $bullet)
            <li>{!! is_array($bullet) ? ($bullet['text'] ?? '') : $bullet !!}</li>
          @endforeach
        </ul>
      </section>
      @endif

      @if($post->official_links)
      <section class="official-box" id="official-links">
        <h2>🔗 Official Website / Documents</h2>
        <p>Always verify complete rules on the official portal before applying or downloading.</p>
        <div class="link-table">
          @foreach($post->official_links as $link)
            <div class="link-row">
              <div>
                <strong>{{ $link['label'] ?? 'Link' }}</strong>
                @if(!empty($link['description']))<small>{{ $link['description'] }}</small>@endif
              </div>
              <a class="btn btn-{{ $link['style'] ?? 'primary' }}"
                 href="{{ $link['url'] ?? '#' }}"
                 @if(!empty($link['external'])) target="_blank" rel="noopener noreferrer" @endif>
                Open {{ !empty($link['external']) ? '↗' : '→' }}
              </a>
            </div>
          @endforeach
        </div>
      </section>
      @endif

      @include('partials.lifecycle', ['exam' => $post->exam])

      @if($post->faqs)
      <section class="card">
        <h2>❓ Frequently Asked Questions</h2>
        @foreach($post->faqs as $i => $faq)
          <details @if($i===0) open @endif>
            <summary>{{ $faq['question'] ?? '' }}</summary>
            <p>{{ $faq['answer'] ?? '' }}</p>
          </details>
        @endforeach
      </section>
      @endif

      <div class="trust-box">
        <div>
          @if($post->is_verified)
            ✔ Source verified @if($post->verified_at) on {{ $post->verified_at->format('d M Y, h:i A') }} @endif
            @if($post->source_url) against <a href="{{ $post->source_url }}" target="_blank" rel="noopener">official source</a>.@endif
          @else
            Editorial review pending. Cross-check official portals before acting.
          @endif
        </div>
        <button class="report-link" type="button" onclick="document.getElementById('reportBox').style.display='block'">Report an error or broken link</button>
      </div>

      <div id="reportBox" class="card" style="display:none">
        <h2>Report an error</h2>
        <form method="POST" action="{{ route('reports.store') }}">
          @csrf
          <input type="hidden" name="post_id" value="{{ $post->id }}">
          <input type="hidden" name="url" value="{{ url()->current() }}">
          <p><input class="filter-input" type="email" name="reporter_email" placeholder="Email (optional)"></p>
          <p>
            <select class="filter-select" name="issue_type">
              <option value="broken_link">Broken link</option>
              <option value="wrong_date">Wrong date</option>
              <option value="other">Other</option>
            </select>
          </p>
          <p><textarea class="filter-input" name="message" rows="3" required placeholder="Describe the issue"></textarea></p>
          <button class="btn btn-primary" type="submit">Submit report</button>
        </form>
        @if(session('report_ok'))
          <p style="color:#126b48;margin-top:10px">{{ session('report_ok') }}</p>
        @endif
      </div>

      @if($relatedByCategory->isNotEmpty())
      <section class="card sn-related">
        <h2>Related open jobs · मिलती-जुलती खुली भर्तियाँ</h2>
        <div class="sn-related-tabs" role="tablist">
          @foreach($categoryTabs as $i => $tab)
            <button type="button" class="sn-tab {{ $i === 0 ? 'active' : '' }}" data-tab="{{ $tab['key'] }}">{{ $tab['label'] }}</button>
          @endforeach
        </div>
        @foreach($categoryTabs as $i => $tab)
          <div class="sn-tab-panel {{ $i === 0 ? 'active' : '' }}" data-panel="{{ $tab['key'] }}">
            <div class="side-list">
              @foreach($tab['posts'] as $item)
                <a href="{{ $item->publicPath() }}">
                  <span>{{ Str::limit($item->title, 80) }}</span>
                  @if($item->last_date)
                    <span class="count">{{ $item->last_date->format('d M') }}</span>
                  @endif
                </a>
              @endforeach
            </div>
            <a class="sn-see-all" href="{{ $tab['url'] }}">See all {{ $tab['label'] }} jobs →</a>
          </div>
        @endforeach
      </section>
      @endif
    </article>
  </div>

  @include('partials.sidebar', [
    'departments' => $departments,
    'related' => $related,
  ])
</div>
@endsection

@push('scripts')
<script>
document.querySelectorAll('.sn-tab').forEach(btn=>{
  btn.addEventListener('click',()=>{
    const key=btn.dataset.tab;
    btn.parentElement.querySelectorAll('.sn-tab').forEach(b=>b.classList.remove('active'));
    btn.classList.add('active');
    const root=btn.closest('.sn-related');
    root.querySelectorAll('.sn-tab-panel').forEach(p=>p.classList.toggle('active', p.dataset.panel===key));
  });
});
</script>
@endpush
