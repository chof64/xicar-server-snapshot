<?php

namespace App\Interface;

interface ServiceProfile
{
    public static function serviceName(): string;
    public function getAccessStatus(): ?string;
}