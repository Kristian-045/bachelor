<?php

use App\Models\Group;
use function Pest\Laravel\assertDatabaseHas;
use function Pest\Laravel\assertSoftDeleted;

describe('Browser test - Group', function () {

    it('can create a new group', function () {
        $user = $this->userWithPermissions('create_group_global');

        auth()->login($user);

        $page = $this->visit(route('group.view-all'))
            ->click(__('Create new group'))
            ->assertSee(__('Create group'))
            ->wait(0.05)
            ->fill('@form_data-name', 'My Full Group')
            ->fill('@form_data-description', 'This is a complete description of the group.')
            ->fill('@form_data-contact_information-name', 'John Contact')
            ->fill('@form_data-contact_information-email', 'john@example.com')
            ->fill('@form_data-contact_information-phone', '+420777123456')
            ->click('@create-reservation-button')
            ->assertSee(__('toast.group_created_successfully'));


        $group = Group::where('name', 'My Full Group')->firstOrFail();

        $page->assertPathIs(route('group.view', $group, absolute: false))
            ->assertSee('My Full Group')
            ->assertSee('John Contact')
            ->assertSee('john@example.com')
            ->assertSee('+420777123456');

        assertDatabaseHas('groups', [
            'name' => 'My Full Group',
            'description' => 'This is a complete description of the group.',
            'contact_information->name' => 'John Contact',
            'contact_information->email' => 'john@example.com',
            'contact_information->phone' => '+420777123456',
            'created_by' => $user->id,
        ]);
    });

    it('can deactivate group', function () {
        $user = $this->userWithPermissions('delete_group_global');

        auth()->login($user);

        $group = Group::factory()->create();

        $this->visit(route('group.view', $group))
            ->click(__('Deactivate group'))
            ->click(__('Confirm'))
            ->assertSee(__('toast.group_deleted_successfully'))
            ->assertPathIs(route('group.view-all', absolute: false))
            ->assertDontSee($group->name);

        assertSoftDeleted($group);
    });
});
