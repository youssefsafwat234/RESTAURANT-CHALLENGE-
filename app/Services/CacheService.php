<?php

namespace App\Services;

use Illuminate\Support\Facades\Cache;

class CacheService
{
    /**
     * Cache key prefixes.
     */
    const PREFIX_ORDERS = 'orders';
    const PREFIX_PRODUCTS = 'products';
    const PREFIX_BRANCHES = 'branches';
    const PREFIX_REVENUE = 'revenue';
    const PREFIX_STATISTICS = 'statistics';

    /**
     * Cache TTL constants (in minutes).
     */
    const TTL_SHORT = 15;      // 15 minutes
    const TTL_MEDIUM = 60;     // 1 hour
    const TTL_LONG = 240;      // 4 hours
    const TTL_VERY_LONG = 1440; // 24 hours

    /**
     * Remember cache with automatic key generation.
     *
     * @param string $prefix
     * @param array $params
     * @param int $ttl
     * @param callable $callback
     * @return mixed
     */
    public function remember(string $prefix, array $params, int $ttl, callable $callback)
    {
        $key = $this->generateKey($prefix, $params);
        return Cache::remember($key, now()->addMinutes($ttl), $callback);
    }

    /**
     * Store data in cache.
     *
     * @param string $prefix
     * @param array $params
     * @param mixed $data
     * @param int $ttl
     * @return bool
     */
    public function put(string $prefix, array $params, $data, int $ttl): bool
    {
        $key = $this->generateKey($prefix, $params);
        return Cache::put($key, $data, now()->addMinutes($ttl));
    }

    /**
     * Get data from cache.
     *
     * @param string $prefix
     * @param array $params
     * @param mixed $default
     * @return mixed
     */
    public function get(string $prefix, array $params, $default = null)
    {
        $key = $this->generateKey($prefix, $params);
        return Cache::get($key, $default);
    }

    /**
     * Forget cache by key pattern.
     *
     * @param string $prefix
     * @param array $params
     * @return bool
     */
    public function forget(string $prefix, array $params = []): bool
    {
        if (empty($params)) {
            // Forget all keys with this prefix
            return $this->forgetByPattern($prefix . '.*');
        }

        $key = $this->generateKey($prefix, $params);
        return Cache::forget($key);
    }

    /**
     * Clear all cache related to orders.
     */
    public function clearOrdersCache(): void
    {
        $this->forgetByPattern(self::PREFIX_ORDERS . '.*');
        $this->forgetByPattern(self::PREFIX_REVENUE . '.*');
        $this->forgetByPattern(self::PREFIX_STATISTICS . '.*');
    }

    /**
     * Clear all cache related to products.
     */
    public function clearProductsCache(): void
    {
        $this->forgetByPattern(self::PREFIX_PRODUCTS . '.*');
    }

    /**
     * Clear all cache related to branches.
     */
    public function clearBranchesCache(): void
    {
        $this->forgetByPattern(self::PREFIX_BRANCHES . '.*');
    }

    /**
     * Clear cache for a specific branch.
     *
     * @param int $branchId
     */
    public function clearBranchCache(int $branchId): void
    {
        $this->forgetByPattern(self::PREFIX_BRANCHES . ".{$branchId}.*");
        $this->forgetByPattern(self::PREFIX_ORDERS . ".branch.{$branchId}.*");
    }

    /**
     * Generate cache key from prefix and parameters.
     *
     * @param string $prefix
     * @param array $params
     * @return string
     */
    private function generateKey(string $prefix, array $params): string
    {
        if (empty($params)) {
            return $prefix;
        }

        $paramString = http_build_query($params);
        $hash = md5($paramString);

        return "{$prefix}.{$hash}";
    }

    /**
     * Forget cache keys by pattern.
     *
     * @param string $pattern
     * @return bool
     */
    private function forgetByPattern(string $pattern): bool
    {
        try {
            // For Redis cache store
            if (config('cache.default') === 'redis') {
                $redis = Cache::getRedis();
                $keys = $redis->keys($pattern);

                if (!empty($keys)) {
                    $redis->del($keys);
                }

                return true;
            }

            // For other cache stores, we can't easily pattern match
            // This is a limitation of non-Redis cache stores
            return false;
        } catch (\Exception $e) {
            // Log the error but don't fail
            \Log::warning('Failed to clear cache pattern: ' . $pattern, ['error' => $e->getMessage()]);
            return false;
        }
    }

    /**
     * Get cache statistics.
     *
     * @return array
     */
    public function getStatistics(): array
    {
        try {
            if (config('cache.default') === 'redis') {
                $redis = Cache::getRedis();
                $info = $redis->info();

                return [
                    'driver' => 'redis',
                    'connected_clients' => $info['connected_clients'] ?? 0,
                    'used_memory' => $info['used_memory_human'] ?? 'N/A',
                    'total_commands_processed' => $info['total_commands_processed'] ?? 0,
                    'keyspace_hits' => $info['keyspace_hits'] ?? 0,
                    'keyspace_misses' => $info['keyspace_misses'] ?? 0,
                ];
            }

            return [
                'driver' => config('cache.default'),
                'message' => 'Statistics not available for this cache driver'
            ];
        } catch (\Exception $e) {
            return [
                'error' => 'Failed to get cache statistics: ' . $e->getMessage()
            ];
        }
    }
}


