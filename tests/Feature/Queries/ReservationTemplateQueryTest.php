<?php

use App\Data\ReservationType;
use App\Models\Group;
use App\Models\Permission;
use App\Models\ReservationTemplate;
use App\Models\Role;
use App\Models\SportField;
use App\Models\User;
use App\Queries\ReservationTemplateQuery;

use function Pest\Laravel\actingAs;

beforeEach(function () {
    $this->user = User::factory()->create();
});

describe('ReservationTemplateQuery', function () {
    it('filters user own reservation templates when applyPermissionScope is used', function () {
        $template = ReservationTemplate::factory()->create([
            'reserver_id' => $this->user->id,
            'reserver_type' => User::class,
        ]);

        actingAs($this->user);

        $queryHelper = new ReservationTemplateQuery;
        $results = $queryHelper->applyPermissionScope($queryHelper->query(), 'reservation_template')->get();

        expect($results->pluck('id'))->toContain($template->id);
    });

    it('filters group reservation templates when applyPermissionScope is used', function () {
        $group = Group::factory()->create();
        $role = Role::factory()->create(['group_id' => $group->id]);
        $role->permissions()->attach(Permission::where('code', 'manage_reservation_template_group')->first());
        $this->user->groups()->attach($group, ['role_id' => $role->id]);

        $template = ReservationTemplate::factory()->create([
            'reserver_id' => $group->id,
            'reserver_type' => Group::class,
        ]);

        actingAs($this->user);

        $queryHelper = new ReservationTemplateQuery;
        $results = $queryHelper->applyPermissionScope($queryHelper->query(), 'reservation_template')->get();

        expect($results->pluck('id'))->toContain($template->id);
    });

    it('filters by reservers', function () {
        $user1 = User::factory()->create();
        $user2 = User::factory()->create();

        $temp1 = ReservationTemplate::factory()->create([
            'reserver_id' => $user1->id,
            'reserver_type' => User::class,
        ]);
        $temp2 = ReservationTemplate::factory()->create([
            'reserver_id' => $user2->id,
            'reserver_type' => User::class,
        ]);

        $queryHelper = new ReservationTemplateQuery;

        // Filter for user 1
        $results = $queryHelper->query(['filter' => ['reservers' => "User:{$user1->id}"]])->get();
        expect($results->pluck('id'))->toContain($temp1->id)->not->toContain($temp2->id);

        // Filter for both
        $results = $queryHelper->query(['filter' => ['reservers' => ["User:{$user1->id}", "User:{$user2->id}"]]])->get();
        expect($results->pluck('id'))->toContain($temp1->id, $temp2->id);

        // Filter by array of arrays
        $results = $queryHelper->query(['filter' => ['reservers' => [['reserver_id' => $user1->id, 'reserver_type' => User::class]]]])->get();
        expect($results->pluck('id'))->toContain($temp1->id)->not->toContain($temp2->id);

        // Filter by blank/invalid string that results in empty pairs
        $results = $queryHelper->query(['filter' => ['reservers' => 'invalid']])->get();
        expect($results->pluck('id'))->toContain($temp1->id, $temp2->id);
    });

    it('filters by sport_fields with array', function () {
        $field1 = SportField::factory()->create();
        $field2 = SportField::factory()->create();

        $temp1 = ReservationTemplate::factory()->create(['sport_field_id' => $field1->id]);
        $temp2 = ReservationTemplate::factory()->create(['sport_field_id' => $field2->id]);

        $queryHelper = new ReservationTemplateQuery;

        // Single ID
        $results = $queryHelper->query(['filter' => ['sport_fields' => $field1->id]])->get();
        expect($results->pluck('id'))->toContain($temp1->id)->not->toContain($temp2->id);

        // Array of IDs
        $results = $queryHelper->query(['filter' => ['sport_fields' => [$field1->id, $field2->id]]])->get();
        expect($results->pluck('id'))->toContain($temp1->id, $temp2->id);
    });

    it('filters by date range', function () {
        $temp1 = ReservationTemplate::factory()->create(['from_date' => '2026-01-01', 'until_date' => '2026-02-01']);
        $temp2 = ReservationTemplate::factory()->create(['from_date' => '2026-01-05', 'until_date' => '2026-02-05']);
        $temp3 = ReservationTemplate::factory()->create(['from_date' => '2026-01-10', 'until_date' => '2026-02-10']);

        $queryHelper = new ReservationTemplateQuery;

        // Test from_date filter using Spatie DYNAMIC operator format
        $results = $queryHelper->query(['filter' => [
            'from_date' => '>2026-01-04',
        ]])->get();
        expect($results->pluck('id'))->toContain($temp2->id, $temp3->id)->not->toContain($temp1->id);

        // Test until_date filter
        $results = $queryHelper->query(['filter' => [
            'until_date' => '<2026-02-06',
        ]])->get();
        expect($results->pluck('id'))->toContain($temp1->id, $temp2->id)->not->toContain($temp3->id);
    });

    it('filters by type', function () {
        $tempNormal = ReservationTemplate::factory()->create(['type' => ReservationType::Normal]);
        $tempCapacity = ReservationTemplate::factory()->create(['type' => ReservationType::Capacity]);

        $queryHelper = new ReservationTemplateQuery;

        $results = $queryHelper->query(['filter' => ['type' => ReservationType::Capacity->value]])->get();
        expect($results->pluck('id'))->toContain($tempCapacity->id)->not->toContain($tempNormal->id);
    });

    it('sorts by created_at', function () {
        $tempOld = ReservationTemplate::factory()->create(['created_at' => now()->subDay()]);
        $tempNew = ReservationTemplate::factory()->create(['created_at' => now()]);

        $queryHelper = new ReservationTemplateQuery;

        // Ascending
        $results = $queryHelper->query(['sort' => 'created_at'])->get();
        expect($results[0]->id)->toBe($tempOld->id)
            ->and($results[1]->id)->toBe($tempNew->id);

        // Descending
        $results = $queryHelper->query(['sort' => '-created_at'])->get();
        expect($results[0]->id)->toBe($tempNew->id)
            ->and($results[1]->id)->toBe($tempOld->id);
    });
});
