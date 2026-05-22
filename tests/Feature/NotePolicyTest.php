<?php

use App\Models\Note;
use App\Models\User;
use App\Policies\NotePolicy;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

it('allows only the creator to update notes', function (): void {
    $creator = User::factory()->create();
    $otherUser = User::factory()->create();

    $note = Note::create([
        'title' => 'Sprint planning',
        'content' => 'Discuss backlog and blockers',
        'visibility' => 'public',
        'user_id' => $creator->id,
    ]);

    $policy = new NotePolicy();

    expect($policy->update($creator, $note))->toBeTrue();
    expect($policy->update($otherUser, $note))->toBeFalse();
});
