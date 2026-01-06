<?php

namespace App\Strategies\Nav;

use App\Models\User;
use App\Strategies\Contratos\NavRenderStrategyInterface;

class AdminNavStrategy implements NavRenderStrategyInterface
{
    public function supports(User $user): bool
    {
        return $user->isAdmin();
    }

    public function render(): string
    {
        return view('components.navs.admin-nav-links')->render();
    }
}
