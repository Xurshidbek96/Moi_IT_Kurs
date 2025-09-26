<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Models\Teacher;
use App\Services\CacheService;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rules;
use Illuminate\Validation\ValidationException;

class TeacherController extends Controller
{
    protected $cacheService;

    public function __construct(CacheService $cacheService)
    {
        $this->cacheService = $cacheService;
    }

    /**
     * Display a listing of teachers with caching and optimized queries
     */
    public function index()
    {
        // Cache teachers list for better performance
        $teachers = $this->cacheService->remember('admin.teachers.list', function () {
            return Teacher::with('course')
                ->select('id', 'name', 'email', 'phone', 'course_id', 'img', 'status', 'created_at')
                ->orderBy('created_at', 'desc')
                ->paginate(10);
        });

        // Cache courses list
        $courses = $this->cacheService->remember('courses.all', function () {
            return Course::select('id', 'name', 'title')->orderBy('name')->get();
        });

        return view('admin.teachers.index', compact('teachers', 'courses'));
    }

    /**
     * Show the form for creating a new teacher
     */
    public function create()
    {
        // Cache available courses (without teachers)
        $availableCourses = $this->cacheService->remember('courses.available', function () {
            return Course::doesntHave('teacher')
                ->select('id', 'name', 'title')
                ->orderBy('name')
                ->get();
        });

        return view('admin.teachers.create', compact('availableCourses'));
    }

    /**
     * Store a newly created teacher with validation and optimization
     */
    public function store(Request $request)
    {
        // Validate request data
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:teachers,email',
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
            'phone' => 'required|string|max:20',
            'course_id' => 'required|exists:courses,id',
            'adress' => 'nullable|string|max:255',
            'level_edu' => 'nullable|string|max:255',
            'positsion' => 'nullable|string|max:255',
            'img' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        // Handle image upload
        $imageName = 'user.png';
        if ($request->hasFile('img')) {
            $imageName = $this->handleImageUpload($request->file('img'), 'teachers');
        }

        // Create teacher
        $teacher = Teacher::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'img' => $imageName,
            'phone' => $request->phone,
            'course_id' => $request->course_id,
            'adress' => $request->adress,
            'level_edu' => $request->level_edu,
            'positsion' => $request->positsion,
            'status' => 'active',
        ]);

        // Fire registered event
        event(new Registered($teacher));

        // Clear related caches
        $this->clearTeacherCaches();

        return redirect()->route('teachers.index')
            ->with('success', 'New teacher has been created successfully!');
    }

    /**
     * Display the specified teacher with caching
     */
    public function show($id)
    {
        $teacher = $this->cacheService->remember("teacher.{$id}.details", function () use ($id) {
            return Teacher::with(['course.category', 'course.members'])
                ->findOrFail($id);
        });

        return view('admin.teachers.show', compact('teacher'));
    }

    /**
     * Show the form for editing the specified teacher
     */
    public function edit($id)
    {
        $teacher = Teacher::findOrFail($id);
        
        // Get available courses (without teachers) plus current teacher's course
        $availableCourses = $this->cacheService->remember("courses.available.edit.{$id}", function () use ($teacher) {
            return Course::where(function ($query) use ($teacher) {
                $query->doesntHave('teacher')
                      ->orWhere('id', $teacher->course_id);
            })
            ->select('id', 'name', 'title')
            ->orderBy('name')
            ->get();
        });

        return view('admin.teachers.edit', compact('teacher', 'availableCourses'));
    }

    /**
     * Update the specified teacher with validation and optimization
     */
    public function update(Request $request, $id)
    {
        $teacher = Teacher::findOrFail($id);

        // Validate request data
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:teachers,email,' . $id,
            'password' => ['nullable', 'confirmed', Rules\Password::defaults()],
            'phone' => 'required|string|max:20',
            'course_id' => 'required|exists:courses,id',
            'adress' => 'nullable|string|max:255',
            'level_edu' => 'nullable|string|max:255',
            'positsion' => 'nullable|string|max:255',
            'img' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
            'status' => 'nullable|in:active,inactive',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        $teacherData = $request->all();

        // Handle image upload
        if ($request->hasFile('img')) {
            // Delete old image if exists
            if ($teacher->img && $teacher->img !== 'user.png') {
                Storage::disk('public')->delete('images/teachers/' . $teacher->img);
            }
            $teacherData['img'] = $this->handleImageUpload($request->file('img'), 'teachers');
        }

        // Handle password update
        if ($request->filled('password')) {
            $teacherData['password'] = Hash::make($request->password);
        } else {
            unset($teacherData['password']);
        }

        // Update teacher
        $teacher->update($teacherData);

        // Clear related caches
        $this->clearTeacherCaches($id);

        return redirect()->route('teachers.index')
            ->with('success', 'Teacher has been updated successfully!');
    }

    /**
     * Remove the specified teacher from storage
     */
    public function destroy($id)
    {
        $teacher = Teacher::findOrFail($id);

        // Delete associated image
        if ($teacher->img && $teacher->img !== 'user.png') {
            Storage::disk('public')->delete('images/teachers/' . $teacher->img);
        }

        // Delete teacher
        $teacher->delete();

        // Clear related caches
        $this->clearTeacherCaches($id);

        return redirect()->route('teachers.index')
            ->with('success', 'Teacher has been deleted successfully!');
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
     * Clear teacher-related caches
     */
    private function clearTeacherCaches($teacherId = null)
    {
        // Clear general teacher caches
        Cache::forget('admin.teachers.list');
        Cache::forget('courses.available');
        
        // Clear specific teacher cache if ID provided
        if ($teacherId) {
            Cache::forget("teacher.{$teacherId}.details");
            Cache::forget("courses.available.edit.{$teacherId}");
        }
        
        // Clear course-related caches
        Cache::forget('courses.all');
        Cache::forget('admin.courses.list');
    }
}
