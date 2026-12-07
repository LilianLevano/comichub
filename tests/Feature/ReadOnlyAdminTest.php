<?php

use App\Http\Middleware\PreventReadOnlyWrites;
use App\Models\Category;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

test('a read-only admin can browse the admin pages', function (string $routeName) {
    $readOnlyAdmin = User::factory()->readOnlyAdmin()->create();

    $this->actingAs($readOnlyAdmin)
        ->get(route($routeName))
        ->assertOk()
        ->assertSee('Read-only test account');
})->with([
    'dashboard',
    'admin.categories.index',
    'admin.categories.create',
    'admin.comics.index',
    'admin.users.index',
    'admin.faqs.index',
    'admin.tags.index',
]);

test('a read-only admin can open the edit form of a record', function () {
    $readOnlyAdmin = User::factory()->readOnlyAdmin()->create();
    $category = Category::factory()->create(['name' => 'Marvel']);

    $this->actingAs($readOnlyAdmin)
        ->get(route('admin.categories.edit', $category))
        ->assertOk();
});

test('a read-only admin cannot create, update or delete admin data', function () {
    $readOnlyAdmin = User::factory()->readOnlyAdmin()->create();
    $otherUser = User::factory()->create();
    $category = Category::factory()->create(['name' => 'Marvel']);

    $this->actingAs($readOnlyAdmin)->from(route('admin.categories.create'))
        ->post(route('admin.categories.store'), ['name' => 'New category'])
        ->assertRedirect(route('admin.categories.create'))
        ->assertSessionHas('read_only', PreventReadOnlyWrites::MESSAGE);

    $this->actingAs($readOnlyAdmin)->from(route('admin.categories.index'))
        ->put(route('admin.categories.update', $category), ['name' => 'Renamed'])
        ->assertRedirect(route('admin.categories.index'));

    $this->actingAs($readOnlyAdmin)->from(route('admin.categories.index'))
        ->delete(route('admin.categories.destroy', $category))
        ->assertRedirect(route('admin.categories.index'));

    $this->actingAs($readOnlyAdmin)->from(route('admin.users.index'))
        ->delete(route('admin.users.destroy', $otherUser))
        ->assertRedirect(route('admin.users.index'));

    $this->assertDatabaseMissing('categories', ['name' => 'New category']);
    $this->assertDatabaseHas('categories', ['id' => $category->id, 'name' => 'Marvel']);
    $this->assertDatabaseHas('users', ['id' => $otherUser->id]);
});

test('a read-only admin cannot change its own account', function () {
    $readOnlyAdmin = User::factory()->readOnlyAdmin()->create(['name' => 'Test Admin']);

    $this->actingAs($readOnlyAdmin)
        ->patch(route('profile.update'), ['name' => 'Hacked', 'email' => 'hacked@example.com'])
        ->assertRedirect();

    $this->actingAs($readOnlyAdmin)
        ->put(route('password.update'), [
            'current_password' => 'password',
            'password' => 'new-password-123',
            'password_confirmation' => 'new-password-123',
        ])
        ->assertRedirect();

    $this->actingAs($readOnlyAdmin)
        ->delete(route('profile.destroy'), ['password' => 'password'])
        ->assertRedirect();

    $readOnlyAdmin->refresh();

    expect($readOnlyAdmin->name)->toBe('Test Admin')
        ->and(Hash::check('password', $readOnlyAdmin->password))->toBeTrue();
});

test('a read-only admin gets a forbidden response on json write requests', function () {
    $readOnlyAdmin = User::factory()->readOnlyAdmin()->create();

    $this->actingAs($readOnlyAdmin)
        ->postJson(route('admin.categories.store'), ['name' => 'New category'])
        ->assertForbidden();

    $this->assertDatabaseMissing('categories', ['name' => 'New category']);
});

test('a read-only admin can log out', function () {
    $this->actingAs(User::factory()->readOnlyAdmin()->create())
        ->post(route('logout'))
        ->assertRedirect('/');

    $this->assertGuest();
});

test('a regular admin can still change admin data and sees no read-only notice', function () {
    $admin = User::factory()->admin()->create();

    $this->actingAs($admin)
        ->get(route('admin.categories.index'))
        ->assertOk()
        ->assertDontSee('Read-only test account');

    $this->actingAs($admin)
        ->post(route('admin.categories.store'), ['name' => 'New category'])
        ->assertRedirect(route('admin.categories.index'));

    $this->assertDatabaseHas('categories', ['name' => 'New category']);
});
