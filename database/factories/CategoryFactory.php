<?php

namespace Database\Factories;

use App\Models\Category;
use Illuminate\Database\Eloquent\Factories\Factory;

class CategoryFactory extends Factory
{
    protected $model = Category::class;

    public function definition(): array
    {
        return [
            'name' => fake()->randomElement([
                'Beginner Robotics',
                'Advanced Robotics',
                'Programming',
                'Engineering',
                'Sensors & Motors',
                'Competitions',
            ]),
            'type' => fake()->randomElement(['lesson', 'challenge', 'project']),
        ];
    }
}
