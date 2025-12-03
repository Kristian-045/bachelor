<?php

namespace App\Listeners\GroupMember;

use App\Events\GroupMember\GroupMembersAdded;
use App\Mail\GroupMember\GroupMemberAddedMail;
use App\Models\Role;
use App\Models\User;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Support\Facades\Mail;

class SendGroupMemberAddedMail
//    implements ShouldQueue
{
    /**
     * Create the event listener.
     */
    public function __construct()
    {
        //
    }

    /**
     * Handle the event.
     */
    public function handle(GroupMembersAdded $event): void
    {
        $group = $event->group;
        $added_users = $event->users;
        foreach ($added_users as $user_id => $user_data) {
            $user=User::findOrFail($user_id);
            $role = Role::find($user_data['role_id']);
            Mail::to($user->email)->send(new GroupMemberAddedMail($group, $user, $role->name));
        }
    }
}
