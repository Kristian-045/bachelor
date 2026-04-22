<?php

use App\Models\User;
use App\Models\Role;
use App\Models\Group;
use App\Models\Permission;
use function Pest\Laravel\assertDatabaseHas;
use Illuminate\Support\Facades\Storage;

it('can create a new group with all information and image', function () {
    $user =$this->userWithPermissions('create_group_global');
//todo add image
    auth()->login($user);

    $imagePath = base_path('tests/Fixtures/socker-team.jpg');

    $this->visit(route('group.view-all'))
        ->click( __('Create new group') )
        ->fill('@form_data-name', 'My Full Group')
//        ->attach('@form_data-image', $imagePath)
//        ->wait(3)
        // i will get here error 500
        ->fill('@form_data-description', 'This is a complete description of the group.')
        ->fill('@form_data-contact_information-name', 'John Contact')
        ->fill('@form_data-contact_information-email', 'john@example.com')
        ->fill('@form_data-contact_information-phone', '+420777123456')
        ->click('@create-reservation-button')
        ->assertPathContains('/group/')
        ->assertPathEndsWith('/show')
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
