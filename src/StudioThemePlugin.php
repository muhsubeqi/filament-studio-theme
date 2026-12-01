<?php

namespace Muhsubeqi\FilamentStudioTheme;

use Closure;
use Filament\Contracts\Plugin;
use Filament\Panel;
use Filament\Support\Colors\Color;
use Filament\Support\Enums\Width;
use Filament\Support\Facades\FilamentIcon;
use Filament\View\PanelsIconAlias;
use Filament\View\PanelsRenderHook;
use Illuminate\Contracts\Support\Htmlable;
use Illuminate\Contracts\View\View;
use Illuminate\Support\HtmlString;
use Muhsubeqi\FilamentStudioTheme\Auth\StudioLogin;
use ReflectionException;
use ReflectionProperty;

class StudioThemePlugin implements Plugin
{
    protected string|Closure|Htmlable|null $brandName = null;

    protected string|Closure|Htmlable|null $brandLogo = null;

    protected string|Closure|Htmlable|null $collapsedBrandLogo = null;

    protected ?string $brandSubtitle = null;

    protected ?string $sidebarWidth = null;

    protected ?string $sidebarBackground = null;

    protected ?string $topbarBackground = null;

    protected ?string $contentBackground = null;

    protected ?string $sidebarActiveBg = null;

    protected ?string $sidebarActiveBorder = null;

    protected ?string $sidebarActiveIcon = null;

    protected ?string $sidebarActiveText = null;

    protected ?string $accentColor = null;

    protected ?string $accentHoverColor = null;

    protected bool|string $studioLoginPage = false;

    protected bool $useBrandLogos = true;

    protected bool $useDoubleChevronIcons = true;

    protected bool $fullContentWidth = true;

    protected ?string $loginEyebrow = null;

    protected ?string $loginHeadline = null;

    protected ?string $loginDescription = null;

    protected ?string $loginCardEyebrow = null;

    protected ?string $loginFooterNote = null;

    protected ?string $loginAsideFooterNote = null;

    /**
     * @var array<int, array{title: string, description: string}>
     */
    protected array $loginHighlights = [];

    protected ?string $backHomeUrl = null;

    protected string $backHomeLabel = 'Back to Home';

    public static function make(): static
    {
        return app(static::class);
    }

    public static function get(): static
    {
        /** @var static $plugin */
        $plugin = filament(app(static::class)->getId());

        return $plugin;
    }

    public function getId(): string
    {
        return 'studio-theme';
    }

    public function brandName(string|Closure|Htmlable $name): static
    {
        $this->brandName = $name;

        return $this;
    }

    /**
     * Set a custom logo image URL, Closure, View, or HtmlString (inline SVG)
     * displayed in the sidebar header and Studio Login page.
     */
    public function brandLogo(string|Closure|Htmlable|null $logo): static
    {
        $this->brandLogo = $logo;

        return $this;
    }

    /**
     * Optionally set a separate logo icon for the collapsed sidebar rail.
     * Falls back to brandLogo() when omitted.
     */
    public function collapsedBrandLogo(string|Closure|Htmlable|null $logo): static
    {
        $this->collapsedBrandLogo = $logo;

        return $this;
    }

    public function brandSubtitle(?string $subtitle): static
    {
        $this->brandSubtitle = $subtitle;

        return $this;
    }

    public function sidebarWidth(string $width): static
    {
        $this->sidebarWidth = $width;

        return $this;
    }

    public function sidebarBackground(string $color): static
    {
        $this->sidebarBackground = $color;

        return $this;
    }

    public function topbarBackground(string $color): static
    {
        $this->topbarBackground = $color;

        return $this;
    }

    public function contentBackground(string $color): static
    {
        $this->contentBackground = $color;

        return $this;
    }

