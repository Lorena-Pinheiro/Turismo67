<?php

namespace App\Policies;

use App\Enums\UserRole;
use App\Models\TourismEvent;
use App\Models\User;

class TourismEventPolicy
{
    public function viewAny(User $user): bool
    {
        return true;
    }

    public function update(User $user, TourismEvent $event): bool
    {
        return $user->role === UserRole::Admin
            || ($user->role === UserRole::Organizer && $event->organizer_id === $user->id);
    }

    public function delete(User $user, TourismEvent $event): bool
    {
        return $user->role === UserRole::Admin
            || ($user->role === UserRole::Organizer && $event->organizer_id === $user->id);
    }

    public function moderate(User $user, TourismEvent $event): bool
    {
        return in_array($user->role, [UserRole::Curator, UserRole::Admin], true);
    }
}
