<div class="es-brand">
    @if ($brandLogo instanceof \Illuminate\Contracts\Support\Htmlable)
        <span class="es-brand-custom">{!! $brandLogo->toHtml() !!}</span>
    @elseif (filled($brandLogo))
        <img src="{{ $brandLogo }}" alt="{{ $brandName }}" class="es-brand-img" />
    @else
        <svg class="es-brand-icon" viewBox="0 0 28 28" fill="none" aria-hidden="true">
            <rect x="2" y="2" width="24" height="24" rx="6" stroke="currentColor" stroke-width="2" />
            <path d="M11 10L7.5 14L11 18M17 10L20.5 14L17 18M15 8.5L13 19.5" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
        </svg>
    @endif
    <div class="es-brand-text">
        <span class="es-brand-title">{{ $brandName }}</span>
        @if (filled($brandSubtitle))
            <span class="es-brand-subtitle">{{ $brandSubtitle }}</span>
        @endif
    </div>
</div>