    public function sidebarActiveColor(
        string $background,
        ?string $border = null,
        ?string $icon = null,
        ?string $text = null,
    ): static {
        $this->sidebarActiveBg = $background;
        $this->sidebarActiveBorder = $border;
        $this->sidebarActiveIcon = $icon;
        $this->sidebarActiveText = $text;

        return $this;
    }

    public function accentColor(string $color, ?string $hover = null): static
    {
        $this->accentColor = $color;
        $this->accentHoverColor = $hover;

        return $this;
    }

    /**
     * Enable the built-in Studio split login page, disable it to keep Filament's default login,
     * or pass a custom Login page class (e.g. a subclass of StudioLogin).
     *
     * @param  bool|class-string  $login
     */
    public function studioLogin(bool|string $login = true): static
    {
        $this->studioLoginPage = $login;

        return $this;
    }

    public function brandLogos(bool $condition = true): static
    {
        $this->useBrandLogos = $condition;

        return $this;
    }

    public function doubleChevronIcons(bool $condition = true): static
    {
        $this->useDoubleChevronIcons = $condition;

        return $this;
    }

    public function fullContentWidth(bool $condition = true): static
    {
        $this->fullContentWidth = $condition;

        return $this;
    }

    /**
     * @param  array<int, array{title: string, description: string}>  $highlights
     */
    public function loginCopy(
        ?string $eyebrow = null,
        ?string $headline = null,
        ?string $description = null,
        array $highlights = [],
        ?string $cardEyebrow = null,
        ?string $footerNote = null,
        ?string $asideFooterNote = null,
    ): static {
        $this->loginEyebrow = $eyebrow;
        $this->loginHeadline = $headline;
        $this->loginDescription = $description;
        $this->loginHighlights = $highlights;
        $this->loginCardEyebrow = $cardEyebrow;
        $this->loginFooterNote = $footerNote;
        $this->loginAsideFooterNote = $asideFooterNote;

        return $this;
    }

    public function backHomeUrl(?string $url, string $label = 'Back to Home'): static
    {
        $this->backHomeUrl = $url;
        $this->backHomeLabel = $label;

        return $this;
    }

    public function resolveBrandName(?Panel $panel = null): string|Htmlable
    {
        if ($this->brandName instanceof Closure) {
            return ($this->brandName)();
        }

        if ($this->brandName !== null) {
            return $this->brandName;
        }

        $panel ??= filament()->getCurrentOrDefaultPanel();

        if ($panel !== null) {
            return $panel->getBrandName();
        }

        return (string) config('app.name', 'Laravel');
    }

    public function resolveBrandLogo(): string|Htmlable|null
    {
        if ($this->brandLogo instanceof Closure) {
            return ($this->brandLogo)();
        }

        return $this->brandLogo;
    }

    public function resolveCollapsedBrandLogo(): string|Htmlable|null
    {
        if ($this->collapsedBrandLogo instanceof Closure) {
            return ($this->collapsedBrandLogo)();
        }

        return $this->collapsedBrandLogo ?? $this->resolveBrandLogo();
    }

    /**
     * Returns the custom brandLogo configured directly on the Filament Panel,
     * ignoring Studio Theme's own default brand-logo view.
     */
    public function getPanelCustomBrandLogo(?Panel $panel = null): string|Htmlable|null
    {
        $panel ??= filament()->getCurrentOrDefaultPanel();

        if ($panel === null) {
            return null;
        }

        $logo = $panel->getBrandLogo();

        if ($logo instanceof View && $logo->name() === 'filament-studio-theme::brand-logo') {
            return null;
        }

        return $logo;
    }

    public function resolveBrandInitials(?Panel $panel = null): string
    {
        $name = trim(strip_tags((string) $this->resolveBrandName($panel)));

        if ($name === '') {
            return 'A';
        }

        $words = preg_split('/(?<=[a-z])(?=[A-Z])|[\s\-_]+/', $name, -1, PREG_SPLIT_NO_EMPTY) ?: [];

        if (count($words) >= 2) {
            return mb_strtoupper(mb_substr($words[0], 0, 1).mb_substr($words[1], 0, 1));
        }

        return mb_strtoupper(mb_substr($name, 0, 2));
    }

