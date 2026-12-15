<?php

declare(strict_types=1);

use App\Domain\Platform\Actions\CreateFarm;
use App\Filament\App\Pages\Tenancy\RegisterFarm;
use App\Models\Farm;
use App\Models\User;
use Filament\Facades\Filament;

use function Pest\Livewire\livewire;

it('creates account, farm, owner membership and farm-scoped owner role', function (): void {
    $user = User::factory()->create();

    $farm = app(CreateFarm::class)($user, [
        'name' => 'Test Farm',
        'timezone' => 'Africa/Cairo',
        'currency' => 'EGP',
        'locale' => 'ar',
    ]);

    expect($farm->account->owner_id)->toBe($user->id)
        ->and($farm->members()->wherePivot('is_owner', true)->pluck('users.id')->all())->toBe([$user->id]);

    setPermissionsTeamId($farm->id);
    expect($user->fresh()->hasRole('owner'))->toBeTrue();

    $otherFarm = Farm::factory()->create();
    setPermissionsTeamId($otherFarm->id);
    expect($user->fresh()->hasRole('owner'))->toBeFalse();
});

it('registers a farm through the Filament tenant registration page', function (): void {
    $user = User::factory()->create();
    Filament::setCurrentPanel('app');

    $this->actingAs($user);

    livewire(RegisterFarm::class)
        ->fillForm([
            'name' => 'مزرعة تجريبية',
            'timezone' => 'Africa/Cairo',
            'currency' => 'EGP',
            'locale' => 'ar',
        ])
        ->call('register')
        ->assertHasNoFormErrors();

    expect($user->farms()->pluck('name')->all())->toBe(['مزرعة تجريبية']);
});
