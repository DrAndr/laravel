<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Post;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {

        // DB::table('posts')->truncate();
        // DB::table('categories')->truncate();

        User::firstOrCreate(
            ['email' => 'test@user.com'],
            ['name' => 'Test User']
        );

        $categories = ['Technology', 'Health', 'Lifestyle', 'Travel', 'Food'];
        foreach ($categories as $categoryName) {
            // Category::create([
            //     'name' => $categoryName,
            //     'slug' => Str::slug($categoryName),
            // ]);
            Category::firstOrCreate(
                ['slug' => Str::slug($categoryName)],
                ['name' => $categoryName]
            );
        }

        Post::factory(100)->create();
    }
}
