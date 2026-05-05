<?php

namespace Database\Factories;

use App\Models\Submission;
use App\Models\Task;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class SubmissionFactory extends Factory
{
    protected $model = Submission::class;

    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'task_id' => Task::factory(),
            'answer' => fake()->paragraph(2),
            'score' => fake()->numberBetween(0, 100),
            'feedback' => fake()->optional()->sentence(8),
            'status' => fake()->randomElement(['pending', 'reviewed', 'approved', 'rejected']),
        ];
    }
}
