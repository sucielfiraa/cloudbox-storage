<?php

namespace App\Providers;

use App\Models\Bucket;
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
        View::composer('components.sidebar', function ($view) {
            $view->with(
                'sidebarBuckets',
                Bucket::orderBy('id_bucket')->get()
            );
        });
    }
}