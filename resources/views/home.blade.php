@extends('layouts.app')
@section('title', __('home.page_title'))

@section('content')

<section class="hero">
    <div class="pills">
        <span class="pill">{{ __('home.pills.0') }}</span>
        <span class="pill">{{ __('home.pills.1') }}</span>
        <span class="pill">{{ __('home.pills.2') }}</span>
        <span class="pill">{{ __('home.pills.3') }}</span>
    </div>

    <h1 class="h1" style="margin-top:14px;">{{ __('home.h1') }}</h1>
    <p class="sub">{{ __('home.sub') }}</p>

    <div style="display:flex; gap:10px; flex-wrap:wrap; margin-top:18px;">
        <a href="{{ route('projects') }}" class="btn btn-primary">{{ __('home.cta.projects') }}</a>
        <a href="{{ route('members') }}" class="btn btn-ghost">{{ __('home.cta.team') }}</a>
    </div>
</section>

@php
$slides = __('home.slider.slides');
@endphp

<section style="margin-top:18px;">
    <div class="card">
        <div class="kicker">{{ __('home.slider.kicker') }}</div>

        <div class="slider" id="gpsSlider">
            <div class="slides">
                @foreach($slides as $s)
                    <div class="slide" style="background-image:url('{{ $s['img'] }}')">
                        <div class="overlay"></div>

                        <div class="slideContent">
                            <div class="kicker" style="color:rgba(255,255,255,.85);">{{ __('home.slider.badge') }}</div>
                            <div class="slideTitle">{{ $s['title'] }}</div>
                            <div class="slideText">{{ $s['text'] }}</div>

                            <div style="margin-top:14px;">
                                <a class="btn btn-primary" href="{{ $s['url'] }}">{{ $s['btn'] }}</a>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

            <button class="navBtn prev" type="button" aria-label="{{ __('home.slider.prev') }}">‹</button>
            <button class="navBtn next" type="button" aria-label="{{ __('home.slider.next') }}">›</button>

            <div class="dots">
                @foreach($slides as $i => $s)
                    <button class="dot" type="button" aria-label="{{ __('home.slider.goto', ['n' => $i+1]) }}"></button>
                @endforeach
            </div>
        </div>
    </div>
</section>

<section style="margin-top:18px;">
    <div class="card">
        <div class="kicker">{{ __('home.news.kicker') }}</div>
        <div class="title">{{ __('home.news.title') }}</div>

        <div class="grid grid-3" style="margin-top:12px;">
            @foreach($novedades as $n)
                <div class="card soft">
                    <div class="kicker">
                        {{ $n['type'] }} · {{ \Carbon\Carbon::parse($n['date'])->format('d/m/Y') }}
                    </div>
                    <div class="title">{{ $n['title'] }}</div>
                    <p class="small">{{ $n['desc'] }}</p>
                    <div style="margin-top:12px;">
                        <a class="btn btn-ghost" href="{{ $n['url'] }}">{{ __('home.news.read_more') }}</a>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>

<script>
(function(){
  const slider = document.getElementById('gpsSlider');
  if(!slider) return;

  const track = slider.querySelector('.slides');
  const slides = Array.from(slider.querySelectorAll('.slide'));
  const dots = Array.from(slider.querySelectorAll('.dot'));
  const prev = slider.querySelector('.prev');
  const next = slider.querySelector('.next');

  let idx = 0;

  function go(i){
    idx = (i + slides.length) % slides.length;
    track.style.transform = `translateX(-${idx * 100}%)`;
    dots.forEach((d, di) => d.classList.toggle('active', di === idx));
  }

  dots.forEach((d, i) => d.addEventListener('click', () => go(i)));
  prev.addEventListener('click', () => go(idx - 1));
  next.addEventListener('click', () => go(idx + 1));

  go(0);

  let t = setInterval(() => go(idx + 1), 6000);
  slider.addEventListener('mouseenter', () => clearInterval(t));
  slider.addEventListener('mouseleave', () => t = setInterval(() => go(idx + 1), 6000));
})();
</script>

@endsection
