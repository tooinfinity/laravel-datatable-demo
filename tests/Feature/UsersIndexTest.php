<?php

use App\Models\User;

test('guests are redirected to the login page on the users index', function () {
    $response = $this->get(route('users'));

    $response->assertRedirect(route('login'));
});

test('authenticated users can visit the users index', function () {
    $user = User::factory()->create();

    $this->actingAs($user);

    $response = $this->get(route('users'));

    $response->assertOk();
    $response->assertInertia(fn ($page) => $page->component('users/index'));
});

test('the users datatable returns paginated records', function () {
    $user = User::factory()->create();

    $this->actingAs($user);

    $response = $this->get(route('users'));

    $response->assertOk();
    $response->assertInertia(fn ($page) => $page
        ->component('users/index')
        ->has('users.data')
        ->where('users.meta.current_page', 1)
        ->where('users.meta.per_page', 10)
    );
});

test('the users datatable supports global search', function () {
    $viewer = User::factory()->create(['name' => 'Alice Administrator']);
    User::factory()->create(['name' => 'Bob Builder']);

    $this->actingAs($viewer);

    $response = $this->get(route('users', [
        'search' => 'Alice',
    ]));

    $response->assertOk();
    $response->assertInertia(fn ($page) => $page
        ->where('users.data.0.name', 'Alice Administrator')
        ->where('users.meta.total', 1)
    );
});

test('the users datatable supports sorting', function () {
    $viewer = User::factory()->create(['name' => 'Alice']);
    User::factory()->create(['name' => 'Zoe']);

    $this->actingAs($viewer);

    $response = $this->get(route('users', [
        'sort' => '-name',
    ]));

    $response->assertOk();
    $response->assertInertia(fn ($page) => $page
        ->where('users.data.0.name', 'Zoe')
    );
});

test('the users datatable supports role filtering', function () {
    $viewer = User::factory()->create();
    User::factory()->create(['name' => 'Admin One', 'role' => 'admin']);
    User::factory()->create(['name' => 'User One', 'role' => 'user']);

    $this->actingAs($viewer);

    $response = $this->get(route('users', [
        'filters' => ['role' => 'admin'],
    ]));

    $response->assertOk();
    $response->assertInertia(fn ($page) => $page
        ->where('users.meta.total', 1)
        ->where('users.data.0.role', 'admin')
    );
});

test('the users bulk endpoint deletes the selected users', function () {
    $viewer = User::factory()->create();
    $targets = User::factory()->count(3)->create();

    $this->actingAs($viewer);

    $response = $this->post(route('users.bulk'), [
        'action' => 'delete',
        'selected' => $targets->pluck('id')->toArray(),
    ]);

    $response->assertRedirect(route('users'));
    $response->assertSessionHas('success');

    $targets->each(fn ($user) => $this->assertDatabaseMissing('users', ['id' => $user->id]));
    $this->assertDatabaseHas('users', ['id' => $viewer->id]);
});

test('the users bulk endpoint never deletes the authenticated user', function () {
    $viewer = User::factory()->create();
    $target = User::factory()->create();

    $this->actingAs($viewer);

    $this->post(route('users.bulk'), [
        'action' => 'delete',
        'selected' => [$viewer->id, $target->id],
    ]);

    $this->assertDatabaseHas('users', ['id' => $viewer->id]);
    $this->assertDatabaseMissing('users', ['id' => $target->id]);
});
