<?php

namespace FmTod\Quotes\Commands;

use Illuminate\Console\Command;
use FmTod\Quotes\Services\QuoteService;
use FmTod\Quotes\Repositories\QuoteRepository;
use FmTod\Quotes\Exceptions\RateLimitExceededException;
use Illuminate\Support\Facades\Cache;

class BatchImportQuotes extends Command
{
    protected $signature = 'quotes:batch-import {count : The number of unique quotes to import}';
    protected $description = 'Import a batch of quotes from the API into the cache.';

    protected QuoteService $service;
    protected QuoteRepository $repository;

    public function __construct(QuoteService $service, QuoteRepository $repository)
    {
        parent::__construct();
        $this->service = $service;
        $this->repository = $repository;
    }

    public function handle()
    {
        $targetCount = (int) $this->argument('count');
        $importedCount = 0;
        $skip = 0;
        
        $this->info("Starting import of {$targetCount} quotes...");

        while ($importedCount < $targetCount) {
            try {
                $batchSize = 30; 
                
                $response = $this->service->fetchQuotes(limit: $batchSize, skip: $skip);
                
                if (empty($response)) {
                    $this->warn("No more quotes available from API.");
                    break;
                }

                $newInBatch = 0;
                
                $cacheKey = 'quotes_list';
                $cachedQuotes = Cache::get($cacheKey, []);
                $existingIds = array_column($cachedQuotes, 'id');
                $existingIdMap = array_flip($existingIds);

                foreach ($response as $quote) {
                    if ($importedCount >= $targetCount) break;

                    if (!isset($existingIdMap[$quote['id']])) {
                        $cachedQuotes[] = $quote;
                        $existingIdMap[$quote['id']] = true;
                        $importedCount++;
                        $newInBatch++;
                    }
                }

                usort($cachedQuotes, fn($a, $b) => $a['id'] <=> $b['id']);
                Cache::forever($cacheKey, $cachedQuotes);

                $this->info("Fetched batch... Added {$newInBatch} new quotes. Total: {$importedCount}/{$targetCount}");
                
                $skip += $batchSize;

            } catch (RateLimitExceededException $e) {
                $wait = $e->retryAfter > 0 ? $e->retryAfter : 30;

                $this->warn("Rate limit exceeded. Waiting {$wait} seconds...");
                
                sleep($wait + 1);
                
                $this->info("Resuming...");
            } catch (\Exception $e) {
                $this->error("Error: " . $e->getMessage());
                return 1;
            }
        }

        $this->info("Import completed successfully!");
        return 0;
    }
}
