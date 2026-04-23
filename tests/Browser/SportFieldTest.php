<?php

use App\Models\SportField;
use function Pest\Laravel\assertDatabaseHas;
use function Pest\Laravel\assertDatabaseMissing;

describe('Browser test - Sport Field', function () {

    it('can create a new sport field', function () {
        $user = $this->userWithPermissions('manage_sport_field_global');

        auth()->login($user);

        $page = $this->visit(route('sport-field.view-all'))
            ->click(__('Create new sport-field'))
            ->assertSee(__('Create sport field'))
            ->wait(0.05)
            ->fill('@form_data-name', 'My New Sport Field')
            ->fill('@form_data-hourly_rate', '500')
            ->fill('@form_data-capacity', '10')
            ->fill('@form_data-description', 'Description of the sport field')
            ->fill('@form_data-contact_information-name', 'John Sport')
            ->fill('@form_data-contact_information-email', 'john@sport.com')
            ->fill('@form_data-contact_information-phone', '+420123456789')
            ->click('@create-reservation-button')
            ->assertSee(__('toast.sport_field_created_successfully'));

        $sportField = SportField::where('name', 'My New Sport Field')->firstOrFail();

        $page->assertPathIs(route('sport-field.view', $sportField, absolute: false))
            ->assertSee('My New Sport Field')
            ->assertSee('John Sport');

        assertDatabaseHas('sport_fields', [
            'name' => 'My New Sport Field',
            'hourly_rate' => 500,
            'capacity' => 10,
            'description' => 'Description of the sport field',
            'contact_information->name' => 'John Sport',
            'contact_information->email' => 'john@sport.com',
            'contact_information->phone' => '+420123456789',
        ]);
    });

    it('can delete sport field', function () {
        $user = $this->userWithPermissions('manage_sport_field_global');

        auth()->login($user);

        $sportField = SportField::factory()->create(['name' => 'My New Sport Field']);

        $this->visit(route('sport-field.view', $sportField))
            ->click(__('Delete sport field'))
            ->click(__('Confirm'))
            ->assertSee(__('toast.sport_field_deleted_successfully'))
            ->assertPathIs(route('sport-field.view-all', absolute: false))
            ->assertDontSee($sportField->name);

        assertDatabaseMissing('sport_fields', ['id' => $sportField->id]);
    });
});
