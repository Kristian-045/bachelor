<?php

use App\Models\Group;
use App\Models\Guest;
use App\Models\Reservation;
use App\Models\Setting;
use App\Models\SportField;
use App\Models\User;
use Illuminate\Support\Facades\Route;
use Livewire\Volt\Volt;

Volt::route('/', 'home')->name('home');

Route::model('group', Group::class);
Route::model('user', User::class);
Route::model('sport_field', SportField::class);
Route::model('reservation', Reservation::class);
Route::model('guest', Guest::class);
Route::model('setting', Setting::class);

Route::prefix('group')->name('group.')->group(function () {
    Volt::route('/', 'group.view-all')->name('view-all');
    Volt::route('{group}/show', 'group.view')->name('view')
        ->can('view', [Group::class, 'group']);
    Volt::route('create', 'group.form')->name('create')
        ->can('create', Group::class);
    Volt::route('{group}/edit', 'group.form')->name('edit')
        ->can('update', 'group');
    Route::name('role.')->group(function () {
        Volt::route('{group}/role/create', 'role.form')->name('create')
            ->can('manage_roles', 'group');
        Volt::route('{group}/role/{role}/edit', 'role.form')->name('edit')
            ->can('manage_roles', 'group');
    });
});

Route::prefix('sport-field')->name('sport-field.')->group(function () {
    Volt::route('/', 'sport-field.view-all')->name('view-all');
    Volt::route('{sport_field}/show', 'sport-field.view')->name('view');
    Volt::route('create', 'sport-field.form')->name('create')
        ->can('create', SportField::class);
    Volt::route('{sport_field}/edit', 'sport-field.form')->name('edit')
        ->can('update', 'sport_field');
});

Route::prefix('reservation')->name('reservation.')->group(function () {
    Volt::route('{reservation}/view', 'reservation.view')->name('view');
    Volt::route('create', 'reservation.form')->name('create');
    Volt::route('{reservation}/edit', 'reservation.form')->name('edit')
        ->can('edit', 'reservation');
    Volt::route('my', 'reservation.my-reservations')->name('my-reservation')
        ->middleware(['auth']);
});

Route::prefix('reservation-template')->name('reservation-template.')->group(function () {
    Volt::route('create', 'reservation-template.form')->name('create');
    Volt::route('{reservation_template}/edit', 'reservation-template.form')->name('edit');
});

Route::prefix('user')->name('user.')->group(function () {
    Volt::route('/{user}/show', 'user.view')->name('view')
        ->withTrashed()
        ->can('viewDetails,user');
});

Route::prefix('guest')->name('guest.')->group(function () {
    Volt::route('{guest}/show', 'guest.view')->name('view')
        ->can('viewDetails,guest');
});

Route::prefix('setting')->name('setting.')->group(function () {
    Volt::route('/', 'system-settings.view-all')->name('view-all')
        ->can('viewAny', Setting::class);
});

Volt::route('test', 'test.test');


/*
 * for testing
 * */

// Route 1: The "Locker"
Route::get('/lock', function () {
    return DB::transaction(function () {
        echo "[" . now()->format('H:i:s') . "] Request 1: Attempting to get lock...<br>";

        // This grabs the "Key" for SportField #1
        $field = SportField::where('id', 1)->lockForUpdate()->first();

        echo "[" . now()->format('H:i:s') . "] Request 1: Lock ACQUIRED. Holding for 10 seconds...<br>";

        sleep(10); // Simulating a heavy generation process

        echo "[" . now()->format('H:i:s') . "] Request 1: Done! Releasing lock now.";
        return;
    });
});


// Route 2: The "Waiter"
Route::get('/check', function () {
    return DB::transaction(function () {
        echo "[" . now()->format('H:i:s') . "] Request 2: Attempting to get lock...<br>";

        // This will PAUSE here if Request 1 is still running
        $field = SportField::where('id', 1)->lockForUpdate()->first();

        echo "[" . now()->format('H:i:s') . "] Request 2: Lock ACQUIRED! I can now safely check overlaps.";
        return;
    });
});


Route::get('/sleep', function () {
    sleep(10); // Simulating a heavy generation process
});


require __DIR__ . '/settings.php';
require __DIR__ . '/auth.php';
