<?php

use App\Models\SportField;
use App\Models\User;
use App\Services\TimeService;
use Livewire\Volt\Volt;
use function Pest\Laravel\actingAs;
use function Pest\Laravel\assertDatabaseHas;

beforeEach(function () {
    $this->admin = $this->userWithPermission('manage_sport_field_global');
    $this->sportField = SportField::factory()->create();
});

// --- Authorization ---

it('prevents guest from accessing create form', function () {
    $this->get(route('sport-field.create'))
        ->assertRedirect(route('login'));
});

it('prevents unauthorized user from accessing create form', function () {
    actingAs(User::factory()->create());

    $this->get(route('sport-field.create'))
        ->assertForbidden();
});

it('prevents guest from accessing edit form', function () {

    $this->get(route('sport-field.edit', $this->sportField))
        ->assertRedirect(route('login'));
});

it('prevents unauthorized user from accessing edit form', function () {
    actingAs(User::factory()->create());

    $this->get(route('sport-field.edit', $this->sportField))
        ->assertForbidden();
});

// --- Mount ---

it('loads empty form in create mode', function () {
    actingAs($this->admin);

    $firstTimeOption = TimeService::getMinutesOptions()[0]['id'];
    $defaultOpeningHours = array_fill(0, 7, [
        'closed' => false,
        'open' => '06:00',
        'close' => '22:00',
    ]);

    Volt::test('sport-field.form')
        ->assertSet('is_creating', true)
        ->assertSet('form_data.name', null)
        ->assertSet('form_data.image', null)
        ->assertSet('form_data.capacity', null)
        ->assertSet('form_data.hourly_rate', null)
        ->assertSet('form_data.min_booking_duration', $firstTimeOption)
        ->assertSet('form_data.max_booking_duration', $firstTimeOption)
        ->assertSet('form_data.description', null)
        ->assertSet('form_data.opening_hours', $defaultOpeningHours)
        ->assertSet('form_data.contact_information', []);
});

it('pre-fills form with sport field data in edit mode', function () {
    actingAs($this->admin);

    Volt::test('sport-field.form', ['sport_field' => $this->sportField])
        ->assertSet('is_creating', false)
        ->assertSet('form_data.name', $this->sportField->name)
        ->assertSet('form_data.image', $this->sportField->image)
        ->assertSet('form_data.capacity', $this->sportField->capacity)
        ->assertSet('form_data.hourly_rate', $this->sportField->hourly_rate)
        ->assertSet('form_data.min_booking_duration', $this->sportField->min_booking_duration)
        ->assertSet('form_data.max_booking_duration', $this->sportField->max_booking_duration)
        ->assertSet('form_data.description', $this->sportField->description)
        ->assertSet('form_data.opening_hours', $this->sportField->opening_hours)
        ->assertSet('form_data.contact_information', $this->sportField->contact_information ?? []);
});

// --- Validation ---

it('fails validation when required field is missing', function (string $field) {
    actingAs($this->admin);

    Volt::test('sport-field.form')
        ->set("form_data.{$field}", null)
        ->call('save')
        ->assertHasErrors(["form_data.{$field}"]);
})->with('sport-field required fields');


it('fails validation with invalid data', function (callable $overrides) {
    actingAs($this->admin);

    $data = $overrides();
    $component = Volt::test('sport-field.form');

    foreach ($data as $key => $value) {
        $component->set("form_data.{$key}", $value);
    }

    $component->call('save')->assertHasErrors();
})->with('sport-field invalid values');

// --- Create ---

it('creates sport field and redirects on valid submit', function () {
    Storage::fake('public');
    actingAs($this->admin);

    $sportField = SportField::factory()->make();

    Volt::test('sport-field.form')
        ->set('form_data.name', $sportField->name)
        ->set('form_data.hourly_rate', $sportField->hourly_rate)
        ->set('form_data.min_booking_duration', $sportField->min_booking_duration)
        ->set('form_data.max_booking_duration', $sportField->max_booking_duration)
        ->set('form_data.opening_hours', $sportField->opening_hours)
        ->call('save')
        ->assertRedirect();

    assertDatabaseHas('sport_fields', ['name' => $sportField->name]);
});

// --- Update ---

it('updates sport field and redirects on valid submit', function () {
    Storage::fake('public');
    actingAs($this->admin);

    Volt::test('sport-field.form', ['sport_field' => $this->sportField])
        ->set('form_data.name', 'Updated Name')
        ->call('save')
        ->assertRedirect();

    assertDatabaseHas('sport_fields', [
        'id' => $this->sportField->id,
        'name' => 'Updated Name',
    ]);
});
