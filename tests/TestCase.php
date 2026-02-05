<?php

namespace FmTod\Quotes\Tests;

use Orchestra\Testbench\TestCase as Orchestra;
use FmTod\Quotes\QuotesServiceProvider;

class TestCase extends Orchestra
{
    protected function setUp(): void
    {
        parent::setUp();
    }

    protected function getPackageProviders($app)
    {
        return [
            QuotesServiceProvider::class,
        ];
    }

    public function getEnvironmentSetUp($app)
    {
        config()->set('database.default', 'testing');
        
        /*
        $migration = include __DIR__.'/../database/migrations/create_quotes_table.php.stub';
        $migration->up();
        */
        // No DB for this assessment, using Cache.
        // Use Array cache driver for tests
        config()->set('cache.default', 'array');
    }
}
