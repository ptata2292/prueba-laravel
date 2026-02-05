<?php

use FmTod\Quotes\Repositories\QuoteRepository;
use FmTod\Quotes\Services\QuoteService;
use Illuminate\Support\Facades\Cache;

it('finds a quote using binary search from cache', function () {
    $quotes = [
        ['id' => 10, 'quote' => 'Ten', 'author' => 'A'],
        ['id' => 20, 'quote' => 'Twenty', 'author' => 'B'],
        ['id' => 30, 'quote' => 'Thirty', 'author' => 'C'],
    ];
    
    Cache::forever('quotes_list', $quotes);
    
    $service = Mockery::mock(QuoteService::class);
    $service->shouldNotReceive('fetchQuoteById');
    
    $repo = new QuoteRepository($service);
    
    $result = $repo->getQuote(20);
    
    expect($result['id'])->toBe(20)
        ->and($result['quote'])->toBe('Twenty');
});

it('fetches from API if not found via binary search and updates cache', function () {
    $quotes = [
        ['id' => 10, 'quote' => 'Ten', 'author' => 'A'],
        ['id' => 30, 'quote' => 'Thirty', 'author' => 'C'],
    ];
    Cache::forever('quotes_list', $quotes);
    
    $service = Mockery::mock(QuoteService::class);
    $service->shouldReceive('fetchQuoteById')
        ->with(20)
        ->once()
        ->andReturn(['id' => 20, 'quote' => 'Twenty', 'author' => 'B']);
    
    $repo = new QuoteRepository($service);
    
    $result = $repo->getQuote(20);
    
    expect($result['id'])->toBe(20);
    
    $newCache = Cache::get('quotes_list');
    expect($newCache)->toHaveCount(3)
        ->and($newCache[1]['id'])->toBe(20);
});
