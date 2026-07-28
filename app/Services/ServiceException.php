<?php

namespace App\Services;

class ServiceException extends \Exception
{
    public $code;

    public function __construct(
        public int $status = 400,
        string|int $code = '',
        public ?string $message = null,
        public array $data = [],
    ) {
        $this->code = $code;
        parent::__construct($message ?? '');
    }
}