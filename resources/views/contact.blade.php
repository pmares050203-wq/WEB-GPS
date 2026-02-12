@extends('layouts.app')
@section('title', __('contact.page_title'))

@section('content')

<section class="grid grid-2" style="align-items:start; gap:18px;">
    <div>
        <div class="card">
            <div class="kicker">{{ __('contact.kicker') }}</div>
            <h1 class="h1" style="font-size:34px; margin-top:10px;">{{ __('contact.h1') }}</h1>
            <p class="sub" style="margin-top:10px;">{{ __('contact.sub') }}</p>

            <div class="sep"></div>

            <div class="grid grid-2" style="gap:12px;">
                <div class="card soft">
                    <div class="kicker">{{ __('contact.blocks.email.kicker') }}</div>
                    <div class="title">{{ __('contact.blocks.email.title') }}</div>
                    <p class="small" style="margin-top:8px;">
                        <a href="mailto:gps@upv.es">gps@upv.es</a>
                    </p>
                </div>

                <div class="card soft">
                    <div class="kicker">{{ __('contact.blocks.links.kicker') }}</div>
                    <div class="title">{{ __('contact.blocks.links.title') }}</div>
                    <div style="margin-top:10px; display:flex; gap:10px; flex-wrap:wrap;">
                        <a class="btn btn-ghost" href="{{ route('projects') }}">{{ __('contact.blocks.links.rd_projects') }}</a>
                        <a class="btn btn-ghost" href="{{ route('software_desarrollado') }}">{{ __('contact.blocks.links.software') }}</a>
                        <a class="btn btn-ghost" href="{{ route('transfer_projects') }}">{{ __('contact.blocks.links.transfer') }}</a>
                    </div>
                </div>
            </div>
        </div>

        {{-- Formulario deshabilitado (por ahora) --}}
        <div class="card" style="margin-top:16px;">
            <div class="kicker">{{ __('contact.form.kicker') }}</div>
            <div class="title">{{ __('contact.form.title') }}</div>
            <p class="small">
                {{ __('contact.form.text_before') }}
                <a href="mailto:gps@upv.es">gps@upv.es</a>.
            </p>

            <div class="sep"></div>

            <div class="grid grid-2" style="gap:12px; opacity:.55; pointer-events:none;">
                <div>
                    <label class="small" style="color:var(--muted); display:block; margin-bottom:6px;">
                        {{ __('contact.form.fields.name') }}
                    </label>
                    <input class="input" type="text" placeholder="{{ __('contact.form.placeholders.name') }}" disabled>
                </div>
                <div>
                    <label class="small" style="color:var(--muted); display:block; margin-bottom:6px;">
                        {{ __('contact.form.fields.email') }}
                    </label>
                    <input class="input" type="email" placeholder="{{ __('contact.form.placeholders.email') }}" disabled>
                </div>
                <div style="grid-column:1/-1;">
                    <label class="small" style="color:var(--muted); display:block; margin-bottom:6px;">
                        {{ __('contact.form.fields.subject') }}
                    </label>
                    <input class="input" type="text" placeholder="{{ __('contact.form.placeholders.subject') }}" disabled>
                </div>
                <div style="grid-column:1/-1;">
                    <label class="small" style="color:var(--muted); display:block; margin-bottom:6px;">
                        {{ __('contact.form.fields.message') }}
                    </label>
                    <textarea class="input" rows="6" placeholder="{{ __('contact.form.placeholders.message') }}" disabled></textarea>
                </div>
            </div>

            <div style="margin-top:14px; display:flex; gap:10px; flex-wrap:wrap; align-items:center;">
                <button class="btn btn-primary" type="button" disabled style="opacity:.6; cursor:not-allowed;">
                    {{ __('contact.form.send') }}
                </button>
                <span class="small" style="color:var(--muted);">{{ __('contact.form.soon') }}</span>
            </div>
        </div>
    </div>

    <aside>
        <div class="card" style="position:sticky; top:86px;">
            <div class="kicker">{{ __('contact.side.kicker') }}</div>
            <div class="title">{{ __('contact.side.title') }}</div>
            <p class="small">{{ __('contact.side.sub') }}</p>

            <div class="sep"></div>

            <div class="small">
                <span style="color:var(--muted)">{{ __('contact.side.email_label') }}</span>
                <a href="mailto:gps@upv.es">gps@upv.es</a>
            </div>

            <div class="small" style="margin-top:6px;">
                <span style="color:var(--muted)">{{ __('contact.side.address_label') }}</span>
                {{ __('contact.side.address') }}
            </div>

            <div class="small" style="margin-top:6px;">
                <span style="color:var(--muted)">{{ __('contact.side.campus_label') }}</span>
                {{ __('contact.side.campus') }}
            </div>

            <div class="sep"></div>

            <div class="kicker">{{ __('contact.side.map_kicker') }}</div>
            <div class="card soft" style="padding:12px;">
                <iframe
                    title="{{ __('contact.side.map_title') }}"
                    loading="lazy"
                    referrerpolicy="no-referrer-when-downgrade"
                    style="width:100%; height:320px; border:0; border-radius:14px; background:rgba(255,255,255,.04);"
                    src="https://www.openstreetmap.org/export/embed.html?search=Edificio%208G%20Acceso%20D%20UPV%2C%20Camino%20de%20Vera%20s%2Fn%2C%20Val%C3%A8ncia">
                </iframe>

                <div style="margin-top:10px; display:flex; gap:10px; flex-wrap:wrap;">
                    <a class="btn btn-ghost" target="_blank" rel="noopener"
                       href="https://www.openstreetmap.org/search?query=Edificio%208G%20Acceso%20D%20UPV%20Camino%20de%20Vera%20Val%C3%A8ncia">
                        {{ __('contact.side.open_map') }}
                    </a>
                </div>
            </div>

            <div class="sep"></div>

        </div>
    </aside>
</section>

@endsection
