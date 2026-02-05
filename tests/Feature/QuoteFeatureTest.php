<?php

use FmTod\Quotes\Commands\BatchImportQuotes;
use FmTod\Quotes\Services\QuoteService;
use FmTod\Quotes\Exceptions\RateLimitExceededException;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Cache;

it('imports quotes via command and handles rate limiting', function () {
    $service = Mockery::mock(QuoteService::class);
    
    $service->shouldReceive('fetchQuotes')
        ->andReturn([['id' => 1, 'quote' => 'A', 'author' => 'A']])
        ->once();
        
    $service->shouldReceive('fetchQuotes')
        ->andThrow(new RateLimitExceededException("Try again in 1 seconds.", 1))
        ->once();

    $service->shouldReceive('fetchQuotes')
        ->andReturn([['id' => 2, 'quote' => 'B', 'author' => 'B']])
        ->once();
        
    $this->app->instance(QuoteService::class, $service);
    
    $exitCode = Artisan::call('quotes:batch-import', ['count' => 2]);
    
    expect($exitCode)->toBe(0);
    
    $output = Artisan::output();
    expect($output)->toContain('Starting import');
    expect($output)->toContain('Rate limit exceeded');
    expect($output)->toContain('Added 1 new quotes');
    
    $cached = Cache::get('quotes_list');
    expect($cached)->toHaveCount(2);
});
