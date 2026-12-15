<?php

declare(strict_types=1);

use App\Filament\Auth\Login;
use App\Filament\Auth\Register;
use App\Models\Farm;
use App\Models\User;
use Filament\Facades\Filament;

use function Pest\Livewire\livewire;

beforeEach(function (): void {
    Filament::setCurrentPanel('app');

    $this->user = User::factory()->create([
        'username' => 'Ahmed.Farm',
        'email' => 'Ahmed@Example.com',
        'phone' => '+20 100 123 4567',
        'password' => 'secret-pass-123',
    ]);
    Farm::factory()->withMember($this->user)->create();
});

it('signs in with username, email or mobile in any format', function (string $login): void {
    livewire(Login::class)
        ->fillForm(['login' => $login, 'password' => 'secret-pass-123'])
        ->call('authenticate')
        ->assertHasNoFormErrors();

    $this->assertAuthenticatedAs($this->user);
})->with([
    'username (mixed case)' => 'AHMED.farm',
    'email (mixed case)' => 'ahmed@example.COM',
    'mobile with spaces' => '+20 100 123 4567',
    'mobile in arabic digits' => '+٢٠١٠٠١٢٣٤٥٦٧',
]);

it('rejects a wrong password with the error on the login field', function (): void {
    livewire(Login::class)
        ->fillForm(['login' => 'ahmed.farm', 'password' => 'nope'])
        ->call('authenticate')
        ->assertHasFormErrors(['login']);

    $this->assertGuest();
});

it('registers with a unique, normalised username', function (): void {
    livewire(Register::class)
        ->fillForm([
            'name' => 'مالك جديد',
            'username' => 'New.Owner',
            'email' => 'new@example.com',
            'password' => 'Str0ng-Passw0rd!',
            'passwordConfirmation' => 'Str0ng-Passw0rd!',
        ])
        ->call('register')
        ->assertHasNoFormErrors();

    expect(User::where('username', 'new.owner')->exists())->toBeTrue();
});

it('refuses a duplicate username', function (): void {
    livewire(Register::class)
        ->fillForm([
            'name' => 'مكرر',
            'username' => 'ahmed.farm',
            'email' => 'dup@example.com',
            'password' => 'Str0ng-Passw0rd!',
            'passwordConfirmation' => 'Str0ng-Passw0rd!',
        ])
        ->call('register')
        ->assertHasFormErrors(['username' => 'unique']);
});
