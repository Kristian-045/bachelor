<?php

use App\Models\Permission;
use App\Models\Role;
use Illuminate\Support\Facades\Route;
use Laravel\Fortify\Features;
use Livewire\Volt\Volt;

Route::get('/', function () {
    return view('welcome');
})->name('home');

Route::prefix('group')->name('group.')->group(function () {
    Volt::route('/', 'group.view-all')->name('view-all');
    Volt::route('{group}/show', 'group.view')->name('view');
    Volt::route('create', 'group.form')->name('create');

    Route::name('role.')->group(function () {
        Volt::route('{group}/role/create', 'role.form')->name('create');
        Volt::route('{group}/role/{role}/edit', 'role.form')->name('edit');
    });
});

Route::view('dashboard', 'dashboard')
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

require __DIR__ . '/settings.php';
require __DIR__ . '/auth.php';
