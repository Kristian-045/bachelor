<?php

use App\Models\Group;
use App\Models\Permission;
use App\Models\SportField;
use Illuminate\Support\Facades\Route;
use Livewire\Volt\Volt;

Volt::route('/', 'home')->name('home');

Route::get('test', function () {

    return \App\Models\Reservation::latest('end_time')
        ->where('sport_field_id',1)
        ->first()
        ?->end_time;
});

Route::prefix('group')->name('group.')->group(function () {
    Volt::route('/', 'group.view-all')->name('view-all');
    Volt::route('{group}/show', 'group.view')->name('view')
        ->can('view', 'group');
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
    Volt::route('{group}/show', 'sport-field.view')->name('view');
});

Route::prefix('reservation')->name('reservation.')->group(function () {
    Volt::route('create', 'reservation.form')->name('create');
    Volt::route('{reservation}edit', 'reservation.form')->name('edit');
    Volt::route('my', 'reservation.my-reservations')->name('my-reservation')->middleware(['auth']);
});

Route::view('dashboard', 'dashboard')
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

require __DIR__ . '/settings.php';
require __DIR__ . '/auth.php';
