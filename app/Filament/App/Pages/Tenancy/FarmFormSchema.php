<?php

declare(strict_types=1);

namespace App\Filament\App\Pages\Tenancy;

use DateTimeZone;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Component;

/**
 * Farm identity & localisation fields shared by registration and profile pages.
 */
final class FarmFormSchema
{
    /**
     * @return list<Component>
     */
    public static function components(): array
    {
        $timezones = DateTimeZone::listIdentifiers();
        $currencies = (array) config('rfm.currencies');
        $locales = collect((array) config('rfm.locales'))->map(fn (array $m): string => $m['native'])->all();

        return [
            TextInput::make('name')
                ->label(__('farm.fields.name'))
                ->required()
                ->maxLength(150),
            TextInput::make('location')
                ->label(__('farm.fields.location'))
                ->maxLength(255),
            Select::make('timezone')
                ->label(__('farm.fields.timezone'))
                ->options(array_combine($timezones, $timezones))
                ->default(config('rfm.default_timezone'))
                ->searchable()
                ->required(),
            Select::make('currency')
                ->label(__('farm.fields.currency'))
                ->options(array_combine($currencies, $currencies))
                ->default('EGP')
                ->required(),
            Select::make('locale')
                ->label(__('farm.fields.locale'))
                ->options($locales)
                ->default(config('rfm.default_locale'))
                ->required(),
        ];
    }
}
