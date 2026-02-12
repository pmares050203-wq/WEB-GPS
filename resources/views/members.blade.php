@extends('layouts.app')
@section('title', __('members.page_title'))

@section('content')

<h1 class="section-title" style="margin-top:0;">{{ __('members.h1') }}</h1>
<p class="section-sub">{{ __('members.sub') }}</p>

@php
$professors = __('members.professors.items');
$staff = __('members.staff.items');
$prev = __('members.previous.items');
@endphp

{{-- PROFESORES --}}
<div class="card" style="margin-top:14px;">
    <div class="kicker">{{ __('members.team_kicker') }}</div>
    <div class="title">{{ __('members.professors.title') }}</div>
    <p class="small">{{ __('members.professors.help') }}</p>

    <div class="grid grid-2" style="margin-top:12px;">
        @foreach($professors as $p)
            <div class="card soft">
                <div style="display:flex; gap:12px; align-items:flex-start;">
                    <div class="avatar">{{ $p['initials'] }}</div>
                    <div>
                        <div class="title" style="margin:0;">{{ $p['name'] }}</div>

                        <p class="small" style="margin-top:6px;">
                            {!! nl2br(e($p['role'])) !!}
                        </p>

                        <div class="sep"></div>

                        <div class="small">
                            <span style="color:var(--muted)">{{ __('members.labels.email') }}</span>
                            <a href="mailto:{{ $p['email'] }}">{{ $p['email'] }}</a>

                            @if(!empty($p['site']))
                                <span style="color:var(--muted)"> · </span>
                                <a href="{{ $p['site'] }}" target="_blank" rel="noopener">{{ __('members.labels.site') }}</a>
                            @endif
                        </div>

                        @if(!empty($p['phone']))
                            <div class="small" style="margin-top:6px;">
                                <span style="color:var(--muted)">{{ __('members.labels.phone') }}</span>
                                {{ $p['phone'] }}
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        @endforeach
    </div>
</div>

{{-- TECNICO / BECARIOS / DOCTORANDOS --}}
<div class="card" style="margin-top:16px;">
    <div class="kicker">{{ __('members.team_kicker') }}</div>
    <div class="title">{{ __('members.staff.title') }}</div>
    <p class="small">{{ __('members.staff.help') }}</p>

    <div class="grid grid-2" style="margin-top:12px;">
        @foreach($staff as $s)
            <div class="card soft">
                <div style="display:flex; gap:12px; align-items:flex-start;">
                    <div class="avatar">{{ $s['initials'] }}</div>
                    <div>
                        <div class="title" style="margin:0;">{{ $s['name'] }}</div>
                        <p class="small" style="margin-top:6px;">{{ $s['role'] }}</p>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
</div>

{{-- MIEMBROS ANTERIORES (PLEGABLE POR DEFECTO) --}}
<div class="card" style="margin-top:16px;">
    <div class="kicker">{{ __('members.previous.kicker') }}</div>
    <div class="title">{{ __('members.previous.title') }}</div>
    <p class="small">{{ __('members.previous.help') }}</p>

    <details style="margin-top:12px;">
        <summary class="btn btn-ghost" style="cursor:pointer; width:max-content;">
            {{ __('members.previous.toggle') }}
        </summary>

        <div class="grid grid-2" style="margin-top:12px;">
            @foreach($prev as $p)
                <div class="card soft">
                    <div style="display:flex; gap:12px; align-items:flex-start;">
                        <div class="avatar">{{ $p['initials'] }}</div>
                        <div>
                            <div class="title" style="margin:0;">{{ $p['name'] }}</div>
                            <p class="small" style="margin-top:6px;">{{ $p['role'] }}</p>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </details>
</div>

@endsection
