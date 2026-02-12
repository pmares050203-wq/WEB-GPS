@extends('layouts.app')
@section('title', __('benchmarks.page_title'))

@section('content')

<h1 class="section-title" style="margin-top:0;">{{ __('benchmarks.h1') }}</h1>
<p class="section-sub">{{ __('benchmarks.sub') }}</p>

<div class="card" style="margin-top:14px;">
    <div class="kicker">{{ __('benchmarks.search.kicker') }}</div>
    <div class="title">{{ __('benchmarks.search.title') }}</div>
    <p class="small">{{ __('benchmarks.search.help') }}</p>

    <div style="display:flex; gap:10px; flex-wrap:wrap; margin-top:12px;">
        <div class="search" style="flex:1; min-width:260px;">
            <input id="benchSearch" type="text" placeholder="{{ __('benchmarks.search.placeholder') }}">
            <button type="button" aria-label="{{ __('benchmarks.search.aria') }}">🔎</button>
        </div>
        <button class="btn btn-ghost" type="button" id="benchClear">{{ __('benchmarks.search.clear') }}</button>
    </div>
</div>

@php
$benchmarks = __('benchmarks.items');
@endphp

<div class="card" style="margin-top:16px;">
    <div class="kicker">{{ __('benchmarks.list.kicker') }}</div>
    <div class="title">{{ __('benchmarks.list.title') }}</div>
    <p class="small">{{ __('benchmarks.list.help') }}</p>

    <div class="grid" style="margin-top:12px;" id="benchList">
        @foreach($benchmarks as $b)
            <div class="card soft benchCard">
                <div class="kicker">{{ $b['tag'] }}</div>
                <div class="title">{{ $b['title'] }}</div>
                <p class="small" style="margin-top:10px;">{{ $b['desc'] }}</p>

                <div class="sep"></div>

                <ul class="list">
                    @foreach($b['bullets'] as $it)
                        <li>{{ $it }}</li>
                    @endforeach
                </ul>
            </div>
        @endforeach
    </div>
</div>

<script>
(function(){
  const input = document.getElementById('benchSearch');
  const clear = document.getElementById('benchClear');

  function normalize(s){
    return (s || '').toLowerCase().normalize('NFD').replace(/[\u0300-\u036f]/g,'');
  }

  function filter(){
    const q = normalize(input.value);
    document.querySelectorAll('.benchCard').forEach(card => {
      const text = normalize(card.innerText);
      card.style.display = text.includes(q) ? '' : 'none';
    });
  }

  input?.addEventListener('input', filter);
  clear?.addEventListener('click', () => { input.value=''; filter(); input.focus(); });
})();
</script>

@endsection
