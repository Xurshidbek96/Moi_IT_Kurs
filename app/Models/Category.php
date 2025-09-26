<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Cache;

class Category extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'description',
        'img'
    ];

    /**
     * The attributes that should be cast to native types
     */
    protected $casts = [
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    /**
     * Boot the model and add cache clearing
     */
    protected static function boot()
    {
        parent::boot();

        // Clear cache when category is created, updated, or deleted
        static::saved(function ($category) {
            Cache::forget('categories.all');
            Cache::forget('categories.with.courses');
            Cache::forget('admin.categories.list');
            Cache::forget("category.{$category->id}.details");
        });

        static::deleted(function ($category) {
            Cache::forget('categories.all');
            Cache::forget('categories.with.courses');
            Cache::forget('admin.categories.list');
            Cache::forget("category.{$category->id}.details");
        });
    }

    /**
     * Relationship with Course model
     */
    public function courses()
    {
        return $this->hasMany(Course::class);
    }

    /**
     * Scope for categories with courses
     */
    public function scopeWithCourses(Builder $query)
    {
        return $query->whereHas('courses');
    }

    /**
     * Scope for popular categories based on course count
     */
    public function scopePopular(Builder $query, $limit = 10)
    {
        return $query->withCount('courses')
            ->orderBy('courses_count', 'desc')
            ->limit($limit);
    }

    /**
     * Scope for categories ordered by name
     */
    public function scopeOrdered(Builder $query)
    {
        return $query->orderBy('name');
    }

    /**
     * Get category image URL
     */
    public function getImageUrlAttribute()
    {
        if ($this->img && $this->img !== 'course.png') {
            return asset('storage/images/categories/' . $this->img);
        }
        return asset('images/course.png');
    }

    /**
     * Get course count attribute
     */
    public function getCourseCountAttribute()
    {
        return $this->courses()->count();
    }

    /**
     * Get active courses count
     */
    public function getActiveCourseCountAttribute()
    {
        return $this->courses()->where('price', '>', 0)->count();
    }

    /**
     * Check if category has courses
     */
    public function hasCourses()
    {
        return $this->courses()->exists();
    }

    /**
     * Get the most popular course in this category
     */
    public function getMostPopularCourse()
    {
        return $this->courses()
            ->withCount('members')
            ->orderBy('members_count', 'desc')
            ->first();
    }
}
