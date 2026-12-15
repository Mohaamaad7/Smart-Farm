<?php

declare(strict_types=1);

namespace App\Filament\App\Pages\Tenancy;

use App\Domain\Platform\Actions\CreateFarm;
use App\Models\User;
use Filament\Pages\Tenancy\RegisterTenant;
use Filament\Schemas\Schema;
use Illuminate\Database\Eloquent\Model;

class RegisterFarm extends RegisterTenant
{
    public static function getLabel(): string
    {
        return __('farm.register.title');
    }

    public function form(Schema $schema): Schema
    {
        return $schema->components(FarmFormSchema::components());
    }

    /**
     * @param  array<string, mixed>  $data
     */
    protected function handleRegistration(array $data): Model
    {
        $user = auth()->user();
        assert($user instanceof User);

        return app(CreateFarm::class)($user, [
            'name' => (string) $data['name'],
            'timezone' => (string) $data['timezone'],
            'currency' => (string) $data['currency'],
            'locale' => (string) $data['locale'],
            'location' => isset($data['location']) ? (string) $data['location'] : null,
        ]);
    }
}
