<?php

use App\Models\Group;
use App\Models\Guest;
use App\Models\Reservation;
use App\Models\ReservationTemplate;
use App\Models\Setting;
use App\Models\SportField;
use App\Models\User;
use App\Services\ReservationTemplateService;
use Carbon\Carbon;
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

require __DIR__ . '/settings.php';
require __DIR__ . '/auth.php';


/*
 * for testing
 * todo delete
 * */

//Volt::route('test', 'test.test');
Route::get('/test', static function () {
    ReservationTemplateService::generate(ReservationTemplate::find(9));
    return 'done';
});
Route::get('/delete', static function () {
    Reservation::where('template_id',9)->delete();
    return 'deleted';
});














// Route 1: The "Locker"
Route::get('/lock', function () {

    echo "[" . now()->format('H:i:s') . "] Request 1: STARTED<br>";
    flush();

    DB::transaction(function () {

        echo "[" . now()->format('H:i:s') . "] Request 1: Trying to acquire lock on sport_field #1...<br>";
        flush();

        SportField::where('id', 8)
            ->lockForUpdate()
            ->first();

        echo "[" . now()->format('H:i:s') . "] Request 1: 🔒 LOCK ACQUIRED. Holding for 10 seconds...<br>";
        flush();

        sleep(10);

        echo "[" . now()->format('H:i:s') . "] Request 1: Releasing lock<br>";
        flush();
    });

    echo "[" . now()->format('H:i:s') . "] Request 1: FINISHED<br>";
});



// Route 2: The "Waiter"
Route::get('/check', function () {

    echo "[" . now()->format('H:i:s') . "] Request 2: STARTED<br>";
    flush();

    $result = DB::transaction(function () {

        echo "[" . now()->format('H:i:s') . "] Request 2: Trying to acquire lock on sport_field #1...<br>";
        flush();

        SportField::where('id', 8)
            ->lockForUpdate()
            ->first();

        echo "[" . now()->format('H:i:s') . "] Request 2: 🔒 LOCK ACQUIRED<br>";
        flush();

        $existing = Reservation::where('sport_field_id', 1)
            ->orderBy('start_time')
            ->lockForUpdate()
            ->get(['start_time', 'end_time']);

        $candidate = [
            'template_id'    => null,
            'sport_field_id' => 8,
            'reserver_id'    => 1,          // adjust if needed
            'reserver_type'  => 'App\Models\User',
            'type'           => \App\Data\ReservationType::Normal,
            'start_time'     => Carbon::now()->addHour(),
            'end_time'       => Carbon::now()->addHours(2),
            'status'         => 'confirmed',
            'total_cost'     => 0,
            'created_at'     => now(),
            'updated_at'     => now(),
        ];

        $overlaps = false;

        if ($existing->isNotEmpty()) {
            $last = $existing->last();
            $overlaps = $candidate['start_time'] < $last->end_time;
        }

        if ($overlaps) {
            echo "[" . now()->format('H:i:s') . "] Request 2: ❌ Overlap detected, skipping insert<br>";
            flush();

            return [
                'inserted' => 0,
                'skipped'  => 1,
            ];
        }

        Reservation::insert([$candidate]);

        echo "[" . now()->format('H:i:s') . "] Request 2: ✅ Reservation inserted<br>";
        flush();

        return [
            'inserted' => 1,
            'skipped'  => 0,
        ];
    });

    echo "[" . now()->format('H:i:s') . "] Request 2: FINISHED<br>";
    echo "<pre>";
    print_r($result);
    echo "</pre>";
});


Route::get('/sleep', function () {
    sleep(5); // Simulating a heavy generation process
});

