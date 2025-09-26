<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class CourseController extends Controller
{
    /**
     * Display a listing of courses
     */
    public function index(Request $request): JsonResponse
    {
        $perPage = $request->get('per_page', 10);
        $categoryId = $request->get('category_id');
        
        $query = Course::with(['category', 'teacher']);
        
        if ($categoryId) {
            $query->where('category_id', $categoryId);
        }
        
        $courses = $query->paginate($perPage);
        
        return response()->json([
            'success' => true,
            'data' => $courses,
            'message' => 'Kurslar muvaffaqiyatli olindi'
        ]);
    }

    /**
     * Display the specified course
     */
    public function show($id): JsonResponse
    {
        $course = Course::with(['category', 'teacher', 'textbooks', 'members'])->find($id);
        
        if (!$course) {
            return response()->json([
                'success' => false,
                'message' => 'Kurs topilmadi'
            ], 404);
        }
        
        return response()->json([
            'success' => true,
            'data' => $course,
            'message' => 'Kurs ma\'lumotlari'
        ]);
    }

    /**
     * Search courses
     */
    public function search(Request $request): JsonResponse
    {
        $searchTerm = $request->get('q');
        $perPage = $request->get('per_page', 10);
        
        if (!$searchTerm) {
            return response()->json([
                'success' => false,
                'message' => 'Qidiruv so\'zi kiritilmagan'
            ], 400);
        }
        
        $courses = Course::with(['category', 'teacher'])
            ->where('name', 'LIKE', "%{$searchTerm}%")
            ->orWhere('title', 'LIKE', "%{$searchTerm}%")
            ->orWhere('description', 'LIKE', "%{$searchTerm}%")
            ->paginate($perPage);
        
        return response()->json([
            'success' => true,
            'data' => $courses,
            'message' => 'Qidiruv natijalari'
        ]);
    }

    /**
     * Get popular courses
     */
    public function popular(Request $request): JsonResponse
    {
        $limit = $request->get('limit', 8);
        
        $courses = Course::with(['category', 'teacher'])
            ->orderBy('members', 'DESC')
            ->take($limit)
            ->get();
        
        return response()->json([
            'success' => true,
            'data' => $courses,
            'message' => 'Mashhur kurslar'
        ]);
    }

    /**
     * Get latest courses
     */
    public function latest(Request $request): JsonResponse
    {
        $limit = $request->get('limit', 6);
        
        $courses = Course::with(['category', 'teacher'])
            ->orderBy('created_at', 'DESC')
            ->take($limit)
            ->get();
        
        return response()->json([
            'success' => true,
            'data' => $courses,
            'message' => 'Yangi kurslar'
        ]);
    }

    /**
     * Get courses by category
     */
    public function byCategory($categoryId): JsonResponse
    {
        $category = Category::find($categoryId);
        
        if (!$category) {
            return response()->json([
                'success' => false,
                'message' => 'Kategoriya topilmadi'
            ], 404);
        }
        
        $courses = Course::with(['category', 'teacher'])
            ->where('category_id', $categoryId)
            ->get();
        
        return response()->json([
            'success' => true,
            'data' => [
                'category' => $category,
                'courses' => $courses
            ],
            'message' => 'Kategoriya bo\'yicha kurslar'
        ]);
    }

    /**
     * Get course statistics
     */
    public function statistics(): JsonResponse
    {
        $stats = [
            'total_courses' => Course::count(),
            'total_categories' => Category::count(),
            'courses_by_category' => Course::selectRaw('category_id, COUNT(*) as count')
                ->groupBy('category_id')
                ->with('category')
                ->get(),
            'popular_courses' => Course::orderBy('members', 'DESC')->take(5)->get(['id', 'name', 'members'])
        ];
        
        return response()->json([
            'success' => true,
            'data' => $stats,
            'message' => 'Kurs statistikalari'
        ]);
    }
}