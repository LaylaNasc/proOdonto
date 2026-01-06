<?php

namespace App\Strategies\Nav;

use App\Models\User;
use App\Strategies\Contratos\NavRenderStrategyInterface;

class DentistaNavStrategy implements NavRenderStrategyInterface
{
    public function supports(User $user): bool
    {
        return $user->isDentista();
    }

    public function render(): string
    {
        return view('components.navs.dentista-nav-links')->render();
    }
}
