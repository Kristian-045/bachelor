<?php

namespace Database\Seeders;

use App\Models\Permission;
use Illuminate\Database\Seeder;

class PermissionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */

    // Permissions structure: name, code (action_model_scope), action, model, scope
    public static array $user_permissions = [
        [
            'name' => 'Manažovať iného uživateľa',
            'code' => 'manage_user_global',
            'action' => 'manage',
            'model' => 'user',
            'scope' => 'global',
        ],
        [
            'name' => 'Vidieť informácie o užívateľoch',
            'code' => 'view_user_global',
            'action' => 'view',
            'model' => 'user',
            'scope' => 'global',
        ],
    ];

    public static array $sport_field_permissions = [
        [
            'name' => 'Manažovať sportovište',
            'code' => 'manage_sport_field_global',
            'action' => 'manage',
            'model' => 'sport_field',
            'scope' => 'global',
        ],
    ];

    public static array $role_permissions = [
        [
            'name' => 'Manažovať rolu',
            'code' => 'manage_role_group',
            'action' => 'manage',
            'model' => 'role',
            'scope' => 'group',
        ],
        [
            'name' => 'Manažovať role globálne',
            'code' => 'manage_role_global',
            'action' => 'manage',
            'model' => 'role',
            'scope' => 'global',
        ],
    ];

    public static array $permissions_permissions = [
        [
            'name' => 'Manažovať globálne oprávnenia',
            'code' => 'manage_global_permission_global',
            'action' => 'manage_global',
            'model' => 'permission',
            'scope' => 'global',
        ],
    ];

    public static array $group_permissions = [
        [
            'name' => 'Vidieť skryté skupiny globálne',
            'code' => 'view_hidden_group_global',
            'action' => 'view_hidden',
            'model' => 'group',
            'scope' => 'global',
        ],
        [
            'name' => 'Vytvoriť skupinu globálne',
            'code' => 'create_group_global',
            'action' => 'create',
            'model' => 'group',
            'scope' => 'global',
        ],
        [
            'name' => 'Update skupinu globálne',
            'code' => 'update_group_global',
            'action' => 'update',
            'model' => 'group',
            'scope' => 'global',
        ],
        [
            'name' => 'Vymazať skupinu globálne',
            'code' => 'delete_group_global',
            'action' => 'delete',
            'model' => 'group',
            'scope' => 'global',
        ],
        [
            'name' => 'Obnoviť skupinu globálne',
            'code' => 'restore_group_global',
            'action' => 'restore',
            'model' => 'group',
            'scope' => 'global',
        ],
        [
            'name' => 'Editovať skupinu',
            'code' => 'update_group_group',
            'action' => 'update',
            'model' => 'group',
            'scope' => 'group',
        ],
        [
            'name' => 'Vymazať skupinu',
            'code' => 'delete_group_group',
            'action' => 'delete',
            'model' => 'group',
            'scope' => 'group',
        ],
    ];

    public static array $group_user_permissions = [
        [
            'name' => 'Manažovanie členov Skupiny',
            'code' => 'manage_group_user_group',
            'action' => 'manage',
            'model' => 'group_user',
            'scope' => 'group',
        ],
        [
            'name' => 'Manažovanie členov skupiny globálne',
            'code' => 'manage_group_user_global',
            'action' => 'manage',
            'model' => 'group_user',
            'scope' => 'global',
        ],
    ];

    public static array $reservation_permissions = [
        [
            'name' => 'Manažovanie rezervácií',
            'code' => 'manage_reservation_group',
            'action' => 'manage',
            'model' => 'reservation',
            'scope' => 'group',
        ],
        [
            'name' => 'Manažovanie rezervácií',
            'code' => 'manage_reservation_global',
            'action' => 'manage',
            'model' => 'reservation',
            'scope' => 'global',
        ],
        [
            'name' => 'Spravovat staré rezervace',
            'code' => 'manage_old_reservation_global',
            'action' => 'manage_old',
            'model' => 'reservation',
            'scope' => 'global',
        ],
        [
            'name' => 'Vytvářet bez omezení do budoucna',
            'code' => 'unlimited_future_reservation_global',
            'action' => 'unlimited_future',
            'model' => 'reservation',
            'scope' => 'global',
        ],
    ];

    public static array $capacity_reservation_permissions = [
        [
            'name' => 'Spravovať kapacitné rezervace',
            'code' => 'manage_capacity_reservation_group',
            'action' => 'manage',
            'model' => 'capacity_reservation',
            'scope' => 'group',
        ],
        [
            'name' => 'Spravovať kapacitné rezervace globálne',
            'code' => 'manage_capacity_reservation_global',
            'action' => 'manage',
            'model' => 'capacity_reservation',
            'scope' => 'global',
        ],
    ];

    public static array $unavailability_permissions = [
        [
            'name' => 'Spravovať nedostupnosť globálne',
            'code' => 'manage_unavailability_global',
            'action' => 'manage',
            'model' => 'unavailability',
            'scope' => 'global',
        ],
    ];

    public static array $reservation_template_permissions = [
        [
            'name' => 'Manažovanie opakujúcich rezervácií',
            'code' => 'manage_reservation_template_group',
            'action' => 'manage',
            'model' => 'reservation_template',
            'scope' => 'group',
        ],
        [
            'name' => 'Manažovanie opakujúcich rezervácií',
            'code' => 'manage_reservation_template_global',
            'action' => 'manage',
            'model' => 'reservation_template',
            'scope' => 'global',
        ],
    ];

    public static array $setting_permissions = [
        [
            'name' => 'Manažovanie nastavení',
            'code' => 'manage_setting_global',
            'action' => 'manage',
            'model' => 'setting',
            'scope' => 'global',
        ]
    ];

    public static array $guest_permissions = [
        [
            'name' => 'Manažovať hostí globálne',
            'code' => 'manage_guest_global',
            'action' => 'manage',
            'model' => 'guest',
            'scope' => 'global',
        ],
        [
            'name' => 'Vidieť hostí',
            'code' => 'view_guest_global',
            'action' => 'view',
            'model' => 'guest',
            'scope' => 'global',
        ],
    ];

    public function run(): void
    {
        $all = array_merge(
            self::$group_permissions,
            self::$role_permissions,
            self::$group_user_permissions,
            self::$reservation_permissions,
            self::$capacity_reservation_permissions,
            self::$unavailability_permissions,
            self::$reservation_template_permissions,
            self::$sport_field_permissions,
            self::$user_permissions,
            self::$guest_permissions,
            self::$permissions_permissions,
            self::$setting_permissions,
        );

        Permission::insert($all);
    }
}
