<?php

declare(strict_types=1);

namespace App\Filament\App\Pages\Tenancy;

use Filament\Pages\Tenancy\EditTenantProfile;
use Filament\Schemas\Schema;

class EditFarmProfile extends EditTenantProfile
{
    public static function getLabel(): string
    {
        return __('farm.profile.title');
    }

    public function form(Schema $schema): Schema
    {
        return $schema->components(FarmFormSchema::components());
    }
}
