<?php

namespace FmTod\Quotes\Facades;

use Illuminate\Support\Facades\Facade;

/**
 * @method static array getQuote(int $id)
 * @method static array getAll(int $perPage = 15, int $page = 1)
 * 
 * @see \FmTod\Quotes\Repositories\QuoteRepository
 */
class Quotes extends Facade
{
    protected static function getFacadeAccessor()
    {
        return \FmTod\Quotes\Repositories\QuoteRepository::class;
    }
}
