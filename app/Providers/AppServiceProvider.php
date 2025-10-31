<?php

namespace App\Providers;

use App\Events\PharmacyReviewApproved;
use App\Listeners\RecalculatePharmacyRating;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\Schema;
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
        // Set default string length for MySQL compatibility (utf8mb4)
        Schema::defaultStringLength(191);

        // Clear and cache permissions on application boot
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

        // Configure Spatie Translatable
        // Using JSON column strategy (default)
        // Models that need translation should use HasTranslations trait

        // Register event listeners
        Event::listen(
            PharmacyReviewApproved::class,
            RecalculatePharmacyRating::class
        );
    }
}
