<?php

use App\Http\Controllers\Api\V1\AuthController;
use App\Http\Controllers\Api\V1\CapacityReservationController;
use App\Http\Controllers\Api\V1\GroupController;
use App\Http\Controllers\Api\V1\GroupUserController;
use App\Http\Controllers\Api\V1\GuestController;
use App\Http\Controllers\Api\V1\PermissionController;
use App\Http\Controllers\Api\V1\ReservationController;
use App\Http\Controllers\Api\V1\ReservationTemplateController;
use App\Http\Controllers\Api\V1\RoleController;
use App\Http\Controllers\Api\V1\SettingController;
use App\Http\Controllers\Api\V1\SportFieldController;
use App\Http\Controllers\Api\V1\UserController;
use Illuminate\Support\Facades\Route;

Route::prefix('v1')->name('api.')->group(function () {
    // Auth Routes
    Route::prefix('auth')->group(function () {
        Route::post('register', [AuthController::class, 'register'])->name('register');
        Route::post('login', [AuthController::class, 'login'])->name('login');
        Route::post('logout', [AuthController::class, 'logout'])->middleware('auth:sanctum')->name('logout');
        Route::post('forgot-password', [AuthController::class, 'forgotPassword'])
            ->middleware('throttle:1,0.5')
            ->name('password.forgot');
        Route::post('email/verification-notification', [AuthController::class, 'sendVerificationEmail'])
            ->middleware(['auth:sanctum', 'throttle:1,0.5'])
            ->name('verification.send');
    });
    Route::get('/user', [AuthController::class, 'me'])->middleware('auth:sanctum')->name('me');

    // Sport Fields
    Route::middleware('auth.optional')->group(function () {
        Route::get('sport-fields', [SportFieldController::class, 'index']);
        Route::get('sport-fields/{sport_field}', [SportFieldController::class, 'show']);
    });

    Route::middleware(['auth:sanctum', 'verified.setting'])->group(function () {
        Route::post('sport-fields', [SportFieldController::class, 'store']);
        Route::put('sport-fields/{sport_field}', [SportFieldController::class, 'update']);
        Route::delete('sport-fields/{sport_field}', [SportFieldController::class, 'destroy']);
    });

    // Groups
    Route::middleware('auth.optional')->group(function () {
        Route::get('groups', [GroupController::class, 'index']);
        Route::get('groups/{group}', [GroupController::class, 'show']);
    });

    Route::middleware(['auth:sanctum', 'verified.setting'])->group(function () {
        Route::post('groups', [GroupController::class, 'store']);
        Route::put('groups/{group}', [GroupController::class, 'update']);
        Route::delete('groups/{group}', [GroupController::class, 'destroy']);
        Route::post('groups/{group}/restore', [GroupController::class, 'restore'])->withTrashed();

        // Group Members
        Route::get('groups/{group}/members', [GroupUserController::class, 'index']);
        Route::post('groups/{group}/members', [GroupUserController::class, 'store']);
        Route::put('groups/{group}/members/{member}', [GroupUserController::class, 'update']);
        Route::delete('groups/{group}/members/{member}', [GroupUserController::class, 'destroy']);

        // Group Roles
        Route::get('groups/{group}/roles', [RoleController::class, 'index']);
        Route::post('groups/{group}/roles', [RoleController::class, 'store']);
        Route::put('groups/{group}/roles/{role}', [RoleController::class, 'update']);
        Route::delete('groups/{group}/roles/{role}', [RoleController::class, 'destroy']);
    });

    // Reservations
    Route::middleware('auth.optional')->group(function () {
        Route::get('reservations', [ReservationController::class, 'index']);
        Route::get('reservations/{reservation}', [ReservationController::class, 'show']);
        Route::get('search-reservers', [ReservationController::class, 'searchReservers']);
        Route::post('reservations', [ReservationController::class, 'store']);
    });

    Route::middleware(['auth:sanctum', 'verified.setting'])->group(function () {
        Route::get('my-reservations', [ReservationController::class, 'myReservations']);
        Route::put('reservations/{reservation}', [ReservationController::class, 'update']);
        Route::delete('reservations/{reservation}', [ReservationController::class, 'destroy']);

        // Capacity Reservations
        Route::post('capacity-reservations/{capacity_reservation}/attend', [CapacityReservationController::class, 'attend']);
        Route::delete('capacity-reservations/attendees/{attendee}', [CapacityReservationController::class, 'cancelAttendance']);

        // Reservation Templates
        Route::post('reservation-templates/{reservation_template}/generate', [ReservationTemplateController::class, 'generate']);
        Route::apiResource('reservation-templates', ReservationTemplateController::class);
        Route::delete('reservation-templates/{reservation_template}/with-reservations', [ReservationTemplateController::class, 'destroyWithReservations']);

        // User Management
        Route::post('users/calendar-token/regenerate', [UserController::class, 'regenerateCalendarToken']);
        Route::apiResource('users', UserController::class)->except(['store']);
        Route::post('users/{user}/restore', [UserController::class, 'restore'])->withTrashed();

        // Guest Management
        Route::apiResource('guests', GuestController::class)->except(['store']);
        Route::post('guests/{guest}/restore', [GuestController::class, 'restore'])->withTrashed();

        // Settings
        Route::get('settings', [SettingController::class, 'index']);
        Route::put('settings/{setting}', [SettingController::class, 'update']);

        // Permissions
        Route::get('permissions', [PermissionController::class, 'index']);
    });
});
