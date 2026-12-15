<?php

declare(strict_types=1);

use App\Models\Farm;
use App\Models\User;

it('redirects guests from the farm panel to its login', function (): void {
    $this->get('/app')->assertRedirect('/app/login');
});

it('redirects the site root to the farm panel', function (): void {
    $this->get('/')->assertRedirect('/app');
});

it('renders the login page in Arabic RTL by default', function (): void {
    config(['rfm.default_locale' => 'ar']);

    $this->get('/app/login')
        ->assertSuccessful()
        ->assertSee('lang="ar"', escape: false)
        ->assertSee('dir="rtl"', escape: false);
});

it('lets a member open the dashboard of their farm', function (): void {
    $user = User::factory()->create();
    $farm = Farm::factory()->withMember($user)->create();

    $this->actingAs($user)->get("/app/{$farm->slug}")->assertSuccessful();
});

it('blocks a user from another farm dashboard', function (): void {
    $user = User::factory()->create();
    Farm::factory()->withMember($user)->create();
    $foreignFarm = Farm::factory()->create();

    $this->actingAs($user)->get("/app/{$foreignFarm->slug}")->assertNotFound();
});

it('sends a user without farms to the farm registration page', function (): void {
    $user = User::factory()->create();

    $this->actingAs($user)->get('/app')->assertRedirect('/app/new');
});

it('forbids the platform panel to regular users', function (): void {
    $this->actingAs(User::factory()->create())->get('/admin')->assertForbidden();
});

it('opens the platform panel for platform admins', function (): void {
    $this->actingAs(User::factory()->platformAdmin()->create())->get('/admin')->assertSuccessful();
});
