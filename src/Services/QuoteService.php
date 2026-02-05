<?php

namespace FmTod\Quotes\Services;

use FmTod\Quotes\Exceptions\RateLimitExceededException;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\Http;

class QuoteService
{
    public function __construct()
    {
    }

    public function fetchQuotes(int $limit = 30, int $skip = 0): array
    {
        $this->checkRateLimit();

        $baseUrl = Config::get('quotes.base_url');
        
        $response = Http::get("{$baseUrl}", [
            'limit' => $limit,
            'skip' => $skip,
        ]);

        if ($response->failed()) {
            throw new \Exception('Failed to fetch quotes: ' . $response->body());
        }

        return $response->json('quotes') ?? [];
    }

    public function fetchQuoteById(int $id): array
    {
        $this->checkRateLimit();

        $baseUrl = Config::get('quotes.base_url');
        
        $response = Http::get("{$baseUrl}/{$id}");

        if ($response->failed()) {
             throw new \Exception('Failed to fetch quote: ' . $response->body());
        }

        return $response->json();
    }
    
    protected function checkRateLimit(): void
    {
        $key = 'quotes_api_rate_limit';
        $maxAttempts = Config::get('quotes.request_limit', 5);
        $decaySeconds = Config::get('quotes.time_window', 30);

        if (RateLimiter::tooManyAttempts($key, $maxAttempts)) {
            $secondsAndMicros = RateLimiter::availableIn($key);
            throw new RateLimitExceededException(
                "Rate limit exceeded. Try again in {$secondsAndMicros} seconds.", 
                $secondsAndMicros
            );
        }

        RateLimiter::hit($key, $decaySeconds);
    }
}
