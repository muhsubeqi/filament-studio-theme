@php
    $plugin = $this->getPlugin();
    $brandName = $plugin->resolveBrandName();
    $brandLogo = $plugin->resolveBrandLogo();
    $panelBrandLogo = $brandLogo === null ? $plugin->getPanelCustomBrandLogo() : null;
    $backHomeUrl = $plugin->getBackHomeUrl();
    $backHomeLabel = $plugin->getBackHomeLabel();
@endphp

<div class="es-auth-shell">
    {{-- Left Editorial Studio Panel --}}
    <aside class="es-auth-aside">
        <div class="es-auth-grid" aria-hidden="true"></div>
        <div class="es-auth-vignette" aria-hidden="true"></div>

        <div class="es-auth-z es-auth-topbar">
            @php($logoTag = filled($backHomeUrl) ? 'a' : 'div')
            <{{ $logoTag }} @if (filled($backHomeUrl)) href="{{ $backHomeUrl }}" style="text-decoration: none;" @endif class="es-brand">
                @if ($panelBrandLogo instanceof \Illuminate\Contracts\Support\Htmlable)
                    <span class="es-brand-custom">{!! $panelBrandLogo->toHtml() !!}</span>
                @elseif (filled($panelBrandLogo))
                    <img src="{{ $panelBrandLogo }}" alt="{{ $brandName }}" class="es-auth-panel-logo" />
                @else
                    @if ($brandLogo instanceof \Illuminate\Contracts\Support\Htmlable)
                        <span class="es-brand-custom">{!! $brandLogo->toHtml() !!}</span>
                    @elseif (filled($brandLogo))
                        <img src="{{ $brandLogo }}" alt="{{ $brandName }}" class="es-brand-img" style="width: 2rem; height: 2rem;" />
                    @else
                        <svg class="es-brand-icon" style="width: 2rem; height: 2rem;" viewBox="0 0 28 28" fill="none" aria-hidden="true">
                            <rect x="2" y="2" width="24" height="24" rx="6" stroke="currentColor" stroke-width="2" />
                            <path d="M11 10L7.5 14L11 18M17 10L20.5 14L17 18M15 8.5L13 19.5" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                        </svg>
                    @endif
                    <span class="es-brand-title" style="font-size: 1.125rem;">{{ $brandName }}</span>
                @endif
            </{{ $logoTag }}>

            @if (filled($plugin->getBrandSubtitle()))
                <span class="es-auth-badge">{{ $plugin->getBrandSubtitle() }}</span>
            @endif
        </div>

        <div class="es-auth-z es-auth-hero">
            <p class="es-auth-eyebrow">{{ $plugin->getLoginEyebrow() }}</p>
            <h2 class="es-auth-headline">{{ $plugin->getLoginHeadline() }}</h2>
            <p class="es-auth-desc">{{ $plugin->getLoginDescription() }}</p>

            <dl class="es-auth-list">
                @foreach ($plugin->getLoginHighlights() as $index => $highlight)
                    <div class="es-auth-list-row">
                        <dt class="es-auth-list-num">{{ str_pad((string) ($index + 1), 2, '0', STR_PAD_LEFT) }}</dt>
                        <dd style="color: #d6d3d1; margin: 0;">
                            <strong style="color: #ffffff;">{{ $highlight['title'] }}</strong>
                            <span style="color: #a8a29e;"> — {{ $highlight['description'] }}</span>
                        </dd>
                    </div>
                @endforeach
            </dl>
        </div>

        <div class="es-auth-z es-auth-aside-footer">
            <span>&copy; {{ date('Y') }} {{ $brandName }}</span>
            <span style="font-family: 'JetBrains Mono', ui-monospace, monospace; font-size: 0.6875rem; color: #a8a29e;">{{ $plugin->getLoginAsideFooterNote() }}</span>
        </div>
    </aside>

    {{-- Right Login Form Panel --}}
    <main class="es-auth-main">
        <div class="es-auth-topbar">
            @if (filled($backHomeUrl))
                <a href="{{ $backHomeUrl }}" class="es-auth-back">
                    <x-heroicon-m-arrow-left style="width: 1rem; height: 1rem;" />
                    <span>{{ $backHomeLabel }}</span>
                </a>
            @endif
        </div>

        <div class="es-auth-card-wrap">
            <div class="es-auth-card">
                <div class="es-auth-card-eyebrow">{{ $plugin->getLoginCardEyebrow() }}</div>

                @if (filled($heading = $this->getHeading()))
                    <h1 class="es-auth-card-title">{{ $heading }}</h1>
                @endif

                @if (filled($subheading = $this->getSubheading()))
                    <p class="es-auth-card-sub">{{ $subheading }}</p>
                @endif

                <div class="es-auth-form">
                    {{ $this->content }}
                </div>
            </div>
        </div>

        <p class="es-auth-foot-note">
            {{ $plugin->getLoginFooterNote() }}
        </p>
    </main>
</div>
