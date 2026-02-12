@extends('layouts.app')
@section('title', __('software.page_title'))

@section('content')

<h1 class="section-title" style="margin-top:0;">{{ __('software.h1') }}</h1>
<p class="section-sub">{{ __('software.sub') }}</p>

<div class="card" style="margin-top:14px;">
    <div class="kicker">{{ __('software.search.kicker') }}</div>
    <div class="title">{{ __('software.search.title') }}</div>
    <p class="small">{{ __('software.search.help') }}</p>

    <div style="display:flex; gap:10px; flex-wrap:wrap; margin-top:12px;">
        <div class="search" style="flex:1; min-width:260px;">
            <input id="swSearch" type="text" placeholder="{{ __('software.search.placeholder') }}">
            <button type="button" aria-label="{{ __('software.search.aria') }}">🔎</button>
        </div>

        <button class="btn btn-ghost" type="button" id="swClear">{{ __('software.search.clear') }}</button>

        <a class="btn btn-ghost" target="_blank" rel="noopener"
           href="https://web.archive.org/web/20241208221453/https://gps.blogs.upv.es/software-transferencia/">
            {{ __('software.search.original') }}
        </a>
    </div>
</div>

{{-- PERSONAL --}}
<div class="card" style="margin-top:16px;">
    <div class="kicker">{{ __('software.sections.staff.kicker') }}</div>
    <div class="title">{{ __('software.sections.staff.title') }}</div>

    <div class="sep"></div>

    <div class="card soft swCard">
        <p class="small">{{ __('software.sections.staff.desc') }}</p>
        <ul class="list">
            @foreach(trans('software.sections.staff.bullets') as $it)
                <li>{{ $it }}</li>
            @endforeach
        </ul>
    </div>
</div>

{{-- FERROVIARIO --}}
<div class="card" style="margin-top:16px;">
    <div class="kicker">{{ __('software.sections.rail.kicker') }}</div>
    <div class="title">{{ __('software.sections.rail.title') }}</div>
    <p class="small">{{ __('software.sections.rail.sub') }}</p>

    <div class="grid grid-2" style="margin-top:12px;">
        {{-- MOM --}}
        <div class="card soft swCard">
            <div class="kicker">{{ __('software.labels.system') }}</div>
            <div class="title">MOM</div>
            <ul class="list" style="margin-top:10px;">
                @foreach(trans('software.sections.rail.mom') as $it)
                    <li>{{ $it }}</li>
                @endforeach
            </ul>
        </div>

        {{-- PlaniRailML --}}
        <div class="card soft swCard">
            <div class="kicker">{{ __('software.labels.system') }}</div>
            <div class="title">PlaniRailML</div>
            <ul class="list" style="margin-top:10px;">
                @foreach(trans('software.sections.rail.planirailml') as $it)
                    <li>{{ $it }}</li>
                @endforeach
            </ul>
            <div style="margin-top:12px;">
                <a class="btn btn-ghost" href="https://gps.blogs.upv.es/planirail/" target="_blank" rel="noopener">
                    {{trans('software.sections.rail.planirailml_btn') }}
                </a>
            </div>
        </div>

        {{-- ERTMS-CAP --}}
        <div class="card soft swCard">
            <div class="kicker">{{ __('software.labels.system') }}</div>
            <div class="title">ERTMS-CAP</div>
            <ul class="list" style="margin-top:10px;">
                @foreach(trans('software.sections.rail.ertms') as $it)
                    <li>{{ $it }}</li>
                @endforeach
            </ul>
        </div>
    </div>
</div>

{{-- MATERIAL --}}
<div class="card" style="margin-top:16px;">
    <div class="kicker">{{ __('software.sections.material.kicker') }}</div>
    <div class="title">{{ __('software.sections.material.title') }}</div>

    <div class="sep"></div>

    {{-- Vidrio --}}
    <div class="card soft swCard">
        <div class="kicker">{{ __('software.sections.material.glass.kicker') }}</div>
        <div class="title">{{ __('software.sections.material.glass.title') }}</div>

        <p class="small" style="margin-top:10px;">
            {{ __('software.sections.material.glass.desc') }}
        </p>

        <ul class="list" style="margin-top:10px;">
            @foreach(trans('software.sections.material.glass.bullets') as $it)
                <li>{{ $it }}</li>
            @endforeach
        </ul>

        <div style="margin-top:12px; display:flex; gap:10px; flex-wrap:wrap;">
            <a class="btn btn-ghost"
               href="https://web.archive.org/web/20241208221453/http://giaps.blogs.upv.es/files/2016/07/CorteVidrio.pdf"
               target="_blank" rel="noopener">
                {{ __('software.sections.material.glass.pdf_btn') }}
            </a>
        </div>

        {{-- Cartón (dentro del bloque material) --}}
        <div class="card soft swCard" style="margin-top:12px;">
            <div class="kicker">{{ __('software.sections.material.cardboard.kicker') }}</div>
            <div class="title">{{ __('software.sections.material.cardboard.title') }}</div>

            <p class="small" style="margin-top:10px;">
                {{ __('software.sections.material.cardboard.desc') }}
            </p>

            <ul class="list" style="margin-top:10px;">
                @foreach(trans('software.sections.material.cardboard.bullets') as $it)
                    <li>{{ $it }}</li>
                @endforeach
            </ul>
        </div>
    </div>
</div>

{{-- RRHH --}}
<div class="card" style="margin-top:16px;">
    <div class="kicker">{{ __('software.sections.hr.kicker') }}</div>
    <div class="title">{{ __('software.sections.hr.title') }}</div>

    <div class="sep"></div>

    <div class="card soft swCard">
        <p class="small">{{ __('software.sections.hr.desc') }}</p>
    </div>
</div>

{{-- PUERTOS --}}
<div class="card" style="margin-top:16px;">
    <div class="kicker">{{ __('software.sections.ports.kicker') }}</div>
    <div class="title">PlanPORT</div>

    <div class="sep"></div>

    <div class="card soft swCard">
        <p class="small">{{ __('software.sections.ports.desc1') }}</p>
        <p class="small" style="margin-top:10px;">
            <a class="btn btn-ghost"
               href="https://web.archive.org/web/20241208221453/https://gps.webs.upv.es/varios/patiocontenedores.mpg"
               target="_blank" rel="noopener">
                {{ __('software.sections.ports.video_btn') }}
            </a>
        </p>
    </div>
</div>

<script>
(function(){
  const input = document.getElementById('swSearch');
  const clear = document.getElementById('swClear');

  function normalize(s){
    return (s || '').toLowerCase().normalize('NFD').replace(/[\u0300-\u036f]/g,'');
  }

  function filter(){
    const q = normalize(input.value);
    document.querySelectorAll('.swCard').forEach(card => {
      const text = normalize(card.innerText);
      card.style.display = text.includes(q) ? '' : 'none';
    });
  }

  input?.addEventListener('input', filter);
  clear?.addEventListener('click', () => { input.value=''; filter(); input.focus(); });
})();
</script>

@endsection
