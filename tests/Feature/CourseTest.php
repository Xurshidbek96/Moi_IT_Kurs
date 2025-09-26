<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;
use App\Models\Course;
use App\Models\Category;
use App\Models\Teacher;
use App\Models\User;

class CourseTest extends TestCase
{
    use RefreshDatabase, WithFaker;

    protected function setUp(): void
    {
        parent::setUp();
        
        // Create a test user for authentication
        $this->user = User::factory()->create();
        
        // Create test category
        $this->category = Category::create([
            'name' => 'Test Category',
            'img' => 'test.jpg'
        ]);
    }

    /** @test */
    public function it_can_display_courses_list()
    {
        // Create test courses
        Course::factory()->count(3)->create([
            'category_id' => $this->category->id
        ]);

        $response = $this->get('/all');

        $response->assertStatus(200);
        $response->assertViewIs('front.all');
        $response->assertViewHas('courses');
        $response->assertViewHas('category');
    }

    /** @test */
    public function it_can_filter_courses_by_category()
    {
        // Create courses with different categories
        $course1 = Course::factory()->create(['category_id' => $this->category->id]);
        
        $anotherCategory = Category::create(['name' => 'Another Category', 'img' => 'another.jpg']);
        $course2 = Course::factory()->create(['category_id' => $anotherCategory->id]);

        $response = $this->get("/filter/all/{$this->category->id}");

        $response->assertStatus(200);
        $response->assertViewIs('front.all');
    }

    /** @test */
    public function it_can_search_courses()
    {
        Course::factory()->create([
            'name' => 'Laravel Development',
            'title' => 'Learn Laravel Framework',
            'category_id' => $this->category->id
        ]);

        Course::factory()->create([
            'name' => 'PHP Basics',
            'title' => 'PHP Programming',
            'category_id' => $this->category->id
        ]);

        $response = $this->get('/search?search=Laravel');

        $response->assertStatus(200);
        $response->assertViewIs('front.search');
        $response->assertViewHas('courses');
    }

    /** @test */
    public function it_can_show_single_course()
    {
        $course = Course::factory()->create([
            'category_id' => $this->category->id
        ]);

        $response = $this->get("/single_course/{$course->id}");

        $response->assertStatus(200);
        $response->assertViewIs('front.single_course');
        $response->assertViewHas('course');
    }

    /** @test */
    public function authenticated_admin_can_create_course()
    {
        $this->actingAs($this->user);

        $courseData = [
            'name' => 'New Course',
            'title' => 'New Course Title',
            'description' => 'Course description',
            'price' => 100000,
            'category_id' => $this->category->id,
            'duration' => '3 months',
            'level' => 'beginner'
        ];

        $response = $this->post('/courses', $courseData);

        $response->assertRedirect();
        $this->assertDatabaseHas('courses', [
            'name' => 'New Course',
            'title' => 'New Course Title'
        ]);
    }

    /** @test */
    public function authenticated_admin_can_update_course()
    {
        $this->actingAs($this->user);

        $course = Course::factory()->create([
            'category_id' => $this->category->id
        ]);

        $updateData = [
            'name' => 'Updated Course Name',
            'title' => 'Updated Course Title',
            'description' => 'Updated description',
            'price' => 150000,
            'category_id' => $this->category->id
        ];

        $response = $this->put("/courses/{$course->id}", $updateData);

        $response->assertRedirect();
        $this->assertDatabaseHas('courses', [
            'id' => $course->id,
            'name' => 'Updated Course Name'
        ]);
    }

    /** @test */
    public function authenticated_admin_can_delete_course()
    {
        $this->actingAs($this->user);

        $course = Course::factory()->create([
            'category_id' => $this->category->id
        ]);

        $response = $this->delete("/courses/{$course->id}");

        $response->assertRedirect();
        $this->assertDatabaseMissing('courses', [
            'id' => $course->id
        ]);
    }

    /** @test */
    public function guest_cannot_access_admin_course_routes()
    {
        $course = Course::factory()->create([
            'category_id' => $this->category->id
        ]);

        // Test create
        $response = $this->post('/courses', []);
        $response->assertRedirect('/login');

        // Test update
        $response = $this->put("/courses/{$course->id}", []);
        $response->assertRedirect('/login');

        // Test delete
        $response = $this->delete("/courses/{$course->id}");
        $response->assertRedirect('/login');
    }
}