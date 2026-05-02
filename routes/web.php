<?php

use App\Http\Controllers\CalendarFeedController;
use App\Http\Controllers\Reservation\VerifyGuestReservationController;
use App\Models\CapacityReservation;
use App\Models\Group;
use App\Models\GroupUser;
use App\Models\Guest;
use App\Models\Reservation;
use App\Models\ReservationAttendee;
use App\Models\ReservationTemplate;
use App\Models\Setting;
use App\Models\SportField;
use App\Models\User;
use Illuminate\Support\Facades\Route;
use Livewire\Volt\Volt;

Volt::route('/', 'home')->name('home');

Route::model('group', Group::class);
Route::model('group_user', GroupUser::class);
Route::model('attendee', ReservationAttendee::class);
Route::model('member', GroupUser::class);
Route::model('user', User::class);
Route::model('sport_field', SportField::class);
Route::model('reservation', Reservation::class);
Route::model('reservation_template', ReservationTemplate::class);
Route::model('guest', Guest::class);
Route::model('setting', Setting::class);

Route::prefix('group')->name('group.')->group(function () {
    Volt::route('/', 'group.view-all')->name('view-all');
    Volt::route('{group}/show', 'group.view')->name('view')
        ->can('view', 'group');

    Route::middleware(['auth', 'verified.setting'])->group(function () {
        Volt::route('manage', 'group.manage')->name('manage')
            ->can('manageAny', Group::class);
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
});

Route::prefix('sport-field')->name('sport-field.')->group(function () {
    Volt::route('/', 'sport-field.view-all')->name('view-all');
    Volt::route('{sport_field}/show', 'sport-field.view')->name('view');

    Route::middleware(['auth', 'verified.setting'])->group(function () {
        Volt::route('manage', 'sport-field.manage')->name('manage')
            ->can('manageAny', SportField::class);
        Volt::route('create', 'sport-field.form')->name('create')
            ->can('create', SportField::class);
        Volt::route('{sport_field}/edit', 'sport-field.form')->name('edit')
            ->can('update', 'sport_field');
    });
});

Route::prefix('reservation')->name('reservation.')->group(function () {
    Route::get('/verify-guest/{reservation}', VerifyGuestReservationController::class)
        ->middleware('signed')
        ->name('verify-guest');

    Volt::route('{reservation}/show', 'reservation.view')->name('view')
        ->can('view', 'reservation');

    Route::middleware('verified.setting')->group(function () {
        Volt::route('create', 'reservation.form')->name('create');
        Volt::route('{reservation}/edit', 'reservation.form')->name('edit')
            ->can('edit', 'reservation');

        Route::middleware('auth')->group(function () {
            Volt::route('manage', 'reservation.manage')->name('manage')
                ->can('manageAny', Reservation::class);
            Volt::route('my', 'reservation.my-reservations')->name('my-reservation');
        });
    });
});

Route::prefix('reservation-template')->name('reservation-template.')->middleware(['auth', 'verified.setting'])->group(function () {
    Volt::route('manage', 'reservation-template.manage')->name('manage')
        ->can('manageAny', ReservationTemplate::class);
    Volt::route('create', 'reservation-template.form')->name('create')
        ->can('create', ReservationTemplate::class);
    Volt::route('{reservation_template}/edit', 'reservation-template.form')->name('edit')
        ->can('edit', 'reservation_template');
});

Route::prefix('user')->name('user.')->middleware(['auth', 'verified.setting'])->group(function () {
    Volt::route('manage', 'user.manage')->name('manage')
        ->can('manageAny', User::class);
    Volt::route('/{user}/show', 'user.view')->name('view')
        ->withTrashed()
        ->can('view', 'user');
    Volt::route('/{user}/edit', 'user.form')->name('edit')
        ->can('update', 'user');
});

Route::prefix('guest')->name('guest.')->middleware(['auth', 'verified.setting'])->group(function () {
    Volt::route('manage', 'guest.manage')->name('manage')
        ->can('manageAny', Guest::class);
    Volt::route('{guest}/show', 'guest.view')->name('view')
        ->withTrashed()
        ->can('view', 'guest');
    Volt::route('{guest}/edit', 'guest.form')->name('edit')
        ->can('update', 'guest');
});

Route::prefix('setting')->name('setting.')->middleware(['auth', 'verified.setting'])->group(function () {
    Volt::route('/', 'system-settings.view-all')->name('view-all')
        ->can('viewAny', Setting::class);
});

Volt::route('/privacy-policy', 'legal.privacy-policy')->name('privacy-policy');
Volt::route('/terms', 'legal.terms')->name('terms');

Route::get('/calendar/feed/{token}.ics', [CalendarFeedController::class, 'show'])->name('calendar.feed');

if (app()->isLocal()) {
    //    Volt::route('test/', 'test.test');
    Route::get('test', function () {});
}

require __DIR__.'/auth.php';
