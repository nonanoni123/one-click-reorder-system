<?php

use App\Models\User;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Illuminate\Support\Facades\Hash;

uses(LazilyRefreshDatabase::class);

// --- Authorization ---

test('admin is forbidden from accessing user management', function () {
    $this->actingAs(User::factory()->create(['role' => 'admin']))
        ->get(route('users.index'))
        ->assertForbidden();
});

test('warehouse user is forbidden from accessing user management', function () {
    $this->actingAs(User::factory()->warehouse()->create())
        ->get(route('users.index'))
        ->assertForbidden();
});

test('owner can access user management index', function () {
    $this->actingAs(User::factory()->owner()->create())
        ->get(route('users.index'))
        ->assertSuccessful();
});

// --- Store ---

test('owner can create a new user', function () {
    $this->actingAs(User::factory()->owner()->create())
        ->post(route('users.store'), [
            'name' => 'Staf Baru',
            'email' => 'baru@retail.com',
            'password' => 'password123',
            'role' => 'admin',
        ])
        ->assertRedirect(route('users.index'))
        ->assertSessionHas('success');

    expect(User::where('email', 'baru@retail.com')->exists())->toBeTrue();
});

test('password is hashed when creating a user', function () {
    $this->actingAs(User::factory()->owner()->create())
        ->post(route('users.store'), [
            'name' => 'Test Hash',
            'email' => 'hash@retail.com',
            'password' => 'plaintext123',
            'role' => 'warehouse',
        ]);

    $user = User::where('email', 'hash@retail.com')->first();
    expect(Hash::check('plaintext123', $user->password))->toBeTrue();
    expect($user->password)->not->toBe('plaintext123');
});

test('store fails with duplicate email', function () {
    User::factory()->create(['email' => 'existing@retail.com']);

    $this->actingAs(User::factory()->owner()->create())
        ->post(route('users.store'), [
            'name' => 'Duplikat',
            'email' => 'existing@retail.com',
            'password' => 'password123',
            'role' => 'admin',
        ])
        ->assertSessionHasErrors('email');
});

test('store fails with invalid role', function () {
    $this->actingAs(User::factory()->owner()->create())
        ->post(route('users.store'), [
            'name' => 'Invalid',
            'email' => 'invalid@retail.com',
            'password' => 'password123',
            'role' => 'superadmin',
        ])
        ->assertSessionHasErrors('role');
});

// --- Update ---

test('owner can update a user', function () {
    $user = User::factory()->create(['name' => 'Lama']);

    $this->actingAs(User::factory()->owner()->create())
        ->put(route('users.update', $user), [
            'name' => 'Baru',
            'email' => $user->email,
            'role' => 'warehouse',
        ])
        ->assertRedirect(route('users.index'))
        ->assertSessionHas('success');

    expect($user->fresh()->name)->toBe('Baru');
    expect($user->fresh()->role)->toBe('warehouse');
});

test('password is not overwritten when left blank during update', function () {
    $user = User::factory()->create(['password' => Hash::make('original')]);

    $this->actingAs(User::factory()->owner()->create())
        ->put(route('users.update', $user), [
            'name' => $user->name,
            'email' => $user->email,
            'password' => '',
            'role' => $user->role,
        ])
        ->assertRedirect(route('users.index'));

    expect(Hash::check('original', $user->fresh()->password))->toBeTrue();
});

test('password is updated when provided during update', function () {
    $user = User::factory()->create(['password' => Hash::make('old')]);

    $this->actingAs(User::factory()->owner()->create())
        ->put(route('users.update', $user), [
            'name' => $user->name,
            'email' => $user->email,
            'password' => 'newsecure123',
            'role' => $user->role,
        ])
        ->assertRedirect(route('users.index'));

    expect(Hash::check('newsecure123', $user->fresh()->password))->toBeTrue();
});

// --- Destroy ---

test('owner can delete a user', function () {
    $user = User::factory()->create();

    $this->actingAs(User::factory()->owner()->create())
        ->delete(route('users.destroy', $user))
        ->assertRedirect(route('users.index'))
        ->assertSessionHas('success');

    expect(User::find($user->id))->toBeNull();
});

test('owner cannot delete their own account', function () {
    $owner = User::factory()->owner()->create();

    $this->actingAs($owner)
        ->delete(route('users.destroy', $owner))
        ->assertRedirect(route('users.index'))
        ->assertSessionHas('error');

    expect(User::find($owner->id))->not->toBeNull();
});
