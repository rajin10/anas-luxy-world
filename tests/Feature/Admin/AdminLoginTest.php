<?php

use App\Models\Role;
use App\Models\User;
use Database\Seeders\RoleSeeder;
use Illuminate\Support\Facades\Hash;

beforeEach(function () {
    $this->seed(RoleSeeder::class);
});

it('allows admins to sign in with email, username, or phone', function (string $identifierField) {
    $admin = User::factory()->create([
        'role_id' => Role::where('slug', 'admin')->value('id'),
        'email' => 'admin@example.test',
        'username' => 'site-admin',
        'phone' => '01700000000',
        'password' => Hash::make('test-password'),
        'status' => true,
        'is_approved' => true,
    ]);

    $this->from('/admin/login')
        ->post(route('super.login'), [
            'username' => $admin->{$identifierField},
            'password' => 'test-password',
        ])
        ->assertRedirect('/admin/dashboard');

    $this->assertAuthenticatedAs($admin);
})->with(['email', 'username', 'phone']);

it('does not authenticate a non-admin through the admin login form', function () {
    $user = User::factory()->create([
        'email' => 'customer@example.test',
        'password' => Hash::make('test-password'),
        'status' => true,
        'is_approved' => true,
    ]);

    $this->from('/admin/login')
        ->post(route('super.login'), [
            'username' => $user->email,
            'password' => 'test-password',
        ])
        ->assertRedirect('/admin/login')
        ->assertSessionHasErrors('username');

    $this->assertGuest('web');
});

it('does not authenticate an inactive admin', function () {
    $admin = User::factory()->create([
        'role_id' => Role::where('slug', 'admin')->value('id'),
        'email' => 'inactive-admin@example.test',
        'password' => Hash::make('test-password'),
        'status' => false,
        'is_approved' => true,
    ]);

    $this->from('/admin/login')
        ->post(route('super.login'), [
            'username' => $admin->email,
            'password' => 'test-password',
        ])
        ->assertRedirect('/admin/login')
        ->assertSessionHasErrors('username');

    $this->assertGuest('web');
});

it('allows a signed-in customer to switch to an admin account', function () {
    $customer = User::factory()->create();
    $admin = User::factory()->create([
        'role_id' => Role::where('slug', 'admin')->value('id'),
        'email' => 'admin@example.test',
        'password' => Hash::make('test-password'),
        'status' => true,
        'is_approved' => true,
    ]);

    $this->actingAs($customer)
        ->from('/admin/login')
        ->post(route('super.login'), [
            'username' => $admin->email,
            'password' => 'test-password',
        ])
        ->assertRedirect('/admin/dashboard');

    $this->assertAuthenticatedAs($admin);
});

it('redirects authenticated non-admins to the admin login page', function () {
    $this->actingAs(User::factory()->create())
        ->get('/admin/dashboard')
        ->assertRedirect(route('adminLogin'));
});

it('redirects guests from admin pages to the admin login page', function () {
    $this->get('/admin/dashboard')
        ->assertRedirect(route('adminLogin'));
});
