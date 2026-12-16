<aside class="sidebar">
  <div class="side-panel">
    <h3>{{ __('Browse by Department') }}</h3>
    <div class="side-list">
      @foreach(($departments ?? $siteDepartments ?? collect()) as $dept)
        <a href="{{ route('jobs.index', ['department' => $dept->slug]) }}">
          <span>{{ __($dept->name) }}</span>
          <span class="count">{{ $dept->posts_count ?? 0 }}</span>
        </a>
      @endforeach
    </div>
  </div>

  <div class="side-panel">
    <h3>{{ __('By Qualification') }}</h3>
    <div class="side-list">
      @foreach(($siteQualifications ?? collect()) as $q)
        <a href="{{ route('jobs.index', ['qualification' => $q->slug]) }}">
          <span>{{ __($q->name) }}</span>
          <span class="count">{{ $q->posts_count ?? 0 }}</span>
        </a>
      @endforeach
    </div>
  </div>

  <div class="side-panel">
    <h3>{{ __('By State') }}</h3>
    <div class="side-list">
      @foreach(($siteStates ?? collect())->take(8) as $st)
        <a href="{{ route('jobs.index', ['state' => $st->slug]) }}">
          <span>{{ __($st->name) }}</span>
          <span class="count">{{ $st->posts_count ?? 0 }}</span>
        </a>
      @endforeach
    </div>
  </div>

  @include('partials.banner', ['banners' => $sidebarBanners ?? collect(), 'size' => 'banner-sidebar'])

  <div class="alert-box">
    <h3>{{ __('Free Job Alerts') }}</h3>
    <p>{{ __('Get daily Sarkari Naukri, result & admit card updates — same style as popular govt job sites.') }}</p>
    <button type="button" class="btn btn-primary" data-open-alert-modal>{{ __('Notify Me') }}</button>
  </div>

  @if(!empty($related) && count($related))
  <div class="side-panel">
    <h3>{{ __('Related Updates') }}</h3>
    <div class="side-list">
      @foreach($related as $item)
        <a href="{{ $item->publicPath() }}"><span>{{ Str::limit($item->title, 48) }}</span></a>
      @endforeach
    </div>
  </div>
  @endif
</aside>
