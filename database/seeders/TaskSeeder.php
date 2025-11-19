<?php

namespace Database\Seeders;

use App\Models\Task;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class TaskSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Get the first user or create one if none exists
        $user = User::first();
        
        if (!$user) {
            $user = User::factory()->create([
                'name' => 'Test User',
                'email' => 'test@example.com',
            ]);
        }

        $priorities = ['low', 'medium', 'high'];
        $taskNames = [
            'Complete project documentation',
            'Review code changes',
            'Update dependencies',
            'Fix bug in authentication',
            'Design new feature',
            'Write unit tests',
            'Optimize database queries',
            'Refactor legacy code',
            'Setup CI/CD pipeline',
            'Create API documentation',
            'Implement user notifications',
            'Add error logging',
            'Update user interface',
            'Review pull requests',
            'Deploy to staging',
            'Test mobile responsiveness',
            'Optimize images',
            'Setup monitoring',
            'Create backup strategy',
            'Update security policies',
            'Review analytics data',
            'Plan sprint tasks',
            'Update documentation',
            'Fix performance issues',
            'Implement new feature',
        ];

        for ($i = 0; $i < 25; $i++) {
            $dueDate = fake()->optional(0.7)->dateTimeBetween('now', '+30 days');
            $completedAt = fake()->optional(0.3)->dateTimeBetween('-7 days', 'now');
            
            Task::create([
                'user_id' => $user->id,
                'name' => $taskNames[$i] ?? fake()->sentence(3),
                'description' => fake()->optional(0.8)->sentence(10),
                'due_date' => $dueDate ? $dueDate->format('Y-m-d') : null,
                'priority' => fake()->randomElement($priorities),
                'completed_at' => $completedAt,
            ]);
        }
    }
}
