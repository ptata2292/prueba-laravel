<?php

namespace FmTod\Quotes\Repositories;

use FmTod\Quotes\Services\QuoteService;
use Illuminate\Support\Facades\Cache;

class QuoteRepository
{
    protected QuoteService $service;
    protected string $cacheKey = 'quotes_list';

    public function __construct(QuoteService $service)
    {
        $this->service = $service;
    }

    public function getQuote(int $id): array
    {
        $quotes = Cache::get($this->cacheKey, []);

        $found = $this->binarySearch($quotes, $id);

        if ($found !== null) {
            return $found;
        }

        $newQuote = $this->service->fetchQuoteById($id);

        $this->addToCache($quotes, $newQuote);

        return $newQuote;
    }
    
    public function getAll(int $perPage = 15, int $page = 1): array
    {
         $quotes = Cache::get($this->cacheKey, []);
         $offset = ($page - 1) * $perPage;
         return array_slice($quotes, $offset, $perPage);
    }

    protected function binarySearch(array $quotes, int $targetId): ?array
    {
        $low = 0;
        $high = count($quotes) - 1;

        while ($low <= $high) {
            $mid = (int) floor(($low + $high) / 2);
            $midVal = $quotes[$mid]['id'];

            if ($midVal === $targetId) {
                return $quotes[$mid];
            }

            if ($midVal < $targetId) {
                $low = $mid + 1;
            } else {
                $high = $mid - 1;
            }
        }

        return null;
    }

    protected function addToCache(array $currentQuotes, array $newQuote): void
    {
        $ids = array_column($currentQuotes, 'id');
        if (!in_array($newQuote['id'], $ids)) {
            $currentQuotes[] = $newQuote;
            
            usort($currentQuotes, fn($a, $b) => $a['id'] <=> $b['id']);
            
            Cache::forever($this->cacheKey, $currentQuotes);
        }
    }
}
