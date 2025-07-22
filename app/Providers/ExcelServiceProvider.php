<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Maatwebsite\Excel\Excel;
use app\Export\Binders\TextValueBinder;
class ExcelServiceProvider extends ServiceProvider
{
    /**
     * Register services.
     * 
     * 
     */

     public function boot()
     {
        
     }

    public function register(): void
    {
        //
    }

}
