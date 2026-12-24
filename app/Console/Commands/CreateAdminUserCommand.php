<?php

namespace App\Console\Commands;

use App\Models\User;
use App\UserRole;
use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Validator;

#[Signature('admin:create {--name=} {--email=} {--password=} {--current-email=}')]
#[Description('Create or update an administrator account')]
class CreateAdminUserCommand extends Command
{
    public function handle(): int
    {
        $name = $this->option('name') ?: $this->ask('Name', 'Administrator');
        $email = $this->option('email') ?: $this->ask('Email');
        $password = $this->option('password') ?: $this->secret('Password');
        $currentEmail = $this->option('current-email');

        $validator = Validator::make(
            [
                'name' => $name,
                'email' => $email,
                'password' => $password,
                'current_email' => $currentEmail,
            ],
            [
                'name' => ['required', 'string', 'max:255'],
                'email' => ['required', 'email'],
                'password' => ['required', 'string', 'min:12'],
                'current_email' => ['nullable', 'email'],
            ],
        );

        if ($validator->fails()) {
            foreach ($validator->errors()->all() as $error) {
                $this->error($error);
            }

            return self::FAILURE;
        }

        $admin = $currentEmail
            ? User::query()->where('email', $currentEmail)->first()
            : User::query()->where('email', $email)->first();

        if ($currentEmail && ! $admin) {
            $this->error("No administrator found for {$currentEmail}.");

            return self::FAILURE;
        }

        if ($admin && $admin->email !== $email && User::query()->where('email', $email)->exists()) {
            $this->error("Another account already uses {$email}.");

            return self::FAILURE;
        }

        if ($admin) {
            $admin->fill([
                'name' => $name,
                'email' => $email,
                'password' => $password,
                'role' => UserRole::Admin,
            ]);
        } else {
            $admin = new User([
                'name' => $name,
                'email' => $email,
                'password' => $password,
                'role' => UserRole::Admin,
            ]);
        }

        $admin->forceFill(['email_verified_at' => now()])->save();

        $this->info("Administrator {$email} is ready.");

        return self::SUCCESS;
    }
}
