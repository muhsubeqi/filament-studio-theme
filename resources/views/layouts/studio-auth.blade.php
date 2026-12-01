@props([
    'livewire' => null,
])

@push('styles')
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=JetBrains+Mono:wght@400;500;600&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        html.fi body.fi-body {
            font-family: 'Plus Jakarta Sans', ui-sans-serif, system-ui, -apple-system, sans-serif;
            background-color: #faf9f6;
            color: #18181b;
            margin: 0;
        }

        html.fi.dark body.fi-body {
            background-color: #0c0a09;
            color: #f5f5f4;
        }

        .es-auth-shell {
            display: grid;
            min-height: 100vh;
            grid-template-columns: 1fr;
        }

        @media (min-width: 1024px) {
            .es-auth-shell {
                grid-template-columns: 5fr 7fr;
            }
        }

        @media (min-width: 1280px) {
            .es-auth-shell {
                grid-template-columns: 1fr 1fr;
            }
        }

        .es-auth-aside {
            position: relative;
            display: none;
            flex-direction: column;
            justify-content: space-between;
            overflow: hidden;
            background-color: #0c0a09;
            padding: 3rem;
            color: #f5f5f4;
        }

        @media (min-width: 1024px) {
            .es-auth-aside {
                display: flex;
            }
        }

        @media (min-width: 1280px) {
            .es-auth-aside {
                padding: 4rem;
            }
        }

        .es-auth-grid {
            position: absolute;
            inset: 0;
            pointer-events: none;
            background-image:
                linear-gradient(to right, rgba(255, 255, 255, 0.045) 1px, transparent 1px),
                linear-gradient(to bottom, rgba(255, 255, 255, 0.045) 1px, transparent 1px);
            background-size: 48px 48px;
        }

        .es-auth-vignette {
            position: absolute;
            inset: 0;
            pointer-events: none;
            background: linear-gradient(to bottom, rgba(12, 10, 9, 0.2), transparent, rgba(12, 10, 9, 0.85));
        }

        .es-auth-z {
            position: relative;
            z-index: 10;
        }

        .es-auth-topbar {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 1rem;
        }

        .es-auth-badge {
            border-radius: 9999px;
            border: 1px solid rgba(255, 255, 255, 0.15);
            background-color: rgba(255, 255, 255, 0.05);
            padding: 0.25rem 0.75rem;
            font-family: 'JetBrains Mono', ui-monospace, monospace;
            font-size: 0.6875rem;
            font-weight: 500;
            text-transform: uppercase;
            letter-spacing: 0.16em;
            color: #d6d3d1;
        }

        .es-auth-hero {
            margin-block: auto;
            max-width: 32rem;
            padding-block: 3rem;
        }

        .es-auth-eyebrow {
            font-family: 'JetBrains Mono', ui-monospace, monospace;
            font-size: 0.75rem;
            font-weight: 500;
            text-transform: uppercase;
            letter-spacing: 0.18em;
            color: #60a5fa;
        }

        .es-auth-headline {
            margin-top: 1rem;
            font-size: 2rem;
            font-weight: 800;
            line-height: 1.15;
            letter-spacing: -0.025em;
            color: #ffffff;
        }

        .es-auth-desc {
            margin-top: 1rem;
            font-size: 0.875rem;
            line-height: 1.65;
            color: #a8a29e;
        }

        .es-auth-list {
            margin-top: 2.5rem;
            border-top: 1px solid rgba(255, 255, 255, 0.1);
        }

        .es-auth-list-row {
            display: flex;
            align-items: baseline;
            gap: 1.25rem;
            padding-block: 1rem;
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
            font-size: 0.875rem;
        }

        .es-auth-list-num {
            font-family: 'JetBrains Mono', ui-monospace, monospace;
            font-size: 0.75rem;
            font-weight: 600;
            color: #60a5fa;
        }

        .es-auth-aside-footer {
            display: flex;
            align-items: center;
            justify-content: space-between;
            border-top: 1px solid rgba(255, 255, 255, 0.1);
            padding-top: 1.5rem;
            font-size: 0.75rem;
            color: #78716c;
        }

        .es-auth-main {
            display: flex;
            min-height: 100vh;
            flex-direction: column;
            justify-content: space-between;
            background-color: #faf9f6;
            padding: 2rem 1.5rem;
        }

        @media (min-width: 640px) {
            .es-auth-main {
                padding: 2rem 2.5rem;
            }
        }

        @media (min-width: 1024px) {
            .es-auth-main {
                padding: 2rem 4rem;
            }
        }

        html.dark .es-auth-main {
            background-color: #0c0a09;
        }

        .es-auth-back {
            display: inline-flex;
            align-items: center;
            gap: 0.375rem;
            border-radius: 0.5rem;
            padding: 0.375rem 0.625rem;
            font-size: 0.75rem;
            font-weight: 600;
            color: #57534e;
            text-decoration: none;
            transition: background-color 150ms ease, color 150ms ease;
        }

        .es-auth-back:hover {
            background-color: rgba(231, 229, 228, 0.6);
            color: #0c0a09;
        }

        .es-auth-card-wrap {
            margin: auto;
            width: 100%;
            max-width: 420px;
            padding-block: 2.5rem;
        }

        .es-auth-card {
            border-radius: 1rem;
            border: 1px solid rgba(231, 229, 228, 0.9);
            background-color: #ffffff;
            padding: 2rem;
            box-shadow: 0 1px 2px rgba(24, 24, 27, 0.04);
        }

        html.dark .es-auth-card {
            border-color: #292524;
            background-color: #141210;
        }

        .es-auth-card-eyebrow {
            font-family: 'JetBrains Mono', ui-monospace, monospace;
            font-size: 0.6875rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.14em;
            color: #1d4ed8;
        }

        .es-auth-card-title {
            margin-top: 0.5rem;
            font-size: 1.5rem;
            font-weight: 800;
            letter-spacing: -0.025em;
            color: #0c0a09;
        }

        html.dark .es-auth-card-title {
            color: #ffffff;
        }

        .es-auth-card-sub {
            margin-top: 0.375rem;
            font-size: 0.875rem;
            line-height: 1.55;
            color: #57534e;
        }

        html.dark .es-auth-card-sub {
            color: #a8a29e;
        }

        .es-auth-form {
            margin-top: 1.75rem;
        }

        .es-auth-form .fi-fo-field-label-ctn label,
        .es-auth-form .fi-fo-field-label-content {
            font-size: 0.75rem;
            font-weight: 600;
            color: #44403c;
        }

        .es-auth-form .fi-input-wrp {
            border-radius: 0.625rem;
            background-color: #faf9f6;
            box-shadow: 0 0 0 1px #d6d3d1;
            transition: background-color 150ms ease, box-shadow 150ms ease;
        }

        .es-auth-form .fi-input-wrp:focus-within {
            background-color: #ffffff;
            box-shadow: 0 0 0 2px #1d4ed8;
        }

        .es-auth-form .fi-sc-actions .fi-btn {
            border-radius: 0.625rem;
            background-color: #1d4ed8;
            color: #ffffff;
            font-size: 0.875rem;
            font-weight: 600;
            box-shadow: none;
        }

        .es-auth-form .fi-sc-actions .fi-btn:hover {
            background-color: #1e40af;
        }

        .es-auth-foot-note {
            font-size: 0.75rem;
            color: #78716c;
            text-align: center;
        }

        @media (min-width: 1024px) {
            .es-auth-foot-note {
                text-align: left;
            }
        }
    </style>
@endpush

<x-filament-panels::layout.base :livewire="$livewire">
    {{ $slot }}
</x-filament-panels::layout.base>
