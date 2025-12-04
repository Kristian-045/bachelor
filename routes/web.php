<?php

use App\Models\Group;
use Illuminate\Support\Facades\Route;
use Livewire\Volt\Volt;

Volt::route('/', 'home')->name('home');

Route::model('group', Group::class);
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
    Volt::route('create', 'sport-field.form')->name('create');
    Volt::route('{sport_field}/edit', 'sport-field.form')->name('edit');
});

Route::prefix('reservation')->name('reservation.')->group(function () {
    Volt::route('{reservation}/view', 'reservation.view')->name('view');

    //todo add can to create edit
    Volt::route('create', 'reservation.form')->name('create');
    Volt::route('{reservation}/edit', 'reservation.form')->name('edit');
    Volt::route('my', 'reservation.my-reservations')->name('my-reservation')->middleware(['auth']);
});

Route::prefix('sport-field-unavailability')->name('sport-field-unavailability.')->group(function () {
    Volt::route('create', 'sport-field-unavailability.form')->name('create');
    Volt::route('{sport_field_unavailability}/edit', 'sport-field-unavailability.form')->name('edit');
});

Route::prefix('user')->name('user.')->group(function () {
    Volt::route('/{user_id}/show', 'user.view')->name('view');
    Volt::route('/{user}/edit-profile', 'user.profile-form')->name('view');

});

Route::prefix('guest')->name('guest.')->group(function () {
    Volt::route('{guest}/show', 'guest.view')->name('view');
});

require __DIR__ . '/settings.php';
require __DIR__ . '/auth.php';
