<?php

namespace App\Strategies;

use App\Models\User;
use App\Strategies\Contratos\RedirectStrategyInterface;

class AdminRedirectStrategy implements RedirectStrategyInterface
{
    public function supports(User $user): bool
    {
        return $user->isAdmin();
    }

    public function getRedirectUrl(User $user): string
    {
        return route('dashboard');
    }
}
