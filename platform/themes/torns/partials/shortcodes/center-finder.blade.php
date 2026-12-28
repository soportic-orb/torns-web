@php
    // «¿Tu centro ya está en Torns?»: the visitor types their work centre and
    // learns only whether anybody uses Torns there. Never how many, the unit
    // or who. Data: GET <api>/public/center-finder?q= (Torns backend, behind
    // the panel switch `center_finder_enabled`). The section starts hidden
    // and main.js shows it once the API answers, so with the switch off the
    // page simply has no such block.
    $eyebrow = $shortcode->eyebrow ?: __('¿Tu centro ya está en Torns?');
    $title = $shortcode->title ?: __('¿Quieres saber si en tu centro ya están utilizando Torns?');
    $subtitle = $shortcode->subtitle ?: __('Escribe el nombre de tu centro de trabajo y te diremos si hay compañer@s utilizando la app.');
    $api = rtrim(config('services.torns_api.url', 'https://api.torns.app'), '/') . '/api/public/center-finder';
@endphp

<section
    class="bg-gradient-to-b from-torns-bg to-white py-14 lg:py-16"
    data-center-finder
    data-api="{{ $api }}"
    data-t-ok="{{ __('¡Tienes compañer@s utilizando Torns en tu centro!') }}"
    data-t-ok-body="{{ __('Descarga la app, elige :center al registrarte y empieza a cambiar turnos con ell@s.') }}"
    data-t-none="{{ __('Todavía no hay nadie de tu centro en Torns') }}"
    data-t-none-body="{{ __('Sé la primera persona: regístrate, añade tu centro e invita a tus compañer@s.') }}"
    data-t-not-found="{{ __('No encontramos ese centro en Torns') }}"
    data-t-not-found-body="{{ __('Puede que todavía no se haya registrado nadie. Sé la primera persona: regístrate, añade tu centro e invita a tus compañer@s.') }}"
    data-t-busy="{{ __('Hay muchas búsquedas ahora mismo. Prueba de nuevo en un minuto.') }}"
    hidden
>
    <div class="mx-auto max-w-3xl px-4 text-center sm:px-6 lg:px-8">
        <span class="inline-flex items-center gap-2 rounded-full bg-torns-mist px-3.5 py-1.5 font-display text-xs font-bold tracking-wide text-torns-deep">
            <span class="h-1.5 w-1.5 rounded-full bg-torns-primary" aria-hidden="true"></span>
            {{ $eyebrow }}
        </span>
        <h2 class="mt-4 text-balance font-display text-3xl font-bold tracking-tight text-torns-ink sm:text-4xl">{{ $title }}</h2>
        <p class="mx-auto mt-3 max-w-2xl text-lg text-torns-ink/70">{{ $subtitle }}</p>

        <form class="relative mx-auto mt-8 max-w-2xl text-left" data-cf-form role="search" autocomplete="off">
            <label for="center-finder-input" class="sr-only">{{ __('Nombre de tu centro de trabajo') }}</label>
            <div class="flex items-center gap-3 rounded-2xl border-2 border-torns-primary bg-white py-2 pl-4 pr-2 shadow-[0_10px_30px_-14px_rgba(34,122,150,0.45)] focus-within:ring-4 focus-within:ring-torns-primary/15">
                <svg class="h-5 w-5 shrink-0 text-torns-primary" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" aria-hidden="true"><circle cx="11" cy="11" r="7"/><path d="M20 20l-3.5-3.5"/></svg>
                <input
                    id="center-finder-input"
                    type="search"
                    class="min-w-0 flex-1 border-0 bg-transparent p-0 text-lg text-torns-ink placeholder:text-torns-ink/40 focus:outline-none focus:ring-0"
                    placeholder="{{ __('Ej.: Hospital del Mar') }}"
                    maxlength="80"
                    role="combobox"
                    aria-expanded="false"
                    aria-controls="center-finder-list"
                    aria-autocomplete="list"
                    data-cf-input
                >
                <button type="submit" class="btn-primary shrink-0 rounded-xl px-5 py-3 text-sm">{{ __('Buscar') }}</button>
            </div>
            <ul
                id="center-finder-list"
                class="absolute inset-x-0 top-full z-20 mt-2 overflow-hidden rounded-2xl border border-torns-ink/10 bg-white shadow-xl"
                role="listbox"
                data-cf-list
                hidden
            ></ul>
        </form>

        <div class="mx-auto mt-4 max-w-2xl text-left" aria-live="polite" data-cf-result hidden>
            <div class="flex items-start gap-4 rounded-2xl border p-5" data-cf-box>
                <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full text-white" data-cf-icon aria-hidden="true"></span>
                <div class="min-w-0">
                    <p class="font-display text-lg font-bold text-torns-ink" data-cf-title></p>
                    <p class="mt-1 text-torns-ink/75" data-cf-body></p>
                    <div class="mt-4" data-cf-badges hidden>
                        {!! Theme::partial('components.store-badges', ['size' => 'sm']) !!}
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
