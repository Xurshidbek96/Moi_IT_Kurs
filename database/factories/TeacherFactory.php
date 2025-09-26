<?php

namespace Database\Factories;

use App\Models\Teacher;
use App\Models\Course;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Teacher>
 */
class TeacherFactory extends Factory
{
    /**
     * The name of the factory's corresponding model.
     *
     * @var string
     */
    protected $model = Teacher::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition()
    {
        return [
            'name' => fake()->name(),
            'email' => fake()->unique()->safeEmail(),
            'email_verified_at' => now(),
            'password' => '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', // password
            'remember_token' => Str::random(10),
            'phone' => fake()->phoneNumber(),
            'course_id' => Course::factory(),
            'address' => fake()->address(),
            'education' => fake()->randomElement(['Bachelor', 'Master', 'PhD', 'Diploma']),
            'position' => fake()->randomElement(['Junior Teacher', 'Senior Teacher', 'Lead Teacher', 'Professor']),
            'img' => 'default-user.png',
            'created_at' => now(),
            'updated_at' => now(),
        ];
    }

    /**
     * Indicate that the model's email address should be unverified.
     *
     * @return static
     */
    public function unverified()
    {
        return $this->state(fn (array $attributes) => [
            'email_verified_at' => null,
        ]);
    }

    /**
     * Create a teacher with a specific password.
     *
     * @param string $password
     * @return static
     */
    public function withPassword(string $password)
    {
        return $this->state(fn (array $attributes) => [
            'password' => bcrypt($password),
        ]);
    }

    /**
     * Create a teacher with a specific course.
     *
     * @param int $courseId
     * @return static
     */
    public function withCourse(int $courseId)
    {
        return $this->state(fn (array $attributes) => [
            'course_id' => $courseId,
        ]);
    }

    /**
     * Create a teacher with a specific image.
     *
     * @param string $image
     * @return static
     */
    public function withImage(string $image)
    {
        return $this->state(fn (array $attributes) => [
            'img' => $image,
        ]);
    }

    /**
     * Create a senior teacher.
     *
     * @return static
     */
    public function senior()
    {
        return $this->state(fn (array $attributes) => [
            'position' => 'Senior Teacher',
            'education' => 'Master',
        ]);
    }

    /**
     * Create a professor.
     *
     * @return static
     */
    public function professor()
    {
        return $this->state(fn (array $attributes) => [
            'position' => 'Professor',
            'education' => 'PhD',
        ]);
    }
}