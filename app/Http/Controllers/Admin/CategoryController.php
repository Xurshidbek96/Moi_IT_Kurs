<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Services\CacheService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;

class CategoryController extends Controller
{
    protected $cacheService;

    public function __construct(CacheService $cacheService)
    {
        $this->cacheService = $cacheService;
    }

    /**
     * Display a listing of categories with caching
     */
    public function index()
    {
        // Cache categories list for better performance
        $categories = $this->cacheService->remember('admin.categories.list', function () {
            return Category::withCount('courses')
                ->orderBy('name')
                ->paginate(10);
        });

        return view('admin.categories.index', compact('categories'));
    }

    /**
     * Show the form for creating a new category
     */
    public function create()
    {
        return view('admin.categories.create');
    }

    /**
     * Store a newly created category with validation
     */
    public function store(Request $request)
    {
        // Validate request data
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255|unique:categories,name',
            'description' => 'nullable|string',
            'img' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        $categoryData = $request->all();

        // Handle image upload with optimization
        if ($request->hasFile('img')) {
            $categoryData['img'] = $this->handleImageUpload($request->file('img'), 'categories');
        } else {
            $categoryData['img'] = 'course.png';
        }

        // Create category
        Category::create($categoryData);

        // Clear related caches
        $this->clearCategoryCaches();

        return redirect()->route('categories.index')
            ->with('success', 'New category has been created successfully!');
    }

    /**
     * Display the specified category with courses
     */
    public function show($id)
    {
        $category = $this->cacheService->remember("category.{$id}.details", function () use ($id) {
            return Category::with(['courses' => function ($query) {
                $query->select('id', 'name', 'title', 'price', 'category_id', 'img1', 'created_at')
                      ->orderBy('created_at', 'desc');
            }])->findOrFail($id);
        });

        return view('admin.categories.show', compact('category'));
    }

    /**
     * Show the form for editing the specified category
     */
    public function edit($id)
    {
        $category = Category::findOrFail($id);
        return view('admin.categories.edit', compact('category'));
    }

    /**
     * Update the specified category with validation
     */
    public function update(Request $request, $id)
    {
        $category = Category::findOrFail($id);

        // Validate request data
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255|unique:categories,name,' . $id,
            'description' => 'nullable|string',
            'img' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        $categoryData = $request->all();

        // Handle image upload
        if ($request->hasFile('img')) {
            // Delete old image if exists
            if ($category->img && $category->img !== 'course.png') {
                Storage::disk('public')->delete('images/categories/' . $category->img);
            }
            $categoryData['img'] = $this->handleImageUpload($request->file('img'), 'categories');
        }

        // Update category
        $category->update($categoryData);

        // Clear related caches
        $this->clearCategoryCaches($id);

        return redirect()->route('categories.index')
            ->with('success', 'Category has been updated successfully!');
    }

    /**
     * Remove the specified category from storage
     */
    public function destroy($id)
    {
        $category = Category::findOrFail($id);

        // Check if category has courses
        if ($category->courses()->count() > 0) {
            return redirect()->route('categories.index')
                ->with('error', 'Cannot delete category that has courses!');
        }

        // Delete associated image
        if ($category->img && $category->img !== 'course.png') {
            Storage::disk('public')->delete('images/categories/' . $category->img);
        }

        // Delete category
        $category->delete();

        // Clear related caches
        $this->clearCategoryCaches($id);

        return redirect()->route('categories.index')
            ->with('success', 'Category has been deleted successfully!');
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
     * Clear category-related caches
     */
    private function clearCategoryCaches($categoryId = null)
    {
        // Clear general category caches
        Cache::forget('admin.categories.list');
        Cache::forget('categories.all');
        Cache::forget('categories.with.courses');
        
        // Clear specific category cache if ID provided
        if ($categoryId) {
            Cache::forget("category.{$categoryId}.details");
        }
        
        // Clear course-related caches that depend on categories
        Cache::forget('admin.courses.list');
        Cache::forget('courses.popular');
    }
}
