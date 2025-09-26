<?php

namespace App\Services;

use App\Models\Course;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class CourseService
{
    /**
     * Get paginated courses with optional category filter
     */
    public function getPaginatedCourses($perPage = 9, $categoryId = null)
    {
        $query = Course::with(['category', 'teacher']);
        
        if ($categoryId) {
            $query->where('category_id', $categoryId);
        }
        
        return $query->paginate($perPage);
    }

    /**
     * Search courses by name or title
     */
    public function searchCourses($searchTerm, $perPage = 9)
    {
        return Course::with(['category', 'teacher'])
            ->where('name', 'LIKE', "%{$searchTerm}%")
            ->orWhere('title', 'LIKE', "%{$searchTerm}%")
            ->paginate($perPage);
    }

    /**
     * Get popular courses by members count
     */
    public function getPopularCourses($limit = 8)
    {
        return Course::with(['category', 'teacher'])
            ->orderBy('members', 'DESC')
            ->take($limit)
            ->get();
    }

    /**
     * Get latest courses
     */
    public function getLatestCourses($limit = 6)
    {
        return Course::with(['category', 'teacher'])
            ->orderBy('id', 'DESC')
            ->take($limit)
            ->get();
    }

    /**
     * Get random courses
     */
    public function getRandomCourses($limit = 5)
    {
        return Course::with(['category', 'teacher'])
            ->inRandomOrder()
            ->take($limit)
            ->get();
    }

    /**
     * Create a new course
     */
    public function createCourse(array $data)
    {
        if (isset($data['img']) && $data['img']) {
            $data['img'] = $this->handleImageUpload($data['img']);
        }

        return Course::create($data);
    }

    /**
     * Update an existing course
     */
    public function updateCourse(Course $course, array $data)
    {
        if (isset($data['img']) && $data['img']) {
            // Delete old image if exists
            if ($course->img && $course->img !== 'default.png') {
                $this->deleteImage($course->img);
            }
            $data['img'] = $this->handleImageUpload($data['img']);
        }

        $course->update($data);
        return $course;
    }

    /**
     * Delete a course
     */
    public function deleteCourse(Course $course)
    {
        // Delete course image if exists
        if ($course->img && $course->img !== 'default.png') {
            $this->deleteImage($course->img);
        }

        return $course->delete();
    }

    /**
     * Handle image upload
     */
    private function handleImageUpload($image)
    {
        $imageName = time() . '.' . $image->getClientOriginalExtension();
        $destinationPath = public_path('/images/courses/');
        
        // Create directory if it doesn't exist
        if (!file_exists($destinationPath)) {
            mkdir($destinationPath, 0755, true);
        }
        
        $image->move($destinationPath, $imageName);
        return $imageName;
    }

    /**
     * Delete image file
     */
    private function deleteImage($imageName)
    {
        $imagePath = public_path('/images/courses/' . $imageName);
        if (file_exists($imagePath)) {
            unlink($imagePath);
        }
    }

    /**
     * Get course statistics
     */
    public function getCourseStatistics()
    {
        return [
            'total_courses' => Course::count(),
            'active_courses' => Course::where('status', 1)->count(),
            'total_categories' => Category::count(),
            'courses_by_category' => Course::selectRaw('category_id, COUNT(*) as count')
                ->groupBy('category_id')
                ->with('category')
                ->get()
        ];
    }
}