<?php

namespace App\Strategies;
use App\Models\User;

use App\Strategies\Contratos\RedirectStrategyInterface;

class DentistaRedirectStrategy implements RedirectStrategyInterface
{
     public function supports(User $user): bool
    {
        return $user->isDentista();
    }

    public function getRedirectUrl(User $user): string
    {
        return route('dentista.dashboard', absolute: false);
    }
}
