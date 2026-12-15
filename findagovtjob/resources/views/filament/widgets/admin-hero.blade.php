<x-filament-widgets::widget>
  <div class="fagj-hero">
    <div class="fagj-hero__glow" aria-hidden="true"></div>
    <div class="fagj-hero__grid" aria-hidden="true"></div>

    <div class="fagj-hero__content">
      <div>
        <p class="fagj-hero__eyebrow">FindAGovtJob · Admin Studio</p>
        <h2 class="fagj-hero__title">Welcome back, {{ $name }}</h2>
        <p class="fagj-hero__lead">
          Keep jobs, results and alerts fresh. Today is {{ $dateLabel }} · {{ $timeLabel }}
        </p>
      </div>

      <div class="fagj-hero__pills">
        <div class="fagj-hero__pill">
          <span>Jobs published today</span>
          <strong>{{ $jobsToday }}</strong>
        </div>
        <div class="fagj-hero__pill fagj-hero__pill--mint">
          <span>Live posts</span>
          <strong>{{ $totalLive }}</strong>
        </div>
      </div>
    </div>
  </div>
</x-filament-widgets::widget>
