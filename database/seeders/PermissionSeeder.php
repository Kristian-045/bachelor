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
            'name' => 'Vidieť iného uživateľa',
            'code' => 'view_user_global',
            'section' => 'user',
        ],
        [
            'name' => 'Update iného uživateľa',
            'code' => 'update_user_global',
            'section' => 'user',
        ],
        [
            'name' => 'Vymazať iného uživateľa',
            'code' => 'delete_user_global',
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
            'name' => 'Update sportovište',
            'code' => 'update_sport_field_global',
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
            'name' => 'Update nedostupnosť športového ihriska globálne',
            'code' => 'update_sport_field_unavailabilities_global',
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
            'name' => 'Vidieť role',
            'code' => 'see_role_group',
            'section' => 'role',
        ],
        [
            'name' => 'Manažovať rolu',
            'code' => 'manage_role_group',
            'section' => 'role',
        ],
        [
            'name' => 'Vidieť role globálne',
            'code' => 'see_role_global',
            'section' => 'role',
        ],
        [
            'name' => 'Manažovať role globálne',
            'code' => 'manage_role_global',
            'section' => 'role',
        ],
    ];

    public static array $permissions_permissions = [
        [
            'name' => 'Update povolenie globálne',
            'code' => 'update_permission_global',
            'section' => 'permission',
        ],
    ];

    public static array $group_permissions = [
        [
            'name' => 'Vidieť skryté skupiny globálne',
            'code' => 'view-all_group_global',
            'section' => 'group',
        ],
        [
            'name' => 'Vytvoriť skupinu globálne',
            'code' => 'create_group_global',
            'section' => 'group',
        ],
        [
            'name' => 'Update skupinu globálne',
            'code' => 'update_group_global',
            'section' => 'group',
        ],
        [
            'name' => 'Vymazať skupinu globálne',
            'code' => 'delete_group_global',
            'section' => 'group',
        ],
        [
            'name' => 'Editovať skupinu',
            'code' => 'update_group_group',
            'section' => 'group',
        ],
        [
            'name' => 'Vymazať skupinu',
            'code' => 'delete_group_group',
            'section' => 'group',
        ],
    ];

    public static array $group_user_permissions = [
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
    ];

    public static array $reservation_permissions = [
        [
            'name' => 'Vytvoriť rezerváciu pre skupinu',
            'code' => 'create_reservation_group',
            'section' => 'reservation',
        ],
        [
            'name' => 'Update rezerváciu pre skupinu',
            'code' => 'update_reservation_group',
            'section' => 'reservation',
        ],
        [
            'name' => 'Vymazať rezerváciu pre skupinu',
            'code' => 'delete_reservation_group',
            'section' => 'reservation',
        ],
        [
            'name' => 'Vytvoriť rezerváciu pre všetkých',
            'code' => 'create_reservation_global',
            'section' => 'reservation',
        ],
        [
            'name' => 'Update rezerváciu pre všetkých',
            'code' => 'update_reservation_global',
            'section' => 'reservation',
        ],
        [
            'name' => 'Vymazať rezerváciu pre všetkých',
            'code' => 'delete_reservation_global',
            'section' => 'reservation',
        ],
    ];

    public static array $recurring_reservation_permissions = [
        [
            'name' => 'Vytvoriť opakujúcu rezerváciu pre skupinu',
            'code' => 'create_recurring_reservation_group',
            'section' => 'recurring_reservation',
        ],
        [
            'name' => 'Update opakujúcu rezerváciu pre skupinu',
            'code' => 'update_recurring_reservation_group',
            'section' => 'recurring_reservation',
        ],
        [
            'name' => 'Vymazať opakujúcu rezerváciu pre skupinu',
            'code' => 'delete_recurring_reservation_group',
            'section' => 'recurring_reservation',
        ],
        [
            'name' => 'Vytvoriť opakujúcu rezerváciu pre hocikoho',
            'code' => 'create_recurring_reservation_global',
            'section' => 'recurring_reservation',
        ],
        [
            'name' => 'Update opakujúcu rezerváciu pre hocikoho',
            'code' => 'update_recurring_reservation_global',
            'section' => 'recurring_reservation',
        ],
        [
            'name' => 'Vymazať opakujúcu rezerváciu pre hocikoho',
            'code' => 'delete_recurring_reservation_global',
            'section' => 'recurring_reservation',
        ],
    ];

    public function run(): void
    {
        $all = array_merge(
            self::$user_permissions,
            self::$sport_field_permissions,
            self::$sport_field_unavailabilities,
            self::$role_permissions,
            self::$permissions_permissions,
            self::$group_permissions,
            self::$reservation_permissions,
            self::$recurring_reservation_permissions,
            self::$group_user_permissions
        );
        $permissions = collect($all)->map(function ($item) {
            // parse code into action, model, scope
            $parts = explode('_', $item['code']);
            $action = $parts[0] ?? null;
            $scope = in_array(end($parts), ['group', 'global']) ? array_pop($parts) : null;
            $model = implode('_', array_slice($parts, 1));
            return array_merge($item, ['action' => $action, 'model' => $model, 'scope' => $scope,]);
        })->toArray();
        Permission::insert($permissions);
    }
}
