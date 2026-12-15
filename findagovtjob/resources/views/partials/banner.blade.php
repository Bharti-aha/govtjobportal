@php
  $items = $banners ?? collect();
  $sizeClass = $size ?? 'banner-header';
  $showLabel = $showLabel ?? true;
@endphp
@foreach($items as $banner)
  <div class="ad-unit {{ $sizeClass }}">
    @if($showLabel)
      <div class="ad-unit-label">Advertisement</div>
    @endif
    <div class="promo-banner" style="{{ $banner->bg_color ? '--banner-bg:'.$banner->bg_color : '' }}">
      @if($banner->link_url)
        <a href="{{ $banner->link_url }}" target="_blank" rel="noopener noreferrer sponsored" class="promo-banner-link">
      @else
        <div class="promo-banner-link">
      @endif
        @if($banner->imageUrl())
          <img src="{{ $banner->imageUrl() }}" alt="{{ $banner->title }}" loading="lazy" onerror="this.closest('.ad-unit').style.display='none'">
        @else
          <div class="promo-banner-fallback">
            <div>
              <strong>{{ $banner->title }}</strong>
              @if($banner->subtitle)<span>{{ $banner->subtitle }}</span>@endif
            </div>
            @if($banner->button_text)
              <span class="promo-banner-btn">{{ $banner->button_text }}</span>
            @endif
          </div>
        @endif
      @if($banner->link_url)
        </a>
      @else
        </div>
      @endif
    </div>
  </div>
@endforeach
