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
    public static $system_group_data = [
        'name' => 'system',
        'is_public' => false,
    ];

    public static $group_names = [
        'Volleyball club',
        'Football club',
        'Tennis club',
        'Basketball club',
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

            foreach (self::$group_names as $group_name) {
                $sport_field_ids = SportField::inRandomOrder()
                    ->take(2)
                    ->pluck('id')
                    ->toArray();

                $group = Group::factory()
                    ->has(Reservation::factory()->count(70)->forSportFields($sport_field_ids))
                    ->has(RecurringReservation::factory()->count(2))
                    ->create(['name' => $group_name]);
                $this->createDefaultRoles($group);
            }
            $group = Group::factory()->create(['name' => 'Youth', 'parent_id' => 4]);
            $this->createDefaultRoles($group);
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

    public function createDefaultRoles($group)
    {
        RoleService::createDefaultRolesForGroup($group);
    }
}
