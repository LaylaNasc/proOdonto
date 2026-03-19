<?php

namespace App\Providers;

use App\Repositories\Contratos\ConvenioRepositoryInterface;
use App\Repositories\Contratos\PacienteRepositoryInterface;
use App\Repositories\Contratos\UserRepositoryInterface;
use App\Repositories\ConvenioRepository;
use App\Repositories\PacienteRepository;
use App\Repositories\UserRepository;
use App\Services\NavRenderService;
use App\Services\RedirectService;
use App\Strategies\DentistaRedirectStrategy;
use App\Strategies\Nav\AdminNavStrategy;
use App\Strategies\Nav\DentistaNavStrategy;
use App\Strategies\Nav\RecepcaoNavStrategy;
use Carbon\Carbon;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->app->bind(UserRepositoryInterface::class, UserRepository::class);
        $this->app->bind(ConvenioRepositoryInterface::class, ConvenioRepository::class);
        $this->app->bind(PacienteRepositoryInterface::class, PacienteRepository::class);
        $this->app->singleton(RedirectService::class, function ($app) {
            return new RedirectService([
                $app->make(DentistaRedirectStrategy::class),
            ]);
        });

        $this->app->singleton(NavRenderService::class, function ($app) {
            return new NavRenderService([
                $app->make(AdminNavStrategy::class),
                $app->make(RecepcaoNavStrategy::class),
                $app->make(DentistaNavStrategy::class),
            ]);
        });
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        Carbon::setLocale(config('app.locale'));
        setlocale(LC_TIME, 'pt_BR.utf-8', 'pt_BR', 'pt_BR.UTF-8');
    }
}
