<?php

namespace App\Providers;

use App\Models\User;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // Хук шлюза: выполняется ПЕРЕД всеми остальными проверками (шлюзами и политиками).
        // Модератору разрешено всё; для остальных возвращаем null,
        // и решение принимают политики (ArticlePolicy).
        Gate::before(function (User $user, string $ability) {
            if ($user->isModerator()) {
                return true;
            }

            return null;
        });
    }
}