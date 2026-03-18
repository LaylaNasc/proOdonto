<?php

namespace App\Services;

use App\Models\User;
use App\Strategies\Contratos\RedirectStrategyInterface;
use Illuminate\Support\Facades\Log;

class RedirectService
{
    /**
     * @var RedirectStrategyInterface[]
     */
    private array $strategies;

    /**
     * @param RedirectStrategyInterface[] $strategies
     */
    public function __construct(array $strategies)
    {
        $this->strategies = $strategies;
    }

    public function resolveFor(User $user): string
    {
        foreach ($this->strategies as $strategy) {
            if ($strategy->supports($user)) {
                Log::info('Strategy de redirecionamento aplicada', [
                    'strategy' => get_class($strategy),
                    'user_id'  => $user->id,
                ]);

                return $strategy->getRedirectUrl($user);
            }
        }

        Log::warning('Nenhuma strategy de redirecionamento encontrada para o usuário', [
            'user_id' => $user->id,
        ]);

        return route('dashboard', absolute: false);
    }
}
