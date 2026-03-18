<?php

namespace App\Services;

use Illuminate\Support\Facades\Cache;

class CacheService
{
    /**
     * Get data from cache or store it if not present.
     */
    public function remember(string $key, \Closure $callback, int $seconds = 3600): mixed
    {
        return Cache::remember($key, $seconds, $callback);
    }

    /**
     * Invalidate a cache key.
     */
    public function invalidate(string $key): bool
    {
        return Cache::forget($key);
    }

    /**
     * Specialized: Cache a tenant's compliance status summary.
     */
    public function getTenantComplianceSummary(int $tenantId, \Closure $callback): array
    {
        return $this->remember("tenant_{$tenantId}_compliance_summary", $callback, 600);
    }
}
