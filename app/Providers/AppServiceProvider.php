<?php

namespace App\Providers;

use App\Models\JenisLembaga;
use Illuminate\Routing\UrlGenerator;
use Illuminate\Support\ServiceProvider;
use Illuminate\Validation\Rules\Password;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     *
     * @return void
     */
    public function register()
    {
        // view()->composer('*', function ($view) {
        //     $view->with('ListJenisLembaga', JenisLembaga::pluck('jenis_lembaga', 'id'));
        // });
    }

    /**
     * Bootstrap any application services.
     *
     * @return void
     */
    public function boot(UrlGenerator $url)
    {
        if (env('APP_ENV') !== 'local') {
            $url->forceScheme('https');
        }

        Password::defaults(function () {
            $rule = Password::min(6);

            return $this->app->environment('production')
                ? $rule->letters()->mixedCase()->numbers()->symbols()->uncompromised()
                : $rule;
        });


    }
}
