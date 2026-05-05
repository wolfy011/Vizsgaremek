<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Create some users
        $users = \App\Models\User::factory(5)->create([
            'role' => 'student',
        ]);

        $instructors = \App\Models\User::factory(2)->create([
            'role' => 'instructor',
        ]);

        // Create categories
        $categories = \App\Models\Category::factory()->count(4)->create();

        // Create instructions for each category by instructors
        foreach ($categories as $category) {
            foreach ($instructors as $instructor) {
                \App\Models\Instruction::factory()->create([
                    'category_id' => $category->id,
                    'user_id' => $instructor->id,
                    'title' => 'How to build a LEGO robot: ' . $category->name,
                    'description' => 'Step-by-step guide for ' . strtolower($category->name),
                ]);
            }
        }

        // Create tasks for each category by instructors
        foreach ($categories as $category) {
            foreach ($instructors as $instructor) {
                $task = \App\Models\Task::factory()->create([
                    'category_id' => $category->id,
                    'user_id' => $instructor->id,
                    'title' => 'Challenge: ' . $category->name,
                    'description' => 'Complete this LEGO robotics challenge in the category: ' . $category->name,
                ]);

                // Each user submits a submission for each task
                foreach ($users as $user) {
                    \App\Models\Submission::factory()->create([
                        'user_id' => $user->id,
                        'task_id' => $task->id,
                        'answer' => 'My solution for ' . $task->title,
                        'score' => rand(60, 100),
                        'status' => 'reviewed',
                    ]);
                }
            }
        }
    }
}
