@extends('layouts.app')
@section('title', __('transfer_projects.meta.title'))

@section('content')

<h1 class="section-title" style="margin-top:0;">{{ __('transfer_projects.h1') }}</h1>
<p class="section-sub">
    {!! __('transfer_projects.lead', ['rd_url' => route('projects')]) !!}
</p>

<div class="card" style="margin-top:14px;">
    <div class="kicker">{{ __('transfer_projects.search.kicker') }}</div>
    <div class="title">{{ __('transfer_projects.search.title') }}</div>
    <p class="small">{{ __('transfer_projects.search.desc') }}</p>

    <div style="display:flex; gap:10px; flex-wrap:wrap; margin-top:12px;">
        <div class="search" style="flex:1; min-width:260px;">
            <input id="ttSearch" type="text" placeholder="{{ __('transfer_projects.search.placeholder') }}">
            <button type="button" aria-label="{{ __('transfer_projects.search.aria') }}">🔎</button>
        </div>
        <button class="btn btn-ghost" type="button" id="ttClear">{{ __('transfer_projects.search.clear') }}</button>

        <a class="btn btn-ghost" target="_blank" rel="noopener"
           href="{{ __('transfer_projects.search.archive_url') }}">
            {{ __('transfer_projects.search.archive_btn') }}
        </a>
    </div>
</div>

@php
$items = __('transfer_projects.items');
@endphp

<div class="card" style="margin-top:16px;">
    <div class="kicker">{{ __('transfer_projects.list.kicker') }}</div>
    <div class="title">{{ __('transfer_projects.list.title') }}</div>
    <p class="small">{{ __('transfer_projects.list.desc') }}</p>

    <div class="grid grid-2" style="margin-top:12px;" id="ttList">
        @foreach($items as $p)
            <div class="card soft ttCard">
                <div class="kicker">{{ $p['kind'] }}</div>
                <div class="title">{{ $p['title'] }}</div>

                <p class="small" style="margin-top:10px;">
                    <span style="color:var(--muted)">{{ __('transfer_projects.item.client') }}</span> {{ $p['client'] }}
                </p>
                <p class="small">
                    <span style="color:var(--muted)">{{ __('transfer_projects.item.ip') }}</span> {{ $p['ip'] }}
                    <span style="color:var(--muted)"> · </span>
                    {{ $p['years'] }}
                </p>

                @if(!empty($p['note']))
                    <div class="sep"></div>
                    <p class="small">{{ $p['note'] }}</p>
                @endif
            </div>
        @endforeach
    </div>
</div>

<script>
(function(){
  const input = document.getElementById('ttSearch');
  const clear = document.getElementById('ttClear');

  function normalize(s){
    return (s || '').toLowerCase().normalize('NFD').replace(/[\u0300-\u036f]/g,'');
  }

  function filter(){
    const q = normalize(input.value);
    document.querySelectorAll('.ttCard').forEach(card => {
      const text = normalize(card.innerText);
      card.style.display = text.includes(q) ? '' : 'none';
    });
  }

  input?.addEventListener('input', filter);
  clear?.addEventListener('click', () => { input.value=''; filter(); input.focus(); });
})();
</script>

@endsection
