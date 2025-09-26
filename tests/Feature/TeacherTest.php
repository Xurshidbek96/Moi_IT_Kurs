<?php

namespace Tests\Feature;

use App\Models\Teacher;
use App\Models\Course;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TeacherTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        
        // Create admin user for authenticated requests
        $this->admin = User::factory()->create();
    }

    public function test_admin_can_view_teachers_list()
    {
        Teacher::factory()->count(3)->create();

        $response = $this->actingAs($this->admin)
                         ->get('/admin/teachers');

        $response->assertStatus(200);
        $response->assertViewIs('admin.teachers.index');
    }

    public function test_admin_can_view_create_teacher_form()
    {
        $response = $this->actingAs($this->admin)
                         ->get('/admin/teachers/create');

        $response->assertStatus(200);
        $response->assertViewIs('admin.teachers.create');
    }

    public function test_admin_can_create_teacher()
    {
        $course = Course::factory()->create();
        
        $teacherData = [
            'name' => 'John Doe',
            'email' => 'john@example.com',
            'phone' => '+998901234567',
            'course_id' => $course->id,
            'address' => 'Tashkent, Uzbekistan',
            'education' => 'Master Degree',
            'position' => 'Senior Teacher',
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ];

        $response = $this->actingAs($this->admin)
                         ->post('/admin/teachers', $teacherData);

        $response->assertRedirect('/admin/teachers');
        $this->assertDatabaseHas('teachers', [
            'name' => 'John Doe',
            'email' => 'john@example.com',
            'course_id' => $course->id,
        ]);
    }

    public function test_admin_can_delete_teacher()
    {
        $teacher = Teacher::factory()->create();

        $response = $this->actingAs($this->admin)
                         ->delete("/admin/teachers/{$teacher->id}");

        $response->assertRedirect('/admin/teachers');
        $this->assertDatabaseMissing('teachers', ['id' => $teacher->id]);
    }

    public function test_teacher_can_view_dashboard()
    {
        $teacher = Teacher::factory()->create();

        $response = $this->actingAs($teacher, 'teacher')
                         ->get('/teacher/dashboard');

        $response->assertStatus(200);
        $response->assertViewIs('teacher.dashboard');
    }

    public function test_teacher_can_view_profile()
    {
        $teacher = Teacher::factory()->create();

        $response = $this->actingAs($teacher, 'teacher')
                         ->get('/teacher/profile');

        $response->assertStatus(200);
        $response->assertViewIs('teacher.profile');
    }

    public function test_teacher_can_update_profile()
    {
        $teacher = Teacher::factory()->create();
        
        $updateData = [
            'name' => 'Updated Name',
            'phone' => '+998901111111',
            'address' => 'Updated Address',
            'education' => 'Updated Education',
            'position' => 'Updated Position',
        ];

        $response = $this->actingAs($teacher, 'teacher')
                         ->put('/teacher/profile', $updateData);

        $response->assertRedirect('/teacher/profile');
        $this->assertDatabaseHas('teachers', [
            'id' => $teacher->id,
            'name' => 'Updated Name',
            'phone' => '+998901111111',
        ]);
    }

    public function test_teacher_can_view_members()
    {
        $teacher = Teacher::factory()->create();

        $response = $this->actingAs($teacher, 'teacher')
                         ->get('/teacher/members');

        $response->assertStatus(200);
        $response->assertViewIs('teacher.members');
    }

    public function test_guest_cannot_access_teacher_dashboard()
    {
        $response = $this->get('/teacher/dashboard');
        $response->assertRedirect('/login');
    }

    public function test_client_cannot_access_teacher_dashboard()
    {
        $client = \App\Models\Client::factory()->create();

        $response = $this->actingAs($client, 'client')
                         ->get('/teacher/dashboard');

        $response->assertRedirect('/login');
    }

    public function test_teacher_creation_requires_valid_email()
    {
        $course = Course::factory()->create();
        
        $teacherData = [
            'name' => 'John Doe',
            'email' => 'invalid-email',
            'phone' => '+998901234567',
            'course_id' => $course->id,
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ];

        $response = $this->actingAs($this->admin)
                         ->post('/admin/teachers', $teacherData);

        $response->assertSessionHasErrors(['email']);
    }

    public function test_teacher_creation_requires_unique_email()
    {
        $existingTeacher = Teacher::factory()->create();
        $course = Course::factory()->create();
        
        $teacherData = [
            'name' => 'John Doe',
            'email' => $existingTeacher->email,
            'phone' => '+998901234567',
            'course_id' => $course->id,
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ];

        $response = $this->actingAs($this->admin)
                         ->post('/admin/teachers', $teacherData);

        $response->assertSessionHasErrors(['email']);
    }

    public function test_teacher_creation_requires_password_confirmation()
    {
        $course = Course::factory()->create();
        
        $teacherData = [
            'name' => 'John Doe',
            'email' => 'john@example.com',
            'phone' => '+998901234567',
            'course_id' => $course->id,
            'password' => 'password123',
            'password_confirmation' => 'different_password',
        ];

        $response = $this->actingAs($this->admin)
                         ->post('/admin/teachers', $teacherData);

        $response->assertSessionHasErrors(['password']);
    }
}