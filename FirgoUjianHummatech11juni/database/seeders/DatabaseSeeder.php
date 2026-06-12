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
        $user1 = User::create([
            'name' => 'Firgo Noveldiansyah',
            'email' => 'firgo@example.com',
            'password' => bcrypt('password'),
        ]);

        $user2 = User::create([
            'name' => 'John Doe',
            'email' => 'john@example.com',
            'password' => bcrypt('password'),
        ]);

        $project = \App\Models\Project::create([
            'name' => 'Pengembangan Sistem Kasir',
            'description' => 'Aplikasi kasir untuk mempermudah transaksi',
            'start_date' => now(),
            'end_date' => now()->addDays(30),
            'status' => 'active',
        ]);

        $task1 = \App\Models\Task::create([
            'project_id' => $project->id,
            'name' => 'Desain Database',
            'description' => 'Membuat ERD dan migrasi tabel',
            'status' => 'completed',
            'due_date' => now()->addDays(5),
        ]);

        $task2 = \App\Models\Task::create([
            'project_id' => $project->id,
            'name' => 'Membuat UI/UX',
            'description' => 'Desain antarmuka aplikasi kasir',
            'status' => 'pending',
            'due_date' => now()->addDays(10),
        ]);

        \App\Models\TaskAssignment::create([
            'task_id' => $task1->id,
            'user_id' => $user1->id,
        ]);

        \App\Models\TaskAssignment::create([
            'task_id' => $task2->id,
            'user_id' => $user2->id,
        ]);

        \App\Models\Comment::create([
            'task_id' => $task1->id,
            'user_id' => $user1->id,
            'comment' => 'Migrasi sudah selesai dibuat',
        ]);
        
        \App\Models\Comment::create([
            'task_id' => $task2->id,
            'user_id' => $user2->id,
            'comment' => 'Desain sedang dalam proses',
        ]);
    }
}
