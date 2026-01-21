<?php

namespace Database\Seeders;

use App\Models\Group;
use App\Models\Permission;
use App\Models\RecurringReservation;
use App\Models\Reservation;
use App\Models\SportField;
use App\Services\RoleService;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Seeder;

class GroupSeeder extends Seeder
{
    public static array $system_group_data = [
        'name' => 'system',
        'is_public' => false,
    ];

    public static array $group_sport_fields = [
        'Volleyball club'  => ['Volleyball Court'],
        'Football club'    => ['Soccer Field'],
        'Tennis club'      => ['Tennis Court 1', 'Tennis Court 2'],
        'Basketball club'  => ['Main Gym', 'Secondary Gym'],
    ];

    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // prevent running observer
        Model::withoutEvents(function () {
            $system_group = Group::factory()->create(self::$system_group_data);
            $this->createSystemRoles($system_group);

            foreach (self::$group_sport_fields as $group_name => $sport_fields) {
                $sport_field_ids = SportField::wherein('name', $sport_fields)
                    ->pluck('id')
                    ->toArray();

                $group = Group::factory()
                    ->has(Reservation::factory()->count(70)->forSportFields($sport_field_ids))
                    ->has(RecurringReservation::factory()->count(2))
                    ->create(['name' => $group_name]);
                $this->createDefaultRoles($group);
            }
        });
    }

    public function createSystemRoles($system_group): void
    {
        $admin_role = $system_group->roles()->create([
            'name' => 'admin',
        ]);
        $permissions = Permission::all();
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
        RoleService::createDefaultRolesForGroup($group);
    }
}
