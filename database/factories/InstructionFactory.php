<?php

namespace Database\Factories;

use App\Models\Instruction;
use App\Models\Category;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class InstructionFactory extends Factory
{
    protected $model = Instruction::class;

    public function definition(): array
    {
        return [
            'title' => fake()->sentence(4),
            'description' => fake()->paragraph(2),
            'content' => fake()->paragraph(4),
            'file' => null,
            'category_id' => Category::factory(),
            'user_id' => User::factory(),
        ];
    }
}
