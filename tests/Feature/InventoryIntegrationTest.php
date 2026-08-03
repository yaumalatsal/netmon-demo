<?php

use App\Models\Device;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

test('guests cannot visit inventory pages', function () {
    $this->get('/inventory')->assertRedirect('/login');
    $this->get('/devices')->assertRedirect('/login');
    $this->get('/servers')->assertRedirect('/login');
    $this->get('/tools')->assertRedirect('/login');
    $this->get('/subscriptions')->assertRedirect('/login');
    $this->get('/audit-log')->assertRedirect('/login');
});

test('authenticated users can access inventory dashboard and modules', function () {
    $user = User::factory()->create(['role' => 'member']);
    $this->actingAs($user);

    $this->get('/inventory')->assertOk();
    $this->get('/devices')->assertOk();
    $this->get('/servers')->assertOk();
    $this->get('/tools')->assertOk();
    $this->get('/subscriptions')->assertOk();
});

test('users can store devices and reveal product keys generating audit log', function () {
    $user = User::factory()->create(['role' => 'member']);
    $this->actingAs($user);

    $response = $this->post('/devices', [
        'name' => 'WORKSTATION-IT-01',
        'type' => 'Desktop',
        'assigned_to' => 'John Doe',
        'ip_address' => '192.168.1.100',
        'windows_product_key' => 'WIN11-PRO-SECRET-KEY-12345',
        'specs' => '32GB RAM Core i9',
    ]);

    $response->assertSessionHasNoErrors();
    $this->assertDatabaseHas('devices', [
        'name' => 'WORKSTATION-IT-01',
        'ip_address' => '192.168.1.100',
        'assigned_to' => 'John Doe',
    ]);

    $device = Device::where('name', 'WORKSTATION-IT-01')->firstOrFail();

    // Test product key decryption & reveal action
    $revealRes = $this->postJson("/devices/{$device->id}/reveal-product-key");
    $revealRes->assertOk();
    $revealRes->assertJson(['product_key' => 'WIN11-PRO-SECRET-KEY-12345']);

    // Check audit log recorded
    $this->assertDatabaseHas('audit_logs', [
        'user_id' => $user->id,
        'action' => 'REVEAL_PRODUCT_KEY',
        'target_id' => $device->id,
        'target_type' => Device::class,
    ]);
});

test('admins can access audit log page', function () {
    $admin = User::factory()->create(['role' => 'admin']);
    $this->actingAs($admin);

    $this->get('/audit-log')->assertOk();
});
