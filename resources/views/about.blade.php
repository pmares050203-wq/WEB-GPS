@extends('layouts.app')
@section('title', __('site.presentation.page_title'))

@section('content')
<section class="hero">
  <span class="badge">{{ __('site.labels.info') }}</span>

  <h1 class="h1" style="margin-top:12px;">{{ __('site.presentation.h1') }}</h1>
  <p class="sub">{{ __('site.presentation.intro') }}</p>
</section>

<section class="longpage" style="margin-top:18px;">
  {{-- Sidebar --}}
  <aside class="card stickyCard">
    <div class="kicker">{{ __('site.labels.index') }}</div>
    <div class="title">{{ __('site.labels.quick') }}</div>
    <p class="small">{{ __('site.labels.click_jump') }}</p>

    <div class="toc" style="margin-top:10px;">
      <a href="#investigacion">{{ __('site.presentation.toc.research') }}</a>
      <a href="#aplicaciones">{{ __('site.presentation.toc.applications') }}</a>
      <a href="#actividad">{{ __('site.presentation.toc.activity') }}</a>
      <a href="#docencia">{{ __('site.presentation.toc.teaching') }}</a>
      <a href="#enlaces">{{ __('site.presentation.toc.links') }}</a>
      <a href="#reconocimientos">{{ __('site.presentation.toc.awards') }}</a>
    </div>
  </aside>

  {{-- Content --}}
  <div class="grid" style="gap:12px;">

    <div class="anchor" id="investigacion"></div>
    <details class="acc" open>
      <summary>{{ __('site.presentation.sections.research.title') }}</summary>
      <div class="accBody">
        <p>{{ __('site.presentation.sections.research.text') }}</p>

        <div class="grid grid-2" style="margin-top:10px;">
          <div class="card soft">
            <div class="kicker">{{ __('site.presentation.sections.research.areas_title') }}</div>
            <ul>
              <li>{{ __('site.presentation.sections.research.areas.0') }}</li>
              <li>{{ __('site.presentation.sections.research.areas.1') }}</li>
              <li>{{ __('site.presentation.sections.research.areas.2') }}</li>
            </ul>
          </div>

          <div class="card soft">
            <div class="kicker">{{ __('site.presentation.sections.research.systems_title') }}</div>
            <ul>
              <li>{{ __('site.presentation.sections.research.systems.0') }}</li>
              <li>{{ __('site.presentation.sections.research.systems.1') }}</li>
              <li>{{ __('site.presentation.sections.research.systems.2') }}</li>
            </ul>
          </div>
        </div>
      </div>
    </details>

    <div class="anchor" id="aplicaciones"></div>
    <details class="acc">
      <summary>{{ __('site.presentation.sections.applications.title') }}</summary>
      <div class="accBody">
        <ul>
          <li>{{ __('site.presentation.sections.applications.items.0') }}</li>
          <li>{{ __('site.presentation.sections.applications.items.1') }}</li>
          <li>{{ __('site.presentation.sections.applications.items.2') }}</li>
          <li>{{ __('site.presentation.sections.applications.items.3') }}</li>
        </ul>
      </div>
    </details>

    <div class="anchor" id="actividad"></div>
    <details class="acc">
      <summary>{{ __('site.presentation.sections.activity.title') }}</summary>
      <div class="accBody">
        <ul>
          <li>{{ __('site.presentation.sections.activity.items.0') }}</li>
          <li>{{ __('site.presentation.sections.activity.items.1') }}</li>
          <li>{{ __('site.presentation.sections.activity.items.2') }}</li>
          <li>{{ __('site.presentation.sections.activity.items.3') }}</li>
          <li>{{ __('site.presentation.sections.activity.items.4') }}</li>
          <li>{{ __('site.presentation.sections.activity.items.5') }}</li>
        </ul>
      </div>
    </details>

    <div class="anchor" id="docencia"></div>
    <details class="acc">
      <summary>{{ __('site.presentation.sections.teaching.title') }}</summary>
      <div class="accBody">
        <p>{{ __('site.presentation.sections.teaching.text') }}</p>
        <ul>
          <li>{{ __('site.presentation.sections.teaching.items.0') }}</li>
          <li>{{ __('site.presentation.sections.teaching.items.1') }}</li>
          <li>{{ __('site.presentation.sections.teaching.items.2') }}</li>
        </ul>
      </div>
    </details>

    <div class="anchor" id="enlaces"></div>
    <details class="acc">
      <summary>{{ __('site.presentation.sections.links.title') }}</summary>
      <div class="accBody">
        <ul>
          <li><a href="https://web.archive.org/web/20241208212046/http://gps.webs.upv.es/?page_id=106" target="_blank" rel="noreferrer">{{ __('site.presentation.sections.links.items.research_projects') }}</a></li>
          <li><a href="https://web.archive.org/web/20241208212046/http://gps.webs.upv.es/?page_id=110" target="_blank" rel="noreferrer">{{ __('site.presentation.sections.links.items.transfer') }}</a></li>
          <li><a href="https://web.archive.org/web/20241208212046/http://www.dsic.upv.es/grupos/gps/publicat.html" target="_blank" rel="noreferrer">{{ __('site.presentation.sections.links.items.pubs') }}</a></li>
          <li><a href="https://web.archive.org/web/20241208212046/http://gps.webs.upv.es/?page_id=114" target="_blank" rel="noreferrer">{{ __('site.presentation.sections.links.items.results') }}</a></li>
          <li><a href="https://web.archive.org/web/20241208212046/http://gps.webs.upv.es/?page_id=121" target="_blank" rel="noreferrer">{{ __('site.presentation.sections.links.items.benchmarks') }}</a></li>
          <li><a href="https://web.archive.org/web/20241208212046/http://gps.webs.upv.es/?page_id=119" target="_blank" rel="noreferrer">{{ __('site.presentation.sections.links.items.awards') }}</a></li>
        </ul>
      </div>
    </details>

    <div class="anchor" id="reconocimientos"></div>
    <details class="acc">
      <summary>{{ __('site.presentation.sections.awards.title') }}</summary>
      <div class="accBody">
        <p>{{ __('site.presentation.sections.awards.text_placeholder') }}</p>
      </div>
    </details>

  </div>
</section>

<script>
(function(){
  const links = document.querySelectorAll('.toc a[href^="#"]');

  function openByAnchorId(id){
    const anchor = document.getElementById(id);
    if(!anchor) return;

    const details = anchor.nextElementSibling;
    if(details && details.tagName === 'DETAILS'){
      details.open = true;
    }
  }

  links.forEach(a => {
    a.addEventListener('click', () => {
      const id = a.getAttribute('href').slice(1);
      openByAnchorId(id);

      setTimeout(() => {
        const el = document.getElementById(id);
        if(el) el.scrollIntoView({ behavior: 'smooth', block: 'start' });
      }, 0);
    });
  });

  if(location.hash){
    const id = location.hash.slice(1);
    setTimeout(() => openByAnchorId(id), 50);
  }
})();
</script>
@endsection
