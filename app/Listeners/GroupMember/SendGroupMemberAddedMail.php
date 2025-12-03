<?php

namespace App\Listeners\GroupMember;

use App\Events\GroupMember\GroupMembersAdded;
use Illuminate\Contracts\Queue\ShouldQueue;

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
        //
    }
}
