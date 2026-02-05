<?php

namespace FmTod\Quotes;

use Illuminate\Support\ServiceProvider;
use FmTod\Quotes\Commands\BatchImportQuotes;

class QuotesServiceProvider extends ServiceProvider
{
    public function boot()
    {
        $this->publishes([
            __DIR__ . '/../config/quotes.php' => config_path('quotes.php'),
        ], 'quotes-config');

        $this->publishes([
            __DIR__ . '/../dist' => public_path('vendor/quotes'),
        ], 'quotes-assets');
        
        $this->loadRoutesFrom(__DIR__ . '/../routes/web.php');
        $this->loadRoutesFrom(__DIR__ . '/../routes/api.php');

        $this->loadViewsFrom(__DIR__ . '/../resources/views', 'quotes');

        if ($this->app->runningInConsole()) {
            $this->commands([
                BatchImportQuotes::class,
            ]);
        }
    }

    public function register()
    {
        $this->mergeConfigFrom(
            __DIR__ . '/../config/quotes.php', 'quotes'
        );
        
        $this->app->singleton(\FmTod\Quotes\Services\QuoteService::class, function ($app) {
             return new \FmTod\Quotes\Services\QuoteService();
        });

        $this->app->singleton(\FmTod\Quotes\Repositories\QuoteRepository::class, function ($app) {
            return new \FmTod\Quotes\Repositories\QuoteRepository(
                $app->make(\FmTod\Quotes\Services\QuoteService::class)
            );
        });
    }
}
