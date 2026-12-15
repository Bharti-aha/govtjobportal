<x-filament-widgets::widget>
  <div class="vx-dash">
    <div class="vx-dash__row">
      {{-- Congratulations / welcome --}}
      <div class="vx-card vx-congrats">
        <div class="vx-congrats__body">
          <div class="vx-congrats__copy">
            <h3 class="vx-congrats__title">Congratulations {{ $name }}! 🎉</h3>
            <p class="vx-congrats__sub">Top publisher this month</p>
            <p class="vx-congrats__metric">{{ $jobsToday }} <span>jobs today</span></p>
            <a href="{{ $postsUrl }}" class="vx-btn vx-btn--primary">View Posts</a>
          </div>
          <div class="vx-congrats__art">
            <img
              src="{{ asset('vuexy/img/illustrations/card-advance-sale.png') }}"
              alt=""
              height="140"
              width="140"
            >
          </div>
        </div>
      </div>

      {{-- Statistics strip --}}
      <div class="vx-card vx-stats">
        <div class="vx-stats__head">
          <h3>Statistics</h3>
          <small>Live portal snapshot</small>
        </div>
        <div class="vx-stats__grid">
          <a href="{{ $postsUrl }}" class="vx-stat">
            <span class="vx-stat__icon vx-stat__icon--primary" aria-hidden="true">
              <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75"><path d="M21 12c0 1.66-4 3-9 3s-9-1.34-9-3"/><path d="M3 5v14c0 1.66 4 3 9 3s9-1.34 9-3V5"/><path d="M21 5c0 1.66-4 3-9 3S3 6.66 3 5s4-3 9-3 9 1.34 9 3z"/></svg>
            </span>
            <span>
              <strong>{{ number_format($activeJobs) }}</strong>
              <small>Active Jobs</small>
            </span>
          </a>
          <a href="{{ $subscribersUrl }}" class="vx-stat">
            <span class="vx-stat__icon vx-stat__icon--info" aria-hidden="true">
              <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M22 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>
            </span>
            <span>
              <strong>{{ number_format($subscribers) }}</strong>
              <small>Subscribers</small>
            </span>
          </a>
          <a href="{{ $postsUrl }}" class="vx-stat">
            <span class="vx-stat__icon vx-stat__icon--danger" aria-hidden="true">
              <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75"><path d="M14.5 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V7.5L14.5 2z"/><polyline points="14 2 14 8 20 8"/></svg>
            </span>
            <span>
              <strong>{{ number_format($published) }}</strong>
              <small>Published</small>
            </span>
          </a>
          <a href="{{ $errorsUrl }}" class="vx-stat">
            <span class="vx-stat__icon vx-stat__icon--success" aria-hidden="true">
              <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75"><path d="m21.73 18-8-14a2 2 0 0 0-3.48 0l-8 14A2 2 0 0 0 4 21h16a2 2 0 0 0 1.73-3Z"/><path d="M12 9v4"/><path d="M12 17h.01"/></svg>
            </span>
            <span>
              <strong>{{ number_format($openErrors) }}</strong>
              <small>Open Reports</small>
            </span>
          </a>
        </div>
      </div>
    </div>

    <div class="vx-dash__row vx-dash__row--mid">
      <div class="vx-mid-stack">
        <div class="vx-mid-stack__top">
          <div class="vx-card vx-mini">
            <div class="vx-mini__head">
              <h4>Closing Soon</h4>
              <p>Next 7 days</p>
            </div>
            <div class="vx-spark vx-spark--teal" aria-hidden="true">
              <span></span><span></span><span></span><span></span><span></span><span></span><span></span>
            </div>
            <div class="vx-mini__foot">
              <strong>{{ $closingSoon }}</strong>
              <em class="vx-up">Needs attention</em>
            </div>
          </div>

          <div class="vx-card vx-mini">
            <div class="vx-mini__head">
              <h4>{{ $drafts }}</h4>
              <p>Drafts</p>
            </div>
            <div class="vx-ring" style="--vx-ring: {{ min(100, $drafts * 12) }}%" aria-hidden="true">
              <span>{{ min(100, $drafts * 12) }}%</span>
            </div>
            <p class="vx-mini__note">Waiting to publish</p>
          </div>
        </div>

        <div class="vx-card vx-leads">
          <div class="vx-leads__copy">
            <div>
              <h4>Alert Subscribers</h4>
              <p>Active list</p>
            </div>
            <div>
              <strong>{{ number_format($subscribers) }}</strong>
              <em class="vx-up">Live</em>
            </div>
          </div>
          <div class="vx-donut" style="--vx-donut: {{ min(100, max(8, $subscribers ? 72 : 12)) }}%" aria-hidden="true">
            <span>{{ $subscribers ?: 0 }}</span>
          </div>
        </div>
      </div>

      <div class="vx-card vx-report">
        <div class="vx-report__main">
          <h3>Content Report</h3>
          <div class="vx-bars" role="img" aria-label="Published posts by month">
            @foreach($monthCounts as $i => $count)
              <div class="vx-bars__col">
                <div class="vx-bars__stack">
                  <div
                    class="vx-bars__bar vx-bars__bar--primary"
                    style="height: {{ max(8, (int) round(($count / $maxMonth) * 100)) }}%"
                    title="{{ $count }} published"
                  ></div>
                </div>
                <span>{{ $monthLabels[$i] }}</span>
              </div>
            @endforeach
          </div>
        </div>
        <div class="vx-report__side">
          <p class="vx-report__year">{{ now()->year }}</p>
          <strong class="vx-report__total">{{ number_format($published) }}</strong>
          <p class="vx-report__budget"><span>Live posts</span> across all types</p>
          <ul class="vx-type-list">
            @foreach($byType as $label => $count)
              <li>
                <span>{{ $label }}</span>
                <div class="vx-type-list__track">
                  <i style="width: {{ max(4, (int) round(($count / $maxType) * 100)) }}%"></i>
                </div>
                <b>{{ $count }}</b>
              </li>
            @endforeach
          </ul>
          <a href="{{ $createPostUrl }}" class="vx-btn vx-btn--primary vx-btn--block">Create Post</a>
        </div>
      </div>
    </div>
  </div>
</x-filament-widgets::widget>
