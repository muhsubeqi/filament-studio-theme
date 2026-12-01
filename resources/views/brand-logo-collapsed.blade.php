<a
    {{ \Filament\Support\generate_href_html(filament()->getHomeUrl()) }}
    x-cloak
    x-show="! $store.sidebar.isOpen"
    class="es-brand-collapsed"
    aria-label="{{ $brandName }}"
>
    <svg class="es-brand-collapsed-icon" viewBox="0 0 28 28" fill="none" aria-hidden="true">
        <rect x="2" y="2" width="24" height="24" rx="6" stroke="currentColor" stroke-width="2" />
        <path d="M11 10L7.5 14L11 18M17 10L20.5 14L17 18M15 8.5L13 19.5" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
    </svg>
</a>
