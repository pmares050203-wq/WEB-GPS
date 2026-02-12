<!doctype html>
<html lang="{{ app()->getLocale() }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', __('site.brand'))</title>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>



<script>
document.addEventListener('DOMContentLoaded', function () {
  const KEY = 'gps_theme';
  const btn = document.getElementById('themeToggle');
  if (!btn) return;

  function setTheme(theme) {
    document.documentElement.setAttribute('data-theme', theme);
    btn.textContent = (theme === 'dark') ? '☀️' : '🌙';
  }

  const saved = localStorage.getItem(KEY);
  const systemDark = window.matchMedia && window.matchMedia('(prefers-color-scheme: dark)').matches;
  setTheme(saved || (systemDark ? 'dark' : 'light'));

  btn.addEventListener('click', function () {
    const current = document.documentElement.getAttribute('data-theme') || 'light';
    const next = (current === 'dark') ? 'light' : 'dark';
    localStorage.setItem(KEY, next);
    setTheme(next);
  });
});
</script>





<body>

<header>
  <div class="container headerbar" style="padding:10px 0 0;">
    <div class="actions" style="justify-content:flex-end; width:100%; gap:10px;">
      <a class="btn btn-ghost"
         href="{{ route('lang.switch', ['locale' => app()->getLocale() === 'es' ? 'en' : 'es']) }}">
        {{ app()->getLocale() === 'es' ? 'EN' : 'ES' }}
      </a>

      <button class="btn btn-ghost" type="button" id="themeToggle" aria-label="Toggle theme">
        🌙
      </button>
    </div>
  </div>

    <div class="container headerbar">
        <a href="{{ route('home') }}" class="brand">
            <span class="badge-dot"></span>
            <span>{{ __('site.brand') }}</span>
        </a>

        <nav class="nav">
            <a class="{{ request()->routeIs('home') ? 'active' : '' }}" href="{{ route('home') }}">
                {{ __('site.nav.home') }}
            </a>

            <div class="dropdown">
                <div class="dropbtn">{{ __('site.nav.info') }}</div>
                <div class="dropdown-content">
                    <a href="{{ route('about') }}">{{ __('site.nav.presentation') }}</a>
                    <a href="{{ route('members') }}">{{ __('site.nav.members') }}</a>
                    <a href="{{ route('info_awards') }}">{{ __('site.nav.awards') }}</a>
                </div>
            </div>

            <div class="dropdown">
                <div class="dropbtn">{{ __('site.nav.activity') }}</div>
                <div class="dropdown-content">
                    <a href="{{ route('projects') }}">{{ __('site.nav.projects') }}</a>
                    <a href="{{ route('software_id') }}">{{ __('site.nav.software_id') }}</a>
                    <a href="{{ route('benchmarks') }}">{{ __('site.nav.benchmarks') }}</a>
                </div>
            </div>

            <div class="dropdown">
                <div class="dropbtn">{{ __('site.nav.transfer_technology') }}</div>
                <div class="dropdown-content">
                    <a href="{{ route('transfer_areas') }}">{{ __('site.nav.transfer_areas') }}</a>
                    <a href="{{ route('transfer_projects') }}">{{ __('site.nav.transfer_projects') }}</a>
                    <a href="{{ route('transfer_software') }}">{{ __('site.nav.transfer_software') }}</a>
                    <a href="{{ route('transfer_intro') }}">{{ __('site.nav.transfer_intro') }}</a>
                </div>
            </div>

            <a href="{{ route('software_desarrollado') }}">
                {{ __('site.nav.software') }}
            </a>

            <a class="{{ request()->routeIs('contact') ? 'active' : '' }}" href="{{ route('contact') }}">
                {{ __('site.nav.contact') }}
            </a>
        </nav>

  <a href="{{ route('contact') }}" class="btn btn-primary">Contactar</a>

        <div class="actions">
            <form class="search" action="/buscar" method="get">
                <input type="text" name="q" placeholder="{{ __('site.ui.search') }}">
                <button type="submit" aria-label="{{ __('site.ui.search') }}">🔍</button>
            </form>
            <a href="{{ route('contact') }}" class="btn btn-primary">{{ __('site.ui.contact_btn') }}</a>
        </div>
    </div>
</header>

<main class="container" style="padding-top: 26px;">
    @yield('content')
</main>

<footer>
    <div class="container foot">
        <p>© {{ date('Y') }} {{ __('site.brand') }}</p>
        <p>{{ __('site.ui.footer_line') }}</p>
    </div>
</footer>

</body>
</html>
