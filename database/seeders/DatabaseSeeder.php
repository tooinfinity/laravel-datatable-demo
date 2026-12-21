<?php

namespace Database\Seeders;

use App\Models\Post;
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
        $admin = User::factory()->create([
            'name' => 'Admin User',
            'email' => 'admin@example.com',
            'role' => 'admin',
        ]);

        $editor = User::factory()->create([
            'name' => 'Editor User',
            'email' => 'editor@example.com',
            'role' => 'editor',
        ]);

        User::factory()->create([
            'name' => 'Viewer User',
            'email' => 'viewer@example.com',
            'role' => 'viewer',
        ]);

        User::factory(7)->create([
            'role' => 'user',
        ]);

        Post::factory(12)
            ->published()
            ->for($admin)
            ->create();

        Post::factory(10)
            ->draft()
            ->for($editor)
            ->create();

        Post::factory(8)
            ->archived()
            ->for($editor)
            ->create();

        Post::factory(20)
            ->for(User::factory())
            ->create();
    }
}
