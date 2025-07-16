<?php

namespace App\Providers;

use App\Models\App;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Auth;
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
        $this->loadMacros();
    }

    public function loadMacros(): void
    {
        Auth::macro('app', static function (): ?App {
            return app()->bound('auth.app') ? app('auth.app') : null;
        });

        Auth::macro('setApp', static function ($app) {
            app()->instance('auth.app', $app);
        });

        Builder::macro('paginateOrGet',
            /**
             * @return LengthAwarePaginator|Collection
             */
            function (?int $perPage = null, ?int $page = null) {
                return $this->when($page && $perPage,
                    function (Builder $query) use ($perPage, $page) {
                        return $query->paginate(perPage: $perPage, page: $page);
                    }, function (Builder $query) {
                        return $query->get();
                    });
            });
    }
}
