<?php

namespace App\Providers;

use App\Models\CompanyProfile;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\View;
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
        if (! Schema::hasTable('company_profiles')) {
            return;
        }

        $profile = CompanyProfile::query()->first();

        if (! $profile) {
            return;
        }

        config([
            'company.name' => $profile->name,
            'company.tagline' => $profile->tagline,
            'company.about' => $profile->about,
            'company.email' => $profile->email,
            'company.phone' => $profile->phone,
            'company.address' => $profile->address,
            'company.hours' => $profile->hours,
            'company.founded' => $profile->founded,
            'company.stats.clients' => $profile->stats_clients,
            'company.stats.satisfaction' => $profile->stats_satisfaction,
            'company.vision' => $profile->vision,
            'company.mission' => $profile->mission,
        ]);

        View::share('companyProfile', $profile);
    }
}
