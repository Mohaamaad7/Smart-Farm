<?php

declare(strict_types=1);

use App\Models\User;

it('persists the chosen locale on the user', function (): void {
    $user = User::factory()->create(['locale' => 'ar']);

    $this->actingAs($user)->from('/app')->get('/locale/en')->assertRedirect('/app');

    expect($user->fresh()->locale)->toBe('en');
});

it('rejects unsupported locales', function (): void {
    $this->get('/locale/xx')->assertNotFound();
});

it('renders the panel in English LTR after switching', function (): void {
    $user = User::factory()->create(['locale' => 'en']);

    $this->actingAs($user)->get('/app/new')
        ->assertSuccessful()
        ->assertSee('lang="en"', escape: false)
        ->assertSee('dir="ltr"', escape: false);
});
