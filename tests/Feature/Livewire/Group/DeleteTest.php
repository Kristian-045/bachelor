<?php

use App\Models\Group;
use App\Models\User;
use Livewire\Volt\Volt;

use function Pest\Laravel\actingAs;
use function Pest\Laravel\assertSoftDeleted;

beforeEach(function () {
    $this->admin = $this->userWithPermissions('delete_group_global');
    $this->group = Group::factory()->create();
});

describe('GroupDelete - render', function () {
    it('does not show delete button for unauthorized user', function () {
        actingAs(User::factory()->create());

        $this->get(route('group.view', $this->group))
            ->assertDontSee(__('Deactivate group'));
    });

    it('shows delete button for authorized user', function () {
        actingAs($this->admin);

        $this->get(route('group.view', $this->group))
            ->assertSee(__('Deactivate group'));
    });
});

describe('GroupDelete - delete', function () {
    it('deletes group and redirects on confirm', function () {
        actingAs($this->admin);

        Volt::test('components.group.delete-group-btn', [
            'group' => $this->group,
        ])
            ->call('delete')
            ->assertRedirect(route('group.view-all'));

        assertSoftDeleted('groups', ['id' => $this->group->id]);
    });
});
