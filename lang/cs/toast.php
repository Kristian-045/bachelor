<?php

return [
    // General
    'you-dont-have-permission' => 'Nemáš oprávnění',

    // GroupService
    'group_created_successfully' => 'Skupina byla úspěšně vytvořena',
    'failed_to_create_group' => 'Nepodařilo se vytvořit skupinu',
    'group_updated_successfully' => 'Skupina byla úspěšně aktualizována',
    'failed_to_update_group' => 'Nepodařilo se aktualizovat skupinu',
    'group_deleted_successfully' => 'Skupina byla úspěšně deaktivována',
    'failed_to_delete_group' => 'Nepodařilo se deaktivovat skupinu',
    'group_restored_successfully' => 'Skupina byla úspěšně obnovena',
    'failed_to_restore_group' => 'Nepodařilo se obnovit skupinu',

    // GroupUserService
    'no_users_provided' => 'Nebyli poskytnuti žádní uživatelé',
    'no_default_role_configured' => 'Není nastavena výchozí role',
    'users_added_to_group' => 'Uživatelé byli přidáni do skupiny',
    'failed_to_attach_users' => 'Nepodařilo se připojit uživatele',
    'role_updated' => 'Role byla aktualizována',
    'failed_to_update_role' => 'Nepodařilo se aktualizovat roli',
    'user_removed_from_group' => 'Uživatel byl odebrán ze skupiny',
    'failed_to_remove_user_from_group' => 'Nepodařilo se odebrat uživatele ze skupiny',
    'invalid_role' => 'Zadaná role neexistuje v této skupině.',

    // RoleService
    'role_created_successfully' => 'Role byla úspěšně vytvořena',
    'failed_to_create_role' => 'Nepodařilo se vytvořit roli',
    'role_updated_successfully' => 'Role byla úspěšně aktualizována',
    'role_deleted_successfully' => 'Role byla úspěšně odstraněna',
    'failed_to_delete_role' => 'Nepodařilo se odstranit roli',
    'warning_default_role' => 'Tuto roli nelze odstranit, protože je nastavena jako výchozí.',

    // ReservationService
    'reservation_created_successfully' => 'Rezervace byla úspěšně vytvořena',
    'reservation_created_successfully_needs_verification' => 'Rezervace byla vytvořena, ale vyžaduje ověření. Zkontrolujte prosím svůj e-mail.',
    'failed_to_create_reservation' => 'Nepodařilo se vytvořit rezervaci',
    'reservation_updated_successfully' => 'Rezervace byla úspěšně aktualizována',
    'failed_to_update_reservation' => 'Nepodařilo se aktualizovat rezervaci',
    'reservation_deleted_successfully' => 'Rezervace byla úspěšně odstraněna',
    'failed_to_delete_reservation' => 'Nepodařilo se odstranit rezervaci',
    'reservation_successfully_verified' => 'Rezervace byla úspěšně ověřena!',
    'reservation_already_verified' => 'Rezervace již byla ověřena.',
    'failed_to_verify_reservation' => 'Nepodařilo se ověřit rezervaci',
    'email_verified' => 'Váš e-mail byl úspěšně ověřen!',

    // ReservationTemplateService
    'reservation_template_created_successfully' => 'Opakovaná rezervace byla úspěšně vytvořena.',
    'failed_to_create_reservation_template' => 'Opakovanou rezervaci se nepodařilo vytvořit.',
    'reservation_template_updated_successfully' => 'Opakovaná rezervace byla úspěšně aktualizována.',
    'failed_to_update_reservation_template' => 'Opakovanou rezervaci se nepodařilo aktualizovat.',
    'reservation_template_deleted_successfully' => 'Opakovaná rezervace byla úspěšně odstraněna.',
    'failed_to_delete_reservation_template' => 'Opakovanou rezervaci se nepodařilo odstranit.',
    'reservations_generated_successfully' => 'Úspěšně vygenerováno :count rezervací',
    'reservations_generated_with_conflicts' => 'Vygenerováno :generated rezervací, :skipped přeskočeno kvůli konfliktům',
    'failed_to_generate_reservations' => 'Nepodařilo se vygenerovat rezervace',

    // SportFieldService
    'sport_field_created_successfully' => 'Sportoviště bylo úspěšně vytvořeno',
    'failed_to_create_sport_field' => 'Nepodařilo se vytvořit sportoviště',
    'sport_field_updated_successfully' => 'Sportoviště bylo úspěšně aktualizováno',
    'failed_to_update_sport_field' => 'Nepodařilo se aktualizovat sportoviště',
    'sport_field_update_opening_hours_conflict' => '{1} Aktualizace otevírací doby ovlivní jednu budoucí rezervaci.|[2,4] Aktualizace otevírací doby ovlivní :count budoucí rezervace.|[5,*] Aktualizace otevírací doby ovlivní :count budoucích rezervací.',
    'sport_field_deleted_successfully' => 'Sportoviště bylo úspěšně smazáno',
    'failed_to_delete_sport_field' => 'Nepodařilo se smazat sportoviště',

    // ProfileService
    'profile_updated_successfully' => 'Profil byl úspěšně aktualizován',
    'failed_to_update_profile' => 'Nepodařilo se aktualizovat profil',

    // UserService
    'user_deleted_successfully' => 'Uživatel byl úspěšně deaktivován',
    'failed_to_delete_user' => 'Nepodařilo se deaktivovat uživatele',
    'user_not_deactivated' => 'Uživatel není deaktivován',
    'user_restored_successfully' => 'Uživatel byl úspěšně obnoven',
    'failed_to_restore_user' => 'Nepodařilo se obnovit uživatele',
    'calendar_token_regenerated_successfully' => 'Odkaz na kalendář byl úspěšně vygenerován',
    'failed_to_regenerate_calendar_token' => 'Nepodařilo se vygenerovat nový odkaz na kalendář',

    // SportFieldUnavailabilityService
    'sport_field_unavailability_created_successfully' => 'Nedostupnost sportoviště byla úspěšně vytvořena',
    'failed_to_create_sport_field_unavailability' => 'Nepodařilo se vytvořit nedostupnost sportoviště',
    'sport_field_unavailability_updated_successfully' => 'Nedostupnost sportoviště byla úspěšně aktualizována',
    'failed_to_update_sport_field_unavailability' => 'Nepodařilo se aktualizovat nedostupnost sportoviště',
    'sport_field_unavailability_deleted_successfully' => 'Nedostupnost sportoviště byla úspěšně odstraněna',
    'failed_to_delete_sport_field_unavailability' => 'Nepodařilo se odstranit nedostupnost sportoviště',

    // GuestService
    'guest_created_successfully' => 'Host byl úspěšně vytvořen',
    'failed_to_create_guest' => 'Nepodařilo se vytvořit hosta',
    'guest_updated_successfully' => 'Host byl úspěšně upraven',
    'failed_to_update_guest' => 'Nepodařilo se upravit hosta',
    'guest_deleted_successfully' => 'Host byl úspěšně deaktivován',
    'failed_to_delete_guest' => 'Nepodařilo se deaktivovat hosta',
    'guest_restored_successfully' => 'Host byl úspěšně obnoven',
    'failed_to_restore_guest' => 'Nepodařilo se obnovit hosta',

    // SettingService
    'setting_updated_successfully' => 'Nastavení bylo úspěšně aktualizováno',
    'failed_to_update_setting' => 'Nepodařilo se aktualizovat nastavení',
    'setting_not_found' => 'Nastavení nebylo nalezeno',
    'invalid_setting_value' => 'Hodnota nastavení není platná',
    'value_must_be_date' => 'Hodnota musí být datum',
    'value_must_be_boolean' => 'Hodnota musí být pravda/nepravda',
    'value_must_be_numeric' => 'Hodnota musí být číslo',
    'value_must_be_string' => 'Hodnota musí být text',

    // CapacityService - attendees
    'already_attending_self' => 'Již se účastníte této rezervace',
    'already_attending_other' => 'Tento uživatel je již přihlášen',
    'attend_success_self' => 'Byli jste úspěšně přihlášeni',
    'attend_success_other' => 'Uživatel byl úspěšně přihlášen',
    'attend_error_self' => 'Nepodařilo se vás přihlásit',
    'attend_error_other' => 'Nepodařilo se přihlásit uživatele',
    'not_attending_self' => 'Nejste přihlášeni k této rezervaci',
    'not_attending_other' => 'Tento uživatel není přihlášen',
    'remove_attend_success_self' => 'Vaše účast byla zrušena',
    'remove_attend_success_other' => 'Účast uživatele byla zrušena',
    'remove_attend_error_self' => 'Nepodařilo se zrušit vaši účast',
    'remove_attend_error_other' => 'Nepodařilo se zrušit účast uživatele',
    'attendee_no_user_selected' => 'Nebyl vybrán žádný uživatel.',
    'attendee_user_not_found' => 'Vybraný uživatel nebyl nalezen.',
    'capacity_reservation_full' => 'Tato rezervace je již plně obsazena.',
    'cannot_attend_template' => 'Nemůžete se zúčastnit přímo šablony opakující se rezervace.',
];
