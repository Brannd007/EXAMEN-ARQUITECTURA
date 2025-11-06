<?php

namespace App\Providers;

use App\Interfaces\UsuarioInterface;
use App\Repositories\UsuarioRepository;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register()
    {
        // Bind de la interfaz al repositorio concreto
        $this->app->bind(UsuarioInterface::class, UsuarioRepository::class);

        // ...existing code...
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        //
    }
}
