@extends('layouts.public')

@section('title', $exam->seo_title ?: $exam->title)
@section('meta_description', $exam->seo_description ?: 'Exam hub for '.$exam->title)

@section('content')
<section class="article-header">
  <div class="status-bar">
    <span class="pill pill-open">{{ ucfirst($exam->status) }}</span>
    <span class="pill pill-verified">Stage: {{ str_replace('_', ' ', $exam->current_stage) }}</span>
  </div>
  <h1>{{ $exam->title }}</h1>
  <p class="article-lead">All linked notifications, admit cards, answer keys, results and syllabus for this recruitment cycle.</p>
</section>

<div class="detail-layout">
  <div>
    @include('partials.lifecycle', ['exam' => $exam])
    <section class="listing-panel">
      @foreach($exam->posts as $post)
        <article class="job-row">
          <div>
            <a class="job-title" href="{{ $post->publicPath() }}">{{ $post->title }}</a>
            <div class="job-meta">
              <span>{{ $post->typeLabel() }}</span>
              @if($post->published_at)<span>{{ $post->published_at->format('d M Y') }}</span>@endif
            </div>
          </div>
        </article>
      @endforeach
    </section>
  </div>
  @include('partials.sidebar', ['departments' => $departments])
</div>
@endsection
