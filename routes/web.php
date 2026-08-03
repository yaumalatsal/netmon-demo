<?php

use App\Http\Controllers\AuditLogController;
use App\Http\Controllers\CredentialController;
use App\Http\Controllers\DeviceController;
use App\Http\Controllers\InventoryController;
use App\Http\Controllers\NoteController;
use App\Http\Controllers\ServerController;
use App\Http\Controllers\SubscriptionController;
use App\Http\Controllers\TagController;
use App\Http\Controllers\ToolController;
use App\Http\Controllers\UserController;
use App\Http\Middleware\AdminMiddleware;
use Illuminate\Support\Facades\Route;

Route::middleware('auth')->group(function () {
    Route::get('/', fn () => redirect()->route('notes.index'))->name('home');
    Route::get('/dashboard', fn () => redirect()->route('notes.index'))->name('dashboard');

    // Notes
    Route::get('/notes', [NoteController::class, 'index'])->name('notes.index');
    Route::post('/notes', [NoteController::class, 'store'])->name('notes.store');
    Route::put('/notes/{note}', [NoteController::class, 'update'])->name('notes.update');
    Route::delete('/notes/{note}', [NoteController::class, 'destroy'])->name('notes.destroy');
    Route::delete('/attachments/{attachment}', [NoteController::class, 'destroyAttachment'])->name('attachments.destroy');

    // Tags
    Route::get('/tags', [TagController::class, 'index'])->name('tags.index');
    Route::post('/tags', [TagController::class, 'store'])->name('tags.store');
    Route::put('/tags/{tag}', [TagController::class, 'update'])->name('tags.update');
    Route::delete('/tags/{tag}', [TagController::class, 'destroy'])->name('tags.destroy');

    // IT Inventory
    Route::get('/inventory', [InventoryController::class, 'dashboard'])->name('inventory.dashboard');
    Route::resource('servers', ServerController::class);
    Route::resource('devices', DeviceController::class);
    Route::post('/devices/{device}/reveal-product-key', [DeviceController::class, 'revealProductKey'])->name('devices.reveal-product-key');

    Route::resource('tools', ToolController::class);
    Route::post('/tools/{tool}/reveal-license-key', [ToolController::class, 'revealLicenseKey'])->name('tools.reveal-license-key');

    Route::resource('subscriptions', SubscriptionController::class);

    Route::post('credentials', [CredentialController::class, 'store'])->name('credentials.store');
    Route::post('credentials/{credential}/reveal', [CredentialController::class, 'reveal'])->name('credentials.reveal');
    Route::delete('credentials/{credential}', [CredentialController::class, 'destroy'])->name('credentials.destroy');

    // Admin only
    Route::middleware(AdminMiddleware::class)->group(function () {
        Route::get('/users', [UserController::class, 'index'])->name('users.index');
        Route::post('/users', [UserController::class, 'store'])->name('users.store');
        Route::put('/users/{user}', [UserController::class, 'update'])->name('users.update');
        Route::delete('/users/{user}', [UserController::class, 'destroy'])->name('users.destroy');

        Route::get('/audit-log', [AuditLogController::class, 'index'])->name('audit-log.index');
    });
});

require __DIR__.'/settings.php';
