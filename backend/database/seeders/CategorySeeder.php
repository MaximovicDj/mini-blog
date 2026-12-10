<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $names = [
            'Technology', 'Programming', 'Web Development', 'Design', 'Artificial Intelligence',
            'Science', 'Business', 'Finance', 'Education', 'Health',
            'Fitness', 'Travel', 'Food', 'Lifestyle', 'Photography',
            'Music', 'Movies', 'Books', 'Sports', 'Gaming',
        ];

        foreach ($names as $index => $name) {
            Category::firstOrCreate(['name' => $name], [
                'description' => 'Articles and insights about '.strtolower($name).'.',
                'is_active' => $index < 16,
            ]);
        }
    }
}
