<?php

namespace App\Strategies\Nav;

use App\Models\User;
use App\Strategies\Contratos\NavRenderStrategyInterface;

class RecepcaoNavStrategy implements NavRenderStrategyInterface
{
    public function supports(User $user): bool
    {
        // usa helper do model
        return $user->isRecepcao();
    }

    public function render(): string
    {
        return view('components.navs.recepcao-nav-links')->render();
    }
}
