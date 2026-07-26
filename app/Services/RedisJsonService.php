<?php

namespace App\Services;
use Illuminate\Support\Facades\Redis;

class RedisJsonService
{
    private string $prefix;
    public function __construct()
    {
        $this->prefix = config('database.redis.options.prefix', '');
    }

    private function raw(string $key): string
    {
        return $this->prefix . $key;
    }
    public function get(string $key): ?array
    {
        $result = Redis::executeRaw(['JSON.GET', $this->raw($key)]);
        return $result ? json_decode($result, true) : null;
    }
    public function set(string $key, array $data, ?int $ttl = null): void
    {
        Redis::executeRaw(['JSON.SET', $this->raw($key), '$', json_encode($data)]);
        if ($ttl) {
            Redis::expire($key, $ttl);
        }
    }

    public function patch(string $key, string $path, mixed $value, ?int $ttl = null): void
    {
        Redis::executeRaw(['JSON.SET', $this->raw($key), $path, json_encode($value)]);
        if ($ttl) {
            Redis::expire($key, $ttl);
        }
    }
}