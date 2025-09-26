<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Services\CacheService;
use App\Models\Course;
use App\Models\Category;
use App\Models\Client;
use App\Models\Teacher;
use App\Models\Members;

class CacheWarmup extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'cache:warmup {--force : Force cache refresh}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Warm up application cache with frequently accessed data';

    /**
     * Cache service instance
     */
    protected $cacheService;

    /**
     * Create a new command instance.
     */
    public function __construct(CacheService $cacheService)
    {
        parent::__construct();
        $this->cacheService = $cacheService;
    }

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('Starting cache warmup...');

        $force = $this->option('force');

        if ($force) {
            $this->info('Clearing existing cache...');
            $this->call('cache:clear');
        }

        $this->warmupPopularCourses();
        $this->warmupCategories();
        $this->warmupStatistics();
        $this->warmupRecentCourses();
        $this->warmupTopTeachers();

        $this->info('Cache warmup completed successfully!');
    }

    /**
     * Warm up popular courses cache
     */
    private function warmupPopularCourses()
    {
        $this->info('Warming up popular courses...');
        
        $this->cacheService->remember(
            'popular:courses',
            CacheService::CACHE_DURATION_LONG,
            function () {
                return Course::with(['teacher', 'category'])
                    ->where('status', 'active')
                    ->orderBy('enrollment_count', 'desc')
                    ->limit(10)
                    ->get();
            }
        );

        $this->line('✓ Popular courses cached');
    }

    /**
     * Warm up categories cache
     */
    private function warmupCategories()
    {
        $this->info('Warming up categories...');
        
        $this->cacheService->remember(
            'categories:all',
            CacheService::CACHE_DURATION_VERY_LONG,
            function () {
                return Category::where('status', 'active')
                    ->orderBy('name')
                    ->get();
            }
        );

        $this->line('✓ Categories cached');
    }

    /**
     * Warm up statistics cache
     */
    private function warmupStatistics()
    {
        $this->info('Warming up statistics...');
        
        $this->cacheService->remember(
            'stats:dashboard',
            CacheService::CACHE_DURATION_LONG,
            function () {
                return [
                    'total_courses' => Course::count(),
                    'active_courses' => Course::where('status', 'active')->count(),
                    'total_students' => Client::count(),
                    'verified_students' => Client::whereNotNull('email_verified_at')->count(),
                    'total_teachers' => Teacher::count(),
                    'active_teachers' => Teacher::where('status', 'active')->count(),
                    'total_enrollments' => Members::count(),
                    'active_enrollments' => Members::where('status', 'approved')->count(),
                ];
            }
        );

        $this->line('✓ Statistics cached');
    }

    /**
     * Warm up recent courses cache
     */
    private function warmupRecentCourses()
    {
        $this->info('Warming up recent courses...');
        
        $this->cacheService->remember(
            'courses:recent',
            CacheService::CACHE_DURATION_MEDIUM,
            function () {
                return Course::with(['teacher', 'category'])
                    ->where('status', 'active')
                    ->orderBy('created_at', 'desc')
                    ->limit(8)
                    ->get();
            }
        );

        $this->line('✓ Recent courses cached');
    }

    /**
     * Warm up top teachers cache
     */
    private function warmupTopTeachers()
    {
        $this->info('Warming up top teachers...');
        
        $this->cacheService->remember(
            'teachers:top',
            CacheService::CACHE_DURATION_LONG,
            function () {
                return Teacher::with(['courses'])
                    ->where('status', 'active')
                    ->withCount(['courses as active_courses_count' => function ($query) {
                        $query->where('status', 'active');
                    }])
                    ->orderBy('active_courses_count', 'desc')
                    ->limit(6)
                    ->get();
            }
        );

        $this->line('✓ Top teachers cached');
    }
}