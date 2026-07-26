<?php

namespace App\Facades;

use Illuminate\Support\Facades\Facade;
use App\Services\RedisJsonService;

/**
 * @method static mixed get(string $key)
 * @method static void set(string $key, array $data, ?int $ttl = null)
 * @method static void patch(string $key, string $path, mixed $value, ?int $ttl = null)
 * 
 * @see \App\Services\RedisJsonService
 */
class RedisJson extends Facade
{
    protected static function getFacadeAccessor(): string
    {
        return RedisJsonService::class;
    }
}
