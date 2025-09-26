<?php

namespace App\Services;

use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Redis;
use Carbon\Carbon;

class CacheService
{
    /**
     * Cache duration constants (in seconds)
     */
    const CACHE_DURATION_SHORT = 300; // 5 minutes
    const CACHE_DURATION_MEDIUM = 1800; // 30 minutes
    const CACHE_DURATION_LONG = 3600; // 1 hour
    const CACHE_DURATION_VERY_LONG = 86400; // 24 hours

    /**
     * Cache key prefixes
     */
    const PREFIX_COURSE = 'course:';
    const PREFIX_USER = 'user:';
    const PREFIX_CATEGORY = 'category:';
    const PREFIX_STATS = 'stats:';
    const PREFIX_POPULAR = 'popular:';

    /**
     * Get cached data or execute callback and cache result
     */
    public function remember(string $key, int $duration, callable $callback)
    {
        return Cache::remember($key, $duration, $callback);
    }

    /**
     * Cache course data
     */
    public function cacheCourse($courseId, $data, int $duration = self::CACHE_DURATION_MEDIUM)
    {
        $key = self::PREFIX_COURSE . $courseId;
        return Cache::put($key, $data, $duration);
    }

    /**
     * Get cached course data
     */
    public function getCachedCourse($courseId)
    {
        $key = self::PREFIX_COURSE . $courseId;
        return Cache::get($key);
    }

    /**
     * Cache user data
     */
    public function cacheUser($userId, $data, int $duration = self::CACHE_DURATION_MEDIUM)
    {
        $key = self::PREFIX_USER . $userId;
        return Cache::put($key, $data, $duration);
    }

    /**
     * Get cached user data
     */
    public function getCachedUser($userId)
    {
        $key = self::PREFIX_USER . $userId;
        return Cache::get($key);
    }

    /**
     * Cache popular courses
     */
    public function cachePopularCourses($data, int $duration = self::CACHE_DURATION_LONG)
    {
        $key = self::PREFIX_POPULAR . 'courses';
        return Cache::put($key, $data, $duration);
    }

    /**
     * Get cached popular courses
     */
    public function getCachedPopularCourses()
    {
        $key = self::PREFIX_POPULAR . 'courses';
        return Cache::get($key);
    }

    /**
     * Cache statistics data
     */
    public function cacheStats($type, $data, int $duration = self::CACHE_DURATION_LONG)
    {
        $key = self::PREFIX_STATS . $type;
        return Cache::put($key, $data, $duration);
    }

    /**
     * Get cached statistics
     */
    public function getCachedStats($type)
    {
        $key = self::PREFIX_STATS . $type;
        return Cache::get($key);
    }

    /**
     * Cache category data
     */
    public function cacheCategory($categoryId, $data, int $duration = self::CACHE_DURATION_LONG)
    {
        $key = self::PREFIX_CATEGORY . $categoryId;
        return Cache::put($key, $data, $duration);
    }

    /**
     * Get cached category data
     */
    public function getCachedCategory($categoryId)
    {
        $key = self::PREFIX_CATEGORY . $categoryId;
        return Cache::get($key);
    }

    /**
     * Invalidate course cache
     */
    public function invalidateCourse($courseId)
    {
        $key = self::PREFIX_COURSE . $courseId;
        Cache::forget($key);
        
        // Also invalidate related caches
        $this->invalidatePopularCourses();
        $this->invalidateStats('courses');
    }

    /**
     * Invalidate user cache
     */
    public function invalidateUser($userId)
    {
        $key = self::PREFIX_USER . $userId;
        Cache::forget($key);
    }

    /**
     * Invalidate popular courses cache
     */
    public function invalidatePopularCourses()
    {
        $key = self::PREFIX_POPULAR . 'courses';
        Cache::forget($key);
    }

    /**
     * Invalidate statistics cache
     */
    public function invalidateStats($type)
    {
        $key = self::PREFIX_STATS . $type;
        Cache::forget($key);
    }

    /**
     * Invalidate category cache
     */
    public function invalidateCategory($categoryId)
    {
        $key = self::PREFIX_CATEGORY . $categoryId;
        Cache::forget($key);
    }

    /**
     * Clear all cache with specific prefix
     */
    public function clearByPrefix(string $prefix)
    {
        if (config('cache.default') === 'redis') {
            $keys = Redis::keys($prefix . '*');
            if (!empty($keys)) {
                Redis::del($keys);
            }
        } else {
            // For other cache drivers, we need to track keys manually
            // This is a simplified approach
            Cache::flush();
        }
    }

    /**
     * Get cache statistics
     */
    public function getCacheStats()
    {
        if (config('cache.default') === 'redis') {
            return [
                'memory_usage' => Redis::info('memory')['used_memory_human'] ?? 'N/A',
                'total_keys' => Redis::dbsize(),
                'hits' => Redis::info('stats')['keyspace_hits'] ?? 0,
                'misses' => Redis::info('stats')['keyspace_misses'] ?? 0,
            ];
        }

        return [
            'driver' => config('cache.default'),
            'status' => 'active'
        ];
    }

    /**
     * Warm up cache with frequently accessed data
     */
    public function warmUpCache()
    {
        // Cache popular courses
        $this->remember(self::PREFIX_POPULAR . 'courses', self::CACHE_DURATION_LONG, function () {
            return \App\Models\Course::with(['teacher', 'category'])
                ->where('status', 'active')
                ->orderBy('enrollment_count', 'desc')
                ->limit(10)
                ->get();
        });

        // Cache course categories
        $this->remember(self::PREFIX_CATEGORY . 'all', self::CACHE_DURATION_VERY_LONG, function () {
            return \App\Models\Category::where('status', 'active')->get();
        });

        // Cache basic statistics
        $this->remember(self::PREFIX_STATS . 'dashboard', self::CACHE_DURATION_LONG, function () {
            return [
                'total_courses' => \App\Models\Course::count(),
                'total_students' => \App\Models\Client::count(),
                'total_teachers' => \App\Models\Teacher::count(),
                'total_enrollments' => \App\Models\Members::count(),
            ];
        });
    }

    /**
     * Cache paginated results
     */
    public function cachePaginatedResults(string $key, $page, $perPage, callable $callback, int $duration = self::CACHE_DURATION_SHORT)
    {
        $cacheKey = $key . ':page:' . $page . ':per_page:' . $perPage;
        return $this->remember($cacheKey, $duration, $callback);
    }

    /**
     * Cache search results
     */
    public function cacheSearchResults(string $query, $filters, callable $callback, int $duration = self::CACHE_DURATION_SHORT)
    {
        $cacheKey = 'search:' . md5($query . serialize($filters));
        return $this->remember($cacheKey, $duration, $callback);
    }
}