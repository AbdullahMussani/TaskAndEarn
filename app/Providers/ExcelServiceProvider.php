<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Maatwebsite\Excel\Excel;
use App\Exports\Binders\TextValueBinder;
class ExcelServiceProvider extends ServiceProvider
{
    /**
     * Register services.
     * 
     * 
     */

     public function boot()
     {
         Excel::useValueBinder(new TextValueBinder());
     }

    public function register(): void
    {
        //
    }

}
