@if($exam && is_array($exam->lifecycle) && count($exam->lifecycle))
<section class="card">
  <h2>🧭 {{ $exam->title }} Lifecycle</h2>
  <p>Track every milestone of this recruitment cycle from one hub.</p>
  <div class="timeline">
    @foreach($exam->lifecycle as $i => $step)
      @php
        $state = $step['state'] ?? 'upcoming';
        $class = $state === 'done' ? 'done' : ($state === 'current' ? 'current' : '');
      @endphp
      <div class="step {{ $class }}">{{ $i + 1 }}. {{ $step['label'] ?? 'Stage' }}
        <small>{{ $step['date'] ?? 'Upcoming' }}</small>
      </div>
    @endforeach
  </div>
</section>
@endif
