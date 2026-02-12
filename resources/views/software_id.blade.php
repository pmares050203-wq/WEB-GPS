@extends('layouts.app')
@section('title', __('software_id.meta.title'))

@section('content')

<h1 class="section-title" style="margin-top:0;">{{ __('software_id.h1') }}</h1>
<p class="section-sub">
  {{ __('software_id.lead') }}
</p>

<div class="card" style="margin-top:14px;">
  <div class="kicker">{{ __('software_id.search.kicker') }}</div>
  <div class="title">{{ __('software_id.search.title') }}</div>
  <p class="small">{{ __('software_id.search.desc') }}</p>

  <div style="display:flex; gap:10px; flex-wrap:wrap; margin-top:12px;">
    <div class="search" style="flex:1; min-width:260px;">
      <input id="softSearch" type="text" placeholder="{{ __('software_id.search.placeholder') }}">
      <button type="button" aria-label="{{ __('software_id.search.aria') }}">🔎</button>
    </div>
    <button class="btn btn-ghost" type="button" id="softClear">{{ __('software_id.search.clear') }}</button>
  </div>
</div>

@php
  $software = (array) trans('software_id.items');
@endphp

<div class="card" style="margin-top:16px;">
  <div class="kicker">{{ __('software_id.list.kicker') }}</div>
  <div class="title">{{ __('software_id.list.title') }}</div>
  <p class="small">{{ __('software_id.list.desc') }}</p>

  <div class="grid grid-2" style="margin-top:12px;" id="softList">
    @foreach($software as $s)
      <div class="card soft softCard">
        <div class="kicker">{{ $s['tag'] ?? '' }}</div>
        <div class="title">{{ $s['name'] ?? '' }}</div>

        @if(!empty($s['desc']))
          <p class="small" style="margin-top:8px;">{{ $s['desc'] }}</p>
        @endif

        <div class="sep"></div>

        <p class="small">
          <span style="color:var(--muted)">{{ __('software_id.item.status') }}:</span>
          {{ $s['status'] ?? '' }}
        </p>

        @if(!empty($s['link']))
          <div style="margin-top:12px;">
            <a class="btn btn-ghost" href="{{ $s['link'] }}" target="_blank" rel="noopener">
              {{ __('software_id.item.view') }}
            </a>
          </div>
        @endif
      </div>
    @endforeach
  </div>
</div>

<div class="card" style="margin-top:16px;">
  <div class="kicker">{{ __('software_id.next.kicker') }}</div>
  <div class="title">{{ __('software_id.next.title') }}</div>
  <p class="small">{{ __('software_id.next.desc') }}</p>
</div>

<script>
(function(){
  const input = document.getElementById('softSearch');
  const clear = document.getElementById('softClear');

  function normalize(s){
    return (s || '').toLowerCase().normalize('NFD').replace(/[\u0300-\u036f]/g,'');
  }

  function filter(){
    const q = normalize(input.value);
    document.querySelectorAll('.softCard').forEach(card => {
      const text = normalize(card.innerText);
      card.style.display = text.includes(q) ? '' : 'none';
    });
  }

  input?.addEventListener('input', filter);
  clear?.addEventListener('click', () => { input.value=''; filter(); input.focus(); });
})();
</script>

@endsection
