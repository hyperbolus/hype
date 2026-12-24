<?php

namespace App\Providers;

use Illuminate\Foundation\Support\Providers\AuthServiceProvider as ServiceProvider;

class AuthServiceProvider extends ServiceProvider
{
    /**
     * The model to policy mappings for the application.
     *
     * @var array<class-string, class-string>
     */
    protected $policies = [
        //\App\Models\Content\Review::class => \App\Policies\ReviewPolicy::class,
        //\App\Models\Content\Thread::class => \App\Policies\ReviewPolicy::class,
        \App\Models\Content\Post::class => \App\Policies\PostPolicy::class,
        \App\Models\Content\Playlist::class => \App\Policies\PlaylistPolicy::class,
        \App\Models\Content\PlaylistSubmission::class, \App\Policies\PlaylistSubmissionPolicy::class
    ];

    /**
     * Register any application services.
     *
     * @return void
     */
    public function register(): void
    {
        //
    }

    /**
     * Register any authentication / authorization services.
     *
     * @return void
     */
    public function boot(): void
    {
        $this->registerPolicies();
    }
}
