<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
@php $settings = $siteSettings ?? \App\Models\Setting::siteDefaults(); @endphp
<meta name="description" content="@yield('meta_description', $settings['meta_description'])">
<title>@yield('title', $settings['name']) – {{ $settings['name'] }}</title>
<link rel="icon" type="image/png" href="{{ asset('images/favicon.png') }}">
<link rel="apple-touch-icon" href="{{ asset('images/favicon.png') }}">
<link rel="stylesheet" href="{{ asset('css/site.css') }}">
@stack('head')
</head>
<body>
@include('partials.topbar')
@include('partials.header')
@hasSection('pre_main')
  @yield('pre_main')
@else
  @include('partials.category-bar')
  <div class="container banner-wrap">
    @include('partials.banner', ['banners' => $headerBanners ?? collect(), 'size' => 'banner-header'])
  </div>
@endif
<main class="@yield('main_class', 'container')">
  @yield('content')
</main>
<div class="container banner-wrap banner-wrap-footer">
  @include('partials.banner', ['banners' => $footerBanners ?? collect(), 'size' => 'banner-footer'])
</div>
@include('partials.footer')
@include('partials.alert-modal')
@include('partials.chat-float')
<div class="toast" id="toast" role="status" aria-live="polite"></div>
<script>
function showToast(msg){
  const t=document.getElementById('toast');
  if(!t) return;
  t.textContent=msg;
  t.classList.add('is-visible');
  t.style.display='block';
  clearTimeout(window.__toastTimer);
  window.__toastTimer=setTimeout(()=>{t.classList.remove('is-visible');t.style.display='none'},3200);
}

const menuBtn=document.getElementById('menuBtn');
const nav=document.getElementById('primaryNav');
if(menuBtn&&nav){
  menuBtn.addEventListener('click',()=>{
    const open=nav.classList.toggle('open');
    menuBtn.setAttribute('aria-expanded',open?'true':'false');
  });
}

(function(){
  const modal=document.getElementById('alertModal');
  if(!modal) return;
  const topicField=document.getElementById('alertTopicField');
  const form=document.getElementById('alertSubscribeForm');

  function syncTopic(){
    if(!topicField||!form) return;
    const checked=[...form.querySelectorAll('input[name="topics[]"]:checked')].map(el=>el.value);
    topicField.value=checked.length?checked.join(','):(topicField.dataset.fallback||'global');
  }

  function openAlertModal(){
    modal.hidden=false;
    modal.setAttribute('aria-hidden','false');
    document.body.classList.add('alert-modal-open');
    const email=document.getElementById('alertEmail');
    if(email) setTimeout(()=>email.focus(),60);
  }

  function closeAlertModal(){
    modal.hidden=true;
    modal.setAttribute('aria-hidden','true');
    document.body.classList.remove('alert-modal-open');
  }

  window.openAlertModal=openAlertModal;
  window.closeAlertModal=closeAlertModal;

  document.getElementById('openAlertModal')?.addEventListener('click',openAlertModal);
  document.querySelectorAll('[data-open-alert-modal]').forEach(btn=>btn.addEventListener('click',openAlertModal));
  modal.querySelectorAll('[data-alert-close]').forEach(el=>el.addEventListener('click',closeAlertModal));
  document.addEventListener('keydown',e=>{ if(e.key==='Escape' && !modal.hidden) closeAlertModal(); });
  form?.addEventListener('change',syncTopic);
  form?.addEventListener('submit',syncTopic);

  const params=new URLSearchParams(window.location.search);
  if(params.get('alerts')==='1' || window.location.hash==='#alerts'){
    openAlertModal();
  }
})();

@if(session('subscribe_ok'))
showToast(@json(session('subscribe_ok')));
@endif
</script>
@stack('scripts')
</body>
</html>
