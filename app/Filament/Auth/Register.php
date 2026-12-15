<?php

declare(strict_types=1);

namespace App\Filament\Auth;

use App\Models\User;
use Filament\Auth\Pages\Register as BaseRegister;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Component;
use Filament\Schemas\Schema;
use Illuminate\Contracts\Support\Htmlable;
use Illuminate\Support\HtmlString;

/**
 * Branded self-service sign-up for farm owners. Collects a username (primary login)
 * and an email (required here for password recovery and billing; workers added later
 * by the owner may have username/phone only).
 */
class Register extends BaseRegister
{
    protected static string $layout = 'filament.auth.layout';

    public function hasLogo(): bool
    {
        return false;
    }

    public function getHeading(): string|Htmlable|null
    {
        return __('brand.register.heading');
    }

    public function getSubheading(): string|Htmlable|null
    {
        return __('brand.register.subheading');
    }

    public function form(Schema $schema): Schema
    {
        return $schema->components([
            $this->getNameFormComponent(),
            $this->getUsernameFormComponent(),
            $this->getEmailFormComponent(),
            $this->getPasswordFormComponent(),
            $this->getPasswordConfirmationFormComponent(),
        ]);
    }

    protected function getUsernameFormComponent(): Component
    {
        return TextInput::make('username')
            ->label(__('brand.register.username'))
            // <bdi> isolates the Latin example so it never reorders inside Arabic text.
            ->helperText(new HtmlString(str_replace(
                '%EX%',
                '<bdi dir="ltr">ahmed.farm</bdi>',
                e(__('brand.register.username_help', ['example' => '%EX%'])),
            )))
            ->prefix('@')
            ->required()
            ->minLength(3)
            ->maxLength(30)
            ->regex('/^[a-zA-Z][a-zA-Z0-9._-]{2,29}$/')
            ->unique(User::class, 'username')
            ->dehydrateStateUsing(fn (string $state): string => mb_strtolower(trim($state)))
            ->autocomplete('username');
    }
}
