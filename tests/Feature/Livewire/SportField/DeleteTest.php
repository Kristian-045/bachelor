<?php

use App\Models\SportField;
use App\Models\User;
use Livewire\Volt\Volt;
use function Pest\Laravel\actingAs;
use function Pest\Laravel\assertDatabaseHas;
use function Pest\Laravel\assertDatabaseMissing;

beforeEach(function () {
    $this->admin = $this->userWithPermission('manage_sport_field_global');
    $this->sportField = SportField::factory()->create();
});

// --- Authorization ---

it('does not show delete button for unauthorized user', function () {
    actingAs(User::factory()->create());

    $this->get(route('sport-field.view', $this->sportField))
        ->assertDontSee(__('Delete sport field'));
});

it('shows delete button for authorized user', function () {
    actingAs($this->admin);

    $this->get(route('sport-field.view', $this->sportField))
        ->assertSee(__('Delete sport field'));
});

// --- Delete component ---

it('deletes sport field and redirects on confirm', function () {
    actingAs($this->admin);

    Volt::test('components.sport-field.delete-sport-field', [
        'sportField' => $this->sportField,
    ])
        ->call('delete')
        ->assertRedirect(route('sport-field.view-all'));

    assertDatabaseMissing('sport_fields', ['id' => $this->sportField->id]);
});

it('does not delete sport field without confirmation', function () {
    actingAs($this->admin);

    Volt::test('components.sport-field.delete-sport-field', [
        'sportField' => $this->sportField,
    ]);

    assertDatabaseHas('sport_fields', ['id' => $this->sportField->id]);
});
