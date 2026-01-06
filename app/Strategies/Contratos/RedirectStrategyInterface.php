<?php

namespace App\Strategies\Contratos;

use App\Models\User;

interface RedirectStrategyInterface
{
    /**
     * Verifica se a estratégia suporta o usuário informado.
     *
     * @param User $user
     * @return bool
     */
    public function supports(User $user): bool;

    /**
     * Retorna a URL de redirecionamento para o usuário.
     *
     * @param User $user
     * @return string
     */
    public function getRedirectUrl(User $user): string;

}
