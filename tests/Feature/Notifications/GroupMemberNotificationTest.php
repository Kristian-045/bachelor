<?php

use App\Events\GroupMember\GroupMemberDeleted;
use App\Events\GroupMember\GroupMembersAdded;
use App\Events\GroupMember\GroupMemberUpdated;
use App\Mail\GroupMember\GroupMemberAddedMail;
use App\Mail\GroupMember\GroupMemberDeletedMail;
use App\Mail\GroupMember\GroupMemberUpdatedMail;
use App\Models\Group;
use App\Models\Role;
use App\Models\User;
use Illuminate\Support\Facades\Mail;

describe('Notifications - GroupMember', function () {

    beforeEach(function () {
        $this->group = Group::factory()->create();
        $this->user = User::factory()->create();
        $this->role = Role::factory()->create(['group_id' => $this->group->id, 'name' => 'Member']);
    });

    it('sends member added email to all added users', function () {
        Mail::fake();
        $users = User::factory()->count(2)->create();
        $addedUsers = $users->mapWithKeys(fn($u) => [$u->id => ['role_id' => $this->role->id]])->toArray();

        event(new GroupMembersAdded($this->group, $addedUsers));

        foreach ($users as $user) {
            Mail::assertSent(GroupMemberAddedMail::class, function ($mail) use ($user) {
                return $mail->hasTo($user->email) && 
                       $mail->group->id === $this->group->id &&
                       $mail->role === 'Member';
            });
        }
    });

    it('sends member updated email when role is changed', function () {
        Mail::fake();
        $groupUser = $this->group->groupUsers()->create([
            'user_id' => $this->user->id,
            'role_id' => $this->role->id
        ]);

        event(new GroupMemberUpdated($groupUser));

        Mail::assertSent(GroupMemberUpdatedMail::class, function ($mail) {
            return $mail->hasTo($this->user->email) && 
                   $mail->group->id === $this->group->id &&
                   $mail->role === 'Member';
        });
    });

    it('sends member deleted email when user is removed', function () {
        Mail::fake();
        $groupUser = $this->group->groupUsers()->create([
            'user_id' => $this->user->id,
            'role_id' => $this->role->id
        ]);
        $data = $groupUser->toArray();
        
        // Delete the record to simulate real scenario
        $groupUser->delete();

        event(new GroupMemberDeleted($data));

        Mail::assertSent(GroupMemberDeletedMail::class, function ($mail) {
            return $mail->hasTo($this->user->email) && 
                   $mail->group->id === $this->group->id &&
                   $mail->role === 'Member';
        });
    });
});
