<?php

namespace App\Listeners\GroupMember;

use App\Events\GroupMember\GroupMemberDeleted;
use App\Mail\GroupMember\GroupMemberDeletedMail;
use App\Models\GroupUser;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Support\Facades\Mail;

class SendGroupMemberDeletedMail implements ShouldQueue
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
    public function handle(GroupMemberDeleted $event): void
    {
        $group_user = GroupUser::make($event->group_user);
        $group = $group_user->group;
        $role = $group_user->role;
        $user = $group_user->user;

        if ($user && $group && $role) {
            Mail::to($user->email)->send(new GroupMemberDeletedMail($group, $user, $role->name));
        }
    }
}
