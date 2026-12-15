{{--
    RFM branded auth layout (login / register / password reset) for all panels.
    Mirrors filament-panels::components.layout.simple so render hooks, modals and
    multi-factor flows keep working; only the presentation changes.
--}}
@php
    use Filament\Support\Facades\FilamentView;
    use Filament\View\PanelsRenderHook;

    $livewire ??= null;
    $renderHookScopes = $livewire?->getRenderHookScopes();

    $brand = config('rfm.brand');
    $locales = (array) config('rfm.locales');
    $currentLocale = app()->getLocale();
@endphp

<x-filament-panels::layout.base :livewire="$livewire">
    {{ FilamentView::renderHook(PanelsRenderHook::SIMPLE_LAYOUT_START, scopes: $renderHookScopes) }}

    <div class="rfm-auth">
        {{-- Form column (start side: right in RTL, left in LTR) --}}
        <section class="rfm-auth__panel">
            <header class="rfm-auth__topbar">
                <div class="rfm-auth__brand">
                    <img src="{{ asset($brand['logo_small']) }}" alt="{{ $brand['code'] }}" class="rfm-auth__brand-logo" width="48" height="48">
                    <div class="rfm-auth__brand-text">
                        <span class="rfm-auth__brand-code">{{ $brand['code'] }}</span>
                        <span class="rfm-auth__brand-name">{{ $brand['name_en'] }}</span>
                    </div>
                </div>

                <nav class="rfm-auth__langs" aria-label="{{ __('brand.language') }}">
                    <x-filament::icon icon="heroicon-o-globe-alt" class="rfm-auth__langs-icon" />
                    @foreach ($locales as $code => $meta)
                        @if (! $loop->first)
                            <span class="rfm-auth__langs-sep" aria-hidden="true">|</span>
                        @endif
                        <a
                            href="{{ route('locale.switch', $code) }}"
                            lang="{{ $code }}"
                            @class(['rfm-auth__lang', 'is-active' => $code === $currentLocale])
                            @if ($code === $currentLocale) aria-current="true" @endif
                        >{{ $code === 'en' ? 'EN' : $meta['native'] }}</a>
                    @endforeach
                </nav>
            </header>

            <main id="fi-main-content" class="rfm-auth__main" tabindex="-1">
                <div class="rfm-auth__card">
                    {{ $slot }}
                </div>
            </main>

            <footer class="rfm-auth__footer">
                @if (filled($brand['support_url']) || filled($brand['terms_url']))
                    <div class="rfm-auth__footer-links">
                        @if (filled($brand['support_url']))
                            <a href="{{ $brand['support_url'] }}">{{ __('brand.support') }}</a>
                        @endif
                        @if (filled($brand['support_url']) && filled($brand['terms_url']))
                            <span aria-hidden="true">•</span>
                        @endif
                        @if (filled($brand['terms_url']))
                            <a href="{{ $brand['terms_url'] }}">{{ __('brand.terms') }}</a>
                        @endif
                    </div>
                @endif
                <p class="rfm-auth__copyright">
                    {{ __('brand.system') }} {{ $brand['code'] }} ERP v{{ config('rfm.version') }}
                    <span aria-hidden="true">•</span>
                    {{ __('brand.rights') }} © {{ __('brand.company') }} {{ now()->year }}
                </p>
            </footer>
        </section>

        {{-- Showcase column (hidden on small screens): brand scene built from resources/brand/login-bg.png --}}
        <aside class="rfm-auth__hero" aria-hidden="true">
            <div class="rfm-auth__hero-copy">
                <h1 class="rfm-auth__hero-title">{{ __('brand.product') }}</h1>
                <p class="rfm-auth__hero-kicker">{{ $brand['code'] }} <span>•</span> {{ $brand['name_en'] }}</p>
                <p class="rfm-auth__hero-tagline">{{ __('brand.tagline') }}</p>
            </div>

            <img src="{{ asset($brand['login_hero']) }}" alt="" class="rfm-auth__hero-image" width="917" height="667" loading="eager" decoding="async">
        </aside>
    </div>

    {{ FilamentView::renderHook(PanelsRenderHook::FOOTER, scopes: $renderHookScopes) }}
    {{ FilamentView::renderHook(PanelsRenderHook::SIMPLE_LAYOUT_END, scopes: $renderHookScopes) }}
</x-filament-panels::layout.base>
