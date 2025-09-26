<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Course;
use App\Models\Teacher;
use App\Services\CacheService;
use App\Services\CourseService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;

class CourseController extends Controller
{
    protected $cacheService;
    protected $courseService;

    public function __construct(CacheService $cacheService, CourseService $courseService)
    {
        $this->cacheService = $cacheService;
        $this->courseService = $courseService;
    }

    /**
     * Display a listing of courses with caching and optimized queries
     */
    public function index()
    {
        // Cache courses list for better performance
        $courses = $this->cacheService->remember('admin.courses.list', function () {
            return Course::with(['category', 'teacher'])
                ->select('id', 'name', 'title', 'price', 'category_id', 'img1', 'created_at', 'members')
                ->orderBy('created_at', 'desc')
                ->paginate(10);
        });

        // Cache teachers list
        $teachers = $this->cacheService->remember('admin.teachers.list', function () {
            return Teacher::select('id', 'name', 'course_id')->get();
        });

        return view('admin.courses.index', compact('courses', 'teachers'));
    }

    /**
     * Show the form for creating a new course
     */
    public function create()
    {
        // Cache categories for form
        $categories = $this->cacheService->remember('categories.all', function () {
            return Category::select('id', 'name')->orderBy('name')->get();
        });

        return view('admin.courses.create', compact('categories'));
    }

    /**
     * Store a newly created course with validation and image optimization
     */
    public function store(Request $request)
    {
        // Validate request data
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'price' => 'required|numeric|min:0',
            'category_id' => 'required|exists:categories,id',
            'img1' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
            'img2' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        $courseData = $request->all();

        // Handle image uploads with optimization
        if ($request->hasFile('img1')) {
            $courseData['img1'] = $this->handleImageUpload($request->file('img1'), 'courses');
        } else {
            $courseData['img1'] = 'course.png';
        }

        if ($request->hasFile('img2')) {
            $courseData['img2'] = $this->handleImageUpload($request->file('img2'), 'courses');
        } else {
            $courseData['img2'] = 'course.png';
        }

        // Create course using service
        $course = $this->courseService->createCourse($courseData);

        // Clear related caches
        $this->clearCourseCaches();

        return redirect()->route('courses.index')
            ->with('success', 'New course has been created successfully!');
    }

    /**
     * Display the specified course with caching
     */
    public function show($id)
    {
        $course = $this->cacheService->remember("course.{$id}.details", function () use ($id) {
            return Course::with(['category', 'teacher', 'textbooks'])
                ->findOrFail($id);
        });

        return view('admin.courses.show', compact('course'));
    }

    /**
     * Show the form for editing the specified course
     */
    public function edit($id)
    {
        $course = Course::findOrFail($id);
        
        $categories = $this->cacheService->remember('categories.all', function () {
            return Category::select('id', 'name')->orderBy('name')->get();
        });

        return view('admin.courses.edit', compact('course', 'categories'));
    }

    /**
     * Update the specified course with validation and optimization
     */
    public function update(Request $request, $id)
    {
        $course = Course::findOrFail($id);

        // Validate request data
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'price' => 'required|numeric|min:0',
            'category_id' => 'required|exists:categories,id',
            'img1' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
            'img2' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        $courseData = $request->all();

        // Handle image uploads
        if ($request->hasFile('img1')) {
            // Delete old image if exists
            if ($course->img1 && $course->img1 !== 'course.png') {
                Storage::disk('public')->delete('images/courses/' . $course->img1);
            }
            $courseData['img1'] = $this->handleImageUpload($request->file('img1'), 'courses');
        }

        if ($request->hasFile('img2')) {
            // Delete old image if exists
            if ($course->img2 && $course->img2 !== 'course.png') {
                Storage::disk('public')->delete('images/courses/' . $course->img2);
            }
            $courseData['img2'] = $this->handleImageUpload($request->file('img2'), 'courses');
        }

        // Update course
        $course->update($courseData);

        // Clear related caches
        $this->clearCourseCaches($id);

        return redirect()->route('courses.index')
            ->with('success', 'Course has been updated successfully!');
    }

    /**
     * Remove the specified course from storage
     */
    public function destroy($id)
    {
        $course = Course::findOrFail($id);

        // Delete associated images
        if ($course->img1 && $course->img1 !== 'course.png') {
            Storage::disk('public')->delete('images/courses/' . $course->img1);
        }
        if ($course->img2 && $course->img2 !== 'course.png') {
            Storage::disk('public')->delete('images/courses/' . $course->img2);
        }

        // Delete course
        $course->delete();

        // Clear related caches
        $this->clearCourseCaches($id);

        return redirect()->route('courses.index')
            ->with('success', 'Course has been deleted successfully!');
    }

    /**
     * Handle image upload with optimization
     */
    private function handleImageUpload($file, $directory)
    {
        $filename = time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
        $path = $file->storeAs("images/{$directory}", $filename, 'public');
        
        return $filename;
    }

    /**
     * Clear course-related caches
     */
    private function clearCourseCaches($courseId = null)
    {
        // Clear general course caches
        Cache::forget('admin.courses.list');
        Cache::forget('courses.popular');
        Cache::forget('courses.latest');
        
        // Clear specific course cache if ID provided
        if ($courseId) {
            Cache::forget("course.{$courseId}.details");
        }
        
        // Clear category-related caches
        Cache::forget('categories.with.courses');
    }
}
