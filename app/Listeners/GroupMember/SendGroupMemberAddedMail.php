<?php

namespace App\Listeners\GroupMember;

use App\Events\GroupMember\GroupMembersAdded;
use App\Mail\GroupMember\GroupMemberAddedMail;
use App\Models\Role;
use App\Models\User;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Support\Facades\Mail;

class SendGroupMemberAddedMail implements ShouldQueue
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

        $users = User::whereIn('id', array_keys($added_users))->get()->keyBy('id');
        $role_ids = collect($added_users)->pluck('role_id')->unique();
        $roles = Role::whereIn('id', $role_ids)->get()->keyBy('id');

        foreach ($added_users as $user_id => $user_data) {
            $user = $users->get($user_id);
            $role = $roles->get($user_data['role_id']);

            if ($user && $role) {
                Mail::to($user->email)->send(new GroupMemberAddedMail($group, $user, $role->name));
            }
        }

    }
}
