<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Post;
use App\Models\User;
use App\Models\Category;

class PostSeeder extends Seeder
{
    public function run(): void
    {
        $user = User::first() ?? User::factory()->create(['name'=>'Admin']);
        $category = Category::first() ?? Category::create(['name'=>'Umum','slug'=>'umum']);

        Post::factory()->count(10)->create([
            'user_id' => $user->id,
            'category_id' => $category->id,
            'status' => 'published',
        ]);
    }
}