    public function getBrandSubtitle(): ?string
    {
        return $this->brandSubtitle;
    }

    public function getLoginEyebrow(): string
    {
        return $this->loginEyebrow ?? 'Workspace';
    }

    public function getLoginHeadline(): string
    {
        return $this->loginHeadline ?? 'Your operations control center in one dashboard.';
    }

    public function getLoginDescription(): string
    {
        return $this->loginDescription ?? 'Manage resources, users, transactions, and system settings cleanly, quickly, and securely.';
    }

    public function getLoginCardEyebrow(): string
    {
        return $this->loginCardEyebrow ?? 'Account Access';
    }

    public function getLoginFooterNote(): string
    {
        return $this->loginFooterNote ?? 'Sessions are protected by encrypted authentication and login rate limiting.';
    }

    public function getLoginAsideFooterNote(): string
    {
        return $this->loginAsideFooterNote ?? 'Secure Access';
    }

    /**
     * @return array<int, array{title: string, description: string}>
     */
    public function getLoginHighlights(): array
    {
        if ($this->loginHighlights !== []) {
            return $this->loginHighlights;
        }

        return [
            ['title' => 'Centralized Management', 'description' => 'Manage all resources and operations from a unified panel.'],
            ['title' => 'Fast Navigation', 'description' => 'Compact collapsible sidebar, Ctrl+K global search, and focused workflows.'],
            ['title' => 'Built-in Security', 'description' => 'Protected by encrypted sessions and role-based access control.'],
        ];
    }

    public function getBackHomeUrl(): ?string
    {
        return $this->backHomeUrl;
    }

    public function getBackHomeLabel(): string
    {
        return $this->backHomeLabel;
    }

    public function register(Panel $panel): void
    {
        if (! $panel->hasCustomFontFamily()) {
            $panel->font('Plus Jakarta Sans');
        }

        $existingColors = $panel->getColors();
        $defaultColors = [];

        if (! array_key_exists('primary', $existingColors)) {
            $defaultColors['primary'] = Color::Blue;
        }

        if (! array_key_exists('gray', $existingColors)) {
            $defaultColors['gray'] = Color::Stone;
        }

        if ($defaultColors !== []) {
            $panel->colors($defaultColors);
        }

        if ($this->sidebarWidth !== null) {
            $panel->sidebarWidth($this->sidebarWidth);
        } elseif ($panel->getSidebarWidth() === '20rem') {
            $panel->sidebarWidth('16.5rem');
        }

        $panel->sidebarCollapsibleOnDesktop();

        if ($panel->getGlobalSearchKeyBindings() === []) {
            $panel->globalSearchKeyBindings(['command+k', 'ctrl+k']);
        }

        if ($this->fullContentWidth && ($panel->getMaxContentWidth() === null)) {
            $panel->maxContentWidth(Width::Full);
        }

        if ($this->useBrandLogos) {
            $shouldRegisterStudioBrandLogo = $this->brandLogo !== null || ! $this->panelHasBrandLogo($panel);

            if ($shouldRegisterStudioBrandLogo) {
                $panel->brandLogo(fn (): View => view('filament-studio-theme::brand-logo', [
                    'brandName' => $this->resolveBrandName($panel),
                    'brandSubtitle' => $this->brandSubtitle,
                    'brandLogo' => $this->resolveBrandLogo(),
                ]));

                if ($panel->getBrandLogoHeight() === null) {
                    $panel->brandLogoHeight('2rem');
                }
            }

            $panel->renderHook(
                PanelsRenderHook::SIDEBAR_LOGO_BEFORE,
                function () use ($panel): View {
                    $hasPanelCustomBrandLogo = $this->getPanelCustomBrandLogo($panel) !== null;

                    return view('filament-studio-theme::brand-logo-collapsed', [
                        'brandName' => $this->resolveBrandName($panel),
                        'brandLogo' => $this->resolveCollapsedBrandLogo(),
                        'brandInitials' => $this->resolveBrandInitials($panel),
                        'useMonogram' => $this->collapsedBrandLogo === null
                            && $this->brandLogo === null
                            && $hasPanelCustomBrandLogo,
                    ]);
                },
            );
        }

        if ($this->studioLoginPage === true) {
            $panel->login(StudioLogin::class);
        } elseif (is_string($this->studioLoginPage)) {
            $panel->login($this->studioLoginPage);
        }

        $panel->renderHook(
            PanelsRenderHook::USER_MENU_BEFORE,
            fn (): View => view('filament-studio-theme::user-menu-meta'),
        );

        $customCssVariables = $this->buildCustomCssVariables();

        if ($customCssVariables !== '') {
            $panel->renderHook(
                PanelsRenderHook::HEAD_END,
                fn (): HtmlString => new HtmlString("<style>:root {{$customCssVariables}}</style>"),
            );
        }
    }

