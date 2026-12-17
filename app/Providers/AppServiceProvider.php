<?php

namespace App\Providers;

use App\Models\Doctor;
use App\Models\Hospital;
use App\Models\SiteSetting;
use App\Models\SmtpSetting;
use Illuminate\Database\Eloquent\Relations\Relation;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\Cache;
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
        Relation::morphMap([
            'doctor' => Doctor::class,
            'hospital' => Hospital::class,
        ]);

        Paginator::defaultView('components.pagination.portal');
        Paginator::defaultSimpleView('components.pagination.simple');
        if (Schema::hasTable('site_settings')) {
            $site_settings = SiteSetting::first();
            Cache::put('site_title', $site_settings->site_title);
            Cache::put('site_description', $site_settings->site_description);
            Cache::put('site_keywords', $site_settings->site_keywords);
            if ($site_settings) {
                $data = $site_settings->app_name;
                Config(['app.name' => $data]);
            }
        } // End If
        if (Schema::hasTable('smtp_settings')) {
            $smtpsetting = SmtpSetting::first();
            if ($smtpsetting) {
                $data = [
                    'driver' => $smtpsetting->mailer,
                    'host' => $smtpsetting->host,
                    'port' => $smtpsetting->port,
                    'username' => $smtpsetting->username,
                    'password' => $smtpsetting->password,
                    'encryption' => $smtpsetting->encryption,
                    'from' => [
                        'address' => $smtpsetting->from_address,
                        'name' => $smtpsetting->from_name,
                    ],
                ];
                config(['app.mail' => $data]);
            }
        } // End If
    }
}
