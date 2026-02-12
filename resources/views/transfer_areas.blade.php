@extends('layouts.app')
@section('title', __('transfer_areas.meta.title'))

@section('content')

<h1 class="section-title" style="margin-top:0;">{{ __('transfer_areas.h1') }}</h1>
<p class="section-sub">
    {!! __('transfer_areas.lead_html', [
        'url' => 'https://web.archive.org/web/20241102053359/https://gps.blogs.upv.es/transferencia-tecnologica/'
    ]) !!}
</p>

<div class="grid grid-2" style="align-items:start; gap:16px; margin-top:14px;">
    <div class="card">
        <div class="kicker">{{ __('transfer_areas.context.kicker') }}</div>
        <div class="title">{{ __('transfer_areas.context.title') }}</div>
        <p class="small">{{ __('transfer_areas.context.desc') }}</p>

        <div class="sep"></div>

        <ul class="list">
            @foreach(__('transfer_areas.context.items') as $it)
                <li>{{ $it }}</li>
            @endforeach
        </ul>
    </div>

    <div class="card">
        <div class="kicker">{{ __('transfer_areas.req.kicker') }}</div>
        <div class="title">{{ __('transfer_areas.req.title') }}</div>

        <p class="small">{{ __('transfer_areas.req.desc') }}</p>

        <div class="sep"></div>

        <div class="card soft">
            <div class="title" style="margin:0;">{{ __('transfer_areas.req.callout_title') }}</div>
            <p class="small" style="margin-top:8px;">{{ __('transfer_areas.req.callout_desc') }}</p>
        </div>

        <div class="sep"></div>

        <p class="small">{!! __('transfer_areas.req.p1_html') !!}</p>

        <p class="small" style="margin-top:10px;">
            {!! __('transfer_areas.req.p2_html') !!}
        </p>

        <p class="small" style="margin-top:10px;">
            <strong>{{ __('transfer_areas.req.done') }}</strong>
        </p>
    </div>
</div>

<div class="card" style="margin-top:16px;">
    <div class="kicker">{{ __('transfer_areas.main.kicker') }}</div>
    <div class="title">{{ __('transfer_areas.main.title') }}</div>

    <div class="grid grid-3" style="margin-top:12px;">
        <div class="card soft">
            <div class="kicker">{{ __('transfer_areas.area.kicker') }}</div>
            <div class="title">{{ __('transfer_areas.main.a1.title') }}</div>
            <ul class="list" style="margin-top:10px;">
                @foreach(__('transfer_areas.main.a1.items') as $it)
                    <li>{{ $it }}</li>
                @endforeach
            </ul>
        </div>

        <div class="card soft">
            <div class="kicker">{{ __('transfer_areas.area.kicker') }}</div>
            <div class="title">{{ __('transfer_areas.main.a2.title') }}</div>
            <ul class="list" style="margin-top:10px;">
                @foreach(__('transfer_areas.main.a2.items') as $it)
                    <li>{{ $it }}</li>
                @endforeach
            </ul>
        </div>

        <div class="card soft">
            <div class="kicker">{{ __('transfer_areas.area.kicker') }}</div>
            <div class="title">{{ __('transfer_areas.main.a3.title') }}</div>
            <ul class="list" style="margin-top:10px;">
                @foreach(__('transfer_areas.main.a3.items') as $it)
                    <li>{{ $it }}</li>
                @endforeach
            </ul>
        </div>
    </div>
</div>

@endsection
