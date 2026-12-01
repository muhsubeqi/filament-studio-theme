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
use Illuminate\Contracts\View\View;
use Illuminate\Support\HtmlString;
use Muhsubeqi\FilamentStudioTheme\Auth\StudioLogin;

class StudioThemePlugin implements Plugin
{
    protected string|Closure|null $brandName = null;

    protected string $brandSubtitle = 'Admin Studio';

    protected string $sidebarWidth = '16.5rem';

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

    public function brandName(string|Closure $name): static
    {
        $this->brandName = $name;

        return $this;
    }

    public function brandSubtitle(string $subtitle): static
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
    ): static {
        $this->loginEyebrow = $eyebrow;
        $this->loginHeadline = $headline;
        $this->loginDescription = $description;
        $this->loginHighlights = $highlights;
        $this->loginCardEyebrow = $cardEyebrow;
        $this->loginFooterNote = $footerNote;

        return $this;
    }

    public function backHomeUrl(?string $url, string $label = 'Back to Home'): static
    {
        $this->backHomeUrl = $url;
        $this->backHomeLabel = $label;

        return $this;
    }

    public function resolveBrandName(): string
    {
        if ($this->brandName instanceof Closure) {
            return (string) ($this->brandName)();
        }

        return $this->brandName ?? (string) config('app.name', 'Laravel');
    }

    public function getBrandSubtitle(): string
    {
        return $this->brandSubtitle;
    }

    public function getLoginEyebrow(): string
    {
        return $this->loginEyebrow ?? 'Admin Workspace';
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
        return $this->loginCardEyebrow ?? 'Administrator Portal';
    }

    public function getLoginFooterNote(): string
    {
        return $this->loginFooterNote ?? 'Admin sessions are protected by encrypted authentication and login rate limiting.';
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

    public function getBackHomeUrl(): string
    {
        return $this->backHomeUrl ?? url('/');
    }

    public function getBackHomeLabel(): string
    {
        return $this->backHomeLabel;
    }

    public function register(Panel $panel): void
    {
        $panel
            ->font('Plus Jakarta Sans')
            ->colors([
                'primary' => Color::Blue,
                'gray' => Color::Stone,
            ])
            ->sidebarWidth($this->sidebarWidth)
            ->sidebarCollapsibleOnDesktop()
            ->globalSearchKeyBindings(['command+k', 'ctrl+k']);

        if ($this->fullContentWidth) {
            $panel->maxContentWidth(Width::Full);
        }

        if ($this->useBrandLogos) {
            $panel
                ->brandLogo(fn (): View => view('filament-studio-theme::brand-logo', [
                    'brandName' => $this->resolveBrandName(),
                    'brandSubtitle' => $this->brandSubtitle,
                ]))
                ->brandLogoHeight('2rem')
                ->renderHook(
                    PanelsRenderHook::SIDEBAR_LOGO_BEFORE,
                    fn (): View => view('filament-studio-theme::brand-logo-collapsed', [
                        'brandName' => $this->resolveBrandName(),
                    ]),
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
