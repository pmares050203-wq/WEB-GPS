@extends('layouts.app')
@section('title', __('awards.page_title'))

@section('content')

<div class="card" style="margin-top:0;">
    <div class="kicker">{{ __('awards.header.kicker') }}</div>
    <h1 class="h1" style="font-size:34px; margin-top:10px;">{{ __('awards.header.h1') }}</h1>
    <p class="sub" style="margin-top:10px;">{{ __('awards.header.sub') }}</p>

    <div style="margin-top:14px; display:flex; gap:10px; flex-wrap:wrap;">
        @if(Route::has('presentation')) <a class="btn btn-ghost" href="{{ route('presentation') }}">{{ __('awards.header.btn_presentation') }}</a> @endif
        @if(Route::has('members')) <a class="btn btn-ghost" href="{{ route('members') }}">{{ __('awards.header.btn_members') }}</a> @endif
        @if(Route::has('transfer_intro')) <a class="btn btn-ghost" href="{{ route('transfer_intro') }}">{{ __('awards.header.btn_transfer') }}</a> @endif

        <a class="btn btn-ghost" target="_blank" rel="noopener"
           href="https://web.archive.org/web/20241102044557/https://gps.blogs.upv.es/reconocimientos/">
            {{ __('awards.header.btn_original') }}
        </a>
    </div>
</div>

<div class="card" style="margin-top:16px;">
    <div class="kicker">{{ __('awards.search.kicker') }}</div>
    <div class="title">{{ __('awards.search.title') }}</div>
    <p class="small">{{ __('awards.search.help') }}</p>

    <div style="display:flex; gap:10px; flex-wrap:wrap; margin-top:12px;">
        <div class="search" style="flex:1; min-width:260px;">
            <input id="awSearch" type="text" placeholder="{{ __('awards.search.placeholder') }}">
            <button type="button" aria-label="{{ __('awards.search.aria') }}">🔎</button>
        </div>
        <button class="btn btn-ghost" type="button" id="awClear">{{ __('awards.search.clear') }}</button>
    </div>
</div>

@php
// ======== DATOS desde lang (bilingüe) ========
$awards = __('awards.items');

// ======== AGRUPACIÓN + ORDEN ========
$grouped = [];
foreach ($awards as $a) {
  $y = $a['year'] ?? '—';
  $grouped[$y][] = $a;
}

$years = array_keys($grouped);
usort($years, function($a,$b){
  if ($a === '—') return 1;
  if ($b === '—') return -1;
  return strcmp($b, $a); // desc
});
@endphp

<div class="grid grid-2" style="margin-top:16px; align-items:start;">
    <div class="card">
        <div class="kicker">{{ __('awards.index.kicker') }}</div>
        <div class="title">{{ __('awards.index.title') }}</div>
        <p class="small">{{ __('awards.index.help') }}</p>

        <div class="sep"></div>

        <div class="grid" style="gap:10px;">
            @foreach($years as $y)
                <a class="btn btn-ghost" style="justify-content:flex-start;"
                   href="#year-{{ $y }}">
                    {{ $y }}
                    <span style="margin-left:auto; opacity:.75;">{{ count($grouped[$y]) }}</span>
                </a>
            @endforeach
        </div>
    </div>

    <div class="card soft">
        <div class="kicker">{{ __('awards.summary.kicker') }}</div>
        <div class="title">{{ __('awards.summary.title') }}</div>
        <p class="small">{{ __('awards.summary.text') }}</p>
    </div>
</div>

@foreach($years as $y)
  <div class="card" style="margin-top:16px;" id="year-{{ $y }}">
      <div class="kicker">{{ __('awards.year.kicker') }}</div>
      <div class="title">{{ $y }}</div>

      <div class="grid grid-2" style="margin-top:12px;">
        @foreach($grouped[$y] as $a)
          <div class="card soft awCard">
              <div class="kicker">{{ $a['tag'] }} · {{ $a['year'] }}</div>
              <div class="title">{{ $a['title'] }}</div>

              <p class="small" style="margin-top:10px;">
                  <span style="color:var(--muted)">{{ __('awards.entity') }}</span> {{ $a['org'] }}
              </p>

              <p class="small" style="margin-top:8px;">{{ $a['desc'] }}</p>
          </div>
        @endforeach
      </div>
  </div>
@endforeach

<script>
(function(){
  const input = document.getElementById('awSearch');
  const clear = document.getElementById('awClear');

  function normalize(s){
    return (s || '').toLowerCase().normalize('NFD').replace(/[\u0300-\u036f]/g,'');
  }

  function filter(){
    const q = normalize(input.value);

    document.querySelectorAll('.awCard').forEach(card => {
      const text = normalize(card.innerText);
      card.style.display = text.includes(q) ? '' : 'none';
    });

    document.querySelectorAll('[id^="year-"]').forEach(yearBlock => {
      const cards = yearBlock.querySelectorAll('.awCard');
      let anyVisible = false;
      cards.forEach(c => { if (c.style.display !== 'none') anyVisible = true; });
      yearBlock.style.display = anyVisible ? '' : 'none';
    });
  }

  input?.addEventListener('input', filter);
  clear?.addEventListener('click', () => { input.value=''; filter(); input.focus(); });
})();
</script>

@endsection
