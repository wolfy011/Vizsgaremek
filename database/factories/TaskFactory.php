<?php

namespace Database\Factories;

use App\Models\Task;
use App\Models\Category;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class TaskFactory extends Factory
{
    protected $model = Task::class;

    public function definition(): array
    {
        return [
            'title' => fake()->sentence(3),
            'description' => fake()->paragraph(2),
            'expected_output' => fake()->sentence(6),
            'category_id' => Category::factory(),
            'user_id' => User::factory(),
        ];
    }
}
