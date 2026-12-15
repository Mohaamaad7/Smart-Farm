<?php

declare(strict_types=1);

namespace App\Domain\Platform\Actions;

use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;

/**
 * Makes sure the global role templates (farm_id = null) from config('rfm.roles') exist.
 * Global roles are usable inside every farm (spatie teams).
 */
final class EnsureRoleTemplates
{
    public function __invoke(): void
    {
        $teamKey = (string) config('permission.column_names.team_foreign_key', 'farm_id');

        foreach ((array) config('rfm.roles') as $name) {
            Role::query()->firstOrCreate([
                'name' => $name,
                'guard_name' => 'web',
                $teamKey => null,
            ]);
        }

        app(PermissionRegistrar::class)->forgetCachedPermissions();
    }
}
