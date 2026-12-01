<?php

namespace Muhsubeqi\FilamentStudioTheme\Auth;

use Filament\Actions\Action;
use Filament\Auth\Pages\Login;
use Filament\Forms\Components\Checkbox;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Component;
use Filament\Support\Components\Attributes\Unexposed;
use Filament\Support\Enums\Size;
use Illuminate\Contracts\Support\Htmlable;
use Muhsubeqi\FilamentStudioTheme\StudioThemePlugin;

class StudioLogin extends Login
{
    protected string $view = 'filament-studio-theme::auth.studio-login';

    protected static string $layout = 'filament-studio-theme::layouts.studio-auth';

    #[Unexposed]
    public function getTitle(): string|Htmlable
    {
        return 'Admin Sign In';
    }

    #[Unexposed]
    public function getHeading(): string|Htmlable|null
    {
        if (filled($this->userUndertakingMultiFactorAuthentication)) {
            return parent::getHeading();
        }

        return 'Sign in to Admin Panel';
    }

    #[Unexposed]
    public function getSubheading(): string|Htmlable|null
    {
        if (filled($this->userUndertakingMultiFactorAuthentication)) {
            return parent::getSubheading();
        }

        return 'Enter your administrator credentials to continue.';
    }

    #[Unexposed]
    public function getPlugin(): StudioThemePlugin
    {
        return StudioThemePlugin::get();
    }

    protected function getEmailFormComponent(): Component
    {
        return TextInput::make('email')
            ->label('Email Address')
            ->placeholder('admin@example.com')
            ->email()
            ->required()
            ->autocomplete('username')
            ->autofocus();
    }

    protected function getPasswordFormComponent(): Component
    {
        return TextInput::make('password')
            ->label('Password')
            ->placeholder('Enter your password')
            ->password()
            ->revealable(filament()->arePasswordsRevealable())
            ->autocomplete('current-password')
            ->required();
    }

    protected function getRememberFormComponent(): Component
    {
        return Checkbox::make('remember')
            ->label('Keep me signed in');
    }

    protected function getAuthenticateFormAction(): Action
    {
        return Action::make('authenticate')
            ->label('Sign in')
            ->submit('authenticate')
            ->size(Size::Large);
    }
}
