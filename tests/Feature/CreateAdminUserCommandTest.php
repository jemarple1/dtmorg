<?php

namespace Tests\Feature;

use App\Models\User;
use App\UserRole;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class CreateAdminUserCommandTest extends TestCase
{
    public function test_admin_create_updates_an_existing_administrator_email_and_password(): void
    {
        $admin = User::factory()->admin()->create([
            'email' => 'old-admin@example.com',
            'password' => 'OldPassword!234',
        ]);

        $this->artisan('admin:create', [
            '--name' => 'Administrator',
            '--current-email' => 'old-admin@example.com',
            '--email' => 'new-admin@example.com',
            '--password' => 'NewPassword!234',
        ])->assertSuccessful();

        $admin->refresh();

        $this->assertSame('new-admin@example.com', $admin->email);
        $this->assertSame(UserRole::Admin, $admin->role);
        $this->assertTrue(Hash::check('NewPassword!234', $admin->password));
        $this->assertDatabaseMissing('users', ['email' => 'old-admin@example.com']);
    }
}
