<?php

namespace App\Providers;

use App\Models\Setting;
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
         $settings = Setting::whereIn('key', [
        'quick_links',
        'social_links',
        'map',
        'policy_think_tank',
        'strategic_partners',
        'international_agencies',
        'quick_link_title',
        'resources_links',
        'resources_link_title',
        'contact_email',
        'contact_number',
        'footer_description',
        'address',
        'twitter',
        'facebook',
        'linkedin',
        'instagram',
        'header_logo',
        'footer_logo',
        'logo_text'
    ])->get()->mapWithKeys(fn ($item) => [$item->key => $item->value])->toArray();
    // dd($settings);

    // Share with all views
    View::share('settings', $settings);
    }
}
