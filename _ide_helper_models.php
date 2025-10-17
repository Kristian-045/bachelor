<?php

// @formatter:off
// phpcs:ignoreFile
/**
 * A helper file for your Eloquent Models
 * Copy the phpDocs from this file to the correct Model,
 * And remove them from this file, to prevent double declarations.
 *
 * @author Barry vd. Heuvel <barryvdh@gmail.com>
 */


namespace App\Models{
/**
 * @property int $id
 * @property string $name
 * @property string|null $description
 * @property string|null $image_url
 * @property array<array-key, mixed>|null $contact_information
 * @property string|null $rules
 * @property bool $is_public
 * @property int|null $created_by
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property int|null $parent_id
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\GroupUser> $groupUsers
 * @property-read int|null $group_users_count
 * @property-read Group|null $parent
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\RecurringReservation> $recurringReservations
 * @property-read int|null $recurring_reservations_count
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\Reservation> $reservations
 * @property-read int|null $reservations_count
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\Role> $roles
 * @property-read int|null $roles_count
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\User> $users
 * @property-read int|null $users_count
 * @method static \Database\Factories\GroupFactory factory($count = null, $state = [])
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Group newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Group newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Group query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Group visibleTo(?\App\Models\User $user = null)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Group whereContactInformation($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Group whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Group whereCreatedBy($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Group whereDescription($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Group whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Group whereImageUrl($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Group whereIsPublic($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Group whereName($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Group whereParentId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Group whereRules($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Group whereUpdatedAt($value)
 */
	class Group extends \Eloquent {}
}

namespace App\Models{
/**
 * @property int $id
 * @property int $group_id
 * @property int $user_id
 * @property int|null $role_id
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \App\Models\Group $group
 * @property-read \App\Models\Role|null $role
 * @property-read \App\Models\User $user
 * @method static \Illuminate\Database\Eloquent\Builder<static>|GroupUser forGroup($group_id)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|GroupUser newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|GroupUser newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|GroupUser query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|GroupUser whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|GroupUser whereGroupId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|GroupUser whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|GroupUser whereRoleId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|GroupUser whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|GroupUser whereUserId($value)
 */
	class GroupUser extends \Eloquent {}
}

namespace App\Models{
/**
 * @property int $id
 * @property string $name
 * @property string $email
 * @property string $phone
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\Reservation> $reservations
 * @property-read int|null $reservations_count
 * @method static \Database\Factories\GuestFactory factory($count = null, $state = [])
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Guest newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Guest newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Guest query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Guest whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Guest whereEmail($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Guest whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Guest whereName($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Guest wherePhone($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Guest whereUpdatedAt($value)
 */
	class Guest extends \Eloquent {}
}

namespace App\Models{
/**
 * @property int $id
 * @property string $name
 * @property string $code
 * @property string $section
 * @property string|null $description
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\Role> $roles
 * @property-read int|null $roles_count
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Permission newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Permission newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Permission query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Permission scope(string $scope)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Permission whereCode($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Permission whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Permission whereDescription($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Permission whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Permission whereName($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Permission whereSection($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Permission whereUpdatedAt($value)
 */
	class Permission extends \Eloquent {}
}

namespace App\Models{
/**
 * @property int $id
 * @property int $sport_field_id
 * @property string $reserver_type
 * @property int $reserver_id
 * @property string $start_time
 * @property string $end_time
 * @property array<array-key, mixed> $days_of_week
 * @property int $is_active
 * @property int|null $created_by
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \App\Models\User|null $createdBy
 * @property-read \Illuminate\Database\Eloquent\Model|\Eloquent $reserver
 * @property-read \App\Models\SportField $sportField
 * @method static \Database\Factories\RecurringReservationFactory factory($count = null, $state = [])
 * @method static \Illuminate\Database\Eloquent\Builder<static>|RecurringReservation newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|RecurringReservation newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|RecurringReservation query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|RecurringReservation whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|RecurringReservation whereCreatedBy($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|RecurringReservation whereDaysOfWeek($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|RecurringReservation whereEndTime($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|RecurringReservation whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|RecurringReservation whereIsActive($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|RecurringReservation whereReserverId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|RecurringReservation whereReserverType($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|RecurringReservation whereSportFieldId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|RecurringReservation whereStartTime($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|RecurringReservation whereUpdatedAt($value)
 */
	class RecurringReservation extends \Eloquent {}
}

