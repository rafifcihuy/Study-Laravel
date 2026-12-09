<?php

namespace App\Providers;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Pagination\Paginator;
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
        Model::preventLazyLoading(!app()->isProduction()); //Supaya agar aplkasi kita tidak melakukan lazy loading di lingkungan non-produksi, yang dapat membantu mengidentifikasi potensi masalah performa dan memastikan bahwa semua relasi dimuat secara eksplisit.
        Paginator::useBootstrapFive();
    }
}
