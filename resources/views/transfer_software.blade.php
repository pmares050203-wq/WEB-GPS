@extends('layouts.app')
@section('title', __('transfer_software.meta.title'))

@section('content')

<h1 class="section-title" style="margin-top:0;">{{ __('transfer_software.h1') }}</h1>
<p class="section-sub">{{ __('transfer_software.lead') }}</p>

<div class="card" style="margin-top:14px;">
    <div class="kicker">{{ __('transfer_software.search.kicker') }}</div>
    <div class="title">{{ __('transfer_software.search.title') }}</div>
    <p class="small">{{ __('transfer_software.search.desc') }}</p>

    <div style="display:flex; gap:10px; flex-wrap:wrap; margin-top:12px;">
        <div class="search" style="flex:1; min-width:260px;">
            <input id="stSearch" type="text" placeholder="{{ __('transfer_software.search.placeholder') }}">
            <button type="button" aria-label="{{ __('transfer_software.search.aria') }}">🔎</button>
        </div>
        <button class="btn btn-ghost" type="button" id="stClear">{{ __('transfer_software.search.clear') }}</button>

        <a class="btn btn-ghost" target="_blank" rel="noopener"
           href="{{ __('transfer_software.search.archive_url') }}">
            {{ __('transfer_software.search.archive_btn') }}
        </a>
    </div>
</div>

@php
// IMPORTANT: aquí usamos trans() para que devuelva el array.
$software = trans('transfer_software.items');
@endphp

<div class="card" style="margin-top:16px;">
    <div class="kicker">{{ __('transfer_software.list.kicker') }}</div>
    <div class="title">{{ __('transfer_software.list.title') }}</div>
    <p class="small">{{ __('transfer_software.list.desc') }}</p>

    <div class="grid grid-2" style="margin-top:12px;" id="stList">
        @foreach($software as $s)
            <div class="card soft stCard">
                <div class="kicker">
                    {{ implode(' · ', $s['tags'] ?? []) }}
                </div>

                <div class="title">{{ $s['name'] }}</div>

                <p class="small" style="margin-top:10px;">{{ $s['desc'] }}</p>

                <div class="sep"></div>

                <p class="small">
                    <span style="color:var(--muted)">{{ __('transfer_software.item.entity') }}</span> {{ $s['client'] ?? '—' }}
                    <span style="color:var(--muted)"> · </span>
                    <span style="color:var(--muted)">{{ __('transfer_software.item.years') }}</span> {{ $s['years'] ?? '—' }}
                </p>

                @if(!empty($s['link']))
                    <div style="margin-top:12px;">
                        <a class="btn btn-ghost" href="{{ $s['link'] }}" target="_blank" rel="noopener">
                            {{ __('transfer_software.item.view') }}
                        </a>
                    </div>
                @endif
            </div>
        @endforeach
    </div>
</div>

<div class="card" style="margin-top:16px;">
    <div class="kicker">{{ __('transfer_software.todo.kicker') }}</div>
    <div class="title">{{ __('transfer_software.todo.title') }}</div>
    <p class="small">{{ __('transfer_software.todo.desc') }}</p>
</div>

<script>
(function(){
  const input = document.getElementById('stSearch');
  const clear = document.getElementById('stClear');

  function normalize(s){
    return (s || '').toLowerCase().normalize('NFD').replace(/[\u0300-\u036f]/g,'');
  }

  function filter(){
    const q = normalize(input.value);
    document.querySelectorAll('.stCard').forEach(card => {
      const text = normalize(card.innerText);
      card.style.display = text.includes(q) ? '' : 'none';
    });
  }

  input?.addEventListener('input', filter);
  clear?.addEventListener('click', () => { input.value=''; filter(); input.focus(); });
})();
</script>

@endsection
