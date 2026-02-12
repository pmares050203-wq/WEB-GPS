@extends('layouts.app')
@section('title', __('projects.page_title'))

@section('content')

<h1 class="section-title" style="margin-top:0;">{{ __('projects.h1') }}</h1>

<p class="section-sub">
    {!! __('projects.sub', [
        'tt_url' => 'https://gps.blogs.upv.es/transferencia-tecnologica/'
    ]) !!}
</p>

<div class="card" style="margin-top:14px;">
    <div class="kicker">{{ __('projects.search.kicker') }}</div>
    <div class="title">{{ __('projects.search.title') }}</div>
    <p class="small">{{ __('projects.search.help') }}</p>

    <div style="display:flex; gap:10px; flex-wrap:wrap; margin-top:12px;">
        <div class="search" style="flex:1; min-width:260px;">
            <input id="projSearch" type="text" placeholder="{{ __('projects.search.placeholder') }}">
            <button type="button" aria-label="{{ __('projects.search.aria') }}">🔎</button>
        </div>
        <button class="btn btn-ghost" type="button" id="clearSearch">{{ __('projects.search.clear') }}</button>
    </div>
</div>

@php
$national = __('projects.national.items');
$international = __('projects.international.items');
@endphp

<div class="card" style="margin-top:16px;">
    <div class="kicker">{{ __('projects.list_kicker') }}</div>
    <div class="title">{{ __('projects.national.title') }}</div>
    <p class="small">{{ __('projects.national.help') }}</p>

    <div class="grid grid-2" style="margin-top:12px;" id="nationalList">
        @foreach($national as $p)
            <div class="card soft projCard">
                <div class="kicker">{{ !empty($p['type']) ? $p['type'] : __('projects.default_type') }}</div>
                <div class="title">{{ $p['title'] }}</div>

                @if(!empty($p['ref']))
                    <p class="small"><span style="color:var(--muted)">{{ __('projects.labels.ref') }}</span> {{ $p['ref'] }}</p>
                @endif

                <p class="small">
                    {{ $p['ip'] }}
                    @if(!empty($p['years']))
                        <span style="color:var(--muted)"> {{ $p['years'] }}</span>
                    @endif
                </p>

                @if(!empty($p['link']))
                    <div style="margin-top:12px;">
                        <a class="btn btn-ghost" href="{{ $p['link'] }}" target="_blank" rel="noopener">
                            {{ __('projects.labels.more') }}
                        </a>
                    </div>
                @endif
            </div>
        @endforeach
    </div>
</div>

<div class="card" style="margin-top:16px;">
    <div class="kicker">{{ __('projects.list_kicker') }}</div>
    <div class="title">{{ __('projects.international.title') }}</div>
    <p class="small">{{ __('projects.international.help') }}</p>

    <div class="grid grid-2" style="margin-top:12px;" id="internationalList">
        @foreach($international as $p)
            <div class="card soft projCard">
                <div class="kicker">{{ !empty($p['type']) ? $p['type'] : __('projects.international.default_type') }}</div>
                <div class="title">{{ $p['title'] }}</div>

                @if(!empty($p['ref']))
                    <p class="small"><span style="color:var(--muted)">{{ __('projects.labels.ref') }}</span> {{ $p['ref'] }}</p>
                @endif

                <p class="small">
                    {{ $p['ip'] }}
                    @if(!empty($p['years']))
                        <span style="color:var(--muted)"> {{ $p['years'] }}</span>
                    @endif
                </p>

                @if(!empty($p['link']))
                    <div style="margin-top:12px;">
                        <a class="btn btn-ghost" href="{{ $p['link'] }}" target="_blank" rel="noopener">
                            {{ __('projects.labels.more') }}
                        </a>
                    </div>
                @endif
            </div>
        @endforeach
    </div>
</div>

<script>
(function(){
  const input = document.getElementById('projSearch');
  const clear = document.getElementById('clearSearch');

  function normalize(s){
    return (s || '').toLowerCase().normalize('NFD').replace(/[\u0300-\u036f]/g,'');
  }

  function filter(){
    const q = normalize(input.value);
    document.querySelectorAll('.projCard').forEach(card => {
      const text = normalize(card.innerText);
      card.style.display = text.includes(q) ? '' : 'none';
    });
  }

  input?.addEventListener('input', filter);
  clear?.addEventListener('click', () => { input.value=''; filter(); input.focus(); });
})();
</script>

@endsection
