<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use App\View\Composers\CategoryComposer;
use Illuminate\Support\Facades\View;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        View::composer('*', CategoryComposer::class);
    }
}