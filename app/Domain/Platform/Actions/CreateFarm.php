<?php

declare(strict_types=1);

namespace App\Domain\Platform\Actions;

use App\Models\Account;
use App\Models\Farm;
use App\Models\User;
use Illuminate\Support\Facades\DB;

/**
 * Onboards a new farm for a user in one transaction:
 * account (owned by the user) → farm → owner membership → "owner" role scoped to the farm.
 *
 * Used by the Filament tenant registration page today, and by the API later (API-first).
 */
final class CreateFarm
{
    public function __construct(private readonly EnsureRoleTemplates $ensureRoles) {}

    /**
     * @param  array{name: string, timezone?: string, currency?: string, locale?: string, location?: string|null}  $data
     */
    public function __invoke(User $owner, array $data, ?Account $account = null): Farm
    {
        return DB::transaction(function () use ($owner, $data, $account): Farm {
            $account ??= Account::create([
                'name' => $data['name'],
                'owner_id' => $owner->getKey(),
            ]);

            $farm = $account->farms()->create([
                'name' => $data['name'],
                'timezone' => $data['timezone'] ?? config('rfm.default_timezone'),
                'currency' => $data['currency'] ?? 'EGP',
                'locale' => $data['locale'] ?? config('rfm.default_locale'),
                'country_code' => config('rfm.default_country'),
                'location' => $data['location'] ?? null,
            ]);

            $farm->members()->attach($owner, ['is_owner' => true]);

            ($this->ensureRoles)();

            $previousTeam = getPermissionsTeamId();
            setPermissionsTeamId($farm->getKey());
            $owner->unsetRelation('roles')->assignRole('owner');
            setPermissionsTeamId($previousTeam);

            return $farm;
        });
    }
}
