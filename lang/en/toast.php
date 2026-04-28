<?php

return [
    // General
    'you-dont-have-permission' => 'You do not have permission',

    // GroupService
    'group_created_successfully' => 'Group created successfully',
    'failed_to_create_group' => 'Failed to create group',
    'group_updated_successfully' => 'Group updated successfully',
    'failed_to_update_group' => 'Failed to update group',
    'group_deleted_successfully' => 'Group deleted successfully',
    'failed_to_delete_group' => 'Failed to delete group',
    'group_restored_successfully' => 'Group restored successfully',
    'failed_to_restore_group' => 'Failed to restore group',

    // GroupUserService
    'no_users_provided' => 'No users provided',
    'no_default_role_configured' => 'No default role configured',
    'users_added_to_group' => 'Users added to group',
    'failed_to_attach_users' => 'Failed to attach users',
    'role_updated' => 'Role updated',
    'failed_to_update_role' => 'Failed to update role',
    'user_removed_from_group' => 'User removed from group',
    'failed_to_remove_user_from_group' => 'Failed to remove user from group',
    'invalid_role' => 'The specified role does not exist in this group.',

    // RoleService
    'role_created_successfully' => 'Role created successfully',
    'failed_to_create_role' => 'Failed to create role',
    'role_updated_successfully' => 'Role updated successfully',
    'role_deleted_successfully' => 'Role deleted successfully',
    'failed_to_delete_role' => 'Failed to delete role',
    'warning_default_role' => 'This role cannot be deleted because it is set as default.',

    // ReservationService
    'reservation_created_successfully' => 'Reservation created successfully',
    'reservation_created_successfully_needs_verification' => 'Reservation created, but needs verification. Check your email.',
    'failed_to_create_reservation' => 'Failed to create reservation',
    'reservation_updated_successfully' => 'Reservation updated successfully',
    'failed_to_update_reservation' => 'Failed to update reservation',
    'reservation_deleted_successfully' => 'Reservation deleted successfully',
    'failed_to_delete_reservation' => 'Failed to delete reservation',
    'reservation_successfully_verified' => 'Reservation successfully verified!',
    'reservation_already_verified' => 'Reservation already verified.',
    'failed_to_verify_reservation' => 'Failed to verify reservation',
    'email_verified' => 'Your email has been successfully verified!',

    // ReservationTemplateService
    'reservation_template_created_successfully' => 'Recurring reservation created successfully.',
    'failed_to_create_reservation_template' => 'Failed to create recurring reservation.',
    'reservation_template_updated_successfully' => 'Recurring reservation updated successfully.',
    'failed_to_update_reservation_template' => 'Failed to update recurring reservation.',
    'reservation_template_deleted_successfully' => 'Recurring reservation deleted successfully.',
    'failed_to_delete_reservation_template' => 'Failed to delete recurring reservation.',
    'reservations_generated_successfully' => 'Successfully generated :count reservations',
    'reservations_generated_with_conflicts' => 'Generated :generated reservations, :skipped skipped due to conflicts',
    'failed_to_generate_reservations' => 'Failed to generate reservations',

    // SportFieldService
    'sport_field_created_successfully' => 'Sport field created successfully',
    'failed_to_create_sport_field' => 'Failed to create sport field',
    'sport_field_updated_successfully' => 'Sport field updated successfully',
    'failed_to_update_sport_field' => 'Failed to update sport field',
    'sport_field_update_opening_hours_conflict' => '{1} Opening hours update will affect one future reservation.|[2,4] Opening hours update will affect :count future reservations.|[5,*] Opening hours update will affect :count future reservations.',
    'sport_field_deleted_successfully' => 'Sport field deleted successfully',
    'failed_to_delete_sport_field' => 'Failed to delete sport field',

    // ProfileService
    'profile_updated_successfully' => 'Profile updated successfully',
    'failed_to_update_profile' => 'Failed to update profile',

    // UserService
    'user_deleted_successfully' => 'User deleted successfully',
    'failed_to_delete_user' => 'Failed to delete user',
    'user_not_deactivated' => 'User is not deactivated',
    'user_restored_successfully' => 'User restored successfully',
    'failed_to_restore_user' => 'Failed to restore user',
    'calendar_token_regenerated_successfully' => 'Calendar link has been regenerated',
    'failed_to_regenerate_calendar_token' => 'Failed to regenerate calendar link',

    // SportFieldUnavailabilityService
    'sport_field_unavailability_created_successfully' => 'Sport field unavailability created successfully',
    'failed_to_create_sport_field_unavailability' => 'Failed to create sport field unavailability',
    'sport_field_unavailability_updated_successfully' => 'Sport field unavailability updated successfully',
    'failed_to_update_sport_field_unavailability' => 'Failed to update sport field unavailability',
    'sport_field_unavailability_deleted_successfully' => 'Sport field unavailability deleted successfully',
    'failed_to_delete_sport_field_unavailability' => 'Failed to delete sport field unavailability',

    // GuestService
    'guest_created_successfully' => 'Guest created successfully',
    'failed_to_create_guest' => 'Failed to create guest',
    'guest_updated_successfully' => 'Guest updated successfully',
    'failed_to_update_guest' => 'Failed to update guest',
    'guest_deleted_successfully' => 'Guest deleted successfully',
    'failed_to_delete_guest' => 'Failed to delete guest',
    'guest_restored_successfully' => 'Guest restored successfully',
    'failed_to_restore_guest' => 'Failed to restore guest',

    // SettingService
    'setting_updated_successfully' => 'Setting updated successfully',
    'failed_to_update_setting' => 'Failed to update setting',
    'setting_not_found' => 'Setting not found',
    'invalid_setting_value' => 'Invalid setting value',
    'value_must_be_date' => 'Value must be a date',
    'value_must_be_boolean' => 'Value must be true/false',
    'value_must_be_numeric' => 'Value must be numeric',
    'value_must_be_string' => 'Value must be a string',

    // CapacityService - attendees
    'already_attending_self' => 'You are already attending this reservation',
    'already_attending_other' => 'This user is already attending',
    'attend_success_self' => 'You have been successfully added to the reservation',
    'attend_success_other' => 'User has been successfully added to the reservation',
    'attend_error_self' => 'Failed to add you to the reservation',
    'attend_error_other' => 'Failed to add user to the reservation',
    'not_attending_self' => 'You are not attending this reservation',
    'not_attending_other' => 'This user is not attending',
    'remove_attend_success_self' => 'Your attendance has been cancelled',
    'remove_attend_success_other' => 'User attendance has been cancelled',
    'remove_attend_error_self' => 'Failed to cancel your attendance',
    'remove_attend_error_other' => 'Failed to cancel user attendance',
    'attendee_no_user_selected' => 'No user selected.',
    'attendee_user_not_found' => 'Selected user not found.',
    'capacity_reservation_full' => 'This reservation is already full.',
    'cannot_attend_template' => 'You cannot attend a recurring reservation template directly.',
];
