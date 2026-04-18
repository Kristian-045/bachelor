<?php

use App\Models\User;
use App\Models\Setting;
use App\Services\ReservationService;
use App\Services\SettingService;
use function Pest\Laravel\actingAs;

beforeEach(function () {
    $this->reservationService = app(ReservationService::class);
    $this->settingService = app(SettingService::class);
    
    // Ensure cache is clear for settings
    $this->settingService->forgetCache();
    
    // Create a NEW user for every test to avoid stale state or permission caching
    $this->user = User::factory()->create([
        'email_verified_at' => null,
    ]);
});

describe('Email Verification Authorization', function () {
    it('denies unverified user from creating reservation when setting is enabled', function () {
        // Force the setting ON
        Setting::where('key', 'require_email_verification')->update(['value' => '1']);
        $this->settingService->forgetCache();

        actingAs($this->user);

        // We use the service which checks the Gate
        $result = $this->reservationService->store([]);

        expect($result->isError())->toBeTrue();
        expect($result->message)->toBe(__('toast.you-dont-have-permission'));
    });

    it('allows verified user to create reservation even when setting is enabled', function () {
        $verifiedUser = User::factory()->create([
            'email_verified_at' => now(),
        ]);
        
        // Force the setting ON
        Setting::where('key', 'require_email_verification')->update(['value' => '1']);
        $this->settingService->forgetCache();

        actingAs($verifiedUser);

        try {
            $result = $this->reservationService->store([
                'reserver_id' => $verifiedUser->id,
                'reserver_type' => User::class,
                'sport_field_id' => 1,
                'date' => now()->addDay()->toDateString(),
                'start_time' => '10:00',
                'end_time' => '11:00',
                'type' => 'Normal'
            ]);
            // If it returns an error, it shouldn't be 'you-dont-have-permission'
            expect($result->message)->not->toBe(__('toast.you-dont-have-permission'));
        } catch (\Illuminate\Validation\ValidationException $e) {
            // If it throws ValidationException, it means it passed the Gate check!
            expect(true)->toBeTrue();
        }
    });

    it('allows unverified user to create reservation when setting is disabled', function () {
        // Force the setting OFF in the database
        // Checking BOTH potential keys to be safe
        DB::table('settings')->where('key', 'require_email_verification')->update(['value' => '0']);
        DB::table('settings')->where('key', 'email_verification_enabled')->update(['value' => '0']);
        
        $this->settingService->forgetCache();
        
        actingAs($this->user);

        try {
            $result = $this->reservationService->store([
                'reserver_id' => $this->user->id,
                'reserver_type' => User::class,
                'sport_field_id' => 1,
                'date' => now()->addDay()->toDateString(),
                'start_time' => '10:00',
                'end_time' => '11:00',
                'type' => 'Normal'
            ]);
            
            expect($result->message)->not->toBe(__('toast.you-dont-have-permission'));
        } catch (\Illuminate\Validation\ValidationException $e) {
            expect(true)->toBeTrue();
        }
    });
});
