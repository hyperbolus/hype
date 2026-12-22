<?php

namespace App\Providers;

use Illuminate\Auth\EloquentUserProvider;
use Illuminate\Database\Eloquent\Relations\Relation;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     *
     * @return void
     */
    public function register(): void
    {
    }

    /**
     * Bootstrap any application services.
     *
     * @return void
     */
    public function boot(): void
    {
        \Stancl\Tenancy\Features\TenantConfig::$storageToConfigMap = [
            'scout_prefix' => 'scout.prefix',
        ];

        Relation::enforceMorphMap(config('hyperbolus.morph_map'));

        // Some bullllllshit (i thought this reduced queries im dumb but not changing it)
        Auth::resolved(function ($resolver) {
            $provider = $resolver->getProvider();

            if ($provider instanceof EloquentUserProvider) {
                $provider->withQuery(function ($q) {
                    $q->with([
                        'relationships' => function ($q) {
                            $q->select('users.id');
                        },
                        'unreadNotifications',
                        'playlists' => function ($q) {
                            $q->with(['levels' => function ($query) {
                                $query->select('levels.id');
                            }]);
                        },
                        'roles',
                    ])->withCount(['unreadMessages', 'receivedRelationships']);
                });
            }
        });
    }
}
