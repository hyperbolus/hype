<?php

namespace App\Providers;

use App\Actions\Hydrate;
use App\Http\Controllers\System\Auth\MultisiteAuthController;
use App\Http\Middleware\PreventAccessFromAuxTenantDomain;
use App\Http\Middleware\PreventAccessFromMainTenantDomain;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Foundation\Support\Providers\RouteServiceProvider as ServiceProvider;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\Route;
use Stancl\Tenancy\Middleware\InitializeTenancyByDomain;
use Stancl\Tenancy\Middleware\PreventAccessFromCentralDomains;

class RouteServiceProvider extends ServiceProvider
{
    /**
     * The path to the "home" route for your application.
     *
     * Typically, users are redirected here after authentication.
     *
     * @var string
     */
    public const string HOME = '/';

    /**
     * Define your route model bindings, pattern filters, and other route configuration.
     *
     * @return void
     */
    public function boot(): void
    {
        $this->configureRateLimiting();

        $this->routes(function () {
            // Tenant API Routes
            Route::prefix('api')
                ->middleware([
                    'api',
                    InitializeTenancyByDomain::class,
                    PreventAccessFromCentralDomains::class
                ])
                ->namespace($this->namespace)
                ->group(base_path('routes/api.php'));

            // Central application routes
            Route::middleware(['web'])
                ->domain(config('app.url'))
                ->namespace($this->namespace)
                ->group(function () {
                    Route::get('/', function () {
                        return ':^)';
                    });
                });

            // Tenant web routes
            Route::middleware([
                'web',
                InitializeTenancyByDomain::class,
                PreventAccessFromCentralDomains::class,
            ])->namespace($this->namespace)
                ->group(base_path('routes/auth.php'));

            // Multisite addon routes
            Route::middleware([
                'web',
                InitializeTenancyByDomain::class,
                PreventAccessFromCentralDomains::class,
            ])->namespace($this->namespace)
                ->group(function () {
                    Route::domain(config('app.domains.wiki'))->get('/auth/recapture', [MultisiteAuthController::class, '__invoke'])
                        ->name('wiki$auth::recapture')
                        ->middleware(['throttle:5,10', PreventAccessFromMainTenantDomain::class]);

                    Route::middleware([PreventAccessFromAuxTenantDomain::class])->group(base_path('routes/web.php'));

                    Route::middleware([PreventAccessFromMainTenantDomain::class])->domain(config('app.domains.wiki'))
                        ->name('wiki$')
                        ->group(base_path('routes/wiki.php'));
                });

            Route::middleware([
                'web',
                InitializeTenancyByDomain::class,
                PreventAccessFromCentralDomains::class,
            ])->namespace($this->namespace)
                ->group(function () {
                    Route::middleware([PreventAccessFromAuxTenantDomain::class])->group(base_path('routes/web.php'));

                    Route::middleware([PreventAccessFromMainTenantDomain::class])->domain(config('app.domains.level'))
                        ->group(function () {
                            Route::get('/{id}', function (int $id) {
                                $level = Hydrate::level($id);

                                $pointercrate = Http::get('https://pointercrate.com/api/v2/demons/?level_id=' . $level->id)->json();
                                $gddl = $level->difficulty->isDemon() ? Http::get('https://gdladder.com/api/levels/' . $level->id)->json() : null;

                                return page('Level', [
                                    'level' => $level->load(['videos']),
                                    'pointercrate' => $pointercrate,
                                    'gddl' => $gddl,
                                ]);
                            });
                        });
                });
        });
    }

    /**
     * Configure the rate limiters for the application.
     *
     * @return void
     */
    protected function configureRateLimiting(): void
    {
        RateLimiter::for('api', function (Request $request) {
            return Limit::perMinute(60)->by($request->user()?->id ?: $request->ip());
        });
    }
}
