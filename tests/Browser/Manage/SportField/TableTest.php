<?php

use App\Models\SportField;
use Database\Seeders\SettingSeeder;

use function Pest\Laravel\assertDatabaseMissing;

describe('Browser test - Sport Field Management Table', function () {

    beforeEach(function () {
        $this->seed(SettingSeeder::class);

        $this->admin = $this->userWithPermissions(['manage_sport_field_global']);
        auth()->login($this->admin);

        $this->field = SportField::factory()->create(['name' => 'jan_field_']);
    });

    it('can view a sport field from row actions', function () {
        $this->visit(route('sport-field.manage'))
            ->assertSee('jan_field_')
            ->click("@sport-field-actions-button-{$this->field->id}")
            ->assertSee(__('View'))
            ->click("@view-sport-field-button-{$this->field->id}")
            ->assertPathIs(route('sport-field.view', $this->field->id, absolute: false));
    })->skip(fn () => str_contains(getenv('XDEBUG_MODE') ?? '', 'coverage'), 'Skipped during coverage due to timing flakiness');

    it('can edit a sport field from row actions', function () {
        $this->visit(route('sport-field.manage'))
            ->assertSee('jan_field_')
            ->click("@sport-field-actions-button-{$this->field->id}")
            ->assertSee(__('Edit'))
            ->click("@edit-sport-field-button-{$this->field->id}")
            ->assertPathIs(route('sport-field.edit', $this->field->id, absolute: false));
    });

    it('can delete a sport field from row actions', function () {
        $this->visit(route('sport-field.manage'))
            ->assertSee('jan_field_')
            ->click("@sport-field-actions-button-{$this->field->id}")
            ->assertSee(__('Delete'))
            ->click("@delete-sport-field-button-{$this->field->id}")
            ->assertSee(__('Delete sport field'))
            ->click("@confirm-delete-sport-field-{$this->field->id}")
            ->assertSee(__('toast.sport_field_deleted_successfully'));

        assertDatabaseMissing('sport_fields', ['id' => $this->field->id]);
    });

    it('can bulk delete sport fields', function () {
        $field2 = SportField::factory()->create(['name' => 'bob_field_']);

        $this->visit(route('sport-field.manage'))
            ->assertSee('jan_field_')
            ->assertSee('bob_field_')
            ->check("input[value='{$this->field->id}']")
            ->check("input[value='{$field2->id}']")
            ->assertSee(__('Selected sport fields'))
            ->click('[data-test="bulk-action-bar"] button.btn-error')
            ->assertSee(__('Delete sport fields'))
            ->click('@confirm-bulk-action-btn')
            ->assertSee(__('Success'));

        assertDatabaseMissing('sport_fields', ['id' => $this->field->id]);
        assertDatabaseMissing('sport_fields', ['id' => $field2->id]);
    });
});
