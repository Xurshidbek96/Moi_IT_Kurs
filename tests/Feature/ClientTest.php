<?php

namespace Tests\Feature;

use App\Models\Client;
use App\Models\Course;
use App\Models\Members;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ClientTest extends TestCase
{
    use RefreshDatabase;

    public function test_client_can_view_dashboard()
    {
        $client = Client::factory()->create();

        $response = $this->actingAs($client, 'client')
                         ->get('/dashboard');

        $response->assertStatus(200);
        $response->assertViewIs('dashboard');
    }

    public function test_client_can_view_my_courses()
    {
        $client = Client::factory()->create();
        $course = Course::factory()->create();
        
        // Enroll client in course
        Members::factory()->create([
            'client_id' => $client->id,
            'course_id' => $course->id,
        ]);

        $response = $this->actingAs($client, 'client')
                         ->get('/my-courses');

        $response->assertStatus(200);
        $response->assertViewIs('my-courses');
        $response->assertSee($course->name);
    }

    public function test_client_can_view_profile()
    {
        $client = Client::factory()->create();

        $response = $this->actingAs($client, 'client')
                         ->get('/profile');

        $response->assertStatus(200);
        $response->assertViewIs('profile');
    }

    public function test_client_can_update_profile()
    {
        $client = Client::factory()->create();
        
        $updateData = [
            'name' => 'Updated Name',
            'email' => 'updated@example.com',
        ];

        $response = $this->actingAs($client, 'client')
                         ->put('/profile', $updateData);

        $response->assertRedirect('/profile');
        $this->assertDatabaseHas('clients', [
            'id' => $client->id,
            'name' => 'Updated Name',
            'email' => 'updated@example.com',
        ]);
    }

    public function test_client_can_change_password()
    {
        $client = Client::factory()->create([
            'password' => bcrypt('oldpassword'),
        ]);
        
        $passwordData = [
            'current_password' => 'oldpassword',
            'password' => 'newpassword123',
            'password_confirmation' => 'newpassword123',
        ];

        $response = $this->actingAs($client, 'client')
                         ->put('/password', $passwordData);

        $response->assertRedirect('/profile');
        
        // Verify password was changed
        $client->refresh();
        $this->assertTrue(password_verify('newpassword123', $client->password));
    }

    public function test_client_can_access_full_course()
    {
        $client = Client::factory()->create();
        $course = Course::factory()->create();
        
        // Enroll client in course
        Members::factory()->create([
            'client_id' => $client->id,
            'course_id' => $course->id,
        ]);

        $response = $this->actingAs($client, 'client')
                         ->get("/full-course/{$course->id}");

        $response->assertStatus(200);
        $response->assertViewIs('full-course');
    }

    public function test_client_cannot_access_course_not_enrolled()
    {
        $client = Client::factory()->create();
        $course = Course::factory()->create();

        $response = $this->actingAs($client, 'client')
                         ->get("/full-course/{$course->id}");

        $response->assertStatus(403);
    }

    public function test_guest_cannot_access_client_dashboard()
    {
        $response = $this->get('/dashboard');
        $response->assertRedirect('/login');
    }

    public function test_teacher_cannot_access_client_dashboard()
    {
        $teacher = \App\Models\Teacher::factory()->create();

        $response = $this->actingAs($teacher, 'teacher')
                         ->get('/dashboard');

        $response->assertRedirect('/login');
    }

    public function test_admin_cannot_access_client_dashboard()
    {
        $admin = \App\Models\User::factory()->create();

        $response = $this->actingAs($admin, 'web')
                         ->get('/dashboard');

        $response->assertRedirect('/admin/dashboard');
    }

    public function test_client_profile_update_requires_valid_email()
    {
        $client = Client::factory()->create();
        
        $updateData = [
            'name' => 'Updated Name',
            'email' => 'invalid-email',
        ];

        $response = $this->actingAs($client, 'client')
                         ->put('/profile', $updateData);

        $response->assertSessionHasErrors(['email']);
    }

    public function test_client_profile_update_requires_unique_email()
    {
        $client1 = Client::factory()->create();
        $client2 = Client::factory()->create();
        
        $updateData = [
            'name' => 'Updated Name',
            'email' => $client2->email,
        ];

        $response = $this->actingAs($client1, 'client')
                         ->put('/profile', $updateData);

        $response->assertSessionHasErrors(['email']);
    }

    public function test_client_password_change_requires_correct_current_password()
    {
        $client = Client::factory()->create([
            'password' => bcrypt('correctpassword'),
        ]);
        
        $passwordData = [
            'current_password' => 'wrongpassword',
            'password' => 'newpassword123',
            'password_confirmation' => 'newpassword123',
        ];

        $response = $this->actingAs($client, 'client')
                         ->put('/password', $passwordData);

        $response->assertSessionHasErrors(['current_password']);
    }

    public function test_client_password_change_requires_confirmation()
    {
        $client = Client::factory()->create([
            'password' => bcrypt('oldpassword'),
        ]);
        
        $passwordData = [
            'current_password' => 'oldpassword',
            'password' => 'newpassword123',
            'password_confirmation' => 'differentpassword',
        ];

        $response = $this->actingAs($client, 'client')
                         ->put('/password', $passwordData);

        $response->assertSessionHasErrors(['password']);
    }
}