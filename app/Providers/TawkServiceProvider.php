<?php

namespace App\Providers;
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\View;
class TawkServiceProvider extends ServiceProvider
{
    public function boot()
    {
        View::composer('*', function ($view) {
            $view->with('tawkScript', config('services.tawk.script'));
        });
    }

    public function register()
    {
        //
    }
}
