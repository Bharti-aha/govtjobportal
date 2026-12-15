@php
  $icons = [
    'briefcase' => '<path stroke-linecap="round" stroke-linejoin="round" d="M20.25 14.15v4.25a2.25 2.25 0 01-2.25 2.25h-12a2.25 2.25 0 01-2.25-2.25v-4.25M15.75 18.75h.008M3.75 9.75h16.5a.75.75 0 01.75.75v1.5a2.25 2.25 0 01-2.25 2.25h-13.5A2.25 2.25 0 013 12v-1.5a.75.75 0 01.75-.75zM8.25 9.75V6.75A2.25 2.25 0 0110.5 4.5h3a2.25 2.25 0 012.25 2.25v3"/>',
    'stack' => '<path stroke-linecap="round" stroke-linejoin="round" d="M6 6.878V6a2.25 2.25 0 012.25-2.25h7.5A2.25 2.25 0 0118 6v.878M6 6.878A2.25 2.25 0 005.25 9v.878M6 6.878l6 3.25 6-3.25M5.25 9.878l6 3.25 6-3.25M5.25 9.878A2.25 2.25 0 004.5 12v4.5A2.25 2.25 0 006.75 18.75h10.5A2.25 2.25 0 0019.5 16.5V12a2.25 2.25 0 00-.75-1.622"/>',
    'academic' => '<path stroke-linecap="round" stroke-linejoin="round" d="M4.26 10.147a60.438 60.438 0 00-.491 6.347A48.627 48.627 0 0112 20.904a48.627 48.627 0 018.232-4.41 60.46 60.46 0 00-.491-6.347m-15.482 0a50.736 50.736 0 00-2.658-.813A59.918 59.918 0 0112 3.493a59.9 59.9 0 0110.399 5.84c-.896.248-1.783.52-2.658.814m-15.482 0A50.917 50.917 0 0112 13.489a50.917 50.917 0 017.74-3.342"/>',
    'photo' => '<path stroke-linecap="round" stroke-linejoin="round" d="M2.25 15.75l5.159-5.159a2.25 2.25 0 013.182 0l5.159 5.159m-1.5-1.5l1.409-1.409a2.25 2.25 0 013.182 0l2.909 2.909M3.75 21h16.5A2.25 2.25 0 0022.5 18.75V5.25A2.25 2.25 0 0020.25 3H3.75A2.25 2.25 0 001.5 5.25v13.5A2.25 2.25 0 003.75 21z"/>',
    'building' => '<path stroke-linecap="round" stroke-linejoin="round" d="M3.75 21h16.5M4.5 3h15M5.25 3v18m13.5-18v18M9 6.75h1.5m-1.5 3h1.5m-1.5 3h1.5m3-6H15m-1.5 3H15m-1.5 3H15M9 21v-3.375c0-.621.504-1.125 1.125-1.125h3.75c.621 0 1.125.504 1.125 1.125V21"/>',
    'bell' => '<path stroke-linecap="round" stroke-linejoin="round" d="M14.857 17.082a23.848 23.848 0 005.454-1.31A8.967 8.967 0 0118 9.75V9A6 6 0 006 9v.75a8.967 8.967 0 01-2.312 6.022c1.733.64 3.56 1.085 5.455 1.31m5.714 0a24.255 24.255 0 01-5.714 0m5.714 0a3 3 0 11-5.714 0"/>',
    'alert' => '<path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126zM12 15.75h.007v.008H12v-.008z"/>',
    'globe' => '<path stroke-linecap="round" stroke-linejoin="round" d="M12 21a9.004 9.004 0 008.716-6.747M12 21a9.004 9.004 0 01-8.716-6.747M12 21c2.485 0 4.5-4.03 4.5-9S14.485 3 12 3m0 18c-2.485 0-4.5-4.03-4.5-9S9.515 3 12 3m0 0a8.997 8.997 0 017.843 4.582M12 3a8.997 8.997 0 00-7.843 4.582m15.686 0A11.953 11.953 0 0112 10.5c-2.998 0-5.74-1.1-7.843-2.918m15.686 0A8.959 8.959 0 0121 12c0 .778-.099 1.533-.284 2.253m0 0A17.919 17.919 0 0112 16.5c-3.162 0-6.133-.815-8.716-2.247m0 0A9.015 9.015 0 013 12c0-1.605.42-3.113 1.157-4.418"/>',
  ];
@endphp

<x-filament-widgets::widget>
  <x-filament::section class="fagj-actions-panel">
    <div class="fagj-actions">
      <div class="fagj-actions__head">
        <div>
          <h3>Quick actions</h3>
          <p>Jump into the workflows you use most</p>
        </div>
      </div>

      <div class="fagj-actions__grid">
        @foreach($actions as $action)
          <a
            href="{{ $action['url'] }}"
            class="fagj-action fagj-action--{{ $action['tone'] }}"
            @if(!empty($action['external'])) target="_blank" rel="noopener noreferrer" @endif
          >
            <span class="fagj-action__icon" aria-hidden="true">
              <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.6" stroke="currentColor">
                {!! $icons[$action['icon']] !!}
              </svg>
            </span>
            <span class="fagj-action__copy">
              <strong>{{ $action['label'] }}</strong>
              <span>{{ $action['hint'] }}</span>
            </span>
          </a>
        @endforeach
      </div>
    </div>
  </x-filament::section>
</x-filament-widgets::widget>
