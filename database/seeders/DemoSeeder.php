<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Category;
use App\Models\Post;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class DemoSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::factory()->create([
            'name' => 'Admin',
            'email' => 'admin@example.com',
            'role' => 'admin',
            'password' => Hash::make('password'),
        ]);

        $author = User::factory()->create([
            'name' => 'Penulis',
            'email' => 'author@example.com',
            'role' => 'author',
            'password' => Hash::make('password'),
        ]);

        $cat = Category::create(['name'=>'Umum','slug'=>'umum']);

        Post::create([
            'user_id' => $author->id,
            'category_id' => $cat->id,
            'title' => 'Hello World',
            'slug' => 'hello-world',
            'excerpt' => 'Postingan pertama!',
            'body' => 'Ini adalah konten post pertama.',
            'status' => 'published',
            'published_at' => now(),
        ]);
    }
}
