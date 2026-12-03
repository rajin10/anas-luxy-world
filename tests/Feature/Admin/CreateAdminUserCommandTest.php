<?php

use App\Models\User;
use Database\Seeders\AdminSeeder;
use Illuminate\Support\Facades\Hash;

beforeEach(function () {
    $this->mockConsoleOutput = true;
});

it('creates an Admin with an interactively entered password', function () {
    $password = 'SecureTestPass!2026';

    $command = $this->artisan('admin:create');
    $command->expectsQuestion('Admin name', 'Site Owner');
    $command->expectsQuestion('Admin username', 'site-owner');
    $command->expectsQuestion('Admin email', 'owner@example.test');
    $command->expectsQuestion('Admin phone', '01711111111');
    $command->expectsQuestion('Admin password (minimum 12 characters)', $password);
    $command->expectsQuestion('Confirm admin password', $password);
    $command->expectsOutputToContain('Admin account created.');
    $command->assertExitCode(0)->run();

    $admin = User::where('email', 'owner@example.test')->firstOrFail();

    expect($admin->isAdmin())->toBeTrue()
        ->and((bool) $admin->status)->toBeTrue()
        ->and((bool) $admin->is_approved)->toBeTrue()
        ->and(Hash::check($password, $admin->password))->toBeTrue();
});

it('rejects mismatched password confirmation without creating an account', function () {
    $command = $this->artisan('admin:create');
    $command->expectsQuestion('Admin name', 'Site Owner');
    $command->expectsQuestion('Admin username', 'site-owner');
    $command->expectsQuestion('Admin email', 'owner@example.test');
    $command->expectsQuestion('Admin phone', '01711111111');
    $command->expectsQuestion('Admin password (minimum 12 characters)', 'SecureTestPass!2026');
    $command->expectsQuestion('Confirm admin password', 'DifferentSecurePass!2026');
    $command->assertExitCode(1)->run();

    expect(User::count())->toBe(0);
});

it('does not seed a fixed default Admin account', function () {
    expect(fn () => $this->seed(AdminSeeder::class))
        ->toThrow(LogicException::class, 'AdminSeeder is disabled');
});
