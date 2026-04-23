<?php

use App\Events\Reservation\ReservationCreated;
use App\Events\Reservation\ReservationDeleted;
use App\Events\Reservation\ReservationUpdated;
use App\Mail\Reservation\ReservationCreatedMail;
use App\Mail\Reservation\ReservationDeletedMail;
use App\Mail\Reservation\ReservationUpdatedMail;
use App\Models\Group;
use App\Models\Reservation;
use App\Models\Role;
use App\Models\User;
use Illuminate\Support\Facades\Mail;

describe('Notifications - Reservation', function () {

    beforeEach(function () {
        $this->user = User::factory()->create();
        $this->reservation = Reservation::factory()->create([
            'reserver_id' => $this->user->id,
            'reserver_type' => User::class,
        ]);
    });

    it('sends created email when event is fired', function () {
        Mail::fake();

        event(new ReservationCreated($this->reservation, null));

        Mail::assertSent(ReservationCreatedMail::class, function ($mail) {
            return $mail->hasTo($this->user->email) &&
                   $mail->reservation->id === $this->reservation->id &&
                   $mail->plain_token === null;
        });
    });

    it('sends updated email when event is fired', function () {
        Mail::fake();

        event(new ReservationUpdated($this->reservation, 'updated-token'));

        Mail::assertSent(ReservationUpdatedMail::class, function ($mail) {
            return $mail->hasTo($this->user->email) &&
                   $mail->reservation->id === $this->reservation->id &&
                   $mail->plain_token === 'updated-token';
        });
    });

    it('sends deleted email when event is fired', function () {
        Mail::fake();

        event(new ReservationDeleted($this->reservation->toArray()));

        Mail::assertSent(ReservationDeletedMail::class, function ($mail) {
            return $mail->hasTo($this->user->email) &&
                   $mail->reservation->id === $this->reservation->id;
        });
    });

    it('sends emails to all group members when a group reservation is created', function () {
        Mail::fake();

        $group = Group::factory()->create();
        $role = Role::factory()->create(['group_id' => $group->id]);
        $users = User::factory()->count(3)->create();
        foreach ($users as $u) {
            $group->users()->attach($u->id, ['role_id' => $role->id]);
        }

        $groupReservation = Reservation::factory()->create([
            'reserver_id' => $group->id,
            'reserver_type' => Group::class,
        ]);

        event(new ReservationCreated($groupReservation, null));

        foreach ($users as $member) {
            Mail::assertSent(ReservationCreatedMail::class, fn ($mail) => $mail->hasTo($member->email));
        }
    });
});
