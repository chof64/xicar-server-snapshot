<?php

namespace App\Services;

class ServiceException extends \Exception
{
    public function __construct(
        public int $status = 400,
        public string|int $errorCode = '',
        public ?string $detailMessage = null,
        public array $data = [],
    ) {
        parent::__construct($detailMessage ?? '');
    }
}