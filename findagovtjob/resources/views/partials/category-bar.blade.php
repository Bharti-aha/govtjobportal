@php
  $departments = $siteDepartments ?? collect();
  $qualifications = $siteQualifications ?? collect();
  $states = $siteStates ?? collect();
@endphp
<section class="category-bar" aria-label="{{ __('Browse categories') }}">
  <div class="category-bar-inner">
    @unless(request()->routeIs('jobs.index'))
      <span class="category-bar-label">{{ __('Categories') }}</span>
    @endunless
    <div class="category-chips">
      @foreach($qualifications as $item)
        <a class="category-chip" href="{{ route('jobs.index', ['qualification' => $item->slug]) }}">
          {{ __($item->name) }}
          <em>{{ $item->posts_count }}</em>
        </a>
      @endforeach
      @foreach($departments as $item)
        <a class="category-chip cat-dept" href="{{ route('jobs.index', ['department' => $item->slug]) }}">
          {{ __($item->name) }}
          <em>{{ $item->posts_count }}</em>
        </a>
      @endforeach
      @foreach($states->take(6) as $item)
        <a class="category-chip cat-state" href="{{ route('jobs.index', ['state' => $item->slug]) }}">
          {{ __($item->name) }}
          <em>{{ $item->posts_count }}</em>
        </a>
      @endforeach
    </div>
  </div>
</section>