    /**
     * Check whether the user configured brandLogo() directly on the Panel
     * without prematurely evaluating a Closure during panel registration.
     */
    protected function panelHasBrandLogo(Panel $panel): bool
    {
        try {
            $property = new ReflectionProperty($panel, 'brandLogo');

            return $property->getValue($panel) !== null;
        } catch (ReflectionException) {
            return $panel->getBrandLogo() !== null;
        }
    }

    public function boot(Panel $panel): void
    {
        if ($this->useDoubleChevronIcons) {
            FilamentIcon::register([
                PanelsIconAlias::SIDEBAR_COLLAPSE_BUTTON => 'heroicon-o-chevron-double-left',
                PanelsIconAlias::SIDEBAR_COLLAPSE_BUTTON_RTL => 'heroicon-o-chevron-double-right',
                PanelsIconAlias::SIDEBAR_EXPAND_BUTTON => 'heroicon-o-chevron-double-right',
                PanelsIconAlias::SIDEBAR_EXPAND_BUTTON_RTL => 'heroicon-o-chevron-double-left',
            ]);
        }
    }

    protected function buildCustomCssVariables(): string
    {
        $vars = [];

        if (filled($this->sidebarBackground)) {
            $vars['--sc-sidebar'] = $this->sidebarBackground;
        }

        if (filled($this->topbarBackground)) {
            $vars['--sc-topbar-bg'] = $this->topbarBackground;
        }

        if (filled($this->contentBackground)) {
            $vars['--sc-canvas'] = $this->contentBackground;
        }

        if (filled($this->sidebarActiveBg)) {
            $vars['--sc-sidebar-active-bg'] = $this->sidebarActiveBg;
            $vars['--sc-sidebar-collapsed-active-bg'] = $this->sidebarActiveBg;
        }

        if (filled($this->sidebarActiveBorder)) {
            $vars['--sc-sidebar-active-border'] = $this->sidebarActiveBorder;
            $vars['--sc-sidebar-collapsed-active-border'] = $this->sidebarActiveBorder;
        }

        if (filled($this->sidebarActiveIcon)) {
            $vars['--sc-sidebar-active-icon'] = $this->sidebarActiveIcon;
        }

        if (filled($this->sidebarActiveText)) {
            $vars['--sc-sidebar-active-text'] = $this->sidebarActiveText;
        }

        if (filled($this->accentColor)) {
            $vars['--sc-cobalt'] = $this->accentColor;
        }

        if (filled($this->accentHoverColor)) {
            $vars['--sc-cobalt-hover'] = $this->accentHoverColor;
        }

        if ($vars === []) {
            return '';
        }

        $declarations = [];

        foreach ($vars as $name => $value) {
            $declarations[] = "{$name}: {$value};";
        }

        return implode(' ', $declarations);
    }
}
