<?php

namespace Database\Seeders;

use App\Models\Group;
use App\Models\Reservation;
use App\Models\User;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    public static array $admin_user = [
        'name' => 'Admin',
        'email' => 'admin@example.com',
    ];

    public static array $manager = [
        'name' => 'Manager',
        'email' => 'manager@example.com',
    ];

    public static array $user = [
        'name' => 'User',
        'email' => 'user@example.com',
    ];

    public static array $personal = [
        'name' => 'Personal',
        'email' => null,
    ];

    public function run(): void
    {
        $groups = Group::with('roles')->get();
        $group1 = $groups->firstWhere('id', 1);
        $group3 = $groups->firstWhere('id', 3);

        $isProduction = config('app.env') === 'production';
        $baseResCount = $isProduction ? 0 : 4;

        self::$personal['email'] = config('project.personal_mail');
        if (self::$personal['email']) {
            $this->createUserWithReservations(self::$personal, $group1, 1, $baseResCount);
        }

        $this->createUserWithReservations(self::$admin_user, $group1, 1, $baseResCount);

        if ($isProduction) {
            return;
        }

        $this->createUserWithReservations(self::$manager, $group1, 2, 4);
        $this->createUserWithReservations(self::$user, $group3, $group3->roles->first()?->id ?? 1, 4);

        $users = User::factory()->withoutTwoFactor()->count(10)->create();

        $allReservations = [];
        $groupUserPivot = [];
        $now = now()->format('Y-m-d H:i:s');

        foreach ($users as $user) {
            // Generate 1 reservation per user
            $reservation = Reservation::factory()->make([
                'reserver_id' => $user->id,
                'reserver_type' => User::class,
            ]);

            $allReservations[] = array_merge($reservation->getAttributes(), [
                'start_time' => $reservation->start_time->format('Y-m-d H:i:s'),
                'end_time' => $reservation->end_time->format('Y-m-d H:i:s'),
                'created_at' => $now,
                'updated_at' => $now,
            ]);

            // Pick a random group and role
            $group = $groups->random();
            $groupUserPivot[] = [
                'user_id' => $user->id,
                'group_id' => $group->id,
                'role_id' => $group->roles->random()->id,
                'created_at' => $now,
                'updated_at' => $now,
            ];
        }

        Reservation::insert($allReservations);
        \DB::table('group_user')->insert($groupUserPivot);
    }

    private function createUserWithReservations(array $userData, ?Group $group, int $roleId, int $resCount): void
    {
        $user = User::factory()
            ->withoutTwoFactor()
            ->when($group, fn ($f) => $f->hasAttached($group, ['role_id' => $roleId]))
            ->create($userData);

        if ($resCount <= 0) {
            return;
        }

        $now = now()->format('Y-m-d H:i:s');
        $reservations = Reservation::factory()->count($resCount)->make([
            'reserver_id' => $user->id,
            'reserver_type' => User::class,
        ])->map(fn ($r) => array_merge($r->getAttributes(), [
            'start_time' => $r->start_time->format('Y-m-d H:i:s'),
            'end_time' => $r->end_time->format('Y-m-d H:i:s'),
            'created_at' => $now,
            'updated_at' => $now,
        ]))->toArray();

        Reservation::insert($reservations);
    }
}
