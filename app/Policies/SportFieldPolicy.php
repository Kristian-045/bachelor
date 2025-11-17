<?php

namespace App\Policies;

use App\Models\User;

class SportFieldPolicy
{
   function create(User $user): bool
   {
       if ($user->canPerform('manage', 'sport_field')) {
           return true;
       }
       return false;
   }

   function update(User $user): bool
   {
       if ($user->canPerform('manage', 'sport_field')) {
           return true;
       }
       return false;
   }
}
