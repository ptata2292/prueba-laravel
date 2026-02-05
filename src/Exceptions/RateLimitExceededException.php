<?php

namespace FmTod\Quotes\Exceptions;

use Exception;

class RateLimitExceededException extends Exception
{
    public int $retryAfter;

    public function __construct(string $message = "", int $retryAfter = 0, int $code = 0, \Throwable $previous = null)
    {
        parent::__construct($message, $code, $previous);
        $this->retryAfter = $retryAfter;
    }
}