namespace App\Models{
/**
 * @property int $id
 * @property int $sport_field_id
 * @property string $reserver_type
 * @property int $reserver_id
 * @property \Illuminate\Support\Carbon $start_time
 * @property \Illuminate\Support\Carbon $end_time
 * @property string|null $notes
 * @property string $total_cost
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \Illuminate\Database\Eloquent\Model|\Eloquent $reserver
 * @property-read \App\Models\SportField $sportField
 * @method static \Database\Factories\ReservationFactory factory($count = null, $state = [])
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Reservation newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Reservation newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Reservation query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Reservation whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Reservation whereEndTime($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Reservation whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Reservation whereNotes($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Reservation whereReserverId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Reservation whereReserverType($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Reservation whereSportFieldId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Reservation whereStartTime($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Reservation whereTotalCost($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Reservation whereUpdatedAt($value)
 */
	class Reservation extends \Eloquent {}
}

namespace App\Models{
/**
 * @property int $id
 * @property int $group_id
 * @property string $name
 * @property string|null $description
 * @property int $default
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \App\Models\Group $group
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\Permission> $permissions
 * @property-read int|null $permissions_count
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\User> $users
 * @property-read int|null $users_count
 * @method static \Database\Factories\RoleFactory factory($count = null, $state = [])
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Role newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Role newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Role query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Role whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Role whereDefault($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Role whereDescription($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Role whereGroupId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Role whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Role whereName($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Role whereUpdatedAt($value)
 */
	class Role extends \Eloquent {}
}

namespace App\Models{
/**
 * @property int $id
 * @property string $name
 * @property string|null $description
 * @property string|null $image_url
 * @property int|null $capacity
 * @property string|null $hourly_rate
 * @property array<array-key, mixed>|null $opening_hours
 * @property int|null $min_booking_duration
 * @property int|null $max_booking_duration
 * @property array<array-key, mixed>|null $contact_information
 * @property string|null $rules
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\RecurringReservation> $recurringReservations
 * @property-read int|null $recurring_reservations_count
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\Reservation> $reservations
 * @property-read int|null $reservations_count
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\SportFieldUnavailability> $unavailabilities
 * @property-read int|null $unavailabilities_count
 * @method static \Database\Factories\SportFieldFactory factory($count = null, $state = [])
 * @method static \Illuminate\Database\Eloquent\Builder<static>|SportField newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|SportField newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|SportField query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|SportField whereCapacity($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|SportField whereContactInformation($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|SportField whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|SportField whereDescription($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|SportField whereHourlyRate($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|SportField whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|SportField whereImageUrl($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|SportField whereMaxBookingDuration($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|SportField whereMinBookingDuration($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|SportField whereName($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|SportField whereOpeningHours($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|SportField whereRules($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|SportField whereUpdatedAt($value)
 */
	class SportField extends \Eloquent {}
}

namespace App\Models{
/**
 * @property int $id
 * @property int $sport_field_id
 * @property string $start_time
 * @property string $end_time
 * @property string|null $reason
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \App\Models\SportField $sportField
 * @method static \Database\Factories\SportFieldUnavailabilityFactory factory($count = null, $state = [])
 * @method static \Illuminate\Database\Eloquent\Builder<static>|SportFieldUnavailability newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|SportFieldUnavailability newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|SportFieldUnavailability query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|SportFieldUnavailability whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|SportFieldUnavailability whereEndTime($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|SportFieldUnavailability whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|SportFieldUnavailability whereReason($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|SportFieldUnavailability whereSportFieldId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|SportFieldUnavailability whereStartTime($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|SportFieldUnavailability whereUpdatedAt($value)
 */
	class SportFieldUnavailability extends \Eloquent {}
}

namespace App\Models{
/**
 * @property int $id
 * @property string $name
 * @property string|null $phone
 * @property string $email
 * @property \Illuminate\Support\Carbon|null $email_verified_at
 * @property string $password
 * @property string|null $remember_token
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property string|null $two_factor_secret
 * @property string|null $two_factor_recovery_codes
 * @property string|null $two_factor_confirmed_at
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\Group> $createdGroups
 * @property-read int|null $created_groups_count
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\RecurringReservation> $createdRecurringReservations
 * @property-read int|null $created_recurring_reservations_count
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\Group> $groups
 * @property-read int|null $groups_count
 * @property-read \Illuminate\Notifications\DatabaseNotificationCollection<int, \Illuminate\Notifications\DatabaseNotification> $notifications
 * @property-read int|null $notifications_count
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\RecurringReservation> $recurringReservations
 * @property-read int|null $recurring_reservations_count
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\Reservation> $reservations
 * @property-read int|null $reservations_count
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\Role> $roles
 * @property-read int|null $roles_count
 * @method static \Database\Factories\UserFactory factory($count = null, $state = [])
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User whereEmail($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User whereEmailVerifiedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User whereName($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User wherePassword($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User wherePhone($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User whereRememberToken($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User whereTwoFactorConfirmedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User whereTwoFactorRecoveryCodes($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User whereTwoFactorSecret($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User whereUpdatedAt($value)
 */
	class User extends \Eloquent {}
}

