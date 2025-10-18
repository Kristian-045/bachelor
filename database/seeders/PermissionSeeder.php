<?php

namespace Database\Seeders;

use App\Models\Permission;
use Illuminate\Database\Seeder;

class PermissionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */

    // code = action_model_scope
    public static array $user_permissions = [
        [
            'name' => 'Vymazať iného uživateľa',
            'code' => 'delete_user_global',
            'section' => 'user',
        ],
        [
            'name' => 'Editovať iného uživateľa',
            'code' => 'edit_user_global',
            'section' => 'user',
        ],
        [
            'name' => 'Vidieť iného uživateľa',
            'code' => 'view_user_global',
            'section' => 'user',
        ],
    ];

    public static array $sport_field_permissions = [
        [
            'name' => 'Vytvoriť sportovište',
            'code' => 'create_sport_field_global',
            'section' => 'sport_field',
        ],
        [
            'name' => 'Editovať sportovište',
            'code' => 'edit_sport_field_global',
            'section' => 'sport_field',
        ],
        [
            'name' => 'Vymazať sportovište',
            'code' => 'delete_sport_field_global',
            'section' => 'sport_field',
        ],
    ];

    public static array $sport_field_unavailabilities = [
        [
            'name' => 'Vytvoriť nedostupnosť športového ihriska globálne',
            'code' => 'create_sport_field_unavailabilities_global',
            'section' => 'sport_field_unavailabilities',
        ],
        [
            'name' => 'Editovať nedostupnosť športového ihriska globálne',
            'code' => 'edit_sport_field_unavailabilities_global',
            'section' => 'sport_field_unavailabilities',
        ],
        [
            'name' => 'Vymazať nedostupnosť športového ihriska globálne',
            'code' => 'delete_sport_field_unavailabilities_global',
            'section' => 'sport_field_unavailabilities',
        ],
    ];

    public static array $role_permissions = [
        [
            'name' => 'Vidieť role globálne',
            'code' => 'see_role_global',
            'section' => 'role',
        ],
        [
            'name' => 'Vytvoriť rolu globálne',
            'code' => 'create_role_global',
            'section' => 'role',
        ],
        [
            'name' => 'Editovať rolu globálne',
            'code' => 'edit_role_global',
            'section' => 'role',
        ],
        [
            'name' => 'Vymazať rolu globálne',
            'code' => 'delete_role_global',
            'section' => 'role',
        ],
        [
            'name' => 'Vidieť role',
            'code' => 'see_role_group',
            'section' => 'role',
        ],
        [
            'name' => 'Vytvoriť rolu',
            'code' => 'create_role_group',
            'section' => 'role',
        ],
        [
            'name' => 'Editovať rolu',
            'code' => 'edit_role_group',
            'section' => 'role',
        ],
        [
            'name' => 'Vymazať rolu',
            'code' => 'delete_role_group',
            'section' => 'role',
        ],
    ];

    public static array $permissions_permissions = [
        [
            'name' => 'Editovať rolu globálne',
            'code' => 'edit_permission_global',
            'section' => 'permission',
        ],
    ];

    public static array $group_permissions = [
        [
            'name' => 'Editovať skupinu',
            'code' => 'edit_group_group',
            'section' => 'group',
        ],
        [
            'name' => 'Vymazať skupinu',
            'code' => 'delete_group_group',
            'section' => 'group',
        ],
        [
            'name' => 'Vidieť skryté skupiny',
            'code' => 'view_all_group_global',
            'section' => 'group',
        ],
        [
            'name' => 'Vytvoriť skupinu globálne',
            'code' => 'create_group_global',
            'section' => 'group',
        ],
        [
            'name' => 'Editovať skupinu globálne',
            'code' => 'edit_group_global',
            'section' => 'group',
        ],
        [
            'name' => 'Vymazať skupinu globálne',
            'code' => 'delete_group_global',
            'section' => 'group',
        ],
    ];

    public static array $group_user_permissions = [
        [
            'name' => 'Vidieť členov skupiny globálne',
            'code' => 'see_group-user_global',
            'section' => 'group_user',
        ],
        [
            'name' => 'Manažovanie členov skupiny globálne',
            'code' => 'manage_group-user_global',
            'section' => 'group_user',
        ],
        [
            'name' => 'Vidieť členov Skupiny',
            'code' => 'see_group-user_group',
            'section' => 'group_user',
        ],
        [
            'name' => 'Manažovanie členov Skupiny',
            'code' => 'manage_group-user_group',
            'section' => 'group_user',
        ],
    ];

    public static array $reservation_permissions = [
        [
            'name' => 'Vytvoriť rezerváciu pre všetkých',
            'code' => 'create_reservation_global',
            'section' => 'reservation',
        ],
        [
            'name' => 'Editovať rezerváciu pre všetkých',
            'code' => 'edit_reservation_global',
            'section' => 'reservation',
        ],
        [
            'name' => 'Vymazať rezerváciu pre všetkých',
            'code' => 'delete_reservation_global',
            'section' => 'reservation',
        ],
        [
            'name' => 'Vytvoriť rezerváciu pre skupinu',
            'code' => 'create_reservation_group',
            'section' => 'reservation',
        ],
        [
            'name' => 'Editovať rezerváciu pre skupinu',
            'code' => 'edit_reservation_group',
            'section' => 'reservation',
        ],
        [
            'name' => 'Vymazať rezerváciu pre skupinu',
            'code' => 'delete_reservation_group',
            'section' => 'reservation',
        ],
    ];

    public static array $recurring_reservation_permissions = [
        [
            'name' => 'Vytvoriť opakujúcu rezerváciu pre hocikoho',
            'code' => 'create_recurring_reservation_global',
            'section' => 'recurring_reservation',
        ],
        [
            'name' => 'Editovať opakujúcu rezerváciu pre hocikoho',
            'code' => 'edit_recurring_reservation_global',
            'section' => 'recurring_reservation',
        ],
        [
            'name' => 'Vymazať opakujúcu rezerváciu pre hocikoho',
            'code' => 'delete_recurring_reservation_global',
            'section' => 'recurring_reservation',
        ],
        [
            'name' => 'Vytvoriť opakujúcu rezerváciu pre skupinu',
            'code' => 'create_recurring_reservation_group',
            'section' => 'recurring_reservation',
        ],
        [
            'name' => 'Editovať opakujúcu rezerváciu pre skupinu',
            'code' => 'edit_recurring_reservation_group',
            'section' => 'recurring_reservation',
        ],
        [
            'name' => 'Vymazať opakujúcu rezerváciu pre skupinu',
            'code' => 'delete_recurring_reservation_group',
            'section' => 'recurring_reservation',
        ],
    ];

    public function run(): void
    {
        Permission::insert([
            ...self::$user_permissions,
            ...self::$sport_field_permissions,
            ...self::$sport_field_unavailabilities,
            ...self::$role_permissions,
            ...self::$permissions_permissions,
            ...self::$group_permissions,
            ...self::$reservation_permissions,
            ...self::$recurring_reservation_permissions,
            ...self::$group_user_permissions,
        ]);
    }
}
