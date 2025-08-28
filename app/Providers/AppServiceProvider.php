<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use App\Models\User; // import the User model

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
        // Example: Share creators with all views
        $creators = User::where('role', 'creator')->limit(2)->get();
        view()->share('creators', $creators);
    }
}
