<?php

namespace Tests\Feature;

use App\Models\Client;
use App\Models\Teacher;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AuthTest extends TestCase
{
    use RefreshDatabase, WithFaker;

    public function test_guest_can_view_login_page()
    {
        $response = $this->get('/login');
        $response->assertStatus(200);
    }

    public function test_guest_can_view_register_page()
    {
        $response = $this->get('/register');
        $response->assertStatus(200);
    }

    public function test_client_can_register()
    {
        $clientData = [
            'name' => $this->faker->name,
            'email' => $this->faker->unique()->safeEmail,
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ];

        $response = $this->post('/register', $clientData);
        
        $response->assertRedirect('/dashboard');
        $this->assertDatabaseHas('clients', [
            'email' => $clientData['email'],
            'name' => $clientData['name'],
        ]);
    }

    public function test_client_can_login()
    {
        $client = Client::factory()->create([
            'password' => Hash::make('password123'),
        ]);

        $response = $this->post('/login', [
            'email' => $client->email,
            'password' => 'password123',
        ]);

        $response->assertRedirect('/dashboard');
        $this->assertAuthenticatedAs($client, 'client');
    }

    public function test_teacher_can_login()
    {
        $teacher = Teacher::factory()->create([
            'password' => Hash::make('password123'),
        ]);

        $response = $this->post('/teacher/login', [
            'email' => $teacher->email,
            'password' => 'password123',
        ]);

        $response->assertRedirect('/teacher/dashboard');
        $this->assertAuthenticatedAs($teacher, 'teacher');
    }

    public function test_admin_can_login()
    {
        $admin = User::factory()->create([
            'password' => Hash::make('password123'),
        ]);

        $response = $this->post('/admin/login', [
            'email' => $admin->email,
            'password' => 'password123',
        ]);

        $response->assertRedirect('/admin/dashboard');
        $this->assertAuthenticatedAs($admin, 'web');
    }

    public function test_client_cannot_access_admin_routes()
    {
        $client = Client::factory()->create();
        
        $response = $this->actingAs($client, 'client')
                         ->get('/admin/dashboard');
        
        $response->assertRedirect('/login');
    }

    public function test_client_cannot_access_teacher_routes()
    {
        $client = Client::factory()->create();
        
        $response = $this->actingAs($client, 'client')
                         ->get('/teacher/dashboard');
        
        $response->assertRedirect('/login');
    }

    public function test_teacher_cannot_access_admin_routes()
    {
        $teacher = Teacher::factory()->create();
        
        $response = $this->actingAs($teacher, 'teacher')
                         ->get('/admin/dashboard');
        
        $response->assertRedirect('/login');
    }

    public function test_teacher_cannot_access_client_routes()
    {
        $teacher = Teacher::factory()->create();
        
        $response = $this->actingAs($teacher, 'teacher')
                         ->get('/dashboard');
        
        $response->assertRedirect('/login');
    }

    public function test_login_with_invalid_credentials()
    {
        $response = $this->post('/login', [
            'email' => 'invalid@example.com',
            'password' => 'wrongpassword',
        ]);

        $response->assertSessionHasErrors();
        $this->assertGuest();
    }

    public function test_client_can_logout()
    {
        $client = Client::factory()->create();
        
        $response = $this->actingAs($client, 'client')
                         ->post('/logout');
        
        $response->assertRedirect('/');
        $this->assertGuest('client');
    }

    public function test_teacher_can_logout()
    {
        $teacher = Teacher::factory()->create();
        
        $response = $this->actingAs($teacher, 'teacher')
                         ->post('/teacher/logout');
        
        $response->assertRedirect('/');
        $this->assertGuest('teacher');
    }

    public function test_admin_can_logout()
    {
        $admin = User::factory()->create();
        
        $response = $this->actingAs($admin, 'web')
                         ->post('/admin/logout');
        
        $response->assertRedirect('/');
        $this->assertGuest('web');
    }

    public function test_registration_requires_valid_email()
    {
        $response = $this->post('/register', [
            'name' => 'Test User',
            'email' => 'invalid-email',
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ]);

        $response->assertSessionHasErrors(['email']);
    }

    public function test_registration_requires_password_confirmation()
    {
        $response = $this->post('/register', [
            'name' => 'Test User',
            'email' => 'test@example.com',
            'password' => 'password123',
            'password_confirmation' => 'different_password',
        ]);

        $response->assertSessionHasErrors(['password']);
    }

    public function test_registration_requires_unique_email()
    {
        $existingClient = Client::factory()->create();

        $response = $this->post('/register', [
            'name' => 'Test User',
            'email' => $existingClient->email,
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ]);

        $response->assertSessionHasErrors(['email']);
    }
}