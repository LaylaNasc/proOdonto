<?php

namespace App\Strategies\Contratos;

use App\Models\User;

interface NavRenderStrategyInterface
{
    public function supports(User $user): bool;
    public function render(): string;
}
