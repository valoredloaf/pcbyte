<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        // Second connection: same MySQL login, different database.
        config(['database.connections.mock_products' => array_merge(
            config('database.connections.mysql'),
            ['database' => env('PRODUCTS_DB_DATABASE', 'pcbyte_products-web')]
        )]);
    }

    public function boot(): void
    {
        //
    }
}
