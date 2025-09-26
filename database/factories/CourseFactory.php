<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\Course;
use App\Models\Category;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Course>
 */
class CourseFactory extends Factory
{
    /**
     * The name of the factory's corresponding model.
     *
     * @var string
     */
    protected $model = Course::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition()
    {
        return [
            'name' => $this->faker->sentence(3),
            'title' => $this->faker->sentence(5),
            'description' => $this->faker->paragraph(3),
            'price' => $this->faker->numberBetween(50000, 500000),
            'duration' => $this->faker->randomElement(['1 month', '2 months', '3 months', '6 months']),
            'level' => $this->faker->randomElement(['beginner', 'intermediate', 'advanced']),
            'img' => 'default-course.jpg',
            'members' => $this->faker->numberBetween(0, 100),
            'status' => 1,
            'category_id' => Category::factory(),
        ];
    }

    /**
     * Indicate that the course is popular.
     *
     * @return \Illuminate\Database\Eloquent\Factories\Factory
     */
    public function popular()
    {
        return $this->state(function (array $attributes) {
            return [
                'members' => $this->faker->numberBetween(50, 200),
            ];
        });
    }

    /**
     * Indicate that the course is new.
     *
     * @return \Illuminate\Database\Eloquent\Factories\Factory
     */
    public function new()
    {
        return $this->state(function (array $attributes) {
            return [
                'created_at' => now()->subDays($this->faker->numberBetween(1, 7)),
            ];
        });
    }

    /**
     * Indicate that the course is expensive.
     *
     * @return \Illuminate\Database\Eloquent\Factories\Factory
     */
    public function expensive()
    {
        return $this->state(function (array $attributes) {
            return [
                'price' => $this->faker->numberBetween(300000, 1000000),
            ];
        });
    }
}