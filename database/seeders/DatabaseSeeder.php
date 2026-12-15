<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Domain\Platform\Actions\CreateFarm;
use App\Domain\Platform\Actions\EnsureRoleTemplates;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        app(EnsureRoleTemplates::class)();

        if (! app()->environment('local')) {
            return;
        }

        // Local development accounts only (password = "password", see UserFactory).
        User::factory()->platformAdmin()->create([
            'name' => 'Platform Admin',
            'username' => 'admin',
            'email' => 'admin@rfm.test',
        ]);

        $owner = User::factory()->create([
            'name' => 'Demo Farm Owner',
            'username' => 'owner',
            'email' => 'owner@rfm.test',
            'phone' => '01000000000',
        ]);

        app(CreateFarm::class)($owner, [
            'name' => 'مزرعة تجريبية',
            'timezone' => 'Africa/Cairo',
            'currency' => 'EGP',
            'locale' => 'ar',
        ]);
    }
}
