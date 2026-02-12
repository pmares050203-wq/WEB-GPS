@extends('layouts.app')
@section('title', __('transfer_intro.meta.title'))

@section('content')

@php
  $pdfUrl = 'https://web.archive.org/web/20240523032311/https://gps.blogs.upv.es/files/2017/07/AreasTransferencias-GPS-UPV.pdf';
  $archiveUrl = 'https://web.archive.org/web/20241102053359/https://gps.blogs.upv.es/transferencia-tecnologica/';
@endphp

<section class="grid grid-2" style="align-items:start; gap:18px;">

    {{-- Main column --}}
    <div>
        <div class="card">
            <div class="kicker">{{ __('transfer_intro.hero.kicker') }}</div>
            <h1 class="h1" style="font-size:34px; margin-top:10px;">{{ __('transfer_intro.hero.h1') }}</h1>

            <p class="sub" style="margin-top:10px;">
                {{ __('transfer_intro.hero.lead') }}
            </p>

            <div style="margin-top:14px; display:flex; gap:10px; flex-wrap:wrap;">
                <a class="btn btn-primary" href="{{ route('transfer_areas') }}">{{ __('transfer_intro.hero.btn_areas') }}</a>
                <a class="btn btn-ghost" href="{{ route('transfer_projects') }}">{{ __('transfer_intro.hero.btn_projects') }}</a>
                <a class="btn btn-ghost" href="{{ route('software_desarrollado') }}">{{ __('transfer_intro.hero.btn_software') }}</a>

                <a class="btn btn-ghost"
                   href="{{ $pdfUrl }}"
                   target="_blank" rel="noopener">
                   {{ __('transfer_intro.hero.btn_pdf') }}
                </a>
            </div>
        </div>

        <div class="card" style="margin-top:16px;">
            <h2 class="section-title" style="margin-top:0;">{{ __('transfer_intro.what.h2') }}</h2>
            <p class="section-sub">{{ __('transfer_intro.what.lead') }}</p>

            <div class="grid grid-3" style="margin-top:12px;">
                <div class="card soft">
                    <div class="kicker">1</div>
                    <div class="title">{{ __('transfer_intro.what.step1.title') }}</div>
                    <p class="small">{{ __('transfer_intro.what.step1.desc') }}</p>
                </div>
                <div class="card soft">
                    <div class="kicker">2</div>
                    <div class="title">{{ __('transfer_intro.what.step2.title') }}</div>
                    <p class="small">{{ __('transfer_intro.what.step2.desc') }}</p>
                </div>
                <div class="card soft">
                    <div class="kicker">3</div>
                    <div class="title">{{ __('transfer_intro.what.step3.title') }}</div>
                    <p class="small">{{ __('transfer_intro.what.step3.desc') }}</p>
                </div>
            </div>
        </div>

        <div class="card" style="margin-top:16px;">
            <h2 class="section-title" style="margin-top:0;">{{ __('transfer_intro.areas.h2') }}</h2>
            <p class="section-sub">{{ __('transfer_intro.areas.lead') }}</p>

            <div class="grid grid-2" style="margin-top:12px;">
                <div class="card soft">
                    <div class="kicker">{{ __('transfer_intro.areas.card1.kicker') }}</div>
                    <div class="title">{{ __('transfer_intro.areas.card1.title') }}</div>
                    <p class="small">{{ __('transfer_intro.areas.card1.desc') }}</p>
                    <div style="margin-top:12px;">
                        <a class="btn btn-ghost" href="{{ route('transfer_areas') }}">{{ __('transfer_intro.areas.card1.btn') }}</a>
                    </div>
                </div>

                <div class="card soft">
                    <div class="kicker">{{ __('transfer_intro.areas.card2.kicker') }}</div>
                    <div class="title">{{ __('transfer_intro.areas.card2.title') }}</div>
                    <p class="small">{{ __('transfer_intro.areas.card2.desc') }}</p>
                    <div style="margin-top:12px;">
                        <a class="btn btn-ghost" href="{{ route('transfer_projects') }}">{{ __('transfer_intro.areas.card2.btn') }}</a>
                    </div>
                </div>
            </div>
        </div>

        <div class="card" style="margin-top:16px;">
            <h2 class="section-title" style="margin-top:0;">{{ __('transfer_intro.software.h2') }}</h2>
            <p class="section-sub">{{ __('transfer_intro.software.lead') }}</p>

            <div class="grid grid-3" style="margin-top:12px;">
                <div class="card soft">
                    <div class="kicker">{{ __('transfer_intro.software.c1.kicker') }}</div>
                    <div class="title">{{ __('transfer_intro.software.c1.title') }}</div>
                    <p class="small">{{ __('transfer_intro.software.c1.desc') }}</p>
                </div>
                <div class="card soft">
                    <div class="kicker">{{ __('transfer_intro.software.c2.kicker') }}</div>
                    <div class="title">{{ __('transfer_intro.software.c2.title') }}</div>
                    <p class="small">{{ __('transfer_intro.software.c2.desc') }}</p>
                </div>
                <div class="card soft">
                    <div class="kicker">{{ __('transfer_intro.software.c3.kicker') }}</div>
                    <div class="title">{{ __('transfer_intro.software.c3.title') }}</div>
                    <p class="small">{{ __('transfer_intro.software.c3.desc') }}</p>
                </div>
            </div>

            <div style="margin-top:12px;">
                <a class="btn btn-primary" href="{{ route('software_desarrollado') }}">{{ __('transfer_intro.software.btn') }}</a>
            </div>
        </div>

        {{-- Embedded PDF --}}
        <div class="card" style="margin-top:16px;">
            <div class="kicker">{{ __('transfer_intro.pdf.kicker') }}</div>
            <div class="title">{{ __('transfer_intro.pdf.title') }}</div>
            <p class="small">{{ __('transfer_intro.pdf.desc') }}</p>

            <div class="sep"></div>

            <div class="pdf-wrap">
                <iframe
                    src="{{ $pdfUrl }}"
                    title="{{ __('transfer_intro.pdf.iframe_title') }}"
                    loading="lazy"
                    referrerpolicy="no-referrer"
                    style="width:100%; height:760px; border:0; border-radius:14px; background:rgba(255,255,255,.04);">
                </iframe>
            </div>

            <div style="margin-top:12px; display:flex; gap:10px; flex-wrap:wrap;">
                <a class="btn btn-primary"
                   href="{{ $pdfUrl }}"
                   target="_blank" rel="noopener">
                    {{ __('transfer_intro.pdf.open_new') }}
                </a>
                <a class="btn btn-ghost"
                   href="{{ $pdfUrl }}"
                   download>
                    {{ __('transfer_intro.pdf.download') }}
                </a>
            </div>
        </div>
    </div>

    {{-- Sidebar --}}
    <aside>
        <div class="card" style="position:sticky; top:86px;">
            <div class="kicker">{{ __('transfer_intro.side.kicker') }}</div>
            <div class="title">{{ __('transfer_intro.side.title') }}</div>
            <p class="small">{{ __('transfer_intro.side.desc') }}</p>

            <div class="sep"></div>

            <div class="grid" style="gap:10px;">
                <a class="btn btn-ghost" style="justify-content:flex-start;" href="{{ route('transfer_areas') }}">
                    {{ __('transfer_intro.side.links.areas') }}
                </a>
                <a class="btn btn-ghost" style="justify-content:flex-start;" href="{{ route('transfer_projects') }}">
                    {{ __('transfer_intro.side.links.projects') }}
                </a>
                <a class="btn btn-ghost" style="justify-content:flex-start;" href="{{ route('software_desarrollado') }}">
                    {{ __('transfer_intro.side.links.software') }}
                </a>
                <a class="btn btn-ghost" style="justify-content:flex-start;" href="{{ route('contact') }}">
                    {{ __('transfer_intro.side.links.contact') }}
                </a>
            </div>

            <div class="sep"></div>

            <a class="btn btn-ghost" target="_blank" rel="noopener"
               href="{{ $archiveUrl }}">
                {{ __('transfer_intro.side.archive') }}
            </a>
        </div>

        <div class="card soft" style="margin-top:16px;">
            <div class="kicker">{{ __('transfer_intro.side_pdf.kicker') }}</div>
            <div class="title">{{ __('transfer_intro.side_pdf.title') }}</div>
            <p class="small">{{ __('transfer_intro.side_pdf.desc') }}</p>
            <div style="margin-top:12px;">
                <a class="btn btn-primary"
                   href="{{ $pdfUrl }}"
                   target="_blank" rel="noopener">
                   {{ __('transfer_intro.side_pdf.btn') }}
                </a>
            </div>
        </div>
    </aside>

</section>

@endsection
