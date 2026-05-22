<?php

use App\Models\Note;
use App\Models\Tag;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;

uses(RefreshDatabase::class);

it('filters notes by search text', function (): void {
    $user = User::factory()->create();
    $this->actingAs($user);

    Note::create([
        'title' => 'Rapat Sprint Alpha',
        'content' => 'Bahas blocker',
        'visibility' => 'public',
        'user_id' => $user->id,
    ]);

    Note::create([
        'title' => 'Dokumen Retrospektif',
        'content' => 'Catatan tim',
        'visibility' => 'public',
        'user_id' => $user->id,
    ]);

    $response = $this->get(route('notes.index', ['search' => 'Sprint Alpha']));

    $response->assertOk();
    $response->assertSeeText('Rapat Sprint Alpha');
    $response->assertDontSeeText('Dokumen Retrospektif');
});

it('filters notes by multiple tags', function (): void {
    $user = User::factory()->create();
    $this->actingAs($user);

    $tagUrgent = Tag::create([
        'name' => 'Urgent',
        'color' => '#ef4444',
        'user_id' => $user->id,
    ]);

    $tagBackend = Tag::create([
        'name' => 'Backend',
        'color' => '#2563eb',
        'user_id' => $user->id,
    ]);

    $tagOther = Tag::create([
        'name' => 'Other',
        'color' => '#64748b',
        'user_id' => $user->id,
    ]);

    $noteA = Note::create([
        'title' => 'Fix API Timeout',
        'content' => null,
        'visibility' => 'public',
        'user_id' => $user->id,
    ]);
    $noteA->tags()->sync([$tagUrgent->id]);

    $noteB = Note::create([
        'title' => 'Refactor Repository',
        'content' => null,
        'visibility' => 'public',
        'user_id' => $user->id,
    ]);
    $noteB->tags()->sync([$tagBackend->id]);

    $noteC = Note::create([
        'title' => 'Unrelated Note',
        'content' => null,
        'visibility' => 'public',
        'user_id' => $user->id,
    ]);
    $noteC->tags()->sync([$tagOther->id]);

    $response = $this->get(route('notes.index', [
        'tags' => [$tagUrgent->id, $tagBackend->id],
    ]));

    $response->assertOk();
    $response->assertSeeText('Fix API Timeout');
    $response->assertSeeText('Refactor Repository');
    $response->assertDontSeeText('Unrelated Note');
});

it('filters notes by created date', function (): void {
    $user = User::factory()->create();
    $this->actingAs($user);

    $todayNote = Note::create([
        'title' => 'Catatan Hari Ini',
        'content' => null,
        'visibility' => 'public',
        'user_id' => $user->id,
    ]);

    $todayNote->forceFill([
        'created_at' => Carbon::parse('2026-05-22 10:00:00'),
        'updated_at' => Carbon::parse('2026-05-22 10:00:00'),
    ])->save();

    $oldNote = Note::create([
        'title' => 'Catatan Lama',
        'content' => null,
        'visibility' => 'public',
        'user_id' => $user->id,
    ]);

    $oldNote->forceFill([
        'created_at' => Carbon::parse('2026-05-21 10:00:00'),
        'updated_at' => Carbon::parse('2026-05-21 10:00:00'),
    ])->save();

    $response = $this->get(route('notes.index', [
        'date' => '2026-05-22',
    ]));

    $response->assertOk();
    $response->assertSeeText('Catatan Hari Ini');
    $response->assertDontSeeText('Catatan Lama');
});
