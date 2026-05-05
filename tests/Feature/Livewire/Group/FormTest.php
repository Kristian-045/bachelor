<?php

use App\Models\Group;
use App\Models\User;
use Illuminate\Support\Facades\Storage;
use Livewire\Volt\Volt;

use function Pest\Laravel\actingAs;
use function Pest\Laravel\assertDatabaseHas;

beforeEach(function () {
    $this->admin = $this->userWithPermissions(['create_group_global', 'update_group_global']);
    $this->group = Group::factory()->create();
});

describe('GroupForm - render', function () {
    it('prevents guest from accessing create form', function () {
        $this->get(route('group.create'))
            ->assertRedirect(route('login'));
    });

    it('prevents unauthorized user from accessing create form', function () {
        actingAs(User::factory()->create());

        $this->get(route('group.create'))
            ->assertForbidden();
    });

    it('prevents guest from accessing edit form', function () {
        $this->get(route('group.edit', $this->group))
            ->assertRedirect(route('login'));
    });

    it('prevents unauthorized user from accessing edit form', function () {
        actingAs(User::factory()->create());

        $this->get(route('group.edit', $this->group))
            ->assertForbidden();
    });

    it('loads empty form in create mode', function () {
        actingAs($this->admin);

        Volt::test('group.form')
            ->assertSet('is_creating', true)
            ->assertSet('form_data.name', '')
            ->assertSet('form_data.is_public', true)
            ->assertSet('form_data.description', '')
            ->assertSet('form_data.rules', '')
            ->assertSet('form_data.contact_information', []);
    });

    it('pre-fills form with group data in edit mode', function () {
        actingAs($this->admin);

        Volt::test('group.form', ['group' => $this->group])
            ->assertSet('is_creating', false)
            ->assertSet('form_data.name', $this->group->name)
            ->assertSet('form_data.is_public', $this->group->is_public)
            ->assertSet('form_data.description', $this->group->description)
            ->assertSet('form_data.rules', $this->group->rules)
            ->assertSet('form_data.contact_information', $this->group->contact_information ?? []);
    });
});

describe('GroupForm - submit', function () {
    it('shows validation errors returned by the service', function () {
        actingAs($this->admin);

        Volt::test('group.form')
            ->set('form_data.name', null)
            ->call('save')
            ->assertHasErrors(['form_data.name']);
    });

    it('creates group and redirects on valid submit', function () {
        Storage::fake('public');
        actingAs($this->admin);

        $group = Group::factory()->make();

        $component = Volt::test('group.form')
            ->set('form_data.name', $group->name)
            ->set('form_data.is_public', $group->is_public)
            ->set('form_data.description', $group->description)
            ->set('form_data.contact_information', $group->contact_information)
            ->call('save');

        $createdGroup = Group::whereName($group->name)->sole();
        $component->assertRedirect(route('group.view', $createdGroup->id));

        assertDatabaseHas('groups', ['name' => $group->name]);
    });

    it('updates group and redirects on valid submit', function () {
        Storage::fake('public');
        actingAs($this->admin);

        Volt::test('group.form', ['group' => $this->group])
            ->set('form_data.name', 'Updated Group Name')
            ->call('save')
            ->assertRedirectToRoute('group.view', $this->group);

        assertDatabaseHas('groups', [
            'id' => $this->group->id,
            'name' => 'Updated Group Name',
        ]);
    });
});
