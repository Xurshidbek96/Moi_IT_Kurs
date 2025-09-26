<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\Category;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Category>
 */
class CategoryFactory extends Factory
{
    /**
     * The name of the factory's corresponding model.
     *
     * @var string
     */
    protected $model = Category::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition()
    {
        $categories = [
            'Web Development',
            'Mobile Development', 
            'Data Science',
            'Machine Learning',
            'Digital Marketing',
            'Graphic Design',
            'Photography',
            'Business',
            'Language Learning',
            'Music'
        ];

        return [
            'name' => $this->faker->randomElement($categories),
            'img' => 'default-category.jpg',
        ];
    }
}