<?php

use App\Http\Controllers\Api\V1\AuthController;
use Illuminate\Support\Facades\Route;

Route::prefix('v1')->name('api.')->group(function () {
    // Auth Routes
    Route::prefix('auth')->group(function () {
        Route::post('login', [AuthController::class, 'login'])->name('login');
        Route::post('logout', [AuthController::class, 'logout'])->middleware('auth:sanctum')->name('logout');
        Route::post('forgot-password', [AuthController::class, 'forgotPassword'])->name('password.forgot');
        Route::post('reset-password', [AuthController::class, 'resetPassword'])->name('password.reset');
        Route::post('email/verification-notification', [AuthController::class, 'sendVerificationEmail'])
            ->middleware('auth:sanctum')->name('verification.send');
        Route::get('email/verify/{id}/{hash}', [AuthController::class, 'verifyEmail'])
            ->name('verification.verify');
    });

    // User Route
    Route::get('/user', [AuthController::class, 'me'])->middleware('auth:sanctum')->name('me');

    // Sport Fields
    Route::get('sport-fields', [\App\Http\Controllers\Api\V1\SportFieldController::class, 'index']);
    Route::get('sport-fields/{sport_field}', [\App\Http\Controllers\Api\V1\SportFieldController::class, 'show']);
    Route::middleware('auth:sanctum')->group(function () {
        Route::post('sport-fields', [\App\Http\Controllers\Api\V1\SportFieldController::class, 'store']);
        Route::put('sport-fields/{sport_field}', [\App\Http\Controllers\Api\V1\SportFieldController::class, 'update']);
        Route::delete('sport-fields/{sport_field}', [\App\Http\Controllers\Api\V1\SportFieldController::class, 'destroy']);
    });

    // Groups
    Route::get('groups', [\App\Http\Controllers\Api\V1\GroupController::class, 'index']);
    Route::get('groups/{group}', [\App\Http\Controllers\Api\V1\GroupController::class, 'show']);
    Route::middleware('auth:sanctum')->group(function () {
        Route::post('groups', [\App\Http\Controllers\Api\V1\GroupController::class, 'store']);
        Route::put('groups/{group}', [\App\Http\Controllers\Api\V1\GroupController::class, 'update']);
        Route::delete('groups/{group}', [\App\Http\Controllers\Api\V1\GroupController::class, 'destroy']);

        // Group Members
        Route::get('groups/{group}/members', [\App\Http\Controllers\Api\V1\GroupUserController::class, 'index']);
        Route::post('groups/{group}/members', [\App\Http\Controllers\Api\V1\GroupUserController::class, 'store']);
        Route::put('groups/{group}/members/{member}', [\App\Http\Controllers\Api\V1\GroupUserController::class, 'update']);
        Route::delete('groups/{group}/members/{member}', [\App\Http\Controllers\Api\V1\GroupUserController::class, 'destroy']);

        // Group Roles
        Route::get('groups/{group}/roles', [\App\Http\Controllers\Api\V1\RoleController::class, 'index']);
        Route::post('groups/{group}/roles', [\App\Http\Controllers\Api\V1\RoleController::class, 'store']);
        Route::put('groups/{group}/roles/{role}', [\App\Http\Controllers\Api\V1\RoleController::class, 'update']);
        Route::delete('groups/{group}/roles/{role}', [\App\Http\Controllers\Api\V1\RoleController::class, 'destroy']);
    });

    // Reservations
    Route::get('reservations', [\App\Http\Controllers\Api\V1\ReservationController::class, 'index']);
    Route::get('reservations/calendar', [\App\Http\Controllers\Api\V1\ReservationController::class, 'calendar']);
    Route::get('reservations/{reservation}', [\App\Http\Controllers\Api\V1\ReservationController::class, 'show']);
    Route::post('reservations', [\App\Http\Controllers\Api\V1\ReservationController::class, 'store']);
    Route::post('reservations/verify-guest/{reservation}', [\App\Http\Controllers\Api\V1\ReservationController::class, 'verifyGuest']);

    Route::middleware('auth:sanctum')->group(function () {
        Route::get('my-reservations', [\App\Http\Controllers\Api\V1\ReservationController::class, 'myReservations']);
        Route::put('reservations/{reservation}', [\App\Http\Controllers\Api\V1\ReservationController::class, 'update']);
        Route::delete('reservations/{reservation}', [\App\Http\Controllers\Api\V1\ReservationController::class, 'destroy']);
        Route::get('search-reservers', [\App\Http\Controllers\Api\V1\ReservationController::class, 'searchReservers']);

        // Capacity Reservations
        Route::post('capacity-reservations/{reservation}/attend', [\App\Http\Controllers\Api\V1\CapacityReservationController::class, 'attend']);
        Route::delete('capacity-reservations/attendees/{attendee}', [\App\Http\Controllers\Api\V1\CapacityReservationController::class, 'cancelAttendance']);

        // Reservation Templates
        Route::apiResource('reservation-templates', \App\Http\Controllers\Api\V1\ReservationTemplateController::class);

        // User Management
        Route::apiResource('users', \App\Http\Controllers\Api\V1\UserController::class)->except(['store']);

        // Guest Management
        Route::apiResource('guests', \App\Http\Controllers\Api\V1\GuestController::class)->except(['store']);

        // Settings
        Route::get('settings', [\App\Http\Controllers\Api\V1\SettingController::class, 'index']);
        Route::put('settings', [\App\Http\Controllers\Api\V1\SettingController::class, 'update']);
    });
});
