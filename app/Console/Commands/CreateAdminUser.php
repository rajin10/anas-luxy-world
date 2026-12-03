<?php

namespace App\Console\Commands;

use App\Models\Role;
use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rules\Password;

class CreateAdminUser extends Command
{
    protected $signature = 'admin:create';

    protected $description = 'Create an active Admin account using private password prompts';

    public function handle(): int
    {
        $account = [
            'name' => trim((string) $this->ask('Admin name')),
            'username' => trim((string) $this->ask('Admin username')),
            'email' => strtolower(trim((string) $this->ask('Admin email'))),
            'phone' => trim((string) $this->ask('Admin phone')),
        ];

        $validator = Validator::make($account, [
            'name' => ['required', 'string', 'max:50'],
            'username' => ['required', 'string', 'max:25', 'alpha_dash', 'unique:users,username'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'phone' => ['required', 'string', 'max:30', 'unique:users,phone'],
        ]);

        if ($validator->fails()) {
            foreach ($validator->errors()->all() as $error) {
                $this->components->error($error);
            }

            return self::FAILURE;
        }

        $password = (string) $this->secret('Admin password (minimum 12 characters)');
        $confirmation = (string) $this->secret('Confirm admin password');

        if (! Password::min(12)->passes('password', $password)) {
            $this->components->error('The password must be at least 12 characters.');

            return self::FAILURE;
        }

        if (! hash_equals($password, $confirmation)) {
            $this->components->error('The password confirmation does not match.');

            return self::FAILURE;
        }

        $adminRole = Role::query()->where('slug', 'admin')->first();

        if (! $adminRole) {
            $adminRole = new Role;
            $adminRole->name = 'Admin';
            $adminRole->slug = 'admin';
            $adminRole->save();
        }

        User::query()->create([
            ...$account,
            'role_id' => $adminRole->id,
            'refer' => 0,
            'password' => Hash::make($password),
            'is_approved' => true,
            'status' => true,
            'joining_date' => now()->toDateString(),
            'joining_month' => now()->format('F'),
            'joining_year' => now()->year,
        ]);

        $this->components->info('Admin account created.');

        return self::SUCCESS;
    }
}
