<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Schema;  // ← ADD THIS LINE

class AppServiceProvider extends ServiceProvider
{
    public function boot()
    {
        Schema::defaultStringLength(191);  // ← ADD THIS LINE
    }

    public function register()
    {
        //
    }
}