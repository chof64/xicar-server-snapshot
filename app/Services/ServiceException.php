<?php

namespace App\Services;
class ServiceException extends \Exception
{
    public function __construct(
        public int $status = 400,
        public string $code,
        public string $message = null,
        public array $data = [],
    ) {
        parent::__construct($message);
    }
}