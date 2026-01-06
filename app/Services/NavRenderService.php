<?php

namespace App\Services;

use App\Models\User;
use App\Strategies\Contratos\NavRenderStrategyInterface;
use Illuminate\Support\Facades\Log;

class NavRenderService
{
 /** @var NavRenderStrategyInterface[] */
    private array $strategies;

    /**
     * @param NavRenderStrategyInterface[] $strategies
     */
    public function __construct(array $strategies)
    {
        $this->strategies = $strategies;
    }

    public function renderFor(?User $user): string
    {
        // se não estiver logado, não aplicar estratégia
        if (!$user) {
            Log::info('NavRenderService chamado sem usuário autenticado');
            return '';
        }

        foreach ($this->strategies as $strategy) {
            if ($strategy->supports($user)) {
                Log::info('Strategy aplicada para renderização do nav', [
                    'strategy' => get_class($strategy),
                    'user_id' => $user->id,
                ]);

                return $strategy->render();
            }
        }

        Log::warning('Nenhuma estratégia de navegação suportada para o usuário', [
            'user_id'     => $user->id,
            'permissoes'  => $user->todas_permissoes->pluck('nome'),
        ]);

        // nunca retorna null
        return '';
    }
}

