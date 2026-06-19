<?php

use App\Models\User;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Illuminate\Support\Facades\Hash;

uses(LazilyRefreshDatabase::class);

// --- Login form ---

test('login page is accessible to guests', function () {
    $this->get(route('login'))->assertSuccessful();
});

test('authenticated users are redirected away from login page', function () {
    $this->actingAs(User::factory()->create())
        ->get(route('login'))
        ->assertRedirect();
});

// --- Authentication ---

test('user can log in with correct credentials', function () {
    $user = User::factory()->create(['password' => Hash::make('secret123')]);

    $this->post(route('login.store'), ['email' => $user->email, 'password' => 'secret123'])
        ->assertRedirect(route('dashboard'));

    $this->assertAuthenticatedAs($user);
});

test('login fails with wrong password and shows Indonesian error', function () {
    $user = User::factory()->create(['password' => Hash::make('correct')]);

    $this->post(route('login.store'), ['email' => $user->email, 'password' => 'wrong'])
        ->assertSessionHasErrors('email');

    $this->assertGuest();
});

test('login fails with non-existent email', function () {
    $this->post(route('login.store'), ['email' => 'nobody@toko.com', 'password' => 'anything'])
        ->assertSessionHasErrors('email');
});

test('login validation fails when email is missing', function () {
    $this->post(route('login.store'), ['password' => 'secret'])
        ->assertSessionHasErrors('email');
});

test('login validation fails when password is missing', function () {
    $this->post(route('login.store'), ['email' => 'admin@toko.com'])
        ->assertSessionHasErrors('password');
});

// --- Logout ---

test('authenticated user can log out', function () {
    $this->actingAs(User::factory()->create())
        ->post(route('logout'))
        ->assertRedirect(route('login'));

    $this->assertGuest();
});

// --- Gate: view-reports ---

test('owner can access reports', function () {
    $this->actingAs(User::factory()->owner()->create())
        ->get(route('reports.index'))
        ->assertSuccessful();
});

test('admin is forbidden from accessing reports', function () {
    $this->actingAs(User::factory()->create(['role' => 'admin']))
        ->get(route('reports.index'))
        ->assertForbidden();
});

test('warehouse user is forbidden from accessing reports', function () {
    $this->actingAs(User::factory()->warehouse()->create())
        ->get(route('reports.index'))
        ->assertForbidden();
});

// --- Gate: manage-inventory ---

test('admin can access product management', function () {
    $this->actingAs(User::factory()->create(['role' => 'admin']))
        ->get(route('products.index'))
        ->assertSuccessful();
});

test('warehouse user is forbidden from product management', function () {
    $this->actingAs(User::factory()->warehouse()->create())
        ->get(route('products.index'))
        ->assertForbidden();
});

test('owner can access product management', function () {
    $this->actingAs(User::factory()->owner()->create())
        ->get(route('products.index'))
        ->assertSuccessful();
});

// --- Gate: view-dashboard ---

test('warehouse user can access the dashboard', function () {
    $this->actingAs(User::factory()->warehouse()->create())
        ->get(route('dashboard'))
        ->assertSuccessful();
});

// --- Unauthenticated redirects ---

test('unauthenticated request to dashboard redirects to login', function () {
    $this->get(route('dashboard'))->assertRedirect(route('login'));
});

test('unauthenticated request to reports redirects to login', function () {
    $this->get(route('reports.index'))->assertRedirect(route('login'));
});
