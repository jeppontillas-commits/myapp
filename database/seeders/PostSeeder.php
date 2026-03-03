<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Post;

class PostSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Post::create([
            'title' => 'Post 1',
            'body' => 'This is a sample Post number 1',
        ]);

        Post::create([
            'title' => 'Post 2',
            'body' => 'This is another sample Post number 2',
        ]);

        Post::create([
            'title' => 'Post 3',
            'body' => 'This is another sample Post',
        ]);
    }
}
