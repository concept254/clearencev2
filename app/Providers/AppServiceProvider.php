<?php

namespace App\Providers;

use App\Models\Setting;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        // $s('phone_primary') is available in every public Blade view.
        View::composer(['site.*', 'errors.*', 'emails.*', 'components.*'], function ($view) {
            $view->with('s', fn (string $key, $default = null) => Setting::get($key, $default));
        });
    }
}
