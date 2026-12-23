<?php

namespace Database\Seeders;

use App\Models\User;
use App\UserRole;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            MantraSeeder::class,
            SettingSeeder::class,
            DemoContentSeeder::class,
        ]);

        User::query()->updateOrCreate(
            ['email' => 'admin@dedicatethemerit.org'],
            [
                'name' => 'Administrator',
                'password' => 'ChangeMeNow!234',
                'role' => UserRole::Admin,
                'email_verified_at' => now(),
            ],
        );
    }
}
