<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Cache;

class Course extends Model
{
    use HasFactory;

    protected $guarded = [];

    /**
     * The attributes that should be cast to native types
     */
    protected $casts = [
        'price' => 'decimal:2',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    /**
     * Boot the model and add global scopes
     */
    protected static function boot()
    {
        parent::boot();

        // Clear cache when course is created, updated, or deleted
        static::saved(function ($course) {
            Cache::forget('courses.popular');
            Cache::forget('courses.latest');
            Cache::forget('admin.courses.list');
            Cache::forget("course.{$course->id}.details");
        });

        static::deleted(function ($course) {
            Cache::forget('courses.popular');
            Cache::forget('courses.latest');
            Cache::forget('admin.courses.list');
            Cache::forget("course.{$course->id}.details");
        });
    }

    /**
     * Relationship with Teacher model
     */
    public function teacher()
    {
        return $this->hasOne(Teacher::class);
    }

    /**
     * Relationship with Category model
     */
    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    /**
     * Relationship with Textbook model
     */
    public function textbooks()
    {
        return $this->hasMany(Textbook::class);
    }

    /**
     * Relationship with Members model
     */
    public function members()
    {
        return $this->hasMany(Members::class);
    }

    /**
     * Scope for popular courses based on member count
     */
    public function scopePopular(Builder $query, $limit = 10)
    {
        return $query->withCount('members')
            ->orderBy('members_count', 'desc')
            ->limit($limit);
    }

    /**
     * Scope for latest courses
     */
    public function scopeLatest(Builder $query, $limit = 10)
    {
        return $query->orderBy('created_at', 'desc')
            ->limit($limit);
    }

    /**
     * Scope for courses by category
     */
    public function scopeByCategory(Builder $query, $categoryId)
    {
        return $query->where('category_id', $categoryId);
    }

    /**
     * Scope for active courses (with price > 0)
     */
    public function scopeActive(Builder $query)
    {
        return $query->where('price', '>', 0);
    }

    /**
     * Scope for courses with teachers
     */
    public function scopeWithTeacher(Builder $query)
    {
        return $query->whereHas('teacher');
    }

    /**
     * Get formatted price attribute
     */
    public function getFormattedPriceAttribute()
    {
        return number_format($this->price, 0, '.', ',') . ' UZS';
    }

    /**
     * Get course image URL
     */
    public function getImageUrlAttribute()
    {
        if ($this->img1 && $this->img1 !== 'course.png') {
            return asset('storage/images/courses/' . $this->img1);
        }
        return asset('images/course.png');
    }

    /**
     * Get member count attribute
     */
    public function getMemberCountAttribute()
    {
        return $this->members()->count();
    }

    /**
     * Check if course has available spots
     */
    public function hasAvailableSpots($maxMembers = 50)
    {
        return $this->member_count < $maxMembers;
    }

    /**
     * Get course duration in a readable format
     */
    public function getDurationAttribute()
    {
        // Assuming duration is stored in hours
        if (isset($this->attributes['duration'])) {
            $hours = $this->attributes['duration'];
            if ($hours >= 24) {
                $days = floor($hours / 24);
                $remainingHours = $hours % 24;
                return $days . ' days' . ($remainingHours > 0 ? ' ' . $remainingHours . ' hours' : '');
            }
            return $hours . ' hours';
        }
        return 'Duration not specified';
    }
}
