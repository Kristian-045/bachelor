<?php

namespace Database\Seeders;

use App\Models\Group;
use App\Models\Permission;
use App\Models\Reservation;
use App\Models\SportField;
use App\Services\RoleService;
use Illuminate\Database\Seeder;

class GroupSeeder extends Seeder
{
    public static array $system_group_data = [
        'name' => 'system',
        'is_public' => false,
    ];

    public static array $group_sport_fields = [
        'Volleyball club' => ['Volleyball Court'],
        'Football club' => ['Soccer Field'],
        'Tennis club' => ['Tennis Court 1', 'Tennis Court 2'],
        'Basketball club' => ['Main Gym', 'Secondary Gym'],
    ];

    public function run(): void
    {
        $system_group = Group::factory()->create(self::$system_group_data);
        $this->createSystemRoles($system_group);

        if (config('app.env') === 'production') {
            return;
        }

        foreach (self::$group_sport_fields as $group_name => $sport_fields) {
            $sport_field_ids = SportField::wherein('name', $sport_fields)
                ->pluck('id')
                ->toArray();

            $group = Group::factory()->create(['name' => $group_name]);

            $reservations = Reservation::factory()
                ->count(70)
                ->forSportFields($sport_field_ids)
                ->make([
                    'reserver_id' => $group->id,
                    'reserver_type' => Group::class,
                ])
                ->map(function ($r) {
                    $data = $r->getAttributes();
                    // Explicitly format dates to avoid ISO 8601 serialization in bulk insert
                    $data['start_time'] = $r->start_time->format('Y-m-d H:i:s');
                    $data['end_time'] = $r->end_time->format('Y-m-d H:i:s');
                    $data['created_at'] = now()->format('Y-m-d H:i:s');
                    $data['updated_at'] = now()->format('Y-m-d H:i:s');
                    return $data;
                })
                ->toArray();

            Reservation::insert($reservations);

            $this->createDefaultRoles($group);
        }
    }

    public function createSystemRoles($system_group): void
    {
        $admin_role = $system_group->roles()->create([
            'name' => 'admin',
        ]);
        $permissions = Permission::whereScope('global')->get();
        $admin_role->permissions()->attach($permissions->pluck('id'));

        $manager_role = $system_group->roles()->create([
            'name' => 'manager',
            'default' => true,
        ]);
        $permissions = Permission::where('code', 'like', '%group_global')
            ->orWhere('code', 'like', '%reservation_global');
        $manager_role->permissions()->attach($permissions->pluck('id'));
    }

    public function createDefaultRoles($group): void
    {
        app(RoleService::class)->createDefaultRolesForGroup($group);
    }
}
