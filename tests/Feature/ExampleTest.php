<?php

use App\Models\User;

test('returns a successful redirect for authenticated users', function () {
    $user = User::factory()->create();
    $this->actingAs($user);

    $response = $this->get(route('home'));

    $response->assertRedirect(route('notes.index'));
});
