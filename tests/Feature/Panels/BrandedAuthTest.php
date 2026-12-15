<?php

declare(strict_types=1);

it('renders the branded split login with the create-account prompt on the farm panel', function (): void {
    $this->get('/app/login')
        ->assertSuccessful()
        ->assertSee('rfm-auth', escape: false)
        ->assertSee(__('brand.login.heading'))
        ->assertSee(__('brand.product'))
        ->assertSee(__('brand.login.register'))
        ->assertSee(route('locale.switch', 'en'), escape: false);
});

it('does not offer self-registration on the platform panel login', function (): void {
    $this->get('/admin/login')
        ->assertSuccessful()
        ->assertSee('rfm-auth', escape: false)
        ->assertDontSee(__('brand.login.register'));
});

it('uses the branded layout for registration with a sign-in prompt', function (): void {
    $this->get('/app/register')
        ->assertSuccessful()
        ->assertSee(__('brand.register.heading'))
        ->assertSee(__('brand.register.have_account'));
});

it('does not load fonts from an external CDN', function (): void {
    $this->get('/app/login')->assertDontSee('fonts.bunny.net', escape: false);
});
