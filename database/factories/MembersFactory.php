<?php

namespace Database\Factories;

use App\Models\Members;
use App\Models\Client;
use App\Models\Course;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Members>
 */
class MembersFactory extends Factory
{
    /**
     * The name of the factory's corresponding model.
     *
     * @var string
     */
    protected $model = Members::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition()
    {
        return [
            'client_id' => Client::factory(),
            'course_id' => Course::factory(),
            'status' => fake()->randomElement([0, 1, 2, 3]), // pending, approved, rejected, completed
            'enrolled_at' => fake()->dateTimeBetween('-1 year', 'now'),
            'completed_at' => null,
            'created_at' => now(),
            'updated_at' => now(),
        ];
    }

    /**
     * Create a pending membership.
     *
     * @return static
     */
    public function pending()
    {
        return $this->state(fn (array $attributes) => [
            'status' => 0,
            'completed_at' => null,
        ]);
    }

    /**
     * Create an approved membership.
     *
     * @return static
     */
    public function approved()
    {
        return $this->state(fn (array $attributes) => [
            'status' => 1,
            'completed_at' => null,
        ]);
    }

    /**
     * Create a rejected membership.
     *
     * @return static
     */
    public function rejected()
    {
        return $this->state(fn (array $attributes) => [
            'status' => 2,
            'completed_at' => null,
        ]);
    }

    /**
     * Create a completed membership.
     *
     * @return static
     */
    public function completed()
    {
        return $this->state(fn (array $attributes) => [
            'status' => 3,
            'completed_at' => fake()->dateTimeBetween('-6 months', 'now'),
        ]);
    }

    /**
     * Create membership for specific client and course.
     *
     * @param int $clientId
     * @param int $courseId
     * @return static
     */
    public function forClientAndCourse(int $clientId, int $courseId)
    {
        return $this->state(fn (array $attributes) => [
            'client_id' => $clientId,
            'course_id' => $courseId,
        ]);
    }
}