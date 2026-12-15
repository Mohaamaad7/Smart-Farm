<?php

declare(strict_types=1);

namespace Database\Factories;

use App\Models\Account;
use App\Models\Farm;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Farm>
 */
class FarmFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'account_id' => Account::factory(),
            'name' => fake()->company(),
            'slug' => Str::lower(Str::random(10)),
            'country_code' => 'EG',
            'timezone' => 'Africa/Cairo',
            'currency' => 'EGP',
            'locale' => 'ar',
        ];
    }

    public function withMember(User $user, bool $owner = true): static
    {
        return $this->afterCreating(fn (Farm $farm) => $farm->members()->attach($user, ['is_owner' => $owner]));
    }
}
