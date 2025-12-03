<?php

namespace App\Listeners\GroupMember;

use App\Events\GroupMember\GroupMembersAdded;
use App\Events\GroupMember\GroupMemberUpdated;
use App\Mail\GroupMember\GroupMemberAddedMail;
use App\Mail\GroupMember\GroupMemberUpdatedMail;
use App\Models\Role;
use App\Models\User;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Support\Facades\Mail;

class SendGroupMemberUpdatedMail implements ShouldQueue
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
    public function handle(GroupMemberUpdated $event): void
    {
        $group_user = $event->group_user;
        $group = $group_user->group;
        $role = $group_user->role;
        $user = $group_user->user;
        Mail::to($user->email)->send(new GroupMemberUpdatedMail($group, $user, $role->name));
    }
}
